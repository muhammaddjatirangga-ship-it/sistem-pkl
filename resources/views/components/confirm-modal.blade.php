{{--
    Popup konfirmasi aksi (hapus / tolak).

    Pakai dengan menambahkan atribut pada <form>:
        data-confirm="Yakin ingin menghapus data ini?"
        data-confirm-title="Hapus Order?"      (opsional)
        data-confirm-ok="Ya, Hapus"            (opsional)
--}}
<div id="confirm-modal" class="cm-overlay" aria-hidden="true">
    <div class="cm-dialog" role="alertdialog" aria-modal="true" aria-labelledby="confirm-modal-title"
        aria-describedby="confirm-modal-text">

        <div class="cm-icon">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
            </svg>
        </div>

        <h2 id="confirm-modal-title" class="cm-title" data-confirm-heading>Hapus Data?</h2>
        <p id="confirm-modal-text" class="cm-text" data-confirm-text>Data yang sudah dihapus tidak dapat dikembalikan.</p>

        <div class="cm-actions">
            <button type="button" class="cm-btn" data-confirm-cancel>Batal</button>
            <button type="button" class="cm-btn cm-btn-danger" data-confirm-ok>Ya, Hapus</button>
        </div>
    </div>
</div>

<style>
    .cm-overlay {
        display: none;
        position: fixed;
        inset: 0;
        z-index: 90;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        background: rgba(15, 23, 42, .5);
        -webkit-backdrop-filter: blur(3px);
        backdrop-filter: blur(3px);
    }

    .cm-overlay.is-open {
        display: flex;
    }

    .cm-dialog {
        width: 100%;
        max-width: 22rem;
        padding: 1.35rem 1.4rem 1.15rem;
        border-radius: 14px;
        background: #fff;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, .3);
        text-align: center;
        animation: cm-muncul .16s ease-out;
    }

    @keyframes cm-muncul {
        from {
            opacity: 0;
            transform: translateY(6px) scale(.97);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    .cm-icon {
        width: 2.85rem;
        height: 2.85rem;
        margin: 0 auto .8rem;
        border-radius: 999px;
        background: #fef2f2;
        color: #dc2626;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cm-icon svg {
        width: 1.5rem;
        height: 1.5rem;
    }

    .cm-title {
        margin: 0;
        font-size: .95rem;
        font-weight: 700;
        color: #0f172a;
    }

    .cm-text {
        margin: .4rem 0 0;
        font-size: .78rem;
        line-height: 1.5;
        color: #64748b;
    }

    .cm-actions {
        display: flex;
        justify-content: center;
        gap: .5rem;
        margin-top: 1.1rem;
    }

    .cm-btn {
        min-width: 5.5rem;
        padding: .5rem 1.1rem;
        border: 1px solid #e2e8f0;
        border-radius: .45rem;
        background: #fff;
        color: #475569;
        font-size: .78rem;
        font-weight: 600;
        cursor: pointer;
        transition: background .15s, color .15s;
    }

    .cm-btn:hover {
        background: #f8fafc;
    }

    .cm-btn-danger {
        border-color: #dc2626;
        background: #dc2626;
        color: #fff;
    }

    .cm-btn-danger:hover {
        border-color: #b91c1c;
        background: #b91c1c;
    }
</style>

<script>
    (function () {
        const modal = document.getElementById('confirm-modal');

        if (!modal || modal.dataset.ready === '1') {
            return;
        }

        modal.dataset.ready = '1';

        const judul = modal.querySelector('[data-confirm-heading]');
        const teks = modal.querySelector('[data-confirm-text]');
        const tombolSetuju = modal.querySelector('[data-confirm-ok]');
        const tombolBatal = modal.querySelector('[data-confirm-cancel]');

        let formTertunda = null;
        let pemfokusSebelumnya = null;

        function bukaPopup(form) {
            formTertunda = form;
            pemfokusSebelumnya = document.activeElement;

            judul.textContent = form.dataset.confirmTitle || 'Hapus Data?';
            teks.textContent = form.dataset.confirm;
            tombolSetuju.textContent = form.dataset.confirmOk || 'Ya, Hapus';

            modal.classList.add('is-open');
            modal.setAttribute('aria-hidden', 'false');
            tombolBatal.focus();
        }

        function tutupPopup() {
            formTertunda = null;
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');

            if (pemfokusSebelumnya && typeof pemfokusSebelumnya.focus === 'function') {
                pemfokusSebelumnya.focus();
            }
        }

        document.addEventListener('submit', function (event) {
            const form = event.target;

            if (!form.matches || !form.matches('form[data-confirm]')) {
                return;
            }

            if (form.dataset.confirmDisetujui === '1') {
                delete form.dataset.confirmDisetujui;

                return;
            }

            event.preventDefault();
            event.stopPropagation();
            bukaPopup(form);
        }, true);

        tombolSetuju.addEventListener('click', function () {
            const form = formTertunda;

            if (!form) {
                return;
            }

            formTertunda = null;
            modal.classList.remove('is-open');
            modal.setAttribute('aria-hidden', 'true');
            form.dataset.confirmDisetujui = '1';

            if (typeof form.requestSubmit === 'function') {
                form.requestSubmit();
            } else {
                form.submit();
            }
        });

        tombolBatal.addEventListener('click', tutupPopup);

        modal.addEventListener('click', function (event) {
            if (event.target === modal) {
                tutupPopup();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && modal.classList.contains('is-open')) {
                event.preventDefault();
                tutupPopup();
            }
        });
    })();
</script>
