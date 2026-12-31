{{-- resources/views/partials/profil.blade.php --}}
<section id="profil" class="py-16 lg:py-28 bg-white relative overflow-hidden">
    <div class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-brand-50 blur-3xl opacity-70"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-24 w-80 h-80 rounded-full bg-slate-100 blur-3xl opacity-80"></div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

            {{-- KIRI --}}
            <div class="lg:col-span-7 relative">
                <i class="fa-solid fa-quote-left absolute -top-10 -left-4 text-[10rem] leading-none text-brand-500/10 select-none pointer-events-none"></i>

                <div class="relative space-y-5">
                    <div class="reveal-left" data-delay="0">
                        <div class="inline-flex items-center gap-2.5">
                            <span class="h-px w-8 bg-brand-600"></span>
                            <span class="text-brand-700 text-xs font-bold uppercase tracking-[0.2em]">
                                {{ $profil->judul_atas }}
                            </span>
                        </div>
                    </div>

                    <h2 class="reveal-left text-3xl sm:text-4xl lg:text-[2.75rem] font-extrabold text-slate-900 tracking-tight leading-tight" data-delay="100">
                        {{ $profil->judul_utama }}
                        <span class="text-brand-600">{{ $profil->judul_highlight }}</span>
                    </h2>

                    <div class="prose prose-slate max-w-none text-slate-600 leading-relaxed space-y-4 text-sm sm:text-base reveal-left" data-delay="200">
                        {!! $profil->konten !!}
                    </div>

                    {{-- Kutipan C --}}
                    <div class="reveal-left relative mt-6 bg-white rounded-2xl shadow-[0_10px_30px_-10px_rgba(6,78,59,0.15)] border border-slate-100 p-5 sm:p-6" data-delay="500">
                        <div class="flex items-start gap-4">
                            <div class="shrink-0 w-10 h-10 rounded-full bg-brand-600 flex items-center justify-center text-white shadow-lg shadow-brand-600/30">
                                <i class="fa-solid fa-quote-left text-sm"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-slate-800 italic font-medium text-sm sm:text-base leading-relaxed">
                                    {{ $profil->kutipan_penutup }}
                                </p>
                                <div class="flex items-center gap-2 mt-3">
                                    <span class="h-px w-6 bg-brand-600"></span>
                                    <span class="text-xs font-bold uppercase tracking-wider text-brand-700">
                                        {{ $profil->nama_kepala_desa }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- KANAN --}}
            <div class="lg:col-span-5 relative">
                <div class="reveal-right relative max-w-sm mx-auto">
                    <div class="relative pb-9">
                        <div class="relative">
                            <div class="absolute inset-0 translate-x-3 translate-y-3 rounded-[2.25rem] border border-brand-200/70 bg-brand-50/40 -z-10 pointer-events-none"></div>

                            <div class="relative rounded-[2.25rem] overflow-hidden shadow-[0_25px_50px_-12px_rgba(15,23,42,0.25)] bg-slate-100 aspect-[4/5] ring-1 ring-slate-900/5">
                                @if($profil->foto_kepala_desa)
                                    <img src="{{ Storage::disk('public')->url($profil->foto_kepala_desa) }}"
                                         alt="{{ $profil->nama_kepala_desa }} — {{ $profil->jabatan }}"
                                         class="w-full h-full object-cover object-top saturate-[1.04]">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-slate-200 text-slate-400">
                                        <i class="fa-solid fa-user text-6xl"></i>
                                    </div>
                                @endif

                                <div class="absolute top-4 right-4 w-10 h-10 border-t-2 border-r-2 border-white/60 rounded-tr-2xl pointer-events-none"></div>
                                <div class="absolute inset-x-0 bottom-0 h-28 bg-gradient-to-t from-slate-950/60 to-transparent pointer-events-none"></div>
                            </div>
                        </div>

                        {{-- KARTU NAMA --}}
                        <div class="absolute bottom-0 inset-x-0 mx-auto -translate-y-1/2 z-10 w-[82%] max-w-[17rem]">
                            <div class="relative bg-brand-600 text-white rounded-2xl px-5 py-3.5 shadow-[0_18px_35px_-10px_rgba(6,78,59,0.55)] ring-1 ring-white/10">
                                <span class="absolute top-0 left-5 right-5 h-px bg-gradient-to-r from-transparent via-white/50 to-transparent"></span>
                                <div class="flex items-center gap-3">
                                    <span class="w-1 h-9 rounded-full bg-white/40 shrink-0"></span>
                                    <div class="min-w-0 text-left">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-white/80 mb-0.5">
                                            {{ $profil->jabatan }}
                                        </p>
                                        <h3 class="text-base sm:text-lg font-extrabold tracking-wide text-white leading-tight truncate">
                                            {{ $profil->nama_kepala_desa }}
                                        </h3>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>