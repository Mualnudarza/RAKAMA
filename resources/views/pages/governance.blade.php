@php
    $locale = app()->getLocale();
    $isEn = $locale === 'en';
    $sections = is_array($page->content_sections ?? null) ? $page->content_sections : [];

    $locKey = static function (array $data, string $base) use ($isEn): string {
        $primary = $isEn ? "{$base}_en" : "{$base}_id";
        $fallback = "{$base}_id";
        $value = $data[$primary] ?? $data[$fallback] ?? '';

        return is_string($value) ? $value : '';
    };

    $intro = is_array($sections['intro'] ?? null) ? $sections['intro'] : [];
    $eyebrow = $locKey($intro, 'eyebrow') ?: ($isEn ? 'BUILDING PROFESSIONAL ENTERPRISE GOVERNANCE' : 'MEWUJUDKAN TATA KELOLA USAHA YANG PROFESIONAL');
    $introTitle = $locKey($intro, 'title') ?: $page->localized('title');
    $introDesc = $locKey($intro, 'description') ?: $page->localized('excerpt');

    $govItems = isset($governanceItems) && $governanceItems instanceof \Illuminate\Support\Collection ? $governanceItems : collect();

    $strategic = is_array($sections['strategic_plan'] ?? null) ? $sections['strategic_plan'] : [];
    $strategicTitle = $locKey($strategic, 'title') ?: __('site.nav.strategic_plan');
    $strategicIntro = $locKey($strategic, 'intro');
    $dbStrategicItems = $govItems->get(\App\Models\GovernanceItem::TYPE_STRATEGIC_PLAN, collect());
    if ($dbStrategicItems->isNotEmpty()) {
        $strategicItems = $dbStrategicItems->map(static fn (\App\Models\GovernanceItem $item): array => [
            'number' => $item->code ?? '',
            'title_id' => $item->title_id ?? '',
            'title_en' => $item->title_en ?? '',
            'description_id' => $item->description_id ?? '',
            'description_en' => $item->description_en ?? '',
        ])->values()->all();
    } else {
        $strategicItems = is_array($strategic['items'] ?? null) ? array_values(array_filter($strategic['items'], 'is_array')) : [];
    }

    $sopSection = is_array($sections['sop'] ?? null) ? $sections['sop'] : [];
    $sopTitle = $locKey($sopSection, 'title') ?: __('site.nav.sop');
    $sopIntro = $locKey($sopSection, 'intro');
    $dbSopItems = $govItems->get(\App\Models\GovernanceItem::TYPE_SOP, collect());
    if ($dbSopItems->isNotEmpty()) {
        $sopItems = $dbSopItems->map(static fn (\App\Models\GovernanceItem $item): array => [
            'code' => $item->code ?? '',
            'title' => $item->localized('title'),
            'unit' => $item->localized('subtitle'),
            'image' => $item->image_path ?? '',
            'pdf_url' => $item->file_path ?? '',
        ])->values()->all();
    } else {
        $rawSopItems = is_array($sopSection['items'] ?? null) ? array_values(array_filter($sopSection['items'], 'is_array')) : [];
        $sopItems = [];
        foreach ($rawSopItems as $item) {
            $sopItems[] = [
                'code' => is_string($item['code'] ?? null) ? $item['code'] : '',
                'title' => $locKey($item, 'title'),
                'unit' => $locKey($item, 'unit'),
                'image' => is_string($item['image'] ?? null) ? $item['image'] : '',
                'pdf_url' => is_string($item['pdf_url'] ?? null) ? $item['pdf_url'] : '',
            ];
        }
    }

    $financial = is_array($sections['financial_reports'] ?? null) ? $sections['financial_reports'] : [];
    $financialTitle = $locKey($financial, 'title') ?: __('site.nav.financial_report');
    $financialIntro = $locKey($financial, 'intro');
    $dbFinancialItems = $govItems->get(\App\Models\GovernanceItem::TYPE_FINANCIAL_REPORT, collect());
    if ($dbFinancialItems->isNotEmpty()) {
        $financialItems = $dbFinancialItems->map(static fn (\App\Models\GovernanceItem $item): array => [
            'period' => $item->period ?? '-',
            'title_id' => $item->title_id ?? '',
            'title_en' => $item->title_en ?? '',
            'audit_status_id' => $item->subtitle_id ?? '',
            'audit_status_en' => $item->subtitle_en ?? '',
            'pdf_url' => $item->file_path ?? '',
        ])->values()->all();
    } else {
        $financialItems = is_array($financial['items'] ?? null) ? array_values(array_filter($financial['items'], 'is_array')) : [];
    }

    $pnbp = is_array($sections['pnbp_contribution'] ?? null) ? $sections['pnbp_contribution'] : [];
    $pnbpTitle = $locKey($pnbp, 'title') ?: ($isEn ? 'Non-Tax Revenue (PNBP) Contribution' : 'Kontribusi PNBP');
    $pnbpDesc = $locKey($pnbp, 'description');
    $dbPnbpMetrics = $govItems->get(\App\Models\GovernanceItem::TYPE_PNBP_METRIC, collect());
    if ($dbPnbpMetrics->isNotEmpty()) {
        $pnbpMetrics = $dbPnbpMetrics->map(static fn (\App\Models\GovernanceItem $item): array => [
            'value' => $item->value_text ?? '',
            'label_id' => $item->description_id ?? '',
            'label_en' => $item->description_en ?? '',
        ])->values()->all();
    } else {
        $pnbpMetrics = is_array($pnbp['metrics'] ?? null) ? array_values(array_filter($pnbp['metrics'], 'is_array')) : [];
    }

    $anchorLinks = [
        ['id' => 'rencana-strategis', 'label' => __('site.nav.strategic_plan')],
        ['id' => 'sop', 'label' => 'SOP'],
        ['id' => 'laporan-keuangan', 'label' => __('site.nav.financial_report')],
        ['id' => 'kontribusi-pnbp', 'label' => $isEn ? 'PNBP Contribution' : 'Kontribusi PNBP'],
    ];

    $sopPayload = \Illuminate\Support\Js::from($sopItems);
@endphp

@component('layouts.app', [
    'title' => $page->localized('meta_title') ?: $page->localized('title'),
    'description' => $page->localized('meta_description') ?: $page->localized('excerpt'),
])
    {{-- Header Spacer Gelap (di belakang topbar + header transparan) --}}
    <div class="h-[105px] w-full bg-[#050E1A] md:h-[117px]"></div>

    {{-- Banner Foto Polos (tanpa teks visual & tanpa tombol) --}}
    <section class="relative h-[240px] w-full overflow-hidden bg-[#0D1C2F] md:h-[300px]">
        <img
            src="{{ \App\Services\MediaStorageService::publicUrl($page->hero_image, '/images/governance/hero-governance.svg') }}"
            alt=""
            aria-hidden="true"
            class="absolute inset-0 h-full w-full object-cover"
        >
        <div class="absolute inset-0 bg-black/15"></div>
    </section>

    {{-- Breadcrumb Strip --}}
    <div class="border-b border-[#E4E4E7]/70 bg-white">
        <div class="mx-auto max-w-[1140px] px-4 py-4 md:px-6">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 font-sans text-xs text-[#52525B] md:text-[13px]">
                <a href="{{ route('home') }}" wire:navigate class="transition-colors hover:text-[#18181B]">
                    {{ __('site.nav.home') }}
                </a>
                <x-public.icon name="chevron-right" :size="14" class="text-[#A1A1AA]" />
                <span aria-current="page" class="font-medium text-[#18181B]">
                    {{ $introTitle }}
                </span>
            </nav>
        </div>
    </div>

    {{-- Blok Pengantar Centered (Gaya Referensi SOP) --}}
    <section class="bg-white py-14 md:py-20">
        <div class="mx-auto max-w-[1140px] px-4 text-center md:px-6">
            <p class="font-sans text-xs font-semibold tracking-[0.09em] text-[#0D1C2F] uppercase md:text-sm">
                {{ $eyebrow }}
            </p>
            <h1 class="mt-3 font-sans text-[32px] leading-[1.15] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[46px] lg:text-[52px]">
                {{ $introTitle }}
            </h1>
            @if ($introDesc !== '')
                <p class="mx-auto mt-5 max-w-3xl font-sans text-[15px] leading-[1.75] text-[#52525B] md:text-base">
                    {{ $introDesc }}
                </p>
            @endif

            <nav aria-label="{{ $isEn ? 'Governance sections' : 'Navigasi seksi tata kelola' }}" class="mt-8 flex flex-wrap items-center justify-center gap-2.5">
                @foreach ($anchorLinks as $anchor)
                    <a
                        href="#{{ $anchor['id'] }}"
                        class="inline-flex min-h-[40px] items-center rounded-full border border-[#E4E4E7] bg-white px-4 py-2 font-sans text-xs font-semibold text-[#18181B] transition-colors hover:bg-[#F4F4F5] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0D1C2F] md:text-[13px]"
                    >
                        {{ $anchor['label'] }}
                    </a>
                @endforeach
            </nav>
        </div>
    </section>

    {{-- Seksi 1: Rencana Strategis --}}
    <section id="rencana-strategis" class="scroll-mt-[148px] border-t border-[#E4E4E7]/70 bg-white py-14 md:py-20">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-4">
                    <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[34px]">
                        {{ $strategicTitle }}
                    </h2>
                    @if ($strategicIntro !== '')
                        <p class="mt-4 font-sans text-[15px] leading-[1.75] text-[#52525B]">
                            {{ $strategicIntro }}
                        </p>
                    @endif
                </div>

                <div class="lg:col-span-8">
                    @if ($strategicItems !== [])
                        <div class="divide-y divide-[#E4E4E7] border-t border-b border-[#E4E4E7]">
                            @foreach ($strategicItems as $index => $item)
                                @php
                                    $itemNumber = is_string($item['number'] ?? null) && $item['number'] !== ''
                                        ? $item['number']
                                        : str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);
                                    $itemTitle = $locKey($item, 'title');
                                    $itemDesc = $locKey($item, 'description');
                                @endphp
                                <div class="grid grid-cols-1 gap-3 py-6 sm:grid-cols-12 sm:items-start sm:gap-6">
                                    <span class="font-sans text-sm font-semibold tracking-[0.06em] text-[#71717A] tabular-nums sm:col-span-2 sm:pt-1">
                                        {{ $itemNumber }}
                                    </span>
                                    <div class="sm:col-span-10">
                                        <h3 class="font-sans text-lg leading-snug font-semibold text-[#18181B]">
                                            {{ $itemTitle }}
                                        </h3>
                                        @if ($itemDesc !== '')
                                            <p class="mt-2 font-sans text-[15px] leading-[1.7] text-[#52525B]">
                                                {{ $itemDesc }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Seksi 2: Standar Operasional Prosedur (Grid 4 Kolom A4 + Modal Zoom Preview) --}}
    <section
        id="sop"
        class="scroll-mt-[148px] border-t border-[#E4E4E7]/70 bg-[#FAFAFA] py-14 md:py-20"
        x-data="{
            items: {{ $sopPayload }},
            activeSop: null,
            lastTrigger: null,
            openSop(index, el) {
                if (!this.items[index]) return;
                this.lastTrigger = el || document.activeElement;
                this.activeSop = this.items[index];
                document.body.classList.add('overflow-hidden');
                this.$nextTick(() => {
                    this.$refs.closeModalBtn?.focus();
                });
            },
            closeSop() {
                if (!this.activeSop) return;
                this.activeSop = null;
                document.body.classList.remove('overflow-hidden');
                this.$nextTick(() => {
                    this.lastTrigger?.focus?.();
                    this.lastTrigger = null;
                });
            }
        }"
        @keydown.escape.window="closeSop()"
    >
        <div class="mx-auto max-w-[1280px] px-4 md:px-6">
            <div class="mx-auto max-w-3xl text-center">
                <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[34px]">
                    {{ $sopTitle }}
                </h2>
                @if ($sopIntro !== '')
                    <p class="mt-3 font-sans text-[15px] leading-[1.75] text-[#52525B] md:text-base">
                        {{ $sopIntro }}
                    </p>
                @endif
            </div>

            @if ($sopItems !== [])
                <div class="mt-10 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($sopItems as $index => $sop)
                        <article class="flex flex-col overflow-hidden rounded-[12px] border border-[#E4E4E7] bg-white transition-shadow hover:shadow-md">
                            <button
                                type="button"
                                @click="openSop({{ $index }}, $el)"
                                aria-label="{{ ($isEn ? 'Preview SOP sheet: ' : 'Pratinjau lembar SOP: ').$sop['title'] }}"
                                class="group relative block aspect-[210/297] w-full overflow-hidden border-b border-[#E4E4E7] bg-[#F4F4F5] text-left focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-[#0D1C2F]"
                            >
                                @if ($sop['image'] !== '')
                                    <img
                                        src="{{ $sop['image'] }}"
                                        alt="{{ $sop['code'] !== '' ? $sop['code'].' - ' : '' }}{{ $sop['title'] }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover object-top transition-transform duration-300 ease-out group-hover:scale-[1.02]"
                                    >
                                @endif
                                <span class="pointer-events-none absolute right-3 bottom-3 inline-flex h-9 w-9 items-center justify-center rounded-[8px] bg-[#0D1C2F]/85 text-white opacity-90 shadow-sm transition-opacity group-hover:opacity-100">
                                    <x-public.icon name="zoom-in" :size="16" />
                                </span>
                            </button>

                            <div class="flex flex-1 flex-col p-4">
                                @if ($sop['code'] !== '')
                                    <p class="font-sans text-[11px] font-semibold tracking-wider text-[#71717A] uppercase">
                                        {{ $sop['code'] }}
                                    </p>
                                @endif
                                <h3 class="mt-1 font-sans text-sm leading-snug font-semibold text-[#18181B]">
                                    {{ $sop['title'] }}
                                </h3>
                                @if ($sop['unit'] !== '')
                                    <p class="mt-1.5 font-sans text-xs leading-relaxed text-[#71717A]">
                                        {{ $sop['unit'] }}
                                    </p>
                                @endif

                                @if ($sop['pdf_url'] !== '')
                                    <div class="mt-auto pt-4">
                                        <a
                                            href="{{ $sop['pdf_url'] }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="inline-flex min-h-[40px] w-full items-center justify-center gap-2 rounded-[8px] bg-[#212529] px-3.5 py-2 font-sans text-xs font-semibold text-white transition-colors hover:bg-[#0D1C2F] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0D1C2F]"
                                        >
                                            <x-public.icon name="file-text" :size="15" />
                                            <span>SOP Internal (PDF)</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Modal Preview A4 --}}
        <div
            x-show="activeSop !== null"
            x-cloak
            role="dialog"
            aria-modal="true"
            aria-labelledby="sop-modal-title"
            class="fixed inset-0 z-50 flex items-center justify-center bg-[#050E1A]/80 p-4 backdrop-blur-xs md:p-6"
            @click.self="closeSop()"
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
        >
            <div class="relative flex max-h-[92vh] w-full max-w-3xl flex-col overflow-hidden rounded-[12px] border border-[#E4E4E7] bg-white shadow-2xl">
                <div class="flex items-start justify-between gap-4 border-b border-[#E4E4E7] px-5 py-4 md:px-6">
                    <div class="min-w-0">
                        <p
                            class="font-sans text-[11px] font-semibold tracking-wider text-[#71717A] uppercase"
                            x-text="activeSop?.code || ''"
                        ></p>
                        <h3
                            id="sop-modal-title"
                            class="mt-0.5 font-sans text-base leading-snug font-semibold text-[#18181B] md:text-lg"
                            x-text="activeSop?.title || ''"
                        ></h3>
                        <p
                            class="mt-0.5 font-sans text-xs text-[#71717A]"
                            x-show="activeSop?.unit"
                            x-text="activeSop?.unit || ''"
                        ></p>
                    </div>

                    <button
                        type="button"
                        x-ref="closeModalBtn"
                        @click="closeSop()"
                        aria-label="{{ __('site.common.close') }}"
                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-[8px] bg-[#212529] text-white transition-colors hover:bg-[#0D1C2F] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0D1C2F]"
                    >
                        <x-public.icon name="x" :size="18" />
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto bg-[#F4F4F5] p-4 md:p-6">
                    <div class="mx-auto aspect-[210/297] w-full max-w-[620px] overflow-hidden rounded-[8px] border border-[#E4E4E7] bg-white shadow-sm">
                        <img
                            :src="activeSop?.image || ''"
                            :alt="activeSop ? (activeSop.code + ' - ' + activeSop.title) : ''"
                            class="h-full w-full object-contain"
                        >
                    </div>
                </div>

                <div class="flex flex-col items-stretch justify-between gap-3 border-t border-[#E4E4E7] bg-white px-5 py-4 sm:flex-row sm:items-center md:px-6">
                    <p class="font-sans text-xs text-[#71717A]">
                        {{ $isEn ? 'A4 external workflow preview sheet.' : 'Pratinjau lembar alur eksternal ukuran A4.' }}
                    </p>
                    <a
                        x-show="activeSop?.pdf_url"
                        :href="activeSop?.pdf_url || '#'"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[42px] items-center justify-center gap-2 rounded-[8px] bg-[#212529] px-5 py-2.5 font-sans text-sm font-semibold text-white transition-colors hover:bg-[#0D1C2F] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0D1C2F]"
                    >
                        <x-public.icon name="download" :size="16" />
                        <span>{{ $isEn ? 'Download Internal SOP (PDF)' : 'Unduh SOP Internal (PDF)' }}</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Seksi 3: Laporan Keuangan --}}
    <section id="laporan-keuangan" class="scroll-mt-[148px] border-t border-[#E4E4E7]/70 bg-white py-14 md:py-20">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="max-w-3xl">
                <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[34px]">
                    {{ $financialTitle }}
                </h2>
                @if ($financialIntro !== '')
                    <p class="mt-3 font-sans text-[15px] leading-[1.75] text-[#52525B]">
                        {{ $financialIntro }}
                    </p>
                @endif
            </div>

            @if ($financialItems !== [])
                <div class="mt-8 overflow-x-auto rounded-[12px] border border-[#E4E4E7] bg-white">
                    <table class="w-full min-w-[640px] border-collapse text-left font-sans">
                        <thead>
                            <tr class="border-b border-[#E4E4E7] bg-[#FAFAFA] text-xs font-semibold tracking-wider text-[#52525B] uppercase">
                                <th scope="col" class="px-5 py-3.5">{{ $isEn ? 'Period' : 'Periode' }}</th>
                                <th scope="col" class="px-5 py-3.5">{{ $isEn ? 'Report' : 'Laporan' }}</th>
                                <th scope="col" class="px-5 py-3.5">Status</th>
                                <th scope="col" class="px-5 py-3.5 text-right">{{ $isEn ? 'Document' : 'Dokumen' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E4E4E7] text-sm text-[#18181B]">
                            @foreach ($financialItems as $report)
                                @php
                                    $period = is_string($report['period'] ?? null) ? $report['period'] : '-';
                                    $reportTitle = $locKey($report, 'title');
                                    $statusLabel = $locKey($report, 'audit_status');
                                    $pdfUrl = is_string($report['pdf_url'] ?? null) ? $report['pdf_url'] : '';
                                @endphp
                                <tr class="transition-colors hover:bg-[#FAFAFA]">
                                    <td class="px-5 py-4 font-semibold whitespace-nowrap text-[#0D1C2F] tabular-nums">
                                        {{ $period }}
                                    </td>
                                    <td class="px-5 py-4 font-medium text-[#18181B]">
                                        {{ $reportTitle }}
                                    </td>
                                    <td class="px-5 py-4 whitespace-nowrap text-[#52525B]">
                                        {{ $statusLabel }}
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        @if ($pdfUrl !== '')
                                            <a
                                                href="{{ $pdfUrl }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex min-h-[36px] items-center gap-1.5 rounded-[8px] border border-[#E4E4E7] bg-white px-3.5 py-1.5 text-xs font-semibold text-[#18181B] transition-colors hover:bg-[#F4F4F5] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0D1C2F]"
                                            >
                                                <x-public.icon name="download" :size="14" />
                                                <span>PDF</span>
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>

    {{-- Seksi 4: Kontribusi PNBP (Borderless Highlights, langsung ke Footer global) --}}
    <section id="kontribusi-pnbp" class="scroll-mt-[148px] border-t border-[#E4E4E7]/70 bg-[#FAFAFA] py-14 md:py-20">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-center lg:gap-12">
                <div class="lg:col-span-6">
                    <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[34px]">
                        {{ $pnbpTitle }}
                    </h2>
                    @if ($pnbpDesc !== '')
                        <p class="mt-4 font-sans text-[15px] leading-[1.8] text-[#52525B] md:text-base">
                            {{ $pnbpDesc }}
                        </p>
                    @endif
                </div>

                <div class="lg:col-span-6">
                    @if ($pnbpMetrics !== [])
                        <div class="grid grid-cols-1 gap-8 sm:grid-cols-3">
                            @foreach ($pnbpMetrics as $metric)
                                @php
                                    $metricValue = is_string($metric['value'] ?? null) ? $metric['value'] : '';
                                    $metricLabel = $locKey($metric, 'label');
                                @endphp
                                <div>
                                    <p class="font-sans text-[34px] leading-none font-semibold tracking-[-0.02em] text-[#0D1C2F] tabular-nums md:text-[40px]">
                                        {{ $metricValue }}
                                    </p>
                                    @if ($metricLabel !== '')
                                        <p class="mt-2.5 font-sans text-xs leading-relaxed text-[#52525B] md:text-[13px]">
                                            {{ $metricLabel }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endcomponent
