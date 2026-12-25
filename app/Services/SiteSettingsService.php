<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

final class SiteSettingsService
{
    public const CACHE_KEY = 'rakama.site_settings.all';

    private const CACHE_TTL_SECONDS = 3600;

    /**
     * In-memory request cache so repeated calls within a single request hit RAM once.
     *
     * @var array<string, array{group: string, key: string, value_id: string|null, value_en: string|null, type: string}>|null
     */
    private ?array $memoryCache = null;

    public function get(string $key, ?string $default = null): string
    {
        $all = $this->loadAll();
        $entry = $all[$key] ?? null;

        if ($entry === null) {
            return $default ?? '';
        }

        $value = $entry['value_id'];

        return ($value !== null && trim($value) !== '') ? $value : ($default ?? '');
    }

    public function localized(string $key, ?string $default = null): string
    {
        $all = $this->loadAll();
        $entry = $all[$key] ?? null;

        if ($entry === null) {
            return $default ?? '';
        }

        $locale = app()->getLocale();

        if ($locale === 'en') {
            $english = $entry['value_en'] ?? null;
            if ($english !== null && trim($english) !== '') {
                return $english;
            }
        }

        $indonesian = $entry['value_id'] ?? null;

        return ($indonesian !== null && trim($indonesian) !== '') ? $indonesian : ($default ?? '');
    }

    /**
     * @return array<string, list<array{group: string, key: string, value_id: string|null, value_en: string|null, type: string}>>
     */
    public function allGrouped(): array
    {
        $grouped = [];

        foreach ($this->loadAll() as $entry) {
            $grouped[$entry['group']][] = $entry;
        }

        return $grouped;
    }

    public function set(
        string $key,
        ?string $valueId,
        ?string $valueEn = null,
        string $group = 'general',
        string $type = 'text',
    ): SiteSetting {
        $setting = SiteSetting::query()->updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value_id' => $valueId,
                'value_en' => $valueEn,
                'type' => $type,
            ]
        );

        $this->flush();

        return $setting;
    }

    public function flush(): void
    {
        $this->memoryCache = null;

        try {
            Cache::forget(self::CACHE_KEY);
        } catch (Throwable) {
            // Ignore cache driver issues during bootstrap/testing.
        }
    }

    /**
     * @return array<string, array{group: string, key: string, value_id: string|null, value_en: string|null, type: string}>
     */
    private function loadAll(): array
    {
        if ($this->memoryCache !== null) {
            return $this->memoryCache;
        }

        try {
            if (! Schema::hasTable('site_settings')) {
                return [];
            }

            /** @var array<string, array{group: string, key: string, value_id: string|null, value_en: string|null, type: string}> $rows */
            $rows = Cache::remember(
                self::CACHE_KEY,
                self::CACHE_TTL_SECONDS,
                static function (): array {
                    $result = [];
                    $settings = SiteSetting::query()
                        ->orderBy('group')
                        ->orderBy('key')
                        ->get(['group', 'key', 'value_id', 'value_en', 'type']);

                    foreach ($settings as $setting) {
                        $result[$setting->key] = [
                            'group' => $setting->group,
                            'key' => $setting->key,
                            'value_id' => $setting->value_id,
                            'value_en' => $setting->value_en,
                            'type' => $setting->type,
                        ];
                    }

                    return $result;
                }
            );

            $this->memoryCache = $rows;

            return $rows;
        } catch (Throwable) {
            return [];
        }
    }
}
