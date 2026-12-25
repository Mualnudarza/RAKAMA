<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use App\Livewire\Forms\Admin\ValidatesSafeUrl;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

final class UserManager extends Component
{
    use ValidatesSafeUrl;
    use WithPagination;

    public string $search = '';

    public string $roleFilter = '';

    public string $name = '';

    public string $email = '';

    public string $role = User::ROLE_EDITOR;

    public string $password = '';

    public string $password_confirmation = '';

    public bool $is_active = true;

    public bool $showFormModal = false;

    public bool $showDeleteModal = false;

    #[Locked]
    public ?int $editingId = null;

    #[Locked]
    public ?int $deletingId = null;

    public string $deletingLabel = '';

    public function mount(): void
    {
        Gate::authorize('manage-users');
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingRoleFilter(): void
    {
        $this->resetPage();
    }

    public function openCreate(): void
    {
        Gate::authorize('manage-users');
        $this->editingId = null;
        $this->resetFormFields();
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function openEdit(int $userId): void
    {
        Gate::authorize('manage-users');
        $user = User::query()->findOrFail($userId);

        $this->editingId = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        $this->is_active = $user->is_active;
        $this->password = '';
        $this->password_confirmation = '';
        $this->resetValidation();
        $this->showFormModal = true;
    }

    public function save(): void
    {
        Gate::authorize('manage-users');

        $isEditing = $this->editingId !== null;
        $this->name = trim($this->name);
        $this->email = strtolower(trim($this->email));

        $emailRule = Rule::unique(User::class, 'email');
        if ($isEditing) {
            $emailRule = $emailRule->ignore($this->editingId);
        }

        $passwordRules = $isEditing
            ? ['nullable', 'string', 'min:10', 'confirmed']
            : ['required', 'string', 'min:10', 'confirmed'];

        $this->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:191', $emailRule],
            'role' => ['required', 'string', Rule::in([User::ROLE_ADMIN, User::ROLE_EDITOR])],
            'is_active' => ['boolean'],
            'password' => $passwordRules,
        ]);

        $currentUserId = (int) auth()->id();

        if ($isEditing && $this->editingId === $currentUserId) {
            if ($this->role !== User::ROLE_ADMIN) {
                $message = 'Anda tidak dapat menurunkan peran akun Anda sendiri dari Administrator.';
                $this->addError('role', $message);
                $this->dispatch('notify', message: $message, type: 'error');

                return;
            }

            if (! $this->is_active) {
                $message = 'Anda tidak dapat menonaktifkan akun Anda sendiri.';
                $this->addError('is_active', $message);
                $this->dispatch('notify', message: $message, type: 'error');

                return;
            }
        }

        $user = $isEditing
            ? User::query()->findOrFail($this->editingId)
            : new User;

        $attributes = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
            'is_active' => $this->is_active,
        ];

        if ($this->password !== '') {
            $attributes['password'] = $this->password;
        }

        $user->fill($attributes);
        $user->save();

        $this->showFormModal = false;
        $this->editingId = null;
        $this->resetFormFields();
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function toggleActive(int $userId): void
    {
        Gate::authorize('manage-users');

        $user = User::query()->findOrFail($userId);

        if ($user->id === (int) auth()->id()) {
            $this->dispatch('notify', message: 'Anda tidak dapat menonaktifkan akun Anda sendiri.', type: 'error');

            return;
        }

        $user->update(['is_active' => ! $user->is_active]);
        $this->dispatch('notify', message: __('site.admin.saved_success'), type: 'success');
    }

    public function confirmDelete(int $userId): void
    {
        Gate::authorize('manage-users');

        $user = User::query()->findOrFail($userId);

        if ($user->id === (int) auth()->id()) {
            $this->dispatch('notify', message: 'Anda tidak dapat menghapus akun Anda sendiri.', type: 'error');

            return;
        }

        $this->deletingId = $user->id;
        $this->deletingLabel = "{$user->name} ({$user->email})";
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        Gate::authorize('manage-users');

        if ($this->deletingId === null) {
            return;
        }

        if ($this->deletingId === (int) auth()->id()) {
            $this->showDeleteModal = false;
            $this->deletingId = null;
            $this->deletingLabel = '';
            $this->dispatch('notify', message: 'Anda tidak dapat menghapus akun Anda sendiri.', type: 'error');

            return;
        }

        User::query()->findOrFail($this->deletingId)->delete();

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
        $this->resetFormFields();
        $this->resetValidation();
    }

    public function render(): View
    {
        Gate::authorize('manage-users');

        $searchTerm = trim($this->search);
        $users = User::query()
            ->select(['id', 'name', 'email', 'role', 'is_active', 'created_at', 'updated_at'])
            ->when($searchTerm !== '', function (Builder $query) use ($searchTerm): void {
                $like = '%'.$this->escapeLike($searchTerm).'%';
                $query->where(function (Builder $sub) use ($like): void {
                    $sub->where('name', 'like', $like)
                        ->orWhere('email', 'like', $like);
                });
            })
            ->when(
                in_array($this->roleFilter, [User::ROLE_ADMIN, User::ROLE_EDITOR], true),
                fn (Builder $query) => $query->where('role', $this->roleFilter)
            )
            ->orderByDesc('is_active')
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(12);

        return view('livewire.admin.user-manager', [
            'users' => $users,
            'currentUserId' => (int) auth()->id(),
        ])->layout('layouts.admin', ['title' => __('site.admin.users')]);
    }

    private function resetFormFields(): void
    {
        $this->name = '';
        $this->email = '';
        $this->role = User::ROLE_EDITOR;
        $this->password = '';
        $this->password_confirmation = '';
        $this->is_active = true;
    }
}
