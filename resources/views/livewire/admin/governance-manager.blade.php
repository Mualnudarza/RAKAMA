<div class="space-y-5">
    {{-- Page Header & Public Link --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-base font-semibold text-[#18181B]">Tata Kelola &amp; Laporan</h2>
            <p class="mt-0.5 text-xs text-[#71717A]">Kelola rencana strategis, dokumen SOP, laporan keuangan, dan metrik kontribusi PNBP.</p>
        </div>

        <a
            href="{{ url('/tata-kelola') }}"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center gap-2 rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] transition-colors hover:bg-[#F4F4F5]"
        >
            <span>Lihat Halaman Publik</span>
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5M10 14L19 5M19 13v5a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h5" />
            </svg>
        </a>
    </div>

    {{-- Section Tabs --}}
    <div class="flex flex-wrap gap-1.5 rounded-[10px] border border-[#E4E4E7] bg-white p-1.5">
        @foreach ($tabLabels as $tabKey => $tabLabel)
            @php
                $count = $tabCounts[$tabKey] ?? ['active' => 0, 'total' => 0];
                $isActiveTab = $activeTab === $tabKey;
            @endphp
            <button
                type="button"
                wire:click="setTab('{{ $tabKey }}')"
                class="inline-flex items-center gap-2 rounded-[8px] px-4 py-2 text-sm font-semibold transition-colors {{ $isActiveTab ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#18181B]' }}"
            >
                <span>{{ $tabLabel }}</span>
                <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $isActiveTab ? 'bg-white/15 text-white' : 'bg-[#F4F4F5] text-[#52525B]' }}">
                    {{ $count['active'] }}/{{ $count['total'] }}
                </span>
            </button>
        @endforeach
    </div>

    {{-- Toolbar --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex flex-1 flex-col gap-3 sm:flex-row sm:items-center">
            <input
                type="search"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari kode, periode, judul, atau keterangan..."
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
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>{{ __('site.common.create') }} {{ $tabLabels[$activeTab] ?? 'Item' }}</span>
        </button>
    </div>

    {{-- Table Content --}}
    <div class="overflow-hidden rounded-[10px] border border-[#E4E4E7] bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAFAFA] text-xs uppercase tracking-wider text-[#71717A]">
                    <tr>
                        @if ($activeTab === \App\Models\GovernanceItem::TYPE_STRATEGIC_PLAN)
                            <th class="px-5 py-3 font-semibold">Kode</th>
                            <th class="px-5 py-3 font-semibold">Judul &amp; Deskripsi</th>
                        @elseif ($activeTab === \App\Models\GovernanceItem::TYPE_SOP)
                            <th class="px-5 py-3 font-semibold">Pratinjau</th>
                            <th class="px-5 py-3 font-semibold">Kode &amp; Dokumen</th>
                            <th class="px-5 py-3 font-semibold">Unit Pengelola</th>
                            <th class="px-5 py-3 font-semibold">PDF</th>
                        @elseif ($activeTab === \App\Models\GovernanceItem::TYPE_FINANCIAL_REPORT)
                            <th class="px-5 py-3 font-semibold">Periode</th>
                            <th class="px-5 py-3 font-semibold">Judul Laporan</th>
                            <th class="px-5 py-3 font-semibold">Status Audit</th>
                            <th class="px-5 py-3 font-semibold">PDF</th>
                        @else
                            <th class="px-5 py-3 font-semibold">Nilai Metrik</th>
                            <th class="px-5 py-3 font-semibold">Keterangan</th>
                        @endif
                        <th class="px-5 py-3 text-center font-semibold">Urutan</th>
                        <th class="px-5 py-3 text-center font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">{{ __('site.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse ($items as $item)
                        @php
                            $safeImage = is_string($item->image_path) && (str_starts_with($item->image_path, '/') && ! str_starts_with($item->image_path, '//') || preg_match('#^https?://#i', $item->image_path) === 1)
                                ? $item->image_path
                                : null;
                            $safeFile = is_string($item->file_path) && (str_starts_with($item->file_path, '/') && ! str_starts_with($item->file_path, '//') || preg_match('#^https?://#i', $item->file_path) === 1)
                                ? $item->file_path
                                : null;
                        @endphp
                        <tr wire:key="gov-{{ $item->id }}" class="hover:bg-[#FAFAFA]">
                            @if ($activeTab === \App\Models\GovernanceItem::TYPE_STRATEGIC_PLAN)
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex rounded-[8px] bg-[#0D1C2F] px-2.5 py-1 text-xs font-semibold text-white">
                                        {{ $item->code ?: '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-[#18181B]">{{ $item->title_id }}</p>
                                    @if ($item->title_en)
                                        <p class="text-xs text-[#71717A]">{{ $item->title_en }}</p>
                                    @endif
                                    @if ($item->description_id)
                                        <p class="mt-1 line-clamp-2 max-w-xl text-xs text-[#52525B]">{{ $item->description_id }}</p>
                                    @endif
                                </td>
                            @elseif ($activeTab === \App\Models\GovernanceItem::TYPE_SOP)
                                <td class="px-5 py-3.5">
                                    <div class="h-16 w-12 overflow-hidden rounded-[6px] border border-[#E4E4E7] bg-[#0D1C2F]">
                                        @if ($safeImage)
                                            <img src="{{ $safeImage }}" alt="{{ $item->title_id }}" class="h-full w-full object-cover">
                                        @else
                                            <div class="flex h-full w-full items-center justify-center text-[10px] font-semibold text-[#DEE9F6]">
                                                A4
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-[6px] bg-[#F4F4F5] px-2 py-0.5 text-[11px] font-semibold text-[#18181B]">
                                        {{ $item->code ?: '-' }}
                                    </span>
                                    <p class="mt-1 font-semibold text-[#18181B]">{{ $item->title_id }}</p>
                                    @if ($item->title_en)
                                        <p class="text-xs text-[#71717A]">{{ $item->title_en }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-xs text-[#52525B]">
                                    <p>{{ $item->subtitle_id ?: '-' }}</p>
                                    @if ($item->subtitle_en)
                                        <p class="text-[#71717A]">{{ $item->subtitle_en }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if ($safeFile)
                                        <a href="{{ $safeFile }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-[8px] border border-[#D4D4D8] bg-white px-2.5 py-1 text-xs font-semibold text-[#0D1C2F] hover:bg-[#F4F4F5]">
                                            Buka PDF
                                        </a>
                                    @else
                                        <span class="text-xs text-[#71717A]">-</span>
                                    @endif
                                </td>
                            @elseif ($activeTab === \App\Models\GovernanceItem::TYPE_FINANCIAL_REPORT)
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="inline-flex rounded-[8px] bg-[#FFC220]/30 px-2.5 py-1 text-xs font-semibold text-[#18181B]">
                                        {{ $item->period ?: '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-semibold text-[#18181B]">{{ $item->title_id }}</p>
                                    @if ($item->title_en)
                                        <p class="text-xs text-[#71717A]">{{ $item->title_en }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 text-xs text-[#52525B]">
                                    <p>{{ $item->subtitle_id ?: '-' }}</p>
                                    @if ($item->subtitle_en)
                                        <p class="text-[#71717A]">{{ $item->subtitle_en }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    @if ($safeFile)
                                        <a href="{{ $safeFile }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center rounded-[8px] border border-[#D4D4D8] bg-white px-2.5 py-1 text-xs font-semibold text-[#0D1C2F] hover:bg-[#F4F4F5]">
                                            Buka PDF
                                        </a>
                                    @else
                                        <span class="text-xs text-[#71717A]">-</span>
                                    @endif
                                </td>
                            @else
                                <td class="px-5 py-3.5 whitespace-nowrap">
                                    <span class="text-lg font-bold text-[#0D1C2F]">{{ $item->value_text }}</span>
                                </td>
                                <td class="px-5 py-3.5">
                                    <p class="font-medium text-[#18181B]">{{ $item->description_id }}</p>
                                    @if ($item->description_en)
                                        <p class="text-xs text-[#71717A]">{{ $item->description_en }}</p>
                                    @endif
                                </td>
                            @endif

                            <td class="px-5 py-3.5 text-center text-xs text-[#52525B]">{{ $item->sort_order }}</td>
                            <td class="px-5 py-3.5 text-center whitespace-nowrap">
                                <button
                                    type="button"
                                    wire:click="toggleActive({{ $item->id }})"
                                    class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $item->is_active ? 'bg-[#4ADE80] text-[#18181B]' : 'bg-[#4D5D6D] text-white' }}"
                                >
                                    {{ $item->is_active ? __('site.common.active') : __('site.common.inactive') }}
                                </button>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <button type="button" wire:click="openEdit({{ $item->id }})" class="rounded-[8px] border border-[#D4D4D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]">
                                    {{ __('site.common.edit') }}
                                </button>
                                <button type="button" wire:click="confirmDelete({{ $item->id }})" class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:opacity-90">
                                    {{ __('site.common.delete') }}
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ in_array($activeTab, [\App\Models\GovernanceItem::TYPE_SOP, \App\Models\GovernanceItem::TYPE_FINANCIAL_REPORT], true) ? 7 : 5 }}" class="px-5 py-12 text-center text-sm text-[#71717A]">
                                {{ __('site.admin.no_records') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($items->hasPages())
        <div class="rounded-[10px] border border-[#E4E4E7] bg-white px-5 py-3">
            {{ $items->links() }}
        </div>
    @endif

    {{-- Create / Edit Modal --}}
    @if ($showFormModal)
        <div
            class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-[#050E1A]/60 p-4 sm:p-6"
            role="dialog"
            aria-modal="true"
            x-data="{ langTab: 'id' }"
            @keydown.escape.window="$wire.closeModals()"
        >
            <div class="my-4 w-full max-w-3xl rounded-[15px] border border-[#E4E4E7] bg-white shadow-lg">
                <div class="flex items-center justify-between border-b border-[#E4E4E7] px-6 py-4">
                    <h2 class="text-lg font-semibold text-[#18181B]">
                        {{ $editingId ? __('site.common.edit') : __('site.common.create') }} {{ $tabLabels[$activeTab] ?? 'Item Tata Kelola' }}
                    </h2>
                    <button type="button" wire:click="closeModals" class="rounded-[8px] p-1 text-[#71717A] hover:bg-[#F4F4F5]" aria-label="{{ __('site.common.close') }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-5 p-6">
                    {{-- Primary Identifier Row --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        @if ($activeTab === \App\Models\GovernanceItem::TYPE_STRATEGIC_PLAN)
                            <div class="sm:col-span-2">
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Kode / Nomor Urut Tampil</label>
                                <input type="text" wire:model.blur="form.code" placeholder="Contoh: 01" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.code') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @elseif ($activeTab === \App\Models\GovernanceItem::TYPE_SOP)
                            <div class="sm:col-span-2">
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Kode SOP *</label>
                                <input type="text" wire:model.blur="form.code" placeholder="Contoh: SOP-ADM-01" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.code') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @elseif ($activeTab === \App\Models\GovernanceItem::TYPE_FINANCIAL_REPORT)
                            <div class="sm:col-span-2">
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Periode Laporan *</label>
                                <input type="text" wire:model.blur="form.period" placeholder="Contoh: 2025 atau SM I 2026" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.period') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @else
                            <div class="sm:col-span-2">
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Nilai Metrik PNBP *</label>
                                <input type="text" wire:model.blur="form.value_text" placeholder="Contoh: 100%, 15+, 4x" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.value_text') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        <div>
                            <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Urutan</label>
                            <input type="number" min="0" wire:model="form.sort_order" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3 py-2 text-sm text-[#18181B]">
                            @error('form.sort_order') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    {{-- Language Tabs --}}
                    <div class="inline-flex rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] p-1">
                        <button type="button" @click="langTab = 'id'" :class="langTab === 'id' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_id_tab') }}</button>
                        <button type="button" @click="langTab = 'en'" :class="langTab === 'en' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B]'" class="rounded-[8px] px-4 py-1.5 text-xs font-semibold">{{ __('site.admin.language_en_tab') }}</button>
                    </div>

                    {{-- Indonesian Fields --}}
                    <div x-show="langTab === 'id'" class="space-y-4">
                        @if ($activeTab !== \App\Models\GovernanceItem::TYPE_PNBP_METRIC)
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Judul (ID) *</label>
                                <input type="text" wire:model.blur="form.title_id" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.title_id') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        @if ($activeTab === \App\Models\GovernanceItem::TYPE_SOP)
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Unit Pengelola (ID)</label>
                                <input type="text" wire:model.blur="form.subtitle_id" placeholder="Contoh: Sekretariat & Tata Usaha" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.subtitle_id') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @elseif ($activeTab === \App\Models\GovernanceItem::TYPE_FINANCIAL_REPORT)
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Status Audit (ID)</label>
                                <input type="text" wire:model.blur="form.subtitle_id" placeholder="Contoh: Wajar Tanpa Pengecualian" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.subtitle_id') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        @if ($activeTab === \App\Models\GovernanceItem::TYPE_STRATEGIC_PLAN)
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Deskripsi (ID) *</label>
                                <textarea wire:model.blur="form.description_id" rows="4" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                                @error('form.description_id') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @elseif ($activeTab === \App\Models\GovernanceItem::TYPE_PNBP_METRIC)
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Keterangan Singkat (ID) *</label>
                                <textarea wire:model.blur="form.description_id" rows="3" placeholder="Contoh: Ketepatan waktu penyetoran PNBP ke kas institusi" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                                @error('form.description_id') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @endif
                    </div>

                    {{-- English Fields --}}
                    <div x-show="langTab === 'en'" x-cloak class="space-y-4">
                        @if ($activeTab !== \App\Models\GovernanceItem::TYPE_PNBP_METRIC)
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Title (EN)</label>
                                <input type="text" wire:model.blur="form.title_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.title_en') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        @if ($activeTab === \App\Models\GovernanceItem::TYPE_SOP)
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Managing Unit (EN)</label>
                                <input type="text" wire:model.blur="form.subtitle_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.subtitle_en') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @elseif ($activeTab === \App\Models\GovernanceItem::TYPE_FINANCIAL_REPORT)
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Audit Status (EN)</label>
                                <input type="text" wire:model.blur="form.subtitle_en" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]">
                                @error('form.subtitle_en') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @endif

                        @if ($activeTab === \App\Models\GovernanceItem::TYPE_STRATEGIC_PLAN)
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Description (EN)</label>
                                <textarea wire:model.blur="form.description_en" rows="4" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                                @error('form.description_en') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @elseif ($activeTab === \App\Models\GovernanceItem::TYPE_PNBP_METRIC)
                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Short Description (EN)</label>
                                <textarea wire:model.blur="form.description_en" rows="3" class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"></textarea>
                                @error('form.description_en') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>
                        @endif
                    </div>

                    {{-- Media & Document Uploads --}}
                    @if ($activeTab === \App\Models\GovernanceItem::TYPE_SOP)
                        <div class="space-y-3 border-t border-[#E4E4E7] pt-4">
                            <label class="block text-xs font-semibold text-[#3F3F46]">Unggah Pratinjau A4 (opsional)</label>
                            <input
                                type="file"
                                wire:model="form.image_upload"
                                accept="image/jpeg,image/png,image/webp"
                                class="block w-full text-xs text-[#52525B] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#0D1C2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#DEE9F6]"
                            >
                            <p class="text-[11px] text-[#71717A]">Rasio potret A4 210:297, format JPG/PNG/WebP maks 2 MB</p>
                            <p wire:loading wire:target="form.image_upload" class="text-xs font-medium text-[#0389FF]">{{ __('site.common.loading') }}</p>
                            @error('form.image_upload') <p class="rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror

                            @if ($form->existing_image_path)
                                @php
                                    $previewImage = (str_starts_with($form->existing_image_path, '/') && ! str_starts_with($form->existing_image_path, '//') || preg_match('#^https?://#i', $form->existing_image_path) === 1)
                                        ? $form->existing_image_path
                                        : null;
                                @endphp
                                @if ($previewImage)
                                    <div class="flex items-center gap-4 rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] p-3">
                                        <img src="{{ $previewImage }}" alt="Pratinjau A4" class="h-24 w-16 rounded-[6px] border border-[#E4E4E7] bg-[#0D1C2F] object-cover">
                                        <div class="min-w-0 flex-1 space-y-2">
                                            <p class="truncate text-xs text-[#52525B]">{{ $form->existing_image_path }}</p>
                                            <label class="inline-flex items-center gap-2 text-xs font-medium text-[#52525B]">
                                                <input type="checkbox" wire:model="form.remove_image" class="h-4 w-4 rounded border-[#D4D4D8]">
                                                <span>Hapus pratinjau A4 saat ini</span>
                                            </label>
                                        </div>
                                    </div>
                                @endif
                            @endif
                        </div>
                    @endif

                    @if (in_array($activeTab, [\App\Models\GovernanceItem::TYPE_SOP, \App\Models\GovernanceItem::TYPE_FINANCIAL_REPORT], true))
                        <div class="space-y-3 border-t border-[#E4E4E7] pt-4">
                            <label class="block text-xs font-semibold text-[#3F3F46]">Unggah Dokumen PDF (opsional)</label>
                            <input
                                type="file"
                                wire:model="form.file_upload"
                                accept="application/pdf,.pdf"
                                class="block w-full text-xs text-[#52525B] file:mr-3 file:rounded-[8px] file:border-0 file:bg-[#0D1C2F] file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-[#DEE9F6]"
                            >
                            <p class="text-[11px] text-[#71717A]">{{ __('site.admin.upload_pdf_hint') }}</p>
                            <p wire:loading wire:target="form.file_upload" class="text-xs font-medium text-[#0389FF]">{{ __('site.common.loading') }}</p>
                            @error('form.file_upload') <p class="rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror

                            <div>
                                <label class="mb-1 block text-xs font-semibold text-[#3F3F46]">Atau URL PDF yang Sudah Ada</label>
                                <input
                                    type="text"
                                    wire:model.blur="form.file_path_input"
                                    placeholder="/storage/documents/nama-dokumen.pdf"
                                    class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B]"
                                >
                                @error('form.file_path_input') <p class="mt-1 rounded bg-[#FF6C5F]/30 px-2 py-1 text-xs font-medium text-[#18181B]">{{ $message }}</p> @enderror
                            </div>

                            @if ($form->existing_file_path)
                                @php
                                    $previewFile = (str_starts_with($form->existing_file_path, '/') && ! str_starts_with($form->existing_file_path, '//') || preg_match('#^https?://#i', $form->existing_file_path) === 1)
                                        ? $form->existing_file_path
                                        : null;
                                @endphp
                                <div class="flex flex-wrap items-center justify-between gap-3 rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] p-3">
                                    <div class="min-w-0 flex-1 text-xs text-[#52525B]">
                                        <span class="font-semibold text-[#18181B]">Berkas aktif:</span>
                                        @if ($previewFile)
                                            <a href="{{ $previewFile }}" target="_blank" rel="noopener noreferrer" class="ml-1 break-all font-medium text-[#0D1C2F] hover:underline">
                                                {{ $form->existing_file_path }}
                                            </a>
                                        @else
                                            <span class="ml-1 break-all">{{ $form->existing_file_path }}</span>
                                        @endif
                                    </div>
                                    <label class="inline-flex items-center gap-2 text-xs font-medium text-[#52525B]">
                                        <input type="checkbox" wire:model="form.remove_file" class="h-4 w-4 rounded border-[#D4D4D8]">
                                        <span>Hapus berkas PDF saat ini</span>
                                    </label>
                                </div>
                            @endif
                        </div>
                    @endif

                    <div class="border-t border-[#E4E4E7] pt-4">
                        <label class="inline-flex items-center gap-2 text-sm font-medium text-[#18181B]">
                            <input type="checkbox" wire:model="form.is_active" class="h-4 w-4 rounded border-[#D4D4D8]">
                            <span>{{ __('site.common.active') }}</span>
                        </label>
                    </div>

                    <div class="flex justify-end gap-3 border-t border-[#E4E4E7] pt-4">
                        <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.common.cancel') }}</button>
                        <button type="submit" wire:loading.attr="disabled" wire:target="save,form.image_upload,form.file_upload" class="rounded-[10px] bg-[#212529] px-5 py-2 text-sm font-semibold text-[#EFF1F3] hover:bg-[#181B1E] disabled:opacity-60">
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
