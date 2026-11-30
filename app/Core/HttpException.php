<?php
declare(strict_types=1);

namespace MobiStock\Core;

use RuntimeException;

/**
 * An HTTP-level failure raised by controllers and services. The front
 * controller turns these into an error page (or JSON for AJAX callers).
 */
final class HttpException extends RuntimeException
{
    public function __construct(public readonly int $status, string $message)
    {
        parent::__construct($message);
    }
}
