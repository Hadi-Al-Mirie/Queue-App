@php
    $isMe = (int) $message->sender_id === (int) auth()->id();
@endphp

<div class="msg-row d-flex mb-2 {{ $isMe ? 'justify-content-end' : '' }}" data-message-id="{{ $message->id }}"
    data-sender-id="{{ $message->sender_id }}">

    <div class="msg {{ $isMe ? 'me' : 'other' }}">
        {{-- Actions sit beside MY bubble and show on hover --}}
        @if ($isMe)
            <div class="msg-actions">
                <button type="button" class="icon-btn js-edit-msg" title="Edit" aria-label="Edit"
                    data-id="{{ $message->id }}">
                    {{-- pencil --}}
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path
                            d="M12.146 2.146a.5.5 0 0 1 .708 0l1 1a.5.5 0 0 1 0 .708l-7.5 7.5L5 12l.646-1.354 7.5-7.5z"
                            stroke="currentColor" stroke-width="1.4" stroke-linecap="round" />
                        <path d="M11.5 3.5l1 1" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" />
                        <path d="M4.5 12.5L3 13l.5-1.5L4.5 12.5z" stroke="currentColor" stroke-width="1" />
                    </svg>
                </button>
                <button type="button" class="icon-btn text-danger js-delete-msg" title="Delete" aria-label="Delete"
                    data-id="{{ $message->id }}">
                    {{-- trash --}}
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
                        <path d="M2.5 4.5h11" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                        <path d="M6 4.5v-1A1.5 1.5 0 0 1 7.5 2h1A1.5 1.5 0 0 1 10 3.5v1" stroke="currentColor"
                            stroke-width="1.6" stroke-linecap="round" />
                        <path d="M5.5 6.5v6M8 6.5v6m2.5-6v6" stroke="currentColor" stroke-width="1.3"
                            stroke-linecap="round" />
                        <rect x="3.5" y="4.5" width="9" height="9" rx="1.2" stroke="currentColor"
                            stroke-width="1.2" />
                    </svg>
                </button>
            </div>
        @endif

        {{-- For others, tiny header with name (optional) --}}
        @if (!$isMe)
            <div class="meta mb-1">
                <strong>{{ $message->sender?->full_name }}</strong>
            </div>
        @endif

        <div class="content">{{ nl2br(e($message->body)) }}</div>

        {{-- Bottom status row: time (left) + ticks (right for my messages) --}}
        <div
            class="status-row small text-muted mt-1 d-flex align-items-center {{ $isMe ? 'justify-content-between' : 'justify-content-start gap-2' }}">
            <span class="time" title="{{ $message->created_at }}">{{ $message->created_at->format('H:i A') }}</span>

            @if ($isMe)
                <span class="ticks" data-ticks-for="{{ $message->id }}" aria-label="Delivery/read status">
                    {{-- ✓ = sent (always visible); second ✓ appears when read --}}
                    <svg class="tick tick-1" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        aria-hidden="true">
                        <path d="M3 8l3 3 7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <svg class="tick tick-2 d-none" width="16" height="16" viewBox="0 0 16 16" fill="none"
                        aria-hidden="true">
                        <path d="M1.8 8.5l3 3 6.2-6.2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </span>
            @endif
        </div>

        {{-- Legacy placeholder for JS (not shown) --}}
        @if ($isMe)
            <div class="small text-muted mt-1 read-status d-none" data-read-status-for="{{ $message->id }}"></div>
        @endif
    </div>
</div>
