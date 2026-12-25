<div class="space-y-5">
    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari nama atau URL mitra..."
                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] placeholder-[#71717A] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF] sm:max-w-xs"
            >

            <select
                wire:model.live="statusFilter"
                class="rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
            >
                <option value="">Semua Status</option>
                <option value="active">{{ __('site.common.active') }}</option>
                <option value="inactive">{{ __('site.common.inactive') }}</option>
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
            <span>{{ __('site.common.create') }} Mitra</span>
        </button>
    </div>

    {{-- Partner Cards Grid --}}
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($partners as $partner)
            @php
                $logoSrc = null;
                if ($partner->logo_path) {
                    $logoSrc = str_starts_with($partner->logo_path, '/') || str_starts_with($partner->logo_path, 'http')
                        ? $partner->logo_path
                        : \Illuminate\Support\Facades\Storage::disk('public')->url($partner->logo_path);
                }
            @endphp
            <div wire:key="partner-{{ $partner->id }}" class="flex flex-col overflow-hidden rounded-[10px] border border-[#E4E4E7] bg-white">
                <div class="relative flex h-32 items-center justify-center border-b border-[#E4E4E7] bg-[#F4F4F5] p-5">
                    @if ($logoSrc)
                        <img src="{{ $logoSrc }}" alt="{{ $partner->name }}" class="max-h-20 max-w-full object-contain">
                    @else
                        <span class="text-xs font-medium text-[#71717A]">Logo tidak tersedia</span>
                    @endif

                    <div class="absolute right-3 top-3 flex items-center gap-2">
                        <span class="rounded-full bg-[#0D1C2F]/85 px-2.5 py-0.5 text-[11px] font-semibold text-white">
                            #{{ $partner->sort_order }}
                        </span>
                        <button
                            type="button"
                            wire:click="toggleActive({{ $partner->id }})"
                            class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $partner->is_active ? 'bg-[#4ADE80] text-[#18181B]' : 'bg-[#4D5D6D] text-white' }}"
                        >
                            {{ $partner->is_active ? __('site.common.active') : __('site.common.inactive') }}
                        </button>
                    </div>
                </div>

                <div class="flex flex-1 flex-col p-4">
                    <div class="flex-1 min-w-0">
                        <h3 class="truncate font-semibold text-[#18181B]">{{ $partner->name }}</h3>
                        @if ($partner->url)
                            <a
                                href="{{ $partner->url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-1 block truncate text-xs text-[#0389FF] hover:underline"
                            >
                                {{ $partner->url }}
                            </a>
                        @else
                            <p class="mt-1 text-xs text-[#71717A]">Tanpa tautan eksternal</p>
                        @endif
                    </div>

                    <div class="mt-4 flex justify-end gap-2 border-t border-[#E4E4E7] pt-3">
                        <button
                            type="button"
                            wire:click="openEdit({{ $partner->id }})"
                            class="rounded-[8px] border border-[#D4D4D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]"
                        >
                            {{ __('site.common.edit') }}
                        </button>
                        <button
                            type="button"
                            wire:click="confirmDelete({{ $partner->id }})"
                            class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:opacity-90"
                        >
                            {{ __('site.common.delete') }}
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-[10px] border border-[#E4E4E7] bg-white px-6 py-12 text-center text-sm text-[#71717A]">
                {{ __('site.admin.no_records') }}
            </div>
        @endforelse
    </div>

    @if ($partners->hasPages())
        <div class="rounded-[10px] border border-[#E4E4E7] bg-white px-5 py-3">
            {{ $partners->links() }}
        </div>
    @endif

    {{-- Create / Edit Modal --}}
    @if ($showFormModal)
        <div
            class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-[#050E1A]/60 p-4 sm:p-6"
            role="dialog"
            aria-modal="true"
            @keydown.escape.window="$wire.closeModals()"
        >
            <div class="my-4 w-full max-w-lg rounded-[15px] border border-[#E4E4E7] bg-white shadow-lg">
                <div class="flex items-center justify-between border-b border-[#E4E4E7] px-6 py-4">
                    <h2 class="text-lg font-semibold text-[#18181B]">
                        {{ $editingId ? __('site.common.edit').' Mitra' : __('site.common.create').' Mitra' }}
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
                    <div>
                        <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Nama Mitra *</label>
                        <input
                            type="text"
                            wire:model.blur="form.name"
                            placeholder="Contoh: PT Mitra Strategis"
                            class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                        >
                        @error('form.name')
                            <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">
                            Logo Mitra {{ $editingId ? '(opsional)' : '*' }}
                        </label>
                        <input
                            type="file"
                            wire:model="form.logo"
                            accept="image/jpeg,image/png,image/webp"
                            class="block w-full text-xs text-[#52525B] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#0D1C2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#DEE9F6]"
                        >
                        <p class="mt-1 text-[11px] text-[#71717A]">{{ __('site.admin.upload_image_hint') }}</p>
                        <p wire:loading wire:target="form.logo" class="mt-1 text-xs font-medium text-[#0389FF]">{{ __('site.common.loading') }}</p>
                        @error('form.logo')
                            <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                        @enderror

                        @if ($form->logo && ! $errors->has('form.logo') && method_exists($form->logo, 'temporaryUrl'))
                            <div class="mt-3 rounded-[8px] border border-[#E4E4E7] bg-[#F4F4F5] p-3">
                                <p class="mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#71717A]">Pratinjau Logo Baru</p>
                                <div class="flex h-20 items-center justify-center">
                                    <img src="{{ $form->logo->temporaryUrl() }}" alt="Pratinjau logo baru" class="max-h-16 max-w-full object-contain">
                                </div>
                            </div>
                        @elseif ($form->existing_logo_path)
                            @php
                                $existingLogoSrc = str_starts_with($form->existing_logo_path, '/') || str_starts_with($form->existing_logo_path, 'http')
                                    ? $form->existing_logo_path
                                    : \Illuminate\Support\Facades\Storage::disk('public')->url($form->existing_logo_path);
                            @endphp
                            <div class="mt-3 rounded-[8px] border border-[#E4E4E7] bg-[#F4F4F5] p-3">
                                <p class="mb-2 text-[11px] font-semibold uppercase tracking-wider text-[#71717A]">Logo Saat Ini</p>
                                <div class="flex h-20 items-center justify-center">
                                    <img src="{{ $existingLogoSrc }}" alt="Logo saat ini" class="max-h-16 max-w-full object-contain">
                                </div>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">URL Situs Mitra (opsional)</label>
                        <input
                            type="url"
                            wire:model.blur="form.url"
                            placeholder="https://contoh-mitra.co.id"
                            class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                        >
                        @error('form.url')
                            <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Urutan</label>
                            <input
                                type="number"
                                min="0"
                                wire:model="form.sort_order"
                                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-2 text-sm text-[#18181B]"
                            >
                            @error('form.sort_order')
                                <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="flex items-end pb-2">
                            <label class="inline-flex items-center gap-2 text-sm font-medium text-[#18181B]">
                                <input type="checkbox" wire:model="form.is_active" class="h-4 w-4 rounded border-[#D4D4D8]">
                                <span>{{ __('site.common.active') }}</span>
                            </label>
                        </div>
                    </div>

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
                            wire:target="save,form.logo"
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
                <h3 class="text-lg font-semibold text-[#18181B]">Konfirmasi Hapus Mitra</h3>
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
