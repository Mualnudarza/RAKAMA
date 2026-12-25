<?php

declare(strict_types=1);

namespace App\Models\Concerns;

trait HasLocalizedAttributes
{
    /**
     * Retrieve the localized attribute value for the active locale,
     * falling back to the Indonesian (`_id`) column when empty.
     */
    public function localized(string $attribute): string
    {
        $locale = app()->getLocale();
        $allowed = in_array($locale, ['id', 'en'], true) ? $locale : 'id';

        $localizedKey = "{$attribute}_{$allowed}";
        $value = $this->getAttribute($localizedKey);

        if (is_string($value) && trim($value) !== '') {
            return $value;
        }

        $fallback = $this->getAttribute("{$attribute}_id");

        return is_string($fallback) ? $fallback : '';
    }
}
