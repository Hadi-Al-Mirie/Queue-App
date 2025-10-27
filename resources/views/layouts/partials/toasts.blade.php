<style>
    #toast-container {
        position: fixed;
        right: 0;
        bottom: 0;
        z-index: 1080;
        padding: .5rem;
        /* set to 0 if you want it fully flush to the corner */
        display: flex;
        flex-direction: column;
        gap: .5rem;
        align-items: flex-end;
    }

    /* Slightly bigger + darker soft gray background */
    .toast-item {
        min-width: 320px;
        max-width: 420px;
        background: var(--bs-secondary-bg, #e9ecef);
        /* darker than before */
        border: 1px solid var(--bs-border-color);
        border-radius: .65rem;
        box-shadow: 0 .35rem 1rem rgba(0, 0, 0, .10);
        opacity: 0;
        transform: translateY(6px);
        transition: opacity .18s ease, transform .18s ease;
    }

    .toast-item.show {
        opacity: 1;
        transform: translateY(0);
    }

    /* Header: close button only (no title) */
    .toast-item .toast-header {
        padding: .25rem .35rem;
        border-bottom: 1px solid var(--bs-border-color);
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .toast-item .btn-close {
        transform: scale(1.1);
        opacity: .7;
    }

    .toast-item .btn-close:hover {
        opacity: 1;
    }

    /* Body layout */
    .toast-item .toast-body {
        padding: .85rem .9rem;
        position: relative;
    }

    .toast-item .sender {
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: .25rem;
        display: -webkit-box;
        -webkit-line-clamp: 1;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .toast-item .excerpt {
        color: var(--bs-secondary-color);
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* keep the stretched-link inside body; ensure it doesn't block the close button */
    .toast-item .toast-body a.stretched-link {
        z-index: 1;
    }

    .toast-item .toast-header {
        z-index: 2;
        position: relative;
    }
</style>

<div id="toast-container"></div>

<template id="toast-template">
    <div class="toast-item" role="status" aria-live="polite" aria-atomic="true">
        <div class="toast-header">
            <button type="button" class="btn-close" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            <div class="toast-text">
                <div class="sender"></div>
                <div class="excerpt small"></div>
            </div>
            <a class="stretched-link" href="#"></a>
        </div>
    </div>
</template>

<script>
    (() => {
        const container = document.getElementById('toast-container');
        const template = document.getElementById('toast-template');

        const CONFIG = {
            MAX_VISIBLE: 4,
            DURATION_FG_MS: 5000,
            DURATION_BG_MS: 12000,
            DEDUPE_MS: 60_000,
        };

        const seen = new Map();

        function purgeSeen(now = Date.now()) {
            for (const [k, ts] of seen)
                if (now - ts > CONFIG.DEDUPE_MS) seen.delete(k);
        }

        function esc(str) {
            return (str ?? '').toString()
                .replace(/&/g, '&amp;').replace(/</g, '&lt;')
                .replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
        }

        function buildKey(p) {
            const c = p?.conversation_id ?? '';
            const m = p?.message_id ?? '';
            return (c && m) ? `${c}:${m}` : `${p?.sender_name ?? ''}::${p?.excerpt ?? ''}`.slice(0, 120);
        }

        function pickDuration() {
            return (document.hidden || !document.hasFocus?.()) ? CONFIG.DURATION_BG_MS : CONFIG.DURATION_FG_MS;
        }

        function ensureCapacity() {
            const items = container.querySelectorAll('.toast-item');
            const overflow = items.length - CONFIG.MAX_VISIBLE + 1;
            for (let i = 0; i < overflow; i++) hide(items[i]);
        }

        function hide(el) {
            if (!el) return;
            el.classList.remove('show');
            setTimeout(() => el.remove(), 180);
        }

        function push({
            sender_name = 'New message',
            excerpt = '',
            conversation_id,
            message_id
        } = {}) {
            if (!container || !template) return;

            purgeSeen();
            const key = buildKey({
                sender_name,
                excerpt,
                conversation_id,
                message_id
            });
            const now = Date.now();
            if (seen.has(key) && (now - seen.get(key) < CONFIG.DEDUPE_MS)) return;
            seen.set(key, now);

            ensureCapacity();

            const node = template.content.firstElementChild.cloneNode(true);
            node.dataset.key = key;

            node.querySelector('.sender').textContent = esc(sender_name);
            node.querySelector('.excerpt').textContent = esc(excerpt);
            node.querySelector('.toast-body a.stretched-link').href =
                conversation_id ? ('{{ url('/conversations') }}/' + conversation_id) : '#';

            // Working close button (don’t let the link underneath steal the click)
            const closeBtn = node.querySelector('.btn-close');
            closeBtn.addEventListener('click', (ev) => {
                ev.preventDefault();
                ev.stopPropagation();
                hide(node);
            });

            // Hover to pause autohide
            let timer = null;
            const arm = () => {
                clearTimeout(timer);
                timer = setTimeout(() => hide(node), pickDuration());
            };
            node.addEventListener('mouseenter', () => clearTimeout(timer));
            node.addEventListener('mouseleave', arm);

            container.appendChild(node);
            requestAnimationFrame(() => node.classList.add('show'));
            arm();
        }

        window.ToastManager = {
            push
        };
    })();
</script>
