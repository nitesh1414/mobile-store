#!/usr/bin/env python3
"""
SQL dialect bridge: MySQL 8 -> SQLite.

The MobiStock application is written against MySQL 8 (see database/schema.sql,
which is real MySQL DDL: InnoDB, utf8mb4, ENUM, DECIMAL, AUTO_INCREMENT, FK
constraints, generated views).

In this sandbox there is no mysqld, so `mysql_sqlite_server.py` exposes a MySQL
wire-protocol endpoint in front of SQLite. This module translates the MySQL
dialect the application emits into equivalent SQLite SQL, including:

  DDL
    AUTO_INCREMENT          -> AUTOINCREMENT (single-column integer PK)
    ENUM('a','b')           -> TEXT + CHECK (col IN ('a','b'))
    DECIMAL(p,s)            -> NUMERIC
    VARCHAR(n)/DATETIME     -> TEXT
    ENGINE=/CHARSET=/COLLATE/UNSIGNED/ON UPDATE clauses dropped
    inline KEY/INDEX        -> dropped (SQLite scans; small demo data)
    FOREIGN KEY             -> kept (PRAGMA foreign_keys=ON)

  Expressions
    CONCAT, IFNULL, DATEDIFF, DATE_SUB/DATE_ADD, CURDATE, NOW, DATE_FORMAT,
    LAST_INSERT_ID, UNIX_TIMESTAMP, RAND, GROUP_CONCAT, CAST(... AS SIGNED),
    LIMIT off,count, TRUE/FALSE literals.

Every rewrite is paren-aware so nested calls such as
`CONCAT(sku, ' / ', IFNULL(note, 'none'))` are handled innermost-first.
"""
from __future__ import annotations

import re

# --------------------------------------------------------------- token helpers


def strip_comments(sql: str) -> str:
    """Remove -- line comments and /* */ block comments, preserving quotes."""
    out: list[str] = []
    i = 0
    quote = None
    n = len(sql)
    while i < n:
        ch = sql[i]
        if quote:
            out.append(ch)
            if ch == quote:
                if i + 1 < n and sql[i + 1] == quote:
                    out.append(sql[i + 1])
                    i += 1
                else:
                    quote = None
            i += 1
            continue
        if ch in "'\"`":
            quote = ch
            out.append(ch)
            i += 1
            continue
        if ch == "-" and sql.startswith("--", i):
            nl = sql.find("\n", i)
            if nl == -1:
                break
            out.append("\n")
            i = nl + 1
            continue
        if ch == "#":
            nl = sql.find("\n", i)
            if nl == -1:
                break
            out.append("\n")
            i = nl + 1
            continue
        if ch == "/" and sql.startswith("/*", i):
            end = sql.find("*/", i + 2)
            if end == -1:
                break
            out.append(" ")
            i = end + 2
            continue
        out.append(ch)
        i += 1
    return "".join(out)


def split_top_level(s: str, sep: str = ",") -> list[str]:
    """Split a string on `sep`, ignoring separators inside quotes/parens."""
    out: list[str] = []
    depth = 0
    quote = None
    cur = ""
    i = 0
    while i < len(s):
        ch = s[i]
        if quote:
            cur += ch
            if ch == quote:
                if i + 1 < len(s) and s[i + 1] == quote:  # escaped '' or ""
                    cur += s[i + 1]
                    i += 1
                else:
                    quote = None
        elif ch in "'\"`":
            quote = ch
            cur += ch
        elif ch == "(":
            depth += 1
            cur += ch
        elif ch == ")":
            depth -= 1
            cur += ch
        elif ch == sep and depth == 0:
            out.append(cur.strip())
            cur = ""
        else:
            cur += ch
        i += 1
    if cur.strip():
        out.append(cur.strip())
    return out


def find_calls(sql: str, names: set[str]) -> list[tuple[str, int, int, str]]:
    """
    Return [(NAME, start, end, inner)] for every call to one of `names`,
    where sql[start:end] spans `NAME(...)` and inner is the argument list.
    Only top-most occurrences are reported; callers iterate until stable to
    handle nesting.
    """
    found = []
    upper = sql.upper()
    for name in names:
        start = 0
        while True:
            i = upper.find(name, start)
            if i == -1:
                break
            # must not be part of a longer identifier
            before = sql[i - 1] if i > 0 else " "
            if before.isalnum() or before in "_$":
                start = i + len(name)
                continue
            j = i + len(name)
            while j < len(sql) and sql[j] in " \t\n":
                j += 1
            if j >= len(sql) or sql[j] != "(":
                start = i + len(name)
                continue
            # find matching close paren
            depth = 0
            quote = None
            k = j
            while k < len(sql):
                ch = sql[k]
                if quote:
                    if ch == quote:
                        quote = None
                elif ch in "'\"":
                    quote = ch
                elif ch == "(":
                    depth += 1
                elif ch == ")":
                    depth -= 1
                    if depth == 0:
                        break
                k += 1
            if depth != 0:
                break
            found.append((name, i, k + 1, sql[j + 1 : k]))
            start = k + 1
    found.sort(key=lambda t: t[1])
    return found


# ----------------------------------------------------------------- date format

_MYSQL_TO_SQLITE_FMT = [
    ("%Y", "%Y"), ("%y", "%y"), ("%m", "%m"), ("%c", "%m"), ("%d", "%d"),
    ("%e", "%d"), ("%H", "%H"), ("%k", "%H"), ("%h", "%I"), ("%I", "%I"),
    ("%i", "%M"), ("%s", "%S"), ("%S", "%S"), ("%p", "%p"), ("%M", "%B"),
    ("%b", "%b"), ("%W", "%w"), ("%a", "%w"), ("%j", "%j"), ("%T", "%H:%M:%S"),
]


def mysql_date_format_to_strftime(fmt: str) -> str:
    """Translate a MySQL DATE_FORMAT pattern into a strftime pattern."""
    out = []
    i = 0
    while i < len(fmt):
        two = fmt[i : i + 2]
        if two == "%%":
            out.append("%")
            i += 2
            continue
        replaced = False
        for my, st in _MYSQL_TO_SQLITE_FMT:
            if two == my:
                out.append(st)
                i += 2
                replaced = True
                break
        if not replaced:
            out.append(fmt[i])
            i += 1
    return "".join(out)


# ---------------------------------------------------------------- expressions

INTERVAL_UNITS = {
    "SECOND": "seconds", "MINUTE": "minutes", "HOUR": "hours", "DAY": "days",
    "WEEK": "days", "MONTH": "months", "QUARTER": "months", "YEAR": "years",
}


def _rewrite_functions(sql: str) -> str:
    """
    Rewrite MySQL scalar functions into SQLite equivalents. Iterates until the
    text stops changing so that nested calls are handled innermost-first.
    """
    previous = None
    while previous != sql:
        previous = sql

        # ---- CONCAT(a, b, ...) -> (a || b || ...)
        for _, start, end, inner in reversed(find_calls(sql, {"CONCAT"})):
            args = split_top_level(inner)
            sql = sql[:start] + "(" + " || ".join(args) + ")" + sql[end:]

        # ---- CONCAT_WS(sep, a, b) -> (a || sep || b)
        for _, start, end, inner in reversed(find_calls(sql, {"CONCAT_WS"})):
            args = split_top_level(inner)
            if len(args) >= 2:
                sep, rest = args[0], args[1:]
                joined = sep.join(f"({a})" for a in rest)
                sql = sql[:start] + f"({joined})" + sql[end:]

        # ---- IFNULL(a, b) -> ifnull(a, b)  (already identical, normalise case)
        for _, start, end, inner in reversed(find_calls(sql, {"IFNULL"})):
            sql = sql[:start] + "ifnull(" + inner + ")" + sql[end:]

        # ---- DATEDIFF(a, b) -> CAST(julianday(a) - julianday(b) AS INTEGER)
        for _, start, end, inner in reversed(find_calls(sql, {"DATEDIFF"})):
            args = split_top_level(inner)
            if len(args) == 2:
                a, b = args
                sql = (sql[:start]
                       + f"CAST(julianday({a}) - julianday({b}) AS INTEGER)"
                       + sql[end:])

        # ---- DATE_SUB / DATE_ADD(x, INTERVAL n UNIT)
        for name, start, end, inner in reversed(
                find_calls(sql, {"DATE_SUB", "DATEADD", "DATE_ADD", "TIMESTAMPDIFF"})):
            if name == "TIMESTAMPDIFF":
                args = split_top_level(inner)
                if len(args) == 3:
                    unit, a, b = args
                    u = unit.strip().upper()
                    if u in {"DAY", "DAYS"}:
                        sql = (sql[:start]
                               + f"CAST(julianday({b}) - julianday({a}) AS INTEGER)"
                               + sql[end:])
                continue
            args = split_top_level(inner)
            if len(args) != 2:
                continue
            expr = args[0]
            m = re.match(r"^INTERVAL\s+(.+?)\s+([A-Za-z]+)$", args[1], re.I)
            if not m:
                continue
            n, unit = m.group(1), m.group(2).upper()
            sign = "-" if name in {"DATE_SUB", "DATEADD"} and name == "DATE_SUB" else "+"
            if name == "DATEADD":
                sign = "+"
            sqlite_unit = INTERVAL_UNITS.get(unit, "days")
            if unit == "WEEK":
                n = f"({n})*7"
            if unit == "QUARTER":
                n = f"({n})*3"
            sql = (sql[:start]
                   + f"datetime({expr}, '{sign}' || ({n}) || ' {sqlite_unit}')"
                   + sql[end:])

        # ---- DATE_FORMAT(x, fmt) -> strftime(fmt', x)
        for _, start, end, inner in reversed(find_calls(sql, {"DATE_FORMAT"})):
            args = split_top_level(inner)
            if len(args) != 2:
                continue
            expr, fmt = args
            m = re.match(r"^'(.*)'$", fmt.strip(), re.S)
            if not m:
                continue
            strf = mysql_date_format_to_strftime(m.group(1)).replace("'", "''")
            sql = (sql[:start] + f"strftime('{strf}', {expr})" + sql[end:])

        # ---- LAST_INSERT_ID() / UNIX_TIMESTAMP() / RAND()
        sql = re.sub(r"\bLAST_INSERT_ID\s*\(\s*\)", "last_insert_rowid()", sql, flags=re.I)
        sql = re.sub(r"\bUNIX_TIMESTAMP\s*\(\s*\)", "strftime('%s','now')", sql, flags=re.I)
        sql = re.sub(r"\bRAND\s*\(\s*\)", "random()", sql, flags=re.I)

    # ---- YYYY-MM-DD literals and date functions
    sql = re.sub(r"\bCURDATE\s*\(\s*\)", "date('now','localtime')", sql, flags=re.I)
    sql = re.sub(r"\bCURRENT_DATE\s*\(\s*\)", "date('now','localtime')", sql, flags=re.I)
    sql = re.sub(r"\bNOW\s*\(\s*\)", "datetime('now','localtime')", sql, flags=re.I)
    sql = re.sub(r"\bLOCALTIME\s*\(\s*\)", "datetime('now','localtime')", sql, flags=re.I)

    # ---- CAST(x AS SIGNED|UNSIGNED|CHAR) -> SQLite type names
    sql = re.sub(r"CAST\s*\((.+?)\s+AS\s+(UNSIGNED|SIGNED)(\s+INTEGER)?\s*\)",
                 r"CAST(\1 AS INTEGER)", sql, flags=re.I)
    sql = re.sub(r"CAST\s*\((.+?)\s+AS\s+CHAR(\s*\(\d+\))?\s*\)",
                 r"CAST(\1 AS TEXT)", sql, flags=re.I)

    # ---- LIMIT offset, count -> LIMIT count OFFSET offset
    sql = re.sub(r"\bLIMIT\s+(\d+)\s*,\s*(\d+)", r"LIMIT \2 OFFSET \1", sql, flags=re.I)

    # ---- SELECT ... FOR UPDATE / LOCK IN SHARE MODE
    # SQLite has no row locks: a write transaction is exclusive, which gives
    # the same guarantee the application relies on. Drop the clause.
    sql = re.sub(r"\s+FOR\s+UPDATE(\s+(NOWAIT|SKIP\s+LOCKED))?", "", sql, flags=re.I)
    sql = re.sub(r"\s+LOCK\s+IN\s+SHARE\s+MODE", "", sql, flags=re.I)

    # ---- boolean literals
    sql = re.sub(r"(?<![\w'])TRUE(?![\w'])", "1", sql, flags=re.I)
    sql = re.sub(r"(?<![\w'])FALSE(?![\w'])", "0", sql, flags=re.I)
    return sql


def _backticks_to_quotes(sql: str) -> str:
    """Rewrite MySQL `identifier` quoting into SQLite "identifier" quoting.

    The application back-quotes aliases that collide with reserved words
    (`out`, `lines`). MySQL and SQLite both accept a quoted identifier, but
    only with their own quote character, so the harness must translate or it
    would reject SQL that the real server runs happily. Escaped backticks
    (```` `` ````) become doubled double-quotes, which is how SQLite escapes one.
    """
    out: list[str] = []
    in_squote = in_dquote = False
    i = 0
    while i < len(sql):
        ch = sql[i]
        if in_squote:
            out.append(ch)
            if ch == "'":
                if i + 1 < len(sql) and sql[i + 1] == "'":
                    out.append("'")
                    i += 2
                    continue
                in_squote = False
            i += 1
            continue
        if in_dquote:
            out.append(ch)
            if ch == '"':
                in_dquote = False
            i += 1
            continue
        if ch == "'":
            in_squote = True
            out.append(ch)
            i += 1
            continue
        if ch == '"':
            in_dquote = True
            out.append(ch)
            i += 1
            continue
        if ch == "`":
            j = sql.find("`", i + 1)
            if j == -1:
                out.append(ch)
                i += 1
                continue
            body = sql[i + 1:j].replace("``", "`").replace('"', '""')
            out.append('"' + body + '"')
            i = j + 1
            continue
        out.append(ch)
        i += 1
    return "".join(out)


def translate(sql: str) -> str:
    """Translate a MySQL DML/expression statement for SQLite."""
    return _rewrite_functions(_backticks_to_quotes(strip_comments(sql).strip().rstrip(";")))


# ------------------------------------------------------------------------ DDL

_TYPE_SIMPLE = [
    (r"\bTINYINT\s*\(\s*\d+\s*\)", "INTEGER"),
    (r"\bSMALLINT\s*\(\s*\d+\s*\)", "INTEGER"),
    (r"\bMEDIUMINT\s*\(\s*\d+\s*\)", "INTEGER"),
    (r"\bBIGINT\s*\(\s*\d+\s*\)", "INTEGER"),
    (r"\bINT\s*\(\s*\d+\s*\)", "INTEGER"),
    (r"\bINTEGER\s*\(\s*\d+\s*\)", "INTEGER"),
    (r"\bTINYINT\b", "INTEGER"),
    (r"\bSMALLINT\b", "INTEGER"),
    (r"\bMEDIUMINT\b", "INTEGER"),
    (r"\bBIGINT\b", "INTEGER"),
    (r"\bINT\b(?!EGER)", "INTEGER"),
    (r"\bDECIMAL\s*\(\s*\d+\s*,\s*\d+\s*\)", "NUMERIC"),
    (r"\bNUMERIC\s*\(\s*\d+\s*,\s*\d+\s*\)", "NUMERIC"),
    (r"\bDOUBLE(\s*\(\s*\d+\s*,\s*\d+\s*\))?", "REAL"),
    (r"\bFLOAT(\s*\(\s*\d+\s*,\s*\d+\s*\))?", "REAL"),
    (r"\bVARCHAR\s*\(\s*\d+\s*\)", "TEXT"),
    (r"\bCHAR\s*\(\s*\d+\s*\)", "TEXT"),
    (r"\bVARBINARY\s*\(\s*\d+\s*\)", "BLOB"),
    (r"\bLONGTEXT\b|\bMEDIUMTEXT\b|\bTINYTEXT\b", "TEXT"),
    (r"\bLONGBLOB\b|\bMEDIUMBLOB\b|\bTINYBLOB\b", "BLOB"),
    (r"\bDATETIME\b", "TEXT"),
    (r"\bTIMESTAMP\b", "TEXT"),
    (r"\bJSON\b", "TEXT"),
    (r"\bBOOLEAN\b|\bBOOL\b", "INTEGER"),
]


def _column_def(col: str) -> str:
    """Translate one column definition line."""
    c = col.strip()
    if not c:
        return c

    # table constraints are passed through (translated by the caller)
    if re.match(r"^(PRIMARY\s+KEY|UNIQUE|CONSTRAINT|FOREIGN\s+KEY|KEY|INDEX|CHECK)\b", c, re.I):
        c = re.sub(r"^UNIQUE\s+KEY\s+\w+\s*\(", "UNIQUE (", c, flags=re.I)
        return c

    enum_match = re.search(r"\bENUM\s*\(([^)]*)\)", c, re.I)
    enum_values: list[str] | None = None
    if enum_match:
        opts = split_top_level(enum_match.group(1))
        enum_values = [o.strip() for o in opts]
        c = c[: enum_match.start()] + "TEXT" + c[enum_match.end():]

    c = re.sub(r"\bUNSIGNED\b", "", c, flags=re.I)
    c = re.sub(r"\s+CHARACTER\s+SET\s+\w+", "", c, flags=re.I)
    c = re.sub(r"\s+COLLATE\s+\w+", "", c, flags=re.I)
    c = re.sub(r"\s+ON\s+UPDATE\s+CURRENT_TIMESTAMP", "", c, flags=re.I)
    c = re.sub(r"\s+COMMENT\s+'(?:[^']|'')*'", "", c, flags=re.I)
    c = re.sub(r"\bAUTO_INCREMENT\b", "", c, flags=re.I)

    for pat, rep in _TYPE_SIMPLE:
        c = re.sub(pat, rep, c, flags=re.I)

    c = re.sub(r"\bDEFAULT\s+CURRENT_TIMESTAMP(\s*\(\s*\))?",
               "DEFAULT (datetime('now','localtime'))", c, flags=re.I)

    # AUTOINCREMENT is only legal on an INTEGER PRIMARY KEY
    is_pk = bool(re.search(r"\bPRIMARY\s+KEY\b", c, re.I))
    is_int = bool(re.match(r"^\s*\w+\s+INTEGER\b", c, re.I))
    if is_pk and is_int:
        c = re.sub(r"\bPRIMARY\s+KEY\b\s*", "PRIMARY KEY AUTOINCREMENT ", c, count=1, flags=re.I)
        c = re.sub(r"\s+NOT\s+NULL\b", "", c, flags=re.I)
        c = re.sub(r"\s+", " ", c).strip()

    if enum_values is not None:
        col_name = c.split()[0]
        allowed = ", ".join(enum_values)
        c = f"{c} CHECK ({col_name} IN ({allowed}))"
    return c


def translate_ddl(sql: str) -> str:
    """Translate MySQL CREATE TABLE / CREATE VIEW / DROP / ALTER into SQLite."""
    s = strip_comments(sql).strip().rstrip(";")
    head = (s.split(None, 2) + ["", "", ""])[:3]
    verb = head[0].upper()

    if verb == "CREATE" and head[1].upper() == "VIEW":
        return _rewrite_functions(s)
    if verb == "CREATE" and head[1].upper() == "DATABASE":
        return "SELECT 1"
    if verb == "DROP" and head[1].upper() == "DATABASE":
        return "SELECT 1"

    m = re.match(r"^(CREATE\s+TABLE)\s+(IF\s+NOT\s+EXISTS\s+)?([`\w.]+)\s*\((.*)\)\s*(ENGINE\b.*)?$",
                 s, re.I | re.S)
    if not m:
        return _rewrite_functions(s)

    prefix = "CREATE TABLE IF NOT EXISTS" if m.group(2) else "CREATE TABLE"
    table = m.group(3).replace("`", "")
    body = m.group(4)

    defs = split_top_level(body)

    # SQLite only auto-increments an inline `INTEGER PRIMARY KEY`. MySQL DDL in
    # this project always declares the key at table level, so remember it and
    # fold it into the owning column.
    pk_cols: list[str] = []
    for d in defs:
        m_pk = re.match(r"^PRIMARY\s+KEY\s*\(([^)]*)\)", d.strip(), re.I)
        if m_pk:
            pk_cols = [c.strip().strip("`") for c in m_pk.group(1).split(",")]
    single_int_pk = None
    if len(pk_cols) == 1:
        for d in defs:
            m_col = re.match(r"^`?(\w+)`?\s+(INT|INTEGER|BIGINT|INT\s+UNSIGNED|BIGINT\s+UNSIGNED)\b",
                             d.strip(), re.I)
            if m_col and m_col.group(1) == pk_cols[0]:
                single_int_pk = pk_cols[0]

    out: list[str] = []
    for d in defs:
        d = d.strip()
        if not d:
            continue
        if re.match(r"^(KEY|INDEX)\b", d, re.I) and not re.match(r"^(KEY|INDEX)\s*\(", d, re.I):
            continue  # SQLite has no inline index definitions
        m_pk = re.match(r"^PRIMARY\s+KEY\s*\(([^)]*)\)(.*)$", d, re.I)
        if m_pk:
            cols = [c.strip().strip("`") for c in m_pk.group(1).split(",")]
            if single_int_pk is not None:
                continue  # already inlined into the column definition
            out.append("PRIMARY KEY (" + ", ".join(cols) + ")" + m_pk.group(2))
            continue
        if re.match(r"^UNIQUE\s+KEY\b", d, re.I):
            d = re.sub(r"^UNIQUE\s+KEY\s+\w+", "UNIQUE", d, flags=re.I)
        col = _column_def(d)
        m_name = re.match(r"^`?(\w+)`?", d)
        if single_int_pk is not None and m_name and m_name.group(1) == single_int_pk:
            col = re.sub(r"\bNOT\s+NULL\b", "", col, flags=re.I)
            col = re.sub(r"\s+", " ", col).strip()
            col = re.sub(r"^(`?\w+`?\s+INTEGER)\b", r"\1 PRIMARY KEY AUTOINCREMENT", col, count=1, flags=re.I)
        out.append(col)

    return _rewrite_functions(f"{prefix} {table} (\n  " + ",\n  ".join(out) + "\n)")
