// resources/js/public.js

document.addEventListener('DOMContentLoaded', () => {
    
    // ==========================================
    // 1. TOGGLE NAV MOBILE
    // ==========================================
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            navMenu.classList.toggle('hidden');
            navMenu.classList.toggle('flex');
            const icon = navToggle.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });
    }

    // ==========================================
    // 2. MODAL GLOBAL (Buka & Tutup)
    // ==========================================
    window.openModal = function(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        const panel = modal.querySelector('div');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        setTimeout(() => {
            modal.classList.remove('opacity-0');
            panel.classList.remove('scale-95');
            panel.classList.add('scale-100');
        }, 10);
        document.body.style.overflow = 'hidden';
    }

    window.closeModal = function(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        const panel = modal.querySelector('div');
        modal.classList.add('opacity-0');
        panel.classList.remove('scale-100');
        panel.classList.add('scale-95');
        setTimeout(() => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }, 300);
    }

    // ==========================================
    // 3. LOGIKA BERITA (API)
    // ==========================================
    const API_URL = 'https://bondowosokab.go.id/api/news';
    let newsCache = null;

    window.bukaModalBerita = function() {
        window.openModal('modalBerita');
        if (!newsCache) {
            window.fetchNews();
        } else {
            window.renderNews();
        }
    }

    window.fetchNews = async function() {
        const modalBody = document.getElementById('modalBodyBerita');
        if (!modalBody) return; 
        
        modalBody.innerHTML = `<div class="text-center py-10 text-[#4a5b70]"><i class="fas fa-circle-notch fa-spin text-3xl text-[#f7c35c] mb-3"></i> Memuat berita terbaru…</div>`;
        
        try {
            const res = await fetch(API_URL);
            const json = await res.json();
            newsCache = json?.response?.data || [];
            window.renderNews();
        } catch (err) {
            try {
                const proxy = 'https://api.allorigins.win/raw?url=' + encodeURIComponent(API_URL);
                const res = await fetch(proxy);
                const json = await res.json();
                newsCache = json?.response?.data || [];
                window.renderNews();
            } catch (err2) {
                modalBody.innerHTML = `<div class="text-center py-10 text-[#d94f2b]"><i class="fas fa-exclamation-triangle text-3xl mb-3"></i><br>Gagal memuat berita.</div>`;
            }
        }
    }

    window.renderNews = function() {
        const modalBodyBerita = document.getElementById('modalBodyBerita');
        if (!modalBodyBerita) return;
        
        if (!newsCache || !newsCache.length) {
            modalBodyBerita.innerHTML = `<div class="text-center py-10 text-[#4a5b70]"><i class="fas fa-inbox text-3xl mb-3"></i><br>Belum ada berita.</div>`;
            return;
        }
        
        let html = '<div class="flex flex-col gap-3">';
        newsCache.forEach((item, index) => {
            const judul = escapeHtml(item.title || 'Tanpa judul');
            const kat = escapeHtml(item.category || 'Berita');
            const tgl = new Date(item.date || item.created_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
            const img = item.image ? `<img src="${item.image}" class="w-[130px] h-full object-cover shrink-0 bg-gray-200" onerror="this.style.display='none'">` : '';
            
            html += `
                <button onclick="showNewsDetail(${index})" class="cursor-pointer flex gap-4 bg-white border border-[#e3e9f1] rounded-xl overflow-hidden hover:border-[#f7c35c] hover:shadow-md transition group w-full text-left">
                    ${img}
                    <div class="py-3 pr-4 flex-1 flex flex-col justify-center">
                        <div class="flex items-center gap-2 text-[10px] uppercase font-bold text-[#7a8b9f] mb-1">
                            <span class="bg-[#0b2b4b]/10 text-[#0b2b4b] px-2 py-0.5 rounded">${kat}</span>
                            <span>${tgl}</span>
                        </div>
                        <div class="text-sm font-bold text-[#12263a] line-clamp-2 leading-snug group-hover:text-[#0b2b4b]">${judul}</div>
                        <span class="text-xs text-[#0b2b4b] font-semibold mt-1 inline-flex items-center gap-1 group-hover:text-[#d94f2b]">Baca <i class="fas fa-arrow-right"></i></span>
                    </div>
                </button>
            `;
        });
        html += '</div>';
        modalBodyBerita.innerHTML = html;
    }

    window.showNewsDetail = function(index) {
        const item = newsCache[index];
        if (!item) return;

        const modalBodyBerita = document.getElementById('modalBodyBerita');
        const tgl = new Date(item.date || item.created_at).toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'long', year: 'numeric' });
        
        const backButton = `
            <button onclick="renderNews()" class="cursor-pointer mb-4 inline-flex items-center gap-2 text-sm font-semibold text-[#0b2b4b] hover:text-[#d94f2b] transition">
                <i class="fas fa-arrow-left"></i> Kembali ke Daftar Berita
            </button>
        `;
        const imgHeader = item.image ? `<img src="${item.image}" class="w-full h-64 object-cover rounded-xl mb-6 shadow-sm" onerror="this.style.display='none'">` : '';
        const contentHtml = item.content || '<p>Konten tidak tersedia.</p>';

        modalBodyBerita.innerHTML = `
            <div class="animate-fade-in">
                ${backButton}
                ${imgHeader}
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#0b2b4b] leading-tight mb-2">${item.title}</h2>
                <div class="flex items-center gap-4 text-sm text-gray-500 mb-6 border-b border-gray-200 pb-4">
                    <span><i class="far fa-calendar-alt mr-1"></i> ${tgl}</span>
                    <span class="bg-gray-100 text-gray-600 px-2 py-0.5 rounded text-xs font-bold uppercase">${item.category || 'Berita'}</span>
                </div>
                <div class="prose prose-sm md:prose-base max-w-none text-gray-700 leading-relaxed">
                    ${contentHtml}
                </div>
                <div class="mt-8 pt-6 border-t border-gray-200 text-center">
                    <a href="${item.slug}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-[#0b2b4b]">
                        <i class="fas fa-external-link-alt"></i> Buka di Website Asli Pemkab Bondowoso
                    </a>
                </div>
            </div>
        `;
        modalBodyBerita.scrollTop = 0;
    }

    // ==========================================
    // 4. EVENT LISTENERS LAINNYA (HANYA NAVBAR & MODAL BERITA)
    // ==========================================
    
    // Menu Berita Navbar
    const menuBerita = document.getElementById('menuBerita');
    if (menuBerita) {
        menuBerita.addEventListener('click', (e) => {
            e.preventDefault();
            window.bukaModalBerita();
        });
    }

    // FAB Permintaan (Hanya untuk membuka Modal)
    const fabPermintaan = document.getElementById('fabPermintaan');
    if (fabPermintaan) {
        fabPermintaan.addEventListener('click', () => window.openModal('modalPermintaan'));
    }

    // Tutup Modal Klik Overlay
    document.querySelectorAll('.fixed.inset-0').forEach(overlay => {
        overlay.addEventListener('click', function(e) {
            if (e.target === this) {
                window.closeModal(this.id);
            }
        });
    });
});

// Helper Functions (Hanya menyisakan escapeHtml)
function escapeHtml(str) {
    return String(str).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}