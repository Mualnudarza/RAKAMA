<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\GovernanceItemForm;
use App\Livewire\Forms\Admin\ValidatesSafeUrl;
use App\Models\GovernanceItem;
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

final class GovernanceManager extends Component
{
    use ValidatesSafeUrl;
    use WithFileUploads;
    use WithPagination;

    /**
     * @var array<string, string>
     */
    public const TAB_LABELS = [
        GovernanceItem::TYPE_STRATEGIC_PLAN => 'Rencana Strategis',
        GovernanceItem::TYPE_SOP => 'SOP (A4 + PDF)',
        GovernanceItem::TYPE_FINANCIAL_REPORT => 'Laporan Keuangan',
        GovernanceItem::TYPE_PNBP_METRIC => 'Kontribusi PNBP',
    ];

    public GovernanceItemForm $form;

    #[Locked]
    public string $activeTab = GovernanceItem::TYPE_STRATEGIC_PLAN;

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

    public function setTab(string $tab): void
    {
        Gate::authorize('manage-content');

        if (! array_key_exists($tab, self::TAB_LABELS)) {
            return;
        }

        $this->activeTab = $tab;
        $this->search = '';
        $this->statusFilter = '';
        $this->closeModals();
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

    public function openEdit(int $itemId): void
    {
        Gate::authorize('manage-content');

        $item = GovernanceItem::query()->findOrFail($itemId);
        $this->activeTab = $item->type;
        $this->editingId = $item->id;
        $this->form->fillFromModel($item);
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        $isEditing = $this->editingId !== null;
        $existingItem = $isEditing
            ? GovernanceItem::query()->findOrFail($this->editingId)
            : null;
        $type = $existingItem !== null ? $existingItem->type : $this->activeTab;

        if (! in_array($type, GovernanceItem::TYPES, true)) {
            return;
        }

        $this->form->validate($this->form->rulesFor($type));

        $newUploads = [];
        $oldUrlsToCheckDelete = [];
        $uploadedImageUrl = null;
        $uploadedFileUrl = null;

        try {
            if ($type === GovernanceItem::TYPE_SOP && $this->form->image_upload !== null) {
                $storedImagePath = $media->storeImage($this->form->image_upload, 'governance/sop');
                $newUploads[] = $storedImagePath;
                $uploadedImageUrl = Storage::disk(MediaStorageService::DISK)->url($storedImagePath);
            }

            if (
                in_array($type, [GovernanceItem::TYPE_SOP, GovernanceItem::TYPE_FINANCIAL_REPORT], true)
                && $this->form->file_upload !== null
            ) {
                $storedFilePath = $media->storeDocument($this->form->file_upload, 'governance/documents');
                $newUploads[] = $storedFilePath;
                $uploadedFileUrl = Storage::disk(MediaStorageService::DISK)->url($storedFilePath);
            }

            DB::transaction(function () use (
                $isEditing,
                $type,
                $uploadedImageUrl,
                $uploadedFileUrl,
                &$oldUrlsToCheckDelete
            ): void {
                $item = $isEditing
                    ? GovernanceItem::query()->findOrFail($this->editingId)
                    : new GovernanceItem;

                $currentImagePath = $item->image_path;
                $currentFilePath = $item->file_path;

                $payload = [
                    'type' => $type,
                    'code' => null,
                    'period' => null,
                    'value_text' => null,
                    'title_id' => null,
                    'title_en' => null,
                    'subtitle_id' => null,
                    'subtitle_en' => null,
                    'description_id' => null,
                    'description_en' => null,
                    'image_path' => null,
                    'file_path' => null,
                    'sort_order' => $this->form->sort_order,
                    'is_active' => $this->form->is_active,
                ];

                if ($type === GovernanceItem::TYPE_STRATEGIC_PLAN) {
                    $payload['code'] = $this->nullIfEmpty($this->form->code);
                    $payload['title_id'] = trim($this->form->title_id);
                    $payload['title_en'] = $this->nullIfEmpty($this->form->title_en);
                    $payload['description_id'] = trim($this->form->description_id);
                    $payload['description_en'] = $this->nullIfEmpty($this->form->description_en);
                } elseif ($type === GovernanceItem::TYPE_SOP) {
                    $nextImagePath = $currentImagePath;
                    if ($uploadedImageUrl !== null) {
                        $nextImagePath = $uploadedImageUrl;
                        if ($currentImagePath !== null && $currentImagePath !== $nextImagePath) {
                            $oldUrlsToCheckDelete[] = ['column' => 'image_path', 'url' => $currentImagePath];
                        }
                    } elseif ($this->form->remove_image) {
                        $nextImagePath = null;
                        if ($currentImagePath !== null) {
                            $oldUrlsToCheckDelete[] = ['column' => 'image_path', 'url' => $currentImagePath];
                        }
                    }

                    $nextFilePath = $this->resolveNextFilePath(
                        $currentFilePath,
                        $uploadedFileUrl,
                        $oldUrlsToCheckDelete
                    );

                    $payload['code'] = trim($this->form->code);
                    $payload['title_id'] = trim($this->form->title_id);
                    $payload['title_en'] = $this->nullIfEmpty($this->form->title_en);
                    $payload['subtitle_id'] = $this->nullIfEmpty($this->form->subtitle_id);
                    $payload['subtitle_en'] = $this->nullIfEmpty($this->form->subtitle_en);
                    $payload['image_path'] = $nextImagePath;
                    $payload['file_path'] = $nextFilePath;
                } elseif ($type === GovernanceItem::TYPE_FINANCIAL_REPORT) {
                    $nextFilePath = $this->resolveNextFilePath(
                        $currentFilePath,
                        $uploadedFileUrl,
                        $oldUrlsToCheckDelete
                    );

                    $payload['period'] = trim($this->form->period);
                    $payload['title_id'] = trim($this->form->title_id);
                    $payload['title_en'] = $this->nullIfEmpty($this->form->title_en);
                    $payload['subtitle_id'] = $this->nullIfEmpty($this->form->subtitle_id);
                    $payload['subtitle_en'] = $this->nullIfEmpty($this->form->subtitle_en);
                    $payload['file_path'] = $nextFilePath;
                } elseif ($type === GovernanceItem::TYPE_PNBP_METRIC) {
                    $payload['value_text'] = trim($this->form->value_text);
                    $payload['description_id'] = trim($this->form->description_id);
                    $payload['description_en'] = $this->nullIfEmpty($this->form->description_en);
                }

                $item->fill($payload);
                $item->save();
            });
        } catch (Throwable $exception) {
            foreach ($newUploads as $newPath) {
                $media->delete($newPath);
            }

            throw $exception;
        }

        foreach ($oldUrlsToCheckDelete as $entry) {
            $this->deleteManagedUrlIfUnused($media, $entry['column'], $entry['url']);
        }

        $this->showFormModal = false;
        $this->editingId = null;
        $this->form->resetForm();
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function toggleActive(int $itemId): void
    {
        Gate::authorize('manage-content');

        $item = GovernanceItem::query()->findOrFail($itemId);
        $item->update(['is_active' => ! $item->is_active]);
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function confirmDelete(int $itemId): void
    {
        Gate::authorize('manage-content');

        $item = GovernanceItem::query()->findOrFail($itemId);
        $this->deletingId = $item->id;
        $this->deletingLabel = match ($item->type) {
            GovernanceItem::TYPE_PNBP_METRIC => trim(($item->value_text ?? '').' - '.($item->description_id ?? '')),
            GovernanceItem::TYPE_FINANCIAL_REPORT => trim(($item->period ?? '').' - '.($item->title_id ?? '')),
            default => trim(($item->code ? $item->code.' - ' : '').($item->title_id ?? '')),
        };
        $this->showDeleteModal = true;
    }

    public function delete(MediaStorageService $media): void
    {
        Gate::authorize('manage-content');

        if ($this->deletingId === null) {
            return;
        }

        $item = GovernanceItem::query()->findOrFail($this->deletingId);
        $imageUrl = $item->image_path;
        $fileUrl = $item->file_path;
        $item->delete();

        if ($imageUrl !== null) {
            $this->deleteManagedUrlIfUnused($media, 'image_path', $imageUrl);
        }

        if ($fileUrl !== null) {
            $this->deleteManagedUrlIfUnused($media, 'file_path', $fileUrl);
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
        $items = GovernanceItem::query()
            ->ofType($this->activeTab)
            ->when($searchTerm !== '', function (Builder $query) use ($searchTerm): void {
                $like = '%'.$this->escapeLike($searchTerm).'%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('code', 'like', $like)
                        ->orWhere('period', 'like', $like)
                        ->orWhere('value_text', 'like', $like)
                        ->orWhere('title_id', 'like', $like)
                        ->orWhere('title_en', 'like', $like)
                        ->orWhere('subtitle_id', 'like', $like)
                        ->orWhere('subtitle_en', 'like', $like)
                        ->orWhere('description_id', 'like', $like)
                        ->orWhere('description_en', 'like', $like);
                });
            })
            ->when($this->statusFilter === 'active', fn (Builder $query) => $query->where('is_active', true))
            ->when($this->statusFilter === 'inactive', fn (Builder $query) => $query->where('is_active', false))
            ->ordered()
            ->paginate(12);

        $rawCounts = GovernanceItem::query()
            ->selectRaw('type, COUNT(*) as total_count, SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count')
            ->groupBy('type')
            ->get()
            ->keyBy('type');

        $tabCounts = [];
        foreach (array_keys(self::TAB_LABELS) as $typeKey) {
            $row = $rawCounts->get($typeKey);
            $tabCounts[$typeKey] = [
                'active' => (int) ($row->active_count ?? 0),
                'total' => (int) ($row->total_count ?? 0),
            ];
        }

        return view('livewire.admin.governance-manager', [
            'items' => $items,
            'tabLabels' => self::TAB_LABELS,
            'tabCounts' => $tabCounts,
        ])->layout('layouts.admin', ['title' => 'Tata Kelola & Laporan']);
    }

    /**
     * @param  list<array{column: string, url: string}>  $oldUrlsToCheckDelete
     */
    private function resolveNextFilePath(
        ?string $currentFilePath,
        ?string $uploadedFileUrl,
        array &$oldUrlsToCheckDelete,
    ): ?string {
        $nextFilePath = $currentFilePath;

        if ($uploadedFileUrl !== null) {
            $nextFilePath = $uploadedFileUrl;
        } elseif ($this->form->remove_file) {
            $nextFilePath = null;
        } else {
            $inputPath = $this->nullIfEmpty($this->form->file_path_input);
            $nextFilePath = $inputPath;
        }

        if ($currentFilePath !== null && $currentFilePath !== $nextFilePath) {
            $oldUrlsToCheckDelete[] = ['column' => 'file_path', 'url' => $currentFilePath];
        }

        return $nextFilePath;
    }

    private function deleteManagedUrlIfUnused(MediaStorageService $media, string $column, string $url): void
    {
        if (! in_array($column, ['image_path', 'file_path'], true)) {
            return;
        }

        $diskPath = $this->extractPublicDiskPath($url);
        if ($diskPath === null) {
            return;
        }

        $stillReferenced = GovernanceItem::query()->where($column, $url)->exists();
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
