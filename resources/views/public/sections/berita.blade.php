{{-- resources/views/partials/berita-terbaru.blade.php --}}
<section id="pemerintahan" class="py-16 lg:py-24 bg-dark-900 text-white relative overflow-hidden">
    <div class="pointer-events-none absolute -top-32 -right-32 w-96 h-96 rounded-full bg-brand-600/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-brand-500/5 blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">

        {{-- HEADER --}}
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-12 gap-4">
            <div class="reveal" data-delay="0">
                <div class="inline-flex items-center gap-2.5 mb-3">
                    <span class="h-px w-8 bg-brand-500"></span>
                    <span class="text-brand-400 text-xs font-bold uppercase tracking-[0.2em]">Informasi Terkini</span>
                </div>
                <h2 class="text-3xl sm:text-4xl font-extrabold tracking-tight leading-tight">
                    Berita <span class="relative inline-block">
                        <span class="relative z-10">Terbaru</span>
                        <span class="absolute left-0 right-0 bottom-1 h-2.5 bg-brand-600/40 -z-0 rounded-sm"></span>
                    </span>
                </h2>
            </div>
            <a href="{{ url('berita/semua') }}"
               class="reveal inline-flex items-center gap-2 text-sm font-bold text-brand-400 hover:text-brand-300 transition group"
               data-delay="150">
                Lihat Semua Berita
                <i class="fa-solid fa-arrow-right group-hover:translate-x-1 transition"></i>
            </a>
        </div>

        {{-- GRID BERITA --}}
        @if($beritaTerbaru->isEmpty())
            <div class="text-center py-16 text-slate-400 text-sm">
                Belum ada berita yang dipublikasikan.
            </div>
        @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($beritaTerbaru as $i => $berita)
                @php
                    $published = $berita->published_at;
                    $day   = $published ? $published->format('d') : '--';
                    $month = $published ? strtoupper($published->translatedFormat('M')) : '---';
                    $readingTime = $berita->reading_time ?? 1;
                @endphp

                <article class="reveal group relative bg-dark-800 rounded-3xl overflow-hidden border border-slate-700/60 hover:border-brand-500/50 hover:shadow-2xl hover:shadow-brand-600/10 transition-all duration-500 flex flex-col"
                         data-delay="{{ 200 + ($i * 150) }}">

                    {{-- Garis aksen atas saat hover --}}
                    <span class="absolute top-0 left-0 right-0 h-0.5 bg-gradient-to-r from-brand-500 to-transparent scale-x-0 group-hover:scale-x-100 origin-left transition-transform duration-500 z-20"></span>

                    <div class="relative h-52 overflow-hidden">
                        @if($berita->thumbnail_url)
                            <img src="{{ $berita->thumbnail_url }}"
                                 alt="{{ $berita->title }}"
                                 class="w-full h-full object-cover group-hover:scale-110 transition duration-700"
                                 loading="lazy">
                        @else
                            <div class="w-full h-full bg-slate-800 flex items-center justify-center text-slate-600">
                                <i class="fa-solid fa-image text-4xl"></i>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-dark-900/80 via-transparent to-transparent"></div>

                        {{-- Badge tanggal --}}
                        <div class="absolute top-4 left-4 bg-brand-600 text-white px-3 py-1.5 rounded-xl text-center shadow-lg">
                            <span class="block text-lg font-black leading-none">{{ $day }}</span>
                            <span class="block text-[10px] font-bold uppercase tracking-wider">{{ $month }}</span>
                        </div>

                        {{-- Kategori --}}
                        @if($berita->category)
                            <span class="absolute bottom-4 left-4 px-2.5 py-1 rounded-full bg-white/10 backdrop-blur text-[10px] font-bold uppercase tracking-wider text-white border border-white/15">
                                {{ $berita->category->name }}
                            </span>
                        @endif
                    </div>

                    <div class="p-6 flex-1 flex flex-col justify-between relative">
                        <div>
                            <h3 class="text-lg font-bold text-white group-hover:text-brand-400 transition line-clamp-2 leading-snug">
                                {{ $berita->title }}
                            </h3>
                            <p class="text-slate-400 text-sm mt-3 line-clamp-3 leading-relaxed">
                                {{ \Illuminate\Support\Str::limit(strip_tags($berita->content), 140) }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between mt-5 pt-4 border-t border-slate-700/60">
                            <a href="{{ url('berita/show/' . $berita->slug) }}"
                               class="inline-flex items-center gap-1.5 text-xs font-bold text-brand-400 hover:text-brand-300 transition">
                                Baca selengkapnya
                                <i class="fa-solid fa-chevron-right text-[10px] group-hover:translate-x-1 transition"></i>
                            </a>
                            <span class="text-[10px] text-slate-500 font-medium">
                                {{ $readingTime }} menit baca
                            </span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        @endif
    </div>
</section>