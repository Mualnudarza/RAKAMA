<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\Models\Category;
use Illuminate\Validation\Rule;
use Livewire\Form;

final class CategoryForm extends Form
{
    public string $type = Category::TYPE_POST;

    public string $slug = '';

    public string $name_id = '';

    public string $name_en = '';

    public string $description_id = '';

    public string $description_en = '';

    public int $sort_order = 0;

    /**
     * @return array<string, list<mixed>>
     */
    public function rulesFor(?int $editingId = null): array
    {
        return [
            'type' => ['required', Rule::in([Category::TYPE_POST, Category::TYPE_BUSINESS_UNIT])],
            'slug' => [
                'required',
                'string',
                'max:140',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('categories', 'slug')->ignore($editingId),
            ],
            'name_id' => ['required', 'string', 'max:120'],
            'name_en' => ['nullable', 'string', 'max:120'],
            'description_id' => ['nullable', 'string', 'max:1000'],
            'description_en' => ['nullable', 'string', 'max:1000'],
            'sort_order' => ['integer', 'min:0', 'max:99999'],
        ];
    }

    public function fillFromModel(Category $category): void
    {
        $this->type = $category->type;
        $this->slug = $category->slug;
        $this->name_id = $category->name_id;
        $this->name_en = (string) ($category->name_en ?? '');
        $this->description_id = (string) ($category->description_id ?? '');
        $this->description_en = (string) ($category->description_en ?? '');
        $this->sort_order = $category->sort_order;
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->type = Category::TYPE_POST;
        $this->sort_order = 0;
    }
}
