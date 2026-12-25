@props(['partners' => null])

@php
    $locale = app()->getLocale();
    if ($partners === null) {
        try {
            $partners = \App\Models\Partner::query()->active()->ordered()->get();
        } catch (\Throwable) {
            $partners = collect();
        }
    }

    $brandName = $siteSettings->get('brand_name', __('site.brand.name'));
    $brandLogo = $siteSettings->get('brand_logo', '/images/rakama-logo.svg');
    $address = $siteSettings->localized('contact_address', 'Kota Malang, Jawa Timur');
    $phone = $siteSettings->get('contact_phone', '');
    $phoneHref = 'tel:'.preg_replace('/[^0-9+]/', '', $phone);
    $email = $siteSettings->get('contact_email', '');
    $securityEmail = $siteSettings->get('contact_security_email', 'security@rakama.local');
    $comproUrl = $siteSettings->get('compro_pdf_url', '');
    $surveyUrl = $siteSettings->get('survey_url', '/hubungi-kami');
    $copyright = $siteSettings->localized('footer_copyright', '2026 RAKAMA. '.__('site.footer.rights_reserved'));
    $disclaimer = $siteSettings->localized('footer_disclaimer', '');
@endphp

<footer class="border-t border-[#E9ECEF] bg-white text-[#52525B]">
    {{-- Horizontal Partner Logo Marquee (desktop side-by-side layout) --}}
    @if ($partners->isNotEmpty())
        <div class="border-b border-[#E9ECEF] py-8 md:py-10">
            <div class="mx-auto flex max-w-[1140px] flex-col gap-6 px-4 md:px-6 lg:flex-row lg:items-center lg:gap-10">
                <p class="max-w-[220px] shrink-0 text-sm font-semibold leading-snug text-[#18181B]">
                    {{ __('site.home.partners_title') }}
                </p>

                <div class="relative min-w-0 flex-1 overflow-hidden">
                    <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-8 bg-gradient-to-r from-white to-transparent"></div>
                    <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-8 bg-gradient-to-l from-white to-transparent"></div>
                    <div class="animate-marquee-x flex items-center gap-12 px-2">
                        @for ($copy = 0; $copy < 2; $copy++)
                            @foreach ($partners as $partner)
                                <div class="shrink-0">
                                    @if ($partner->url)
                                        <a href="{{ $partner->url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $partner->name }}" class="block">
                                            <img
                                                src="{{ $partner->logo_path }}"
                                                alt="{{ $partner->name }}"
                                                loading="lazy"
                                                class="h-10 w-auto object-contain opacity-75 grayscale transition-all duration-300 hover:opacity-100 hover:grayscale-0"
                                            >
                                        </a>
                                    @else
                                        <img
                                            src="{{ $partner->logo_path }}"
                                            alt="{{ $partner->name }}"
                                            loading="lazy"
                                            class="h-10 w-auto object-contain opacity-75 grayscale transition-all duration-300 hover:opacity-100 hover:grayscale-0"
                                        >
                                    @endif
                                </div>
                            @endforeach
                        @endfor
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- 5-Column Valid Link Directory --}}
    <div class="mx-auto max-w-[1140px] px-4 py-14 md:px-6">
        <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-5">
            {{-- Col 1: Tentang --}}
            <div>
                <h2 class="mb-4 text-[14px] font-semibold tracking-[0.02em] text-[#18181B]">
                    {{ $locale === 'en' ? 'About' : 'Tentang' }}
                </h2>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('pages.profile') }}" wire:navigate class="transition-colors hover:text-[#18181B]">{{ __('site.nav.profile') }}</a></li>
                    <li><a href="{{ route('pages.profile') }}#visi-misi" class="transition-colors hover:text-[#18181B]">{{ __('site.nav.vision_mission') }}</a></li>
                    <li><a href="{{ route('pages.profile') }}#tugas-pokok-dan-fungsi" class="transition-colors hover:text-[#18181B]">{{ __('site.nav.duties') }}</a></li>
                    <li><a href="{{ route('pages.profile') }}#nilai-organisasi" class="transition-colors hover:text-[#18181B]">{{ __('site.nav.org_values') }}</a></li>
                    <li><a href="{{ route('pages.sdm') }}" wire:navigate class="transition-colors hover:text-[#18181B]">{{ __('site.nav.human_resources') }}</a></li>
                </ul>
            </div>

            {{-- Col 2: Unit Usaha --}}
            <div>
                <h2 class="mb-4 text-[14px] font-semibold tracking-[0.02em] text-[#18181B]">
                    {{ __('site.nav.business_units') }}
                </h2>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('units.index') }}" wire:navigate class="transition-colors hover:text-[#18181B]">{{ __('site.nav.all_units') }}</a></li>
                    <li><a href="{{ route('units.legal') }}" wire:navigate class="transition-colors hover:text-[#18181B]">{{ __('site.nav.legal_entities') }}</a></li>
                    <li><a href="{{ route('units.non-legal') }}" wire:navigate class="transition-colors hover:text-[#18181B]">{{ __('site.nav.non_legal_entities') }}</a></li>
                    <li><a href="{{ route('pages.sarpras') }}" wire:navigate class="transition-colors hover:text-[#18181B]">{{ __('site.nav.facilities') }}</a></li>
                </ul>
            </div>

            {{-- Col 3: Kinerja & Keuangan --}}
            <div>
                <h2 class="mb-4 text-[14px] font-semibold tracking-[0.02em] text-[#18181B]">
                    {{ $locale === 'en' ? 'Performance & Finance' : 'Kinerja & Keuangan' }}
                </h2>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('pages.governance') }}#rencana-strategis" class="transition-colors hover:text-[#18181B]">{{ __('site.nav.strategic_plan') }}</a></li>
                    <li><a href="{{ route('pages.governance') }}#sop" class="transition-colors hover:text-[#18181B]">{{ __('site.nav.sop') }}</a></li>
                    <li><a href="{{ route('pages.governance') }}#laporan-keuangan" class="transition-colors hover:text-[#18181B]">{{ __('site.nav.financial_report') }}</a></li>
                    <li><a href="{{ route('pages.governance') }}#kontribusi-pnbp" class="transition-colors hover:text-[#18181B]">{{ __('site.nav.pnbp_contribution') }}</a></li>
                </ul>
            </div>

            {{-- Col 4: Keberlanjutan & Kemitraan --}}
            <div>
                <h2 class="mb-4 text-[14px] font-semibold tracking-[0.02em] text-[#18181B]">
                    {{ $locale === 'en' ? 'Partnership & News' : 'Kemitraan & Berita' }}
                </h2>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('pages.collaboration') }}" wire:navigate class="transition-colors hover:text-[#18181B]">{{ __('site.nav.collaboration') }}</a></li>
                    <li><a href="{{ route('pages.partnership') }}" wire:navigate class="transition-colors hover:text-[#18181B]">{{ __('site.nav.partnership') }}</a></li>
                    <li><a href="{{ route('blog.index') }}" wire:navigate class="transition-colors hover:text-[#18181B]">{{ __('site.nav.blog') }}</a></li>
                    <li><a href="{{ route('search') }}" wire:navigate class="transition-colors hover:text-[#18181B]">{{ __('site.search.title') }}</a></li>
                    <li><a href="{{ route('sitemap') }}" class="transition-colors hover:text-[#18181B]">{{ __('site.footer.sitemap') }}</a></li>
                </ul>
            </div>

            {{-- Col 5: Informasi & Layanan --}}
            <div>
                <h2 class="mb-4 text-[14px] font-semibold tracking-[0.02em] text-[#18181B]">
                    {{ $locale === 'en' ? 'Information & Services' : 'Informasi & Layanan' }}
                </h2>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="{{ route('contact') }}" wire:navigate class="transition-colors hover:text-[#18181B]">{{ __('site.nav.contact') }}</a></li>
                    @if ($comproUrl !== '')
                        <li><a href="{{ $comproUrl }}" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-[#18181B]">{{ __('site.footer.download_compro') }}</a></li>
                    @endif
                    @if ($surveyUrl !== '')
                        <li>
                            <a href="{{ $surveyUrl }}" @if (str_starts_with($surveyUrl, 'http')) target="_blank" rel="noopener noreferrer" @else wire:navigate @endif class="transition-colors hover:text-[#18181B]">
                                {{ __('site.footer.satisfaction_survey') }}
                            </a>
                        </li>
                    @endif
                    @if ($phone !== '')
                        <li>
                            <a href="{{ $phoneHref }}" class="inline-flex items-center gap-1.5 transition-colors hover:text-[#18181B]">
                                <x-public.icon name="phone" :size="14" />
                                <span>{{ $phone }}</span>
                            </a>
                        </li>
                    @endif
                    @if ($email !== '')
                        <li>
                            <a href="mailto:{{ $email }}" class="inline-flex items-center gap-1.5 transition-colors hover:text-[#18181B]">
                                <x-public.icon name="mail" :size="14" />
                                <span>{{ $email }}</span>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        {{-- Legal Bar (rounded-15 gradient #F7F7F7) --}}
        <div class="legal-bar-surface mt-12 flex flex-col gap-4 rounded-[15px] border border-[#E4E4E7] px-6 py-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap items-center gap-x-6 gap-y-2 text-xs font-semibold text-[#18181B]">
                <a href="{{ route('pages.terms') }}" wire:navigate class="transition-colors hover:text-[#0389FF]">
                    Terms of Use
                </a>
                <a href="{{ route('pages.accessibility') }}" wire:navigate class="transition-colors hover:text-[#0389FF]">
                    Accessibility
                </a>
                <a href="{{ route('pages.privacy') }}" wire:navigate class="transition-colors hover:text-[#0389FF]">
                    Privacy &amp; Cookies Notice
                </a>
            </div>

            <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-xs font-semibold text-[#18181B]">
                <a href="mailto:{{ $securityEmail }}?subject=Vulnerability%20Report" class="transition-colors hover:text-[#0389FF]">
                    Report a Vulnerability
                </a>

                <span class="hidden h-3.5 w-px bg-[#D4D4D8] sm:inline-block" aria-hidden="true"></span>

                <a href="{{ route('search') }}" wire:navigate class="inline-flex items-center gap-1.5 transition-colors hover:text-[#0389FF]">
                    <x-public.icon name="search" :size="13" />
                    <span>{{ $locale === 'en' ? 'Search' : 'Pencarian' }}</span>
                </a>

                <div
                    role="group"
                    aria-label="{{ __('site.topbar.language_switch') }}"
                    class="inline-flex items-center overflow-hidden rounded-[20px] border border-[#D4D4D8] bg-white"
                >
                    <a
                        href="{{ route('locale.switch', 'id') }}"
                        class="inline-flex min-h-[26px] items-center px-2.5 text-[11px] font-semibold transition-colors {{ $locale === 'id' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B] hover:text-[#18181B]' }}"
                        aria-current="{{ $locale === 'id' ? 'true' : 'false' }}"
                    >
                        {{ __('site.topbar.lang_id') }}
                    </a>
                    <a
                        href="{{ route('locale.switch', 'en') }}"
                        class="inline-flex min-h-[26px] items-center px-2.5 text-[11px] font-semibold transition-colors {{ $locale === 'en' ? 'bg-[#0D1C2F] text-white' : 'text-[#52525B] hover:text-[#18181B]' }}"
                        aria-current="{{ $locale === 'en' ? 'true' : 'false' }}"
                    >
                        {{ __('site.topbar.lang_en') }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Copyright, Dynamic Address & Brand Mark Row --}}
        <div class="mt-6 flex flex-col gap-3 text-xs text-[#71717A] md:flex-row md:items-center md:justify-between">
            <div class="flex flex-col gap-1">
                <p>{{ $copyright }}</p>
                <p class="max-w-2xl">{{ $address }}</p>
            </div>
            <img src="{{ $brandLogo }}" alt="{{ $brandName }}" loading="lazy" class="h-6 w-auto shrink-0 self-start md:self-center">
        </div>

        @if ($disclaimer !== '')
            <p class="mt-3 text-xs leading-relaxed text-[#71717A]">
                {{ $disclaimer }}
            </p>
        @endif
    </div>
</footer>
