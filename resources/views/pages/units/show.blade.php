@php
    $typeLabel = match ($unit->entity_type) {
        'legal_entity' => __('site.units.type_legal_entity'),
        'non_legal_entity' => __('site.units.type_non_legal_entity'),
        'special_unit' => __('site.units.type_special_unit'),
        default => $unit->entity_type,
    };
    $typeBadgeClass = match ($unit->entity_type) {
        'legal_entity' => 'bg-[#0D1C2F] text-white border border-white/25',
        'non_legal_entity' => 'bg-[#4ADE80] text-[#18181B]',
        'special_unit' => 'bg-[#FFC220] text-[#18181B]',
        default => 'bg-[#F4F4F5] text-[#18181B]',
    };
    $cover = \App\Services\MediaStorageService::publicUrl($unit->cover_image, '/images/units/unit-cover-1.svg');
    $phoneHref = $unit->phone ? 'tel:'.preg_replace('/[^0-9+]/', '', $unit->phone) : '';
@endphp

@component('layouts.app', [
    'title' => $unit->localized('name'),
    'description' => $unit->localized('summary'),
])
    <section class="relative overflow-hidden bg-[#050E1A] pt-36 pb-16 text-white md:pt-44 md:pb-20">
        <img src="{{ $cover }}" alt="" aria-hidden="true" class="absolute inset-0 h-full w-full object-cover opacity-25">
        <div class="relative z-10 mx-auto max-w-[1140px] px-4 md:px-6">
            <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-xs text-[#DEE9F6]">
                <a href="{{ route('home') }}" wire:navigate class="hover:text-white">{{ __('site.nav.home') }}</a>
                <x-public.icon name="chevron-right" :size="14" />
                <a href="{{ route('units.index') }}" wire:navigate class="hover:text-white">{{ __('site.nav.business_units') }}</a>
                <x-public.icon name="chevron-right" :size="14" />
                <span aria-current="page" class="text-white">{{ $unit->localized('name') }}</span>
            </nav>

            <div class="mb-4 flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center rounded-[20px] px-3.5 py-1 text-xs font-semibold {{ $typeBadgeClass }}">
                    {{ $typeLabel }}
                </span>
                @if ($unit->category)
                    <span class="inline-flex items-center rounded-[20px] bg-white/15 px-3.5 py-1 text-xs font-semibold text-white">
                        {{ $unit->category->localized('name') }}
                    </span>
                @endif
            </div>

            <div class="flex flex-col gap-5 md:flex-row md:items-center">
                @if ($unit->logo_path)
                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-[15px] bg-white p-2.5 shadow-sm">
                        <img src="{{ \App\Services\MediaStorageService::publicUrl($unit->logo_path) }}" alt="{{ $unit->localized('name') }}" class="max-h-full max-w-full object-contain">
                    </div>
                @endif
                <div>
                    <h1 class="font-serif text-[30px] font-semibold leading-[1.15] tracking-[-0.02em] text-white md:text-[42px]">
                        {{ $unit->localized('name') }}
                    </h1>
                    @if ($unit->localized('summary') !== '')
                        <p class="mt-3 max-w-2xl text-base leading-[1.7] text-[#DEE9F6]">
                            {{ $unit->localized('summary') }}
                        </p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section class="bg-white py-12 md:py-16 lg:py-20">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
                <div class="lg:col-span-8">
                    <div class="mb-8 overflow-hidden rounded-[15px] border border-[#E4E4E7] bg-[#F4F4F5] shadow-sm">
                        <img src="{{ $cover }}" alt="{{ $unit->localized('name') }}" class="aspect-video w-full object-cover">
                    </div>

                    <div class="rakama-prose">
                        {!! $sanitizedDescription !!}
                    </div>
                </div>

                <aside class="space-y-6 lg:col-span-4">
                    <div class="rounded-[15px] border border-[#E4E4E7] bg-[#FAFAFA] p-6 shadow-sm">
                        <h2 class="mb-5 text-base font-semibold text-[#18181B]">
                            {{ __('site.units.contact_info') }}
                        </h2>

                        <dl class="space-y-4 text-sm">
                            @if ($unit->email)
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] bg-[#0D1C2F] text-white">
                                        <x-public.icon name="mail" :size="16" />
                                    </span>
                                    <div>
                                        <dt class="text-xs font-semibold text-[#71717A]">{{ __('site.units.email') }}</dt>
                                        <dd><a href="mailto:{{ $unit->email }}" class="font-medium text-[#18181B] hover:text-[#0389FF]">{{ $unit->email }}</a></dd>
                                    </div>
                                </div>
                            @endif

                            @if ($unit->phone)
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] bg-[#0D1C2F] text-white">
                                        <x-public.icon name="phone" :size="16" />
                                    </span>
                                    <div>
                                        <dt class="text-xs font-semibold text-[#71717A]">{{ __('site.units.phone') }}</dt>
                                        <dd><a href="{{ $phoneHref }}" class="font-medium text-[#18181B] hover:text-[#0389FF]">{{ $unit->phone }}</a></dd>
                                    </div>
                                </div>
                            @endif

                            @if ($unit->address)
                                <div class="flex items-start gap-3">
                                    <span class="mt-0.5 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] bg-[#0D1C2F] text-white">
                                        <x-public.icon name="map-pin" :size="16" />
                                    </span>
                                    <div>
                                        <dt class="text-xs font-semibold text-[#71717A]">{{ __('site.units.address') }}</dt>
                                        <dd class="leading-relaxed text-[#3F3F46]">{{ $unit->address }}</dd>
                                    </div>
                                </div>
                            @endif
                        </dl>

                        @if ($unit->external_url && (str_starts_with($unit->external_url, 'https://') || str_starts_with($unit->external_url, 'http://')))
                            <a
                                href="{{ $unit->external_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-6 inline-flex min-h-[46px] w-full items-center justify-center gap-2 rounded-[10px] bg-[#212529] px-5 py-3 text-sm font-semibold text-[#EFF1F3] transition-colors hover:bg-[#181B1E]"
                            >
                                <span>{{ __('site.units.visit_website') }}</span>
                                <x-public.icon name="external-link" :size="16" />
                            </a>
                        @endif

                        <a
                            href="{{ route('contact') }}"
                            wire:navigate
                            class="mt-3 inline-flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[10px] border border-[#D4D4D8] bg-white px-5 py-2.5 text-sm font-semibold text-[#18181B] transition-colors hover:bg-[#F4F4F5]"
                        >
                            <x-public.icon name="send" :size="15" />
                            <span>{{ __('site.nav.contact') }}</span>
                        </a>
                    </div>

                    <a
                        href="{{ route('units.index') }}"
                        wire:navigate
                        class="inline-flex min-h-[42px] items-center gap-2 text-sm font-semibold text-[#0D1C2F] hover:text-[#0389FF]"
                    >
                        <x-public.icon name="arrow-left" :size="16" />
                        <span>{{ __('site.home.view_all_units') }}</span>
                    </a>
                </aside>
            </div>

            @if ($relatedUnits->isNotEmpty())
                <div class="mt-16 border-t border-[#E4E4E7] pt-12">
                    <h2 class="mb-8 font-serif text-2xl font-semibold text-[#18181B] md:text-3xl">
                        {{ __('site.units.related_units') }}
                    </h2>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($relatedUnits as $related)
                            <x-public.unit-card :unit="$related" />
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endcomponent
