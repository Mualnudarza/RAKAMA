<div class="space-y-5">
    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari judul atau slug artikel..."
                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] placeholder-[#71717A] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF] sm:max-w-xs"
            >

            <select wire:model.live="statusFilter" class="rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                <option value="">Semua Status</option>
                <option value="published">{{ __('site.common.published') }}</option>
                <option value="draft">{{ __('site.common.draft') }}</option>
            </select>

            <select wire:model.live="categoryFilter" class="rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                <option value="">{{ __('site.blog.all_categories') }}</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}">{{ $cat->name_id }}</option>
                @endforeach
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
            <span>{{ __('site.common.create') }} Artikel</span>
        </button>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-[10px] border border-[#E4E4E7] bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAFAFA] text-xs uppercase tracking-wider text-[#71717A]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Judul</th>
                        <th class="px-5 py-3 font-semibold">Kategori</th>
                        <th class="px-5 py-3 font-semibold">Penulis</th>
                        <th class="px-5 py-3 font-semibold">Tanggal Tayang</th>
                        <th class="px-5 py-3 text-right font-semibold">Tayangan</th>
                        <th class="px-5 py-3 text-center font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">{{ __('site.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse ($posts as $post)
                        <tr wire:key="post-{{ $post->id }}" class="hover:bg-[#FAFAFA]">
                            <td class="px-5 py-3.5 max-w-xs">
                                <p class="truncate font-semibold text-[#18181B]">{{ $post->title_id }}</p>
                                <p class="truncate font-mono text-[11px] text-[#71717A]">/blog/{{ $post->slug }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-[#52525B]">{{ $post->category?->name_id ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-xs text-[#52525B]">{{ $post->author?->name ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-xs text-[#52525B]">{{ $post->published_at?->format('d M Y H:i') ?? '—' }}</td>
                            <td class="px-5 py-3.5 text-right text-xs font-semibold text-[#18181B]">{{ number_format($post->views_count) }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <button
                                    type="button"
                                    wire:click="toggleStatus({{ $post->id }})"
                                    class="inline-flex rounded-[20px] px-2.5 py-0.5 text-xs font-semibold {{ $post->status === 'published' ? 'bg-[#4ADE80] text-[#18181B]' : 'bg-[#4D5D6D] text-white' }}"
                                >
                                    {{ $post->status === 'published' ? __('site.common.published') : __('site.common.draft') }}
                                </button>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <button type="button" wire:click="openEdit({{ $post->id }})" class="rounded-[8px] border border-[#D4D4D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.edit') }}</button>
                                <button type="button" wire:click="confirmDelete({{ $post->id }})" class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:opacity-90">{{ __('site.common.delete') }}</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-[#71717A]">
                                {{ __('site.admin.no_records') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($posts->hasPages())
            <div class="border-t border-[#E4E4E7] px-5 py-3">
                {{ $posts->links() }}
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
                        {{ $editingId ? __('site.common.edit').' Artikel' : __('site.common.create').' Artikel Baru' }}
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
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Slug URL</label>
                            <div class="flex gap-2">
                                <input type="text" wire:model.blur="form.slug" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                <button type="button" wire:click="generateSlug" class="shrink-0 rounded-[10px] border border-[#D4D4D8] bg-white px-3 py-2 text-xs font-semibold text-[#18181B]">Buat Slug</button>
                            </div>
                            @error('form.slug') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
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
                    </div>

                    <div class="inline-flex rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] p-1">
                        <button type="button" @click="langTab = 'id'" :class="langTab === 'id' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_id_tab') }}</button>
                        <button type="button" @click="langTab = 'en'" :class="langTab === 'en' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_en_tab') }}</button>
                    </div>

                    <div x-show="langTab === 'id'" class="space-y-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Judul Artikel (ID) *</label>
                            <input type="text" wire:model.blur="form.title_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            @error('form.title_id') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Ringkasan (ID)</label>
                            <textarea wire:model.blur="form.excerpt_id" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Isi Artikel HTML (ID) * — otomatis disanitasi server</label>
                            <textarea wire:model.blur="form.body_id" rows="8" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 font-mono text-xs text-[#18181B]"></textarea>
                            @error('form.body_id') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Meta Title (ID)</label>
                                <input type="text" wire:model.blur="form.meta_title_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Meta Description (ID)</label>
                                <input type="text" wire:model.blur="form.meta_description_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            </div>
                        </div>
                    </div>

                    <div x-show="langTab === 'en'" x-cloak class="space-y-4">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Article Title (EN)</label>
                            <input type="text" wire:model.blur="form.title_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Excerpt (EN)</label>
                            <textarea wire:model.blur="form.excerpt_en" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Article Body HTML (EN) — sanitized server-side</label>
                            <textarea wire:model.blur="form.body_en" rows="8" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 font-mono text-xs text-[#18181B]"></textarea>
                        </div>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Meta Title (EN)</label>
                                <input type="text" wire:model.blur="form.meta_title_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Meta Description (EN)</label>
                                <input type="text" wire:model.blur="form.meta_description_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-4 border-t border-[#E4E4E7] pt-4 sm:grid-cols-3">
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Status</label>
                            <select wire:model="form.status" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-2 text-sm text-[#18181B]">
                                <option value="draft">{{ __('site.common.draft') }}</option>
                                <option value="published">{{ __('site.common.published') }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Tanggal Publikasi</label>
                            <input type="datetime-local" wire:model="form.published_at" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-2 text-sm text-[#18181B]">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Gambar Utama</label>
                            <input type="file" wire:model="form.featured_image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-[#52525B] file:mr-2 file:rounded-[8px] file:border-0 file:bg-[#0D1C2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#DEE9F6]">
                            <p class="mt-1 text-[11px] text-[#71717A]">{{ __('site.admin.upload_image_hint') }}</p>
                            @error('form.featured_image') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                            @if ($form->existing_featured_image && ! $form->remove_featured_image)
                                @php
                                    $featSrc = str_starts_with($form->existing_featured_image, '/') || str_starts_with($form->existing_featured_image, 'http')
                                        ? $form->existing_featured_image
                                        : \Illuminate\Support\Facades\Storage::disk('public')->url($form->existing_featured_image);
                                @endphp
                                <div class="mt-2 flex items-center gap-2">
                                    <img src="{{ $featSrc }}" alt="Featured" class="h-10 w-16 rounded border border-[#E4E4E7] object-cover">
                                    <label class="inline-flex items-center gap-1 text-[11px] text-[#52525B]">
                                        <input type="checkbox" wire:model="form.remove_featured_image" class="h-3.5 w-3.5 rounded border-[#D4D4D8]">
                                        <span>Hapus</span>
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-[#E4E4E7] pt-4">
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
