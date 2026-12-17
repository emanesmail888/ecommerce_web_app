/* Admin panel: notification bell polling, sidebar toggle, AJAX sale price. */
(function () {
    'use strict';
    const APP = window.APP || {};
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    document.querySelector('[data-sidebar-toggle]')?.addEventListener('click', () => {
        document.querySelector('.admin-sidebar').classList.toggle('open');
    });

    /* ---------- notifications bell ---------- */
    const bell = document.getElementById('bell');
    if (bell) {
        const badge = bell.querySelector('[data-bell-count]');
        const list = document.getElementById('bell-list');
        const chatBadge = document.querySelector('[data-chat-count]');
        let lastUnread = +badge.textContent || 0;

        const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

        async function refresh() {
            try {
                const res = await fetch(bell.dataset.feed, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();

                badge.textContent = data.unread;
                badge.hidden = !data.unread;
                if (chatBadge) { chatBadge.textContent = data.chats; chatBadge.hidden = !data.chats; }

                if (data.unread > lastUnread) {
                    bell.classList.remove('bell-pulse'); void bell.offsetWidth; bell.classList.add('bell-pulse');
                    const newest = data.items.find((i) => !i.read);
                    newest && window.toast && window.toast(newest.title);
                }
                lastUnread = data.unread;

                list.innerHTML = data.items.length ? data.items.map((n) =>
                    '<a class="bell-item ' + (n.read ? '' : 'unread') + '" href="' + esc(n.url) + '">' +
                    '<span class="ic text-bg-' + esc(n.color) + '"><i class="fa ' + esc(n.icon) + '"></i></span>' +
                    '<span class="small"><span class="fw-semibold d-block">' + esc(n.title) + '</span>' +
                    '<span class="text-muted d-block">' + esc(n.body) + '</span>' +
                    '<span class="text-muted" style="font-size:.72rem">' + esc(n.time) + '</span></span></a>'
                ).join('') : '<div class="p-4 text-center text-muted small">' + esc(APP.i18n?.no_notifications) + '</div>';
            } catch (e) { /* ignore */ }
        }

        refresh();
        setInterval(() => !document.hidden && refresh(), +bell.dataset.poll || 20000);

        document.getElementById('bell-read-all')?.addEventListener('click', async (e) => {
            e.preventDefault();
            await fetch(e.currentTarget.dataset.url, { method: 'POST', headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' } });
            refresh();
        });
    }

    /* ---------- inline sale price (products table) ---------- */
    document.querySelectorAll('form[data-sale]').forEach((form) => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            e.stopImmediatePropagation();
            const btn = form.querySelector('button');
            btn.classList.add('is-loading');
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                body: new FormData(form),
            });
            btn.classList.remove('is-loading');
            const data = await res.json().catch(() => ({}));
            window.toast && window.toast(data.message || (res.ok ? 'OK' : (APP.i18n?.error || 'Error')), res.ok ? 'success' : 'error');
        }, true);
    });

    /* ---------- dependent sub-category select ---------- */
    const cat = document.querySelector('[data-category-select]');
    const sub = document.querySelector('[data-subcategory-select]');
    if (cat && sub) {
        const filter = () => {
            [...sub.options].forEach((o) => { if (o.value) o.hidden = o.dataset.category !== cat.value; });
            if (sub.selectedOptions[0]?.hidden) sub.value = '';
        };
        cat.addEventListener('change', filter);
        filter();
    }
})();
