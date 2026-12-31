{{-- resources/views/partials/galeri.blade.php --}}
<section id="galeri" class="py-16 lg:py-24 bg-white relative overflow-hidden">
    <div class="pointer-events-none absolute -top-32 -left-32 w-96 h-96 rounded-full bg-brand-50 blur-3xl opacity-70"></div>
    <div class="pointer-events-none absolute -bottom-32 -right-32 w-80 h-80 rounded-full bg-slate-100 blur-3xl opacity-80"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-10 gap-4">
            <div class="reveal" data-delay="0">
                <div class="inline-flex items-center gap-2.5 mb-3">
                    <span class="h-px w-8 bg-brand-600"></span>
                    <span class="text-brand-700 text-xs font-bold uppercase tracking-[0.2em]">Dokumentasi Kegiatan</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight leading-tight">
                    Galeri <span class="relative inline-block">
                        <span class="relative z-10">Desa</span>
                        <span class="absolute left-0 right-0 bottom-1 h-2.5 bg-brand-200/70 -z-0 rounded-sm"></span>
                    </span>
                </h2>
            </div>
            <p class="reveal text-sm text-slate-500" data-delay="150">
                <i class="fa-solid fa-hand-pointer text-brand-500 mr-1.5"></i>
                Klik salah satu media untuk melihat lebih besar
            </p>
        </div>

        {{-- GRID GALERI --}}
        @if($galeriHome->isEmpty())
            <div class="text-center py-16 text-slate-400 text-sm">
                Belum ada media galeri.
            </div>
        @else
        @php
            // Cari item featured (hanya 1 di DB). Kalau tidak ada, pakai item pertama.
            $featuredItem = $galeriHome->firstWhere('is_featured', true) ?? $galeriHome->first();
            $otherItems   = $galeriHome->filter(fn($i) => $i->id !== $featuredItem->id)->take(4);
        @endphp

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 auto-rows-[180px] sm:auto-rows-[220px]">

            {{-- ===== ITEM BESAR (FEATURED) ===== --}}
            @php
                $isVideo = $featuredItem->tipe === 'video';
                $thumb   = $featuredItem->thumbnail;
                $lightboxUrl  = $isVideo ? $featuredItem->embed_url : $featuredItem->file_url;
                $lightboxType = $isVideo ? 'video' : 'image';
            @endphp
            <div class="reveal reveal-scale col-span-2 row-span-2 relative rounded-3xl overflow-hidden group cursor-pointer gallery-item shadow-lg shadow-slate-900/5"
                 data-delay="200"
                 onclick="openLightbox('{{ $lightboxUrl }}', '{{ $lightboxType }}')">

                <img src="{{ $thumb }}"
                     alt="{{ $featuredItem->judul }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition duration-700"
                     loading="lazy"
                     @if($isVideo) onerror="this.onerror=null;this.src='https://img.youtube.com/vi/{{ $featuredItem->youtube_id }}/hqdefault.jpg'" @endif>

                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/10 to-transparent pointer-events-none"></div>

                {{-- Badge Utama kiri atas --}}
                <div class="absolute top-4 left-4">
                    <span class="px-2.5 py-1 rounded-full bg-brand-600 text-white text-[10px] font-bold uppercase tracking-wider shadow-lg">
                        Utama
                    </span>
                </div>

                {{-- Badge tipe kanan atas --}}
                <div class="absolute top-4 right-4">
                    @if($isVideo)
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-rose-600 text-white text-[10px] font-bold uppercase tracking-wider shadow-lg">
                            <i class="fa-solid fa-play text-[8px]"></i>
                            Video
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-600 text-white text-[10px] font-bold uppercase tracking-wider shadow-lg">
                            <i class="fa-solid fa-image text-[9px]"></i>
                            Gambar
                        </span>
                    @endif
                </div>

                {{-- Judul --}}
                <div class="absolute bottom-4 left-4 right-4 text-white">
                    <h3 class="text-base sm:text-lg font-bold leading-snug">
                        {{ $featuredItem->judul }}
                    </h3>
                </div>
            </div>

            {{-- ===== ITEM KECIL (4 buah) ===== --}}
            @foreach($otherItems as $i => $item)
                @php
                    $isVideo = $item->tipe === 'video';
                    $thumb   = $item->thumbnail;
                    $lightboxUrl  = $isVideo ? $item->embed_url : $item->file_url;
                    $lightboxType = $isVideo ? 'video' : 'image';
                @endphp
                <div class="reveal relative rounded-2xl overflow-hidden group cursor-pointer gallery-item shadow-lg shadow-slate-900/5"
                     data-delay="{{ 300 + ($i * 100) }}"
                     onclick="openLightbox('{{ $lightboxUrl }}', '{{ $lightboxType }}')">

                    <img src="{{ $thumb }}"
                         alt="{{ $item->judul }}"
                         class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                         loading="lazy"
                         @if($isVideo) onerror="this.onerror=null;this.src='https://img.youtube.com/vi/{{ $item->youtube_id }}/hqdefault.jpg'" @endif>

                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/85 via-slate-950/10 to-transparent pointer-events-none"></div>

                    {{-- Badge tipe kanan atas --}}
                    <div class="absolute top-2 right-2">
                        @if($isVideo)
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-rose-600 text-white text-[9px] font-bold uppercase tracking-wider shadow">
                                <i class="fa-solid fa-play text-[7px]"></i>
                                Video
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-blue-600 text-white text-[9px] font-bold uppercase tracking-wider shadow">
                                <i class="fa-solid fa-image text-[8px]"></i>
                                Gambar
                            </span>
                        @endif
                    </div>

                    {{-- Judul --}}
                    <div class="absolute bottom-2 left-2 right-2 text-white">
                        <h3 class="text-xs sm:text-sm font-bold leading-snug line-clamp-2">
                            {{ $item->judul }}
                        </h3>
                    </div>
                </div>
            @endforeach

        </div>
        @endif

        {{-- TOMBOL LIHAT SEMUA --}}
        @if($galeriAll->count() > 5)
        <div class="reveal mt-10 text-center" data-delay="700">
            <button onclick="openAllMedia()" class="group inline-flex items-center gap-2.5 px-7 py-3.5 rounded-full bg-slate-900 hover:bg-brand-600 text-white font-bold text-sm shadow-lg hover:shadow-brand-600/30 transition-all">
                <i class="fa-solid fa-images group-hover:scale-110 transition"></i>
                Lihat Semua Foto & Video Lainnya
                <span class="px-2 py-0.5 rounded-full bg-white/15 text-[11px]">
                    {{ $galeriAll->count() - 5 }}+
                </span>
            </button>
        </div>
        @endif
    </div>
</section>