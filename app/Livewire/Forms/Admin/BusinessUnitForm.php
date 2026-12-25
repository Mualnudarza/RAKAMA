<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\Models\BusinessUnit;
use Illuminate\Validation\Rule;
use Livewire\Form;

final class BusinessUnitForm extends Form
{
    use ValidatesSafeUrl;

    public ?int $category_id = null;

    public string $slug = '';

    public string $entity_type = BusinessUnit::TYPE_LEGAL_ENTITY;

    public string $name_id = '';

    public string $name_en = '';

    public string $summary_id = '';

    public string $summary_en = '';

    public string $description_id = '';

    public string $description_en = '';

    public string $external_url = '';

    public string $email = '';

    public string $phone = '';

    public string $address = '';

    public bool $is_featured = false;

    public bool $is_published = true;

    public int $sort_order = 0;

    public ?string $existing_logo_path = null;

    public mixed $logo = null;

    public bool $remove_logo = false;

    public ?string $existing_cover_image = null;

    public mixed $cover_image = null;

    public bool $remove_cover_image = false;

    /**
     * @return array<string, list<mixed>>
     */
    public function rulesFor(?int $editingId = null): array
    {
        return [
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where('type', 'business_unit'),
            ],
            'slug' => [
                'required',
                'string',
                'max:160',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('business_units', 'slug')->ignore($editingId),
            ],
            'entity_type' => ['required', 'string', Rule::in(BusinessUnit::ENTITY_TYPES)],
            'name_id' => ['required', 'string', 'max:180'],
            'name_en' => ['nullable', 'string', 'max:180'],
            'summary_id' => ['nullable', 'string', 'max:1000'],
            'summary_en' => ['nullable', 'string', 'max:1000'],
            'description_id' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'external_url' => ['nullable', 'string', 'max:255', $this->safeUrlRule(false)],
            'email' => ['nullable', 'email', 'max:191'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:500'],
            'is_featured' => ['boolean'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:99999'],
            'logo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ],
            'cover_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ],
        ];
    }

    public function fillFromModel(BusinessUnit $unit): void
    {
        $this->category_id = $unit->category_id;
        $this->slug = $unit->slug;
        $this->entity_type = $unit->entity_type;
        $this->name_id = $unit->name_id;
        $this->name_en = (string) ($unit->name_en ?? '');
        $this->summary_id = (string) ($unit->summary_id ?? '');
        $this->summary_en = (string) ($unit->summary_en ?? '');
        $this->description_id = (string) ($unit->description_id ?? '');
        $this->description_en = (string) ($unit->description_en ?? '');
        $this->external_url = (string) ($unit->external_url ?? '');
        $this->email = (string) ($unit->email ?? '');
        $this->phone = (string) ($unit->phone ?? '');
        $this->address = (string) ($unit->address ?? '');
        $this->is_featured = $unit->is_featured;
        $this->is_published = $unit->is_published;
        $this->sort_order = $unit->sort_order;
        $this->existing_logo_path = $unit->logo_path;
        $this->logo = null;
        $this->remove_logo = false;
        $this->existing_cover_image = $unit->cover_image;
        $this->cover_image = null;
        $this->remove_cover_image = false;
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->entity_type = BusinessUnit::TYPE_LEGAL_ENTITY;
        $this->is_published = true;
        $this->is_featured = false;
        $this->sort_order = 0;
    }
}
