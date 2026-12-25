<div>
    {{-- Filter Bar --}}
    <div class="mb-8 space-y-4 rounded-[15px] border border-[#E4E4E7] bg-white p-5 shadow-sm md:p-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-12">
            <div class="relative md:col-span-7">
                <label for="unit-search-input" class="sr-only">{{ __('site.units.search_placeholder') }}</label>
                <span class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-[#71717A]">
                    <x-public.icon name="search" :size="18" />
                </span>
                <input
                    id="unit-search-input"
                    type="search"
                    wire:model.live.debounce.300ms="search"
                    placeholder="{{ __('site.units.search_placeholder') }}"
                    class="min-h-[46px] w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] pr-4 pl-11 text-base text-[#18181B] placeholder-[#71717A] focus:border-[#0389FF] focus:bg-white focus:ring-2 focus:ring-[#0389FF] focus:outline-none"
                >
            </div>

            <div class="md:col-span-5">
                <label for="unit-category-select" class="sr-only">{{ __('site.units.filter_category') }}</label>
                <select
                    id="unit-category-select"
                    wire:model.live="categorySlug"
                    class="min-h-[46px] w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-4 text-base text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:ring-2 focus:ring-[#0389FF] focus:outline-none"
                >
                    <option value="">{{ __('site.units.filter_category') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}">{{ $category->localized('name') }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Entity Type Tabs --}}
        <div class="flex flex-wrap items-center gap-2">
            @php
                $tabs = [
                    '' => __('site.units.filter_all'),
                    'legal_entity' => __('site.units.type_legal_entity'),
                    'non_legal_entity' => __('site.units.type_non_legal_entity'),
                    'special_unit' => __('site.units.type_special_unit'),
                ];
            @endphp
            @foreach ($tabs as $value => $label)
                <button
                    type="button"
                    wire:click="setEntityType('{{ $value }}')"
                    class="inline-flex min-h-[40px] items-center rounded-[20px] px-4 text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-[#0389FF] {{ $entityType === $value ? 'bg-[#212529] text-[#EFF1F3]' : 'border border-[#E4E4E7] bg-[#F4F4F5] text-[#18181B] hover:bg-[#E4E4E7]' }}"
                >
                    {{ $label }}
                </button>
            @endforeach

            @if ($search !== '' || $entityType !== '' || $categorySlug !== '')
                <button
                    type="button"
                    wire:click="resetFilters"
                    class="ml-auto inline-flex min-h-[40px] items-center gap-1.5 rounded-[20px] px-3 text-xs font-semibold text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#18181B]"
                >
                    <x-public.icon name="rotate-ccw" :size="14" />
                    <span>{{ __('site.units.reset_filter') }}</span>
                </button>
            @endif
        </div>
    </div>

    <div wire:loading.flex class="mb-6 items-center justify-center gap-2 py-4 text-sm text-[#52525B]">
        <span>{{ __('site.common.loading') }}</span>
    </div>

    @if ($units->isEmpty())
        <div class="rounded-[15px] border border-[#E4E4E7] bg-white p-12 text-center shadow-sm">
            <div class="mx-auto mb-4 inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#F4F4F5] text-[#0D1C2F]">
                <x-public.icon name="building-2" :size="24" />
            </div>
            <h2 class="text-lg font-semibold text-[#18181B]">{{ __('site.units.empty_title') }}</h2>
            <p class="mt-2 text-sm text-[#52525B]">{{ __('site.units.empty_description') }}</p>
            <button
                type="button"
                wire:click="resetFilters"
                class="mt-5 inline-flex min-h-[44px] items-center gap-2 rounded-[10px] bg-[#212529] px-5 py-2.5 text-sm font-semibold text-[#EFF1F3] hover:bg-[#181B1E]"
            >
                {{ __('site.units.reset_filter') }}
            </button>
        </div>
    @else
        <div wire:loading.class="opacity-50" class="grid grid-cols-1 gap-6 transition-opacity md:grid-cols-2 lg:grid-cols-3">
            @foreach ($units as $unit)
                <div wire:key="unit-card-{{ $unit->id }}">
                    <x-public.unit-card :unit="$unit" />
                </div>
            @endforeach
        </div>
    @endif
</div>
