<?php

namespace App\Services;

use Closure;
use Illuminate\Support\Facades\Cache;

/**
 * Versioned cache for catalog data.
 *
 * Every key is prefixed with a version number. flush() just bumps the
 * version, which instantly invalidates everything without needing cache
 * tags – so it works with the file and database drivers used on XAMPP.
 */
class CatalogCache
{
    private const VERSION_KEY = 'catalog:version';

    private ?int $version = null;

    public function remember(string $key, Closure $callback, ?int $ttl = null): mixed
    {
        return Cache::remember($this->key($key), $ttl ?? (int) config('shop.cache_ttl', 3600), $callback);
    }

    public function flush(): void
    {
        $this->version = $this->version() + 1;
        Cache::forever(self::VERSION_KEY, $this->version);
    }

    private function key(string $key): string
    {
        return 'catalog:v'.$this->version().':'.$key;
    }

    private function version(): int
    {
        return $this->version ??= (int) Cache::rememberForever(self::VERSION_KEY, fn () => 1);
    }
}
