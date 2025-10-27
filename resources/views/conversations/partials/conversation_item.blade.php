@php
    $me = auth()->id();
    $others = $conversation->participants->where('id', '!=', $me);
    $title = $conversation->is_group
        ? ($conversation->title ?:
        'Group')
        : $others->first()?->full_name ?? 'Conversation';

    $last = $conversation->getAttribute('last_message');
    $preview = $last?->body ? Str::limit($last->body, 60) : 'No messages yet';
    $time = $last?->created_at?->shortAbsoluteDiffForHumans() ?? '';
@endphp

<a href="{{ route('conversations.show', $conversation) }}"
    class="list-group-item list-group-item-action d-flex gap-3 align-items-start {{ $active ?? false ? 'active' : '' }}">
    <div class="flex-fill">
        <div class="d-flex align-items-center">
            <div class="fw-semibold text-truncate">{{ $title }}</div>
            @if (($conversation->unread_count ?? 0) > 0)
                <span class="badge rounded-pill text-bg-primary ms-2">{{ $conversation->unread_count }}</span>
            @endif
            <div class="ms-auto small text-muted">{{ $time }}</div>
        </div>
        <div class="small text-muted text-truncate">{{ $preview }}</div>
    </div>
</a>
