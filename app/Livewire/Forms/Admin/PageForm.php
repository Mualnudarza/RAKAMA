<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\Models\Page;
use Illuminate\Validation\Rule;
use Livewire\Form;

final class PageForm extends Form
{
    public string $slug = '';

    public string $template = 'standard';

    public string $title_id = '';

    public string $title_en = '';

    public string $subtitle_id = '';

    public string $subtitle_en = '';

    public string $excerpt_id = '';

    public string $excerpt_en = '';

    public string $body_id = '';

    public string $body_en = '';

    public string $meta_title_id = '';

    public string $meta_title_en = '';

    public string $meta_description_id = '';

    public string $meta_description_en = '';

    public bool $is_published = true;

    public int $sort_order = 0;

    public ?string $existing_hero_image = null;

    public mixed $hero_image = null;

    public bool $remove_hero_image = false;

    /**
     * @return array<string, list<mixed>>
     */
    public function rulesFor(?int $editingId = null): array
    {
        return [
            'slug' => [
                'required',
                'string',
                'max:160',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('pages', 'slug')->ignore($editingId),
            ],
            'template' => ['required', 'string', Rule::in(Page::TEMPLATES)],
            'title_id' => ['required', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'subtitle_id' => ['nullable', 'string', 'max:255'],
            'subtitle_en' => ['nullable', 'string', 'max:255'],
            'excerpt_id' => ['nullable', 'string', 'max:1000'],
            'excerpt_en' => ['nullable', 'string', 'max:1000'],
            'body_id' => ['nullable', 'string'],
            'body_en' => ['nullable', 'string'],
            'meta_title_id' => ['nullable', 'string', 'max:160'],
            'meta_title_en' => ['nullable', 'string', 'max:160'],
            'meta_description_id' => ['nullable', 'string', 'max:320'],
            'meta_description_en' => ['nullable', 'string', 'max:320'],
            'is_published' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:99999'],
            'hero_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ],
        ];
    }

    public function fillFromModel(Page $page): void
    {
        $this->slug = $page->slug;
        $this->template = $page->template;
        $this->title_id = $page->title_id;
        $this->title_en = (string) ($page->title_en ?? '');
        $this->subtitle_id = (string) ($page->subtitle_id ?? '');
        $this->subtitle_en = (string) ($page->subtitle_en ?? '');
        $this->excerpt_id = (string) ($page->excerpt_id ?? '');
        $this->excerpt_en = (string) ($page->excerpt_en ?? '');
        $this->body_id = (string) ($page->body_id ?? '');
        $this->body_en = (string) ($page->body_en ?? '');
        $this->meta_title_id = (string) ($page->meta_title_id ?? '');
        $this->meta_title_en = (string) ($page->meta_title_en ?? '');
        $this->meta_description_id = (string) ($page->meta_description_id ?? '');
        $this->meta_description_en = (string) ($page->meta_description_en ?? '');
        $this->is_published = $page->is_published;
        $this->sort_order = $page->sort_order;
        $this->existing_hero_image = $page->hero_image;
        $this->hero_image = null;
        $this->remove_hero_image = false;
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->template = 'standard';
        $this->is_published = true;
        $this->sort_order = 0;
    }
}
