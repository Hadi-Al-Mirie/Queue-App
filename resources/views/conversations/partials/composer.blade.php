<form method="post" action="{{ route('messages.store', $conversation) }}" id="composer-form" class="d-flex gap-2">
    @csrf
    <textarea name="body" class="form-control" rows="1" placeholder="Type a message…" required
        oninput="this.style.height='auto';this.style.height=(this.scrollHeight)+'px';"></textarea>
    <button class="btn btn-primary" type="submit">Send</button>
</form>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const form = document.getElementById('composer-form');
            const textarea = form?.querySelector('textarea');

            form?.addEventListener('submit', () => {
                // Prevent double submits; realtime send will be added in Step 8
                form.querySelector('button[type="submit"]').disabled = true;
                setTimeout(() => form.querySelector('button[type="submit"]').disabled = false, 1200);
            });

            // Enter to send (Shift+Enter for newline)
            textarea?.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    form?.requestSubmit();
                }
            });
        });
    </script>
@endpush
