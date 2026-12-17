<?php

namespace App\Models\Concerns;

/**
 * Returns the Arabic column when the app is in Arabic and that column is filled,
 * otherwise the default (English) column.
 */
trait HasLocalizedAttributes
{
    protected function localized(string $column): ?string
    {
        if (app()->getLocale() === 'ar') {
            $arabic = $this->getAttribute($column.'_ar');
            if (filled($arabic)) {
                return $arabic;
            }
        }

        return $this->getAttribute($column);
    }
}
