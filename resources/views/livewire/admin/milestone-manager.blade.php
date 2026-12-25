<div class="space-y-5">
    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari periode atau judul milestone..."
                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] placeholder-[#71717A] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF] sm:max-w-xs"
            >

            <select wire:model.live="statusFilter" class="rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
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
            <span>{{ __('site.common.create') }} Milestone</span>
        </button>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-[10px] border border-[#E4E4E7] bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAFAFA] text-xs uppercase tracking-wider text-[#71717A]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Periode</th>
                        <th class="px-5 py-3 font-semibold">Judul (ID / EN)</th>
                        <th class="px-5 py-3 text-center font-semibold">Urutan</th>
                        <th class="px-5 py-3 text-center font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">{{ __('site.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse ($milestones as $milestone)
                        <tr wire:key="milestone-{{ $milestone->id }}" class="hover:bg-[#FAFAFA]">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex rounded-[20px] bg-[#0D1C2F] px-3 py-1 text-xs font-semibold text-[#DEE9F6]">
                                    {{ $milestone->period }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-[#18181B]">{{ $milestone->title_id }}</p>
                                @if ($milestone->title_en)
                                    <p class="text-xs text-[#71717A]">{{ $milestone->title_en }}</p>
                                @endif
                                @if ($milestone->description_id)
                                    <p class="mt-1 line-clamp-1 max-w-xl text-xs text-[#52525B]">{{ $milestone->description_id }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-center text-xs text-[#52525B]">{{ $milestone->sort_order }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <button
                                    type="button"
                                    wire:click="toggleActive({{ $milestone->id }})"
                                    class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $milestone->is_active ? 'bg-[#4ADE80] text-[#18181B]' : 'bg-[#4D5D6D] text-white' }}"
                                >
                                    {{ $milestone->is_active ? __('site.common.active') : __('site.common.inactive') }}
                                </button>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <button type="button" wire:click="openEdit({{ $milestone->id }})" class="rounded-[8px] border border-[#D4D4D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.edit') }}</button>
                                <button type="button" wire:click="confirmDelete({{ $milestone->id }})" class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:opacity-90">{{ __('site.common.delete') }}</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-[#71717A]">
                                {{ __('site.admin.no_records') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($milestones->hasPages())
            <div class="border-t border-[#E4E4E7] px-5 py-3">
                {{ $milestones->links() }}
            </div>
        @endif
    </div>

    {{-- Create / Edit Modal --}}
    @if ($showFormModal)
        <div
            class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-[#050E1A]/60 p-4 sm:p-6"
            role="dialog"
            aria-modal="true"
            x-data="{ langTab: 'id' }"
            @keydown.escape.window="$wire.closeModals()"
        >
            <div class="my-4 w-full max-w-2xl rounded-[15px] border border-[#E4E4E7] bg-white shadow-lg">
                <div class="flex items-center justify-between border-b border-[#E4E4E7] px-6 py-4">
                    <h2 class="text-lg font-semibold text-[#18181B]">
                        {{ $editingId ? __('site.common.edit').' Milestone Profil' : __('site.common.create').' Milestone Profil' }}
                    </h2>
                    <button type="button" wire:click="closeModals" class="rounded-[8px] p-1 text-[#71717A] hover:bg-[#F4F4F5]" aria-label="{{ __('site.common.close') }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-5 p-6">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Periode / Tahun *</label>
                            <input type="text" wire:model.blur="form.period" placeholder="Contoh: 2020 atau 2022 - 2024" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.period') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Urutan</label>
                            <input type="number" min="0" wire:model="form.sort_order" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-2 text-sm text-[#18181B]">
                            @error('form.sort_order') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="inline-flex rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] p-1">
                        <button type="button" @click="langTab = 'id'" :class="langTab === 'id' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_id_tab') }}</button>
                        <button type="button" @click="langTab = 'en'" :class="langTab === 'en' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_en_tab') }}</button>
                    </div>

                    <div x-show="langTab === 'id'" class="space-y-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Judul Milestone (ID) *</label>
                            <input type="text" wire:model.blur="form.title_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.title_id') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Deskripsi (ID)</label>
                            <textarea wire:model.blur="form.description_id" rows="4" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                            @error('form.description_id') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div x-show="langTab === 'en'" x-cloak class="space-y-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Milestone Title (EN)</label>
                            <input type="text" wire:model.blur="form.title_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.title_en') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Description (EN)</label>
                            <textarea wire:model.blur="form.description_en" rows="4" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                            @error('form.description_en') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="border-t border-[#E4E4E7] pt-4">
                        <label class="inline-flex items-center gap-2 text-sm font-medium text-[#18181B]">
                            <input type="checkbox" wire:model="form.is_active" class="h-4 w-4 rounded border-[#D4D4D8]">
                            <span>{{ __('site.common.active') }}</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-[#E4E4E7] pt-4">
                        <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.cancel') }}</button>
                        <button type="submit" wire:loading.attr="disabled" class="rounded-[10px] bg-[#212529] px-5 py-2 text-sm font-semibold text-[#EFF1F3] hover:bg-[#181B1E] disabled:opacity-60">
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
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-[#050E1A]/60 p-4" role="dialog" aria-modal="true" @keydown.escape.window="$wire.closeModals()">
            <div class="w-full max-w-md rounded-[15px] border border-[#E4E4E7] bg-white p-6 shadow-lg">
                <h3 class="text-lg font-semibold text-[#18181B]">Konfirmasi Hapus</h3>
                <p class="mt-2 text-sm text-[#52525B]">
                    {{ __('site.common.confirm_delete') }}
                    <span class="mt-1 block font-semibold text-[#18181B]">{{ $deletingLabel }}</span>
                </p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.cancel') }}</button>
                    <button type="button" wire:click="delete" wire:loading.attr="disabled" class="rounded-[10px] bg-[#FF6C5F] px-4 py-2 text-sm font-semibold text-[#18181B] hover:opacity-90">{{ __('site.common.delete') }}</button>
                </div>
            </div>
        </div>
    @endif
</div>
