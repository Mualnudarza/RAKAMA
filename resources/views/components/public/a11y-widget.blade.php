<div
    x-data="{
        open: false,
        scale: 100,
        highContrast: false,
        grayscale: false,
        underlineLinks: false,
        reduceMotion: false,
        init() {
            try {
                const raw = localStorage.getItem('rakama_a11y');
                if (raw) {
                    const saved = JSON.parse(raw);
                    this.scale = [100, 112, 125, 138].includes(Number(saved.scale)) ? Number(saved.scale) : 100;
                    this.highContrast = Boolean(saved.highContrast);
                    this.grayscale = Boolean(saved.grayscale);
                    this.underlineLinks = Boolean(saved.underlineLinks);
                    this.reduceMotion = Boolean(saved.reduceMotion);
                }
            } catch (e) {}
            this.apply();
        },
        apply() {
            const root = document.documentElement;
            root.style.fontSize = this.scale + '%';
            root.classList.toggle('a11y-high-contrast', this.highContrast);
            root.classList.toggle('a11y-grayscale', this.grayscale);
            root.classList.toggle('a11y-highlight-links', this.underlineLinks);
            root.classList.toggle('a11y-underline-links', this.underlineLinks);
            root.classList.toggle('a11y-reduce-motion', this.reduceMotion);
            try {
                localStorage.setItem('rakama_a11y', JSON.stringify({
                    scale: this.scale,
                    highContrast: this.highContrast,
                    grayscale: this.grayscale,
                    underlineLinks: this.underlineLinks,
                    reduceMotion: this.reduceMotion,
                }));
            } catch (e) {}
        },
        increaseScale() {
            const steps = [100, 112, 125, 138];
            const idx = steps.indexOf(this.scale);
            if (idx < steps.length - 1) {
                this.scale = steps[idx + 1];
                this.apply();
            }
        },
        decreaseScale() {
            const steps = [100, 112, 125, 138];
            const idx = steps.indexOf(this.scale);
            if (idx > 0) {
                this.scale = steps[idx - 1];
                this.apply();
            }
        },
        setScale(val) {
            this.scale = val;
            this.apply();
        },
        toggleContrast() {
            this.highContrast = !this.highContrast;
            this.apply();
        },
        toggleGrayscale() {
            this.grayscale = !this.grayscale;
            this.apply();
        },
        toggleUnderline() {
            this.underlineLinks = !this.underlineLinks;
            this.apply();
        },
        toggleReduceMotion() {
            this.reduceMotion = !this.reduceMotion;
            this.apply();
        },
        resetAll() {
            this.scale = 100;
            this.highContrast = false;
            this.grayscale = false;
            this.underlineLinks = false;
            this.reduceMotion = false;
            try {
                localStorage.removeItem('rakama_a11y');
            } catch (e) {}
            const root = document.documentElement;
            root.style.fontSize = '';
            root.classList.remove('a11y-high-contrast', 'a11y-grayscale', 'a11y-highlight-links', 'a11y-underline-links', 'a11y-reduce-motion');
        }
    }"
    @keydown.escape.window="open = false"
    class="fixed right-4 bottom-4 z-50 md:right-6 md:bottom-6"
>
    <div
        x-show="open"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2 scale-95"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0 scale-100"
        x-transition:leave-end="opacity-0 translate-y-2 scale-95"
        role="dialog"
        aria-modal="false"
        aria-label="{{ __('site.accessibility.widget_title') }}"
        class="mb-3 w-[300px] max-w-[calc(100vw-2rem)] rounded-[15px] border border-[#E4E4E7] bg-white p-5 shadow-[0px_0.25rem_0.5rem_0px_rgba(0,0,0,0.05),0px_1.5rem_2.2rem_0px_rgba(0,0,0,0.1)]"
    >
        <div class="mb-4 flex items-center justify-between border-b border-[#E4E4E7] pb-3">
            <div class="flex items-center gap-2 text-[#18181B]">
                <x-public.icon name="accessibility" :size="20" />
                <h2 class="text-sm font-semibold">{{ __('site.accessibility.widget_title') }}</h2>
            </div>
            <button
                type="button"
                @click="open = false"
                aria-label="{{ __('site.accessibility.close_widget') }}"
                class="inline-flex h-9 w-9 items-center justify-center rounded-[10px] text-[#52525B] transition-colors hover:bg-[#F4F4F5] hover:text-[#18181B] focus-visible:outline-2 focus-visible:outline-[#0389FF]"
            >
                <x-public.icon name="x" :size="18" />
            </button>
        </div>

        <div class="space-y-4">
            <div>
                <div class="mb-2 flex items-center justify-between text-xs font-semibold text-[#3F3F46]">
                    <span>{{ __('site.accessibility.font_size') }}</span>
                    <span x-text="scale + '%'">100%</span>
                </div>
                <div class="grid grid-cols-4 gap-1.5">
                    @foreach ([100, 112, 125, 138] as $step)
                        <button
                            type="button"
                            @click="setScale({{ $step }})"
                            :class="scale === {{ $step }} ? 'bg-[#0D1C2F] text-[#DEE9F6] border-[#0D1C2F]' : 'bg-[#F4F4F5] text-[#18181B] border-[#E4E4E7] hover:bg-[#E4E4E7]'"
                            class="min-h-[40px] rounded-[10px] border text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-[#0389FF]"
                        >
                            {{ $step }}%
                        </button>
                    @endforeach
                </div>
                <div class="mt-2 grid grid-cols-2 gap-2">
                    <button
                        type="button"
                        @click="decreaseScale()"
                        :disabled="scale <= 100"
                        class="inline-flex min-h-[40px] items-center justify-center gap-1.5 rounded-[10px] border border-[#E4E4E7] bg-white px-2 text-xs font-semibold text-[#18181B] transition-colors hover:bg-[#F4F4F5] disabled:opacity-40"
                    >
                        <x-public.icon name="zoom-out" :size="15" />
                        <span>A-</span>
                    </button>
                    <button
                        type="button"
                        @click="increaseScale()"
                        :disabled="scale >= 138"
                        class="inline-flex min-h-[40px] items-center justify-center gap-1.5 rounded-[10px] border border-[#E4E4E7] bg-white px-2 text-xs font-semibold text-[#18181B] transition-colors hover:bg-[#F4F4F5] disabled:opacity-40"
                    >
                        <x-public.icon name="zoom-in" :size="15" />
                        <span>A+</span>
                    </button>
                </div>
            </div>

            <div class="space-y-2">
                <button
                    type="button"
                    @click="toggleContrast()"
                    :aria-pressed="highContrast.toString()"
                    :class="highContrast ? 'bg-[#0D1C2F] text-[#DEE9F6] border-[#0D1C2F]' : 'bg-[#F4F4F5] text-[#18181B] border-[#E4E4E7] hover:bg-[#E4E4E7]'"
                    class="flex min-h-[44px] w-full items-center justify-between rounded-[10px] border px-3 text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-[#0389FF]"
                >
                    <span class="flex items-center gap-2">
                        <x-public.icon name="contrast" :size="16" />
                        {{ __('site.accessibility.high_contrast') }}
                    </span>
                    <span x-text="highContrast ? '{{ __('site.accessibility.on') }}' : '{{ __('site.accessibility.off') }}'"></span>
                </button>

                <button
                    type="button"
                    @click="toggleGrayscale()"
                    :aria-pressed="grayscale.toString()"
                    :class="grayscale ? 'bg-[#0D1C2F] text-[#DEE9F6] border-[#0D1C2F]' : 'bg-[#F4F4F5] text-[#18181B] border-[#E4E4E7] hover:bg-[#E4E4E7]'"
                    class="flex min-h-[44px] w-full items-center justify-between rounded-[10px] border px-3 text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-[#0389FF]"
                >
                    <span class="flex items-center gap-2">
                        <x-public.icon name="eye-off" :size="16" />
                        {{ app()->getLocale() === 'en' ? 'Grayscale' : 'Skala Abu-abu' }}
                    </span>
                    <span x-text="grayscale ? '{{ __('site.accessibility.on') }}' : '{{ __('site.accessibility.off') }}'"></span>
                </button>

                <button
                    type="button"
                    @click="toggleUnderline()"
                    :aria-pressed="underlineLinks.toString()"
                    :class="underlineLinks ? 'bg-[#0D1C2F] text-[#DEE9F6] border-[#0D1C2F]' : 'bg-[#F4F4F5] text-[#18181B] border-[#E4E4E7] hover:bg-[#E4E4E7]'"
                    class="flex min-h-[44px] w-full items-center justify-between rounded-[10px] border px-3 text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-[#0389FF]"
                >
                    <span class="flex items-center gap-2">
                        <x-public.icon name="link-2" :size="16" />
                        {{ __('site.accessibility.underline_links') }}
                    </span>
                    <span x-text="underlineLinks ? '{{ __('site.accessibility.on') }}' : '{{ __('site.accessibility.off') }}'"></span>
                </button>

                <button
                    type="button"
                    @click="toggleReduceMotion()"
                    :aria-pressed="reduceMotion.toString()"
                    :class="reduceMotion ? 'bg-[#0D1C2F] text-[#DEE9F6] border-[#0D1C2F]' : 'bg-[#F4F4F5] text-[#18181B] border-[#E4E4E7] hover:bg-[#E4E4E7]'"
                    class="flex min-h-[44px] w-full items-center justify-between rounded-[10px] border px-3 text-xs font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-[#0389FF]"
                >
                    <span class="flex items-center gap-2">
                        <x-public.icon name="sparkles" :size="16" />
                        {{ __('site.accessibility.reduce_motion') }}
                    </span>
                    <span x-text="reduceMotion ? '{{ __('site.accessibility.on') }}' : '{{ __('site.accessibility.off') }}'"></span>
                </button>
            </div>

            <button
                type="button"
                @click="resetAll()"
                class="flex min-h-[44px] w-full items-center justify-center gap-2 rounded-[10px] border border-[#D4D4D8] bg-white px-3 text-xs font-semibold text-[#18181B] transition-colors hover:bg-[#F4F4F5] focus-visible:outline-2 focus-visible:outline-[#0389FF]"
            >
                <x-public.icon name="rotate-ccw" :size="15" />
                <span>{{ __('site.accessibility.reset_all') }}</span>
            </button>
        </div>
    </div>

    <div class="flex justify-end">
        <button
            type="button"
            @click="open = !open"
            :aria-expanded="open.toString()"
            aria-label="{{ __('site.accessibility.open_widget') }}"
            class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#0D1C2F] text-[#DEE9F6] shadow-[0px_0.25rem_0.5rem_0px_rgba(0,0,0,0.05),0px_1.5rem_2.2rem_0px_rgba(0,0,0,0.1)] ring-2 ring-white transition-all duration-300 hover:bg-[#09121F] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0389FF]"
        >
            <x-public.icon name="accessibility" :size="24" />
        </button>
    </div>
</div>
