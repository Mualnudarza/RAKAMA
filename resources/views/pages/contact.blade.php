@php
    $locale = app()->getLocale();
    $isEn = $locale === 'en';
    $brandName = trim($siteSettings->get('brand_name', __('site.brand.name')));
    $brandTagline = trim($siteSettings->localized('brand_tagline', __('site.brand.tagline')));
    $address = trim($siteSettings->localized('contact_address', 'Kota Malang, Jawa Timur'));
    $phone = trim($siteSettings->get('contact_phone', ''));
    $phoneHref = preg_replace('/[^0-9+]/', '', $phone) ?? '';
    $whatsappRaw = preg_replace('/[^0-9]/', '', $siteSettings->get('contact_whatsapp', '')) ?? '';
    $whatsappUrl = $whatsappRaw !== '' ? 'https://wa.me/'.$whatsappRaw : '';
    $email = trim($siteSettings->get('contact_email', ''));
    $hours = trim($siteSettings->localized('contact_hours', __('site.topbar.office_hours')));
    $mapEmbedUrl = trim($siteSettings->get('map_embed_url', ''));
    $hasValidMap = $mapEmbedUrl !== '' && str_starts_with($mapEmbedUrl, 'https://');
    $mapExternalUrl = 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($address);

    $socialLinks = array_values(array_filter([
        [
            'icon' => 'instagram',
            'label' => 'Instagram',
            'url' => trim($siteSettings->get('social_instagram', '')),
        ],
        [
            'icon' => 'youtube',
            'label' => 'YouTube',
            'url' => trim($siteSettings->get('social_youtube', '')),
        ],
        [
            'icon' => 'linkedin',
            'label' => 'LinkedIn',
            'url' => trim($siteSettings->get('social_linkedin', '')),
        ],
    ], static function (array $item): bool {
        return $item['url'] !== ''
            && $item['url'] !== '#'
            && (str_starts_with($item['url'], 'https://') || str_starts_with($item['url'], 'http://'));
    }));
@endphp

@component('layouts.app', [
    'title' => __('site.contact.title'),
    'description' => __('site.contact.subtitle'),
])
    {{-- Hero Band (No Breadcrumb) --}}
    <section class="relative flex min-h-[360px] items-center overflow-hidden bg-[#0D1C2F] pt-28 pb-14 text-white md:min-h-[420px] md:pt-32 md:pb-16">
        <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,255,255,0.08),transparent_55%)]" aria-hidden="true"></div>
        <div class="pointer-events-none absolute inset-0 bg-black/40" aria-hidden="true"></div>

        <div class="relative z-10 mx-auto w-full max-w-[1140px] px-4 md:px-6">
            <h1 class="font-sans text-[36px] font-semibold leading-[1.15] tracking-[-0.02em] text-white md:text-[50px]">
                {{ __('site.contact.title') }}
            </h1>
            <p class="mt-4 max-w-xl text-[17px] leading-[1.7] text-white/75 md:text-[18px]">
                {{ __('site.contact.subtitle') }}
            </p>
        </div>
    </section>

    {{-- Full-Width Map Section (Normal Flow, Zero Overlap) --}}
    <section class="w-full overflow-hidden bg-[#F4F4F5]" aria-label="{{ __('site.contact.address_label') }}">
        @if ($hasValidMap)
            <iframe
                src="{{ $mapEmbedUrl }}"
                title="{{ __('site.contact.address_label') }}"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                class="block h-[340px] w-full border-0 md:h-[400px]"
            ></iframe>
        @else
            <div class="relative h-[320px] w-full overflow-hidden bg-[#F4F4F5] md:h-[380px]">
                <img
                    src="/images/contact/location-map.svg"
                    alt="{{ $isEn ? 'Office location map: '.$address : 'Peta lokasi kantor: '.$address }}"
                    class="block h-full w-full object-cover"
                >
                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-[#0D1C2F]/25 to-transparent" aria-hidden="true"></div>
                <div class="absolute inset-x-4 bottom-4 mx-auto max-w-[1140px] md:inset-x-6 md:bottom-6">
                    <div class="flex flex-col gap-3 rounded-[12px] border border-[#E4E4E7] bg-white/95 px-4 py-3 shadow-[0_4px_20px_rgba(0,0,0,0.08)] backdrop-blur-sm sm:flex-row sm:items-center sm:justify-between sm:gap-4 sm:px-5 sm:py-3.5 md:max-w-xl">
                        <div class="flex min-w-0 items-start gap-3">
                            <span class="mt-0.5 inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-[8px] bg-[#18181B] text-white">
                                <x-public.icon name="map-pin" :size="16" />
                            </span>
                            <div class="min-w-0">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.06em] text-[#71717A]">
                                    {{ $isEn ? 'Office Location' : 'Lokasi Kantor' }}
                                </p>
                                <p class="mt-0.5 line-clamp-2 text-xs font-medium leading-relaxed text-[#18181B] sm:text-sm">
                                    {{ $address }}
                                </p>
                            </div>
                        </div>
                        <a
                            href="{{ $mapExternalUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex min-h-[38px] shrink-0 items-center justify-center gap-1.5 rounded-[8px] bg-[#18181B] px-3.5 py-2 text-xs font-semibold whitespace-nowrap text-white transition-colors hover:bg-[#09090B]"
                        >
                            <span>{{ $isEn ? 'Open in Maps' : 'Buka di Peta' }}</span>
                            <x-public.icon name="external-link" :size="13" />
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </section>

    {{-- Centered Primary Contact Block --}}
    <section class="bg-white py-12 md:py-16">
        <div class="mx-auto max-w-[1140px] px-4 text-center md:px-6">
            <h2 class="font-sans text-[28px] font-semibold leading-[1.25] tracking-[-0.02em] text-[#18181B] md:text-[34px]">
                {{ $brandName }}@if ($brandTagline !== '') &mdash; {{ $brandTagline }}@endif
            </h2>

            @if ($email !== '' || ($phone !== '' && $phoneHref !== ''))
                <div class="mt-6 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    @if ($email !== '')
                        <a
                            href="mailto:{{ $email }}"
                            class="inline-flex items-center gap-3 rounded-[10px] bg-[#F8F9FA] px-5 py-3 text-sm font-semibold text-[#18181B] shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all hover:-translate-y-0.5 hover:shadow-md"
                        >
                            <x-public.icon name="mail" :size="18" class="text-[#18181B]" />
                            <span>{{ $email }}</span>
                        </a>
                    @endif

                    @if ($phone !== '' && $phoneHref !== '')
                        <a
                            href="tel:{{ $phoneHref }}"
                            class="inline-flex items-center gap-3 rounded-[10px] bg-[#F8F9FA] px-5 py-3 text-sm font-semibold text-[#18181B] shadow-[0_1px_4px_rgba(0,0,0,0.06)] transition-all hover:-translate-y-0.5 hover:shadow-md"
                        >
                            <x-public.icon name="phone" :size="18" class="text-[#18181B]" />
                            <span>{{ $phone }}</span>
                        </a>
                    @endif
                </div>
            @endif

            <p class="mx-auto mt-5 max-w-[550px] text-sm leading-[1.75] text-[#52525B] md:text-[15px]">
                {{ $isEn
                    ? 'Reach our official service team via email, phone, or WhatsApp for service inquiries, operational coordination, or strategic partnership proposals.'
                    : 'Hubungi tim layanan resmi kami melalui email, telepon, atau WhatsApp untuk pertanyaan layanan, koordinasi operasional, maupun penjajakan kemitraan strategis.' }}
            </p>

            @if ($whatsappUrl !== '')
                <div class="mt-7 flex flex-col items-center justify-center gap-4 sm:flex-row">
                    <div class="flex items-center" aria-hidden="true">
                        <div class="h-[58px] w-[58px] overflow-hidden rounded-full border-[3px] border-white bg-[#0D1C2F] shadow-md">
                            <img src="/images/profile/exec-1.svg" alt="" class="h-full w-full object-cover">
                        </div>
                        <div class="-ml-6 h-[58px] w-[58px] overflow-hidden rounded-full border-[3px] border-white bg-[#0D1C2F] shadow-md">
                            <img src="/images/profile/exec-2.svg" alt="" class="h-full w-full object-cover">
                        </div>
                    </div>

                    <a
                        href="{{ $whatsappUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex min-h-[48px] items-center gap-2 rounded-full bg-[#18181B] px-6 py-3 text-sm font-semibold text-[#E4E4E7] shadow-md transition-colors hover:bg-[#09090B]"
                    >
                        <x-public.icon name="message-circle" :size="18" />
                        <span>{{ $isEn ? 'Contact via WhatsApp' : 'Hubungi via WhatsApp' }}</span>
                    </a>
                </div>
            @endif
        </div>
    </section>

    {{-- Lower 2-Column Flat Block --}}
    <section class="bg-white pt-6 pb-20 md:pt-8 md:pb-24">
        <div class="mx-auto max-w-[880px] px-4 md:px-6">
            <div class="grid grid-cols-1 gap-12 md:grid-cols-2 md:gap-12">
                {{-- Left Column: Our Office --}}
                <div>
                    <h3 class="font-sans text-lg font-semibold text-[#18181B]">
                        {{ $isEn ? 'Our Office' : 'Kantor Kami' }}
                    </h3>
                    <p class="mt-2 text-sm leading-relaxed text-[#52525B]">
                        {{ $isEn
                            ? 'Visit our service office during operating hours or contact us through the official channels below.'
                            : 'Kunjungi kantor layanan kami pada jam operasional atau hubungi kami melalui saluran resmi di bawah ini.' }}
                    </p>

                    <dl class="mt-6 space-y-5 text-sm">
                        <div class="flex items-start gap-3">
                            <x-public.icon name="clock" :size="18" class="mt-0.5 text-[#18181B]" />
                            <div>
                                <dt class="sr-only">{{ __('site.contact.hours_label') }}</dt>
                                <dd class="leading-relaxed text-[#3F3F46]">{{ $hours }}</dd>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <x-public.icon name="map-pin" :size="18" class="mt-0.5 text-[#18181B]" />
                            <div>
                                <dt class="sr-only">{{ __('site.contact.address_label') }}</dt>
                                <dd class="leading-relaxed text-[#3F3F46]">{{ $address }}</dd>
                            </div>
                        </div>

                        @if ($email !== '')
                            <div class="flex items-start gap-3">
                                <x-public.icon name="mail" :size="18" class="mt-0.5 text-[#18181B]" />
                                <div>
                                    <dt class="sr-only">{{ __('site.contact.email_label') }}</dt>
                                    <dd>
                                        <a href="mailto:{{ $email }}" class="font-medium text-[#18181B] underline-offset-4 transition-colors hover:underline">
                                            {{ $email }}
                                        </a>
                                    </dd>
                                </div>
                            </div>
                        @endif
                    </dl>

                    @if ($socialLinks !== [])
                        <div class="mt-8">
                            <h4 class="font-sans text-sm font-semibold text-[#18181B]">
                                {{ $isEn ? 'Follow Us' : 'Ikuti Kami' }}
                            </h4>
                            <div class="mt-3 flex items-center gap-3">
                                @foreach ($socialLinks as $social)
                                    <a
                                        href="{{ $social['url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="{{ $social['label'] }}"
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-[#F4F4F5] text-[#18181B] transition-colors hover:bg-[#18181B] hover:text-white"
                                    >
                                        <x-public.icon :name="$social['icon']" :size="18" />
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Right Column: Flat Livewire Contact Form --}}
                <div>
                    <livewire:public.contact-form />
                </div>
            </div>
        </div>
    </section>
@endcomponent
