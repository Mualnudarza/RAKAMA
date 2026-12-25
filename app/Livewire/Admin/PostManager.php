<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\PostForm;
use App\Livewire\Forms\Admin\ValidatesSafeUrl;
use App\Models\Category;
use App\Models\Post;
use App\Services\HtmlSanitizerService;
use App\Services\MediaStorageService;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

final class PostManager extends Component
{
    use ValidatesSafeUrl;
    use WithFileUploads;
    use WithPagination;

    public PostForm $form;

    public string $search = '';

    public string $statusFilter = '';

    public string $categoryFilter = '';

    public bool $showFormModal = false;

    public bool $showDeleteModal = false;

    #[Locked]
    public ?int $editingId = null;

    #[Locked]
    public ?int $deletingId = null;

    public string $deletingLabel = '';

    public function mount(): void
    {
        Gate::authorize('manage-content');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingCategoryFilter(): void
    {
        $this->resetPage();
    }

    public function generateSlug(): void
    {
        Gate::authorize('manage-content');
        $this->form->slug = Str::slug($this->form->title_id);
    }

    public function openCreate(): void
    {
        Gate::authorize('manage-content');
        $this->editingId = null;
        $this->form->resetForm();
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function openEdit(int $postId): void
    {
        Gate::authorize('manage-content');
        $post = Post::query()->findOrFail($postId);
        $this->editingId = $post->id;
        $this->form->fillFromModel($post);
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(HtmlSanitizerService $sanitizer, MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        $this->form->slug = Str::slug($this->form->slug !== '' ? $this->form->slug : $this->form->title_id);
        $this->form->category_id = $this->form->category_id ?: null;
        $this->form->validate($this->form->rulesFor($this->editingId));

        $cleanBodyId = $sanitizer->clean($this->form->body_id);
        $cleanBodyEn = $this->form->body_en !== '' ? $sanitizer->clean($this->form->body_en) : null;

        DB::transaction(function () use ($cleanBodyId, $cleanBodyEn, $media): void {
            $isNew = $this->editingId === null;
            $post = $isNew
                ? new Post
                : Post::query()->findOrFail($this->editingId);

            $imagePath = $post->featured_image;
            if ($this->form->remove_featured_image && $imagePath !== null) {
                $media->delete($imagePath);
                $imagePath = null;
            }
            if ($this->form->featured_image !== null) {
                $imagePath = $imagePath !== null
                    ? $media->replaceImage($this->form->featured_image, $imagePath, 'posts')
                    : $media->storeImage($this->form->featured_image, 'posts');
            }

            $publishedAt = null;
            if ($this->form->published_at !== null && trim($this->form->published_at) !== '') {
                $publishedAt = Carbon::parse($this->form->published_at);
            } elseif ($this->form->status === Post::STATUS_PUBLISHED) {
                $publishedAt = now();
            }

            $attributes = [
                'category_id' => $this->form->category_id,
                'slug' => $this->form->slug,
                'title_id' => trim($this->form->title_id),
                'title_en' => $this->nullIfEmpty($this->form->title_en),
                'excerpt_id' => $this->nullIfEmpty($this->form->excerpt_id),
                'excerpt_en' => $this->nullIfEmpty($this->form->excerpt_en),
                'body_id' => $cleanBodyId,
                'body_en' => $cleanBodyEn !== '' ? $cleanBodyEn : null,
                'featured_image' => $imagePath,
                'status' => $this->form->status,
                'published_at' => $publishedAt,
                'meta_title_id' => $this->nullIfEmpty($this->form->meta_title_id),
                'meta_title_en' => $this->nullIfEmpty($this->form->meta_title_en),
                'meta_description_id' => $this->nullIfEmpty($this->form->meta_description_id),
                'meta_description_en' => $this->nullIfEmpty($this->form->meta_description_en),
            ];

            if ($isNew) {
                $attributes['author_id'] = Auth::id();
            }

            $post->fill($attributes);
            $post->save();
        });

        $this->showFormModal = false;
        $this->editingId = null;
        $this->form->resetForm();
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function toggleStatus(int $postId): void
    {
        Gate::authorize('manage-content');
        $post = Post::query()->findOrFail($postId);
        $nextStatus = $post->status === Post::STATUS_PUBLISHED ? Post::STATUS_DRAFT : Post::STATUS_PUBLISHED;
        $post->update([
            'status' => $nextStatus,
            'published_at' => $nextStatus === Post::STATUS_PUBLISHED && $post->published_at === null
                ? now()
                : $post->published_at,
        ]);
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function confirmDelete(int $postId): void
    {
        Gate::authorize('manage-content');
        $post = Post::query()->findOrFail($postId);
        $this->deletingId = $post->id;
        $this->deletingLabel = $post->title_id;
        $this->showDeleteModal = true;
    }

    public function delete(MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        if ($this->deletingId === null) {
            return;
        }

        $post = Post::query()->findOrFail($this->deletingId);

        if ($post->featured_image !== null) {
            $media->delete($post->featured_image);
        }

        $post->delete();

        $this->showDeleteModal = false;
        $this->deletingId = null;
        $this->deletingLabel = '';
        $this->dispatch('notify', message: __('site.admin.deleted_success'), type: 'success');
    }

    public function closeModals(): void
    {
        $this->showFormModal = false;
        $this->showDeleteModal = false;
        $this->editingId = null;
        $this->deletingId = null;
        $this->deletingLabel = '';
        $this->resetValidation();
    }

    public function render(): View
    {
        Gate::authorize('manage-content');

        $searchTerm = trim($this->search);
        $posts = Post::query()
            ->with(['category', 'author'])
            ->when($searchTerm !== '', function (Builder $query) use ($searchTerm): void {
                $like = '%'.$this->escapeLike($searchTerm).'%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('title_id', 'like', $like)
                        ->orWhere('title_en', 'like', $like)
                        ->orWhere('slug', 'like', $like);
                });
            })
            ->when(
                in_array($this->statusFilter, [Post::STATUS_DRAFT, Post::STATUS_PUBLISHED], true),
                fn (Builder $query) => $query->where('status', $this->statusFilter)
            )
            ->when(
                $this->categoryFilter !== '' && ctype_digit($this->categoryFilter),
                fn (Builder $query) => $query->where('category_id', (int) $this->categoryFilter)
            )
            ->recent()
            ->paginate(12);

        $categories = Category::query()
            ->ofType(Category::TYPE_POST)
            ->ordered()
            ->get(['id', 'name_id']);

        return view('livewire.admin.post-manager', [
            'posts' => $posts,
            'categories' => $categories,
        ])->layout('layouts.admin', ['title' => __('site.admin.posts')]);
    }

    private function nullIfEmpty(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
