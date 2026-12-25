<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\PageForm;
use App\Livewire\Forms\Admin\ValidatesSafeUrl;
use App\Models\Page;
use App\Services\HtmlSanitizerService;
use App\Services\MediaStorageService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

final class PageManager extends Component
{
    use ValidatesSafeUrl;
    use WithFileUploads;
    use WithPagination;

    public PageForm $form;

    public string $search = '';

    public string $templateFilter = '';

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

    public function updatingTemplateFilter(): void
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

    public function openEdit(int $pageId): void
    {
        Gate::authorize('manage-content');
        $page = Page::query()->findOrFail($pageId);
        $this->editingId = $page->id;
        $this->form->fillFromModel($page);
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(HtmlSanitizerService $sanitizer, MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        $this->form->slug = Str::slug($this->form->slug !== '' ? $this->form->slug : $this->form->title_id);
        $this->form->validate($this->form->rulesFor($this->editingId));

        $cleanBodyId = $sanitizer->clean($this->form->body_id);
        $cleanBodyEn = $this->form->body_en !== '' ? $sanitizer->clean($this->form->body_en) : null;

        DB::transaction(function () use ($cleanBodyId, $cleanBodyEn, $media): void {
            $page = $this->editingId !== null
                ? Page::query()->findOrFail($this->editingId)
                : new Page;

            $heroPath = $page->hero_image;

            if ($this->form->remove_hero_image && $heroPath !== null) {
                $media->delete($heroPath);
                $heroPath = null;
            }

            if ($this->form->hero_image !== null) {
                $heroPath = $heroPath !== null
                    ? $media->replaceImage($this->form->hero_image, $heroPath, 'pages')
                    : $media->storeImage($this->form->hero_image, 'pages');
            }

            $page->fill([
                'slug' => $this->form->slug,
                'template' => $this->form->template,
                'title_id' => trim($this->form->title_id),
                'title_en' => $this->nullIfEmpty($this->form->title_en),
                'subtitle_id' => $this->nullIfEmpty($this->form->subtitle_id),
                'subtitle_en' => $this->nullIfEmpty($this->form->subtitle_en),
                'excerpt_id' => $this->nullIfEmpty($this->form->excerpt_id),
                'excerpt_en' => $this->nullIfEmpty($this->form->excerpt_en),
                'body_id' => $cleanBodyId !== '' ? $cleanBodyId : null,
                'body_en' => $cleanBodyEn !== '' ? $cleanBodyEn : null,
                'hero_image' => $heroPath,
                'meta_title_id' => $this->nullIfEmpty($this->form->meta_title_id),
                'meta_title_en' => $this->nullIfEmpty($this->form->meta_title_en),
                'meta_description_id' => $this->nullIfEmpty($this->form->meta_description_id),
                'meta_description_en' => $this->nullIfEmpty($this->form->meta_description_en),
                'is_published' => $this->form->is_published,
                'sort_order' => $this->form->sort_order,
            ]);

            $page->save();
        });

        $this->showFormModal = false;
        $this->editingId = null;
        $this->form->resetForm();
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function togglePublish(int $pageId): void
    {
        Gate::authorize('manage-content');
        $page = Page::query()->findOrFail($pageId);
        $page->update(['is_published' => ! $page->is_published]);
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function confirmDelete(int $pageId): void
    {
        Gate::authorize('manage-content');
        $page = Page::query()->findOrFail($pageId);
        $this->deletingId = $page->id;
        $this->deletingLabel = $page->title_id;
        $this->showDeleteModal = true;
    }

    public function delete(MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        if ($this->deletingId === null) {
            return;
        }

        $page = Page::query()->findOrFail($this->deletingId);

        if ($page->hero_image !== null) {
            $media->delete($page->hero_image);
        }

        $page->delete();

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
        $pages = Page::query()
            ->when($searchTerm !== '', function (Builder $query) use ($searchTerm): void {
                $like = '%'.$this->escapeLike($searchTerm).'%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('title_id', 'like', $like)
                        ->orWhere('title_en', 'like', $like)
                        ->orWhere('slug', 'like', $like);
                });
            })
            ->when(
                in_array($this->templateFilter, Page::TEMPLATES, true),
                fn (Builder $query) => $query->where('template', $this->templateFilter)
            )
            ->ordered()
            ->paginate(12);

        return view('livewire.admin.page-manager', [
            'pages' => $pages,
            'templates' => Page::TEMPLATES,
        ])->layout('layouts.admin', ['title' => __('site.admin.pages')]);
    }

    private function nullIfEmpty(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
