<div
    x-show="searchOpen"
    x-cloak
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0"
    x-transition:enter-end="opacity-100"
    x-transition:leave="transition ease-in duration-150"
    x-transition:leave-start="opacity-100"
    x-transition:leave-end="opacity-0"
    role="dialog"
    aria-modal="true"
    aria-label="{{ __('site.header.search_label') }}"
    class="fixed inset-0 z-50 flex items-start justify-center bg-black/60 px-4 pt-16 pb-8 backdrop-blur-xs md:pt-24"
    @click.self="searchOpen = false"
>
    <div
        x-show="searchOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        class="w-full max-w-[640px] overflow-hidden rounded-[15px] border border-[#E4E4E7] bg-white shadow-[0px_0.25rem_0.5rem_0px_rgba(0,0,0,0.05),0px_1.5rem_2.2rem_0px_rgba(0,0,0,0.1)]"
    >
        <form action="{{ route('search') }}" method="GET" class="flex items-center gap-3 border-b border-[#E4E4E7] px-4 py-3">
            <x-public.icon name="search" :size="20" class="text-[#71717A]" />
            <label for="global-search-input" class="sr-only">{{ __('site.header.search_label') }}</label>
            <input
                id="global-search-input"
                type="search"
                name="q"
                wire:model.live.debounce.300ms="query"
                placeholder="{{ __('site.header.search_placeholder') }}"
                autocomplete="off"
                class="min-h-[44px] w-full bg-transparent text-base text-[#18181B] placeholder-[#71717A] focus:outline-none"
            >
            @if ($trimmed !== '')
                <button
                    type="button"
                    wire:click="clear"
                    class="inline-flex h-9 items-center rounded-[10px] px-2.5 text-xs font-semibold text-[#52525B] hover:bg-[#F4F4F5] hover:text-[#18181B]"
                >
                    {{ __('site.common.reset') }}
                </button>
            @endif
            <button
                type="button"
                @click="searchOpen = false"
                aria-label="{{ __('site.common.close') }}"
                class="inline-flex h-[44px] w-[44px] shrink-0 items-center justify-center rounded-[10px] text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B]"
            >
                <x-public.icon name="x" :size="20" />
            </button>
        </form>

        <div class="max-h-[60vh] overflow-y-auto p-4">
            <div wire:loading.flex class="items-center justify-center gap-2 py-8 text-sm text-[#52525B]">
                <span>{{ __('site.common.loading') }}</span>
            </div>

            <div wire:loading.remove>
                @if ($rateLimited)
                    <div class="rounded-[10px] bg-[#FF6C5F] px-4 py-3 text-sm font-medium text-[#18181B]">
                        {{ __('site.errors.429_message') }}
                    </div>
                @elseif (mb_strlen($trimmed) < 2)
                    <div class="py-8 text-center">
                        <p class="text-sm font-semibold text-[#18181B]">{{ __('site.search.prompt_title') }}</p>
                        <p class="mt-1 text-xs text-[#52525B]">{{ __('site.search.prompt_description') }}</p>
                    </div>
                @elseif (! $hasResults)
                    <div class="py-8 text-center">
                        <p class="text-sm font-semibold text-[#18181B]">{{ __('site.search.empty_title') }}</p>
                        <p class="mt-1 text-xs text-[#52525B]">{{ __('site.search.empty_description') }}</p>
                    </div>
                @else
                    <div class="space-y-5">
                        @if ($units->isNotEmpty())
                            <div>
                                <h3 class="mb-2 px-2 text-xs font-semibold tracking-wide text-[#71717A] uppercase">
                                    {{ __('site.search.section_units') }}
                                </h3>
                                <ul class="space-y-1">
                                    @foreach ($units as $unit)
                                        <li wire:key="search-unit-{{ $unit->id }}">
                                            <a
                                                href="{{ route('units.show', $unit->slug) }}"
                                                wire:navigate
                                                @click="searchOpen = false"
                                                class="flex items-center justify-between gap-3 rounded-[10px] px-3 py-2.5 text-sm transition-colors hover:bg-[#F4F4F5]"
                                            >
                                                <div class="min-w-0">
                                                    <p class="truncate font-semibold text-[#18181B]">{{ $unit->localized('name') }}</p>
                                                    <p class="truncate text-xs text-[#52525B]">{{ $unit->localized('summary') }}</p>
                                                </div>
                                                <x-public.icon name="arrow-right" :size="15" class="text-[#71717A]" />
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if ($posts->isNotEmpty())
                            <div>
                                <h3 class="mb-2 px-2 text-xs font-semibold tracking-wide text-[#71717A] uppercase">
                                    {{ __('site.search.section_posts') }}
                                </h3>
                                <ul class="space-y-1">
                                    @foreach ($posts as $post)
                                        <li wire:key="search-post-{{ $post->id }}">
                                            <a
                                                href="{{ route('blog.show', $post->slug) }}"
                                                wire:navigate
                                                @click="searchOpen = false"
                                                class="flex items-center justify-between gap-3 rounded-[10px] px-3 py-2.5 text-sm transition-colors hover:bg-[#F4F4F5]"
                                            >
                                                <div class="min-w-0">
                                                    <p class="truncate font-semibold text-[#18181B]">{{ $post->localized('title') }}</p>
                                                    <p class="truncate text-xs text-[#52525B]">{{ $post->localized('excerpt') }}</p>
                                                </div>
                                                <x-public.icon name="arrow-right" :size="15" class="text-[#71717A]" />
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if ($pages->isNotEmpty())
                            <div>
                                <h3 class="mb-2 px-2 text-xs font-semibold tracking-wide text-[#71717A] uppercase">
                                    {{ __('site.search.section_pages') }}
                                </h3>
                                <ul class="space-y-1">
                                    @foreach ($pages as $pageItem)
                                        <li wire:key="search-page-{{ $pageItem->id }}">
                                            <a
                                                href="{{ url('/'.$pageItem->slug) }}"
                                                wire:navigate
                                                @click="searchOpen = false"
                                                class="flex items-center justify-between gap-3 rounded-[10px] px-3 py-2.5 text-sm transition-colors hover:bg-[#F4F4F5]"
                                            >
                                                <div class="min-w-0">
                                                    <p class="truncate font-semibold text-[#18181B]">{{ $pageItem->localized('title') }}</p>
                                                </div>
                                                <x-public.icon name="arrow-right" :size="15" class="text-[#71717A]" />
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="border-t border-[#E4E4E7] pt-3 text-center">
                            <a
                                href="{{ route('search', ['q' => $trimmed]) }}"
                                wire:navigate
                                @click="searchOpen = false"
                                class="inline-flex min-h-[40px] items-center gap-1.5 rounded-[10px] px-4 text-xs font-semibold text-[#0D1C2F] hover:bg-[#F4F4F5]"
                            >
                                <span>{{ __('site.search.submit') }}: "{{ $trimmed }}"</span>
                                <x-public.icon name="arrow-right" :size="14" />
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
