<div class="space-y-5">
    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari nama atau slug kategori..."
                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] placeholder-[#71717A] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF] sm:max-w-xs"
            >

            <select wire:model.live="typeFilter" class="rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                <option value="">Semua Tipe</option>
                <option value="post">Berita &amp; Artikel</option>
                <option value="business_unit">Unit Usaha</option>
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
            <span>{{ __('site.common.create') }} Kategori</span>
        </button>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-[10px] border border-[#E4E4E7] bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAFAFA] text-xs uppercase tracking-wider text-[#71717A]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Nama (ID / EN)</th>
                        <th class="px-5 py-3 font-semibold">Slug</th>
                        <th class="px-5 py-3 font-semibold">Tipe</th>
                        <th class="px-5 py-3 text-center font-semibold">Penggunaan</th>
                        <th class="px-5 py-3 text-center font-semibold">Urutan</th>
                        <th class="px-5 py-3 text-right font-semibold">{{ __('site.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse ($categories as $category)
                        @php
                            $usage = (int) $category->posts_count + (int) $category->business_units_count;
                        @endphp
                        <tr wire:key="cat-{{ $category->id }}" class="hover:bg-[#FAFAFA]">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-[#18181B]">{{ $category->name_id }}</p>
                                @if ($category->name_en)
                                    <p class="text-xs text-[#71717A]">{{ $category->name_en }}</p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-[#52525B]">{{ $category->slug }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-[20px] px-2.5 py-0.5 text-xs font-semibold {{ $category->type === 'post' ? 'bg-[#0DD3FF] text-[#18181B]' : 'bg-[#FFC220] text-[#18181B]' }}">
                                    {{ $category->type === 'post' ? 'Berita' : 'Unit Usaha' }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center text-xs font-medium text-[#52525B]">{{ $usage }} item</td>
                            <td class="px-5 py-3.5 text-center text-xs text-[#52525B]">{{ $category->sort_order }}</td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <button type="button" wire:click="openEdit({{ $category->id }})" class="rounded-[8px] border border-[#D4D4D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.edit') }}</button>
                                <button type="button" wire:click="confirmDelete({{ $category->id }})" class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:opacity-90">{{ __('site.common.delete') }}</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-sm text-[#71717A]">
                                {{ __('site.admin.no_records') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($categories->hasPages())
            <div class="border-t border-[#E4E4E7] px-5 py-3">
                {{ $categories->links() }}
            </div>
        @endif
    </div>

    {{-- Create / Edit Modal --}}
    @if ($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-[#050E1A]/60 p-4" role="dialog" aria-modal="true" @keydown.escape.window="$wire.closeModals()">
            <div class="w-full max-w-2xl rounded-[15px] border border-[#E4E4E7] bg-white shadow-lg">
                <div class="flex items-center justify-between border-b border-[#E4E4E7] px-6 py-4">
                    <h2 class="text-lg font-semibold text-[#18181B]">
                        {{ $editingId ? __('site.common.edit').' Kategori' : __('site.common.create').' Kategori Baru' }}
                    </h2>
                    <button type="button" wire:click="closeModals" class="rounded-[8px] p-1 text-[#71717A] hover:bg-[#F4F4F5]" aria-label="{{ __('site.common.close') }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-4 p-6">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Tipe Kategori</label>
                            <select wire:model="form.type" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-2 text-sm text-[#18181B]">
                                <option value="post">Berita &amp; Artikel</option>
                                <option value="business_unit">Unit Usaha</option>
                            </select>
                            @error('form.type') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Urutan</label>
                            <input type="number" min="0" wire:model="form.sort_order" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-2 text-sm text-[#18181B]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Nama (ID) *</label>
                            <input type="text" wire:model.blur="form.name_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.name_id') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Name (EN)</label>
                            <input type="text" wire:model.blur="form.name_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Slug URL</label>
                        <div class="flex gap-2">
                            <input type="text" wire:model.blur="form.slug" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            <button type="button" wire:click="generateSlug" class="shrink-0 rounded-[10px] border border-[#D4D4D8] bg-white px-3 py-2 text-xs font-semibold text-[#18181B]">Buat Slug</button>
                        </div>
                        @error('form.slug') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Deskripsi (ID)</label>
                            <textarea wire:model.blur="form.description_id" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Description (EN)</label>
                            <textarea wire:model.blur="form.description_en" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-[#E4E4E7] pt-4">
                        <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.cancel') }}</button>
                        <button type="submit" wire:loading.attr="disabled" class="rounded-[10px] bg-[#212529] px-5 py-2 text-sm font-semibold text-[#EFF1F3] hover:bg-[#181B1E] disabled:opacity-60">{{ __('site.common.save') }}</button>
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
                    <span class="block mt-1 font-semibold text-[#18181B]">{{ $deletingLabel }}</span>
                </p>
                @if ($deletingUsageCount > 0)
                    <p class="mt-3 rounded-[8px] bg-[#FFC220]/30 px-3 py-2 text-xs font-medium text-[#18181B]">
                        Kategori ini sedang digunakan oleh {{ $deletingUsageCount }} item. Jika dihapus, relasi kategori pada item tersebut akan dikosongkan.
                    </p>
                @endif
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.cancel') }}</button>
                    <button type="button" wire:click="delete" wire:loading.attr="disabled" class="rounded-[10px] bg-[#FF6C5F] px-4 py-2 text-sm font-semibold text-[#18181B] hover:opacity-90">{{ __('site.common.delete') }}</button>
                </div>
            </div>
        </div>
    @endif
</div>
