#!/usr/bin/env python3
"""Unit tests for the MySQL -> SQLite dialect bridge."""
from __future__ import annotations

import sys
import unittest

sys.path.insert(0, __file__.rsplit("/", 1)[0])

from sql_bridge import (  # noqa: E402
    mysql_date_format_to_strftime,
    split_top_level,
    strip_comments,
    translate,
    translate_ddl,
)


class TestSplit(unittest.TestCase):
    def test_simple(self):
        self.assertEqual(split_top_level("a, b, c"), ["a", "b", "c"])

    def test_nested(self):
        self.assertEqual(split_top_level("a, f(x, y), c"), ["a", "f(x, y)", "c"])

    def test_quoted_comma(self):
        self.assertEqual(split_top_level("'a,b', c"), ["'a,b'", "c"])

    def test_parens_in_enum(self):
        self.assertEqual(
            split_top_level("ENUM('a','b'), x"), ["ENUM('a','b')", "x"]
        )


class TestComments(unittest.TestCase):
    def test_line_comment(self):
        self.assertEqual(strip_comments("SELECT 1 -- hi\n"), "SELECT 1 \n")

    def test_block_comment(self):
        self.assertEqual(strip_comments("SELECT /* x */ 1"), "SELECT   1")

    def test_comment_chars_in_string(self):
        self.assertEqual(strip_comments("SELECT '-- not a comment'"), "SELECT '-- not a comment'")


class TestExpressions(unittest.TestCase):
    def test_concat(self):
        self.assertIn("||", translate("SELECT CONCAT(a, ' ', b) FROM t"))

    def test_concat_nested(self):
        out = translate("SELECT CONCAT(a, IFNULL(b, 'x')) FROM t")
        self.assertIn("||", out)
        self.assertIn("ifnull", out)
        self.assertNotIn("CONCAT", out.upper())

    def test_datediff(self):
        out = translate("SELECT DATEDIFF(CURDATE(), created_at) FROM t")
        self.assertIn("julianday", out)
        self.assertNotIn("DATEDIFF", out.upper())

    def test_date_sub(self):
        out = translate("SELECT * FROM t WHERE d >= DATE_SUB(NOW(), INTERVAL 30 DAY)")
        self.assertIn("datetime(", out)
        self.assertNotIn("DATE_SUB", out.upper())

    def test_date_format(self):
        out = translate("SELECT DATE_FORMAT(d, '%Y-%m') FROM t")
        self.assertIn("strftime('%Y-%m'", out)

    def test_last_insert_id(self):
        self.assertIn("last_insert_rowid()", translate("SELECT LAST_INSERT_ID()"))

    def test_limit_offset(self):
        self.assertIn("LIMIT 10 OFFSET 5", translate("SELECT * FROM t LIMIT 5, 10"))

    def test_cast_signed(self):
        self.assertIn("CAST(x AS INTEGER)", translate("SELECT CAST(x AS SIGNED)"))

    def test_boolean_literals(self):
        out = translate("SELECT * FROM t WHERE a = TRUE AND b = FALSE")
        self.assertIn("= 1", out)
        self.assertIn("= 0", out)

    def test_date_format_map(self):
        self.assertEqual(mysql_date_format_to_strftime("%Y-%m-%d"), "%Y-%m-%d")
        self.assertEqual(mysql_date_format_to_strftime("%d/%m/%Y"), "%d/%m/%Y")


class TestDDL(unittest.TestCase):
    def test_autoincrement_pk(self):
        out = translate_ddl(
            """CREATE TABLE t (
              id INT UNSIGNED NOT NULL,
              name VARCHAR(40) NOT NULL,
              PRIMARY KEY (id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"""
        )
        self.assertIn("id INTEGER PRIMARY KEY AUTOINCREMENT", out)
        self.assertNotIn("ENGINE", out)
        self.assertNotIn("UNSIGNED", out)

    def test_enum_becomes_check(self):
        out = translate_ddl(
            """CREATE TABLE t (
              id INT AUTO_INCREMENT PRIMARY KEY,
              role ENUM('a','b') NOT NULL DEFAULT 'a'
            ) ENGINE=InnoDB;"""
        )
        self.assertIn("CHECK (role IN ('a', 'b'))", out)
        self.assertNotIn("ENUM", out.upper())

    def test_inline_key_dropped(self):
        out = translate_ddl(
            """CREATE TABLE t (
              id INT AUTO_INCREMENT PRIMARY KEY,
              sku VARCHAR(20) NOT NULL,
              KEY idx_sku (sku)
            ) ENGINE=InnoDB;"""
        )
        self.assertNotIn("KEY idx_sku", out)
        self.assertIn("sku TEXT NOT NULL", out)

    def test_unique_key(self):
        out = translate_ddl(
            """CREATE TABLE t (
              id INT AUTO_INCREMENT PRIMARY KEY,
              sku VARCHAR(20) NOT NULL,
              UNIQUE KEY uq_sku (sku)
            ) ENGINE=InnoDB;"""
        )
        self.assertIn("UNIQUE (sku)", out)

    def test_foreign_key_kept(self):
        out = translate_ddl(
            """CREATE TABLE t (
              id INT AUTO_INCREMENT PRIMARY KEY,
              cat_id INT UNSIGNED NULL,
              CONSTRAINT fk_cat FOREIGN KEY (cat_id) REFERENCES categories(id)
            ) ENGINE=InnoDB;"""
        )
        self.assertIn("FOREIGN KEY (cat_id) REFERENCES categories(id)", out)

    def test_comments_removed_from_ddl(self):
        out = translate_ddl(
            """CREATE TABLE t (
              id INT AUTO_INCREMENT PRIMARY KEY, -- the id
              name VARCHAR(20) NOT NULL          -- the name
            ) ENGINE=InnoDB;"""
        )
        self.assertNotIn("the id", out)
        self.assertIn("name TEXT NOT NULL", out)

    def test_decimal(self):
        out = translate_ddl(
            "CREATE TABLE t (id INT AUTO_INCREMENT PRIMARY KEY, amt DECIMAL(14,2) NOT NULL DEFAULT 0.00) ENGINE=InnoDB;"
        )
        self.assertIn("amt NUMERIC NOT NULL DEFAULT 0.00", out)

    def test_created_at_default(self):
        out = translate_ddl(
            "CREATE TABLE t (id INT AUTO_INCREMENT PRIMARY KEY, c DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB;"
        )
        self.assertIn("datetime('now','localtime')", out)


if __name__ == "__main__":
    unittest.main(verbosity=2)
