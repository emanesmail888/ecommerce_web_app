/* ==========================================================================
   Chat widget used by both the customer page and the admin inbox.

   <div id="chat" data-fetch-url=".." data-send-url=".." data-last-id="12"
        data-role="user|admin" data-poll="4000">
     <div class="chat-body">…server-rendered bubbles…</div>
     <form class="chat-form">… textarea[name=body] + input[type=file][name=image] …</form>
   </div>

   Messages are stored in the database. New ones are fetched by polling
   (?after=lastId) every few seconds – no websocket server is required.
   Images: pick with the button, paste (Ctrl+V) or drag & drop onto the box.
   ========================================================================== */
(function () {
    'use strict';

    const root = document.getElementById('chat');
    if (!root) return;

    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const t = (k, fallback) => (window.APP?.i18n?.[k]) || fallback;
    const body = root.querySelector('.chat-body');
    const form = root.querySelector('.chat-form');
    const input = form.querySelector('textarea');
    const fileInput = form.querySelector('input[type=file]');
    const preview = form.querySelector('.chat-preview');
    const previewImg = preview?.querySelector('img');
    const sendBtn = form.querySelector('[type="submit"]');
    const role = root.dataset.role;
    const basePoll = +root.dataset.poll || 4000;
    const MAX_BYTES = 5 * 1024 * 1024;
    let lastId = +root.dataset.lastId || 0;
    let pendingFile = null;
    let polling = false;
    let timer;

    const isMine = (m) => (role === 'admin' ? m.is_admin : !m.is_admin);

    /* ---------- rendering ---------- */
    function bubble(m, pending = false) {
        const el = document.createElement('div');
        el.className = 'bubble ' + (isMine(m) ? 'me' : 'them') + (m.thumb ? ' has-image' : '') + (pending ? ' pending' : '');
        if (m.id) el.dataset.id = m.id;

        if (m.thumb) {
            const a = document.createElement('a');
            a.className = 'chat-image';
            a.href = m.image || m.thumb;
            a.dataset.lightbox = '';
            const img = document.createElement('img');
            img.src = m.thumb;
            img.alt = t('photo', 'Photo');
            img.addEventListener('load', scrollDown, { once: true });
            a.appendChild(img);
            el.appendChild(a);
        }
        if (m.body) {
            const text = document.createElement('span');
            text.textContent = m.body;            // textContent => no XSS
            el.appendChild(text);
        }
        const meta = document.createElement('small');
        meta.textContent = (!isMine(m) && m.sender ? m.sender + ' · ' : '') + (m.time || '');
        el.appendChild(meta);
        return el;
    }

    function scrollDown() { body.scrollTop = body.scrollHeight; }

    function append(messages) {
        messages.forEach((m) => {
            if (m.id && body.querySelector('[data-id="' + m.id + '"]')) return; // already shown
            body.querySelector('.chat-empty')?.remove();
            body.appendChild(bubble(m));
            lastId = Math.max(lastId, m.id);
        });
        if (messages.length) scrollDown();
    }

    /* ---------- polling ---------- */
    async function poll() {
        if (polling) return;
        polling = true;
        try {
            const res = await fetch(root.dataset.fetchUrl + '?after=' + lastId, {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            });
            if (res.ok) append((await res.json()).messages || []);
        } catch (e) { /* network hiccup – try again next tick */ }
        polling = false;
        schedule();
    }

    function schedule() {
        clearTimeout(timer);
        timer = setTimeout(poll, document.hidden ? basePoll * 4 : basePoll);
    }

    /* ---------- image picking ---------- */
    function setFile(file) {
        if (!file) return;
        if (!file.type.startsWith('image/')) { window.toast?.(t('chat_image_type', 'Please choose an image.'), 'error'); return; }
        if (file.size > MAX_BYTES) { window.toast?.(t('chat_image_size', 'Image must be 5 MB or less.'), 'error'); return; }
        pendingFile = file;
        if (previewImg) {
            if (previewImg.src) URL.revokeObjectURL(previewImg.src);
            previewImg.src = URL.createObjectURL(file);
            preview.hidden = false;
        }
        input.focus();
    }

    function clearFile() {
        pendingFile = null;
        if (fileInput) fileInput.value = '';
        if (preview) preview.hidden = true;
    }

    fileInput?.addEventListener('change', () => setFile(fileInput.files[0]));
    form.querySelector('[data-remove-image]')?.addEventListener('click', clearFile);

    // Paste a screenshot straight into the box
    input.addEventListener('paste', (e) => {
        const item = [...(e.clipboardData?.items || [])].find((i) => i.type.startsWith('image/'));
        if (item) { e.preventDefault(); setFile(item.getAsFile()); }
    });

    // Drag & drop onto the composer
    ['dragenter', 'dragover'].forEach((ev) => form.addEventListener(ev, (e) => { e.preventDefault(); form.classList.add('dragover'); }));
    ['dragleave', 'drop'].forEach((ev) => form.addEventListener(ev, (e) => { e.preventDefault(); form.classList.remove('dragover'); }));
    form.addEventListener('drop', (e) => setFile(e.dataTransfer?.files?.[0]));

    /* ---------- sending ---------- */
    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = input.value.trim();
        const file = pendingFile;
        if (!text && !file) return;

        const data = new FormData();
        if (text) data.append('body', text);
        if (file) data.append('image', file, file.name || 'pasted.png');

        // Show the message immediately; replace it with the saved one when the server answers.
        const localUrl = file ? URL.createObjectURL(file) : null;
        const temp = bubble({ body: text, thumb: localUrl, image: localUrl, is_admin: role === 'admin', time: '…' }, true);
        body.querySelector('.chat-empty')?.remove();
        body.appendChild(temp);
        scrollDown();
        input.value = '';
        clearFile();
        sendBtn.disabled = true;

        try {
            const res = await fetch(root.dataset.sendUrl, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: data,
            });
            if (!res.ok) {
                const err = await res.json().catch(() => ({}));
                throw new Error(Object.values(err.errors || {})[0]?.[0] || '');
            }
            const { message } = await res.json();
            temp.replaceWith(bubble(message));
            lastId = Math.max(lastId, message.id);
        } catch (err) {
            temp.remove();
            input.value = text;
            if (file) setFile(file);
            window.toast?.(err.message || t('chat_error', 'Message not sent'), 'error');
        } finally {
            if (localUrl) setTimeout(() => URL.revokeObjectURL(localUrl), 5000);
            sendBtn.disabled = false;
            input.focus();
        }
    });

    // Enter sends, Shift+Enter = new line
    input.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' && !e.shiftKey) { e.preventDefault(); form.requestSubmit(); }
    });

    /* ---------- lightbox ---------- */
    body.addEventListener('click', (e) => {
        const link = e.target.closest('[data-lightbox]');
        if (!link) return;
        e.preventDefault();
        const box = document.createElement('div');
        box.className = 'chat-lightbox';
        const img = document.createElement('img');
        img.src = link.href;
        img.alt = '';
        box.appendChild(img);
        const close = () => { box.remove(); document.removeEventListener('keydown', onKey); };
        const onKey = (ev) => ev.key === 'Escape' && close();
        box.addEventListener('click', close);
        document.addEventListener('keydown', onKey);
        document.body.appendChild(box);
    });

    document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });

    scrollDown();
    schedule();
})();
