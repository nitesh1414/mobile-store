<?php
declare(strict_types=1);

namespace MobiStock\Services;

use RuntimeException;

/** A safe, user-facing error raised while inspecting or applying a legacy dump. */
final class LegacyMigrationException extends RuntimeException
{
}
