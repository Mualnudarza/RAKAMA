<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\PartnerForm;
use App\Livewire\Forms\Admin\ValidatesSafeUrl;
use App\Models\Partner;
use App\Services\MediaStorageService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;
use Throwable;

final class PartnerManager extends Component
{
    use ValidatesSafeUrl;
    use WithFileUploads;
    use WithPagination;

    public PartnerForm $form;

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

    public function openEdit(int $partnerId): void
    {
        Gate::authorize('manage-content');
        $partner = Partner::query()->findOrFail($partnerId);
        $this->editingId = $partner->id;
        $this->form->fillFromModel($partner);
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        $isEditing = $this->editingId !== null;
        $this->form->validate($this->form->rulesFor($isEditing));

        $uploadedDiskPath = null;
        $oldLogoDiskPath = null;

        try {
            if ($this->form->logo !== null) {
                $uploadedDiskPath = $media->storeImage($this->form->logo, 'partners');
            }

            DB::transaction(function () use ($isEditing, $uploadedDiskPath, &$oldLogoDiskPath): void {
                $partner = $isEditing
                    ? Partner::query()->findOrFail($this->editingId)
                    : new Partner;

                $currentLogoPath = $partner->logo_path;
                $nextLogoPath = $currentLogoPath;

                if ($uploadedDiskPath !== null) {
                    $nextLogoPath = Storage::disk(MediaStorageService::DISK)->url($uploadedDiskPath);
                    $oldLogoDiskPath = $this->extractPublicDiskPath($currentLogoPath);
                }

                $partner->fill([
                    'name' => trim($this->form->name),
                    'logo_path' => (string) $nextLogoPath,
                    'url' => $this->nullIfEmpty($this->form->url),
                    'sort_order' => $this->form->sort_order,
                    'is_active' => $this->form->is_active,
                ]);
                $partner->save();
            });
        } catch (Throwable $exception) {
            if ($uploadedDiskPath !== null) {
                $media->delete($uploadedDiskPath);
            }

            throw $exception;
        }

        if ($oldLogoDiskPath !== null) {
            $media->delete($oldLogoDiskPath);
        }

        $this->showFormModal = false;
        $this->editingId = null;
        $this->form->resetForm();
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function toggleActive(int $partnerId): void
    {
        Gate::authorize('manage-content');
        $partner = Partner::query()->findOrFail($partnerId);
        $partner->update(['is_active' => ! $partner->is_active]);
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function confirmDelete(int $partnerId): void
    {
        Gate::authorize('manage-content');
        $partner = Partner::query()->findOrFail($partnerId);
        $this->deletingId = $partner->id;
        $this->deletingLabel = $partner->name;
        $this->showDeleteModal = true;
    }

    public function delete(MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        if ($this->deletingId === null) {
            return;
        }

        $partner = Partner::query()->findOrFail($this->deletingId);
        $logoDiskPath = $this->extractPublicDiskPath($partner->logo_path);
        $partner->delete();

        if ($logoDiskPath !== null) {
            $media->delete($logoDiskPath);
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
        $this->form->resetForm();
        $this->resetValidation();
    }

    public function render(): View
    {
        Gate::authorize('manage-content');

        $searchTerm = trim($this->search);
        $partners = Partner::query()
            ->when($searchTerm !== '', function (Builder $query) use ($searchTerm): void {
                $like = '%'.$this->escapeLike($searchTerm).'%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('name', 'like', $like)
                        ->orWhere('url', 'like', $like);
                });
            })
            ->when($this->statusFilter === 'active', fn (Builder $query) => $query->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn (Builder $query) => $query->where('is_active', false))
            ->ordered()
            ->paginate(12);

        return view('livewire.admin.partner-manager', [
            'partners' => $partners,
        ])->layout('layouts.admin', ['title' => __('site.admin.partners')]);
    }

    private function extractPublicDiskPath(?string $pathOrUrl): ?string
    {
        if ($pathOrUrl === null || trim($pathOrUrl) === '') {
            return null;
        }

        $trimmed = trim($pathOrUrl);
        if (str_starts_with($trimmed, '/images/')) {
            return null;
        }

        $path = parse_url($trimmed, PHP_URL_PATH);
        if (! is_string($path)) {
            return null;
        }

        if (str_starts_with($path, '/storage/')) {
            $relative = ltrim(substr($path, strlen('/storage/')), '/');

            return ($relative !== '' && ! str_contains($relative, '..')) ? $relative : null;
        }

        // Legacy bare public disk relative paths (e.g. "partners/abc.png").
        if (! str_starts_with($trimmed, '/') && ! preg_match('#^https?://#i', $trimmed)) {
            return ! str_contains($trimmed, '..') ? ltrim($trimmed, '/') : null;
        }

        return null;
    }

    private function nullIfEmpty(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
