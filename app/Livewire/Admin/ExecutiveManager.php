<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\ExecutiveForm;
use App\Livewire\Forms\Admin\ValidatesSafeUrl;
use App\Models\Executive;
use App\Services\MediaStorageService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Throwable;

final class ExecutiveManager extends Component
{
    use ValidatesSafeUrl;
    use WithFileUploads;
    use WithPagination;

    public ExecutiveForm $form;

    public string $search = '';

    public string $statusFilter = '';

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

    public function openCreate(): void
    {
        Gate::authorize('manage-content');
        $this->editingId = null;
        $this->form->resetForm();
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function openEdit(int $executiveId): void
    {
        Gate::authorize('manage-content');
        $executive = Executive::query()->findOrFail($executiveId);
        $this->editingId = $executive->id;
        $this->form->fillFromModel($executive);
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        $this->form->validate($this->form->rulesFor());

        $isEditing = $this->editingId !== null;
        $uploadedPath = null;
        $oldPhotoToDelete = null;

        try {
            if ($this->form->photo !== null) {
                $uploadedPath = $media->storeImage($this->form->photo, 'executives');
            }

            DB::transaction(function () use ($isEditing, $uploadedPath, &$oldPhotoToDelete): void {
                $executive = $isEditing
                    ? Executive::query()->findOrFail($this->editingId)
                    : new Executive;

                $currentPhotoPath = $executive->photo_path;
                $nextPhotoPath = $currentPhotoPath;

                if ($uploadedPath !== null) {
                    $nextPhotoPath = $uploadedPath;
                    if ($this->isManagedStoragePath($currentPhotoPath)) {
                        $oldPhotoToDelete = $currentPhotoPath;
                    }
                } elseif ($this->form->remove_photo) {
                    $nextPhotoPath = null;
                    if ($this->isManagedStoragePath($currentPhotoPath)) {
                        $oldPhotoToDelete = $currentPhotoPath;
                    }
                }

                $executive->fill([
                    'name' => trim($this->form->name),
                    'position_id' => trim($this->form->position_id),
                    'position_en' => $this->nullIfEmpty($this->form->position_en),
                    'bio_id' => $this->nullIfEmpty($this->form->bio_id),
                    'bio_en' => $this->nullIfEmpty($this->form->bio_en),
                    'photo_path' => $nextPhotoPath,
                    'sort_order' => $this->form->sort_order,
                    'is_active' => $this->form->is_active,
                ]);
                $executive->save();
            });
        } catch (Throwable $exception) {
            if ($uploadedPath !== null) {
                $media->delete($uploadedPath);
            }

            throw $exception;
        }

        if ($oldPhotoToDelete !== null) {
            $media->delete($oldPhotoToDelete);
        }

        $this->showFormModal = false;
        $this->editingId = null;
        $this->form->resetForm();
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function toggleActive(int $executiveId): void
    {
        Gate::authorize('manage-content');
        $executive = Executive::query()->findOrFail($executiveId);
        $executive->update(['is_active' => ! $executive->is_active]);
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function confirmDelete(int $executiveId): void
    {
        Gate::authorize('manage-content');
        $executive = Executive::query()->findOrFail($executiveId);
        $this->deletingId = $executive->id;
        $this->deletingLabel = $executive->name;
        $this->showDeleteModal = true;
    }

    public function delete(MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        if ($this->deletingId === null) {
            return;
        }

        $executive = Executive::query()->findOrFail($this->deletingId);
        $photoPath = $executive->photo_path;
        $executive->delete();

        if ($this->isManagedStoragePath($photoPath)) {
            $media->delete($photoPath);
        }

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
        $executives = Executive::query()
            ->when($searchTerm !== '', function (Builder $query) use ($searchTerm): void {
                $like = '%'.$this->escapeLike($searchTerm).'%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('name', 'like', $like)
                        ->orWhere('position_id', 'like', $like)
                        ->orWhere('position_en', 'like', $like);
                });
            })
            ->when($this->statusFilter === 'active', fn (Builder $query) => $query->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn (Builder $query) => $query->where('is_active', false))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(12);

        return view('livewire.admin.executive-manager', [
            'executives' => $executives,
        ])->layout('layouts.admin', ['title' => 'Tim Eksekutif']);
    }

    private function nullIfEmpty(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }

    private function isManagedStoragePath(?string $path): bool
    {
        if ($path === null || trim($path) === '') {
            return false;
        }

        return ! str_starts_with($path, '/') && ! str_starts_with($path, 'http');
    }
}
