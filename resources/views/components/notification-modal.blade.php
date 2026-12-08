{{-- Reusable notification / confirmation modal --}}
@php
    $successMsg = session('success') ?? session('status');
    $errorMsg = session('error');
    $errorList = $errors->all();
@endphp

<style>
    [x-cloak] { display: none !important; }

    .notify-success-icon {
        width: 4.75rem;
        height: 4.75rem;
        animation: notify-icon-in .34s cubic-bezier(.22, 1, .36, 1) both;
    }

    .notify-success-circle {
        fill: none;
        stroke: #10b981;
        stroke-width: 3;
        stroke-linecap: round;
        stroke-dasharray: 151;
        stroke-dashoffset: 151;
        transform-origin: 50% 50%;
        transform: rotate(-90deg);
        animation: notify-success-circle .46s cubic-bezier(.65, 0, .35, 1) forwards;
    }

    .notify-success-check {
        fill: none;
        stroke: #10b981;
        stroke-width: 3;
        stroke-linecap: round;
        stroke-linejoin: round;
        stroke-dasharray: 48;
        stroke-dashoffset: 48;
        animation: notify-success-check .26s cubic-bezier(.65, 0, .35, 1) .4s forwards;
    }

    .notify-success-text {
        opacity: 0;
        transform: translateY(6px);
        animation: notify-success-text .26s cubic-bezier(.22, 1, .36, 1) .7s forwards;
    }

    @keyframes notify-icon-in {
        from { opacity: 0; transform: scale(.92); }
        to { opacity: 1; transform: scale(1); }
    }

    @keyframes notify-success-circle { to { stroke-dashoffset: 0; } }
    @keyframes notify-success-check { to { stroke-dashoffset: 0; } }
    @keyframes notify-success-text { to { opacity: 1; transform: translateY(0); } }

    @media (prefers-reduced-motion: reduce) {
        .notify-success-icon,
        .notify-success-circle,
        .notify-success-check,
        .notify-success-text {
            animation: none !important;
        }

        .notify-success-circle,
        .notify-success-check { stroke-dashoffset: 0; }
        .notify-success-text { opacity: 1; transform: none; }
    }
</style>

<div x-data="notifyModal()" x-init="init()" x-cloak class="notify-root" @notify:confirm.window="handleConfirm($event.detail)">
    <template x-if="open">
        <div class="fixed inset-0 z-[10000] flex items-center justify-center bg-slate-950/45 p-4 sm:p-6"
             x-transition:enter="transition ease-[cubic-bezier(.22,1,.36,1)] duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click.self="close()" @keydown.escape.window="close()">

            <div role="dialog" aria-modal="true" aria-labelledby="notify-title" aria-describedby="notify-message"
                 class="w-full max-w-[26rem] overflow-hidden rounded-[28px] bg-white shadow-[0_32px_90px_-30px_rgba(15,23,42,.55)] ring-1 ring-slate-900/5"
                 x-transition:enter="transition ease-[cubic-bezier(.22,1,.36,1)] duration-200"
                 x-transition:enter-start="opacity-0 scale-[.96] translate-y-1"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0">

                <div class="h-1 w-full" :class="accentBarClass()"></div>

                <div class="max-h-[calc(100dvh-2rem)] overflow-y-auto p-6 sm:p-7">
                    <template x-if="type === 'success'">
                        <div class="flex flex-col items-center text-center">
                            <div class="notify-success-icon mb-5">
                                <svg class="h-full w-full" viewBox="0 0 52 52" aria-hidden="true">
                                    <circle class="notify-success-circle" cx="26" cy="26" r="24" />
                                    <path class="notify-success-check" d="M15 27 L23 35 L38 18" />
                                </svg>
                            </div>

                            <div class="notify-success-text w-full">
                                <h3 id="notify-title" class="text-xl font-semibold tracking-[-0.015em] text-slate-900" x-text="title"></h3>
                                <p id="notify-message" class="mx-auto mt-2 max-w-[21rem] text-sm leading-6 text-slate-500" x-text="message"></p>

                                <button type="button" @click="close()"
                                        class="mt-6 inline-flex w-full items-center justify-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-[0_10px_24px_-10px_rgba(5,150,105,.7)] transition hover:bg-emerald-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-emerald-300 focus-visible:ring-offset-2">
                                    Selesai
                                </button>
                            </div>
                        </div>
                    </template>

                    <template x-if="type !== 'success'">
                        <div>
                            <div class="flex items-start gap-4">
                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl ring-1" :class="iconWrapClass()">
                                    <template x-if="type === 'error'">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                                        </svg>
                                    </template>
                                    <template x-if="type === 'confirm'">
                                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.25">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                                        </svg>
                                    </template>
                                </div>

                                <div class="min-w-0 pt-0.5">
                                    <p class="mb-1.5 text-[11px] font-semibold uppercase tracking-[0.18em]" :class="eyebrowClass()"
                                       x-text="type === 'error' ? 'Terjadi kesalahan' : 'Konfirmasi tindakan'"></p>
                                    <h3 id="notify-title" class="text-lg font-semibold leading-6 tracking-[-0.01em] text-slate-900" x-text="title"></h3>
                                    <p id="notify-message" class="mt-1.5 text-sm leading-6 text-slate-500" x-text="message"></p>
                                </div>
                            </div>

                            <template x-if="errors && errors.length">
                                <div class="mt-4 rounded-2xl border border-rose-100 bg-rose-50/70 px-4 py-3">
                                    <ul class="space-y-1.5 text-sm leading-5 text-rose-700">
                                        <template x-for="e in errors" :key="e">
                                            <li class="flex gap-2.5">
                                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-rose-400"></span>
                                                <span x-text="e"></span>
                                            </li>
                                        </template>
                                    </ul>
                                </div>
                            </template>

                            <div class="mt-6 flex flex-col-reverse gap-2.5 sm:flex-row sm:justify-end">
                                <template x-if="type === 'confirm'">
                                    <button type="button" @click="close()"
                                            class="inline-flex w-full items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 sm:w-auto">
                                        Batal
                                    </button>
                                </template>
                                <template x-if="type === 'confirm'">
                                    <button type="button" @click="confirmYes()"
                                            class="inline-flex w-full items-center justify-center rounded-xl bg-rose-600 px-4 py-2.5 text-sm font-semibold text-white shadow-[0_10px_24px_-10px_rgba(225,29,72,.7)] transition hover:bg-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-300 focus-visible:ring-offset-2 sm:w-auto"
                                            x-text="confirmButtonText">
                                    </button>
                                </template>
                                <template x-if="type === 'error'">
                                    <button type="button" @click="close()"
                                            class="inline-flex w-full items-center justify-center rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-slate-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 focus-visible:ring-offset-2 sm:w-auto">
                                        Tutup
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>
    </template>
</div>

<script>
window.__notify = window.__notify || {
    success: @json($successMsg),
    error: @json($errorMsg),
    errors: @json($errorList),
};

function notifyModal() {
    return {
        open: false,
        type: 'success',
        title: '',
        message: '',
        errors: [],
        confirmButtonText: 'Ya, Hapus',
        _onConfirm: null,

        accentBarClass() {
            if (this.type === 'success') return 'bg-gradient-to-r from-emerald-400 via-emerald-500 to-teal-500';
            if (this.type === 'error') return 'bg-gradient-to-r from-rose-400 via-red-500 to-rose-600';
            return 'bg-gradient-to-r from-amber-300 via-orange-400 to-rose-400';
        },

        iconWrapClass() {
            if (this.type === 'error') return 'bg-rose-50 text-rose-600 ring-rose-100';
            return 'bg-amber-50 text-amber-600 ring-amber-100';
        },

        eyebrowClass() {
            return this.type === 'error' ? 'text-rose-600' : 'text-amber-600';
        },

        init() {
            const d = window.__notify || {};
            if (d.success) {
                this.show('success', 'Berhasil', d.success, []);
            } else if (d.error) {
                this.show('error', 'Gagal', d.error, []);
            } else if (d.errors && d.errors.length) {
                this.show('error', 'Gagal', 'Terjadi kesalahan:', d.errors);
            }
        },

        show(type, title, message, errors) {
            this.type = type;
            this.title = title;
            this.message = message || '';
            this.errors = errors || [];
            this.open = true;
        },

        handleConfirm(detail) {
            this.type = 'confirm';
            this.title = detail.title || 'Konfirmasi Hapus';
            this.message = detail.message || '';
            this.errors = [];
            this.confirmButtonText = detail.buttonText || 'Ya, Hapus';
            this._onConfirm = detail.onConfirm || null;
            this.open = true;
        },

        close() {
            this.open = false;
            this._onConfirm = null;
        },

        confirmYes() {
            const cb = this._onConfirm;
            this.open = false;
            this._onConfirm = null;
            if (typeof cb === 'function') cb();
        },
    };
}

window.showConfirmModal = function (message, onConfirm, title, buttonText) {
    window.dispatchEvent(new CustomEvent('notify:confirm', { detail: { message: message, onConfirm: onConfirm, title: title, buttonText: buttonText } }));
};

document.addEventListener('submit', function (e) {
    const form = e.target;
    if (!(form instanceof HTMLFormElement)) return;
    const msg = form.getAttribute('data-confirm');
    if (!msg) return;
    if (form.dataset.confirmed === '1') {
        form.dataset.confirmed = '';
        return;
    }
    e.preventDefault();
    const title = form.getAttribute('data-confirm-title');
    const buttonText = form.getAttribute('data-confirm-button');
    window.showConfirmModal(msg, function () {
        form.dataset.confirmed = '1';
        if (typeof form.requestSubmit === 'function') form.requestSubmit();
        else form.submit();
    }, title, buttonText);
}, true);

document.addEventListener('click', function (e) {
    const btn = e.target.closest('[data-confirm]');
    if (!btn || btn.tagName === 'FORM') return;
    const msg = btn.getAttribute('data-confirm');
    if (!msg) return;
    e.preventDefault();
    if (btn.dataset.confirmed === '1') { btn.dataset.confirmed = ''; return; }
    const title = btn.getAttribute('data-confirm-title');
    const buttonText = btn.getAttribute('data-confirm-button');
    window.showConfirmModal(msg, function () {
        btn.dataset.confirmed = '1';
        if (btn.type === 'submit' || btn.getAttribute('type') === 'submit') {
            const formId = btn.getAttribute('form');
            const form = formId ? document.getElementById(formId) : btn.form;
            if (form) {
                if (typeof form.requestSubmit === 'function') form.requestSubmit(btn);
                else form.submit();
            } else {
                btn.click();
            }
        } else {
            btn.click();
        }
    }, title, buttonText);
}, true);
</script>
