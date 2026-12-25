<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\MilestoneForm;
use App\Livewire\Forms\Admin\ValidatesSafeUrl;
use App\Models\ProfileMilestone;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

final class MilestoneManager extends Component
{
    use ValidatesSafeUrl;
    use WithPagination;

    public MilestoneForm $form;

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

    public function openEdit(int $milestoneId): void
    {
        Gate::authorize('manage-content');
        $milestone = ProfileMilestone::query()->findOrFail($milestoneId);
        $this->editingId = $milestone->id;
        $this->form->fillFromModel($milestone);
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(): void
    {
        Gate::authorize('manage-content');

        $this->form->validate($this->form->rulesFor());

        $milestone = $this->editingId !== null
            ? ProfileMilestone::query()->findOrFail($this->editingId)
            : new ProfileMilestone;

        $milestone->fill([
            'period' => trim($this->form->period),
            'title_id' => trim($this->form->title_id),
            'title_en' => $this->nullIfEmpty($this->form->title_en),
            'description_id' => $this->nullIfEmpty($this->form->description_id),
            'description_en' => $this->nullIfEmpty($this->form->description_en),
            'sort_order' => $this->form->sort_order,
            'is_active' => $this->form->is_active,
        ]);
        $milestone->save();

        $this->showFormModal = false;
        $this->editingId = null;
        $this->form->resetForm();
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function toggleActive(int $milestoneId): void
    {
        Gate::authorize('manage-content');
        $milestone = ProfileMilestone::query()->findOrFail($milestoneId);
        $milestone->update(['is_active' => ! $milestone->is_active]);
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function confirmDelete(int $milestoneId): void
    {
        Gate::authorize('manage-content');
        $milestone = ProfileMilestone::query()->findOrFail($milestoneId);
        $this->deletingId = $milestone->id;
        $this->deletingLabel = $milestone->period.' — '.$milestone->title_id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        Gate::authorize('manage-content');

        if ($this->deletingId === null) {
            return;
        }

        ProfileMilestone::query()->findOrFail($this->deletingId)->delete();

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
        $milestones = ProfileMilestone::query()
            ->when($searchTerm !== '', function (Builder $query) use ($searchTerm): void {
                $like = '%'.$this->escapeLike($searchTerm).'%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('period', 'like', $like)
                        ->orWhere('title_id', 'like', $like)
                        ->orWhere('title_en', 'like', $like)
                        ->orWhere('description_id', 'like', $like)
                        ->orWhere('description_en', 'like', $like);
                });
            })
            ->when($this->statusFilter === 'active', fn (Builder $query) => $query->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn (Builder $query) => $query->where('is_active', false))
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15);

        return view('livewire.admin.milestone-manager', [
            'milestones' => $milestones,
        ])->layout('layouts.admin', ['title' => 'Timeline Profil']);
    }

    private function nullIfEmpty(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
