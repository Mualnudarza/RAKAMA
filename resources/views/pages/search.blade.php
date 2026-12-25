@component('layouts.app', [
    'title' => __('site.search.title'),
    'description' => __('site.search.subtitle'),
])
    <section class="bg-[#0D1C2F] pt-36 pb-14 text-white md:pt-44 md:pb-16">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            <h1 class="font-serif text-[30px] font-semibold leading-[1.15] tracking-[-0.02em] text-white md:text-[42px]">
                {{ __('site.search.title') }}
            </h1>
            <p class="mt-3 max-w-2xl text-base text-[#DEE9F6]">
                {{ __('site.search.subtitle') }}
            </p>

            <form action="{{ route('search') }}" method="GET" class="mt-7 flex max-w-2xl flex-col gap-3 sm:flex-row">
                <label for="page-search-input" class="sr-only">{{ __('site.header.search_label') }}</label>
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-[#71717A]">
                        <x-public.icon name="search" :size="18" />
                    </span>
                    <input
                        id="page-search-input"
                        type="search"
                        name="q"
                        value="{{ $query }}"
                        placeholder="{{ __('site.search.placeholder') }}"
                        class="min-h-[48px] w-full rounded-[10px] border border-[#E4E4E7] bg-white pr-4 pl-11 text-base text-[#18181B] placeholder-[#71717A] focus:border-[#0389FF] focus:ring-2 focus:ring-[#0389FF] focus:outline-none"
                    >
                </div>
                <button
                    type="submit"
                    class="inline-flex min-h-[48px] shrink-0 items-center justify-center gap-2 rounded-[10px] bg-[#FFC220] px-6 text-sm font-semibold text-[#18181B] transition-opacity hover:opacity-90"
                >
                    <x-public.icon name="search" :size="16" />
                    <span>{{ __('site.search.submit') }}</span>
                </button>
            </form>
        </div>
    </section>

    <section class="bg-[#FAFAFA] py-12 md:py-16 lg:py-20">
        <div class="mx-auto max-w-[1140px] px-4 md:px-6">
            @if (mb_strlen($query) < 2)
                <div class="rounded-[15px] border border-[#E4E4E7] bg-white p-12 text-center shadow-sm">
                    <div class="mx-auto mb-4 inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#F4F4F5] text-[#0D1C2F]">
                        <x-public.icon name="search" :size="24" />
                    </div>
                    <h2 class="text-lg font-semibold text-[#18181B]">{{ __('site.search.prompt_title') }}</h2>
                    <p class="mt-2 text-sm text-[#52525B]">{{ __('site.search.prompt_description') }}</p>
                </div>
            @elseif ($totalFound === 0)
                <div class="rounded-[15px] border border-[#E4E4E7] bg-white p-12 text-center shadow-sm">
                    <div class="mx-auto mb-4 inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#F4F4F5] text-[#0D1C2F]">
                        <x-public.icon name="alert-circle" :size="24" />
                    </div>
                    <h2 class="text-lg font-semibold text-[#18181B]">{{ __('site.search.empty_title') }}</h2>
                    <p class="mt-2 text-sm text-[#52525B]">{{ __('site.search.empty_description') }}</p>
                </div>
            @else
                <div class="mb-8 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-xl font-semibold text-[#18181B]">
                        {{ __('site.search.results_for', ['query' => $query]) }}
                    </h2>
                    <span class="rounded-[20px] bg-[#0DD3FF] px-3.5 py-1 text-xs font-semibold text-[#18181B]">
                        {{ __('site.search.total_found', ['count' => $totalFound]) }}
                    </span>
                </div>

                @if ($posts->isNotEmpty())
                    <div class="mb-12">
                        <h3 class="mb-5 text-lg font-semibold text-[#18181B]">{{ __('site.search.section_posts') }} ({{ $posts->count() }})</h3>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                            @foreach ($posts as $post)
                                <x-public.post-card :post="$post" />
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($units->isNotEmpty())
                    <div class="mb-12">
                        <h3 class="mb-5 text-lg font-semibold text-[#18181B]">{{ __('site.search.section_units') }} ({{ $units->count() }})</h3>
                        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                            @foreach ($units as $unit)
                                <x-public.unit-card :unit="$unit" />
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($pages->isNotEmpty())
                    <div>
                        <h3 class="mb-5 text-lg font-semibold text-[#18181B]">{{ __('site.search.section_pages') }} ({{ $pages->count() }})</h3>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            @foreach ($pages as $pageItem)
                                <a
                                    href="{{ url('/'.$pageItem->slug) }}"
                                    wire:navigate
                                    class="flex flex-col rounded-[10px] border border-[#E4E4E7] bg-white p-5 shadow-sm transition-all hover:-translate-y-0.5 hover:border-[#0389FF]"
                                >
                                    <span class="text-base font-semibold text-[#18181B]">{{ $pageItem->localized('title') }}</span>
                                    @if ($pageItem->localized('excerpt') !== '')
                                        <span class="mt-1.5 text-sm text-[#52525B]">{{ $pageItem->localized('excerpt') }}</span>
                                    @endif
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            @endif
        </div>
    </section>
@endcomponent
