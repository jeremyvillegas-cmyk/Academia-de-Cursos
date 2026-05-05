/* ============================================================
   ui.js — utilidades de interfaz (Toast, Modal, reveal, counter,
   search, scrollToFirstError, submitWithLoading)
   No depende de frameworks. Solo Lucide para íconos opcionales.
   ============================================================ */

(function (global) {
    'use strict';

    /* ---------- Toast ---------- */
    const ICONS = {
        success: 'check-circle-2',
        danger:  'alert-circle',
        warning: 'alert-triangle',
        info:    'info',
    };

    function ensureContainer() {
        let c = document.getElementById('toastContainer');
        if (!c) {
            c = document.createElement('div');
            c.id = 'toastContainer';
            c.className = 'toast-container';
            c.setAttribute('role', 'status');
            c.setAttribute('aria-live', 'polite');
            document.body.appendChild(c);
        }
        return c;
    }

    function renderLucide(scope) {
        if (global.lucide && typeof global.lucide.createIcons === 'function') {
            try { global.lucide.createIcons(scope ? { nameAttr: 'data-lucide' } : undefined); } catch (e) {}
        }
    }

    const Toast = {
        show({ variant = 'info', title = '', message = '', duration = 4200 } = {}) {
            const container = ensureContainer();
            const card = document.createElement('div');
            card.className = 'toast-card';
            card.setAttribute('data-variant', variant);
            card.setAttribute('role', variant === 'danger' ? 'alert' : 'status');

            const iconName = ICONS[variant] || ICONS.info;
            card.innerHTML = `
                <i class="toast-icon" data-lucide="${iconName}" aria-hidden="true"></i>
                <div class="toast-body">
                    ${title ? `<div class="toast-title">${escapeHtml(title)}</div>` : ''}
                    <div class="toast-message">${escapeHtml(message)}</div>
                </div>
                <button type="button" class="toast-close" aria-label="Cerrar">
                    <i data-lucide="x" style="width:16px;height:16px;"></i>
                </button>
            `;

            container.appendChild(card);
            renderLucide(card);

            const dismiss = () => {
                if (!card.parentNode) return;
                card.classList.add('is-leaving');
                card.addEventListener('animationend', () => card.remove(), { once: true });
            };

            card.querySelector('.toast-close').addEventListener('click', dismiss);
            if (duration > 0) {
                setTimeout(dismiss, duration);
            }
            return { dismiss };
        },
    };

    function escapeHtml(str) {
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    /* ---------- Modal de confirmación ---------- */
    const Modal = {
        confirm({ title = '¿Confirmar acción?', body = 'Esta acción no se puede deshacer.', confirmLabel = 'Confirmar', cancelLabel = 'Cancelar', danger = true } = {}) {
            return new Promise((resolve) => {
                const modal = document.getElementById('confirmModal');
                if (!modal) {
                    // Fallback nativo si el partial no está cargado
                    return resolve(window.confirm(`${title}\n${body}`));
                }

                const titleEl   = modal.querySelector('#confirmModalTitle');
                const bodyEl    = modal.querySelector('#confirmModalBody');
                const acceptBtn = modal.querySelector('#confirmModalAccept');
                const cancelBtns = modal.querySelectorAll('[data-confirm-dismiss]');
                // El primero (botón) tiene el label "Cancelar"; el último (backdrop) no tiene texto.
                const cancelBtnLabel = modal.querySelector('button[data-confirm-dismiss]');

                titleEl.textContent = title;
                bodyEl.textContent = body;
                acceptBtn.textContent = confirmLabel;
                if (cancelBtnLabel) cancelBtnLabel.textContent = cancelLabel;
                acceptBtn.classList.remove('btn-primary', 'btn-danger');
                acceptBtn.classList.add(danger ? 'btn-primary' : 'btn-primary');
                if (danger) {
                    acceptBtn.style.background = 'linear-gradient(180deg, #ef4444 0%, #dc2626 100%)';
                    acceptBtn.style.borderColor = '#dc2626';
                    acceptBtn.style.boxShadow = '0 8px 24px rgba(239,68,68,.25)';
                } else {
                    acceptBtn.style.background = '';
                    acceptBtn.style.borderColor = '';
                    acceptBtn.style.boxShadow = '';
                }

                const previouslyFocused = document.activeElement;
                modal.removeAttribute('hidden');
                modal.classList.add('is-open');
                document.body.style.overflow = 'hidden';

                // Focus trap simple
                const focusable = modal.querySelectorAll('button');
                acceptBtn.focus();

                const cleanup = (result) => {
                    modal.classList.remove('is-open');
                    modal.setAttribute('hidden', '');
                    document.body.style.overflow = '';
                    acceptBtn.removeEventListener('click', onAccept);
                    cancelBtns.forEach(b => b.removeEventListener('click', onCancel));
                    document.removeEventListener('keydown', onKey);
                    if (previouslyFocused && typeof previouslyFocused.focus === 'function') {
                        previouslyFocused.focus();
                    }
                    resolve(result);
                };

                const onAccept = () => cleanup(true);
                const onCancel = () => cleanup(false);
                const onKey = (e) => {
                    if (e.key === 'Escape') onCancel();
                    if (e.key === 'Tab') {
                        const items = Array.from(focusable);
                        const idx = items.indexOf(document.activeElement);
                        if (e.shiftKey && idx <= 0) {
                            e.preventDefault();
                            items[items.length - 1].focus();
                        } else if (!e.shiftKey && idx === items.length - 1) {
                            e.preventDefault();
                            items[0].focus();
                        }
                    }
                };

                acceptBtn.addEventListener('click', onAccept);
                cancelBtns.forEach(b => b.addEventListener('click', onCancel));
                document.addEventListener('keydown', onKey);
            });
        }
    };

    /* ---------- Reveal on scroll ---------- */
    function revealOnScroll(selector = '.reveal') {
        const els = document.querySelectorAll(selector);
        if (!els.length) return;

        if (!('IntersectionObserver' in window)) {
            els.forEach(el => el.classList.add('is-visible'));
            return;
        }

        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    io.unobserve(entry.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.1 });

        els.forEach(el => io.observe(el));
    }

    /* ---------- Counter animado ---------- */
    function animateCounter(el, { duration = 800 } = {}) {
        const target = parseInt(el.dataset.target || el.textContent, 10);
        if (Number.isNaN(target)) return;
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (reduceMotion) {
            el.textContent = target;
            return;
        }
        const start = performance.now();
        const easeOut = (t) => 1 - Math.pow(1 - t, 3);
        function step(now) {
            const t = Math.min(1, (now - start) / duration);
            el.textContent = Math.round(target * easeOut(t));
            if (t < 1) requestAnimationFrame(step);
        }
        el.textContent = '0';
        requestAnimationFrame(step);
    }

    function animateCountersOnView(selector = '[data-counter]') {
        const els = document.querySelectorAll(selector);
        if (!els.length) return;
        if (!('IntersectionObserver' in window)) {
            els.forEach(el => animateCounter(el));
            return;
        }
        const io = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    io.unobserve(entry.target);
                }
            });
        }, { threshold: 0.4 });
        els.forEach(el => io.observe(el));
    }

    /* ---------- Scroll al primer error ---------- */
    function scrollToFirstError() {
        const first = document.querySelector('.is-invalid, .form-control.is-invalid, .form-select.is-invalid');
        if (!first) return;
        const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        first.scrollIntoView({
            behavior: reduceMotion ? 'auto' : 'smooth',
            block: 'center'
        });
        // Focus después del scroll
        setTimeout(() => {
            try { first.focus({ preventScroll: true }); } catch (e) { first.focus(); }
        }, reduceMotion ? 0 : 350);
    }

    /* ---------- Loading state en submit ---------- */
    function submitWithLoading(form) {
        if (!form) return;
        form.addEventListener('submit', (e) => {
            // Solo aplicar si la validación cliente pasa
            if (form.checkValidity && !form.checkValidity()) return;
            const btn = form.querySelector('button[type="submit"]');
            if (!btn || btn.disabled) return;
            btn.dataset.originalLabel = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner" aria-hidden="true"></span> <span style="margin-left:6px;">Guardando…</span>';
        });
    }

    /* ---------- Search filter genérico ---------- */
    function initSearchBox(input, items, { fields = ['title'], emptyState = null, counter = null } = {}) {
        if (!input) return;
        const box = input.closest('.search-box');
        const clearBtn = box ? box.querySelector('.search-box__clear') : null;

        const apply = () => {
            const q = input.value.trim().toLowerCase();
            if (box) box.classList.toggle('has-value', q.length > 0);
            let visible = 0;

            items.forEach((item) => {
                let match = !q;
                if (q) {
                    for (const f of fields) {
                        const v = (item.dataset[f] || '').toLowerCase();
                        if (v.includes(q)) { match = true; break; }
                    }
                }
                // Respetar otros filtros activos: usar atributo aria-hidden externo
                const externallyHidden = item.dataset.filterHidden === '1';
                const finalVisible = match && !externallyHidden;
                item.classList.toggle('is-hidden', !finalVisible);
                if (finalVisible) visible += 1;
            });

            if (emptyState) emptyState.classList.toggle('d-none', visible > 0);
            if (counter) counter.textContent = visible === 1 ? '1 curso' : `${visible} cursos`;
        };

        let timer;
        input.addEventListener('input', () => {
            clearTimeout(timer);
            timer = setTimeout(apply, 180);
        });

        if (clearBtn) {
            clearBtn.addEventListener('click', () => {
                input.value = '';
                apply();
                input.focus();
            });
        }

        apply();
        return apply;
    }

    /* ---------- Char counter ---------- */
    function initCharCounter(input, output, { min = 0 } = {}) {
        if (!input || !output) return;
        const update = () => {
            const len = input.value.length;
            const valid = len >= min;
            output.textContent = `${len} / ${min} mínimo`;
            output.classList.toggle('is-valid', valid);
        };
        input.addEventListener('input', update);
        update();
    }

    /* ---------- Public API ---------- */
    global.Toast = Toast;
    global.Modal = Modal;
    global.UI = {
        revealOnScroll,
        animateCounter,
        animateCountersOnView,
        scrollToFirstError,
        submitWithLoading,
        initSearchBox,
        initCharCounter,
    };

    /* ---------- Auto init ---------- */
    document.addEventListener('DOMContentLoaded', () => {
        revealOnScroll();
        animateCountersOnView();

        // Loading state automático en forms con .js-loading-on-submit
        document.querySelectorAll('form.js-loading-on-submit').forEach(submitWithLoading);

        // Auto scroll al primer error si existe
        if (document.querySelector('.is-invalid')) {
            // Pequeño delay para que toasts aparezcan primero
            setTimeout(scrollToFirstError, 250);
        }
    });
})(window);
