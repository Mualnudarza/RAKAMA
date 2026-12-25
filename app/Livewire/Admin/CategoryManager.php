<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\CategoryForm;
use App\Livewire\Forms\Admin\ValidatesSafeUrl;
use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

final class CategoryManager extends Component
{
    use ValidatesSafeUrl;
    use WithPagination;

    public CategoryForm $form;

    public string $search = '';

    public string $typeFilter = '';

    public bool $showFormModal = false;

    public bool $showDeleteModal = false;

    #[Locked]
    public ?int $editingId = null;

    #[Locked]
    public ?int $deletingId = null;

    public string $deletingLabel = '';

    public int $deletingUsageCount = 0;

    public function mount(): void
    {
        Gate::authorize('manage-content');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingTypeFilter(): void
    {
        $this->resetPage();
    }

    public function generateSlug(): void
    {
        Gate::authorize('manage-content');
        $this->form->slug = Str::slug($this->form->name_id);
    }

    public function openCreate(): void
    {
        Gate::authorize('manage-content');
        $this->editingId = null;
        $this->form->resetForm();
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function openEdit(int $categoryId): void
    {
        Gate::authorize('manage-content');
        $category = Category::query()->findOrFail($categoryId);
        $this->editingId = $category->id;
        $this->form->fillFromModel($category);
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(): void
    {
        Gate::authorize('manage-content');

        $this->form->slug = Str::slug($this->form->slug !== '' ? $this->form->slug : $this->form->name_id);
        $this->form->validate($this->form->rulesFor($this->editingId));

        $category = $this->editingId !== null
            ? Category::query()->findOrFail($this->editingId)
            : new Category;

        $category->fill([
            'type' => $this->form->type,
            'slug' => $this->form->slug,
            'name_id' => trim($this->form->name_id),
            'name_en' => $this->nullIfEmpty($this->form->name_en),
            'description_id' => $this->nullIfEmpty($this->form->description_id),
            'description_en' => $this->nullIfEmpty($this->form->description_en),
            'sort_order' => $this->form->sort_order,
        ]);
        $category->save();

        $this->showFormModal = false;
        $this->editingId = null;
        $this->form->resetForm();
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function confirmDelete(int $categoryId): void
    {
        Gate::authorize('manage-content');
        $category = Category::query()
            ->withCount(['posts', 'businessUnits'])
            ->findOrFail($categoryId);

        $this->deletingId = $category->id;
        $this->deletingLabel = $category->name_id;
        $this->deletingUsageCount = (int) $category->posts_count + (int) $category->business_units_count;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        Gate::authorize('manage-content');

        if ($this->deletingId === null) {
            return;
        }

        // Foreign keys use NULL ON DELETE, so related records are safely detached.
        Category::query()->findOrFail($this->deletingId)->delete();

        $this->showDeleteModal = false;
        $this->deletingId = null;
        $this->deletingLabel = '';
        $this->deletingUsageCount = 0;
        $this->dispatch('notify', message: __('site.admin.deleted_success'), type: 'success');
    }

    public function closeModals(): void
    {
        $this->showFormModal = false;
        $this->showDeleteModal = false;
        $this->editingId = null;
        $this->deletingId = null;
        $this->deletingLabel = '';
        $this->deletingUsageCount = 0;
        $this->resetValidation();
    }

    public function render(): View
    {
        Gate::authorize('manage-content');

        $searchTerm = trim($this->search);
        $categories = Category::query()
            ->withCount(['posts', 'businessUnits'])
            ->when($searchTerm !== '', function (Builder $query) use ($searchTerm): void {
                $like = '%'.$this->escapeLike($searchTerm).'%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('name_id', 'like', $like)
                        ->orWhere('name_en', 'like', $like)
                        ->orWhere('slug', 'like', $like);
                });
            })
            ->when(
                in_array($this->typeFilter, [Category::TYPE_POST, Category::TYPE_BUSINESS_UNIT], true),
                fn (Builder $query) => $query->where('type', $this->typeFilter)
            )
            ->ordered()
            ->paginate(15);

        return view('livewire.admin.category-manager', [
            'categories' => $categories,
        ])->layout('layouts.admin', ['title' => __('site.admin.categories')]);
    }

    private function nullIfEmpty(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
