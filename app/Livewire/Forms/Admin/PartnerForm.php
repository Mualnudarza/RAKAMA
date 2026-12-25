<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\Models\Partner;
use Livewire\Form;

final class PartnerForm extends Form
{
    use ValidatesSafeUrl;

    public string $name = '';

    public string $url = '';

    public int $sort_order = 0;

    public bool $is_active = true;

    public ?string $existing_logo_path = null;

    public mixed $logo = null;

    /**
     * @return array<string, list<mixed>>
     */
    public function rulesFor(bool $isEditing): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'url' => ['nullable', 'string', 'max:255', $this->safeUrlRule(false)],
            'sort_order' => ['integer', 'min:0', 'max:99999'],
            'is_active' => ['boolean'],
            'logo' => [
                $isEditing ? 'nullable' : 'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ],
        ];
    }

    public function fillFromModel(Partner $partner): void
    {
        $this->name = $partner->name;
        $this->url = (string) ($partner->url ?? '');
        $this->sort_order = $partner->sort_order;
        $this->is_active = $partner->is_active;
        $this->existing_logo_path = $partner->logo_path;
        $this->logo = null;
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->is_active = true;
        $this->sort_order = 0;
    }
}
