<div class="space-y-5">
    {{-- Status Tabs & Search --}}
    <div class="flex flex-col gap-3 rounded-[10px] border border-[#E4E4E7] bg-white p-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex flex-wrap gap-2">
            @foreach (['all' => __('site.common.all'), 'unread' => __('site.common.unread'), 'read' => __('site.common.read'), 'archived' => __('site.common.archived')] as $key => $label)
                <button
                    type="button"
                    wire:click="$set('statusFilter', '{{ $key }}')"
                    class="inline-flex items-center gap-2 rounded-[20px] px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $statusFilter === $key ? 'bg-[#212529] text-[#EFF1F3]' : 'bg-[#F4F4F5] text-[#18181B] hover:bg-[#E4E4E7]' }}"
                >
                    <span>{{ $label }}</span>
                    <span class="rounded-full px-1.5 py-0.5 text-[10px] {{ $statusFilter === $key ? 'bg-white/20 text-white' : ($key === 'unread' && $counts[$key] > 0 ? 'bg-[#FFC220] text-[#18181B]' : 'bg-white text-[#52525B]') }}">
                        {{ $counts[$key] }}
                    </span>
                </button>
            @endforeach
        </div>

        <input
            type="search"
            wire:model.live.debounce.300ms="search"
            placeholder="Cari nama, email, atau subjek..."
            class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] placeholder-[#71717A] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF] lg:max-w-xs"
        >
    </div>

    {{-- Messages Table --}}
    <div class="overflow-hidden rounded-[10px] border border-[#E4E4E7] bg-white">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#FAFAFA] text-xs uppercase tracking-wider text-[#71717A]">
                    <tr>
                        <th class="px-5 py-3 font-semibold">Pengirim</th>
                        <th class="px-5 py-3 font-semibold">Subjek</th>
                        <th class="px-5 py-3 font-semibold">Waktu</th>
                        <th class="px-5 py-3 text-center font-semibold">Status</th>
                        <th class="px-5 py-3 text-right font-semibold">{{ __('site.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E4E4E7]">
                    @forelse ($messages as $message)
                        @php
                            $badgeClass = match($message->status) {
                                'unread' => 'bg-[#FFC220] text-[#18181B]',
                                'read' => 'bg-[#4ADE80] text-[#18181B]',
                                default => 'bg-[#4D5D6D] text-white',
                            };
                            $badgeLabel = match($message->status) {
                                'unread' => __('site.common.unread'),
                                'read' => __('site.common.read'),
                                default => __('site.common.archived'),
                            };
                        @endphp
                        <tr wire:key="msg-{{ $message->id }}" class="hover:bg-[#FAFAFA] {{ $message->status === 'unread' ? 'bg-[#FFC220]/5' : '' }}">
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-[#18181B]">{{ $message->name }}</p>
                                <p class="text-xs text-[#71717A]">{{ $message->email }}</p>
                            </td>
                            <td class="px-5 py-3.5 max-w-sm">
                                <button type="button" wire:click="openMessage({{ $message->id }})" class="text-left hover:underline">
                                    <p class="truncate {{ $message->status === 'unread' ? 'font-semibold text-[#18181B]' : 'font-medium text-[#3F3F46]' }}">
                                        {{ $message->subject }}
                                    </p>
                                </button>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-[#71717A] whitespace-nowrap">
                                {{ $message->created_at?->format('d M Y H:i') }}
                            </td>
                            <td class="px-5 py-3.5 text-center">
                                <span class="inline-flex rounded-[20px] px-2.5 py-0.5 text-xs font-semibold {{ $badgeClass }}">
                                    {{ $badgeLabel }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap space-x-2">
                                <button type="button" wire:click="openMessage({{ $message->id }})" class="rounded-[8px] border border-[#D4D4D8] bg-white px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:bg-[#F4F4F5]">
                                    {{ __('site.common.view') }}
                                </button>
                                @can('manage-settings')
                                    <button type="button" wire:click="confirmDelete({{ $message->id }})" class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B] hover:opacity-90">
                                        {{ __('site.common.delete') }}
                                    </button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-[#71717A]">
                                {{ __('site.admin.no_messages') }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($messages->hasPages())
            <div class="border-t border-[#E4E4E7] px-5 py-3">
                {{ $messages->links() }}
            </div>
        @endif
    </div>

    {{-- Detail Modal --}}
    @if ($showDetailModal && $selectedMessage)
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-[#050E1A]/60 p-4 sm:p-6" role="dialog" aria-modal="true" @keydown.escape.window="$wire.closeModals()">
            <div class="my-4 w-full max-w-2xl rounded-[15px] border border-[#E4E4E7] bg-white shadow-lg">
                <div class="flex items-start justify-between border-b border-[#E4E4E7] px-6 py-4 gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-[#18181B]">{{ $selectedMessage->subject }}</h2>
                        <p class="mt-0.5 text-xs text-[#71717A]">
                            {{ $selectedMessage->name }} &lt;{{ $selectedMessage->email }}&gt; — {{ $selectedMessage->created_at?->format('d M Y H:i') }}
                        </p>
                    </div>
                    <button type="button" wire:click="closeModals" class="rounded-[8px] p-1 text-[#71717A] hover:bg-[#F4F4F5]" aria-label="{{ __('site.common.close') }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="space-y-5 p-6">
                    <div class="rounded-[10px] border border-[#E4E4E7] bg-[#FAFAFA] p-4 text-sm leading-relaxed text-[#18181B] whitespace-pre-line">
                        {{ $selectedMessage->message }}
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        @if ($selectedMessage->status !== 'unread')
                            <button type="button" wire:click="updateStatus({{ $selectedMessage->id }}, 'unread')" class="rounded-[8px] bg-[#FFC220] px-3 py-1.5 text-xs font-semibold text-[#18181B]">
                                {{ __('site.admin.mark_unread') }}
                            </button>
                        @endif
                        @if ($selectedMessage->status !== 'read')
                            <button type="button" wire:click="updateStatus({{ $selectedMessage->id }}, 'read')" class="rounded-[8px] bg-[#4ADE80] px-3 py-1.5 text-xs font-semibold text-[#18181B]">
                                {{ __('site.admin.mark_read') }}
                            </button>
                        @endif
                        @if ($selectedMessage->status !== 'archived')
                            <button type="button" wire:click="updateStatus({{ $selectedMessage->id }}, 'archived')" class="rounded-[8px] bg-[#4D5D6D] px-3 py-1.5 text-xs font-semibold text-white">
                                {{ __('site.admin.archive') }}
                            </button>
                        @endif
                    </div>

                    <form wire:submit="saveNote" class="space-y-3 border-t border-[#E4E4E7] pt-4">
                        <label class="block text-xs font-semibold text-[#3F3F46]">{{ __('site.admin.admin_note') }}</label>
                        <textarea wire:model.blur="adminNote" rows="3" placeholder="Tambahkan catatan tindak lanjut internal..." class="w-full rounded-[10px] border border-[#E4E4E7] bg-[#F4F4F5] px-3.5 py-2 text-sm text-[#18181B] focus:border-[#0389FF] focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#0389FF]"></textarea>
                        @error('adminNote') <p class="text-xs font-medium text-[#18181B] bg-[#FF6C5F]/30 px-2 py-1 rounded">{{ $message }}</p> @enderror

                        <div class="flex items-center justify-between pt-1">
                            <div>
                                @can('manage-settings')
                                    <button type="button" wire:click="confirmDelete({{ $selectedMessage->id }})" class="rounded-[8px] bg-[#FF6C5F] px-3 py-1.5 text-xs font-semibold text-[#18181B]">
                                        {{ __('site.common.delete') }}
                                    </button>
                                @endcan
                            </div>
                            <div class="flex gap-2">
                                <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-xs font-semibold text-[#18181B]">{{ __('site.common.close') }}</button>
                                <button type="submit" wire:loading.attr="disabled" class="rounded-[10px] bg-[#212529] px-4 py-2 text-xs font-semibold text-[#EFF1F3]">{{ __('site.common.save') }} Catatan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif

    {{-- Delete Confirmation Modal (Admin Only) --}}
    @if ($showDeleteModal)
        <div class="fixed inset-0 z-[60] flex items-center justify-center bg-[#050E1A]/60 p-4" role="dialog" aria-modal="true" @keydown.escape.window="$wire.closeModals()">
            <div class="w-full max-w-md rounded-[15px] border border-[#E4E4E7] bg-white p-6 shadow-lg">
                <h3 class="text-lg font-semibold text-[#18181B]">Konfirmasi Hapus Pesan</h3>
                <p class="mt-2 text-sm text-[#52525B]">
                    {{ __('site.common.confirm_delete') }}
                    <span class="block mt-1 font-semibold text-[#18181B]">{{ $deletingLabel }}</span>
                </p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" wire:click="closeModals" class="rounded-[10px] border border-[#D4D4D8] bg-white px-4 py-2 text-sm font-semibold text-[#18181B]">{{ __('site.common.cancel') }}</button>
                    <button type="button" wire:click="delete" wire:loading.attr="disabled" class="rounded-[10px] bg-[#FF6C5F] px-4 py-2 text-sm font-semibold text-[#18181B]">{{ __('site.common.delete') }}</button>
                </div>
            </div>
        </div>
    @endif
</div>
