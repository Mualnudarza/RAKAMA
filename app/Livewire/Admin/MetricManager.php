<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\MetricForm;
use App\Models\Metric;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Locked;
use Livewire\Component;

final class MetricManager extends Component
{
    public MetricForm $form;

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

    public function openEdit(int $metricId): void
    {
        Gate::authorize('manage-content');
        $metric = Metric::query()->findOrFail($metricId);
        $this->editingId = $metric->id;
        $this->form->fillFromModel($metric);
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(): void
    {
        Gate::authorize('manage-content');
        $this->form->validate($this->form->rulesFor());

        $metric = $this->editingId !== null
            ? Metric::query()->findOrFail($this->editingId)
            : new Metric;

        $metric->fill([
            'value_text' => trim($this->form->value_text),
            'numeric_target' => $this->form->numeric_target,
            'prefix' => $this->nullIfEmpty($this->form->prefix),
            'suffix' => $this->nullIfEmpty($this->form->suffix),
            'label_id' => trim($this->form->label_id),
            'label_en' => $this->nullIfEmpty($this->form->label_en),
            'sort_order' => $this->form->sort_order,
            'is_active' => $this->form->is_active,
        ]);
        $metric->save();

        $this->showFormModal = false;
        $this->editingId = null;
        $this->form->resetForm();
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function toggleActive(int $metricId): void
    {
        Gate::authorize('manage-content');
        $metric = Metric::query()->findOrFail($metricId);
        $metric->update(['is_active' => ! $metric->is_active]);
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function confirmDelete(int $metricId): void
    {
        Gate::authorize('manage-content');
        $metric = Metric::query()->findOrFail($metricId);
        $this->deletingId = $metric->id;
        $this->deletingLabel = $metric->label_id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        Gate::authorize('manage-content');

        if ($this->deletingId === null) {
            return;
        }

        Metric::query()->findOrFail($this->deletingId)->delete();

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

        return view('livewire.admin.metric-manager', [
            'metrics' => Metric::query()->ordered()->get(),
        ])->layout('layouts.admin', ['title' => __('site.admin.metrics')]);
    }

    private function nullIfEmpty(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }
}
