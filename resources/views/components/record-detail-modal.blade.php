{{--
    Modal detail riwayat order. Tombol pemicu memakai class js-view-record dengan data:
    data-record-title, data-record-subtitle, data-record-badge, data-record-meta (JSON),
    data-record-body, data-record-before, data-record-after.
--}}
<div id="recordDetailModal" class="fixed inset-0 z-[60] hidden bg-slate-950/60 backdrop-blur-sm p-3 sm:p-4">
    <div class="min-h-full flex items-center justify-center">
        <div class="w-full max-w-2xl max-h-[90vh] flex flex-col bg-white rounded-2xl shadow-2xl overflow-hidden">
            <div class="flex shrink-0 items-start justify-between gap-3 px-5 py-4 border-b border-slate-200">
                <div class="min-w-0">
                    <h3 id="recordDetailTitle" class="text-lg font-bold text-slate-900">Detail Riwayat</h3>
                    <p id="recordDetailSubtitle" class="text-xs text-slate-500 mt-1"></p>
                </div>

                <button type="button" onclick="closeRecordDetail()"
                    class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 text-xl">
                    ×
                </button>
            </div>

            <div class="flex-1 min-h-0 overflow-y-auto px-5 py-4 space-y-4">
                <div id="recordDetailBadgeRow" class="hidden">
                    <span id="recordDetailBadge"
                        class="inline-flex px-2.5 py-1 rounded-full text-[10px] font-semibold bg-slate-100 text-slate-700"></span>
                </div>

                <p id="recordDetailBody"
                    class="hidden text-sm text-slate-700 whitespace-pre-line break-words"></p>

                <div id="recordDetailChange" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="rounded-xl border border-rose-100 bg-rose-50/60 px-3 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-rose-500">Sebelum</p>
                        <p id="recordDetailBefore" class="mt-1 text-sm text-slate-700 whitespace-pre-line break-words">—</p>
                    </div>

                    <div class="rounded-xl border border-emerald-100 bg-emerald-50/60 px-3 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wide text-emerald-600">Sesudah</p>
                        <p id="recordDetailAfter" class="mt-1 text-sm text-slate-700 whitespace-pre-line break-words">—</p>
                    </div>
                </div>

                <dl id="recordDetailMeta" class="hidden grid grid-cols-1 sm:grid-cols-2 gap-x-4 gap-y-3"></dl>

                <p id="recordDetailEmpty" class="hidden text-sm text-slate-500">
                    Tidak ada detail tambahan untuk aktivitas ini.
                </p>
            </div>
        </div>
    </div>
</div>

<script>
    function clearRecordDetailMeta() {
        document.getElementById('recordDetailMeta')?.replaceChildren();
    }

    function renderRecordDetailMeta(items) {
        const list = document.getElementById('recordDetailMeta');

        if (!list) {
            return;
        }

        list.replaceChildren();

        const rows = Array.isArray(items) ? items.filter((item) => item && item.label) : [];

        if (rows.length === 0) {
            list.classList.add('hidden');
            return;
        }

        rows.forEach(function(item) {
            const wrapper = document.createElement('div');

            const label = document.createElement('dt');
            label.className = 'text-[10px] font-bold uppercase tracking-wide text-slate-400';
            label.textContent = item.label;

            const value = document.createElement('dd');
            value.className = 'mt-0.5 text-sm text-slate-700 whitespace-pre-line break-words';
            value.textContent = item.value ?? '—';

            wrapper.appendChild(label);
            wrapper.appendChild(value);
            list.appendChild(wrapper);
        });

        list.classList.remove('hidden');
    }

    function openRecordDetail(trigger) {
        const modal = document.getElementById('recordDetailModal');

        if (!modal || !trigger) {
            return;
        }

        const title = document.getElementById('recordDetailTitle');
        const subtitle = document.getElementById('recordDetailSubtitle');
        const badgeRow = document.getElementById('recordDetailBadgeRow');
        const badge = document.getElementById('recordDetailBadge');
        const body = document.getElementById('recordDetailBody');
        const change = document.getElementById('recordDetailChange');
        const before = document.getElementById('recordDetailBefore');
        const after = document.getElementById('recordDetailAfter');
        const empty = document.getElementById('recordDetailEmpty');

        if (title) title.textContent = trigger.dataset.recordTitle || 'Detail Riwayat';
        if (subtitle) subtitle.textContent = trigger.dataset.recordSubtitle || '';

        if (badgeRow && badge) {
            const label = trigger.dataset.recordBadge || '';
            badge.textContent = label;
            badgeRow.classList.toggle('hidden', label === '');
        }

        if (body) {
            const value = trigger.dataset.recordBody || '';
            body.textContent = value;
            body.classList.toggle('hidden', value === '');
        }

        const oldValue = trigger.dataset.recordBefore || '';
        const newValue = trigger.dataset.recordAfter || '';
        const hasChange = oldValue !== '' || newValue !== '';

        if (change && before && after) {
            before.textContent = oldValue || '—';
            after.textContent = newValue || '—';
            change.classList.toggle('hidden', !hasChange);
        }

        let meta = [];

        try {
            meta = JSON.parse(trigger.dataset.recordMeta || '[]');
        } catch (error) {
            meta = [];
        }

        renderRecordDetailMeta(meta);

        if (empty) {
            const hasContent = (trigger.dataset.recordBody || '') !== '' ||
                hasChange ||
                (Array.isArray(meta) && meta.length > 0);

            empty.classList.toggle('hidden', hasContent);
        }

        modal.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeRecordDetail() {
        document.getElementById('recordDetailModal')?.classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
        clearRecordDetailMeta();
    }

    document.querySelectorAll('.js-view-record').forEach(function(trigger) {
        trigger.addEventListener('click', function() {
            openRecordDetail(this);
        });
    });

    document.getElementById('recordDetailModal')?.addEventListener('click', function(event) {
        if (event.target === this) {
            closeRecordDetail();
        }
    });

    document.addEventListener('keydown', function(event) {
        const modal = document.getElementById('recordDetailModal');

        if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
            closeRecordDetail();
        }
    });
</script>
