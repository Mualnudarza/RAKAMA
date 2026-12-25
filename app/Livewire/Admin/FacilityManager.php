<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\FacilityForm;
use App\Livewire\Forms\Admin\ValidatesSafeUrl;
use App\Models\Facility;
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

final class FacilityManager extends Component
{
    use ValidatesSafeUrl;
    use WithFileUploads;
    use WithPagination;

    public FacilityForm $form;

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
        $this->form->resetForm();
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

    public function openEdit(int $facilityId): void
    {
        Gate::authorize('manage-content');

        $facility = Facility::query()->findOrFail($facilityId);
        $this->editingId = $facility->id;
        $this->form->fillFromModel($facility);
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        $this->form->validate($this->form->rulesFor());

        $isEditing = $this->editingId !== null;
        $newUploads = [];
        $uploadedSlotUrls = [];
        $oldUrlsToDelete = [];

        try {
            for ($slot = 0; $slot < FacilityForm::IMAGE_SLOTS; $slot++) {
                $upload = $this->form->image_uploads[$slot] ?? null;
                if ($upload !== null) {
                    $storedPath = $media->storeImage($upload, 'facilities');
                    $newUploads[] = $storedPath;
                    $uploadedSlotUrls[$slot] = Storage::disk(MediaStorageService::DISK)->url($storedPath);
                }
            }

            DB::transaction(function () use ($isEditing, $uploadedSlotUrls, &$oldUrlsToDelete): void {
                $facility = $isEditing
                    ? Facility::query()->findOrFail($this->editingId)
                    : new Facility;

                $currentImages = is_array($facility->images)
                    ? array_values(array_filter($facility->images, 'is_string'))
                    : [];

                $nextImages = [];
                for ($slot = 0; $slot < FacilityForm::IMAGE_SLOTS; $slot++) {
                    $currentSlotUrl = $currentImages[$slot] ?? null;
                    $removeSlot = (bool) ($this->form->remove_images[$slot] ?? false);

                    if (array_key_exists($slot, $uploadedSlotUrls)) {
                        $nextImages[] = $uploadedSlotUrls[$slot];
                        if ($currentSlotUrl !== null && $currentSlotUrl !== $uploadedSlotUrls[$slot]) {
                            $oldUrlsToDelete[] = $currentSlotUrl;
                        }
                    } elseif ($removeSlot) {
                        if ($currentSlotUrl !== null) {
                            $oldUrlsToDelete[] = $currentSlotUrl;
                        }
                    } elseif ($currentSlotUrl !== null && trim($currentSlotUrl) !== '') {
                        $nextImages[] = $currentSlotUrl;
                    }
                }

                $facility->fill([
                    'badge_location_id' => trim($this->form->badge_location_id),
                    'badge_location_en' => $this->nullIfEmpty($this->form->badge_location_en),
                    'badge_category_id' => trim($this->form->badge_category_id),
                    'badge_category_en' => $this->nullIfEmpty($this->form->badge_category_en),
                    'title_id' => trim($this->form->title_id),
                    'title_en' => $this->nullIfEmpty($this->form->title_en),
                    'description_id' => trim($this->form->description_id),
                    'description_en' => $this->nullIfEmpty($this->form->description_en),
                    'features' => $this->form->normalizedFeatures(),
                    'images' => $nextImages,
                    'sort_order' => $this->form->sort_order,
                    'is_active' => $this->form->is_active,
                ]);
                $facility->save();
            });
        } catch (Throwable $exception) {
            foreach ($newUploads as $newPath) {
                $media->delete($newPath);
            }

            throw $exception;
        }

        foreach (array_unique($oldUrlsToDelete) as $oldUrl) {
            $this->deleteManagedImageIfUnused($media, $oldUrl);
        }

        $this->showFormModal = false;
        $this->editingId = null;
        $this->form->resetForm();
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function toggleActive(int $facilityId): void
    {
        Gate::authorize('manage-content');

        $facility = Facility::query()->findOrFail($facilityId);
        $facility->update(['is_active' => ! $facility->is_active]);
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function confirmDelete(int $facilityId): void
    {
        Gate::authorize('manage-content');

        $facility = Facility::query()->findOrFail($facilityId);
        $this->deletingId = $facility->id;
        $this->deletingLabel = $facility->title_id;
        $this->showDeleteModal = true;
    }

    public function delete(MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        if ($this->deletingId === null) {
            return;
        }

        $facility = Facility::query()->findOrFail($this->deletingId);
        $images = is_array($facility->images) ? array_filter($facility->images, 'is_string') : [];
        $facility->delete();

        foreach (array_unique($images) as $imageUrl) {
            $this->deleteManagedImageIfUnused($media, $imageUrl);
        }

        $this->showDeleteModal = false;
        $this->deletingId = null;
        $this->deletingLabel = '';
        $this->dispatch('notify', message: __('site.admin.deleted_success'), type: 'success');
    }

    public function closeModals(): void
    {
        Gate::authorize('manage-content');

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
        $facilities = Facility::query()
            ->when($searchTerm !== '', function (Builder $query) use ($searchTerm): void {
                $like = '%'.$this->escapeLike($searchTerm).'%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('title_id', 'like', $like)
                        ->orWhere('title_en', 'like', $like)
                        ->orWhere('badge_location_id', 'like', $like)
                        ->orWhere('badge_location_en', 'like', $like)
                        ->orWhere('badge_category_id', 'like', $like)
                        ->orWhere('badge_category_en', 'like', $like);
                });
            })
            ->when($this->statusFilter === 'active', fn (Builder $query) => $query->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn (Builder $query) => $query->where('is_active', false))
            ->ordered()
            ->paginate(12);

        return view('livewire.admin.facility-manager', [
            'facilities' => $facilities,
            'allowedIcons' => FacilityForm::ALLOWED_ICONS,
        ])->layout('layouts.admin', ['title' => 'Sarana & Prasarana']);
    }

    private function deleteManagedImageIfUnused(MediaStorageService $media, string $url): void
    {
        $diskPath = $this->extractPublicDiskPath($url);
        if ($diskPath === null) {
            return;
        }

        $stillReferenced = Facility::query()
            ->whereJsonContains('images', $url)
            ->exists();

        if ($stillReferenced) {
            return;
        }

        $media->delete($diskPath);
    }

    private function extractPublicDiskPath(?string $url): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $path = parse_url($url, PHP_URL_PATH);
        if (! is_string($path) || ! str_starts_with($path, '/storage/')) {
            return null;
        }

        $relative = ltrim(substr($path, strlen('/storage/')), '/');

        return ($relative !== '' && ! str_contains($relative, '..')) ? $relative : null;
    }

    private function nullIfEmpty(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
