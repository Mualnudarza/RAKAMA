<div class="space-y-6">
    {{-- KPI Cards Row --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-[10px] border border-[#E4E4E7] bg-white p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-[#71717A]">{{ __('site.admin.analytics_7d') }}</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#F4F4F5] text-[#0D1C2F]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-semibold text-[#18181B]">{{ number_format($summary['views_7d']) }}</p>
            <p class="mt-1 text-xs text-[#71717A]">
                {{ __('site.admin.unique_7d') }}: <span class="font-semibold text-[#18181B]">{{ number_format($summary['unique_7d']) }}</span>
            </p>
        </div>

        <div class="rounded-[10px] border border-[#E4E4E7] bg-white p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-[#71717A]">{{ __('site.admin.analytics_30d') }}</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#F4F4F5] text-[#0D1C2F]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-semibold text-[#18181B]">{{ number_format($summary['views_30d']) }}</p>
            <p class="mt-1 text-xs text-[#71717A]">
                {{ __('site.admin.unique_30d') }}: <span class="font-semibold text-[#18181B]">{{ number_format($summary['unique_30d']) }}</span>
            </p>
        </div>

        <div class="rounded-[10px] border border-[#E4E4E7] bg-white p-5">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-[#71717A]">{{ __('site.admin.active_units') }}</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#F4F4F5] text-[#0D1C2F]">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-semibold text-[#18181B]">{{ number_format($totalUnits) }}</p>
            <p class="mt-1 text-xs text-[#71717A]">
                {{ __('site.admin.published_posts') }}: <span class="font-semibold text-[#18181B]">{{ number_format($totalPosts) }}</span>
            </p>
        </div>

        <a
            href="{{ route('admin.messages.index') }}"
            wire:navigate
            class="block rounded-[10px] border border-[#E4E4E7] bg-white p-5 transition-colors hover:border-[#0389FF]"
        >
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-[#71717A]">{{ __('site.admin.unread_messages') }}</p>
                <span class="flex h-9 w-9 items-center justify-center rounded-[10px] {{ $unreadCount > 0 ? 'bg-[#FFC220] text-[#18181B]' : 'bg-[#F4F4F5] text-[#0D1C2F]' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </span>
            </div>
            <p class="mt-3 text-3xl font-semibold text-[#18181B]">{{ number_format($unreadCount) }}</p>
            <p class="mt-1 text-xs text-[#71717A]">Total tayangan tercatat: {{ number_format($summary['total_views']) }}</p>
        </a>
    </div>

    {{-- Daily Trend Bar Chart (Pure CSS/Tailwind, Zero Heavy Library) --}}
    <div class="rounded-[10px] border border-[#E4E4E7] bg-white p-5 sm:p-6">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-[#18181B]">{{ __('site.admin.daily_trend') }}</h2>
                <p class="mt-0.5 text-xs text-[#71717A]">
                    Statistik kunjungan non-bot teragregasi per hari (hash SHA-256 tanpa IP mentah).
                </p>
            </div>

            <div class="inline-flex rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] p-1">
                <button
                    type="button"
                    wire:click="setTrendDays(14)"
                    class="rounded-[8px] px-3 py-1.5 text-xs font-semibold transition-colors {{ $trendDays === 14 ? 'bg-[#212529] text-[#EFF1F3]' : 'text-[#52525B] hover:text-[#18181B]' }}"
                >
                    14 Hari
                </button>
                <button
                    type="button"
                    wire:click="setTrendDays(30)"
                    class="rounded-[8px] px-3 py-1.5 text-xs font-semibold transition-colors {{ $trendDays === 30 ? 'bg-[#212529] text-[#EFF1F3]' : 'text-[#52525B] hover:text-[#18181B]' }}"
                >
                    30 Hari
                </button>
            </div>
        </div>

        <div class="overflow-x-auto pb-2" x-data="{ activeBar: null }">
            <div class="flex h-52 min-w-[540px] items-end gap-1.5 border-b border-[#E4E4E7] pt-6">
                @foreach ($summary['daily_trend'] as $index => $point)
                    @php
                        $pct = $maxViews > 0 ? round(($point['views'] / $maxViews) * 100, 1) : 0;
                        $heightPx = $point['views'] > 0 ? max(4, (int) round(($point['views'] / $maxViews) * 168)) : 2;
                        $shortDate = \Carbon\Carbon::parse($point['date'])->format('d/m');
                    @endphp
                    <div
                        wire:key="trend-{{ $point['date'] }}"
                        class="group relative flex flex-1 flex-col items-center justify-end h-full"
                        @mouseenter="activeBar = {{ $index }}"
                        @mouseleave="activeBar = null"
                    >
                        <div
                            x-show="activeBar === {{ $index }}"
                            x-cloak
                            class="pointer-events-none absolute -top-12 left-1/2 z-10 -translate-x-1/2 whitespace-nowrap rounded-[8px] bg-[#0D1C2F] px-2.5 py-1.5 text-[11px] font-medium text-white shadow-md"
                        >
                            <div>{{ $shortDate }}: {{ number_format($point['views']) }} tayangan</div>
                            <div class="text-[#DEE9F6]/80">{{ number_format($point['unique_visitors']) }} unik</div>
                        </div>

                        <div
                            class="w-full rounded-t-[4px] transition-colors {{ $point['views'] > 0 ? 'bg-[#0D1C2F] group-hover:bg-[#0389FF]' : 'bg-[#E4E4E7]' }}"
                            style="height: {{ $heightPx }}px"
                            title="{{ $point['date'] }} — {{ $point['views'] }} tayangan ({{ $point['unique_visitors'] }} unik)"
                        ></div>
                    </div>
                @endforeach
            </div>

            <div class="mt-2 flex min-w-[540px] justify-between text-[11px] text-[#71717A]">
                <span>{{ \Carbon\Carbon::parse($summary['daily_trend'][0]['date'])->format('d M Y') }}</span>
                <span>{{ \Carbon\Carbon::parse($summary['daily_trend'][count($summary['daily_trend']) - 1]['date'])->format('d M Y') }}</span>
            </div>
        </div>
    </div>

    {{-- Bottom Grid: Top 10 Pages + Unread Messages --}}
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        {{-- Top 10 Pages --}}
        <div class="rounded-[10px] border border-[#E4E4E7] bg-white lg:col-span-2">
            <div class="border-b border-[#E4E4E7] px-5 py-4">
                <h2 class="text-base font-semibold text-[#18181B]">{{ __('site.admin.top_pages') }} ({{ $trendDays }} Hari)</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#FAFAFA] text-xs uppercase tracking-wider text-[#71717A]">
                        <tr>
                            <th class="px-5 py-3 font-semibold">#</th>
                            <th class="px-5 py-3 font-semibold">Path URL</th>
                            <th class="px-5 py-3 text-right font-semibold">Tayangan</th>
                            <th class="px-5 py-3 text-right font-semibold">Unik</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E4E4E7]">
                        @forelse ($summary['top_pages'] as $idx => $pageRow)
                            <tr wire:key="top-page-{{ $idx }}" class="hover:bg-[#FAFAFA]">
                                <td class="px-5 py-3 text-[#71717A]">{{ $idx + 1 }}</td>
                                <td class="px-5 py-3 font-medium text-[#18181B]">
                                    <span class="break-all">{{ $pageRow['path'] }}</span>
                                </td>
                                <td class="px-5 py-3 text-right font-semibold text-[#18181B]">{{ number_format($pageRow['views']) }}</td>
                                <td class="px-5 py-3 text-right text-[#52525B]">{{ number_format($pageRow['unique_visitors']) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-sm text-[#71717A]">
                                    {{ __('site.admin.no_records') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Unread Messages --}}
        <div class="rounded-[10px] border border-[#E4E4E7] bg-white">
            <div class="flex items-center justify-between border-b border-[#E4E4E7] px-5 py-4">
                <h2 class="text-base font-semibold text-[#18181B]">{{ __('site.admin.recent_messages') }}</h2>
                <a href="{{ route('admin.messages.index') }}" wire:navigate class="text-xs font-semibold text-[#0D1C2F] hover:underline">
                    {{ __('site.common.view') }}
                </a>
            </div>

            <div class="divide-y divide-[#E4E4E7]">
                @forelse ($recentUnreadMessages as $msg)
                    <a
                        wire:key="unread-msg-{{ $msg->id }}"
                        href="{{ route('admin.messages.index') }}"
                        wire:navigate
                        class="block px-5 py-3.5 transition-colors hover:bg-[#FAFAFA]"
                    >
                        <div class="flex items-start justify-between gap-2">
                            <p class="truncate text-sm font-semibold text-[#18181B]">{{ $msg->subject }}</p>
                            <span class="shrink-0 rounded-full bg-[#FFC220] px-2 py-0.5 text-[10px] font-semibold text-[#18181B]">
                                {{ __('site.common.unread') }}
                            </span>
                        </div>
                        <p class="mt-1 truncate text-xs text-[#52525B]">{{ $msg->name }} — {{ $msg->email }}</p>
                        <p class="mt-0.5 text-[11px] text-[#71717A]">{{ $msg->created_at?->diffForHumans() }}</p>
                    </a>
                @empty
                    <div class="px-5 py-10 text-center text-sm text-[#71717A]">
                        {{ __('site.admin.no_messages') }}
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
