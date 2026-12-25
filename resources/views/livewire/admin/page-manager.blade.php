<div class="space-y-5">
    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari judul atau slug halaman..."
                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] placeholder-[#71717A] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF] sm:max-w-xs"
            >

            <select
                wire:model.live="templateFilter"
                class="rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
            >
                <option value="">Semua Template</option>
                @foreach ($templates as $tpl)
                    <option value="{{ $tpl }}">{{ ucfirst($tpl) }}</option>
                @endforeach
            </select>
        </div>

        <button
            type="button"
            wire:click="openCreate"
            class="inline-flex items-center justify-center gap-2 rounded-[10px] bg-[#212529] px-4 py-2 text-sm font-semibold text-[#EFF1F3] transition-colors hover:bg-[#181B1E] focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('site.common.create') }} Halaman</span>
        </button>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-[10px] border border-[#E4E4E7] bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAFAFA] text-xs uppercase tracking-wider text-[#71717A]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Judul (ID)</th>
                        <th class="px-5 py-3 font-semibold">Slug</th>
                        <th class="px-5 py-3 font-semibold">Template</th>
                        <th class="px-5 py-3 text-center font-semibold">Urutan</th>
                        <th class="px-5 py-3 text-center font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">{{ __('site.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @php
                        $frameworkPages = [
                            'profil' => ['label' => 'Tim & Timeline', 'url' => route('admin.executives.index')],
                            'tata-kelola' => ['label' => 'Tata Kelola', 'url' => url('/admin/governance')],
                            'sumber-daya-sarana-prasarana' => ['label' => 'Sarana & Prasarana', 'url' => url('/admin/facilities')],
                            'kemitraan' => ['label' => 'Mitra', 'url' => url('/admin/partners')],
                            'unit-usaha-berbadan-hukum' => ['label' => 'Unit Usaha', 'url' => route('admin.business-units.index')],
                            'unit-usaha-non-badan-hukum' => ['label' => 'Unit Usaha', 'url' => route('admin.business-units.index')],
                        ];
                    @endphp
                    @forelse ($pages as $page)
                        @php
                            $frameworkMeta = $frameworkPages[$page->slug] ?? null;
                        @endphp
                        <tr wire:key="page-{{ $page->id }}" class="hover:bg-[#FAFAFA]">
                            <td class="px-5 py-3.5">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-semibold text-[#18181B]">{{ $page->title_id }}</p>
                                    @if ($frameworkMeta !== null)
                                        <span class="inline-flex rounded-[20px] bg-[#0D1C2F] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-[#DEE9F6]">
                                            {{ __('site.admin.framework_bound') }}
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-[20px] bg-[#F4F4F5] px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-[#52525B]">
                                            {{ __('site.admin.free_content') }}
                                        </span>
                                    @endif
                                </div>
                                @if ($page->title_en)
                                    <p class="text-xs text-[#71717A]">{{ $page->title_en }}</p>
                                @endif
                                @if ($frameworkMeta !== null)
                                    <p class="mt-1 text-[11px] text-[#71717A]">
                                        Layout mengacu ke <code>docs/business-framework/</code>.
                                        Item dinamis:
                                        <a href="{{ $frameworkMeta['url'] }}" class="font-semibold text-[#18181B] underline hover:opacity-80">{{ $frameworkMeta['label'] }}</a>.
                                    </p>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-[#52525B]">/{{ $page->slug }}</td>
                            <td class="px-5 py-3.5">
                                <span class="inline-flex rounded-[20px] bg-[#F4F4F5] px-2.5 py-0.5 text-xs font-semibold text-[#18181B]">
                                    {{ $page->template }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-center text-[#52525B]">{{ $page->sort_order }}</td>
                            <td class="px-5 py-3.5 text-center">
                                <button
                                    type="button"
                                    wire:click="togglePublish({{ $page->id }})"
                                    class="inline-flex rounded-[20px] px-2.5 py-0.5 text-xs font-semibold transition-opacity hover:opacity-85 {{ $page->is_published ? 'bg-[#4ADE80] text-[#18181B]' : 'bg-[#4D5D6D] text-white' }}"
                                >
                                    {{ $page->is_published ? __('site.common.published') : __('site.common.draft') }}
                                </button>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <button
                                    type="button"
                                    wire:click="openEdit({{ $page->id }})"
                                    class="rounded-[8px] border border-[#D4D4D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]"
                                >
                                    {{ __('site.common.edit') }}
                                </button>
                                <button
                                    type="button"
                                    wire:click="confirmDelete({{ $page->id }})"
                                    class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:opacity-90"
                                >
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

        @if ($pages->hasPages())
            <div class="border-t border-[#E4E4E7] px-5 py-3">
                {{ $pages->links() }}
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
            <div class="my-4 w-full max-w-4xl rounded-[15px] border border-[#E4E4E7] bg-white shadow-[0px_0.25rem_0.5rem_0px_rgba(0,0,0,0.05),0px_1.5rem_2.2rem_0px_rgba(0,0,0,0.1)]">
                <div class="flex items-center justify-between border-b border-[#E4E4E7] px-6 py-4">
                    <h2 class="text-lg font-semibold text-[#18181B]">
                        {{ $editingId ? __('site.common.edit').' Halaman' : __('site.common.create').' Halaman Baru' }}
                    </h2>
                    <button type="button" wire:click="closeModals" class="rounded-[8px] p-1 text-[#71717A] hover:bg-[#F4F4F5] hover:text-[#18181B]" aria-label="{{ __('site.common.close') }}">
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
                                <input
                                    type="text"
                                    wire:model.blur="form.slug"
                                    placeholder="profil-institusi"
                                    class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                                >
                                <button
                                    type="button"
                                    wire:click="generateSlug"
                                    class="shrink-0 rounded-[10px] border border-[#D4D4D8] bg-white px-3 py-2 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]"
                                >
                                    Buat Slug
                                </button>
                            </div>
                            @error('form.slug') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Template</label>
                            <select
                                wire:model="form.template"
                                class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"
                            >
                                @foreach ($templates as $tpl)
                                    <option value="{{ $tpl }}">{{ ucfirst($tpl) }}</option>
                                @endforeach
                            </select>
                            @error('form.template') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Language Tabs --}}
                    <div class="inline-flex rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] p-1">
                        <button
                            type="button"
                            @click="langTab = 'id'"
                            :class="langTab === 'id' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'"
                            class="rounded-[8px] px-4 py-1.5 text-xs font-semibold transition-colors"
                        >
                            {{ __('site.admin.language_id_tab') }}
                        </button>
                        <button
                            type="button"
                            @click="langTab = 'en'"
                            :class="langTab === 'en' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'"
                            class="rounded-[8px] px-4 py-1.5 text-xs font-semibold transition-colors"
                        >
                            {{ __('site.admin.language_en_tab') }}
                        </button>
                    </div>

                    {{-- Indonesian Fields --}}
                    <div x-show="langTab === 'id'" class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Judul (ID) *</label>
                                <input type="text" wire:model.blur="form.title_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]">
                                @error('form.title_id') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Subjudul (ID)</label>
                                <input type="text" wire:model.blur="form.subtitle_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]">
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Ringkasan (ID)</label>
                            <textarea wire:model.blur="form.excerpt_id" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"></textarea>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Konten HTML (ID) — otomatis disanitasi server</label>
                            <textarea wire:model.blur="form.body_id" rows="7" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 font-mono text-xs text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"></textarea>
                            @error('form.body_id') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Meta Title (ID)</label>
                                <input type="text" wire:model.blur="form.meta_title_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]">
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Meta Description (ID)</label>
                                <input type="text" wire:model.blur="form.meta_description_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]">
                            </div>
                        </div>
                    </div>

                    {{-- English Fields --}}
                    <div x-show="langTab === 'en'" x-cloak class="space-y-4">
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Title (EN)</label>
                                <input type="text" wire:model.blur="form.title_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]">
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Subtitle (EN)</label>
                                <input type="text" wire:model.blur="form.subtitle_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]">
                            </div>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Excerpt (EN)</label>
                            <textarea wire:model.blur="form.excerpt_en" rows="2" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"></textarea>
                        </div>

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Body HTML (EN) — sanitized server-side</label>
                            <textarea wire:model.blur="form.body_en" rows="7" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 font-mono text-xs text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"></textarea>
                        </div>

                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Meta Title (EN)</label>
                                <input type="text" wire:model.blur="form.meta_title_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]">
                            </div>
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Meta Description (EN)</label>
                                <input type="text" wire:model.blur="form.meta_description_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]">
                            </div>
                        </div>
                    </div>

                    {{-- Hero Image & Settings --}}
                    <div class="grid grid-cols-1 gap-4 border-t border-[#E4E4E7] pt-4 sm:grid-cols-3">
                        <div class="sm:col-span-2">
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Gambar Hero (opsional)</label>
                            <input type="file" wire:model="form.hero_image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-[#52525B] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#0D1C2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#DEE9F6]">
                            <p class="mt-1 text-[11px] text-[#71717A]">{{ __('site.admin.upload_image_hint') }}</p>
                            @error('form.hero_image') <p class="mt-1 text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror

                            @if ($form->existing_hero_image && ! $form->remove_hero_image)
                                @php
                                    $heroSrc = str_starts_with($form->existing_hero_image, '/') || str_starts_with($form->existing_hero_image, 'http')
                                        ? $form->existing_hero_image
                                        : \Illuminate\Support\Facades\Storage::disk('public')->url($form->existing_hero_image);
                                @endphp
                                <div class="mt-2 flex items-center gap-3">
                                    <img src="{{ $heroSrc }}" alt="Hero preview" class="h-12 w-20 rounded-[5px] border border-[#E4E4E7] object-cover">
                                    <label class="inline-flex items-center gap-1.5 text-xs text-[#52525B]">
                                        <input type="checkbox" wire:model="form.remove_hero_image" class="h-4 w-4 rounded border-[#D4D4D8]">
                                        <span>Hapus gambar saat ini</span>
                                    </label>
                                </div>
                            @endif
                        </div>

                        <div class="space-y-3">
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Urutan</label>
                                <input type="number" min="0" wire:model="form.sort_order" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-2 text-sm text-[#18181B]">
                            </div>
                            <label class="inline-flex items-center gap-2 text-sm font-medium text-[#18181B]">
                                <input type="checkbox" wire:model="form.is_published" class="h-4 w-4 rounded border-[#D4D4D8]">
                                <span>{{ __('site.common.published') }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-[#E4E4E7] pt-4">
                        <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">
                            {{ __('site.common.cancel') }}
                        </button>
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
                    <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">
                        {{ __('site.common.cancel') }}
                    </button>
                    <button type="button" wire:click="delete" wire:loading.attr="disabled" class="rounded-[10px] bg-[#FF6C5F] px-4 py-2 text-sm font-semibold text-[#18181B] hover:opacity-90">
                        {{ __('site.common.delete') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
