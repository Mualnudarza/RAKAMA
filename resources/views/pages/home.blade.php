@php
    $locale = app()->getLocale();
    $slidesPayload = $heroSlides->map(static fn ($slide): array => [
        'image' => \App\Services\MediaStorageService::publicUrl($slide->image_path, '/images/seed/hero-1.svg'),
        'title' => $slide->localized('title'),
        'subtitle' => $slide->localized('subtitle'),
        'ctaLabel' => $slide->localized('cta_label') ?: __('site.hero.default_cta'),
        'ctaUrl' => $slide->cta_url ?: '/unit-usaha',
    ])->values();
@endphp

@component('layouts.app', ['partners' => $partners])
    {{-- BLOK 1: Hero Slider Full-Viewport 100vh --}}
    <section
        x-data="{
            active: 0,
            total: {{ $slidesPayload->count() }},
            paused: false,
            timer: null,
            pointerStartX: null,
            dragging: false,
            dragOffset: 0,
            prefersReducedMotion() {
                return window.matchMedia('(prefers-reduced-motion: reduce)').matches
                    || document.documentElement.classList.contains('a11y-reduce-motion');
            },
            init() {
                if (this.total > 1 && !this.prefersReducedMotion()) {
                    this.start();
                }
            },
            start() {
                this.stop();
                if (this.total <= 1 || this.prefersReducedMotion()) {
                    return;
                }
                this.timer = setInterval(() => {
                    if (!this.paused && !this.dragging && !this.prefersReducedMotion()) {
                        this.next();
                    }
                }, 3500);
            },
            stop() {
                if (this.timer) {
                    clearInterval(this.timer);
                    this.timer = null;
                }
            },
            next() {
                this.active = (this.active + 1) % this.total;
            },
            prev() {
                this.active = (this.active - 1 + this.total) % this.total;
            },
            onPointerDown(event) {
                if (this.total <= 1 || event.target.closest('a, button')) {
                    return;
                }
                this.pointerStartX = event.clientX;
                this.dragging = true;
                this.dragOffset = 0;
                this.paused = true;
            },
            onPointerMove(event) {
                if (!this.dragging || this.pointerStartX === null) {
                    return;
                }
                this.dragOffset = event.clientX - this.pointerStartX;
            },
            onPointerUp(event) {
                if (!this.dragging || this.pointerStartX === null) {
                    return;
                }
                const deltaX = event.clientX - this.pointerStartX;
                this.pointerStartX = null;
                this.dragging = false;
                this.dragOffset = 0;
                this.paused = false;
                if (Math.abs(deltaX) >= 50) {
                    if (deltaX < 0) {
                        this.next();
                    } else {
                        this.prev();
                    }
                    this.start();
                }
            },
            onPointerCancel() {
                this.pointerStartX = null;
                this.dragging = false;
                this.dragOffset = 0;
                this.paused = false;
            },
            trackStyle() {
                if (this.dragging) {
                    return 'transform: translate3d(calc(-' + (this.active * 100) + '% + ' + this.dragOffset + 'px), 0, 0);';
                }
                return 'transform: translate3d(-' + (this.active * 100) + '%, 0, 0);';
            }
        }"
        @mouseenter="paused = true"
        @mouseleave="paused = false; onPointerCancel()"
        @pointerdown="onPointerDown($event)"
        @pointermove="onPointerMove($event)"
        @pointerup="onPointerUp($event)"
        @pointercancel="onPointerCancel()"
        role="region"
        aria-roledescription="carousel"
        aria-label="{{ $siteSettings->get('brand_name', __('site.brand.name')) }}"
        :class="total > 1 ? 'cursor-grab active:cursor-grabbing' : ''"
        class="relative h-screen min-h-[620px] w-full touch-pan-y overflow-hidden bg-[#050E1A] select-none"
    >
        @if ($slidesPayload->isNotEmpty())
            <div
                class="flex h-full w-full will-change-transform"
                :class="dragging ? 'transition-none' : 'transition-transform duration-700 ease-[cubic-bezier(0.22,1,0.36,1)]'"
                :style="trackStyle()"
            >
                @foreach ($slidesPayload as $index => $slide)
                    <div class="relative h-full w-full shrink-0 overflow-hidden">
                        <img
                            src="{{ $slide['image'] }}"
                            alt="{{ $slide['title'] }}"
                            draggable="false"
                            @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif
                            class="pointer-events-none absolute inset-0 h-full w-full object-cover"
                        >
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-[#050E1A]/75 via-[#0D1C2F]/45 to-black/20"></div>

                        <div class="relative z-10 mx-auto flex h-full max-w-[1140px] flex-col items-start justify-center px-4 pt-16 md:px-6">
                            @if ($index === 0)
                                <h1 class="max-w-2xl font-sans text-[34px] font-semibold leading-[1.1] tracking-[-0.02em] text-white sm:text-[44px] lg:text-[60px]">
                                    {{ $slide['title'] }}
                                </h1>
                            @else
                                <h2 class="max-w-2xl font-sans text-[34px] font-semibold leading-[1.1] tracking-[-0.02em] text-white sm:text-[44px] lg:text-[60px]">
                                    {{ $slide['title'] }}
                                </h2>
                            @endif

                            @if ($slide['subtitle'] !== '')
                                <p class="mt-5 max-w-xl text-[17px] leading-[1.55] text-white/90 md:text-[20px] lg:text-[22px]">
                                    {{ $slide['subtitle'] }}
                                </p>
                            @endif

                            <a
                                href="{{ $slide['ctaUrl'] }}"
                                @if (!str_starts_with($slide['ctaUrl'], 'http')) wire:navigate @endif
                                class="mt-7 inline-flex items-center gap-2 rounded-[10px] bg-[#212529] px-6 py-2.5 text-[15px] font-medium text-[#EFF1F3] transition-colors hover:bg-[#181B1E] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0389FF] [.a11y-high-contrast_&]:bg-[#212529] [.a11y-high-contrast_&]:text-white!"
                            >
                                <span>{{ $slide['ctaLabel'] }}</span>
                                <x-public.icon name="chevron-right" :size="15" />
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="relative z-10 mx-auto flex h-full max-w-[1140px] flex-col items-start justify-center px-4 pt-16 md:px-6">
                <h1 class="max-w-2xl font-sans text-[34px] font-semibold leading-[1.1] tracking-[-0.02em] text-white sm:text-[44px] lg:text-[60px]">
                    {{ $siteSettings->get('brand_name', __('site.brand.name')) }}
                </h1>
                <p class="mt-5 max-w-xl text-[17px] leading-[1.55] text-white/90 md:text-[20px] lg:text-[22px]">
                    {{ $siteSettings->localized('brand_description', __('site.brand.tagline')) }}
                </p>
            </div>
        @endif
    </section>

    {{-- BLOK 2: Seksi Berita Terbaru (3-Card Circular Stacked Drag Carousel + AutoHeight) --}}
    @php
        $newsPayload = $latestPosts
            ->sortByDesc(static fn ($post): int => mb_strlen($post->localized('title')))
            ->values()
            ->map(static function ($post): array {
                $date = $post->published_at ?? $post->created_at;

                return [
                    'id' => $post->id,
                    'url' => route('blog.show', $post->slug),
                    'image' => $post->featured_image ?: '/images/news/news-1.svg',
                    'title' => $post->localized('title'),
                    'categoryName' => $post->category?->localized('name') ?? '',
                    'categoryUrl' => $post->category ? route('blog.category', $post->category->slug) : '',
                    'dateText' => $date ? $date->translatedFormat('d M Y') : '',
                    'dateIso' => $date ? $date->toDateString() : '',
                ];
            })
            ->values();
    @endphp
    <section class="bg-white py-16 md:py-24">
        <div class="mx-auto max-w-[1320px] px-4 md:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-center lg:gap-8">
                <div class="lg:col-span-3 lg:pr-2">
                    <span class="inline-flex items-center rounded-[6px] bg-[rgba(78,88,98,0.12)] px-3 py-1 text-xs font-semibold text-[#212529]">
                        {{ $locale === 'en' ? 'Daily News' : 'Berita Terkini' }}
                    </span>

                    <h2 class="mt-4 font-sans text-[34px] font-semibold leading-[1.1] tracking-[-0.02em] text-[#18181B] md:text-[42px]">
                        {{ __('site.home.latest_news_title') }}
                    </h2>

                    <p class="mt-5 text-[15px] leading-[1.8] text-[#52525B]">
                        {{ __('site.home.latest_news_subtitle') }}
                    </p>

                    <a
                        href="{{ route('blog.index') }}"
                        wire:navigate
                        class="mt-7 inline-flex min-h-[44px] items-center gap-2 rounded-[10px] bg-[rgba(78,88,98,0.12)] px-5 py-2.5 text-sm font-semibold text-[#18181B] transition-colors hover:bg-[rgba(78,88,98,0.2)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0389FF]"
                    >
                        <x-public.icon name="book-open" :size="16" />
                        <span>{{ __('site.home.view_all_news') }}</span>
                    </a>
                </div>

                <div class="lg:col-span-9">
                    @if ($newsPayload->isNotEmpty())
                        <div
                            x-data="{
                                total: {{ $newsPayload->count() }},
                                active: 0,
                                visible: 3,
                                gap: 20,
                                stageHeight: null,
                                dragging: false,
                                moved: false,
                                suppressClickUntil: 0,
                                startX: 0,
                                dragOffset: 0,
                                _onResize: null,
                                _onWindowClick: null,
                                _ro: null,
                                updateVisible() {
                                    const w = window.innerWidth;
                                    if (w >= 1024) {
                                        this.visible = Math.min(3, this.total);
                                    } else if (w >= 768) {
                                        this.visible = Math.min(2, this.total);
                                    } else {
                                        this.visible = 1;
                                    }
                                    this.$nextTick(() => this.syncHeight());
                                },
                                slotOf(index) {
                                    return (index - this.active + this.total) % this.total;
                                },
                                cardWidthCss() {
                                    const totalGap = (this.visible - 1) * this.gap;
                                    return 'calc((100% - ' + totalGap + 'px) / ' + this.visible + ')';
                                },
                                cardStyle(index) {
                                    const slot = this.slotOf(index);
                                    const widthCss = this.cardWidthCss();
                                    const gapPx = this.gap;

                                    if (slot < this.visible) {
                                        const tx = this.dragging
                                            ? 'calc(' + slot + ' * (100% + ' + gapPx + 'px) + ' + this.dragOffset + 'px)'
                                            : 'calc(' + slot + ' * (100% + ' + gapPx + 'px))';
                                        const scale = (this.dragging && slot === 0 && this.dragOffset < 0)
                                            ? Math.max(0.95, 1 + (this.dragOffset / 1200))
                                            : 1;
                                        return 'width: ' + widthCss + '; transform: translate3d(' + tx + ', 0, 0) scale(' + scale + '); opacity: 1; z-index: ' + (30 - slot) + '; pointer-events: auto;';
                                    }

                                    if (slot === this.total - 1) {
                                        const tx = this.dragging && this.dragOffset > 0
                                            ? 'calc(-0.35 * (100% + ' + gapPx + 'px) + ' + (this.dragOffset * 0.5) + 'px)'
                                            : 'calc(-0.18 * (100% + ' + gapPx + 'px))';
                                        return 'width: ' + widthCss + '; transform: translate3d(' + tx + ', 0, 0) scale(0.93); opacity: 0; z-index: 5; pointer-events: none;';
                                    }

                                    if (slot === this.visible) {
                                        const offset = this.dragging && this.dragOffset < 0 ? (this.dragOffset * 0.45) : 0;
                                        const tx = 'calc(' + this.visible + ' * (100% + ' + gapPx + 'px) - 24px + ' + offset + 'px)';
                                        return 'width: ' + widthCss + '; transform: translate3d(' + tx + ', 0, 0) scale(0.95); opacity: 0; z-index: 4; pointer-events: none;';
                                    }

                                    return 'width: ' + widthCss + '; transform: translate3d(0, 0, 0) scale(0.92); opacity: 0; z-index: 1; pointer-events: none;';
                                },
                                syncHeight() {
                                    const stage = this.$refs.newsStage;
                                    if (!stage) return;
                                    const cards = stage.querySelectorAll('[data-news-card]');
                                    let maxH = 0;
                                    cards.forEach((el) => {
                                        const idx = Number(el.getAttribute('data-news-card'));
                                        if (this.slotOf(idx) < this.visible) {
                                            const h = el.offsetHeight;
                                            if (h > maxH) maxH = h;
                                        }
                                    });
                                    if (maxH > 0) {
                                        this.stageHeight = maxH + 12;
                                    }
                                },
                                next() {
                                    if (this.total <= 1) return;
                                    this.active = (this.active + 1) % this.total;
                                    this.$nextTick(() => this.syncHeight());
                                },
                                prev() {
                                    if (this.total <= 1) return;
                                    this.active = (this.active - 1 + this.total) % this.total;
                                    this.$nextTick(() => this.syncHeight());
                                },
                                onPointerDown(event) {
                                    if (this.total <= 1) return;
                                    if (event.pointerType === 'mouse' && event.button !== 0) return;
                                    this.dragging = true;
                                    this.moved = false;
                                    this.startX = event.clientX;
                                    this.dragOffset = 0;
                                },
                                onPointerMove(event) {
                                    if (!this.dragging) return;
                                    const delta = event.clientX - this.startX;
                                    if (Math.abs(delta) > 6) {
                                        if (!this.moved) {
                                            this.moved = true;
                                            this.$el.setAttribute('data-dragging', 'true');
                                            try {
                                                event.currentTarget.setPointerCapture(event.pointerId);
                                            } catch (e) {}
                                        }
                                        this.suppressClickUntil = Date.now() + 500;
                                        event.preventDefault();
                                    }
                                    this.dragOffset = delta;
                                },
                                onPointerUp(event) {
                                    if (!this.dragging) return;
                                    const delta = this.dragOffset;
                                    const wasMoved = this.moved;
                                    this.dragging = false;
                                    this.dragOffset = 0;
                                    try {
                                        if (event && event.pointerId !== undefined) {
                                            event.currentTarget.releasePointerCapture(event.pointerId);
                                        }
                                    } catch (e) {}
                                    if (wasMoved) {
                                        this.suppressClickUntil = Date.now() + 500;
                                        setTimeout(() => {
                                            this.$el.removeAttribute('data-dragging');
                                        }, 180);
                                    } else {
                                        this.$el.removeAttribute('data-dragging');
                                    }
                                    if (Math.abs(delta) >= 50) {
                                        if (delta < 0) {
                                            this.next();
                                        } else {
                                            this.prev();
                                        }
                                    }
                                },
                                onClickCapture(event) {
                                    if (this.moved || Date.now() < this.suppressClickUntil) {
                                        event.preventDefault();
                                        event.stopPropagation();
                                        event.stopImmediatePropagation();
                                        this.moved = false;
                                    }
                                },
                                init() {
                                    this.updateVisible();
                                    this._onResize = () => this.updateVisible();
                                    this._onWindowClick = (event) => {
                                        if ((this.moved || Date.now() < this.suppressClickUntil) && this.$el.contains(event.target)) {
                                            event.preventDefault();
                                            event.stopPropagation();
                                            event.stopImmediatePropagation();
                                            this.moved = false;
                                        }
                                    };
                                    window.addEventListener('resize', this._onResize, { passive: true });
                                    window.addEventListener('click', this._onWindowClick, true);
                                    if ('ResizeObserver' in window && this.$refs.newsStage) {
                                        this._ro = new ResizeObserver(() => this.syncHeight());
                                        this.$refs.newsStage.querySelectorAll('[data-news-card]').forEach((el) => this._ro.observe(el));
                                    }
                                    setTimeout(() => this.syncHeight(), 120);
                                },
                                destroy() {
                                    if (this._onResize) window.removeEventListener('resize', this._onResize);
                                    if (this._onWindowClick) window.removeEventListener('click', this._onWindowClick, true);
                                    if (this._ro) this._ro.disconnect();
                                }
                            }"
                            @pointerdown="onPointerDown($event)"
                            @pointermove="onPointerMove($event)"
                            @pointerup="onPointerUp($event)"
                            @pointercancel="onPointerUp($event)"
                            @dragstart.prevent
                            @click.capture="onClickCapture($event)"
                            @keydown.arrow-right.prevent="next()"
                            @keydown.arrow-left.prevent="prev()"
                            tabindex="0"
                            role="region"
                            aria-roledescription="carousel"
                            aria-label="{{ __('site.home.latest_news_title') }}"
                            :class="dragging ? 'cursor-grabbing' : 'cursor-grab'"
                            class="relative touch-pan-y select-none focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#0389FF]"
                        >
                            <div
                                x-ref="newsStage"
                                :style="stageHeight ? 'height: ' + stageHeight + 'px;' : 'min-height: 380px;'"
                                class="relative overflow-hidden py-1 transition-[height] duration-300 ease-out"
                            >
                                @foreach ($newsPayload as $idx => $card)
                                    <div
                                        data-news-card="{{ $idx }}"
                                        :style="cardStyle({{ $idx }})"
                                        :class="dragging ? 'transition-none' : 'transition-[transform,opacity] duration-500 ease-[cubic-bezier(0.22,1,0.36,1)]'"
                                        class="absolute top-1 left-0 will-change-transform"
                                    >
                                        <article class="group flex flex-col overflow-hidden rounded-[6px] bg-white shadow-[0_1px_6px_rgba(0,0,0,0.06)] transition-shadow duration-300 hover:shadow-[0_8px_24px_rgba(0,0,0,0.10)]">
                                            <div class="px-5 pt-5">
                                                <a href="{{ $card['url'] }}" wire:navigate draggable="false" class="block h-[200px] w-full overflow-hidden rounded-[4px] bg-[#F4F4F5]">
                                                    <img
                                                        src="{{ $card['image'] }}"
                                                        alt="{{ $card['title'] }}"
                                                        loading="lazy"
                                                        draggable="false"
                                                        class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                                                    >
                                                </a>
                                            </div>

                                            <div class="flex flex-col p-5">
                                                @if ($card['categoryName'] !== '')
                                                    <div>
                                                        <a
                                                            href="{{ $card['categoryUrl'] }}"
                                                            wire:navigate
                                                            draggable="false"
                                                            class="inline-flex items-center rounded-[4px] bg-[rgba(78,88,98,0.12)] px-2.5 py-1 text-[12px] font-semibold leading-none text-[#212529] transition-colors hover:bg-[rgba(78,88,98,0.2)]"
                                                        >
                                                            {{ $card['categoryName'] }}
                                                        </a>
                                                    </div>
                                                @endif

                                                <h3 class="mt-3 font-sans text-[19px] font-semibold leading-[1.35] text-[#18181B]">
                                                    <a href="{{ $card['url'] }}" wire:navigate draggable="false" class="transition-colors hover:text-[#0D1C2F] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0389FF]">
                                                        {{ $card['title'] }}
                                                    </a>
                                                </h3>

                                                @if ($card['dateText'] !== '')
                                                    <div class="mt-4">
                                                        <time datetime="{{ $card['dateIso'] }}" class="inline-flex items-center gap-1.5 text-[13px] text-[#52525B]">
                                                            <x-public.icon name="clock" :size="13" />
                                                            <span>{{ $card['dateText'] }}</span>
                                                        </time>
                                                    </div>
                                                @endif
                                            </div>
                                        </article>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="rounded-[10px] border border-[#E4E4E7] bg-[#FAFAFA] p-10 text-center">
                            <p class="text-sm font-semibold text-[#18181B]">{{ __('site.empty.title') }}</p>
                            <p class="mt-1 text-sm text-[#52525B]">{{ __('site.empty.description') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- BLOK 3: Full-width Banner Keberlanjutan --}}
    <x-public.fullwidth-banner
        image="/images/banner-sustainability.svg"
        :title="$locale === 'en' ? 'Professional Management Across Strategic Sectors' : 'Pengelolaan Usaha Profesional Lintas Sektor Strategis'"
        :subtitle="$locale === 'en' ? 'From hospitality and healthcare to retail and special services, every unit operates under unified quality and compliance standards.' : 'Mulai dari perhotelan, kesehatan, ritel, hingga unit kerja khusus, setiap unit beroperasi dengan standar mutu dan kepatuhan terpadu.'"
        :cta-label="__('site.home.view_all_units')"
        :cta-url="route('units.index')"
    />

    {{-- BLOK 4: Bidang Fokus (3 Kartu Foto) + 4 Animated Counters Borderless --}}
    <section class="bg-[#FAFAFA] py-16 md:py-20">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-semibold tracking-[0.09em] text-[#71717A] uppercase">
                    {{ $locale === 'en' ? 'Focus Areas' : 'Bidang Fokus' }}
                </p>
                <h2 class="mt-3 font-sans text-[32px] font-semibold leading-[1.18] tracking-[-0.02em] text-[#18181B] md:text-[44px] lg:text-[48px]">
                    {{ __('site.home.metrics_title') }}
                </h2>
            </div>

            {{-- 3 Focus Photo Cards --}}
            @php
                $focusCards = [
                    [
                        'image' => '/images/focus-1.svg',
                        'title' => __('site.home.sustainability_pillars.governance'),
                        'url' => route('pages.profile'),
                    ],
                    [
                        'image' => '/images/focus-2.svg',
                        'title' => __('site.home.sustainability_pillars.social'),
                        'url' => route('units.index'),
                    ],
                    [
                        'image' => '/images/focus-3.svg',
                        'title' => __('site.home.sustainability_pillars.green'),
                        'url' => route('pages.sop'),
                    ],
                ];
            @endphp

            <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-3">
                @foreach ($focusCards as $card)
                    <a
                        href="{{ $card['url'] }}"
                        wire:navigate
                        class="group block overflow-hidden rounded-[10px] bg-white shadow-[0_1px_5px_rgba(0,0,0,0.12)] transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_10px_24px_rgba(0,0,0,0.14)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0389FF]"
                    >
                        <div class="aspect-[16/10] w-full overflow-hidden bg-[#F4F4F5]">
                            <img
                                src="{{ $card['image'] }}"
                                alt="{{ $card['title'] }}"
                                loading="lazy"
                                class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                            >
                        </div>
                        <div class="flex items-center justify-between px-5 py-4">
                            <h3 class="font-sans text-[17px] font-semibold text-[#18181B]">{{ $card['title'] }}</h3>
                            <x-public.icon name="chevron-right" :size="18" class="text-[#52525B] transition-transform duration-300 group-hover:translate-x-1" />
                        </div>
                    </a>
                @endforeach
            </div>

            <p class="mx-auto mt-10 max-w-2xl text-center text-[15px] leading-[1.75] text-[#52525B]">
                {{ __('site.home.metrics_subtitle') }}
            </p>

            {{-- 4 Borderless Animated Counters --}}
            @if ($metrics->isNotEmpty())
                <div class="mt-12 grid grid-cols-2 gap-8 lg:grid-cols-4">
                    @foreach ($metrics as $metric)
                        <div
                            x-data="{
                                target: {{ (int) ($metric->numeric_target ?? 0) }},
                                prefix: @js($metric->prefix ?? ''),
                                suffix: @js($metric->suffix ?? ''),
                                fallbackText: @js($metric->value_text),
                                display: @js($metric->value_text),
                                started: false,
                                runCount() {
                                    if (this.started || this.target <= 0) return;
                                    this.started = true;
                                    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches || document.documentElement.classList.contains('a11y-reduce-motion')) {
                                        this.display = this.prefix + this.target.toLocaleString() + this.suffix;
                                        return;
                                    }
                                    const duration = 1200;
                                    const start = performance.now();
                                    const step = (now) => {
                                        const progress = Math.min((now - start) / duration, 1);
                                        const eased = 1 - Math.pow(1 - progress, 3);
                                        const current = Math.round(eased * this.target);
                                        this.display = this.prefix + current.toLocaleString() + this.suffix;
                                        if (progress < 1) {
                                            requestAnimationFrame(step);
                                        } else {
                                            this.display = this.fallbackText || (this.prefix + this.target.toLocaleString() + this.suffix);
                                        }
                                    };
                                    requestAnimationFrame(step);
                                }
                            }"
                            x-init="
                                if ('IntersectionObserver' in window) {
                                    const observer = new IntersectionObserver((entries) => {
                                        if (entries[0].isIntersecting) {
                                            runCount();
                                            observer.disconnect();
                                        }
                                    }, { threshold: 0.25 });
                                    observer.observe($el);
                                } else {
                                    runCount();
                                }
                            "
                            class="text-center"
                        >
                            <p class="font-sans text-[34px] font-semibold tracking-tight text-[#18181B] md:text-[44px]" x-text="display">
                                {{ $metric->value_text }}
                            </p>
                            <p class="mt-2 text-[11px] font-semibold tracking-[0.09em] text-[#52525B] uppercase">
                                {{ $metric->localized('label') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- BLOK 5: Full-width Banner Peran Sosial --}}
    <x-public.fullwidth-banner
        image="/images/banner-social.svg"
        :title="$locale === 'en' ? 'Building Inclusive Collaboration Across Our Ecosystem' : 'Membangun Kolaborasi Inklusif di Seluruh Ekosistem'"
        :subtitle="$locale === 'en' ? 'We connect internal units, local suppliers, and strategic industry partners to amplify shared social and economic value.' : 'Kami menghubungkan unit internal, pemasok lokal, dan mitra industri strategis untuk memperluas nilai sosial dan ekonomi bersama.'"
        :cta-label="__('site.nav.collaboration')"
        :cta-url="route('pages.collaboration')"
    />

    {{-- BLOK 6: Komitmen Keberlanjutan 2 Kolom (5 Bintang Kuning + Promo Card) --}}
    <section class="bg-white py-16 md:py-20">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-6">
                    <div class="flex items-center gap-2" aria-label="5 out of 5 commitment rating">
                        <div class="flex items-center gap-1">
                            @for ($star = 0; $star < 5; $star++)
                                <x-public.icon name="star" :size="18" fill="#FFC220" class="text-[#FFC220]" />
                            @endfor
                        </div>
                        <span class="text-[13px] font-medium text-[#52525B]">
                            {{ $locale === 'en' ? 'Commitment to Excellence' : 'Komitmen Standar Mutu' }}
                        </span>
                    </div>

                    <h2 class="mt-4 font-sans text-[32px] font-semibold leading-[1.15] tracking-[-0.02em] text-[#18181B] md:text-[44px] lg:text-[48px]">
                        {{ __('site.home.sustainability_title') }}
                    </h2>

                    <p class="mt-5 text-[15px] leading-[1.8] text-[#52525B]">
                        {{ __('site.home.sustainability_subtitle') }}
                    </p>

                    <a
                        href="{{ route('pages.partnership') }}"
                        wire:navigate
                        class="mt-7 inline-flex min-h-[48px] items-center gap-2 rounded-[10px] bg-[#212529] px-6 py-3 text-sm font-semibold text-[#EFF1F3] transition-colors hover:bg-[#181B1E] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0389FF]"
                    >
                        <span>{{ __('site.nav.partnership') }}</span>
                        <x-public.icon name="chevron-right" :size="16" />
                    </a>
                </div>

                <div class="lg:col-span-6">
                    <div class="relative flex min-h-[350px] flex-col justify-between overflow-hidden rounded-[15px] bg-[#0D1C2F] p-8 text-white shadow-[0px_0.25rem_0.5rem_0px_rgba(0,0,0,0.05),0px_1.5rem_2.2rem_0px_rgba(0,0,0,0.1)] md:p-10">
                        <img
                            src="/images/megamenu-units.svg"
                            alt=""
                            aria-hidden="true"
                            loading="lazy"
                            class="pointer-events-none absolute inset-0 h-full w-full object-cover opacity-25"
                        >
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#050E1A]/95 via-[#0D1C2F]/80 to-[#0D1C2F]/60"></div>

                        <div class="relative z-10">
                            <span class="inline-flex items-center gap-1.5 rounded-[20px] bg-[#4ADE80] px-3.5 py-1 text-xs font-semibold text-[#18181B]">
                                <x-public.icon name="leaf" :size="14" />
                                <span>{{ $locale === 'en' ? 'Open Collaboration' : 'Kemitraan Terbuka' }}</span>
                            </span>
                            <h3 class="mt-5 font-sans text-2xl font-semibold leading-[1.3] text-white md:text-3xl">
                                {{ __('site.home.cta_title') }}
                            </h3>
                            <p class="mt-3 text-base leading-[1.7] text-[#DEE9F6]">
                                {{ __('site.home.cta_subtitle') }}
                            </p>
                        </div>

                        <div class="relative z-10 mt-8 flex flex-wrap items-center gap-3">
                            <a
                                href="{{ route('contact') }}"
                                wire:navigate
                                class="inline-flex min-h-[44px] items-center gap-2 rounded-[10px] bg-[#FFC220] px-5 py-2.5 text-sm font-semibold text-[#18181B] transition-opacity hover:opacity-90"
                            >
                                <span>{{ __('site.home.cta_button') }}</span>
                                <x-public.icon name="arrow-right" :size="16" />
                            </a>
                            @if ($siteSettings->get('compro_pdf_url') !== '')
                                <a
                                    href="{{ $siteSettings->get('compro_pdf_url') }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="inline-flex min-h-[44px] items-center gap-2 rounded-[10px] border border-white/25 px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-white/10"
                                >
                                    <x-public.icon name="download" :size="16" />
                                    <span>PDF</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BLOK 7: Banner Ilustrasi Full-width --}}
    <section class="w-full overflow-hidden bg-[#FAFAFA]">
        <img
            src="/images/banner-green.svg"
            alt="{{ $locale === 'en' ? 'RAKAMA sustainable ecosystem illustration' : 'Ilustrasi ekosistem berkelanjutan RAKAMA' }}"
            class="h-[220px] w-full object-cover md:h-[320px] lg:h-[380px]"
        >
    </section>
@endcomponent
