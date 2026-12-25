@php
    $locale = app()->getLocale();
    $isEn = $locale === 'en';
    $sections = is_array($page->content_sections ?? null) ? $page->content_sections : [];
    $hasStructuredSections = $sections !== [] && (
        ! empty($sections['alternating_blocks'])
        || ! empty($sections['core_values'])
        || ! empty($sections['vision'])
        || ! empty($sections['org_values'])
    );

    $locKey = static function (array $data, string $base) use ($isEn): string {
        $primary = $isEn ? "{$base}_en" : "{$base}_id";
        $fallback = "{$base}_id";
        $val = $data[$primary] ?? $data[$fallback] ?? '';

        return is_string($val) ? $val : '';
    };

    $locList = static function (array $data, string $base) use ($isEn): array {
        $primary = $isEn ? "{$base}_en" : "{$base}_id";
        $fallback = "{$base}_id";
        $val = $data[$primary] ?? $data[$fallback] ?? [];

        return is_array($val) ? array_values(array_filter($val, 'is_string')) : [];
    };

    $introQuote = '';
    if (isset($sections['intro_quote']) && is_array($sections['intro_quote'])) {
        $introQuote = (string) ($sections['intro_quote'][$locale] ?? $sections['intro_quote']['id'] ?? '');
    } elseif (isset($sections['intro_quote']) && is_string($sections['intro_quote'])) {
        $introQuote = $sections['intro_quote'];
    } else {
        $introQuote = $page->localized('excerpt');
    }

    $anchorLinks = [
        ['href' => '#kedudukan', 'label' => $isEn ? 'Institutional Position' : 'Kedudukan'],
        ['href' => '#tugas-pokok-dan-fungsi', 'label' => $isEn ? 'Core Duties & Functions' : 'Tugas Pokok dan Fungsi'],
        ['href' => '#ruang-lingkup', 'label' => $isEn ? 'Scope of Operations' : 'Ruang Lingkup'],
        ['href' => '#peran-dan-nilai-dasar', 'label' => $isEn ? 'Role & Core Values' : 'Peran & Nilai Dasar'],
        ['href' => '#jajaran-manajemen', 'label' => $isEn ? 'Executive Management' : 'Jajaran Manajemen'],
        ['href' => '#timeline', 'label' => 'Timeline'],
        ['href' => '#visi-misi', 'label' => $isEn ? 'Vision & Mission' : 'Visi & Misi'],
        ['href' => '#nilai-organisasi', 'label' => $isEn ? 'Organizational Values' : 'Nilai-Nilai Organisasi'],
    ];

    $alternatingBlocks = is_array($sections['alternating_blocks'] ?? null) ? $sections['alternating_blocks'] : [];
    $roleSection = is_array($sections['role_section'] ?? null) ? $sections['role_section'] : [];
    $coreValues = is_array($sections['core_values'] ?? null) ? $sections['core_values'] : [];
    $vision = is_array($sections['vision'] ?? null) ? $sections['vision'] : [];
    $missions = is_array($sections['missions'] ?? null) ? $sections['missions'] : [];
    $missionItems = is_array($missions['items'] ?? null) ? $missions['items'] : [];
    $orgValues = is_array($sections['org_values'] ?? null) ? $sections['org_values'] : [];
    $orgValueItems = is_array($orgValues['items'] ?? null) ? $orgValues['items'] : [];
    $directorQuote = is_array($sections['director_quote'] ?? null) ? $sections['director_quote'] : [];

    $iconAliasMap = [
        'shield' => 'shield-check',
    ];

    $executiveList = ($executives ?? collect())->map(static function ($exec) {
        $bio = $exec->localized('bio');
        $paragraphs = array_values(array_filter(array_map('trim', preg_split('/\R{2,}/', $bio) ?: [])));
        if ($paragraphs === [] && trim($bio) !== '') {
            $paragraphs = [trim($bio)];
        }

        return [
            'id' => $exec->id,
            'name' => $exec->name,
            'position' => $exec->localized('position'),
            'photo' => \App\Services\MediaStorageService::publicUrl($exec->photo_path, '/images/profile/exec-1.svg'),
            'bioParagraphs' => $paragraphs,
        ];
    })->values()->all();

    $milestoneList = $milestones ?? collect();
@endphp

@component('layouts.app', [
    'title' => $page->localized('meta_title') ?: $page->localized('title'),
    'description' => $page->localized('meta_description') ?: $page->localized('excerpt'),
])
    {{-- Blok 1: Hero Banner (200px, tanpa teks visual & tanpa breadcrumb) --}}
    <section class="group relative h-[200px] w-full overflow-hidden bg-[#0D1C2F]">
        <img
            src="{{ \App\Services\MediaStorageService::publicUrl($page->hero_image, '/images/profile/hero-profile.svg') }}"
            alt=""
            class="absolute inset-0 h-full w-full object-cover"
        >
        <div class="absolute inset-0 bg-black/40 transition-colors duration-400 group-hover:bg-black/60"></div>
        <h1 class="sr-only">{{ $page->localized('title') }}</h1>
    </section>

    @if ($hasStructuredSections)
        {{-- Blok 3: 3 Blok Alternating 2 Kolom --}}
        @foreach ($alternatingBlocks as $index => $block)
            @php
                $blockId = (string) ($block['id'] ?? 'bagian-'.($index + 1));
                $blockImage = (string) ($block['image'] ?? '/images/profile/block-kedudukan.svg');
                $blockTitle = $locKey($block, 'title');
                $blockParagraphs = $locList($block, 'paragraphs');
                $isOdd = ($index % 2) === 1;
            @endphp
            <section id="{{ $blockId }}" class="scroll-mt-[110px] bg-white py-12 md:py-16">
                <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                    <div class="grid grid-cols-1 items-center gap-10 lg:grid-cols-12 lg:gap-14">
                        <div class="lg:col-span-6 {{ $isOdd ? 'lg:order-2' : 'lg:order-1' }}">
                            <img
                                src="{{ $blockImage }}"
                                alt="{{ $blockTitle }}"
                                loading="lazy"
                                class="aspect-[10/7] w-full rounded-[14px] bg-[#0D1C2F] object-cover shadow-sm"
                            >
                        </div>

                        <div class="lg:col-span-6 {{ $isOdd ? 'lg:order-1' : 'lg:order-2' }}">
                            <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[36px]">
                                {{ $blockTitle }}
                            </h2>
                            @foreach ($blockParagraphs as $paragraph)
                                <p class="mt-4 font-sans text-base leading-[1.8] text-[#52525B]">
                                    {{ $paragraph }}
                                </p>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endforeach

        {{-- Blok 4: Sticky Peran + 7 Kartu Nilai Dasar (TANPA overflow-hidden di parent) --}}
        <section id="peran-dan-nilai-dasar" class="scroll-mt-[110px] bg-white py-14 md:py-20">
            <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-5">
                        <div class="sticky-below-header lg:sticky lg:self-start">
                            <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[36px]">
                                {{ $locKey($roleSection, 'title') ?: ($isEn ? 'Role of RAKAMA' : 'Peran RAKAMA') }}
                            </h2>
                            @if ($locKey($roleSection, 'subtitle') !== '')
                                <p class="mt-4 font-sans text-base leading-[1.8] text-[#52525B]">
                                    {{ $locKey($roleSection, 'subtitle') }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="rounded-[15px] bg-[#F4F4F5] p-6 md:p-8">
                            <h3 class="font-sans text-xl leading-[1.3] font-semibold text-[#18181B] md:text-2xl">
                                {{ $locKey($roleSection, 'values_heading') ?: ($isEn ? 'Core Values' : 'Nilai-Nilai Dasar') }}
                            </h3>
                            @if ($locKey($roleSection, 'values_intro') !== '')
                                <p class="mt-3 font-sans text-sm leading-[1.7] text-[#52525B] md:text-base">
                                    {{ $locKey($roleSection, 'values_intro') }}
                                </p>
                            @endif

                            <div class="mt-6 space-y-4">
                                @foreach ($coreValues as $coreItem)
                                    @php
                                        $rawIcon = (string) ($coreItem['icon'] ?? 'shield-check');
                                        $coreIcon = $iconAliasMap[$rawIcon] ?? $rawIcon;
                                        $coreTitle = $locKey($coreItem, 'title');
                                        $coreDesc = $locKey($coreItem, 'description');
                                    @endphp
                                    <div class="flex items-start gap-4 rounded-[10px] bg-white p-5 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md">
                                        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#0D1C2F]/10 text-[#0D1C2F]">
                                            <x-public.icon :name="$coreIcon" :size="20" />
                                        </span>
                                        <div class="min-w-0">
                                            <h4 class="font-sans text-base font-semibold text-[#18181B]">
                                                {{ $coreTitle }}
                                            </h4>
                                            @if ($coreDesc !== '')
                                                <p class="mt-1 font-sans text-sm leading-[1.65] text-[#52525B]">
                                                    {{ $coreDesc }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Blok 5: Jajaran Manajemen + Modal Dialog 2 Kolom --}}
        @if ($executiveList !== [])
            <section
                id="jajaran-manajemen"
                class="scroll-mt-[110px] bg-[#FAFAFA] py-14 md:py-20"
                x-data="{
                    activeExec: null,
                    lastTrigger: null,
                    openExec(item, trigger = null) {
                        this.lastTrigger = trigger;
                        this.activeExec = item;
                        document.body.classList.add('overflow-hidden');
                        this.$nextTick(() => {
                            if (this.$refs.closeModalBtn) this.$refs.closeModalBtn.focus();
                        });
                    },
                    closeExec() {
                        if (this.activeExec === null) return;
                        this.activeExec = null;
                        document.body.classList.remove('overflow-hidden');
                        this.$nextTick(() => {
                            if (this.lastTrigger) this.lastTrigger.focus();
                        });
                    },
                    destroy() {
                        document.body.classList.remove('overflow-hidden');
                    }
                }"
                @keydown.escape.window="closeExec()"
            >
                {{-- Bagian Info (Tetap terpusat max-w-[1140px]) --}}
                <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-end">
                        <div class="lg:col-span-5">
                            <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[36px]">
                                {{ $isEn ? 'Executive Management' : 'Manajemen Eksekutif' }}
                            </h2>
                        </div>
                        <div class="lg:col-span-7">
                            <p class="font-sans text-base leading-[1.7] text-[#52525B]">
                                {{ $isEn
                                    ? 'Experienced leaders steering governance discipline, strategic innovation, and sustainable performance across the RAKAMA enterprise portfolio.'
                                    : 'Jajaran pimpinan berpengalaman yang mengawal disiplin tata kelola, inovasi strategis, dan kinerja berkelanjutan seluruh portofolio usaha RAKAMA.' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Bagian Kartu (Terpisah Full Width) --}}
                <div class="mt-12 w-full px-4 md:px-8 lg:px-10">
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($executiveList as $execItem)
                            <article class="flex h-full flex-col">
                                <div class="overflow-hidden rounded-[12px] bg-[#0D1C2F]">
                                    <img
                                        src="{{ $execItem['photo'] }}"
                                        alt="{{ $execItem['name'] }}"
                                        loading="lazy"
                                        class="aspect-[4/5] w-full object-cover object-top"
                                    >
                                </div>
                                <div class="relative z-10 mx-3 -mt-14 flex flex-1 flex-col rounded-[10px] bg-white p-5 shadow-[0_8px_24px_rgba(0,0,0,0.10)]">
                                    <h3 class="min-h-[2.6em] font-sans text-base leading-[1.3] font-semibold text-[#18181B]">
                                        {{ $execItem['name'] }}
                                    </h3>
                                    <p class="mt-1.5 min-h-[3em] font-sans text-xs leading-[1.5] text-[#52525B]">
                                        {{ $execItem['position'] }}
                                    </p>
                                    <button
                                        type="button"
                                        @click="openExec({{ \Illuminate\Support\Js::from($execItem) }}, $el)"
                                        class="mt-auto inline-flex w-fit items-center gap-1 pt-4 font-sans text-xs font-semibold text-[#18181B] transition-colors hover:text-[#52525B] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#18181B]"
                                    >
                                        <span>{{ $isEn ? 'View Profile' : 'Lihat Profil' }}</span>
                                        <x-public.icon name="chevron-right" :size="14" />
                                    </button>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>

                {{-- Modal Dialog 2 Kolom Sederhana (Paritas Referensi, ZERO x-html) --}}
                <div
                    role="dialog"
                    aria-modal="true"
                    :aria-label="activeExec ? activeExec.name : ''"
                    x-show="activeExec !== null"
                    x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="transition ease-in duration-150"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 z-[70] flex items-center justify-center p-4 sm:p-6"
                >
                    <div
                        class="absolute inset-0 bg-black/60 backdrop-blur-xs"
                        @click="closeExec()"
                    ></div>

                    <div
                        class="relative z-10 max-h-[90vh] w-full max-w-5xl overflow-y-auto rounded-[6px] bg-white shadow-2xl"
                        x-show="activeExec !== null"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
                        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-150"
                        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                        x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                    >
                        <button
                            type="button"
                            x-ref="closeModalBtn"
                            @click="closeExec()"
                            aria-label="{{ $isEn ? 'Close profile dialog' : 'Tutup dialog profil' }}"
                            class="absolute top-3 right-3 z-20 inline-flex h-8 w-8 items-center justify-center rounded-[5px] bg-[#212529] text-white transition-colors hover:bg-[#0D1C2F] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#18181B]"
                        >
                            <x-public.icon name="x" :size="16" />
                        </button>

                        <div class="grid grid-cols-1 items-stretch md:grid-cols-12">
                            <div class="px-7 py-9 md:col-span-7 md:px-10 md:py-11">
                                <h3
                                    class="pr-8 font-sans text-[26px] leading-[1.2] font-bold tracking-[-0.01em] text-[#18181B] md:text-[32px]"
                                    x-text="activeExec ? activeExec.name : ''"
                                ></h3>
                                <p
                                    class="mt-2 font-sans text-sm leading-[1.5] text-[#71717A]"
                                    x-text="activeExec ? activeExec.position : ''"
                                ></p>
                                <p class="mt-0.5 font-sans text-sm leading-[1.5] text-[#71717A]">
                                    {{ $siteSettings->get('brand_name', 'RAKAMA') }} — {{ $siteSettings->localized('brand_tagline', __('site.brand.tagline')) }}
                                </p>

                                <div class="mt-6 space-y-4">
                                    <template x-for="(paragraph, idx) in (activeExec ? activeExec.bioParagraphs : [])" :key="idx">
                                        <p class="font-sans text-[13.5px] leading-[1.75] text-[#27272A]" x-text="paragraph"></p>
                                    </template>
                                </div>
                            </div>

                            <div class="flex items-end justify-center bg-white p-6 md:col-span-5 md:p-8">
                                <img
                                    :src="activeExec ? activeExec.photo : ''"
                                    :alt="activeExec ? activeExec.name : ''"
                                    class="max-h-[480px] w-full rounded-[8px] object-cover object-top"
                                >
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- Blok 6: Timeline Horizontal (6 kolom desktop, 1 kolom vertikal mobile) --}}
        @if ($milestoneList->isNotEmpty())
            <section id="timeline" class="scroll-mt-[110px] bg-white py-14 md:py-20">
                <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-end">
                        <div class="lg:col-span-5">
                            <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[36px]">
                                {{ $isEn ? 'RAKAMA Timeline' : 'Timeline RAKAMA' }}
                            </h2>
                        </div>
                        <div class="lg:col-span-7">
                            <p class="font-sans text-base leading-[1.7] text-[#52525B]">
                                {{ $isEn
                                    ? 'Key institutional milestones marking the transformation, governance maturity, and sustainable expansion of our enterprise ecosystem.'
                                    : 'Jejak tonggak penting yang menandai perjalanan transformasi, penguatan tata kelola, dan perluasan ekosistem usaha RAKAMA.' }}
                            </p>
                        </div>
                    </div>

                    <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-6 md:gap-0">
                        @foreach ($milestoneList as $milestone)
                            <div class="relative flex items-start gap-4 md:flex-col md:items-center md:gap-0">
                                {{-- Garis penghubung vertikal di mobile --}}
                                @if (! $loop->last)
                                    <span aria-hidden="true" class="absolute top-6 bottom-[-32px] left-[7px] w-[2px] bg-[#D4D4D8] md:hidden"></span>
                                @endif

                                {{-- Dot di mobile --}}
                                <span aria-hidden="true" class="relative z-10 mt-1 h-4 w-4 shrink-0 rounded-full border-[3px] border-white bg-[#0D1C2F] ring-1 ring-[#D4D4D8] md:hidden"></span>

                                <div class="flex-1 md:flex md:w-full md:flex-col md:items-center">
                                    <h3 class="font-sans text-lg font-bold text-[#18181B] md:px-2 md:text-center">
                                        {{ $milestone->period }}
                                    </h3>

                                    {{-- Garis penghubung horizontal + dot di desktop --}}
                                    <div class="relative my-4 hidden w-full items-center justify-center md:flex">
                                        @if (! $loop->first)
                                            <span aria-hidden="true" class="absolute top-1/2 right-1/2 left-0 h-[2px] -translate-y-1/2 bg-[#D4D4D8]"></span>
                                        @endif
                                        @if (! $loop->last)
                                            <span aria-hidden="true" class="absolute top-1/2 right-0 left-1/2 h-[2px] -translate-y-1/2 bg-[#D4D4D8]"></span>
                                        @endif
                                        <span aria-hidden="true" class="relative z-10 h-4 w-4 rounded-full border-[3px] border-white bg-[#0D1C2F] shadow-sm ring-1 ring-[#D4D4D8]"></span>
                                    </div>

                                    @if ($milestone->localized('title') !== '')
                                        <p class="mt-1 font-sans text-xs leading-[1.4] font-semibold text-[#18181B] md:mt-0 md:px-2 md:text-center">
                                            {{ $milestone->localized('title') }}
                                        </p>
                                    @endif

                                    <p class="mt-2 font-sans text-xs leading-[1.65] text-[#52525B] md:px-2 md:text-center">
                                        {{ $milestone->localized('description') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        {{-- Blok 7: Visi & Misi --}}
        <section id="visi-misi" class="scroll-mt-[110px] bg-white py-14 md:py-20">
            <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-start lg:gap-12">
                    <div class="lg:col-span-5">
                        <p class="font-sans text-xs font-semibold tracking-[0.12em] text-[#52525B] uppercase">
                            {{ $locKey($vision, 'label') ?: ($isEn ? 'VISION' : 'VISI') }}
                        </p>
                        <h2 class="mt-3 font-sans text-[24px] leading-[1.35] font-semibold tracking-[-0.01em] text-[#18181B] md:text-[30px]">
                            {{ $locKey($vision, 'text') }}
                        </h2>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="rounded-[15px] bg-[#F4F4F5] p-6 md:p-8">
                            <p class="font-sans text-xs font-semibold tracking-[0.12em] text-[#52525B] uppercase">
                                {{ $locKey($missions, 'label') ?: ($isEn ? 'MISSION' : 'MISI') }}
                            </p>

                            <div class="mt-5 space-y-4">
                                @foreach ($missionItems as $mIdx => $mission)
                                    @php
                                        $rawMissionIcon = (string) ($mission['icon'] ?? 'check-circle');
                                        $missionIcon = $iconAliasMap[$rawMissionIcon] ?? $rawMissionIcon;
                                        $missionText = $locKey($mission, 'text');
                                    @endphp
                                    <div
                                        x-data="{
                                            shown: window.matchMedia('(prefers-reduced-motion: reduce)').matches || document.documentElement.classList.contains('a11y-reduce-motion'),
                                            init() {
                                                if (this.shown || !('IntersectionObserver' in window)) {
                                                    this.shown = true;
                                                    return;
                                                }
                                                const observer = new IntersectionObserver((entries) => {
                                                    entries.forEach((entry) => {
                                                        if (entry.isIntersecting) {
                                                            this.shown = true;
                                                            observer.disconnect();
                                                        }
                                                    });
                                                }, { threshold: 0.12 });
                                                observer.observe(this.$el);
                                            }
                                        }"
                                        :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                                        style="transition-delay: {{ $mIdx * 70 }}ms"
                                        class="flex items-start gap-4 rounded-[10px] bg-white p-5 shadow-sm transition-all duration-500 ease-out"
                                    >
                                        <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#0D1C2F]/10 text-[#0D1C2F]">
                                            <x-public.icon :name="$missionIcon" :size="20" />
                                        </span>
                                        <p class="pt-1 font-sans text-sm leading-[1.7] text-[#18181B] md:text-base">
                                            {{ $missionText }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Blok 8: Sticky Nilai Organisasi (TANPA overflow-hidden di parent) --}}
        <section id="nilai-organisasi" class="scroll-mt-[110px] bg-white py-14 md:py-20">
            <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-5">
                        <div class="sticky-below-header lg:sticky lg:self-start">
                            <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[36px]">
                                {{ $locKey($orgValues, 'title') ?: ($isEn ? 'Organizational Values' : 'Nilai-Nilai Organisasi') }}
                            </h2>
                            @if ($locKey($orgValues, 'intro') !== '')
                                <p class="mt-4 font-sans text-base leading-[1.8] text-[#52525B]">
                                    {{ $locKey($orgValues, 'intro') }}
                                </p>
                            @endif
                        </div>
                    </div>

                    <div class="relative space-y-6 pb-8 lg:col-span-7">
                        @foreach ($orgValueItems as $vIdx => $valueItem)
                            @php
                                $valImage = (string) ($valueItem['image'] ?? '/images/profile/value-'.(($vIdx % 6) + 1).'.svg');
                                $valTitle = $locKey($valueItem, 'title');
                                $valDesc = $locKey($valueItem, 'description');
                                $stackOffset = $vIdx * 24;
                                $stackZ = 10 + $vIdx;
                            @endphp
                            <article
                                style="top: calc(var(--sticky-top, 108px) + {{ $stackOffset }}px); z-index: {{ $stackZ }};"
                                class="sticky flex min-h-[300px] flex-col justify-between overflow-hidden rounded-[15px] bg-[#0D1C2F] p-7 text-white shadow-[0_-8px_30px_rgba(0,0,0,0.22)] transition-[top,transform] duration-300 ease-out md:min-h-[340px] md:p-8"
                            >
                                <img
                                    src="{{ $valImage }}"
                                    alt="{{ $valTitle }}"
                                    loading="lazy"
                                    class="absolute inset-0 h-full w-full object-cover"
                                >
                                <div class="absolute inset-0 bg-gradient-to-b from-black/55 via-black/35 to-black/70"></div>
                                <h3 class="relative z-10 font-sans text-2xl leading-[1.25] font-semibold text-white md:text-[28px]">
                                    {{ $valTitle }}
                                </h3>
                                <p class="relative z-10 max-w-xl font-sans text-sm leading-[1.7] text-white/95 md:text-base">
                                    {{ $valDesc }}
                                </p>
                            </article>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        {{-- Blok 9: Kutipan Pimpinan & Penutup (langsung bersambung ke Footer global) --}}
        @if ($locKey($directorQuote, 'quote') !== '')
            <section class="bg-white pt-10 pb-20 md:pt-14 md:pb-24">
                <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                    <div class="max-w-2xl">
                        <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[36px]">
                            {{ $locKey($directorQuote, 'heading') ?: ($isEn ? 'Leadership Message' : 'Pesan Pimpinan') }}
                        </h2>
                        @if ($locKey($directorQuote, 'subheading') !== '')
                            <p class="mt-3 font-sans text-base leading-[1.7] text-[#52525B]">
                                {{ $locKey($directorQuote, 'subheading') }}
                            </p>
                        @endif
                    </div>

                    <div class="relative mt-8 flex min-h-[360px] flex-col justify-end overflow-hidden rounded-[15px] bg-[#0D1C2F] p-8 text-white md:min-h-[420px] md:p-12">
                        <img
                            src="{{ $directorQuote['background'] ?? '/images/profile/quote-banner.svg' }}"
                            alt=""
                            loading="lazy"
                            class="absolute inset-0 h-full w-full object-cover"
                        >
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/45 to-black/30"></div>

                        <div class="relative z-10">
                            <blockquote class="max-w-4xl font-sans text-[22px] leading-[1.35] font-medium text-white md:text-[30px]">
                                &ldquo;{{ $locKey($directorQuote, 'quote') }}&rdquo;
                            </blockquote>

                            <div class="mt-8 flex items-center gap-4">
                                <img
                                    src="{{ $directorQuote['avatar'] ?? '/images/profile/exec-1.svg' }}"
                                    alt="{{ $directorQuote['author_name'] ?? '' }}"
                                    loading="lazy"
                                    class="h-12 w-12 rounded-full border-2 border-white/60 bg-[#0D1C2F] object-cover object-top"
                                >
                                <div>
                                    <p class="font-sans text-sm font-semibold text-white">
                                        {{ $directorQuote['author_name'] ?? '' }}
                                    </p>
                                    <p class="font-sans text-xs text-white/85">
                                        {{ $locKey($directorQuote, 'author_title') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @else
        {{-- Fallback aman bila content_sections kosong (mis. halaman SDM bertemplate profile) --}}
        <section class="bg-white py-14 md:py-20">
            <div class="mx-auto max-w-[1140px] px-4 md:px-6">
                <h2 class="font-sans text-[28px] leading-[1.2] font-semibold tracking-[-0.02em] text-[#18181B] md:text-[36px]">
                    {{ $page->localized('title') }}
                </h2>
                @if ($page->localized('excerpt') !== '')
                    <p class="mt-4 max-w-3xl font-sans text-lg leading-[1.6] text-[#52525B]">
                        {{ $page->localized('excerpt') }}
                    </p>
                @endif
                <div class="rakama-prose mt-8 max-w-4xl">
                    {!! $sanitizedBody !!}
                </div>
            </div>
        </section>
    @endif
@endcomponent
