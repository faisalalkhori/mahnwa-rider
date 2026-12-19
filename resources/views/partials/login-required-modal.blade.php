<div id="loginRequiredModal"
     class="fixed inset-0 z-[100] hidden items-center justify-center p-4 bg-black/75 backdrop-blur-sm"
     role="dialog"
     aria-modal="true"
     aria-labelledby="loginRequiredModalTitle">
    <div class="relative w-full max-w-md rounded-2xl bg-[#0D1323] border border-slate-800 shadow-2xl shadow-black/70 p-6 space-y-5">
        <button type="button"
                onclick="window.closeLoginRequiredModal()"
                aria-label="Tutup modal"
                class="absolute top-4 right-4 p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-slate-800/80 transition cursor-pointer">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="flex items-start gap-3.5 pr-6">
            <div class="w-10 h-10 shrink-0 rounded-xl bg-sky-500/15 border border-sky-500/30 flex items-center justify-center text-sky-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>
            <div>
                <h3 id="loginRequiredModalTitle" class="text-lg font-bold text-white">
                    Login Diperlukan
                </h3>
                <p class="text-sm text-slate-300 mt-1.5 leading-relaxed">
                    Untuk mengakses fitur ini, kamu diharuskan login terlebih dahulu.
                </p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-2">
            <button type="button"
                    onclick="window.closeLoginRequiredModal()"
                    class="px-4 py-2.5 rounded-xl bg-slate-800/90 hover:bg-slate-700 border border-slate-700/80 text-slate-200 text-sm font-semibold transition cursor-pointer">
                Batal
            </button>
            <a href="{{ Route::has('login') ? route('login') : route('admin.login') }}"
               class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 text-white text-sm font-semibold transition shadow-md shadow-sky-500/25">
                Login
            </a>
        </div>
    </div>
</div>

<script>
    (function () {
        const modal = document.getElementById('loginRequiredModal');
        if (!modal) return;

        window.openLoginRequiredModal = function () {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        };

        window.closeLoginRequiredModal = function () {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                window.closeLoginRequiredModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                window.closeLoginRequiredModal();
            }
        });
    })();
</script>
