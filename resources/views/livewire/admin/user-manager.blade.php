<div class="space-y-5">
    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari nama atau surel pengguna..."
                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] placeholder-[#71717A] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF] sm:max-w-xs"
            >

            <select
                wire:model.live="roleFilter"
                class="rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
            >
                <option value="">Semua Peran</option>
                <option value="admin">{{ __('site.admin.role_admin') }}</option>
                <option value="editor">{{ __('site.admin.role_editor') }}</option>
            </select>
        </div>

        <button
            type="button"
            wire:click="openCreate"
            class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#212529] px-4 py-2 text-sm font-semibold text-[#EFF1F3] transition-colors hover:bg-[#181B1E]"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('site.common.create') }} Pengguna</span>
        </button>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-[10px] border border-[#E4E4E7] bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAFAFA] text-xs uppercase tracking-wider text-[#71717A]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama</th>
                        <th class="px-5 py-3 font-semibold">Surel</th>
                        <th class="px-5 py-3 text-center font-semibold">Peran</th>
                        <th class="px-5 py-3 text-center font-semibold">Status</th>
                        <th class="px-5 py-3 font-semibold">Dibuat</th>
                        <th class="px-5 py-3 text-right font-semibold">{{ __('site.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse ($users as $user)
                        @php
                            $isSelf = $user->id === $currentUserId;
                        @endphp
                        <tr wire:key="user-{{ $user->id }}" class="hover:bg-[#FAFAFA]">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-[#18181B]">{{ $user->name }}</span>
                                    @if ($isSelf)
                                        <span class="rounded-full bg-[#F4F4F5] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-[#52525B]">
                                            Anda
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-5 py-3.5 text-[#52525B]">{{ $user->email }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $user->isAdmin() ? 'bg-[#0D1C2F] text-white' : 'bg-[#FFC220] text-[#18181B]' }}">
                                    {{ $user->isAdmin() ? __('site.admin.role_admin') : __('site.admin.role_editor') }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <button
                                    type="button"
                                    wire:click="toggleActive({{ $user->id }})"
                                    @if ($isSelf) disabled title="Tidak dapat menonaktifkan akun Anda sendiri." @endif
                                    class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $user->is_active ? 'bg-[#4ADE80] text-[#18181B]' : 'bg-[#4D5D6D] text-white' }} {{ $isSelf ? 'cursor-not-allowed opacity-75' : '' }}"
                                >
                                    {{ $user->is_active ? __('site.common.active') : __('site.common.inactive') }}
                                </button>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-xs text-[#71717A]">
                                {{ $user->created_at?->format('d M Y') ?? '-' }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-2">
                                <button
                                    type="button"
                                    wire:click="openEdit({{ $user->id }})"
                                    class="rounded-[8px] border border-[#D4D4D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]"
                                >
                                    {{ __('site.common.edit') }}
                                </button>
                                <button
                                    type="button"
                                    wire:click="confirmDelete({{ $user->id }})"
                                    @if ($isSelf) disabled title="Tidak dapat menghapus akun Anda sendiri." @endif
                                    class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B] {{ $isSelf ? 'cursor-not-allowed opacity-40' : 'hover:opacity-90' }}"
                                >
                                    {{ __('site.common.delete') }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-[#71717A]">
                                {{ __('site.admin.no_records') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($users->hasPages())
        <div class="rounded-[10px] border border-[#E4E4E7] bg-white px-5 py-3">
            {{ $users->links() }}
        </div>
    @endif

    {{-- Create / Edit Modal --}}
    @if ($showFormModal)
        @php
            $editingSelf = $editingId !== null && $editingId === $currentUserId;
        @endphp
        <div
            class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-[#050E1A]/60 p-4 sm:p-6"
            role="dialog"
            aria-modal="true"
            @keydown.escape.window="$wire.closeModals()"
        >
            <div class="my-4 w-full max-w-lg rounded-[15px] border border-[#E4E4E7] bg-white shadow-lg">
                <div class="flex items-center justify-between border-b border-[#E4E4E7] px-6 py-4">
                    <h2 class="text-lg font-semibold text-[#18181B]">
                        {{ $editingId ? __('site.common.edit').' Pengguna' : __('site.common.create').' Pengguna' }}
                    </h2>
                    <button
                        type="button"
                        wire:click="closeModals"
                        class="rounded-[8px] p-1 text-[#71717A] hover:bg-[#F4F4F5]"
                        aria-label="{{ __('site.common.close') }}"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4 p-6">
                    @if ($editingSelf)
                        <div class="rounded-[10px] border border-[#FFC220] bg-[#FFC220]/15 px-3.5 py-2.5 text-xs text-[#18181B]">
                            Anda sedang mengubah akun Anda sendiri. Peran Administrator dan status aktif tidak dapat dicabut.
                        </div>
                    @endif

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Nama Lengkap *</label>
                        <input
                            type="text"
                            wire:model.blur="name"
                            placeholder="Nama lengkap pengguna"
                            class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                        >
                        @error('name')
                            <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Alamat Surel *</label>
                        <input
                            type="email"
                            wire:model.blur="email"
                            placeholder="pengguna@rakama.id"
                            autocomplete="off"
                            class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                        >
                        @error('email')
                            <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Peran *</label>
                            <select
                                wire:model="role"
                                @if ($editingSelf) disabled @endif
                                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] disabled:cursor-not-allowed disabled:opacity-70"
                            >
                                <option value="editor">{{ __('site.admin.role_editor') }}</option>
                                <option value="admin">{{ __('site.admin.role_admin') }}</option>
                            </select>
                            @error('role')
                                <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex items-end pb-2">
                            <label class="inline-flex items-center gap-2 text-sm font-medium text-[#18181B]">
                                <input
                                    type="checkbox"
                                    wire:model="is_active"
                                    @if ($editingSelf) disabled @endif
                                    class="h-4 w-4 rounded border-[#D4D4D8] disabled:cursor-not-allowed disabled:opacity-70"
                                >
                                <span>{{ __('site.common.active') }}</span>
                            </label>
                        </div>
                    </div>
                    @error('is_active')
                        <p class="rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                    @enderror

                    <div class="grid grid-cols-1 gap-4 border-t border-[#E4E4E7] pt-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">
                                Kata Sandi {{ $editingId ? '(opsional)' : '*' }}
                            </label>
                            <input
                                type="password"
                                wire:model="password"
                                autocomplete="new-password"
                                placeholder="Minimal 10 karakter"
                                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                            >
                            @error('password')
                                <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">
                                Konfirmasi Kata Sandi {{ $editingId ? '(opsional)' : '*' }}
                            </label>
                            <input
                                type="password"
                                wire:model="password_confirmation"
                                autocomplete="new-password"
                                placeholder="Ulangi kata sandi"
                                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                            >
                        </div>
                    </div>
                    @if ($editingId)
                        <p class="text-[11px] text-[#71717A]">Kosongkan kedua kolom kata sandi jika tidak ingin mengubah kata sandi pengguna ini.</p>
                    @endif

                    <div class="flex justify-end gap-3 border-t border-[#E4E4E7] pt-4">
                        <button
                            type="button"
                            wire:click="closeModals"
                            class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]"
                        >
                            {{ __('site.common.cancel') }}
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            wire:target="save"
                            class="rounded-[10px] bg-[#212529] px-5 py-2 text-sm font-semibold text-[#EFF1F3] hover:bg-[#181B1E] disabled:opacity-60"
                        >
                            <span wire:loading.remove wire:target="save">{{ __('site.common.save') }}</span>
                            <span wire:loading wire:target="save">{{ __('site.common.loading') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- Delete Confirmation Modal --}}
    @if ($showDeleteModal)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#050E1A]/60 p-4"
            role="dialog"
            aria-modal="true"
            @keydown.escape.window="$wire.closeModals()"
        >
            <div class="w-full max-w-md rounded-[15px] border border-[#E4E4E7] bg-white p-6 shadow-lg">
                <h3 class="text-lg font-semibold text-[#18181B]">Konfirmasi Hapus Pengguna</h3>
                <p class="mt-2 text-sm text-[#52525B]">
                    {{ __('site.common.confirm_delete') }}
                    <span class="mt-1 block font-semibold text-[#18181B]">{{ $deletingLabel }}</span>
                </p>
                <div class="mt-6 flex justify-end gap-3">
                    <button
                        type="button"
                        wire:click="closeModals"
                        class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]"
                    >
                        {{ __('site.common.cancel') }}
                    </button>
                    <button
                        type="button"
                        wire:click="delete"
                        wire:loading.attr="disabled"
                        class="rounded-[10px] bg-[#FF6C5F] px-4 py-2 text-sm font-semibold text-[#18181B] hover:opacity-90"
                    >
                        {{ __('site.common.delete') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
