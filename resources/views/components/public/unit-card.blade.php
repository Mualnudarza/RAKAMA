@props(['unit'])

@php
    $typeLabel = match ($unit->entity_type) {
        'legal_entity' => __('site.units.type_legal_entity'),
        'non_legal_entity' => __('site.units.type_non_legal_entity'),
        'special_unit' => __('site.units.type_special_unit'),
        default => $unit->entity_type,
    };
    $typeBadgeClass = match ($unit->entity_type) {
        'legal_entity' => 'bg-[#0D1C2F] text-white',
        'non_legal_entity' => 'bg-[#4ADE80] text-[#18181B]',
        'special_unit' => 'bg-[#FFC220] text-[#18181B]',
        default => 'bg-[#F4F4F5] text-[#18181B]',
    };
    $cover = \App\Services\MediaStorageService::publicUrl($unit->cover_image, '/images/units/unit-cover-1.svg');
@endphp

<article {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-[5px] border border-[#E4E4E7] bg-white shadow-[0px_0.125rem_0.375rem_0px_rgba(0,0,0,0.05),0px_0.5rem_1.2rem_0px_rgba(0,0,0,0.1)] transition-all duration-400 hover:-translate-y-1']) }}>
    <a href="{{ route('units.show', $unit->slug) }}" wire:navigate class="relative block aspect-video w-full overflow-hidden bg-[#050E1A]">
        <img
            src="{{ $cover }}"
            alt="{{ $unit->localized('name') }}"
            loading="lazy"
            class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
        >
    </a>

    <div class="flex flex-1 flex-col p-6">
        <div class="mb-3 flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center rounded-[20px] px-3 py-1 text-xs font-semibold {{ $typeBadgeClass }}">
                {{ $typeLabel }}
            </span>
            @if ($unit->category)
                <span class="inline-flex items-center rounded-[20px] bg-[#F4F4F5] border border-[#E4E4E7] px-2.5 py-1 text-xs font-semibold text-[#3F3F46]">
                    {{ $unit->category->localized('name') }}
                </span>
            @endif
        </div>

        <h3 class="text-lg font-semibold leading-[1.35] text-[#18181B]">
            <a href="{{ route('units.show', $unit->slug) }}" wire:navigate class="transition-colors hover:text-[#0D1C2F] hover:underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0389FF]">
                {{ $unit->localized('name') }}
            </a>
        </h3>

        @if ($unit->localized('summary') !== '')
            <p class="mt-2.5 line-clamp-3 flex-1 text-sm leading-[1.6] text-[#52525B]">
                {{ $unit->localized('summary') }}
            </p>
        @endif

        <div class="mt-5 pt-4 border-t border-[#E4E4E7]">
            <a
                href="{{ route('units.show', $unit->slug) }}"
                wire:navigate
                class="inline-flex min-h-[36px] items-center gap-1.5 text-sm font-semibold text-[#0D1C2F] transition-colors hover:text-[#0389FF]"
            >
                <span>{{ __('site.units.view_detail') }}</span>
                <x-public.icon name="arrow-right" :size="15" />
            </a>
        </div>
    </div>
</article>
