#!/usr/bin/env python3
"""
MySQL wire-protocol server backed by SQLite.

MobiStock needs a real MySQL endpoint. Real `mysqld` cannot be installed in this
sandbox (no sudo, locked apt), so this process speaks the MySQL client/server
protocol (via mysql-mimic) and executes statements against SQLite through
SQLAlchemy. PHP talks to it with the stock `pdo_mysql` driver -- the same code
path used against a production MySQL 8 server.

Translation SQLite -> MySQL semantics:
  - AUTO_INCREMENT primary keys  -> INTEGER PRIMARY KEY AUTOINCREMENT
  - ENUM(...)                    -> TEXT + CHECK (col IN (...))
  - DATEDIFF(a, b)               -> julianday(a) - julianday(b)
  - DATE_SUB/DATE_ADD(x, INTERVAL n UNIT) -> datetime(x, '...')
  - CURDATE()                    -> date('now','localtime')
  - NOW()                        -> datetime('now','localtime')
  - CONCAT(...)                  -> (a || b || ...)
  - LAST_INSERT_ID()             -> last_insert_rowid()
  - ENGINE / CHARSET / COLLATE clauses are stripped
"""
from __future__ import annotations

import asyncio
import logging
import os
import re
import sys

sys.path.insert(0, os.environ.get("PYLIBS", "/tmp/pylibs"))
sys.path.insert(0, os.path.dirname(os.path.abspath(__file__)))

from sqlalchemy import create_engine, event, text  # noqa: E402
from sqlalchemy.engine import Engine  # noqa: E402

from mysql_mimic import MysqlServer, Session  # noqa: E402
from mysql_mimic.session import Query  # noqa: E402
from sqlglot import expressions as exp  # noqa: E402
from sql_bridge import translate, translate_ddl  # noqa: E402
from sqlglot.executor import execute  # noqa: E402
from mysql_mimic.results import ResultColumn  # noqa: E402
from mysql_mimic.types import ColumnType  # noqa: E402
from mysql_mimic.errors import MysqlError  # noqa: E402

logging.basicConfig(level=logging.INFO, format="%(asctime)s %(levelname)s %(message)s")
log = logging.getLogger("mysqlite")

DB_PATH = os.environ.get("MYSQLITE_DB", "/tmp/phpv/mobistock.sqlite3")
PORT = int(os.environ.get("MYSQLITE_PORT", "3306"))


# Translation lives in sql_bridge.py so it can be unit-tested on its own.
# ---------------------------------------------------------------- translation

# Spoken by MySQL clients for transaction control. Handled before parsing so
# START TRANSACTION / BEGIN WORK / COMMIT WORK all take the same path.
TXN_RE = re.compile(
    r"^(START\s+TRANSACTION|BEGIN(\s+WORK)?|COMMIT|ROLLBACK)"
    r"(\s+(WORK|AND\s+(NO\s+)?CHAIN|NO\s+RELEASE))*$",
    re.I,
)

# ---------------------------------------------------------------- session
_ENGINES: dict[str, Engine] = {}


def engine() -> Engine:
    if "e" not in _ENGINES:
        eng = create_engine(f"sqlite:///{DB_PATH}", future=True,
                            connect_args={"check_same_thread": False, "timeout": 30},
                            pool_size=8, max_overflow=16)

        @event.listens_for(eng, "connect")
        def _pragmas(dbapi_conn, _):
            cur = dbapi_conn.cursor()
            cur.execute("PRAGMA journal_mode=WAL")
            cur.execute("PRAGMA foreign_keys=ON")
            cur.execute("PRAGMA busy_timeout=30000")
            cur.close()

        _ENGINES["e"] = eng
    return _ENGINES["e"]


class SQLiteSession(Session):
    """
    A session owns one SQLite connection for its whole lifetime so that
    BEGIN / COMMIT / ROLLBACK behave like they do on a real MySQL server:
    statements inside a transaction are invisible to other sessions until
    commit, and ROLLBACK really undoes them.
    """

    def __init__(self) -> None:
        super().__init__()
        self._db = None
        self._txn = False
        self._lock = asyncio.Lock()
        # transaction statements must reach this class, not the no-op
        # middlewares that mysql-mimic ships by default
        self.middlewares = [
            m for m in self.middlewares
            if m.__name__ not in {
                "_begin_middleware",
                "_commit_middleware",
                "_rollback_middleware",
                # SET is handled in query(); mimic's version rejects MySQL
                # session variables that have no meaning for SQLite
                # (FOREIGN_KEY_CHECKS, sql_mode, wait_timeout, ...)
                "_set_middleware",
                "_set_var_middleware",
                "_show_middleware",
            }
        ]

    # ------------------------------------------------------------- plumbing
    def _dbapi(self):
        if self._db is None:
            self._db = engine().raw_connection()
            cur = self._db.cursor()
            cur.execute("PRAGMA foreign_keys=ON")
            cur.execute("PRAGMA busy_timeout=30000")
            cur.close()
        return self._db

    async def init(self, connection) -> None:
        await super().init(connection)
        self._dbapi()

    async def close(self) -> None:
        if self._db is not None:
            try:
                self._db.rollback()
                self._db.close()
            except Exception:  # noqa: BLE001
                pass
            self._db = None
        await super().close()

    # ------------------------------------------------------------ execution
    def _execute(self, sql: str):
        cur = self._dbapi().cursor()
        try:
            cur.execute(sql)
            if cur.description:
                rows = [tuple(r) for r in cur.fetchall()]
                names = [d[0] for d in cur.description]
                return rows, names
            return None
        finally:
            cur.close()

    async def _static_query_middleware(self, q: Query):
        """
        mysql-mimic evaluates FROM-less SELECTs with sqlglot's own executor.
        That executor does not understand MySQL functions like DATE_SUB or
        LAST_INSERT_ID, so fall through to the real database instead.
        """
        if isinstance(q.expression, exp.Select) and not any(
            q.expression.args.get(a)
            for a in set(exp.Select.arg_types) - {"expressions", "limit", "hint"}
        ):
            try:
                result = execute(q.expression)
                return result.rows, result.columns
            except Exception:  # noqa: BLE001
                return await q.next()
        return await q.next()

    async def query(self, expression, sql, attrs):
        stmt = sql.strip().rstrip(";")

        # mysql_mimic hands over the raw text including comments; a leading
        # /* ... */ block would otherwise hide the real verb from the guards
        # below. Strip block comments (outside quotes) before inspecting.
        stmt = re.sub(r"/\*.*?\*/", " ", stmt, flags=re.S).strip()
        # drop leading -- line comments
        while stmt.startswith("--"):
            nl = stmt.find("\n")
            if nl == -1:
                stmt = ""
                break
            stmt = stmt[nl + 1 :].strip()
        if not stmt:
            return None

        # Transaction control -- handled here (not via sqlglot) so that
        # START TRANSACTION / BEGIN WORK / COMMIT WORK all behave correctly.
        if TXN_RE.match(stmt):
            word = stmt.split()[0].upper()
            async with self._lock:
                if word in {"START", "BEGIN"}:
                    self._execute("BEGIN")
                    self._txn = True
                    log.info("SQL: BEGIN")
                elif word == "COMMIT":
                    self._execute("COMMIT")
                    self._txn = False
                    log.info("SQL: COMMIT")
                else:
                    self._execute("ROLLBACK")
                    self._txn = False
                    log.info("SQL: ROLLBACK")
            return None

        # SET FOREIGN_KEY_CHECKS / SET NAMES / SET sql_mode ... : session
        # settings that have no SQLite equivalent. Accept and ignore.
        if stmt.upper().startswith("SET "):
            return None

        # MySQL allows a comma-separated list in one DROP statement. SQLite
        # does not, so run it once per object.
        m_drop = re.match(r"^DROP\s+(TABLE|VIEW)\s+(IF\s+EXISTS\s+)?(.+)$", stmt, re.I | re.S)
        if m_drop and "," in m_drop.group(3):
            kind, ifx, names = m_drop.group(1), m_drop.group(2) or "", m_drop.group(3)
            async with self._lock:
                for name in [n.strip() for n in names.split(",") if n.strip()]:
                    try:
                        self._execute(f"DROP {kind} {ifx}{name}")
                        if not self._txn:
                            self._dbapi().commit()
                    except Exception:  # noqa: BLE001
                        pass
            log.info("SQL: DROP %s (multi)", kind)
            return None

        head = (stmt.split(None, 1) or [""])[0].upper()
        py = translate_ddl(stmt) if head in {"CREATE", "DROP", "ALTER"} else translate(stmt)

        async with self._lock:
            try:
                out = self._execute(py)
                if not self._txn:
                    self._dbapi().commit()
            except Exception as exc:  # noqa: BLE001
                msg = str(exc).split("\n")[0][:300]
                log.warning("SQL ERROR: %s | %s", msg, py.replace("\n", " ")[:200])
                raise MysqlError(msg) from exc

        log.info("SQL: %s", stmt.replace("\n", " ")[:150])
        if out is None:
            return None
        rows, names = out
        return rows, [ResultColumn(n, ColumnType.STRING) for n in names]

    # --------------------------------------------------------- transactions
    # BEGIN / COMMIT / ROLLBACK are handled at the top of query() so that every
    # spelling the MySQL clients emit is intercepted.

    async def schema(self):
        schema = {}
        conn = self._dbapi()
        cur = conn.cursor()
        cur.execute("SELECT name FROM sqlite_master WHERE type='table' "
                    "AND name NOT LIKE 'sqlite_%' ORDER BY name")
        tables = [r[0] for r in cur.fetchall()]
        for t in tables:
            cur.execute(f'PRAGMA table_info("{t}")')
            schema[t] = {c[1]: (c[2] or "TEXT") for c in cur.fetchall()}
        cur.close()
        return {"mobistock": schema}


async def main():
    os.makedirs(os.path.dirname(DB_PATH) or ".", exist_ok=True)
    server = MysqlServer(session_factory=SQLiteSession, host="0.0.0.0", port=PORT)
    log.info("MySQL-protocol server on 0.0.0.0:%s -> sqlite %s", PORT, DB_PATH)
    await server.start_server()
    await server.serve_forever()


if __name__ == "__main__":
    try:
        asyncio.run(main())
    except KeyboardInterrupt:
        pass
