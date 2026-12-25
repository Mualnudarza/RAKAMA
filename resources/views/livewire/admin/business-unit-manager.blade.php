<div class="space-y-5">
    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari nama atau slug unit usaha..."
                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] placeholder-[#71717A] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF] sm:max-w-xs"
            >

            <select
                wire:model.live="entityTypeFilter"
                class="rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
            >
                <option value="">{{ __('site.units.filter_all') }}</option>
                <option value="legal_entity">{{ __('site.units.type_legal_entity') }}</option>
                <option value="non_legal_entity">{{ __('site.units.type_non_legal_entity') }}</option>
                <option value="special_unit">{{ __('site.units.type_special_unit') }}</option>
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
            <span>{{ __('site.common.create') }} Unit Usaha</span>
        </button>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-[10px] border border-[#E4E4E7] bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAFAFA] text-xs uppercase tracking-wider text-[#71717A]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Unit Usaha</th>
                        <th class="px-5 py-3 font-semibold">Tipe Entitas</th>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 text-center font-semibold">Sorotan</th>
                        <th class="px-5 py-3 text-center font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">{{ __('site.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse ($units as $unit)
                        @php
                            $typeLabel = match($unit->entity_type) {
                                'legal_entity' => __('site.units.type_legal_entity'),
                                'non_legal_entity' => __('site.units.type_non_legal_entity'),
                                'special_unit' => __('site.units.type_special_unit'),
                                default => $unit->entity_type,
                            };
                        @endphp
                        <tr wire:key="unit-{{ $unit->id }}" class="hover:bg-[#FAFAFA]">
                            <td class="px-5 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($unit->logo_path)
                                        @php
                                            $logoUrl = str_starts_with($unit->logo_path, '/') || str_starts_with($unit->logo_path, 'http')
                                                ? $unit->logo_path
                                                : \Illuminate\Support\Facades\Storage::disk('public')->url($unit->logo_path);
                                        @endphp
                                        <img src="{{ $logoUrl }}" alt="{{ $unit->name_id }}" class="h-9 w-9 shrink-0 rounded-[5px] border border-[#E4E4E7] bg-white object-contain p-0.5">
                                    @else
                                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-[5px] bg-[#F4F4F5] text-xs font-semibold text-[#52525B]">
                                            {{ strtoupper(substr($unit->name_id, 0, 2)) }}
                                        </span>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-[#18181B]">{{ $unit->name_id }}</p>
                                        <p class="font-mono text-[11px] text-[#71717A]">/{{ $unit->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-[20px] bg-[#F4F4F5] px-2.5 py-0.5 text-xs font-semibold text-[#18181B]">
                                    {{ $typeLabel }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-[#52525B]">{{ $unit->category?->name_id ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <button
                                    type="button"
                                    wire:click="toggleFeatured({{ $unit->id }})"
                                    class="inline-flex rounded-[20px] px-2.5 py-0.5 text-xs font-semibold {{ $unit->is_featured ? 'bg-[#FFC220] text-[#18181B]' : 'bg-[#F4F4F5] text-[#52525B]' }}"
                                >
                                    {{ $unit->is_featured ? __('site.units.featured_badge') : 'Biasa' }}
                                </button>
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <button
                                    type="button"
                                    wire:click="togglePublish({{ $unit->id }})"
                                    class="inline-flex rounded-[20px] px-2.5 py-0.5 text-xs font-semibold {{ $unit->is_published ? 'bg-[#4ADE80] text-[#18181B]' : 'bg-[#4D5D6D] text-white' }}"
                                >
                                    {{ $unit->is_published ? __('site.common.published') : __('site.common.draft') }}
                                </button>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <button type="button" wire:click="openEdit({{ $unit->id }})" class="rounded-[8px] border border-[#D4D4D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]">
                                    {{ __('site.common.edit') }}
                                </button>
                                <button type="button" wire:click="confirmDelete({{ $unit->id }})" class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:opacity-90">
                                    {{ __('site.common.delete') }}
                                </button>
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

        @if ($units->hasPages())
            <div class="border-t border-[#E4E4E7] px-5 py-3">
                {{ $units->links() }}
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
            <div class="my-4 w-full max-w-4xl rounded-[15px] border border-[#E4E4E7] bg-white shadow-lg">
                <div class="flex items-center justify-between border-b border-[#E4E4E7] px-6 py-4">
                    <h2 class="text-lg font-semibold text-[#18181B]">
                        {{ $editingId ? __('site.common.edit').' Unit Usaha' : __('site.common.create').' Unit Usaha' }}
                    </h2>
                    <button type="button" wire:click="closeModals" class="rounded-[8px] p-1 text-[#71717A] hover:bg-[#F4F4F5]" aria-label="{{ __('site.common.close') }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-5 p-6">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Tipe Entitas</label>
                            <select wire:model="form.entity_type" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-2 text-sm text-[#18181B]">
                                <option value="legal_entity">{{ __('site.units.type_legal_entity') }}</option>
                                <option value="non_legal_entity">{{ __('site.units.type_non_legal_entity') }}</option>
                                <option value="special_unit">{{ __('site.units.type_special_unit') }}</option>
                            </select>
                            @error('form.entity_type') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Kategori</label>
                            <select wire:model="form.category_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-2 text-sm text-[#18181B]">
                                <option value="">— Tanpa Kategori —</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name_id }}</option>
                                @endforeach
                            </select>
                            @error('form.category_id') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Slug URL</label>
                            <div class="flex gap-2">
                                <input type="text" wire:model.blur="form.slug" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-2 text-sm text-[#18181B]">
                                <button type="button" wire:click="generateSlug" class="shrink-0 rounded-[10px] border border-[#D4D4D8] bg-white px-2.5 py-2 text-xs font-semibold text-[#18181B]">Auto</button>
                            </div>
                            @error('form.slug') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="inline-flex rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] p-1">
                        <button type="button" @click="langTab = 'id'" :class="langTab === 'id' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_id_tab') }}</button>
                        <button type="button" @click="langTab = 'en'" :class="langTab === 'en' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_en_tab') }}</button>
                    </div>

                    <div x-show="langTab === 'id'" class="space-y-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Nama Unit (ID) *</label>
                            <input type="text" wire:model.blur="form.name_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.name_id') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Ringkasan (ID)</label>
                            <textarea wire:model.blur="form.summary_id" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Deskripsi HTML (ID) — otomatis disanitasi server</label>
                            <textarea wire:model.blur="form.description_id" rows="5" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 font-mono text-xs text-[#18181B]"></textarea>
                        </div>
                    </div>

                    <div x-show="langTab === 'en'" x-cloak class="space-y-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Unit Name (EN)</label>
                            <input type="text" wire:model.blur="form.name_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Summary (EN)</label>
                            <textarea wire:model.blur="form.summary_en" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Description HTML (EN) — sanitized server-side</label>
                            <textarea wire:model.blur="form.description_en" rows="5" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 font-mono text-xs text-[#18181B]"></textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 border-t border-[#E4E4E7] pt-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">URL Website Eksternal</label>
                            <input type="url" wire:model.blur="form.external_url" placeholder="https://..." class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.external_url') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Email Unit</label>
                            <input type="email" wire:model.blur="form.email" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.email') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Telepon</label>
                            <input type="text" wire:model.blur="form.phone" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Alamat</label>
                            <input type="text" wire:model.blur="form.address" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 border-t border-[#E4E4E7] pt-4 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Logo Unit</label>
                            <input type="file" wire:model="form.logo" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-[#52525B] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#0D1C2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#DEE9F6]">
                            <p class="mt-1 text-[11px] text-[#71717A]">{{ __('site.admin.upload_image_hint') }}</p>
                            @error('form.logo') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                            @if ($form->existing_logo_path && ! $form->remove_logo)
                                @php
                                    $existingLogo = str_starts_with($form->existing_logo_path, '/') || str_starts_with($form->existing_logo_path, 'http')
                                        ? $form->existing_logo_path
                                        : \Illuminate\Support\Facades\Storage::disk('public')->url($form->existing_logo_path);
                                @endphp
                                <div class="mt-2 flex items-center gap-3">
                                    <img src="{{ $existingLogo }}" alt="Logo" class="h-10 w-10 rounded border border-[#E4E4E7] object-contain p-0.5">
                                    <label class="inline-flex items-center gap-1.5 text-xs text-[#52525B]">
                                        <input type="checkbox" wire:model="form.remove_logo" class="h-4 w-4 rounded border-[#D4D4D8]">
                                        <span>Hapus logo</span>
                                    </label>
                                </div>
                            @endif
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Cover Image</label>
                            <input type="file" wire:model="form.cover_image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-[#52525B] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#0D1C2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#DEE9F6]">
                            <p class="mt-1 text-[11px] text-[#71717A]">{{ __('site.admin.upload_image_hint') }}</p>
                            @error('form.cover_image') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                            @if ($form->existing_cover_image && ! $form->remove_cover_image)
                                @php
                                    $existingCover = str_starts_with($form->existing_cover_image, '/') || str_starts_with($form->existing_cover_image, 'http')
                                        ? $form->existing_cover_image
                                        : \Illuminate\Support\Facades\Storage::disk('public')->url($form->existing_cover_image);
                                @endphp
                                <div class="mt-2 flex items-center gap-3">
                                    <img src="{{ $existingCover }}" alt="Cover" class="h-10 w-16 rounded border border-[#E4E4E7] object-cover">
                                    <label class="inline-flex items-center gap-1.5 text-xs text-[#52525B]">
                                        <input type="checkbox" wire:model="form.remove_cover_image" class="h-4 w-4 rounded border-[#D4D4D8]">
                                        <span>Hapus cover</span>
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[#E4E4E7] pt-4">
                        <div class="flex flex-wrap items-center gap-5">
                            <label class="inline-flex items-center gap-2 text-sm font-medium text-[#18181B]">
                                <input type="checkbox" wire:model="form.is_published" class="h-4 w-4 rounded border-[#D4D4D8]">
                                <span>{{ __('site.common.published') }}</span>
                            </label>
                            <label class="inline-flex items-center gap-2 text-sm font-medium text-[#18181B]">
                                <input type="checkbox" wire:model="form.is_featured" class="h-4 w-4 rounded border-[#D4D4D8]">
                                <span>{{ __('site.units.featured_badge') }}</span>
                            </label>
                            <div class="flex items-center gap-2">
                                <label class="text-xs font-semibold text-[#3F3F46]">Urutan</label>
                                <input type="number" min="0" wire:model="form.sort_order" class="w-20 rounded-[8px] border border-[#E4E4E7] bg-[#F4F4F5] px-2.5 py-1.5 text-sm text-[#18181B]">
                            </div>
                        </div>

                        <div class="flex gap-3">
                            <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.cancel') }}</button>
                            <button type="submit" wire:loading.attr="disabled" class="rounded-[10px] bg-[#212529] px-5 py-2 text-sm font-semibold text-[#EFF1F3] hover:bg-[#181B1E] disabled:opacity-60">
                                <span wire:loading.remove wire:target="save">{{ __('site.common.save') }}</span>
                                <span wire:loading wire:target="save">{{ __('site.common.loading') }}</span>
                            </button>
                        </div>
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
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.cancel') }}</button>
                    <button type="button" wire:click="delete" wire:loading.attr="disabled" class="rounded-[10px] bg-[#FF6C5F] px-4 py-2 text-sm font-semibold text-[#18181B] hover:opacity-90">{{ __('site.common.delete') }}</button>
                </div>
            </div>
        </div>
    @endif
</div>
