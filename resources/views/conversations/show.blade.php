@extends('layouts.app')

@section('title', $conversation->is_group ? ($conversation->title ?: 'Group') : $conversation->participants->where('id',
    '!=', auth()->id())->first()?->full_name ?? 'Conversation')

@section('content')
    <style>
        /* Chat layout & bubbles */
        .chat-wrap {
            height: calc(100vh - 140px);
        }

        @media (min-width: 992px) {
            .chat-wrap {
                height: calc(100vh - 120px);
            }
        }

        .msg-list {
            overflow-y: auto;
        }

        /* Bubble */
        .msg {
            max-width: 70%;
            padding: .5rem .75rem;
            border-radius: .75rem;
            position: relative;
            /* anchor actions to the bubble itself */
            word-wrap: break-word;
        }

        .msg.me {
            margin-left: auto;
            background: var(--bs-primary-bg-subtle);
            border: 1px solid var(--bs-primary-border-subtle);
        }

        .msg.other {
            margin-right: auto;
            background: var(--bs-body-bg);
            border: 1px solid var(--bs-border-color);
        }

        .msg .meta {
            font-size: .75rem;
            color: var(--bs-secondary-color);
        }

        .msg .content {
            font-size: 1rem;
        }

        .msg .msg-actions {
            position: absolute;
            top: 50%;
            right: 100%;
            margin-right: 10px;
            transform: translateY(-50%);
            display: flex;
            gap: .4rem;
            opacity: 0;
            pointer-events: none;
            transition: opacity .15s ease;
            z-index: 3;
        }

        .msg.me:hover .msg-actions {
            opacity: 1;
            pointer-events: auto;
        }


        .icon-btn {
            background: var(--bs-body-bg);
            border: 1px solid var(--bs-border-color);
            padding: .15rem .25rem;
            border-radius: .35rem;
            line-height: 1;
            color: var(--bs-secondary-color);
        }

        .icon-btn:hover {
            background: var(--bs-secondary-bg);
            color: var(--bs-body-color);
        }

        /* Bottom status row */
        .status-row .time {
            font-variant-numeric: tabular-nums;
        }

        .ticks {
            position: relative;
            width: 22px;
            height: 18px;
            /* box for overlapping ticks */
            color: var(--bs-secondary-color);
        }

        .ticks .tick {
            position: absolute;
            right: 0;
        }

        .ticks .tick-1 {
            right: 2px;
            bottom: 0;
            opacity: .9;
        }

        /* lower check */
        .ticks .tick-2 {
            right: 0;
            bottom: 6px;
        }

        /* upper check */
        .d-none {
            display: none !important;
        }

        /* Unread divider */
        .unread-divider {
            position: relative;
            text-align: center;
            margin: 1rem 0;
        }

        .unread-divider span {
            background: var(--bs-body-bg);
            padding: .25rem .75rem;
            border: 1px dashed var(--bs-warning-border-subtle);
            color: var(--bs-warning-text);
            border-radius: 50rem;
            font-size: .8rem;
        }
    </style>

    @php
        $displayName = $conversation->is_group
            ? ($conversation->title ?:
            'Group')
            : optional($conversation->participants->firstWhere('id', '!=', auth()->id()))?->full_name;
    @endphp

    <div class="container-fluid">
        <div class="row g-0">
            <div class="col-12 col-lg-12">
                <div class="d-flex flex-column chat-wrap">
                    <!-- Header -->
                    <div class="border-bottom px-3 py-2 d-flex align-items-center bg-body-tertiary">
                        <div class="me-3">
                            <span
                                class="badge rounded-pill text-bg-light">{{ $conversation->is_group ? 'Group' : 'Direct' }}</span>
                        </div>
                        <h5 class="mb-0">{{ $displayName }}</h5>
                        <div class="ms-auto small text-muted">
                            {{ $conversation->participants->count() }} people
                        </div>
                    </div>

                    <!-- Messages list -->
                    <div id="message-list" class="msg-list px-3 py-3 flex-grow-1"
                        data-conversation-id="{{ $conversation->id }}"
                        data-mark-read-url="{{ route('conversations.read', $conversation) }}"
                        data-is-group="{{ $conversation->is_group ? 1 : 0 }}">
                        @php $unreadDividerShown = false; @endphp
                        @foreach ($messages as $message)
                            @if (!$unreadDividerShown && $lastReadMessageId && $message->id > $lastReadMessageId)
                                <div class="unread-divider"><span>Unread messages</span></div>
                                @php $unreadDividerShown = true; @endphp
                            @endif

                            @include('conversations.partials.message', ['message' => $message])
                        @endforeach

                        <div class="mt-3">
                            {{ $messages->onEachSide(1)->links() }}
                        </div>
                    </div>

                    <!-- Composer -->
                    <div class="border-top p-3">
                        @include('conversations.partials.composer', ['conversation' => $conversation])
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            // Initial read map so chat.js can show the ✓✓ on your last message
            window.__readMap = @json($readMap ?? []);
            document.addEventListener('DOMContentLoaded', () => {
                const list = document.getElementById('message-list');
                if (!list) return;

                // Scroll to bottom
                list.scrollTop = list.scrollHeight;

                // Mark as read on load
                const markUrl = list.dataset.markReadUrl;
                if (markUrl && window.axios) {
                    window.axios.post(markUrl).catch(() => {});
                }
            });
        </script>
    @endpush
@endsection
