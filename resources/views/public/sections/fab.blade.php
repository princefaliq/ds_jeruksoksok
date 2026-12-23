<div class="fixed bottom-6 right-6 z-40 flex flex-col gap-3">
    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener"
       aria-label="Chat WhatsApp"
       class="w-12 h-12 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white flex items-center justify-center shadow-lg shadow-emerald-500/30 transition">
        <i class="fa-brands fa-whatsapp text-xl"></i>
    </a>

    <button id="backToTop" aria-label="Kembali ke atas"
            class="w-12 h-12 rounded-full bg-slate-900 hover:bg-brand-600 text-white flex items-center justify-center shadow-lg transition opacity-0 pointer-events-none">
        <i class="fa-solid fa-arrow-up"></i>
    </button>
</div>

<script>
    (function() {
        const btn = document.getElementById('backToTop');
        if (!btn) return;
        const toggleBtn = () => {
            if (window.scrollY > 400) {
                btn.classList.remove('opacity-0', 'pointer-events-none');
                btn.classList.add('opacity-100');
            } else {
                btn.classList.add('opacity-0', 'pointer-events-none');
                btn.classList.remove('opacity-100');
            }
        };
        window.addEventListener('scroll', toggleBtn, { passive: true });
        toggleBtn();
        btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    })();
</script>