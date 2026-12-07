@props(['saran', 'canReview' => false, 'reviewerLabel' => 'Pembimbing'])

{{-- =====================================================
     POP-UP DETAIL SARAN, RIWAYAT CATATAN & UBAH STATUS
     - canReview = false : hanya dibaca (siswa / programmer)
     - canReview = true  : PM bisa kelola catatan sendiri + ubah status
====================================================== --}}
@foreach ($saran as $item)

    @php
        $badgeClass = match ($item->status) {
            'disetujui' => 'dm-badge-disetujui',
            'perlu_revisi' => 'dm-badge-revisi',
            default => 'dm-badge-menunggu',
        };

        $semuaCatatan = $item->catatanPembimbing->sortByDesc('updated_at')->values();
        $catatanku = $canReview ? $semuaCatatan->firstWhere('pembimbing_id', auth()->id()) : null;

        // Modal mana yang baru saja gagal disimpan, supaya pesan error
        // dan isian lama hanya tampil di modal yang bersangkutan.
        $isFailedCard = $canReview && (string) old('saran_id') === (string) $item->id;
        $selectedStatus = $isFailedCard ? old('status', $item->status) : $item->status;
        $statusFormError = $isFailedCard && ($errors->has('status') || $errors->has('catatan_baru'));

        // Bintang "wajib" muncul kalau status akan BERUBAH menjadi Perlu Revisi.
        $catatanWajib = $selectedStatus === 'perlu_revisi'
            && $item->status !== 'perlu_revisi'
            && ! $catatanku;
    @endphp

    <div id="detail-{{ $item->id }}" class="dm-overlay"
        onclick="if (event.target === this) closeDetail({{ $item->id }})">

        <div class="dm-dialog" role="dialog" aria-modal="true" aria-label="Detail saran perbaikan">

            <div class="dm-head">
                <h3 class="dm-title">Detail Saran Perbaikan</h3>
                <button type="button" class="dm-x" onclick="closeDetail({{ $item->id }})" aria-label="Tutup">
                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6L6 18" />
                    </svg>
                </button>
            </div>

            <div class="dm-body">

                <div class="dm-who">
                    <div class="dm-avatar">{{ strtoupper(substr($item->user->name ?? '-', 0, 1)) }}</div>
                    <div>
                        <p class="dm-name">{{ $item->user->name ?? '-' }}</p>
                        <p class="dm-meta">{{ $item->user->kelompok ?? '-' }} &bull; {{ $item->created_at->diffForHumans() }}</p>
                    </div>
                    <span class="dm-badge {{ $badgeClass }}">{{ $item->statusLabel() }}</span>
                </div>

                <div class="dm-grid">
                    <div>
                        <p class="dm-label">PT</p>
                        <span class="dm-chip">{{ $item->pt }}</span>
                    </div>
                    <div>
                        <p class="dm-label">Fitur</p>
                        <p class="dm-fitur">{{ $item->fitur }}</p>
                    </div>
                </div>

                <div>
                    <p class="dm-label">Temuan / Issue</p>
                    <p class="dm-text">{{ $item->temuan }}</p>
                </div>

                <div>
                    <p class="dm-label">Saran Perbaikan</p>
                    <p class="dm-text">{{ $item->saran }}</p>
                </div>

                @if ($item->reviewer)
                    <p class="dm-meta">
                        Terakhir direview oleh {{ $item->reviewer->name }}
                        pada {{ $item->reviewed_at?->translatedFormat('d M Y, H:i') }}
                    </p>
                @endif


                {{-- =========================================
                     RIWAYAT CATATAN PEMBIMBING
                ========================================== --}}
                <div class="dm-section">

                    <div class="dm-section-head">
                        <p class="dm-section-title">{{ $canReview ? 'Riwayat Catatan PM' : 'Catatan ' . $reviewerLabel }}</p>
                        <span class="dm-count">{{ $semuaCatatan->count() }} Catatan</span>
                    </div>

                    @forelse ($semuaCatatan as $note)

                        @php
                            $isMine = $note->pembimbing_id == auth()->id();
                            $editFailed = $canReview && $isMine && $isFailedCard && $errors->has('catatan_edit');
                        @endphp

                        <div class="dm-note">

                            <div class="dm-note-top">

                                <div class="dm-note-head">
                                    <div class="dm-note-avatar">{{ strtoupper(substr($note->pembimbing->name ?? 'P', 0, 1)) }}</div>
                                    <div>
                                        <p class="dm-name">
                                            {{ $note->pembimbing->name ?? 'Pembimbing' }}
                                            @if ($canReview && $isMine)
                                                <span class="dm-badge-me">Anda</span>
                                            @endif
                                        </p>
                                        <p class="dm-meta">{{ $note->updated_at->format('d/m/Y H:i') }}</p>
                                    </div>
                                </div>

                                {{-- Edit & hapus hanya untuk catatan milik sendiri --}}
                                @if ($canReview && $isMine)
                                    <div class="dm-tools">

                                        <button type="button" class="dm-tool dm-tool-edit"
                                            onclick="toggleEditNote({{ $note->id }})" title="Edit catatan"
                                            aria-label="Edit catatan">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M11 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2v-5" />
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M18.5 2.5a2.12 2.12 0 013 3L12 15l-4 1 1-4 9.5-9.5z" />
                                            </svg>
                                        </button>

                                        <form method="POST"
                                            action="{{ route('pembimbing.saran.catatan.delete', $item) }}"
                                            data-confirm="Hapus catatan Anda?" data-confirm-title="Hapus Catatan?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dm-tool dm-tool-del" title="Hapus catatan"
                                                aria-label="Hapus catatan">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M6 7h12M9 7V5a1 1 0 011-1h4a1 1 0 011 1v2m2 0-1 13a2 2 0 01-2 2H9a2 2 0 01-2-2L6 7h12z" />
                                                </svg>
                                            </button>
                                        </form>

                                    </div>
                                @endif

                            </div>

                            {{-- Isi catatan --}}
                            <div id="note-view-{{ $note->id }}"
                                class="dm-note-body {{ $editFailed ? 'dm-hidden' : '' }}">
                                <p class="dm-text">{{ $note->catatan }}</p>
                            </div>

                            {{-- Form edit (hanya pemilik catatan) --}}
                            @if ($canReview && $isMine)
                                <form id="note-edit-{{ $note->id }}" method="POST"
                                    action="{{ route('pembimbing.saran.catatan.update', $item) }}"
                                    class="dm-note-edit {{ $editFailed ? '' : 'dm-hidden' }}">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="saran_id" value="{{ $item->id }}">

                                    <textarea name="catatan_edit" rows="3"
                                        class="dm-input">{{ $editFailed ? old('catatan_edit') : $note->catatan }}</textarea>

                                    @if ($editFailed)
                                        <p class="dm-error">{{ $errors->first('catatan_edit') }}</p>
                                    @endif

                                    <div class="dm-actions" style="margin-top: .5rem; gap: .5rem;">
                                        <button type="button" class="dm-btn"
                                            onclick="toggleEditNote({{ $note->id }})">Batal</button>
                                        <button type="submit" class="dm-submit">Simpan Perubahan</button>
                                    </div>
                                </form>
                            @endif

                        </div>

                    @empty

                        <p class="dm-empty">{{ $canReview ? 'Belum ada catatan dari PM.' : 'Belum ada catatan dari ' . $reviewerLabel . '.' }}</p>

                    @endforelse

                </div>


                {{-- =========================================
                     FORM UBAH STATUS (khusus PM)
                ========================================== --}}
                @if ($canReview)

                    @if ($statusFormError)
                        <div class="dm-alert">
                            <ul>
                                @if ($errors->has('status'))
                                    <li>{{ $errors->first('status') }}</li>
                                @endif
                                @if ($errors->has('catatan_baru'))
                                    <li>{{ $errors->first('catatan_baru') }}</li>
                                @endif
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('pembimbing.saran.updateStatus', $item) }}"
                        class="dm-section" data-saran-form data-current-status="{{ $item->status }}">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="saran_id" value="{{ $item->id }}">

                        <div>
                            <label class="dm-field-label" for="status-{{ $item->id }}">Ubah status</label>

                            <select id="status-{{ $item->id }}" name="status" class="dm-select status-select">
                                <option value="menunggu_review" @selected($selectedStatus === 'menunggu_review')>Menunggu Review</option>
                                <option value="disetujui" @selected($selectedStatus === 'disetujui')>Disetujui</option>
                                <option value="perlu_revisi" @selected($selectedStatus === 'perlu_revisi')>Perlu Revisi</option>
                            </select>
                        </div>

                        @if (! $catatanku)

                            {{-- PM ini belum punya catatan: boleh menulis catatan pertamanya di sini --}}
                            <div style="margin-top: .85rem;">
                                <label class="dm-field-label" for="catatan-{{ $item->id }}">
                                    Catatan untuk tester
                                    <span class="catatan-required dm-req {{ $catatanWajib ? '' : 'dm-hidden' }}">*</span>
                                    <span class="dm-label-hint">(wajib jika status Perlu Revisi)</span>
                                </label>

                                <textarea id="catatan-{{ $item->id }}" name="catatan_baru" rows="3" class="dm-input"
                                    placeholder="Tulis catatan untuk tester...">{{ $isFailedCard ? old('catatan_baru') : '' }}</textarea>
                            </div>

                        @else

                            <p class="dm-hint">
                                Kamu sudah menulis catatan untuk saran ini. Ubah atau hapus lewat ikon pada catatan
                                "Anda" di atas.
                            </p>

                        @endif

                        <div class="dm-actions" style="margin-top: 1rem; gap: .5rem;">
                            <button type="button" class="dm-btn" onclick="closeDetail({{ $item->id }})">Batal</button>
                            <button type="submit" class="dm-submit">Simpan</button>
                        </div>

                    </form>

                @else

                    <div class="dm-actions">
                        <button type="button" class="dm-btn" onclick="closeDetail({{ $item->id }})">Tutup</button>
                    </div>

                @endif

            </div>

        </div>

    </div>

@endforeach

@once
    <script>
        function openDetail(id) {
            var modal = document.getElementById('detail-' + id);
            if (!modal) return;
            modal.classList.add('is-open');
            document.body.style.overflow = 'hidden';
        }

        function closeDetail(id) {
            var modal = document.getElementById('detail-' + id);
            if (!modal) return;
            modal.classList.remove('is-open');
            document.body.style.overflow = '';
        }

        // Tutup pop-up dengan tombol Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                document.querySelectorAll('.dm-overlay.is-open').forEach(function (modal) {
                    modal.classList.remove('is-open');
                });
                document.body.style.overflow = '';
            }
        });
    </script>
@endonce

@if ($canReview)
    @once
        <script>
            // Buka/tutup form edit pada catatan milik sendiri
            function toggleEditNote(id) {
                var view = document.getElementById('note-view-' + id);
                var edit = document.getElementById('note-edit-' + id);

                if (view) view.classList.toggle('dm-hidden');
                if (edit) edit.classList.toggle('dm-hidden');
            }

            // Tanda bintang "wajib" mengikuti pilihan status
            // (hanya ada kalau pembimbing ini belum punya catatan di saran tersebut)
            document.querySelectorAll('[data-saran-form]').forEach(function (form) {
                var select = form.querySelector('.status-select');
                var star = form.querySelector('.catatan-required');
                var current = form.getAttribute('data-current-status');

                if (!select || !star) return;

                select.addEventListener('change', function () {
                    var wajib = select.value === 'perlu_revisi' && current !== 'perlu_revisi';
                    star.classList.toggle('dm-hidden', !wajib);
                });
            });
        </script>
    @endonce

    @php
        // Buka lagi modal setelah validasi gagal, atau setelah edit/hapus/tambah catatan
        $reopenId = ($errors->any() && old('saran_id'))
            ? (int) old('saran_id')
            : (int) session('reopen_modal');
    @endphp

    @if ($reopenId)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                openDetail({{ $reopenId }});
            });
        </script>
    @endif
@endif
