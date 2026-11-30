<?php
declare(strict_types=1);

namespace MobiStock\Services;

use MobiStock\Core\Database;

/**
 * Gap-free document numbers (invoice, purchase bill, return).
 *
 * The legacy application read MAX(id)+1, which produced duplicate invoice
 * numbers whenever a row was deleted. Here the counter lives in its own row
 * and is advanced with SELECT ... FOR UPDATE inside the business transaction.
 */
final class Sequences
{
    /**
     * Reserve the next number for a document type.
     *
     * Must be called inside Database::transaction() so the row lock is held
     * until the document is committed.
     */
    public static function next(string $docType, string $prefix = ''): string
    {
        $row = Database::first(
            'SELECT doc_type, prefix, next_no FROM document_sequences WHERE doc_type = ? FOR UPDATE',
            [$docType]
        );

        if ($row === null) {
            $prefix = $prefix !== '' ? $prefix : strtoupper(substr($docType, 0, 3));
            Database::execute(
                'INSERT INTO document_sequences (doc_type, prefix, next_no) VALUES (?, ?, 1)',
                [$docType, $prefix]
            );
            $next = 1;
        } else {
            $prefix = $row['prefix'];
            $next = (int) $row['next_no'];
        }

        Database::execute(
            'UPDATE document_sequences SET next_no = ? WHERE doc_type = ?',
            [$next + 1, $docType]
        );

        return sprintf('%s-%05d', $prefix, $next);
    }

    public static function peek(string $docType): int
    {
        $value = Database::scalar(
            'SELECT next_no FROM document_sequences WHERE doc_type = ?',
            [$docType]
        );
        return (int) ($value ?? 1);
    }
}
