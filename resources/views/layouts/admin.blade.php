<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ isset($title) ? $title.' — ' : '' }}{{ __('site.admin.panel_title') }}</title>

    {{ Vite::fonts() }}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-[#F4F4F5] font-sans text-[#52525B] antialiased">
@php
    $unreadCount = \App\Models\ContactMessage::query()->unread()->count();
    $currentUser = auth()->user();
    $brandName = $siteSettings->get('brand_name', 'RAKAMA');

    $navGroups = [
        [
            'label' => __('site.admin.group_overview'),
            'items' => [
                [
                    'label' => __('site.admin.dashboard'),
                    'route' => 'admin.dashboard',
                    'active' => request()->routeIs('admin.dashboard'),
                    'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
                ],
            ],
        ],
        [
            'label' => __('site.admin.group_dynamic_content'),
            'items' => [
                [
                    'label' => __('site.admin.posts'),
                    'route' => 'admin.posts.index',
                    'active' => request()->routeIs('admin.posts.*'),
                    'icon' => 'M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z',
                ],
                [
                    'label' => __('site.admin.categories'),
                    'route' => 'admin.categories.index',
                    'active' => request()->routeIs('admin.categories.*'),
                    'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
                ],
                [
                    'label' => __('site.admin.hero_slides'),
                    'route' => 'admin.hero-slides.index',
                    'active' => request()->routeIs('admin.hero-slides.*'),
                    'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
                ],
                [
                    'label' => __('site.admin.business_units'),
                    'route' => 'admin.business-units.index',
                    'active' => request()->routeIs('admin.business-units.*'),
                    'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4',
                ],
                [
                    'label' => __('site.admin.partners'),
                    'route' => 'admin.partners.index',
                    'active' => request()->routeIs('admin.partners.*'),
                    'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
                ],
                [
                    'label' => __('site.admin.metrics'),
                    'route' => 'admin.metrics.index',
                    'active' => request()->routeIs('admin.metrics.*'),
                    'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                ],
            ],
        ],
        [
            'label' => __('site.admin.group_governance_assets'),
            'items' => [
                [
                    'label' => __('site.admin.governance'),
                    'route' => 'admin.governance.index',
                    'active' => request()->routeIs('admin.governance.*'),
                    'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                ],
                [
                    'label' => __('site.admin.facilities'),
                    'route' => 'admin.facilities.index',
                    'active' => request()->routeIs('admin.facilities.*'),
                    'icon' => 'M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z',
                ],
                [
                    'label' => 'Tim Eksekutif',
                    'route' => 'admin.executives.index',
                    'active' => request()->routeIs('admin.executives.*'),
                    'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z',
                ],
                [
                    'label' => 'Timeline Profil',
                    'route' => 'admin.milestones.index',
                    'active' => request()->routeIs('admin.milestones.*'),
                    'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
                ],
                [
                    'label' => __('site.admin.pages'),
                    'route' => 'admin.pages.index',
                    'active' => request()->routeIs('admin.pages.*'),
                    'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                ],
            ],
        ],
        [
            'label' => __('site.admin.group_interaction_system'),
            'items' => [
                [
                    'label' => __('site.admin.messages'),
                    'route' => 'admin.messages.index',
                    'active' => request()->routeIs('admin.messages.*'),
                    'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
                    'badge' => true,
                ],
            ],
        ],
    ];
@endphp

<div
    x-data="{
        sidebarOpen: false,
        unreadBadge: {{ $unreadCount }},
        toast: { show: false, message: '', type: 'success' },
        toastTimer: null,
        showToast(message, type = 'success') {
            this.toast = { show: true, message, type };
            if (this.toastTimer) clearTimeout(this.toastTimer);
            this.toastTimer = setTimeout(() => { this.toast.show = false; }, 4000);
        }
    }"
    x-on:notify.window="showToast($event.detail.message, $event.detail.type || 'success')"
    x-on:unread-count-updated.window="unreadBadge = $event.detail.count"
    x-init="
        @if (session('status'))
            showToast(@js(session('status')), 'success');
        @endif
        @if (session('error'))
            showToast(@js(session('error')), 'error');
        @endif
    "
    class="min-h-screen flex bg-[#F4F4F5]"
>
    {{-- Mobile Backdrop --}}
    <div
        x-show="sidebarOpen"
        x-cloak
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-[#050E1A]/60 lg:hidden"
        aria-hidden="true"
    ></div>

    {{-- Sidebar --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 z-50 flex w-64 flex-col bg-[#0D1C2F] text-[#DEE9F6] transition-transform duration-200 ease-out lg:static lg:inset-auto lg:shrink-0"
        aria-label="{{ __('site.admin.panel_title') }}"
    >
        {{-- Brand Header --}}
        <div class="flex h-16 items-center justify-between border-b border-white/10 px-5">
            <a href="{{ route('admin.dashboard') }}" wire:navigate class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#0389FF] text-sm font-bold text-[#18181B]">
                    {{ strtoupper(substr($brandName, 0, 1)) }}
                </span>
                <div class="leading-tight">
                    <span class="block text-sm font-semibold tracking-wide text-white">{{ $brandName }}</span>
                    <span class="block text-[11px] text-[#DEE9F6]/80">Admin CMS</span>
                </div>
            </a>

            <button
                type="button"
                @click="sidebarOpen = false"
                class="rounded-[10px] p-1.5 text-[#DEE9F6] hover:bg-[#102136] lg:hidden"
                aria-label="{{ __('site.header.close_menu') }}"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
            @foreach ($navGroups as $group)
                <div class="space-y-1">
                    <p class="px-3.5 pb-1 text-[10px] font-semibold uppercase tracking-[0.08em] text-[#DEE9F6]/50">
                        {{ $group['label'] }}
                    </p>
                    @foreach ($group['items'] as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            wire:navigate
                            @click="sidebarOpen = false"
                            class="flex items-center justify-between rounded-[10px] px-3.5 py-2 text-sm font-medium transition-colors {{ $item['active'] ? 'bg-[#0389FF] text-[#18181B] font-semibold' : 'text-[#DEE9F6] hover:bg-[#102136] hover:text-white' }}"
                        >
                            <span class="flex items-center gap-3 min-w-0">
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="{{ $item['icon'] }}" />
                                </svg>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </span>

                            @if (! empty($item['badge']))
                                <span
                                    x-show="unreadBadge > 0"
                                    x-text="unreadBadge"
                                    class="inline-flex min-w-[1.25rem] items-center justify-center rounded-full bg-[#FFC220] px-1.5 py-0.5 text-[11px] font-semibold text-[#18181B]"
                                ></span>
                            @endif
                        </a>
                    @endforeach

                    @if ($group['label'] === __('site.admin.group_interaction_system'))
                        @can('manage-settings')
                            <a
                                href="{{ route('admin.settings.index') }}"
                                wire:navigate
                                @click="sidebarOpen = false"
                                class="flex items-center gap-3 rounded-[10px] px-3.5 py-2 text-sm font-medium transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-[#0389FF] text-[#18181B] font-semibold' : 'text-[#DEE9F6] hover:bg-[#102136] hover:text-white' }}"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <span class="truncate">{{ __('site.admin.settings') }}</span>
                            </a>
                        @endcan
                        @can('manage-users')
                            <a
                                href="{{ route('admin.users.index') }}"
                                wire:navigate
                                @click="sidebarOpen = false"
                                class="flex items-center gap-3 rounded-[10px] px-3.5 py-2 text-sm font-medium transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-[#0389FF] text-[#18181B] font-semibold' : 'text-[#DEE9F6] hover:bg-[#102136] hover:text-white' }}"
                            >
                                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                                <span class="truncate">{{ __('site.admin.users') }}</span>
                            </a>
                        @endcan
                    @endif
                </div>
            @endforeach
        </nav>

        {{-- Footer Actions --}}
        <div class="border-t border-white/10 p-3 space-y-2">
            <a
                href="{{ url('/') }}"
                target="_blank"
                rel="noopener noreferrer"
                class="flex items-center gap-3 rounded-[10px] px-3.5 py-2 text-sm text-[#DEE9F6] transition-colors hover:bg-[#102136] hover:text-white"
            >
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
                <span>{{ __('site.admin.view_site') }}</span>
            </a>

            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button
                    type="submit"
                    class="flex w-full items-center gap-3 rounded-[10px] px-3.5 py-2 text-sm text-[#DEE9F6] transition-colors hover:bg-[#102136] hover:text-white"
                >
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>{{ __('site.auth.logout') }}</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Workspace --}}
    <div class="flex min-w-0 flex-1 flex-col">
        {{-- Top Bar --}}
        <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-[#E4E4E7] bg-white px-4 sm:px-6">
            <div class="flex items-center gap-3 min-w-0">
                <button
                    type="button"
                    @click="sidebarOpen = true"
                    class="rounded-[10px] border border-[#E4E4E7] p-2 text-[#18181B] hover:bg-[#F4F4F5] lg:hidden"
                    aria-label="{{ __('site.header.open_menu') }}"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <h1 class="truncate text-lg font-semibold text-[#18181B]">
                    {{ $title ?? __('site.admin.dashboard') }}
                </h1>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <div class="hidden text-right sm:block">
                    <p class="text-sm font-semibold text-[#18181B] leading-tight">{{ $currentUser?->name }}</p>
                    <p class="text-xs text-[#71717A]">
                        {{ $currentUser?->isAdmin() ? __('site.admin.role_admin') : __('site.admin.role_editor') }}
                    </p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#0D1C2F] text-xs font-semibold text-[#DEE9F6]">
                    {{ strtoupper(substr((string) ($currentUser?->name ?? 'A'), 0, 1)) }}
                </span>
            </div>
        </header>

        {{-- Content Area --}}
        <main class="flex-1 p-4 sm:p-6">
            <div class="mx-auto max-w-7xl">
                {{ $slot }}
            </div>
        </main>
    </div>

    {{-- Toast Notification --}}
    <div
        x-show="toast.show"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        role="status"
        aria-live="polite"
        class="fixed bottom-5 right-5 z-[60] max-w-sm rounded-[10px] border border-[#E4E4E7] px-4 py-3 text-sm font-medium shadow-[0px_0.25rem_0.5rem_0px_rgba(0,0,0,0.05),0px_1.5rem_2.2rem_0px_rgba(0,0,0,0.1)]"
        :class="toast.type === 'error' ? 'bg-[#FF6C5F] text-[#18181B]' : 'bg-[#4ADE80] text-[#18181B]'"
    >
        <div class="flex items-center justify-between gap-3">
            <span x-text="toast.message"></span>
            <button type="button" @click="toast.show = false" class="rounded p-0.5 hover:bg-black/10" aria-label="{{ __('site.common.close') }}">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
</div>

@livewireScripts
</body>
</html>
