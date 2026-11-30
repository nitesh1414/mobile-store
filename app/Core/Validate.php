<?php
declare(strict_types=1);

namespace MobiStock\Core;

/**
 * Minimal validation helper. Collects human-readable errors instead of throwing
 * on the first one, so forms can show everything that needs fixing at once.
 */
final class Validate
{
    /** @var array<string, string> */
    private array $errors = [];

    /** @param array<string, mixed> $data */
    public function __construct(private readonly array $data)
    {
    }

    public function required(string $field, string $label): self
    {
        $value = $this->data[$field] ?? null;
        if ($value === null || (is_string($value) && trim($value) === '')
            || (is_array($value) && $value === [])) {
            $this->errors[$field] = $label . ' is required.';
        }
        return $this;
    }

    public function email(string $field, string $label): self
    {
        $value = (string) ($this->data[$field] ?? '');
        if ($value !== '' && filter_var($value, FILTER_VALIDATE_EMAIL) === false) {
            $this->errors[$field] = $label . ' must be a valid email address.';
        }
        return $this;
    }

    public function numeric(string $field, string $label, float $min = 0.0): self
    {
        $value = $this->data[$field] ?? null;
        if ($value !== null && $value !== '' && !is_numeric($value)) {
            $this->errors[$field] = $label . ' must be a number.';
        } elseif (is_numeric($value) && (float) $value < $min) {
            $this->errors[$field] = $label . ' cannot be less than ' . $min . '.';
        }
        return $this;
    }

    public function minLength(string $field, string $label, int $length): self
    {
        $value = (string) ($this->data[$field] ?? '');
        if ($value !== '' && mb_strlen($value) < $length) {
            $this->errors[$field] = $label . ' must be at least ' . $length . ' characters.';
        }
        return $this;
    }

    public function in(string $field, string $label, array $allowed): self
    {
        $value = $this->data[$field] ?? null;
        if ($value !== null && $value !== '' && !in_array($value, $allowed, true)) {
            $this->errors[$field] = $label . ' is not valid.';
        }
        return $this;
    }

    public function regex(string $field, string $label, string $pattern, string $hint): self
    {
        $value = (string) ($this->data[$field] ?? '');
        if ($value !== '' && !preg_match($pattern, $value)) {
            $this->errors[$field] = $label . ' ' . $hint;
        }
        return $this;
    }

    public function fails(): bool
    {
        return $this->errors !== [];
    }

    /** @return array<string, string> */
    public function errors(): array
    {
        return $this->errors;
    }
}
