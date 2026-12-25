<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\Models\Facility;
use Illuminate\Validation\Rule;
use Livewire\Form;

final class FacilityForm extends Form
{
    public const FEATURE_SLOTS = 4;

    public const IMAGE_SLOTS = 4;

    /**
     * Exact whitelist synced from resources/views/components/public/icon.blade.php.
     *
     * @var list<string>
     */
    public const ALLOWED_ICONS = [
        'search',
        'menu',
        'x',
        'chevron-up',
        'chevron-down',
        'chevron-left',
        'chevron-right',
        'arrow-right',
        'arrow-left',
        'external-link',
        'map-pin',
        'phone',
        'mail',
        'clock',
        'calendar',
        'eye',
        'building-2',
        'briefcase',
        'shield-check',
        'leaf',
        'users',
        'book-open',
        'file-text',
        'download',
        'star',
        'check-circle',
        'alert-circle',
        'accessibility',
        'zoom-in',
        'zoom-out',
        'contrast',
        'eye-off',
        'link-2',
        'rotate-ccw',
        'instagram',
        'youtube',
        'linkedin',
        'message-circle',
        'globe',
        'newspaper',
        'compass',
        'trending-up',
        'send',
        'layers',
        'handshake',
        'check',
        'sparkles',
        'award',
        'zap',
        'target',
    ];

    public string $badge_location_id = '';

    public string $badge_location_en = '';

    public string $badge_category_id = '';

    public string $badge_category_en = '';

    public string $title_id = '';

    public string $title_en = '';

    public string $description_id = '';

    public string $description_en = '';

    public int $sort_order = 0;

    public bool $is_active = true;

    /**
     * @var list<array{icon: string, label_id: string, label_en: string}>
     */
    public array $features = [];

    /**
     * @var list<string|null>
     */
    public array $existing_images = [];

    /**
     * @var list<mixed>
     */
    public array $image_uploads = [];

    /**
     * @var list<bool>
     */
    public array $remove_images = [];

    /**
     * @return array<string, list<mixed>>
     */
    public function rulesFor(): array
    {
        $rules = [
            'badge_location_id' => ['required', 'string', 'max:120'],
            'badge_location_en' => ['nullable', 'string', 'max:120'],
            'badge_category_id' => ['required', 'string', 'max:120'],
            'badge_category_en' => ['nullable', 'string', 'max:120'],
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'description_id' => ['required', 'string', 'max:5000'],
            'description_en' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['integer', 'min:0', 'max:99999'],
            'is_active' => ['boolean'],
        ];

        for ($i = 0; $i < self::FEATURE_SLOTS; $i++) {
            $rules["features.{$i}.icon"] = ['required', 'string', Rule::in(self::ALLOWED_ICONS)];
            $rules["features.{$i}.label_id"] = ['nullable', 'string', 'max:160'];
            $rules["features.{$i}.label_en"] = ['nullable', 'string', 'max:160'];
        }

        for ($i = 0; $i < self::IMAGE_SLOTS; $i++) {
            $rules["remove_images.{$i}"] = ['boolean'];
            $rules["image_uploads.{$i}"] = [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ];
        }

        return $rules;
    }

    public function fillFromModel(Facility $facility): void
    {
        $this->badge_location_id = $facility->badge_location_id;
        $this->badge_location_en = (string) ($facility->badge_location_en ?? '');
        $this->badge_category_id = $facility->badge_category_id;
        $this->badge_category_en = (string) ($facility->badge_category_en ?? '');
        $this->title_id = $facility->title_id;
        $this->title_en = (string) ($facility->title_en ?? '');
        $this->description_id = $facility->description_id;
        $this->description_en = (string) ($facility->description_en ?? '');
        $this->sort_order = $facility->sort_order;
        $this->is_active = $facility->is_active;

        $modelFeatures = is_array($facility->features) ? array_values(array_filter($facility->features, 'is_array')) : [];
        $this->features = [];
        for ($i = 0; $i < self::FEATURE_SLOTS; $i++) {
            $row = $modelFeatures[$i] ?? [];
            $icon = is_string($row['icon'] ?? null) && in_array($row['icon'], self::ALLOWED_ICONS, true)
                ? $row['icon']
                : 'check-circle';
            $this->features[] = [
                'icon' => $icon,
                'label_id' => is_string($row['label_id'] ?? null) ? $row['label_id'] : '',
                'label_en' => is_string($row['label_en'] ?? null) ? $row['label_en'] : '',
            ];
        }

        $modelImages = is_array($facility->images) ? array_values(array_filter($facility->images, 'is_string')) : [];
        $this->existing_images = [];
        $this->image_uploads = [];
        $this->remove_images = [];
        for ($i = 0; $i < self::IMAGE_SLOTS; $i++) {
            $this->existing_images[] = $modelImages[$i] ?? null;
            $this->image_uploads[] = null;
            $this->remove_images[] = false;
        }
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->sort_order = 0;
        $this->is_active = true;
        $this->features = [];
        for ($i = 0; $i < self::FEATURE_SLOTS; $i++) {
            $this->features[] = [
                'icon' => 'check-circle',
                'label_id' => '',
                'label_en' => '',
            ];
        }

        $this->existing_images = array_fill(0, self::IMAGE_SLOTS, null);
        $this->image_uploads = array_fill(0, self::IMAGE_SLOTS, null);
        $this->remove_images = array_fill(0, self::IMAGE_SLOTS, false);
    }

    /**
     * @return list<array{icon: string, label_id: string, label_en: string}>
     */
    public function normalizedFeatures(): array
    {
        $normalized = [];

        for ($i = 0; $i < self::FEATURE_SLOTS; $i++) {
            $row = $this->features[$i] ?? [];
            $labelId = trim((string) ($row['label_id'] ?? ''));
            $labelEn = trim((string) ($row['label_en'] ?? ''));

            if ($labelId === '' && $labelEn === '') {
                continue;
            }

            $icon = (string) ($row['icon'] ?? 'check-circle');
            if (! in_array($icon, self::ALLOWED_ICONS, true)) {
                $icon = 'check-circle';
            }

            $normalized[] = [
                'icon' => $icon,
                'label_id' => $labelId,
                'label_en' => $labelEn,
            ];
        }

        return $normalized;
    }
}
