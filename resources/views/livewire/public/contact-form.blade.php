@php
    $isEn = app()->getLocale() === 'en';
@endphp

<div>
    <h3 class="font-sans text-lg font-semibold text-[#18181B]">
        {{ __('site.contact.form_title') }}
    </h3>
    <p class="mt-2 mb-6 text-sm leading-relaxed text-[#52525B]">
        {{ $isEn
            ? 'Share your questions, service requests, or partnership details using the form below.'
            : 'Sampaikan pertanyaan, kebutuhan layanan, atau detail kerja sama melalui formulir di bawah ini.' }}
    </p>

    @if ($submitted)
        <div role="status" class="mb-6 flex items-start gap-3 rounded-[10px] bg-[#4ADE80] p-4 text-[#18181B]">
            <x-public.icon name="check-circle" :size="20" class="mt-0.5" />
            <div>
                <p class="text-sm font-semibold">{{ __('site.contact.success_title') }}</p>
                <p class="mt-1 text-sm">{{ __('site.contact.success_message') }}</p>
            </div>
        </div>
    @endif

    @if ($rateLimited)
        <div role="alert" class="mb-6 flex items-start gap-3 rounded-[10px] bg-[#FF6C5F] p-4 text-[#18181B]">
            <x-public.icon name="alert-circle" :size="20" class="mt-0.5" />
            <p class="text-sm font-semibold">{{ __('site.contact.rate_limited') }}</p>
        </div>
    @endif

    <form wire:submit="submit" class="space-y-4" novalidate>
        {{-- Honeypot field (hidden from assistive tech and users) --}}
        <div class="hidden" aria-hidden="true">
            <label for="contact-website">{{ __('site.contact.honeypot_label') }}</label>
            <input id="contact-website" type="text" wire:model="form.website" tabindex="-1" autocomplete="off">
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label for="contact-name" class="mb-1.5 block text-sm font-medium text-[#3F3F46]">
                    {{ __('site.contact.name') }} <span class="text-[#18181B]">*</span>
                </label>
                <input
                    id="contact-name"
                    type="text"
                    wire:model.blur="form.name"
                    placeholder="{{ __('site.contact.name_placeholder') }}"
                    class="min-h-[46px] w-full rounded-[10px] border bg-[#F4F4F5] px-4 text-sm text-[#18181B] placeholder-[#71717A] transition-colors focus:border-[#18181B] focus:bg-white focus:ring-1 focus:ring-[#18181B] focus:outline-none @error('form.name') border-[#FF6C5F] @else border-transparent @enderror"
                >
                @error('form.name')
                    <p class="mt-1.5 inline-flex items-center gap-1 rounded-[6px] bg-[#FF6C5F] px-2.5 py-1 text-xs font-semibold text-[#18181B]">
                        <x-public.icon name="alert-circle" :size="13" />
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>

            <div>
                <label for="contact-email" class="mb-1.5 block text-sm font-medium text-[#3F3F46]">
                    {{ __('site.contact.email') }} <span class="text-[#18181B]">*</span>
                </label>
                <input
                    id="contact-email"
                    type="email"
                    wire:model.blur="form.email"
                    placeholder="{{ __('site.contact.email_placeholder') }}"
                    class="min-h-[46px] w-full rounded-[10px] border bg-[#F4F4F5] px-4 text-sm text-[#18181B] placeholder-[#71717A] transition-colors focus:border-[#18181B] focus:bg-white focus:ring-1 focus:ring-[#18181B] focus:outline-none @error('form.email') border-[#FF6C5F] @else border-transparent @enderror"
                >
                @error('form.email')
                    <p class="mt-1.5 inline-flex items-center gap-1 rounded-[6px] bg-[#FF6C5F] px-2.5 py-1 text-xs font-semibold text-[#18181B]">
                        <x-public.icon name="alert-circle" :size="13" />
                        <span>{{ $message }}</span>
                    </p>
                @enderror
            </div>
        </div>

        <div>
            <label for="contact-subject" class="mb-1.5 block text-sm font-medium text-[#3F3F46]">
                {{ __('site.contact.subject') }} <span class="text-[#18181B]">*</span>
            </label>
            <input
                id="contact-subject"
                type="text"
                wire:model.blur="form.subject"
                placeholder="{{ __('site.contact.subject_placeholder') }}"
                class="min-h-[46px] w-full rounded-[10px] border bg-[#F4F4F5] px-4 text-sm text-[#18181B] placeholder-[#71717A] transition-colors focus:border-[#18181B] focus:bg-white focus:ring-1 focus:ring-[#18181B] focus:outline-none @error('form.subject') border-[#FF6C5F] @else border-transparent @enderror"
            >
            @error('form.subject')
                <p class="mt-1.5 inline-flex items-center gap-1 rounded-[6px] bg-[#FF6C5F] px-2.5 py-1 text-xs font-semibold text-[#18181B]">
                    <x-public.icon name="alert-circle" :size="13" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <div>
            <label for="contact-message" class="mb-1.5 block text-sm font-medium text-[#3F3F46]">
                {{ __('site.contact.message') }} <span class="text-[#18181B]">*</span>
            </label>
            <textarea
                id="contact-message"
                rows="4"
                wire:model.blur="form.message"
                placeholder="{{ __('site.contact.message_placeholder') }}"
                class="w-full rounded-[10px] border bg-[#F4F4F5] px-4 py-3 text-sm text-[#18181B] placeholder-[#71717A] transition-colors focus:border-[#18181B] focus:bg-white focus:ring-1 focus:ring-[#18181B] focus:outline-none @error('form.message') border-[#FF6C5F] @else border-transparent @enderror"
            ></textarea>
            @error('form.message')
                <p class="mt-1.5 inline-flex items-center gap-1 rounded-[6px] bg-[#FF6C5F] px-2.5 py-1 text-xs font-semibold text-[#18181B]">
                    <x-public.icon name="alert-circle" :size="13" />
                    <span>{{ $message }}</span>
                </p>
            @enderror
        </div>

        <button
            type="submit"
            wire:loading.attr="disabled"
            class="inline-flex min-h-[48px] w-full items-center justify-center gap-2 rounded-[10px] bg-[#212529] px-6 py-3 text-sm font-semibold text-[#EFF1F3] transition-colors hover:bg-[#18181B] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#18181B] disabled:opacity-60"
        >
            <span wire:loading.remove wire:target="submit" class="inline-flex items-center gap-2">
                <x-public.icon name="send" :size="16" />
                <span>{{ __('site.contact.submit') }}</span>
            </span>
            <span wire:loading wire:target="submit">{{ __('site.contact.sending') }}</span>
        </button>

        <p class="text-left text-xs text-[#71717A]">
            {{ $isEn ? 'Response estimate: 1 Business Day' : 'Estimasi respon: 1 Hari Kerja' }}
        </p>
    </form>
</div>
