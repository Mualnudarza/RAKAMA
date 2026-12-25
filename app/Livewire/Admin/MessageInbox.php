<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\ValidatesSafeUrl;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

final class MessageInbox extends Component
{
    use ValidatesSafeUrl;
    use WithPagination;

    public string $statusFilter = 'all';

    public string $search = '';

    public bool $showDetailModal = false;

    public bool $showDeleteModal = false;

    #[Locked]
    public ?int $selectedId = null;

    #[Locked]
    public ?int $deletingId = null;

    public string $deletingLabel = '';

    public string $adminNote = '';

    public function mount(): void
    {
        Gate::authorize('manage-content');
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function openMessage(int $messageId): void
    {
        Gate::authorize('manage-content');
        $message = ContactMessage::query()->findOrFail($messageId);

        if ($message->status === ContactMessage::STATUS_UNREAD) {
            $message->update(['status' => ContactMessage::STATUS_READ]);
            $this->broadcastUnreadCount();
        }

        $this->selectedId = $message->id;
        $this->adminNote = (string) ($message->admin_note ?? '');
        $this->resetValidation();
        $this->showDetailModal = true;
    }

    public function saveNote(): void
    {
        Gate::authorize('manage-content');

        if ($this->selectedId === null) {
            return;
        }

        $validated = $this->validate([
            'adminNote' => ['nullable', 'string', 'max:2000'],
        ]);

        $message = ContactMessage::query()->findOrFail($this->selectedId);
        $note = trim((string) ($validated['adminNote'] ?? ''));
        $message->update(['admin_note' => $note !== '' ? $note : null]);

        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function updateStatus(int $messageId, string $status): void
    {
        Gate::authorize('manage-content');

        validator(
            ['status' => $status],
            ['status' => ['required', Rule::in(ContactMessage::STATUSES)]]
        )->validate();

        $message = ContactMessage::query()->findOrFail($messageId);
        $message->update(['status' => $status]);

        $this->broadcastUnreadCount();
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function confirmDelete(int $messageId): void
    {
        // Only active administrators may permanently delete contact messages.
        Gate::authorize('manage-settings');

        $message = ContactMessage::query()->findOrFail($messageId);
        $this->deletingId = $message->id;
        $this->deletingLabel = $message->subject;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        Gate::authorize('manage-settings');

        if ($this->deletingId === null) {
            return;
        }

        $deletedId = $this->deletingId;
        ContactMessage::query()->findOrFail($deletedId)->delete();

        if ($this->selectedId === $deletedId) {
            $this->showDetailModal = false;
            $this->selectedId = null;
            $this->adminNote = '';
        }

        $this->showDeleteModal = false;
        $this->deletingId = null;
        $this->deletingLabel = '';

        $this->broadcastUnreadCount();
        $this->dispatch('notify', message: __('site.admin.deleted_success'), type: 'success');
    }

    public function closeModals(): void
    {
        $this->showDetailModal = false;
        $this->showDeleteModal = false;
        $this->selectedId = null;
        $this->deletingId = null;
        $this->deletingLabel = '';
        $this->adminNote = '';
        $this->resetValidation();
    }

    public function render(): View
    {
        Gate::authorize('manage-content');

        $searchTerm = trim($this->search);
        $messages = ContactMessage::query()
            ->when(
                in_array($this->statusFilter, ContactMessage::STATUSES, true),
                fn (Builder $query) => $query->status($this->statusFilter)
            )
            ->when($searchTerm !== '', function (Builder $query) use ($searchTerm): void {
                $like = '%'.$this->escapeLike($searchTerm).'%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like)
                        ->orWhere('subject', 'like', $like);
                });
            })
            ->recent()
            ->paginate(15);

        $selectedMessage = $this->selectedId !== null
            ? ContactMessage::query()->find($this->selectedId)
            : null;

        $counts = [
            'all' => ContactMessage::query()->count(),
            'unread' => ContactMessage::query()->unread()->count(),
            'read' => ContactMessage::query()->status(ContactMessage::STATUS_READ)->count(),
            'archived' => ContactMessage::query()->status(ContactMessage::STATUS_ARCHIVED)->count(),
        ];

        return view('livewire.admin.message-inbox', [
            'messages' => $messages,
            'selectedMessage' => $selectedMessage,
            'counts' => $counts,
        ])->layout('layouts.admin', ['title' => __('site.admin.messages')]);
    }

    private function broadcastUnreadCount(): void
    {
        $this->dispatch('unread-count-updated', count: ContactMessage::query()->unread()->count());
    }
}
