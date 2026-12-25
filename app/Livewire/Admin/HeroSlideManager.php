<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\HeroSlideForm;
use App\Models\HeroSlide;
use App\Services\MediaStorageService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

final class HeroSlideManager extends Component
{
    use WithFileUploads;

    public HeroSlideForm $form;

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

    public function openCreate(): void
    {
        Gate::authorize('manage-content');
        $this->editingId = null;
        $this->form->resetForm();
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function openEdit(int $slideId): void
    {
        Gate::authorize('manage-content');
        $slide = HeroSlide::query()->findOrFail($slideId);
        $this->editingId = $slide->id;
        $this->form->fillFromModel($slide);
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        $isEditing = $this->editingId !== null;
        $this->form->validate($this->form->rulesFor($isEditing));

        DB::transaction(function () use ($isEditing, $media): void {
            $slide = $isEditing
                ? HeroSlide::query()->findOrFail($this->editingId)
                : new HeroSlide;

            $imagePath = $slide->image_path;
            if ($this->form->image !== null) {
                $imagePath = ($isEditing && $imagePath !== null)
                    ? $media->replaceImage($this->form->image, $imagePath, 'hero')
                    : $media->storeImage($this->form->image, 'hero');
            }

            $slide->fill([
                'image_path' => (string) $imagePath,
                'title_id' => trim($this->form->title_id),
                'title_en' => $this->nullIfEmpty($this->form->title_en),
                'subtitle_id' => $this->nullIfEmpty($this->form->subtitle_id),
                'subtitle_en' => $this->nullIfEmpty($this->form->subtitle_en),
                'cta_label_id' => $this->nullIfEmpty($this->form->cta_label_id),
                'cta_label_en' => $this->nullIfEmpty($this->form->cta_label_en),
                'cta_url' => $this->nullIfEmpty($this->form->cta_url),
                'sort_order' => $this->form->sort_order,
                'is_active' => $this->form->is_active,
            ]);
            $slide->save();
        });

        $this->showFormModal = false;
        $this->editingId = null;
        $this->form->resetForm();
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function toggleActive(int $slideId): void
    {
        Gate::authorize('manage-content');
        $slide = HeroSlide::query()->findOrFail($slideId);
        $slide->update(['is_active' => ! $slide->is_active]);
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function confirmDelete(int $slideId): void
    {
        Gate::authorize('manage-content');
        $slide = HeroSlide::query()->findOrFail($slideId);
        $this->deletingId = $slide->id;
        $this->deletingLabel = $slide->title_id;
        $this->showDeleteModal = true;
    }

    public function delete(MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        if ($this->deletingId === null) {
            return;
        }

        $slide = HeroSlide::query()->findOrFail($this->deletingId);
        if ($slide->image_path !== '') {
            $media->delete($slide->image_path);
        }
        $slide->delete();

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

        $slides = HeroSlide::query()->ordered()->get();

        return view('livewire.admin.hero-slide-manager', [
            'slides' => $slides,
        ])->layout('layouts.admin', ['title' => __('site.admin.hero_slides')]);
    }

    private function nullIfEmpty(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
