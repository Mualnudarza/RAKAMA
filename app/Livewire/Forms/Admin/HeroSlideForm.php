<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\Models\HeroSlide;
use Livewire\Form;

final class HeroSlideForm extends Form
{
    use ValidatesSafeUrl;

    public string $title_id = '';

    public string $title_en = '';

    public string $subtitle_id = '';

    public string $subtitle_en = '';

    public string $cta_label_id = '';

    public string $cta_label_en = '';

    public string $cta_url = '';

    public int $sort_order = 0;

    public bool $is_active = true;

    public ?string $existing_image_path = null;

    public mixed $image = null;

    /**
     * @return array<string, list<mixed>>
     */
    public function rulesFor(bool $isEditing): array
    {
        $imageRules = [
            $isEditing ? 'nullable' : 'required',
            'image',
            'mimes:jpg,jpeg,png,webp',
            'mimetypes:image/jpeg,image/png,image/webp',
            'max:2048',
        ];

        return [
            'title_id' => ['required', 'string', 'max:180'],
            'title_en' => ['nullable', 'string', 'max:180'],
            'subtitle_id' => ['nullable', 'string', 'max:1000'],
            'subtitle_en' => ['nullable', 'string', 'max:1000'],
            'cta_label_id' => ['nullable', 'string', 'max:80'],
            'cta_label_en' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255', $this->safeUrlRule(true)],
            'sort_order' => ['integer', 'min:0', 'max:99999'],
            'is_active' => ['boolean'],
            'image' => $imageRules,
        ];
    }

    public function fillFromModel(HeroSlide $slide): void
    {
        $this->title_id = $slide->title_id;
        $this->title_en = (string) ($slide->title_en ?? '');
        $this->subtitle_id = (string) ($slide->subtitle_id ?? '');
        $this->subtitle_en = (string) ($slide->subtitle_en ?? '');
        $this->cta_label_id = (string) ($slide->cta_label_id ?? '');
        $this->cta_label_en = (string) ($slide->cta_label_en ?? '');
        $this->cta_url = (string) ($slide->cta_url ?? '');
        $this->sort_order = $slide->sort_order;
        $this->is_active = $slide->is_active;
        $this->existing_image_path = $slide->image_path;
        $this->image = null;
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->is_active = true;
        $this->sort_order = 0;
    }
}
