@once
<style>
        /* =========================================================
           HALAMAN SARAN PERBAIKAN (siswa)
           Ukuran disamakan dengan halaman Laporan Harian (font 12px, ringkas).
           Semua gaya khusus halaman ini ditulis di sini (prefix sp- dan dm-),
           jadi tidak bergantung pada hasil build Tailwind.
           ========================================================= */

        /* ---------- kartu ---------- */
        .sp-card { background: #fff; border: 1px solid #e5e7eb; border-radius: 10px; box-shadow: 0 1px 2px rgba(15, 23, 42, .04); overflow: hidden; }

        /* ---------- header kartu: judul daftar + tombol tambah ---------- */
        .sp-head { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; padding: 10px 14px; border-bottom: 1px solid #eef0f3; }
        .sp-head-title { display: flex; align-items: center; gap: 8px; font-size: 12.5px; font-weight: 600; color: #1e3a5f; }
        .sp-head-count { padding: 1px 8px; border-radius: 999px; background: #eff6ff; color: #1d4ed8; font-size: 10.5px; font-weight: 600; }
        .sp-newbtn { display: inline-flex; align-items: center; gap: 5px; padding: 6px 12px; font-size: 11.5px; font-weight: 600; color: #fff !important; background: #1769e0; border-radius: 6px; text-decoration: none; box-shadow: 0 2px 6px rgba(23, 105, 224, .25); transition: background .15s, transform .15s; }
        .sp-newbtn:hover { background: #0f55bd; transform: translateY(-1px); }

        /* ---------- filter ---------- */
        .sp-filter { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; padding: 9px 14px; background: #f8fafc; border-bottom: 1px solid #eef0f3; font-size: 12px; color: #475569; }
        .sp-search { position: relative; flex: 1 1 220px; max-width: 340px; }
        .sp-search svg { position: absolute; left: 9px; top: 50%; transform: translateY(-50%); width: 13px; height: 13px; color: #94a3b8; pointer-events: none; }
        .sp-input, .sp-select { height: 28px; font-size: 12px; color: #1f2937; background: #fff; border: 1px solid #d9dde3; border-radius: 6px; outline: none; transition: border-color .15s, box-shadow .15s; }
        .sp-input { width: 100%; padding: 0 9px 0 28px; }
        .sp-select { min-width: 140px; padding: 0 26px 0 9px; cursor: pointer; -webkit-appearance: none; -moz-appearance: none; appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%23475569' stroke-width='3' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M6 9l6 6 6-6'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right 8px center; background-size: 11px; }
        .sp-date { height: 28px; padding: 0 8px; font-family: inherit; font-size: 12px; color: #1f2937; background: #fff; border: 1px solid #d9dde3; border-radius: 6px; outline: none; transition: border-color .15s, box-shadow .15s; }
        .sp-input:focus, .sp-select:focus, .sp-date:focus { border-color: #1769e0; box-shadow: 0 0 0 3px rgba(23, 105, 224, .15); }
        .sp-show { display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
        .sp-show .sp-select { min-width: 64px; }
        .sp-gobtn { height: 28px; padding: 0 14px; border: 0; border-radius: 6px; background: #1e3a5f; color: #fff; font-size: 11.5px; font-weight: 600; cursor: pointer; transition: background .15s; }
        .sp-gobtn:hover { background: #0f2744; }
        .sp-ptbtn { display: inline-flex; align-items: center; height: 28px; padding: 0 11px; border: 1px solid #d9dde3; border-radius: 6px; background: #fff; color: #334155; font-size: 11.5px; font-weight: 600; cursor: pointer; text-decoration: none; white-space: nowrap; transition: background .15s, border-color .15s, color .15s; }
        .sp-ptbtn:hover { background: #f1f5f9; }
        .sp-ptbtn-edit { border-color: #fcd34d; background: #fffbeb; color: #b45309; }
        .sp-ptbtn-edit:hover { background: #fef3c7; }
        .sp-ptbtn-del { border-color: #fecaca; background: #fef2f2; color: #dc2626; }
        .sp-ptbtn-del:hover { background: #fee2e2; }
        .sp-ptbtn:disabled { opacity: .45; cursor: not-allowed; }
        .sp-ptbtn:disabled:hover { background: #fff; }
        .sp-ptbtn-edit:disabled:hover { background: #fffbeb; }
        .sp-ptbtn-del:disabled:hover { background: #fef2f2; }
        .sp-reset { font-size: 11.5px; color: #1769e0; text-decoration: none; }
        .sp-reset:hover { text-decoration: underline; }
        .sp-resetbtn { display: inline-flex; align-items: center; height: 28px; padding: 0 14px; border: 0; border-radius: 6px; background: #1769e0; color: #fff; font-size: 11.5px; font-weight: 600; text-decoration: none; white-space: nowrap; cursor: pointer; transition: background .15s; }
        .sp-resetbtn:hover { background: #0f55bd; }

        /* ---------- alert ---------- */
        .sp-alert { display: flex; align-items: center; gap: 8px; margin-bottom: 10px; padding: 8px 12px; border-radius: 8px; background: #ecfdf5; border: 1px solid #bbf7d0; color: #15803d; font-size: 12px; }
        .sp-alert svg { width: 14px; height: 14px; flex-shrink: 0; }

        /* ---------- tabel ---------- */
        .sp-wrap { overflow-x: auto; }
        .sp-table { width: 100%; border-collapse: collapse; font-size: 12px; line-height: 1.45; color: #475569; }
        .sp-table thead th { background: #f8fafc; color: #64748b; font-size: 10.5px; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; text-align: left; padding: 8px 10px; border-bottom: 1px solid #e5e7eb; white-space: nowrap; }
        .sp-table td { padding: 9px 10px; vertical-align: middle; border-bottom: 1px solid #f1f5f9; }
        .sp-table tbody tr:last-child td { border-bottom: 0; }
        .sp-table tbody tr { transition: background .15s; }
        .sp-table tbody tr:hover { background: #f5f9ff; }
        .sp-row-menunggu td:first-child { box-shadow: inset 3px 0 0 #a855f7; }
        .sp-row-disetujui td:first-child { box-shadow: inset 3px 0 0 #10b981; }
        .sp-row-revisi td:first-child { box-shadow: inset 3px 0 0 #f59e0b; }
        .sp-no { width: 38px; color: #94a3b8; font-weight: 600; text-align: center; }
        .sp-pt { display: inline-flex; padding: 2px 8px; border-radius: 6px; background: #eff6ff; color: #1d4ed8; font-size: 11px; font-weight: 700; white-space: nowrap; }
        .sp-fitur { font-weight: 600; color: #1f2937; min-width: 90px; word-break: break-word; }
        .sp-teks { min-width: 170px; max-width: 280px; }
        .sp-clamp { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; overflow-wrap: anywhere; }
        .sp-status { display: inline-flex; align-items: center; gap: 5px; padding: 3px 9px; border-radius: 999px; color: #fff; font-size: 10.5px; font-weight: 600; white-space: nowrap; }
        .sp-status::before { content: ""; width: 5px; height: 5px; border-radius: 50%; background: rgba(255, 255, 255, .85); }
        .sp-s-menunggu { background: #a855f7; }
        .sp-s-disetujui { background: #10b981; }
        .sp-s-revisi { background: #f59e0b; }
        .sp-oleh { white-space: nowrap; }
        .sp-oleh b { font-weight: 600; color: #334155; }
        .sp-oleh span { color: #94a3b8; font-size: 11px; }
        .sp-aksi { width: 1%; white-space: nowrap; }
        .sp-aksi-wrap { display: flex; align-items: center; justify-content: flex-end; gap: 5px; }
        .sp-aksi form { margin: 0; }
        .sp-owner { display: block; margin-top: 3px; text-align: right; font-size: 10px; color: #94a3b8; }

        /* tombol aksi */
        .sp-btn { position: relative; display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; border: 0; border-radius: 7px; cursor: pointer; text-decoration: none; transition: background .15s, color .15s, transform .12s; }
        .sp-btn svg { width: 13px; height: 13px; }
        .sp-btn:hover { transform: translateY(-1px); }
        .sp-view { background: #e0f2fe; color: #0284c7; }
        .sp-view:hover { background: #0ea5e9; color: #fff; }
        .sp-edit { background: #fef3c7; color: #d97706; }
        .sp-edit:hover { background: #f59e0b; color: #fff; }
        .sp-del { background: #fee2e2; color: #dc2626; }
        .sp-del:hover { background: #ef4444; color: #fff; }
        .sp-dot { position: absolute; top: -3px; right: -3px; width: 9px; height: 9px; border-radius: 50%; background: #f59e0b; box-shadow: 0 0 0 2px #fff; }

        /* ---------- kosong ---------- */
        .sp-empty { padding: 36px 16px; text-align: center; }
        .sp-empty-ico { width: 44px; height: 44px; margin: 0 auto 10px; border-radius: 12px; background: linear-gradient(135deg, #eff6ff, #f1f5f9); color: #60a5fa; display: flex; align-items: center; justify-content: center; }
        .sp-empty-ico svg { width: 22px; height: 22px; }
        .sp-empty h4 { margin: 0; font-size: 13px; font-weight: 600; color: #334155; }
        .sp-empty p { margin: 3px 0 0; font-size: 12px; color: #94a3b8; }

        /* ---------- footer + paginasi ---------- */
        .sp-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; padding: 9px 14px; border-top: 1px solid #eef0f3; font-size: 12px; color: #64748b; }
        .sp-pager { display: flex; flex-wrap: wrap; align-items: center; gap: 4px; }
        .sp-pg { display: inline-flex; align-items: center; justify-content: center; min-width: 26px; height: 26px; padding: 0 10px; border: 1px solid #e5e7eb; border-radius: 999px; background: #fff; color: #6b7280; font-size: 12px; text-decoration: none; transition: all .15s; }
        .sp-pg.num { padding: 0; width: 26px; }
        a.sp-pg:hover { background: #eff6ff; color: #1769e0; border-color: #bfdbfe; }
        .sp-pg.on { background: #0d6efd; border-color: #0d6efd; color: #fff; font-weight: 600; }
        .sp-pg.off { color: #c4c9d1; background: #f9fafb; }
        .sp-pg.dots { border-color: transparent; background: transparent; min-width: 14px; padding: 0 2px; }

        /* ---------- paginasi gaya Laporan Harian (dipakai x-compact-pager) ---------- */
        .lh-foot { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; padding: 10px 14px; border-top: 1px solid #eef0f3; font-size: 12px; color: #475569; }
        .lh-foot p { margin: 0; }
        .lh-pager { display: flex; flex-wrap: wrap; align-items: center; gap: 4px; }
        .lh-pg { display: inline-flex; align-items: center; justify-content: center; min-width: 28px; height: 28px; padding: 0 11px; border: 1px solid #e5e7eb; border-radius: 999px; background: #fff; color: #6b7280; font-size: 12px; text-decoration: none; transition: all .15s; }
        .lh-pg.num { padding: 0; width: 28px; }
        a.lh-pg:hover { background: #eff6ff; color: #1769e0; border-color: #bfdbfe; }
        .lh-pg.on { background: #0d6efd; border-color: #0d6efd; color: #fff; font-weight: 600; }
        .lh-pg.off { color: #c4c9d1; cursor: not-allowed; }
        .lh-dots { padding: 0 3px; color: #9ca3af; }

        /* ---------- animasi baris ---------- */
        @keyframes spRowIn { from { opacity: 0; } to { opacity: 1; } }
        .sp-table tbody tr { animation: spRowIn .35s ease both; }
        .sp-table tbody tr:nth-child(2) { animation-delay: .04s; }
        .sp-table tbody tr:nth-child(3) { animation-delay: .08s; }
        .sp-table tbody tr:nth-child(4) { animation-delay: .12s; }
        .sp-table tbody tr:nth-child(n+5) { animation-delay: .16s; }
        @media (prefers-reduced-motion: reduce) { .sp-table tbody tr { animation: none; } .sp-btn:hover, .sp-newbtn:hover { transform: none; } }

        /* =========================================================
           POP-UP DETAIL SARAN
           ========================================================= */
        .dm-overlay { display: none; position: fixed; inset: 0; z-index: 60; align-items: center; justify-content: center; padding: 1rem; background: rgba(15, 23, 42, .5); -webkit-backdrop-filter: blur(3px); backdrop-filter: blur(3px); }
        .dm-overlay.is-open { display: flex; }
        .dm-dialog { background: #fff; border-radius: 14px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, .25); width: 100%; max-width: 36rem; max-height: 88vh; overflow-y: auto; }
        .dm-head { position: sticky; top: 0; z-index: 1; background: #fff; display: flex; align-items: center; justify-content: space-between; padding: .75rem 1.1rem; border-bottom: 1px solid #f1f5f9; }
        .dm-title { margin: 0; font-size: .9rem; font-weight: 700; color: #0f172a; }
        .dm-x { width: 1.7rem; height: 1.7rem; border: 0; border-radius: .45rem; background: transparent; color: #94a3b8; cursor: pointer; display: flex; align-items: center; justify-content: center; }
        .dm-x:hover { background: #f1f5f9; color: #475569; }
        .dm-body { padding: 1.1rem; display: flex; flex-direction: column; gap: 1rem; }
        .dm-who { display: flex; align-items: center; gap: .65rem; }
        .dm-avatar { width: 2.1rem; height: 2.1rem; border-radius: 9999px; background: linear-gradient(135deg, #60a5fa, #2563eb); color: #fff; font-weight: 700; font-size: .78rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .dm-name { margin: 0; font-size: .8rem; font-weight: 600; color: #1e293b; }
        .dm-meta { margin: 0; font-size: .7rem; color: #94a3b8; }
        .dm-badge { margin-left: auto; display: inline-flex; padding: .28rem .65rem; border-radius: 999px; font-size: .68rem; font-weight: 600; color: #fff; white-space: nowrap; }
        .dm-badge-menunggu { background: #a855f7; }
        .dm-badge-disetujui { background: #10b981; }
        .dm-badge-revisi { background: #f59e0b; }
        .dm-grid { display: grid; grid-template-columns: 1fr 1fr; gap: .85rem; }
        .dm-label { margin: 0 0 .3rem; font-size: .66rem; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: .05em; }
        .dm-text { margin: 0; font-size: .8rem; color: #475569; line-height: 1.6; white-space: pre-line; overflow-wrap: anywhere; }
        .dm-chip { display: inline-flex; padding: .2rem .55rem; border-radius: .45rem; background: #eff6ff; color: #1d4ed8; font-size: .7rem; font-weight: 700; }
        .dm-fitur { margin: 0; font-size: .8rem; font-weight: 600; color: #1e293b; }
        .dm-section { border-top: 1px solid #f1f5f9; padding-top: 1rem; }
        .dm-section-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: .65rem; }
        .dm-section-title { margin: 0; font-size: .8rem; font-weight: 600; color: #334155; }
        .dm-count { padding: .15rem .55rem; border-radius: 9999px; background: #f1f5f9; color: #64748b; font-size: .68rem; font-weight: 500; }
        .dm-note { border: 1px solid #e2e8f0; border-radius: .65rem; padding: .8rem; margin-bottom: .6rem; background: rgba(248, 250, 252, .6); }
        .dm-note-head { display: flex; align-items: center; gap: .6rem; }
        .dm-note-avatar { width: 1.9rem; height: 1.9rem; border-radius: 9999px; background: #dbeafe; color: #2563eb; font-weight: 700; font-size: .75rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .dm-note-body { margin-top: .6rem; background: #fff; border: 1px solid #e2e8f0; border-radius: .45rem; padding: .6rem .8rem; }
        .dm-empty { margin: 0; padding: 1rem; font-size: .78rem; color: #94a3b8; text-align: center; border: 1px dashed #e2e8f0; border-radius: .65rem; }
        .dm-actions { display: flex; justify-content: flex-end; }
        .dm-btn { padding: .5rem 1.1rem; border: 1px solid #e2e8f0; border-radius: .45rem; background: #fff; color: #475569; font-size: .78rem; font-weight: 600; cursor: pointer; }
        .dm-btn:hover { background: #f8fafc; }
        .dm-input { width: 100%; min-height: 74px; padding: .6rem .75rem; font-size: .8rem; line-height: 1.6; color: #334155; background: #fff; border: 1px solid #e2e8f0; border-radius: .5rem; outline: none; resize: vertical; transition: border-color .15s, box-shadow .15s; }
        .dm-input::placeholder { color: #94a3b8; }
        .dm-input:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, .15); }
        .dm-submit { padding: .5rem 1.1rem; border: 0; border-radius: .45rem; background: #2563eb; color: #fff; font-size: .78rem; font-weight: 600; cursor: pointer; transition: background .15s; }
        .dm-submit:hover { background: #1d4ed8; }
        .dm-error { margin: .35rem 0 0; font-size: .72rem; color: #dc2626; }
        .dm-hidden { display: none !important; }

        /* ---------- riwayat catatan + form review PM ---------- */
        .dm-note-top { display: flex; align-items: flex-start; justify-content: space-between; gap: .6rem; }
        .dm-tools { display: flex; align-items: center; gap: .3rem; flex-shrink: 0; }
        .dm-tool { display: inline-flex; align-items: center; justify-content: center; width: 1.85rem; height: 1.85rem; border: 0; border-radius: .5rem; cursor: pointer; transition: background .15s, color .15s; }
        .dm-tool svg { width: 13px; height: 13px; }
        .dm-tool-edit { background: #eff6ff; color: #2563eb; }
        .dm-tool-edit:hover { background: #dbeafe; }
        .dm-tool-del { background: #fef2f2; color: #dc2626; }
        .dm-tool-del:hover { background: #fee2e2; }
        .dm-badge-me { margin-left: .3rem; padding: .1rem .45rem; border-radius: 9999px; background: #dbeafe; color: #2563eb; font-size: .62rem; font-weight: 700; vertical-align: middle; }
        .dm-note-edit { margin-top: .6rem; }
        .dm-field-label { display: block; margin: 0 0 .35rem; font-size: .72rem; font-weight: 600; color: #475569; }
        .dm-label-hint { font-weight: 400; color: #94a3b8; }
        .dm-req { color: #f43f5e; }
        .dm-select { width: 100%; height: 2.4rem; padding: 0 2.2rem 0 .7rem; font-size: .8rem; color: #334155; background: #fff; border: 1px solid #e2e8f0; border-radius: .5rem; cursor: pointer; outline: none; -webkit-appearance: none; -moz-appearance: none; appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='%23475569'%3E%3Cpath d='M4 8h16l-8 9z'/%3E%3C/svg%3E");
            background-repeat: no-repeat; background-position: right .8rem center; background-size: 10px; transition: border-color .15s, box-shadow .15s; }
        .dm-select:focus { border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37, 99, 235, .15); }
        .dm-hint { display: flex; align-items: flex-start; gap: .35rem; margin: .85rem 0 0; font-size: .72rem; color: #94a3b8; }
        .dm-alert { margin-bottom: .85rem; padding: .6rem .75rem; border-radius: .6rem; background: #fff1f2; border: 1px solid #fecdd3; color: #b91c1c; font-size: .74rem; }
        .dm-alert ul { margin: 0; padding-left: 1rem; }
        @media (max-width: 480px) { .dm-grid { grid-template-columns: 1fr; } }

        /* =========================================================
           TAMBAHAN: chip, status order, dan kontrol update
           (dipakai halaman Bug / Request PM & Programmer)
           ========================================================= */

        .sp-table-wide { min-width: 1080px; }
        .sp-order-no { font-weight: 700; color: #1d4ed8; white-space: nowrap; }
        .sp-muted { color: #94a3b8; }
        .sp-nowrap { white-space: nowrap; }

        .sp-chip { display: inline-flex; align-items: center; padding: 2px 8px; border-radius: 6px; background: #f1f5f9; color: #475569; font-size: 11px; font-weight: 700; white-space: nowrap; }
        .sp-chip-blue { background: #eff6ff; color: #1d4ed8; }
        .sp-chip-amber { background: #fef3c7; color: #b45309; }
        .sp-chip-rose { background: #ffe4e6; color: #be123c; }

        .sp-row-ongoing td:first-child { box-shadow: inset 3px 0 0 #f59e0b; }
        .sp-row-commit td:first-child { box-shadow: inset 3px 0 0 #6366f1; }
        .sp-row-dev td:first-child { box-shadow: inset 3px 0 0 #3b82f6; }
        .sp-row-live td:first-child { box-shadow: inset 3px 0 0 #10b981; }
        .sp-row-done td:first-child { box-shadow: inset 3px 0 0 #94a3b8; }
        .sp-row-on-progress td:first-child { box-shadow: inset 3px 0 0 #0ea5e9; }
        .sp-row-bug td:first-child { box-shadow: inset 3px 0 0 #e11d48; }
        .sp-row-overdue td:first-child { box-shadow: inset 3px 0 0 #dc2626; }
        .sp-row-qc-reject td:first-child { box-shadow: inset 3px 0 0 #f97316; }
        .sp-row-on-qc td:first-child { box-shadow: inset 3px 0 0 #8b5cf6; }
        .sp-row-ditolak td:first-child { box-shadow: inset 3px 0 0 #ef4444; }
        .sp-row-belum td:first-child { box-shadow: inset 3px 0 0 #94a3b8; }

        .sp-s-ongoing { background: #f59e0b; }
        .sp-s-commit { background: #6366f1; }
        .sp-s-dev { background: #3b82f6; }
        .sp-s-live { background: #10b981; }
        .sp-s-on-progress { background: #0ea5e9; }
        .sp-s-done { background: #10b981; }
        .sp-s-bug { background: #e11d48; }
        .sp-s-overdue { background: #dc2626; }
        .sp-s-qc-reject { background: #f97316; }
        .sp-s-on-qc { background: #8b5cf6; }
        .sp-s-belum { background: #94a3b8; }


    </style>
@endonce
