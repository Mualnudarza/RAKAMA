<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use Closure;

trait ValidatesSafeUrl
{
    /**
     * Allow only http(s) absolute URLs, or optionally safe relative paths starting with a single slash.
     */
    protected function safeUrlRule(bool $allowRelative = false): Closure
    {
        return static function (string $attribute, mixed $value, Closure $fail) use ($allowRelative): void {
            if ($value === null || $value === '') {
                return;
            }

            if (! is_string($value)) {
                $fail('URL tidak valid.');

                return;
            }

            $trimmed = trim($value);
            $normalized = (string) preg_replace('/[\x00-\x20\x7f]+/', '', $trimmed);

            if ($allowRelative && str_starts_with($normalized, '/') && ! str_starts_with($normalized, '//')) {
                return;
            }

            if (preg_match('#^https?://#i', $trimmed) === 1 && filter_var($trimmed, FILTER_VALIDATE_URL) !== false) {
                return;
            }

            $fail($allowRelative
                ? 'URL harus diawali http://, https://, atau path relatif /.'
                : 'URL harus diawali http:// atau https://.');
        };
    }

    protected function escapeLike(string $value): string
    {
        return addcslashes($value, '\\%_');
    }
}
