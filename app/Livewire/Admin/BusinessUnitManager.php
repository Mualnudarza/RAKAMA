<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\BusinessUnitForm;
use App\Livewire\Forms\Admin\ValidatesSafeUrl;
use App\Models\BusinessUnit;
use App\Models\Category;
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

final class BusinessUnitManager extends Component
{
    use ValidatesSafeUrl;
    use WithFileUploads;
    use WithPagination;

    public BusinessUnitForm $form;

    public string $search = '';

    public string $entityTypeFilter = '';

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

    public function updatingEntityTypeFilter(): void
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

    public function openEdit(int $unitId): void
    {
        Gate::authorize('manage-content');
        $unit = BusinessUnit::query()->findOrFail($unitId);
        $this->editingId = $unit->id;
        $this->form->fillFromModel($unit);
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(HtmlSanitizerService $sanitizer, MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        $this->form->slug = Str::slug($this->form->slug !== '' ? $this->form->slug : $this->form->name_id);
        $this->form->category_id = $this->form->category_id ?: null;
        $this->form->validate($this->form->rulesFor($this->editingId));

        $cleanDescId = $sanitizer->clean($this->form->description_id);
        $cleanDescEn = $this->form->description_en !== '' ? $sanitizer->clean($this->form->description_en) : null;

        DB::transaction(function () use ($cleanDescId, $cleanDescEn, $media): void {
            $unit = $this->editingId !== null
                ? BusinessUnit::query()->findOrFail($this->editingId)
                : new BusinessUnit;

            $logoPath = $unit->logo_path;
            if ($this->form->remove_logo && $logoPath !== null) {
                $media->delete($logoPath);
                $logoPath = null;
            }
            if ($this->form->logo !== null) {
                $logoPath = $logoPath !== null
                    ? $media->replaceImage($this->form->logo, $logoPath, 'units/logos')
                    : $media->storeImage($this->form->logo, 'units/logos');
            }

            $coverPath = $unit->cover_image;
            if ($this->form->remove_cover_image && $coverPath !== null) {
                $media->delete($coverPath);
                $coverPath = null;
            }
            if ($this->form->cover_image !== null) {
                $coverPath = $coverPath !== null
                    ? $media->replaceImage($this->form->cover_image, $coverPath, 'units/covers')
                    : $media->storeImage($this->form->cover_image, 'units/covers');
            }

            $unit->fill([
                'category_id' => $this->form->category_id,
                'slug' => $this->form->slug,
                'entity_type' => $this->form->entity_type,
                'name_id' => trim($this->form->name_id),
                'name_en' => $this->nullIfEmpty($this->form->name_en),
                'summary_id' => $this->nullIfEmpty($this->form->summary_id),
                'summary_en' => $this->nullIfEmpty($this->form->summary_en),
                'description_id' => $cleanDescId !== '' ? $cleanDescId : null,
                'description_en' => $cleanDescEn !== '' ? $cleanDescEn : null,
                'logo_path' => $logoPath,
                'cover_image' => $coverPath,
                'external_url' => $this->nullIfEmpty($this->form->external_url),
                'email' => $this->nullIfEmpty($this->form->email),
                'phone' => $this->nullIfEmpty($this->form->phone),
                'address' => $this->nullIfEmpty($this->form->address),
                'is_featured' => $this->form->is_featured,
                'is_published' => $this->form->is_published,
                'sort_order' => $this->form->sort_order,
            ]);

            $unit->save();
        });

        $this->showFormModal = false;
        $this->editingId = null;
        $this->form->resetForm();
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function togglePublish(int $unitId): void
    {
        Gate::authorize('manage-content');
        $unit = BusinessUnit::query()->findOrFail($unitId);
        $unit->update(['is_published' => ! $unit->is_published]);
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function toggleFeatured(int $unitId): void
    {
        Gate::authorize('manage-content');
        $unit = BusinessUnit::query()->findOrFail($unitId);
        $unit->update(['is_featured' => ! $unit->is_featured]);
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function confirmDelete(int $unitId): void
    {
        Gate::authorize('manage-content');
        $unit = BusinessUnit::query()->findOrFail($unitId);
        $this->deletingId = $unit->id;
        $this->deletingLabel = $unit->name_id;
        $this->showDeleteModal = true;
    }

    public function delete(MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        if ($this->deletingId === null) {
            return;
        }

        $unit = BusinessUnit::query()->findOrFail($this->deletingId);

        if ($unit->logo_path !== null) {
            $media->delete($unit->logo_path);
        }

        if ($unit->cover_image !== null) {
            $media->delete($unit->cover_image);
        }

        $unit->delete();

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
        $units = BusinessUnit::query()
            ->with('category')
            ->when($searchTerm !== '', function (Builder $query) use ($searchTerm): void {
                $like = '%'.$this->escapeLike($searchTerm).'%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('name_id', 'like', $like)
                        ->orWhere('name_en', 'like', $like)
                        ->orWhere('slug', 'like', $like);
                });
            })
            ->when(
                in_array($this->entityTypeFilter, BusinessUnit::ENTITY_TYPES, true),
                fn (Builder $query) => $query->where('entity_type', $this->entityTypeFilter)
            )
            ->ordered()
            ->paginate(12);

        $categories = Category::query()
            ->ofType(Category::TYPE_BUSINESS_UNIT)
            ->ordered()
            ->get(['id', 'name_id']);

        return view('livewire.admin.business-unit-manager', [
            'units' => $units,
            'categories' => $categories,
            'entityTypes' => BusinessUnit::ENTITY_TYPES,
        ])->layout('layouts.admin', ['title' => __('site.admin.business_units')]);
    }

    private function nullIfEmpty(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
