<?php

declare(strict_types=1);

namespace App\Livewire\Forms\Admin;

use App\Models\Post;
use Illuminate\Validation\Rule;
use Livewire\Form;

final class PostForm extends Form
{
    public ?int $category_id = null;

    public string $slug = '';

    public string $title_id = '';

    public string $title_en = '';

    public string $excerpt_id = '';

    public string $excerpt_en = '';

    public string $body_id = '';

    public string $body_en = '';

    public string $status = Post::STATUS_DRAFT;

    public ?string $published_at = null;

    public string $meta_title_id = '';

    public string $meta_title_en = '';

    public string $meta_description_id = '';

    public string $meta_description_en = '';

    public ?string $existing_featured_image = null;

    public mixed $featured_image = null;

    public bool $remove_featured_image = false;

    /**
     * @return array<string, list<mixed>>
     */
    public function rulesFor(?int $editingId = null): array
    {
        return [
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('categories', 'id')->where('type', 'post'),
            ],
            'slug' => [
                'required',
                'string',
                'max:191',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('posts', 'slug')->ignore($editingId),
            ],
            'title_id' => ['required', 'string', 'max:220'],
            'title_en' => ['nullable', 'string', 'max:220'],
            'excerpt_id' => ['nullable', 'string', 'max:1000'],
            'excerpt_en' => ['nullable', 'string', 'max:1000'],
            'body_id' => ['required', 'string'],
            'body_en' => ['nullable', 'string'],
            'status' => ['required', Rule::in([Post::STATUS_DRAFT, Post::STATUS_PUBLISHED])],
            'published_at' => ['nullable', 'date'],
            'meta_title_id' => ['nullable', 'string', 'max:160'],
            'meta_title_en' => ['nullable', 'string', 'max:160'],
            'meta_description_id' => ['nullable', 'string', 'max:320'],
            'meta_description_en' => ['nullable', 'string', 'max:320'],
            'featured_image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ],
        ];
    }

    public function fillFromModel(Post $post): void
    {
        $this->category_id = $post->category_id;
        $this->slug = $post->slug;
        $this->title_id = $post->title_id;
        $this->title_en = (string) ($post->title_en ?? '');
        $this->excerpt_id = (string) ($post->excerpt_id ?? '');
        $this->excerpt_en = (string) ($post->excerpt_en ?? '');
        $this->body_id = $post->body_id;
        $this->body_en = (string) ($post->body_en ?? '');
        $this->status = $post->status;
        $this->published_at = $post->published_at?->format('Y-m-d\TH:i');
        $this->meta_title_id = (string) ($post->meta_title_id ?? '');
        $this->meta_title_en = (string) ($post->meta_title_en ?? '');
        $this->meta_description_id = (string) ($post->meta_description_id ?? '');
        $this->meta_description_en = (string) ($post->meta_description_en ?? '');
        $this->existing_featured_image = $post->featured_image;
        $this->featured_image = null;
        $this->remove_featured_image = false;
    }

    public function resetForm(): void
    {
        $this->reset();
        $this->status = Post::STATUS_DRAFT;
        $this->published_at = now()->format('Y-m-d\TH:i');
    }
}
