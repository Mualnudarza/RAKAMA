@php
    $isEnglish = app()->getLocale() === 'en';
    $hasActiveFilter = $search !== '' || $categorySlug !== '';
    $activeCategoryName = $categorySlug !== ''
        ? $categories->firstWhere('slug', $categorySlug)?->localized('name')
        : null;
    $filteredLabel = $isEnglish ? 'Showing filtered results' : 'Menampilkan hasil filter';
    $viewAllLabel = $isEnglish ? 'View all news' : 'Lihat semua berita';
@endphp

<div>
    @if ($hasActiveFilter)
        <div class="mb-8 flex flex-wrap items-center justify-between gap-3 border-b border-[#E4E4E7] pb-4 text-sm text-[#52525B]">
            <p class="flex flex-wrap items-center gap-1.5">
                <span>{{ $filteredLabel }}</span>
                @if ($activeCategoryName)
                    <span class="font-semibold text-[#18181B]">{{ $activeCategoryName }}</span>
                @endif
                @if ($search !== '')
                    <span class="text-[#71717A]">-</span>
                    <span class="font-semibold text-[#18181B]">{{ $search }}</span>
                @endif
            </p>

            <button
                type="button"
                wire:click="resetFilters"
                class="inline-flex min-h-[36px] items-center gap-1.5 rounded-[6px] px-3 text-sm font-medium text-[#18181B] transition-colors hover:bg-[#F4F4F5] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#18181B]"
            >
                <x-public.icon name="rotate-ccw" :size="14" />
                <span>{{ $viewAllLabel }}</span>
            </button>
        </div>
    @endif

    <div wire:loading.flex class="mb-6 items-center justify-center gap-2 py-3 text-sm text-[#52525B]">
        <span>{{ __('site.common.loading') }}</span>
    </div>

    @if ($posts->isEmpty())
        <div class="rounded-[10px] border border-[#E4E4E7] bg-[#FAFAFA] px-6 py-14 text-center md:px-12">
            <div class="mx-auto mb-4 inline-flex h-12 w-12 items-center justify-center rounded-full bg-white text-[#18181B] shadow-[0_1px_5px_rgba(0,0,0,0.08)]">
                <x-public.icon name="newspaper" :size="22" />
            </div>
            <h2 class="font-sans text-lg font-semibold text-[#18181B]">{{ __('site.blog.empty_title') }}</h2>
            <p class="mx-auto mt-2 max-w-md text-sm text-[#52525B]">{{ __('site.blog.empty_description') }}</p>
            <button
                type="button"
                wire:click="resetFilters"
                class="mt-6 inline-flex min-h-[42px] items-center gap-2 rounded-[6px] bg-[#212529] px-5 py-2 text-sm font-semibold text-[#EFF1F3] transition-colors hover:bg-[#181B1E] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#18181B]"
            >
                <span>{{ $viewAllLabel }}</span>
            </button>
        </div>
    @else
        <div wire:loading.class="opacity-50" class="grid grid-cols-1 items-start gap-6 transition-opacity md:grid-cols-2 md:gap-5 lg:grid-cols-3">
            @foreach ($posts as $post)
                <div
                    wire:key="post-card-{{ $post->id }}"
                    x-data="{
                        shown: true,
                        init() {
                            const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches
                                || document.documentElement.classList.contains('a11y-reduce-motion');
                            if (reduced || !('IntersectionObserver' in window)) {
                                this.shown = true;
                                return;
                            }
                            this.shown = false;
                            const observer = new IntersectionObserver((entries) => {
                                if (entries.some((entry) => entry.isIntersecting)) {
                                    this.shown = true;
                                    observer.disconnect();
                                }
                            }, { threshold: 0.05 });
                            observer.observe(this.$el);
                        }
                    }"
                    :class="shown ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-4'"
                    style="transition-delay: {{ min($loop->index * 40, 240) }}ms"
                    class="transition-all duration-500 ease-out"
                >
                    <x-public.post-card :post="$post" variant="blog" />
                </div>
            @endforeach
        </div>

        @if ($posts->hasPages())
            @php
                $currentPage = $posts->currentPage();
                $lastPage = $posts->lastPage();
                $pages = [];

                if ($lastPage <= 7) {
                    $pages = range(1, $lastPage);
                } else {
                    $pages[] = 1;
                    $start = max(2, $currentPage - 1);
                    $end = min($lastPage - 1, $currentPage + 1);

                    if ($start > 2) {
                        $pages[] = '...';
                    }

                    foreach (range($start, $end) as $num) {
                        $pages[] = $num;
                    }

                    if ($end < $lastPage - 1) {
                        $pages[] = '...';
                    }

                    $pages[] = $lastPage;
                }
            @endphp

            <nav aria-label="{{ __('site.pagination.navigation') }}" class="mt-12 flex items-center justify-center">
                <div class="inline-flex flex-wrap items-center justify-center gap-1.5">
                    <button
                        type="button"
                        wire:click="previousPage"
                        @disabled($posts->onFirstPage())
                        aria-label="{{ __('site.pagination.previous') }}"
                        class="inline-flex h-10 min-w-[40px] items-center justify-center rounded-[6px] bg-transparent px-2.5 text-sm font-medium text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#18181B] disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-transparent disabled:hover:text-[#52525B]"
                    >
                        <x-public.icon name="chevron-left" :size="16" />
                        <span class="sr-only">{{ __('site.pagination.previous') }}</span>
                    </button>

                    @foreach ($pages as $pageItem)
                        @if ($pageItem === '...')
                            <span aria-hidden="true" class="inline-flex h-10 min-w-[32px] items-center justify-center px-1 text-sm font-medium text-[#71717A]">
                                ...
                            </span>
                        @elseif ($pageItem === $currentPage)
                            <button
                                type="button"
                                wire:click="gotoPage({{ $pageItem }})"
                                aria-current="page"
                                class="inline-flex h-10 min-w-[40px] items-center justify-center rounded-[6px] bg-white px-3 text-sm font-semibold text-[#18181B] shadow-[0_1px_5px_rgba(0,0,0,0.15)] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#18181B]"
                            >
                                {{ $pageItem }}
                            </button>
                        @else
                            <button
                                type="button"
                                wire:click="gotoPage({{ $pageItem }})"
                                class="inline-flex h-10 min-w-[40px] items-center justify-center rounded-[6px] bg-transparent px-3 text-sm font-medium text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#18181B]"
                            >
                                {{ $pageItem }}
                            </button>
                        @endif
                    @endforeach

                    <button
                        type="button"
                        wire:click="nextPage"
                        @disabled(! $posts->hasMorePages())
                        aria-label="{{ __('site.pagination.next') }}"
                        class="inline-flex h-10 min-w-[40px] items-center justify-center rounded-[6px] bg-transparent px-2.5 text-sm font-medium text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#18181B] disabled:cursor-not-allowed disabled:opacity-40 disabled:hover:bg-transparent disabled:hover:text-[#52525B]"
                    >
                        <x-public.icon name="chevron-right" :size="16" />
                        <span class="sr-only">{{ __('site.pagination.next') }}</span>
                    </button>
                </div>
            </nav>
        @endif
    @endif
</div>
