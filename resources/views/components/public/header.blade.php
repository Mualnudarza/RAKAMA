@php
    $locale = app()->getLocale();
    $brandName = $siteSettings->get('brand_name', __('site.brand.name'));
    $logoLight = $siteSettings->get('brand_logo_white', '/images/rakama-logo-white.svg');
    $logoDark = $siteSettings->get('brand_logo', '/images/rakama-logo.svg');
    $location = $siteSettings->localized('contact_location', 'Kota Malang, Jawa Timur');
    $phone = $siteSettings->get('contact_phone', '(+62) 800-0000-0000');
    $phoneHref = 'tel:'.preg_replace('/[^0-9+]/', '', $phone);

    $whatsappSetting = trim((string) $siteSettings->get('contact_whatsapp', ''));
    $whatsappUrl = '';
    if ($whatsappSetting !== '') {
        if (str_starts_with($whatsappSetting, 'http://') || str_starts_with($whatsappSetting, 'https://')) {
            $whatsappUrl = $whatsappSetting;
        } else {
            $whatsappDigits = preg_replace('/[^0-9]/', '', $whatsappSetting);
            $whatsappUrl = $whatsappDigits !== '' ? 'https://wa.me/'.$whatsappDigits : '';
        }
    }

    $surveyUrl = $siteSettings->get('survey_url', '/hubungi-kami');
    $comproUrl = trim((string) $siteSettings->get('compro_pdf_url', ''));
    $instagram = trim((string) $siteSettings->get('social_instagram', ''));
    $youtube = trim((string) $siteSettings->get('social_youtube', ''));
    $linkedin = trim((string) $siteSettings->get('social_linkedin', ''));

    $isProfileActive = request()->routeIs('pages.profile', 'pages.sdm');
    $isUnitsActive = request()->routeIs('units.*', 'pages.sarpras');
    $isGovActive = request()->routeIs('pages.governance', 'pages.renstra', 'pages.sop', 'pages.financial', 'pages.pnbp');
    $isBlogActive = request()->routeIs('blog.*');
    $isPartnershipActive = request()->routeIs('pages.partnership', 'pages.collaboration');
    $isContactActive = request()->routeIs('contact');
@endphp

<header
    x-data="{
        scrolled: false,
        showTopbar: true,
        lastY: 0,
        mobileOpen: false,
        openMenu: null,
        mobileSub: null,
        closeTimer: null,
        _onScroll: null,
        init() {
            this.lastY = Math.max(window.scrollY || 0, 0);
            this._onScroll = () => {
                const y = Math.max(window.scrollY || 0, 0);
                if (y <= 40) {
                    this.scrolled = false;
                    this.showTopbar = true;
                } else if (y > this.lastY) {
                    this.scrolled = true;
                    this.showTopbar = false;
                    this.openMenu = null;
                } else if (y < this.lastY) {
                    this.scrolled = true;
                    this.showTopbar = true;
                }
                this.lastY = y;
            };
            this._onScroll();
            document.documentElement.classList.toggle('topbar-visible', this.showTopbar);
            this.$watch('showTopbar', (visible) => {
                document.documentElement.classList.toggle('topbar-visible', visible);
            });
            window.addEventListener('scroll', this._onScroll, { passive: true });
        },
        destroy() {
            if (this._onScroll) {
                window.removeEventListener('scroll', this._onScroll);
            }
            document.documentElement.classList.remove('topbar-visible');
            this.cancelClose();
        },
        openDropdown(key) {
            this.cancelClose();
            this.openMenu = key;
        },
        cancelClose() {
            if (this.closeTimer) {
                clearTimeout(this.closeTimer);
                this.closeTimer = null;
            }
        },
        scheduleClose() {
            this.cancelClose();
            this.closeTimer = setTimeout(() => {
                this.openMenu = null;
                this.closeTimer = null;
            }, 160);
        }
    }"
    @keydown.escape.window="openMenu = null; mobileOpen = false"
>
    {{-- Topbar Smart-Sticky (Desktop 41px, Mobile 46px putih) --}}
    <div
        class="fixed top-0 right-0 left-0 z-50 h-[46px] border-b transition-all duration-300 ease-out md:h-[41px]"
        :class="showTopbar
            ? (scrolled
                ? 'translate-y-0 opacity-100 topbar-scroll bg-white/85 backdrop-blur-md border-[#E4E4E7] text-[#18181B]'
                : 'translate-y-0 opacity-100 topbar-transparent bg-transparent border-white/20 text-white max-md:!bg-white max-md:!border-[#E4E4E7] max-md:!text-[#18181B]')
            : '-translate-y-full opacity-0 pointer-events-none ' + (scrolled ? 'topbar-scroll bg-white/85 border-[#E4E4E7] text-[#18181B]' : 'topbar-transparent bg-transparent border-white/20 text-white max-md:!bg-white max-md:!border-[#E4E4E7] max-md:!text-[#18181B]')"
    >
        <div
            class="mx-auto flex h-full w-full items-center justify-between transition-[max-width,padding] duration-500 ease-out"
            :class="scrolled ? 'max-w-[1140px] px-4 md:px-6' : 'max-w-full px-4 md:px-8'"
        >
            {{-- Left: Location & Phone --}}
            <div class="flex min-w-0 items-center gap-4 text-xs">
                <span
                    class="hidden items-center gap-1.5 transition-colors md:inline-flex"
                    :class="scrolled ? 'text-[#3F3F46]' : 'text-white'"
                >
                    <x-public.icon name="map-pin" :size="13" />
                    <span class="truncate">{{ $location }}</span>
                </span>
                @if ($phone !== '')
                    <a
                        href="{{ $phoneHref }}"
                        class="inline-flex min-h-[36px] items-center gap-1.5 font-medium transition-colors"
                        :class="scrolled ? 'text-[#18181B] hover:text-[#0389FF]' : 'text-[#18181B] hover:text-[#0389FF] md:text-white md:hover:text-white/80'"
                    >
                        <x-public.icon name="phone" :size="13" />
                        <span class="whitespace-nowrap">{{ $phone }}</span>
                    </a>
                @endif
            </div>

            {{-- Right: Social Icons + Satisfaction Survey --}}
            <div class="flex items-center gap-2 text-xs md:gap-3">
                <div class="hidden items-center gap-1 md:flex">
                    @if ($instagram !== '')
                        <a
                            href="{{ $instagram }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="Instagram"
                            class="inline-flex h-7 w-7 items-center justify-center rounded-full transition-colors"
                            :class="scrolled ? 'text-[#3F3F46] hover:bg-black/5 hover:text-[#18181B]' : 'text-white hover:bg-white/15 hover:text-white'"
                        >
                            <x-public.icon name="instagram" :size="14" />
                        </a>
                    @endif
                    @if ($whatsappUrl !== '')
                        <a
                            href="{{ $whatsappUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="WhatsApp"
                            class="inline-flex h-7 w-7 items-center justify-center rounded-full transition-colors"
                            :class="scrolled ? 'text-[#3F3F46] hover:bg-black/5 hover:text-[#18181B]' : 'text-white hover:bg-white/15 hover:text-white'"
                        >
                            <x-public.icon name="message-circle" :size="14" />
                        </a>
                    @endif
                    @if ($youtube !== '')
                        <a
                            href="{{ $youtube }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="YouTube"
                            class="inline-flex h-7 w-7 items-center justify-center rounded-full transition-colors"
                            :class="scrolled ? 'text-[#3F3F46] hover:bg-black/5 hover:text-[#18181B]' : 'text-white hover:bg-white/15 hover:text-white'"
                        >
                            <x-public.icon name="youtube" :size="14" />
                        </a>
                    @endif
                    @if ($linkedin !== '')
                        <a
                            href="{{ $linkedin }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            aria-label="LinkedIn"
                            class="inline-flex h-7 w-7 items-center justify-center rounded-full transition-colors"
                            :class="scrolled ? 'text-[#3F3F46] hover:bg-black/5 hover:text-[#18181B]' : 'text-white hover:bg-white/15 hover:text-white'"
                        >
                            <x-public.icon name="linkedin" :size="14" />
                        </a>
                    @endif
                </div>

                @if ($surveyUrl !== '')
                    <a
                        href="{{ $surveyUrl }}"
                        @if (str_starts_with($surveyUrl, 'http')) target="_blank" rel="noopener noreferrer" @else wire:navigate @endif
                        class="inline-flex items-center gap-1 whitespace-nowrap font-medium transition-colors"
                        :class="scrolled ? 'text-[#18181B] hover:text-[#0389FF]' : 'text-[#18181B] hover:text-[#0389FF] md:text-white md:hover:text-white/80'"
                    >
                        <span>{{ __('site.footer.satisfaction_survey') }}</span>
                        <x-public.icon name="chevron-right" :size="12" />
                    </a>
                @endif
            </div>
        </div>
    </div>

    {{-- Main Navigation Bar (Desktop 76px, Mobile 59px) --}}
    <div
        class="site-header fixed right-0 left-0 z-40 transition-all duration-300 ease-out"
        :class="[
            scrolled ? 'is-scroll border-b border-[#E4E4E7] bg-white/85 backdrop-blur-md shadow-sm' : 'bg-transparent',
            showTopbar ? 'top-[46px] md:top-[41px]' : 'top-0'
        ]"
    >
        <div
            class="mx-auto flex h-[59px] w-full items-center justify-between transition-[max-width,padding] duration-500 ease-out md:h-[76px]"
            :class="scrolled ? 'max-w-[1140px] px-4 md:px-6' : 'max-w-full px-4 md:px-8'"
        >
            {{-- Logo --}}
            <a
                href="{{ route('home') }}"
                wire:navigate
                aria-label="{{ __('site.header.home_link') }}"
                class="flex shrink-0 items-center gap-2 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0389FF]"
            >
                <img
                    src="{{ $logoLight }}"
                    alt="{{ $brandName }}"
                    class="h-8 w-auto md:h-9"
                    x-show="!scrolled"
                >
                <img
                    src="{{ $logoDark }}"
                    alt="{{ $brandName }}"
                    class="h-8 w-auto md:h-9"
                    x-show="scrolled"
                    x-cloak
                >
            </a>

            {{-- Desktop Pill Navigation Container --}}
            <nav
                aria-label="Primary Navigation"
                @click.outside="openMenu = null"
                class="hidden items-center gap-0.5 rounded-[15px] px-2 py-[5px] transition-colors duration-300 lg:flex"
                :class="scrolled ? 'header-pill-scroll' : 'header-pill-top'"
            >
                {{-- 1. PROFIL (2-Column Image Mega Menu) --}}
                <div
                    class="relative"
                    @mouseenter="openDropdown('profil')"
                    @mouseleave="scheduleClose()"
                >
                    <a
                        href="{{ route('pages.profile') }}"
                        wire:navigate
                        @click="openMenu = null"
                        :aria-expanded="(openMenu === 'profil').toString()"
                        class="inline-flex min-h-[38px] items-center gap-1 border-b-2 px-3 text-xs font-semibold tracking-wide uppercase transition-colors focus-visible:outline-2 focus-visible:outline-[#0389FF]"
                        :class="[
                            scrolled ? 'text-[#18181B] hover:text-[#0389FF]' : 'text-white hover:text-white/85',
                            (openMenu === 'profil' || {{ $isProfileActive ? 'true' : 'false' }})
                                ? (scrolled ? 'border-[#0D1C2F]' : 'border-white')
                                : 'border-transparent'
                        ]"
                    >
                        <span>{{ __('site.nav.profile') }}</span>
                        <span class="inline-flex transition-transform duration-200" :class="openMenu === 'profil' ? 'rotate-180' : ''">
                            <x-public.icon name="chevron-down" :size="14" />
                        </span>
                    </a>

                    <div
                        x-show="openMenu === 'profil'"
                        x-cloak
                        @mouseenter="cancelClose()"
                        @mouseleave="scheduleClose()"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        class="absolute top-full left-1/2 z-50 w-[600px] -translate-x-1/2 pt-2"
                    >
                        <div class="grid grid-cols-2 overflow-hidden rounded-[8px] border border-[#E4E4E7] bg-white shadow-[0px_0.5rem_2rem_rgba(0,0,0,0.16)]">
                            <div class="flex flex-col justify-center p-4">
                                <a href="{{ route('pages.profile') }}#kedudukan" @click="openMenu = null" class="rounded-[6px] px-3 py-1.5 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">{{ $locale === 'en' ? 'Institutional Position' : 'Kedudukan' }}</a>
                                <a href="{{ route('pages.profile') }}#tugas-pokok-dan-fungsi" @click="openMenu = null" class="rounded-[6px] px-3 py-1.5 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">{{ __('site.nav.duties') }}</a>
                                <a href="{{ route('pages.profile') }}#ruang-lingkup" @click="openMenu = null" class="rounded-[6px] px-3 py-1.5 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">{{ $locale === 'en' ? 'Scope' : 'Ruang Lingkup' }}</a>
                                <a href="{{ route('pages.profile') }}#peran-dan-nilai-dasar" @click="openMenu = null" class="rounded-[6px] px-3 py-1.5 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">{{ $locale === 'en' ? 'Role & Core Values' : 'Peran & Nilai Dasar' }}</a>
                                <a href="{{ route('pages.profile') }}#jajaran-manajemen" @click="openMenu = null" class="rounded-[6px] px-3 py-1.5 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">{{ $locale === 'en' ? 'Executive Management' : 'Jajaran Manajemen' }}</a>
                                <a href="{{ route('pages.profile') }}#timeline" @click="openMenu = null" class="rounded-[6px] px-3 py-1.5 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">Timeline</a>
                                <a href="{{ route('pages.profile') }}#visi-misi" @click="openMenu = null" class="rounded-[6px] px-3 py-1.5 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">{{ __('site.nav.vision_mission') }}</a>
                                <a href="{{ route('pages.profile') }}#nilai-organisasi" @click="openMenu = null" class="rounded-[6px] px-3 py-1.5 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">{{ $locale === 'en' ? 'Organizational Values' : 'Nilai-Nilai Organisasi' }}</a>
                                <a href="{{ route('pages.sdm') }}" wire:navigate @click="openMenu = null" class="mt-1 border-t border-[#E4E4E7] px-3 pt-2 pb-1 text-sm font-medium text-[#18181B] transition-colors hover:bg-[#F4F4F5] hover:text-[#0389FF]">{{ __('site.nav.human_resources') }}</a>
                            </div>

                            <div class="relative min-h-[280px] overflow-hidden bg-[#0D1C2F]">
                                <img src="/images/megamenu-profile.svg" alt="" class="absolute inset-0 h-full w-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                                <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                                    <p class="text-lg font-bold leading-snug text-white">
                                        {{ $locale === 'en' ? 'About RAKAMA' : 'Tentang RAKAMA' }}
                                    </p>
                                    @if ($comproUrl !== '')
                                        <a
                                            href="{{ $comproUrl }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            @click="openMenu = null"
                                            class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-white/95 transition-colors hover:text-[#96CEFF]"
                                        >
                                            <span>Download COMPRO</span>
                                            <x-public.icon name="chevron-right" :size="14" />
                                        </a>
                                    @else
                                        <a
                                            href="{{ route('pages.profile') }}"
                                            wire:navigate
                                            @click="openMenu = null"
                                            class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-white/95 transition-colors hover:text-[#96CEFF]"
                                        >
                                            <span>{{ $locale === 'en' ? 'Learn More' : 'Lihat Selengkapnya' }}</span>
                                            <x-public.icon name="chevron-right" :size="14" />
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. UNIT USAHA (2-Column Image Mega Menu) --}}
                <div
                    class="relative"
                    @mouseenter="openDropdown('units')"
                    @mouseleave="scheduleClose()"
                >
                    <a
                        href="{{ route('units.index') }}"
                        wire:navigate
                        @click="openMenu = null"
                        :aria-expanded="(openMenu === 'units').toString()"
                        class="inline-flex min-h-[38px] items-center gap-1 border-b-2 px-3 text-xs font-semibold tracking-wide uppercase transition-colors focus-visible:outline-2 focus-visible:outline-[#0389FF]"
                        :class="[
                            scrolled ? 'text-[#18181B] hover:text-[#0389FF]' : 'text-white hover:text-white/85',
                            (openMenu === 'units' || {{ $isUnitsActive ? 'true' : 'false' }})
                                ? (scrolled ? 'border-[#0D1C2F]' : 'border-white')
                                : 'border-transparent'
                        ]"
                    >
                        <span>{{ __('site.nav.business_units') }}</span>
                        <span class="inline-flex transition-transform duration-200" :class="openMenu === 'units' ? 'rotate-180' : ''">
                            <x-public.icon name="chevron-down" :size="14" />
                        </span>
                    </a>

                    <div
                        x-show="openMenu === 'units'"
                        x-cloak
                        @mouseenter="cancelClose()"
                        @mouseleave="scheduleClose()"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        class="absolute top-full left-1/2 z-50 w-[600px] -translate-x-1/2 pt-2"
                    >
                        <div class="grid grid-cols-2 overflow-hidden rounded-[8px] border border-[#E4E4E7] bg-white shadow-[0px_0.5rem_2rem_rgba(0,0,0,0.16)]">
                            <div class="flex flex-col justify-center p-5">
                                <span class="mb-2 px-3 text-[11px] font-semibold tracking-wider text-[#71717A] uppercase">
                                    {{ __('site.nav.business_units') }}
                                </span>
                                <a href="{{ route('units.index') }}" wire:navigate @click="openMenu = null" class="rounded-[6px] px-3 py-2 text-sm font-medium text-[#18181B] transition-colors hover:bg-[#F4F4F5] hover:text-[#0389FF]">{{ __('site.nav.all_units') }}</a>
                                <a href="{{ route('units.legal') }}" wire:navigate @click="openMenu = null" class="rounded-[6px] px-3 py-2 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">{{ $locale === 'en' ? 'Legal Entities' : 'Badan Hukum' }}</a>
                                <a href="{{ route('units.non-legal') }}" wire:navigate @click="openMenu = null" class="rounded-[6px] px-3 py-2 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">{{ $locale === 'en' ? 'Non-Legal Entities' : 'Non-Badan Hukum' }}</a>
                            </div>

                            <div class="relative min-h-[200px] overflow-hidden bg-[#050E1A]">
                                <img src="/images/megamenu-units.svg" alt="" class="absolute inset-0 h-full w-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                                <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                                    <p class="text-base font-bold leading-snug text-white">
                                        {{ $locale === 'en' ? 'Facilities & Infrastructure Resources' : 'Sumber Daya Sarana & Prasarana' }}
                                    </p>
                                    <a
                                        href="{{ route('pages.sarpras') }}"
                                        wire:navigate
                                        @click="openMenu = null"
                                        class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-white/95 transition-colors hover:text-[#96CEFF]"
                                    >
                                        <span>{{ $locale === 'en' ? 'Learn More' : 'Lihat Selengkapnya' }}</span>
                                        <x-public.icon name="chevron-right" :size="14" />
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. TATA KELOLA & LAPORAN (1-Column Dropdown) --}}
                <div
                    class="relative"
                    @mouseenter="openDropdown('gov')"
                    @mouseleave="scheduleClose()"
                >
                    <a
                        href="{{ route('pages.governance') }}"
                        wire:navigate
                        @click="openMenu = null"
                        :aria-expanded="(openMenu === 'gov').toString()"
                        class="inline-flex min-h-[38px] items-center gap-1 border-b-2 px-3 text-xs font-semibold tracking-wide uppercase transition-colors focus-visible:outline-2 focus-visible:outline-[#0389FF]"
                        :class="[
                            scrolled ? 'text-[#18181B] hover:text-[#0389FF]' : 'text-white hover:text-white/85',
                            (openMenu === 'gov' || {{ $isGovActive ? 'true' : 'false' }})
                                ? (scrolled ? 'border-[#0D1C2F]' : 'border-white')
                                : 'border-transparent'
                        ]"
                    >
                        <span class="whitespace-nowrap">{{ $locale === 'en' ? 'Governance & Reports' : 'Tata Kelola & Laporan' }}</span>
                        <span class="inline-flex transition-transform duration-200" :class="openMenu === 'gov' ? 'rotate-180' : ''">
                            <x-public.icon name="chevron-down" :size="14" />
                        </span>
                    </a>

                    <div
                        x-show="openMenu === 'gov'"
                        x-cloak
                        @mouseenter="cancelClose()"
                        @mouseleave="scheduleClose()"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-1"
                        class="absolute top-full right-0 z-50 w-[260px] pt-2"
                    >
                        <div class="overflow-hidden rounded-[8px] border border-[#E4E4E7] bg-white p-2 shadow-[0px_0.5rem_2rem_rgba(0,0,0,0.16)]">
                            <a href="{{ route('pages.governance') }}#rencana-strategis" @click="openMenu = null" class="flex items-center rounded-[6px] px-3 py-2.5 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">{{ __('site.nav.strategic_plan') }}</a>
                            <a href="{{ route('pages.governance') }}#sop" @click="openMenu = null" class="flex items-center rounded-[6px] px-3 py-2.5 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">SOP</a>
                            <a href="{{ route('pages.governance') }}#laporan-keuangan" @click="openMenu = null" class="flex items-center rounded-[6px] px-3 py-2.5 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">{{ __('site.nav.financial_report') }}</a>
                            <a href="{{ route('pages.governance') }}#kontribusi-pnbp" @click="openMenu = null" class="flex items-center rounded-[6px] px-3 py-2.5 text-sm text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]">{{ $locale === 'en' ? 'PNBP Contribution' : 'Kontribusi PNBP' }}</a>
                        </div>
                    </div>
                </div>

                {{-- 4. BERITA --}}
                <a
                    href="{{ route('blog.index') }}"
                    wire:navigate
                    class="inline-flex min-h-[38px] items-center border-b-2 px-3 text-xs font-semibold tracking-wide uppercase transition-colors focus-visible:outline-2 focus-visible:outline-[#0389FF]"
                    :class="[
                        scrolled ? 'text-[#18181B] hover:text-[#0389FF]' : 'text-white hover:text-white/85',
                        {{ $isBlogActive ? 'true' : 'false' }}
                            ? (scrolled ? 'border-[#0D1C2F]' : 'border-white')
                            : 'border-transparent'
                    ]"
                >
                    {{ $locale === 'en' ? 'News' : 'Berita' }}
                </a>

                {{-- 5. KEMITRAAN --}}
                <a
                    href="{{ route('pages.partnership') }}"
                    wire:navigate
                    class="inline-flex min-h-[38px] items-center border-b-2 px-3 text-xs font-semibold tracking-wide uppercase transition-colors focus-visible:outline-2 focus-visible:outline-[#0389FF]"
                    :class="[
                        scrolled ? 'text-[#18181B] hover:text-[#0389FF]' : 'text-white hover:text-white/85',
                        {{ $isPartnershipActive ? 'true' : 'false' }}
                            ? (scrolled ? 'border-[#0D1C2F]' : 'border-white')
                            : 'border-transparent'
                    ]"
                >
                    {{ __('site.nav.partnership') }}
                </a>

                {{-- 6. KONTAK --}}
                <a
                    href="{{ route('contact') }}"
                    wire:navigate
                    class="inline-flex min-h-[38px] items-center border-b-2 px-3 text-xs font-semibold tracking-wide uppercase transition-colors focus-visible:outline-2 focus-visible:outline-[#0389FF]"
                    :class="[
                        scrolled ? 'text-[#18181B] hover:text-[#0389FF]' : 'text-white hover:text-white/85',
                        {{ $isContactActive ? 'true' : 'false' }}
                            ? (scrolled ? 'border-[#0D1C2F]' : 'border-white')
                            : 'border-transparent'
                    ]"
                >
                    {{ $locale === 'en' ? 'Contact' : 'Kontak' }}
                </a>
            </nav>

            {{-- Mobile Hamburger Button --}}
            <button
                type="button"
                @click="mobileOpen = !mobileOpen"
                :aria-expanded="mobileOpen.toString()"
                :aria-label="mobileOpen ? '{{ __('site.header.close_menu') }}' : '{{ __('site.header.open_menu') }}'"
                class="inline-flex h-[44px] w-[44px] items-center justify-center rounded-[10px] transition-colors focus-visible:outline-2 focus-visible:outline-[#0389FF] lg:hidden"
                :class="scrolled ? 'bg-[#F4F4F5] text-[#18181B] hover:bg-[#E4E4E7]' : 'bg-white/15 text-white hover:bg-white/25'"
            >
                <span x-show="!mobileOpen" class="inline-flex">
                    <x-public.icon name="menu" :size="22" />
                </span>
                <span x-show="mobileOpen" x-cloak class="inline-flex">
                    <x-public.icon name="x" :size="22" />
                </span>
            </button>
        </div>
    </div>

    {{-- Mobile Navigation Drawer --}}
    <div
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="fixed right-0 left-0 z-30 overflow-y-auto border-b border-[#E4E4E7] bg-white shadow-lg lg:hidden"
        :class="showTopbar ? 'top-[105px] max-h-[calc(100vh-105px)]' : 'top-[59px] max-h-[calc(100vh-59px)]'"
    >
        <div class="space-y-1 px-4 py-4">
            {{-- Mobile Profil (clickable link + chevron toggle) --}}
            <div>
                <div class="flex items-center justify-between rounded-[10px] hover:bg-[#F4F4F5]">
                    <a
                        href="{{ route('pages.profile') }}"
                        wire:navigate
                        @click="mobileOpen = false"
                        class="flex min-h-[44px] flex-1 items-center px-3 text-sm font-semibold text-[#18181B]"
                    >
                        {{ __('site.nav.profile') }}
                    </a>
                    <button
                        type="button"
                        @click="mobileSub = mobileSub === 'profil' ? null : 'profil'"
                        :aria-expanded="(mobileSub === 'profil').toString()"
                        aria-label="{{ __('site.nav.profile') }}"
                        class="inline-flex h-[44px] w-[44px] shrink-0 items-center justify-center rounded-[10px] text-[#52525B] hover:text-[#18181B]"
                    >
                        <span class="inline-flex transition-transform duration-200" :class="mobileSub === 'profil' ? 'rotate-180' : ''">
                            <x-public.icon name="chevron-down" :size="16" />
                        </span>
                    </button>
                </div>
                <div x-show="mobileSub === 'profil'" x-cloak class="mt-1 space-y-1 pl-4">
                    <a href="{{ route('pages.profile') }}#kedudukan" @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ $locale === 'en' ? 'Institutional Position' : 'Kedudukan' }}</a>
                    <a href="{{ route('pages.profile') }}#tugas-pokok-dan-fungsi" @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ __('site.nav.duties') }}</a>
                    <a href="{{ route('pages.profile') }}#ruang-lingkup" @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ $locale === 'en' ? 'Scope' : 'Ruang Lingkup' }}</a>
                    <a href="{{ route('pages.profile') }}#peran-dan-nilai-dasar" @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ $locale === 'en' ? 'Role & Core Values' : 'Peran & Nilai Dasar' }}</a>
                    <a href="{{ route('pages.profile') }}#jajaran-manajemen" @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ $locale === 'en' ? 'Executive Management' : 'Jajaran Manajemen' }}</a>
                    <a href="{{ route('pages.profile') }}#timeline" @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">Timeline</a>
                    <a href="{{ route('pages.profile') }}#visi-misi" @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ __('site.nav.vision_mission') }}</a>
                    <a href="{{ route('pages.profile') }}#nilai-organisasi" @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ $locale === 'en' ? 'Organizational Values' : 'Nilai-Nilai Organisasi' }}</a>
                    <a href="{{ route('pages.sdm') }}" wire:navigate @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm font-medium text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.nav.human_resources') }}</a>
                </div>
            </div>

            {{-- Mobile Unit Usaha (clickable link + chevron toggle) --}}
            <div>
                <div class="flex items-center justify-between rounded-[10px] hover:bg-[#F4F4F5]">
                    <a
                        href="{{ route('units.index') }}"
                        wire:navigate
                        @click="mobileOpen = false"
                        class="flex min-h-[44px] flex-1 items-center px-3 text-sm font-semibold text-[#18181B]"
                    >
                        {{ __('site.nav.business_units') }}
                    </a>
                    <button
                        type="button"
                        @click="mobileSub = mobileSub === 'units' ? null : 'units'"
                        :aria-expanded="(mobileSub === 'units').toString()"
                        aria-label="{{ __('site.nav.business_units') }}"
                        class="inline-flex h-[44px] w-[44px] shrink-0 items-center justify-center rounded-[10px] text-[#52525B] hover:text-[#18181B]"
                    >
                        <span class="inline-flex transition-transform duration-200" :class="mobileSub === 'units' ? 'rotate-180' : ''">
                            <x-public.icon name="chevron-down" :size="16" />
                        </span>
                    </button>
                </div>
                <div x-show="mobileSub === 'units'" x-cloak class="mt-1 space-y-1 pl-4">
                    <a href="{{ route('units.index') }}" wire:navigate @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ __('site.nav.all_units') }}</a>
                    <a href="{{ route('units.legal') }}" wire:navigate @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ $locale === 'en' ? 'Legal Entities' : 'Badan Hukum' }}</a>
                    <a href="{{ route('units.non-legal') }}" wire:navigate @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ $locale === 'en' ? 'Non-Legal Entities' : 'Non-Badan Hukum' }}</a>
                    <a href="{{ route('pages.sarpras') }}" wire:navigate @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ __('site.nav.facilities') }}</a>
                </div>
            </div>

            {{-- Mobile Tata Kelola & Laporan --}}
            <div>
                <div class="flex items-center justify-between rounded-[10px] hover:bg-[#F4F4F5]">
                    <a
                        href="{{ route('pages.governance') }}"
                        wire:navigate
                        @click="mobileOpen = false"
                        class="flex min-h-[44px] flex-1 items-center px-3 text-sm font-semibold text-[#18181B]"
                    >
                        {{ $locale === 'en' ? 'Governance & Reports' : 'Tata Kelola & Laporan' }}
                    </a>
                    <button
                        type="button"
                        @click="mobileSub = mobileSub === 'gov' ? null : 'gov'"
                        :aria-expanded="(mobileSub === 'gov').toString()"
                        aria-label="{{ $locale === 'en' ? 'Governance & Reports' : 'Tata Kelola & Laporan' }}"
                        class="inline-flex h-[44px] w-[44px] shrink-0 items-center justify-center rounded-[10px] text-[#52525B] hover:text-[#18181B]"
                    >
                        <span class="inline-flex transition-transform duration-200" :class="mobileSub === 'gov' ? 'rotate-180' : ''">
                            <x-public.icon name="chevron-down" :size="16" />
                        </span>
                    </button>
                </div>
                <div x-show="mobileSub === 'gov'" x-cloak class="mt-1 space-y-1 pl-4">
                    <a href="{{ route('pages.governance') }}#rencana-strategis" @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ __('site.nav.strategic_plan') }}</a>
                    <a href="{{ route('pages.governance') }}#sop" @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">SOP</a>
                    <a href="{{ route('pages.governance') }}#laporan-keuangan" @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ __('site.nav.financial_report') }}</a>
                    <a href="{{ route('pages.governance') }}#kontribusi-pnbp" @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm text-[#52525B] hover:bg-[#F4F4F5]">{{ $locale === 'en' ? 'PNBP Contribution' : 'Kontribusi PNBP' }}</a>
                </div>
            </div>

            <a href="{{ route('blog.index') }}" wire:navigate @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ $locale === 'en' ? 'News' : 'Berita' }}</a>
            <a href="{{ route('pages.partnership') }}" wire:navigate @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ __('site.nav.partnership') }}</a>
            <a href="{{ route('contact') }}" wire:navigate @click="mobileOpen = false" class="flex min-h-[44px] items-center rounded-[10px] px-3 text-sm font-semibold text-[#18181B] hover:bg-[#F4F4F5]">{{ $locale === 'en' ? 'Contact' : 'Kontak' }}</a>

            @if ($comproUrl !== '')
                <div class="mt-3 border-t border-[#E4E4E7] pt-3">
                    <a
                        href="{{ $comproUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[10px] bg-[#212529] px-4 text-sm font-semibold text-[#EFF1F3]"
                    >
                        <x-public.icon name="download" :size="16" />
                        <span>Download COMPRO (PDF)</span>
                    </a>
                </div>
            @endif
        </div>
    </div>
</header>
