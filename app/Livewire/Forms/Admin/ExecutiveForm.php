<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\Models\Executive;
use Livewire\Form;

final class ExecutiveForm extends Form
{
    public string $name = '';

    public string $position_id = '';

    public string $position_en = '';

    public string $bio_id = '';

    public string $bio_en = '';

    public int $sort_order = 0;

    public bool $is_active = true;

    public ?string $existing_photo_path = null;

    public bool $remove_photo = false;

    public mixed $photo = null;

    /**
     * @return array<string, list<mixed>>
     */
    public function rulesFor(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'position_id' => ['required', 'string', 'max:180'],
            'position_en' => ['nullable', 'string', 'max:180'],
            'bio_id' => ['nullable', 'string', 'max:5000'],
            'bio_en' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['integer', 'min:0', 'max:99999'],
            'is_active' => ['boolean'],
            'remove_photo' => ['boolean'],
            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ],
        ];
    }

    public function fillFromModel(Executive $executive): void
    {
        $this->name = $executive->name;
        $this->position_id = $executive->position_id;
        $this->position_en = (string) ($executive->position_en ?? '');
        $this->bio_id = (string) ($executive->bio_id ?? '');
        $this->bio_en = (string) ($executive->bio_en ?? '');
        $this->sort_order = $executive->sort_order;
        $this->is_active = $executive->is_active;
        $this->existing_photo_path = $executive->photo_path;
        $this->remove_photo = false;
        $this->photo = null;
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->is_active = true;
        $this->sort_order = 0;
        $this->remove_photo = false;
    }
}
