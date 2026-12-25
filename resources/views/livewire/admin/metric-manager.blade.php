<div class="space-y-5">
    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-[#18181B]">{{ __('site.admin.metrics') }}</p>
            <p class="text-xs text-[#71717A]">Kelola angka statistik counter yang ditampilkan pada halaman beranda publik.</p>
        </div>

        <button
            type="button"
            wire:click="openCreate"
            class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#212529] px-4 py-2 text-sm font-semibold text-[#EFF1F3] transition-colors hover:bg-[#181B1E]"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('site.common.create') }} Statistik</span>
        </button>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-[10px] border border-[#E4E4E7] bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAFAFA] text-xs uppercase tracking-wider text-[#71717A]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nilai Tampil</th>
                        <th class="px-5 py-3 font-semibold">Target Animasi</th>
                        <th class="px-5 py-3 font-semibold">Label (ID / EN)</th>
                        <th class="px-5 py-3 text-center font-semibold">Urutan</th>
                        <th class="px-5 py-3 text-center font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">{{ __('site.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse ($metrics as $metric)
                        <tr wire:key="metric-{{ $metric->id }}" class="hover:bg-[#FAFAFA]">
                            <td class="px-5 py-3.5">
                                <span class="inline-flex items-center rounded-[8px] bg-[#0D1C2F] px-2.5 py-1 text-sm font-bold text-white">
                                    {{ $metric->value_text !== '' ? $metric->value_text : ($metric->prefix.($metric->numeric_target ?? 0).$metric->suffix) }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-[#52525B]">
                                {{ $metric->numeric_target !== null ? number_format($metric->numeric_target) : '-' }}
                            </td>
                            <td class="px-5 py-3.5">
                                <p class="font-medium text-[#18181B]">{{ $metric->label_id }}</p>
                                @if ($metric->label_en)
                                    <p class="text-xs text-[#71717A]">{{ $metric->label_en }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-center text-xs font-medium text-[#52525B]">
                                #{{ $metric->sort_order }}
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <button
                                    type="button"
                                    wire:click="toggleActive({{ $metric->id }})"
                                    class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $metric->is_active ? 'bg-[#4ADE80] text-[#18181B]' : 'bg-[#4D5D6D] text-white' }}"
                                >
                                    {{ $metric->is_active ? __('site.common.active') : __('site.common.inactive') }}
                                </button>
                            </td>
                            <td class="whitespace-nowrap px-5 py-3.5 text-right space-x-2">
                                <button
                                    type="button"
                                    wire:click="openEdit({{ $metric->id }})"
                                    class="rounded-[8px] border border-[#D4D4D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]"
                                >
                                    {{ __('site.common.edit') }}
                                </button>
                                <button
                                    type="button"
                                    wire:click="confirmDelete({{ $metric->id }})"
                                    class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:opacity-90"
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

    {{-- Create / Edit Modal --}}
    @if ($showFormModal)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#050E1A]/60 p-4"
            role="dialog"
            aria-modal="true"
            @keydown.escape.window="$wire.closeModals()"
        >
            <div class="w-full max-w-xl rounded-[15px] border border-[#E4E4E7] bg-white shadow-lg">
                <div class="flex items-center justify-between border-b border-[#E4E4E7] px-6 py-4">
                    <h2 class="text-lg font-semibold text-[#18181B]">
                        {{ $editingId ? __('site.common.edit').' Statistik' : __('site.common.create').' Statistik' }}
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
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Teks Nilai *</label>
                            <input
                                type="text"
                                wire:model.blur="form.value_text"
                                placeholder="Contoh: 15+"
                                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                            >
                            @error('form.value_text')
                                <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Target Numerik</label>
                            <input
                                type="number"
                                min="0"
                                wire:model.blur="form.numeric_target"
                                placeholder="Contoh: 15"
                                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                            >
                            @error('form.numeric_target')
                                <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Prefix</label>
                            <input
                                type="text"
                                wire:model.blur="form.prefix"
                                placeholder="Contoh: Rp "
                                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                            >
                            @error('form.prefix')
                                <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Suffix</label>
                            <input
                                type="text"
                                wire:model.blur="form.suffix"
                                placeholder="Contoh: +"
                                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                            >
                            @error('form.suffix')
                                <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Label (ID) *</label>
                            <input
                                type="text"
                                wire:model.blur="form.label_id"
                                placeholder="Unit Usaha Aktif"
                                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                            >
                            @error('form.label_id')
                                <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Label (EN)</label>
                            <input
                                type="text"
                                wire:model.blur="form.label_en"
                                placeholder="Active Business Units"
                                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                            >
                            @error('form.label_en')
                                <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Urutan</label>
                            <input
                                type="number"
                                min="0"
                                wire:model="form.sort_order"
                                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"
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
                <h3 class="text-lg font-semibold text-[#18181B]">Konfirmasi Hapus Statistik</h3>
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
