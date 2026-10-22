@props([])

{{-- Modal preview bukti. Tombol pemicu memakai class js-view-evidence dan data-evidence-url. --}}
    {{-- MODAL LIHAT BUKTI --}}
    <div id="evidenceModal" class="fixed inset-0 z-[60] hidden bg-slate-950/60 backdrop-blur-sm p-3 sm:p-4">

        <div class="min-h-full flex items-center justify-center">
            <div
                class="modal-box w-full max-w-5xl h-[90vh] flex flex-col bg-white rounded-2xl shadow-2xl overflow-hidden">

                <div class="flex shrink-0 items-center justify-between px-5 py-4 border-b border-slate-200">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">Bukti Bug / Request</h3>
                        <p class="text-xs text-slate-500 mt-1">
                            Preview gambar atau video pendukung.
                        </p>
                    </div>

                    <button type="button" onclick="closeEvidenceModal()"
                        class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 hover:bg-slate-200 text-xl">
                        ×
                    </button>
                </div>

                {{-- TOOLBAR ZOOM (HANYA UNTUK GAMBAR) --}}
                <div id="evidenceZoomToolbar"
                    class="hidden shrink-0 items-center justify-between gap-3 px-4 sm:px-6 py-3 border-b border-slate-200 bg-white">

                    <p class="hidden sm:block text-[11px] text-slate-500">
                        Gunakan tombol, scroll, atau klik dua kali untuk zoom. Geser gambar untuk melihat bagian lain.
                    </p>

                    <div class="flex items-center gap-1.5 ml-auto">
                        <button type="button" onclick="zoomEvidenceOut()" title="Perkecil"
                            class="w-9 h-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 text-lg leading-none">
                            −
                        </button>

                        <span id="evidenceZoomLevel"
                            class="min-w-[52px] text-center text-xs font-semibold text-slate-600">100%</span>

                        <button type="button" onclick="zoomEvidenceIn()" title="Perbesar"
                            class="w-9 h-9 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 text-lg leading-none">
                            +
                        </button>

                        <button type="button" onclick="resetEvidenceZoom()" title="Reset ke ukuran awal"
                            class="px-3 h-9 rounded-lg border border-slate-200 text-slate-600 text-xs font-semibold hover:bg-slate-100">
                            Reset
                        </button>
                    </div>
                </div>

                <div id="evidenceImageStage"
                    class="flex-1 min-h-0 p-4 sm:p-6 bg-slate-50 flex items-center justify-center overflow-hidden touch-none">

                    <img id="evidenceImage" src="" alt="Bukti Bug / Request"
                        class="hidden max-w-full max-h-full object-contain rounded-xl select-none will-change-transform cursor-zoom-in">

                    <video id="evidenceVideo" controls class="hidden max-w-full max-h-full rounded-xl">
                        <source id="evidenceVideoSource" src="">
                        Browser Anda tidak mendukung video.
                    </video>

                    <p id="evidenceUnsupported" class="hidden text-sm text-slate-500">
                        Format bukti tidak dapat ditampilkan. Silakan periksa file yang diunggah.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <script>
        // ZOOM GAMBAR BUKTI
        const evidenceZoomState = {
            scale: 1,
            min: 1,
            max: 5,
            step: 0.25,
            x: 0,
            y: 0
        };

        function applyEvidenceZoom() {
            const image = document.getElementById('evidenceImage');
            const level = document.getElementById('evidenceZoomLevel');
            const stage = document.getElementById('evidenceImageStage');

            if (!image) return;

            image.style.transform =
                'translate(' + evidenceZoomState.x + 'px, ' + evidenceZoomState.y + 'px) scale(' + evidenceZoomState
                .scale + ')';

            image.style.cursor = evidenceZoomState.scale > 1 ? 'grab' : 'zoom-in';

            if (level) {
                level.textContent = Math.round(evidenceZoomState.scale * 100) + '%';
            }

            if (stage) {
                stage.style.cursor = evidenceZoomState.scale > 1 ? 'grab' : 'default';
            }
        }

        function setEvidenceZoom(scale) {
            evidenceZoomState.scale = Math.min(evidenceZoomState.max, Math.max(evidenceZoomState.min, scale));

            if (evidenceZoomState.scale === 1) {
                evidenceZoomState.x = 0;
                evidenceZoomState.y = 0;
            }

            applyEvidenceZoom();
        }

        function zoomEvidenceIn() {
            setEvidenceZoom(evidenceZoomState.scale + evidenceZoomState.step);
        }

        function zoomEvidenceOut() {
            setEvidenceZoom(evidenceZoomState.scale - evidenceZoomState.step);
        }

        function resetEvidenceZoom() {
            setEvidenceZoom(1);
        }

        function panEvidenceImage(deltaX, deltaY) {
            const stage = document.getElementById('evidenceImageStage');
            const image = document.getElementById('evidenceImage');

            if (!stage || !image || evidenceZoomState.scale <= 1) return;

            const maxX = Math.max(0, (image.clientWidth * evidenceZoomState.scale - stage.clientWidth) / 2);
            const maxY = Math.max(0, (image.clientHeight * evidenceZoomState.scale - stage.clientHeight) / 2);

            evidenceZoomState.x = Math.min(maxX, Math.max(-maxX, evidenceZoomState.x + deltaX));
            evidenceZoomState.y = Math.min(maxY, Math.max(-maxY, evidenceZoomState.y + deltaY));

            applyEvidenceZoom();
        }

        function initEvidenceZoom() {
            const stage = document.getElementById('evidenceImageStage');
            const image = document.getElementById('evidenceImage');

            if (!stage || !image) return;

            stage.addEventListener('wheel', function(event) {
                if (image.classList.contains('hidden')) return;

                event.preventDefault();

                setEvidenceZoom(evidenceZoomState.scale + (event.deltaY < 0 ? evidenceZoomState.step : -evidenceZoomState
                    .step));
            }, {
                passive: false
            });

            image.addEventListener('dblclick', function() {
                setEvidenceZoom(evidenceZoomState.scale > 1 ? 1 : 2.5);
            });

            let isDragging = false;
            let lastX = 0;
            let lastY = 0;

            stage.addEventListener('pointerdown', function(event) {
                if (evidenceZoomState.scale <= 1) return;

                isDragging = true;
                lastX = event.clientX;
                lastY = event.clientY;
                stage.setPointerCapture(event.pointerId);
                stage.style.cursor = 'grabbing';
            });

            stage.addEventListener('pointermove', function(event) {
                if (!isDragging) return;

                panEvidenceImage(event.clientX - lastX, event.clientY - lastY);
                lastX = event.clientX;
                lastY = event.clientY;
            });

            function stopDragging() {
                if (!isDragging) return;

                isDragging = false;
                stage.style.cursor = evidenceZoomState.scale > 1 ? 'grab' : 'default';
            }

            stage.addEventListener('pointerup', stopDragging);
            stage.addEventListener('pointercancel', stopDragging);
        }

        initEvidenceZoom();

        // MODAL LIHAT BUKTI
        function openEvidenceModal(url) {
            const modal = document.getElementById('evidenceModal');
            const image = document.getElementById('evidenceImage');
            const stage = document.getElementById('evidenceImageStage');
            const zoomToolbar = document.getElementById('evidenceZoomToolbar');
            const video = document.getElementById('evidenceVideo');
            const source = document.getElementById('evidenceVideoSource');
            const message = document.getElementById('evidenceUnsupported');

            if (!modal || !image || !stage || !zoomToolbar || !video || !source || !message) {
                alert('Elemen modal bukti tidak ditemukan.');
                return;
            }

            image.onload = null;
            image.onerror = null;
            video.onerror = null;

            image.classList.add('hidden');
            zoomToolbar.classList.add('hidden');
            zoomToolbar.classList.remove('flex');
            video.classList.add('hidden');
            message.classList.add('hidden');

            resetEvidenceZoom();
            image.removeAttribute('src');
            video.pause();
            source.removeAttribute('src');
            video.load();

            modal.classList.remove('hidden');
            document.body.classList.add('overflow-hidden');

            const path = new URL(url, window.location.href).pathname;
            const extension = path.split('.').pop().toLowerCase();

            const imageExtensions = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
            const videoExtensions = ['mp4', 'webm', 'mov'];

            if (imageExtensions.includes(extension)) {
                image.onload = function() {
                    image.classList.remove('hidden');
                    zoomToolbar.classList.remove('hidden');
                    zoomToolbar.classList.add('flex');
                    resetEvidenceZoom();
                };

                image.onerror = function() {
                    image.classList.add('hidden');
                    zoomToolbar.classList.add('hidden');
                    zoomToolbar.classList.remove('flex');
                    message.textContent =
                        'Gambar gagal dimuat. Periksa apakah file bukti tersedia di folder storage.';
                    message.classList.remove('hidden');
                };

                image.src = url;

            } else if (videoExtensions.includes(extension)) {
                video.onerror = function() {
                    video.classList.add('hidden');
                    message.textContent =
                        'Video gagal diputar atau formatnya tidak didukung browser.';
                    message.classList.remove('hidden');
                };

                source.src = url;
                video.load();
                video.classList.remove('hidden');

            } else {
                message.textContent = 'Format file bukti tidak didukung.';
                message.classList.remove('hidden');
            }
        }

        function closeEvidenceModal() {
            const modal = document.getElementById('evidenceModal');
            const image = document.getElementById('evidenceImage');
            const zoomToolbar = document.getElementById('evidenceZoomToolbar');
            const video = document.getElementById('evidenceVideo');
            const source = document.getElementById('evidenceVideoSource');

            modal?.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');

            if (image) {
                image.onload = null;
                image.onerror = null;
                image.removeAttribute('src');
                image.classList.add('hidden');
            }

            zoomToolbar?.classList.add('hidden');
            zoomToolbar?.classList.remove('flex');
            resetEvidenceZoom();

            if (video) {
                video.pause();
                video.onerror = null;
                video.classList.add('hidden');
            }

            source?.removeAttribute('src');
            video?.load();
        }

        // EVENT TOMBOL LIHAT BUKTI
        document.querySelectorAll('.js-view-evidence').forEach(function(button) {
            button.addEventListener('click', function() {
                const url = this.dataset.evidenceUrl;

                if (!url) {
                    alert('URL bukti tidak ditemukan.');
                    return;
                }

                openEvidenceModal(url);
            });
        });

        // TUTUP MODAL BUKTI SAAT AREA GELAP DIKLIK
        document.getElementById('evidenceModal')?.addEventListener('click', function(event) {
            if (event.target === this) {
                closeEvidenceModal();
            }
        });

        // TUTUP MODAL BUKTI DENGAN ESCAPE + ZOOM VIA KEYBOARD
        document.addEventListener('keydown', function(event) {
            const modal = document.getElementById('evidenceModal');
            const image = document.getElementById('evidenceImage');

            if (!modal || modal.classList.contains('hidden')) {
                return;
            }

            if (event.key === 'Escape') {
                closeEvidenceModal();
                return;
            }

            if (!image || image.classList.contains('hidden')) {
                return;
            }

            if (event.key === '+' || event.key === '=') {
                event.preventDefault();
                zoomEvidenceIn();
            } else if (event.key === '-') {
                event.preventDefault();
                zoomEvidenceOut();
            } else if (event.key === '0') {
                event.preventDefault();
                resetEvidenceZoom();
            }
        });
    </script>
