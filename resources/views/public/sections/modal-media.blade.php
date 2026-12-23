<!-- ================= MODAL SEMUA MEDIA ================= -->
<div id="allMediaModal" class="fixed inset-0 z-[90] hidden bg-slate-950/95 overflow-y-auto p-4 sm:p-8">
    <div class="max-w-6xl mx-auto bg-slate-900 rounded-3xl border border-slate-800 shadow-2xl overflow-hidden">
        <div class="sticky top-0 z-10 bg-slate-900/95 border-b border-slate-800 px-6 py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-brand-500 text-[11px] font-bold uppercase tracking-widest">Pustaka Media</span>
                <h3 class="text-xl sm:text-2xl font-extrabold text-white">Galeri Foto & Video Desa</h3>
            </div>
            <div class="flex items-center gap-3">
                <div class="flex bg-slate-800 p-1 rounded-full">
                    <button onclick="filterMedia('all', this)" class="media-filter-btn active px-4 py-1.5 rounded-full text-xs font-bold bg-brand-600 text-white transition">Semua</button>
                    <button onclick="filterMedia('image', this)" class="media-filter-btn px-4 py-1.5 rounded-full text-xs font-bold text-slate-300 hover:text-white transition">Foto</button>
                    <button onclick="filterMedia('video', this)" class="media-filter-btn px-4 py-1.5 rounded-full text-xs font-bold text-slate-300 hover:text-white transition">Video</button>
                </div>
                <button onclick="closeAllMedia()" aria-label="Tutup galeri" class="w-10 h-10 rounded-full bg-slate-800 hover:bg-rose-600 text-white flex items-center justify-center transition">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
        </div>

        <div id="mediaGrid" class="p-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">

            <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="image"
                 onclick="openLightbox('https://images.unsplash.com/photo-1590069261209-f8e9b8642343?auto=format&fit=crop&w=1600&q=80','image')">
                <img src="https://images.unsplash.com/photo-1590069261209-f8e9b8642343?auto=format&fit=crop&w=600&q=80" loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="Kantor Desa">
                <div class="gallery-title absolute bottom-0 left-0 right-0 p-3 bg-gradient-to-t from-black/80 to-transparent">
                    <span class="text-white text-xs font-bold">Kantor Desa</span>
                </div>
            </div>

            <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="image"
                 onclick="openLightbox('https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=1600&q=80','image')">
                <img src="https://images.unsplash.com/photo-1517048676732-d65bc937f952?auto=format&fit=crop&w=600&q=80" loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="Rapat Desa">
                <div class="gallery-title absolute bottom-0 left-0 right-0 p-3 bg-gradient-to-t from-black/80 to-transparent">
                    <span class="text-white text-xs font-bold">Rapat Desa</span>
                </div>
            </div>

            <!-- Video 1: hRGoq-W_wRo -->
            <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="video"
                 onclick="openLightbox('https://www.youtube.com/embed/hRGoq-W_wRo','video')">
                <img src="https://img.youtube.com/vi/hRGoq-W_wRo/maxresdefault.jpg"
                     onerror="this.onerror=null;this.src='https://img.youtube.com/vi/hRGoq-W_wRo/hqdefault.jpg'"
                     loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="Video Kegiatan">
                <div class="absolute inset-0 bg-slate-950/40 group-hover:bg-slate-950/60 flex items-center justify-center text-white">
                    <i class="fa-solid fa-circle-play text-3xl"></i>
                </div>
                <div class="gallery-title absolute bottom-0 left-0 right-0 p-3 bg-gradient-to-t from-black/80 to-transparent">
                    <span class="text-white text-xs font-bold">Video Kegiatan Desa</span>
                </div>
                <span class="absolute top-2 right-2 bg-rose-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">VIDEO</span>
            </div>

            <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="image"
                 onclick="openLightbox('https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=1600&q=80','image')">
                <img src="https://images.unsplash.com/photo-1577962917302-cd874c4e31d2?auto=format&fit=crop&w=600&q=80" loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="Survei BSPS">
                <div class="gallery-title absolute bottom-0 left-0 right-0 p-3 bg-gradient-to-t from-black/80 to-transparent">
                    <span class="text-white text-xs font-bold">Survei BSPS</span>
                </div>
            </div>

            <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="image"
                 onclick="openLightbox('https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80','image')">
                <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=600&q=80" loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="Perpustakaan">
                <div class="gallery-title absolute bottom-0 left-0 right-0 p-3 bg-gradient-to-t from-black/80 to-transparent">
                    <span class="text-white text-xs font-bold">Perpustakaan Desa</span>
                </div>
            </div>

            <!-- Video 2: TGbq1FM5tzw -->
            <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="video"
                 onclick="openLightbox('https://www.youtube.com/embed/TGbq1FM5tzw','video')">
                <img src="https://img.youtube.com/vi/TGbq1FM5tzw/maxresdefault.jpg"
                     onerror="this.onerror=null;this.src='https://img.youtube.com/vi/TGbq1FM5tzw/hqdefault.jpg'"
                     loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="Video Kegiatan 2">
                <div class="absolute inset-0 bg-slate-950/40 group-hover:bg-slate-950/60 flex items-center justify-center text-white">
                    <i class="fa-solid fa-circle-play text-3xl"></i>
                </div>
                <div class="gallery-title absolute bottom-0 left-0 right-0 p-3 bg-gradient-to-t from-black/80 to-transparent">
                    <span class="text-white text-xs font-bold">Video Kegiatan 2</span>
                </div>
                <span class="absolute top-2 right-2 bg-rose-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full">VIDEO</span>
            </div>

            <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="image"
                 onclick="openLightbox('https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1600&q=80','image')">
                <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=600&q=80" loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="Kegiatan Desa">
                <div class="gallery-title absolute bottom-0 left-0 right-0 p-3 bg-gradient-to-t from-black/80 to-transparent">
                    <span class="text-white text-xs font-bold">Kegiatan Desa</span>
                </div>
            </div>

            <div class="media-item cursor-pointer group relative aspect-square rounded-2xl overflow-hidden" data-type="image"
                 onclick="openLightbox('https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1600&q=80','image')">
                <img src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=600&q=80" loading="lazy"
                     class="w-full h-full object-cover group-hover:scale-110 transition duration-500" alt="Administrasi Desa">
                <div class="gallery-title absolute bottom-0 left-0 right-0 p-3 bg-gradient-to-t from-black/80 to-transparent">
                    <span class="text-white text-xs font-bold">Administrasi Desa</span>
                </div>
            </div>

        </div>

        <div class="p-6 text-center border-t border-slate-800">
            <button id="loadMoreBtn" onclick="loadMoreMedia()" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-brand-600 hover:bg-brand-700 text-white text-sm font-bold transition">
                <i class="fa-solid fa-arrow-down"></i> Muat Lebih Banyak
            </button>
            <p class="text-slate-300 text-xs mt-2 font-medium" id="mediaCountInfo"></p>
        </div>
    </div>
</div>

<!-- ================= LIGHTBOX ================= -->
<div id="lightbox" class="fixed inset-0 z-[100] hidden bg-slate-950/95 backdrop-blur-md items-center justify-center p-4">
    <button id="lightboxClose" aria-label="Tutup lightbox" class="absolute top-6 right-6 z-10 w-11 h-11 rounded-full bg-white/10 hover:bg-rose-600 text-white flex items-center justify-center text-xl transition">
        <i class="fa-solid fa-xmark"></i>
    </button>
    <div id="lightboxContent" class="max-w-5xl w-full flex items-center justify-center"></div>
</div>

<script>
    // ===== LIGHTBOX =====
    const lightbox = document.getElementById('lightbox');
    const lightboxContent = document.getElementById('lightboxContent');

    function openLightbox(url, type = 'image') {
        lightboxContent.innerHTML = '';
        if (type === 'video') {
            const sep = url.includes('?') ? '&' : '?';
            const videoSrc = `${url}${sep}autoplay=1&rel=0`;
            lightboxContent.innerHTML = `
                <div class="w-full aspect-video min-h-[300px] rounded-2xl overflow-hidden shadow-2xl bg-black">
                    <iframe src="${videoSrc}" class="w-full h-full" title="Video Galeri Desa"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share; fullscreen"
                        allowfullscreen referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </div>`;
        } else {
            lightboxContent.innerHTML = `<img src="${url}" class="max-w-full max-h-[85vh] rounded-2xl shadow-2xl object-contain" alt="">`;
        }
        lightbox.classList.remove('hidden');
        lightbox.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }

    function closeLightbox() {
        lightboxContent.innerHTML = '';
        lightbox.classList.add('hidden');
        lightbox.classList.remove('flex');
        document.body.style.overflow = '';
    }

    lightbox.addEventListener('click', (e) => {
        if (e.target === lightbox || e.target.closest('#lightboxClose')) closeLightbox();
    });

    // ===== MODAL SEMUA MEDIA =====
    const allMediaModal = document.getElementById('allMediaModal');
    const MEDIA_PER_PAGE = 12;
    let mediaCurrentPage = 1;
    let mediaAllItems = [];
    let mediaFilteredItems = [];

    function initMediaPagination() {
        mediaAllItems = Array.from(document.querySelectorAll('#mediaGrid .media-item'));
        mediaFilteredItems = mediaAllItems.slice();
        mediaCurrentPage = 1;
        renderMediaPage();
    }

    function renderMediaPage() {
        mediaAllItems.forEach(item => item.classList.add('hidden'));
        const start = (mediaCurrentPage - 1) * MEDIA_PER_PAGE;
        const end = start + MEDIA_PER_PAGE;
        mediaFilteredItems.slice(start, end).forEach(item => item.classList.remove('hidden'));
        updateMediaCountInfo();
    }

    function loadMoreMedia() {
        mediaCurrentPage++;
        renderMediaPage();
    }

    function updateMediaCountInfo() {
        const shown = Math.min(mediaCurrentPage * MEDIA_PER_PAGE, mediaFilteredItems.length);
        const total = mediaFilteredItems.length;
        const info = document.getElementById('mediaCountInfo');
        const btn = document.getElementById('loadMoreBtn');
        if (info) info.textContent = total > 0 ? `Menampilkan ${shown} dari ${total} media` : 'Tidak ada media';
        if (btn) {
            if (shown >= total || total === 0) btn.classList.add('hidden');
            else btn.classList.remove('hidden');
        }
    }

    function filterMedia(type, btn) {
        if (type === 'all') mediaFilteredItems = mediaAllItems.slice();
        else mediaFilteredItems = mediaAllItems.filter(item => item.dataset.type === type);
        mediaCurrentPage = 1;
        renderMediaPage();
        document.querySelectorAll('.media-filter-btn').forEach(b => {
            b.classList.remove('bg-brand-600', 'text-white');
            b.classList.add('text-slate-300');
        });
        btn.classList.add('bg-brand-600', 'text-white');
        btn.classList.remove('text-slate-300');
    }

    function openAllMedia() {
        allMediaModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        const allBtn = document.querySelector('.media-filter-btn');
        if (allBtn) {
            mediaFilteredItems = mediaAllItems.slice();
            mediaCurrentPage = 1;
            renderMediaPage();
            document.querySelectorAll('.media-filter-btn').forEach(b => {
                b.classList.remove('bg-brand-600', 'text-white');
                b.classList.add('text-slate-300');
            });
            allBtn.classList.add('bg-brand-600', 'text-white');
            allBtn.classList.remove('text-slate-300');
        }
    }

    function closeAllMedia() {
        allMediaModal.classList.add('hidden');
        document.body.style.overflow = '';
    }

    initMediaPagination();
</script>


{{-- ================= MODAL MAP ================= --}}
@if(setting('maps_embed'))
<div id="mapModal" class="fixed inset-0 z-[110] hidden bg-slate-950/95 backdrop-blur-md items-center justify-center p-4">
    <div class="max-w-4xl w-full bg-slate-900 rounded-3xl overflow-hidden border border-slate-800 shadow-2xl">
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-800">
            <div>
                <span class="text-brand-300 text-[11px] font-bold uppercase tracking-widest">Lokasi Kantor</span>
                <h3 class="text-white font-extrabold text-lg">Desa Jeruk SokSok</h3>
            </div>
            <button onclick="closeMapModal()" aria-label="Tutup peta"
                    class="w-10 h-10 rounded-full bg-slate-800 hover:bg-rose-600 text-white flex items-center justify-center transition">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="aspect-video bg-black [&_iframe]:w-full [&_iframe]:h-full [&_iframe]:border-0">
            {!! safe_maps_embed(setting('maps_embed')) !!}
        </div>
    </div>
</div>

<script>
    function openMapModal() {
        const m = document.getElementById('mapModal');
        if (!m) return;
        m.classList.remove('hidden');
        m.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    function closeMapModal() {
        const m = document.getElementById('mapModal');
        if (!m) return;
        m.classList.add('hidden');
        m.classList.remove('flex');
        document.body.style.overflow = '';
    }
    // ESC untuk tutup
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            const m = document.getElementById('mapModal');
            if (m && !m.classList.contains('hidden')) closeMapModal();
        }
    });
</script>
@endif