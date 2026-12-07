@once
    <div id="sidebar-lock-toast"
        class="fixed bottom-5 left-1/2 -translate-x-1/2 z-[70] hidden items-center gap-2.5 px-4 py-2.5 rounded-xl bg-slate-900 text-white text-xs shadow-xl shadow-slate-900/30 transition"
        role="status" aria-live="polite">

        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0 text-amber-400" fill="none"
            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <rect x="5" y="11" width="14" height="10" rx="2" />
            <path stroke-linecap="round" d="M8 11V7a4 4 0 018 0v4" />
        </svg>

        <span data-toast-message></span>
    </div>

    <script>
        (function () {
            const toast = document.getElementById('sidebar-lock-toast');

            if (!toast) {
                return;
            }

            let timer;

            document.addEventListener('click', function (event) {
                const tombol = event.target.closest('[data-locked-menu]');

                if (!tombol) {
                    return;
                }

                toast.querySelector('[data-toast-message]').textContent =
                    'Menu ' + tombol.dataset.lockedMenu + ' tidak dapat diakses. Hanya untuk ' +
                    tombol.dataset.lockedRoles + '.';

                toast.classList.remove('hidden');
                toast.classList.add('flex');

                clearTimeout(timer);
                timer = setTimeout(function () {
                    toast.classList.add('hidden');
                    toast.classList.remove('flex');
                }, 3200);
            });
        })();
    </script>
@endonce
