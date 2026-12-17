/* ==========================================================================
   Storefront behaviour (vanilla JS, no jQuery needed)
   - page loader + top progress bar
   - toasts for flash messages and AJAX actions
   - AJAX add-to-cart, AJAX filters / sorting / pagination with skeletons
   - lazy image fade-in, loading state on submit buttons
   ========================================================================== */
(function () {
    'use strict';

    const APP = window.APP || { i18n: {} };
    const t = (key) => (APP.i18n && APP.i18n[key]) || key;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;

    /* ---------- loader & progress ---------- */
    const loader = document.getElementById('page-loader');
    const bar = document.getElementById('top-progress');
    window.addEventListener('load', () => loader && loader.classList.add('hidden'));
    setTimeout(() => loader && loader.classList.add('hidden'), 2500); // never block the page

    const progress = {
        start() { if (!bar) return; bar.style.opacity = 1; bar.style.width = '30%'; this.timer = setTimeout(() => (bar.style.width = '75%'), 400); },
        done() { if (!bar) return; clearTimeout(this.timer); bar.style.width = '100%'; setTimeout(() => { bar.style.opacity = 0; bar.style.width = 0; }, 300); },
    };
    window.ShopProgress = progress;

    // Show the bar when navigating away (links + normal forms).
    document.addEventListener('click', (e) => {
        const a = e.target.closest('a[href]');
        if (!a || a.target === '_blank' || e.ctrlKey || e.metaKey || a.hasAttribute('data-no-progress')) return;
        const href = a.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript')) return;
        progress.start();
    });
    window.addEventListener('pageshow', () => progress.done());

    /* ---------- toasts ---------- */
    const stack = document.createElement('div');
    stack.className = 'toast-stack';
    stack.setAttribute('aria-live', 'polite');
    document.body.appendChild(stack);

    function toast(message, type = 'success') {
        if (!message) return;
        const el = document.createElement('div');
        el.className = 'toast-item ' + type;
        el.innerHTML = '<i class="fa ' + (type === 'error' ? 'fa-exclamation-circle' : 'fa-check-circle') + '"></i><span></span>';
        el.querySelector('span').textContent = message;
        stack.appendChild(el);
        setTimeout(() => { el.classList.add('hide'); setTimeout(() => el.remove(), 300); }, 3800);
    }
    window.toast = toast;
    (APP.flash || []).forEach((f) => toast(f.message, f.type));

    /* ---------- lazy images fade-in ---------- */
    function initLazy(root = document) {
        root.querySelectorAll('img.lazy:not(.loaded)').forEach((img) => {
            if (img.complete && img.naturalWidth) img.classList.add('loaded');
            else {
                img.addEventListener('load', () => img.classList.add('loaded'), { once: true });
                img.addEventListener('error', () => img.classList.add('loaded'), { once: true });
            }
        });
    }
    initLazy();

    /* ---------- loading state on submit ---------- */
    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (form.hasAttribute('data-ajax-cart') || form.hasAttribute('data-no-loading')) return;
        if (form.dataset.confirm && !confirm(form.dataset.confirm)) { e.preventDefault(); return; }
        const btn = form.querySelector('[type="submit"]');
        if (btn) btn.classList.add('is-loading');
        progress.start();
    });

    /* ---------- AJAX add to cart ---------- */
    document.addEventListener('submit', async (e) => {
        const form = e.target.closest('form[data-ajax-cart]');
        if (!form) return;
        e.preventDefault();
        const btn = form.querySelector('[type="submit"]');
        btn && btn.classList.add('is-loading');

        try {
            const res = await fetch(form.action, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
                body: new FormData(form),
            });
            const data = await res.json().catch(() => ({}));
            toast(data.message || (res.ok ? t('added') : t('error')), res.ok ? 'success' : 'error');
            if (res.ok) {
                document.querySelectorAll('[data-cart-count]').forEach((el) => { el.textContent = data.count; el.hidden = false; });
                document.querySelectorAll('[data-cart-total]').forEach((el) => (el.textContent = data.total));
            }
        } catch (err) {
            toast(t('error'), 'error');
        } finally {
            btn && btn.classList.remove('is-loading');
            // Let the card's hover button hide again after a mouse click (keyboard users keep focus).
            if (btn && form.classList.contains('quick') && !btn.matches(':focus-visible')) btn.blur();
        }
    });

    /* ---------- AJAX product grid (filters, sort, pagination) ---------- */
    const grid = document.getElementById('product-grid');
    const filterForm = document.getElementById('filter-form');

    function skeleton(count = 6) {
        let html = '<div class="row g-3 g-md-4">';
        for (let i = 0; i < count; i++) html += '<div class="col-6 col-md-4"><div class="skeleton skeleton-card"></div></div>';
        return html + '</div>';
    }

    async function loadGrid(url, push = true) {
        if (!grid) return;
        progress.start();
        grid.innerHTML = skeleton();
        try {
            const res = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
            grid.innerHTML = await res.text();
            initLazy(grid);
            if (push) history.pushState({ grid: true }, '', url);
            grid.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (err) {
            toast(t('error'), 'error');
        } finally {
            progress.done();
        }
    }

    if (grid && filterForm) {
        const submitFilters = () => {
            const params = new URLSearchParams(new FormData(filterForm));
            [...params.keys()].forEach((k) => !params.get(k) && params.delete(k));
            loadGrid(filterForm.action + (params.toString() ? '?' + params : ''));
        };
        filterForm.addEventListener('submit', (e) => { e.preventDefault(); submitFilters(); });
        filterForm.querySelectorAll('select').forEach((s) => s.addEventListener('change', submitFilters));

        grid.addEventListener('click', (e) => {
            const link = e.target.closest('.pagination a');
            if (!link) return;
            e.preventDefault();
            loadGrid(link.href);
        });
        window.addEventListener('popstate', () => loadGrid(location.href, false));

        // two-thumb price slider
        const slider = document.querySelector('.range-slider');
        if (slider) {
            const [minR, maxR] = slider.querySelectorAll('input[type=range]');
            const minI = filterForm.querySelector('[name=min]');
            const maxI = filterForm.querySelector('[name=max]');
            const fill = slider.querySelector('.fill');
            const rtl = document.dir === 'rtl';
            let debounce;
            const paint = () => {
                const lo = Math.min(+minR.value, +maxR.value), hi = Math.max(+minR.value, +maxR.value);
                const span = (+minR.max - +minR.min) || 1;
                const start = ((lo - minR.min) / span) * 100, end = ((hi - minR.min) / span) * 100;
                fill.style[rtl ? 'right' : 'left'] = start + '%';
                fill.style.width = (end - start) + '%';
                minI.value = lo; maxI.value = hi;
                document.querySelector('[data-range-label]').textContent = APP.currency(lo) + ' – ' + APP.currency(hi);
            };
            [minR, maxR].forEach((r) => r.addEventListener('input', () => { paint(); clearTimeout(debounce); debounce = setTimeout(submitFilters, 450); }));
            paint();
        }
    }

    /* ---------- quantity steppers ---------- */
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-qty]');
        if (!btn) return;
        const input = btn.parentElement.querySelector('input');
        const next = Math.max(+input.min || 1, Math.min(+input.max || 99, (+input.value || 1) + (+btn.dataset.qty)));
        input.value = next;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    });

    /* ---------- auto-submit (e.g. cart quantities) ---------- */
    document.querySelectorAll('[data-autosubmit]').forEach((el) => {
        let timer;
        el.addEventListener('change', () => { clearTimeout(timer); timer = setTimeout(() => el.form.requestSubmit(), 500); });
    });

    /* ---------- back to top ---------- */
    const toTop = document.querySelector('.back-to-top');
    if (toTop) {
        window.addEventListener('scroll', () => toTop.classList.toggle('show', window.scrollY > 600), { passive: true });
        toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }
})();
