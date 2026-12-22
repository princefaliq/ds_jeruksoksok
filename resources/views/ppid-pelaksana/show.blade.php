{{-- resources/views/public/ppid-pelaksana/show.blade.php --}}
@extends('layouts.public')

@section('title', strtoupper($item->skpd_code))
@php
    // Kirim variabel $ogImage ke layout
    $ogImage = asset('storage/' . $pimpinanFoto);
@endphp
@section('description', Str::limit(strip_tags($item->nama), 150))
@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="/" class="hover:text-[#0b2b4b] transition"><i class="fas fa-home mr-2"></i>Beranda</a>
                </li>
                <li>
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-xs mx-2 text-gray-400"></i>
                        <a href="{{ route('public.ppid-pelaksana.index') }}" class="hover:text-[#0b2b4b] transition">PPID Pelaksana</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-xs mx-2 text-gray-400"></i>
                        <span class="text-gray-800 font-medium truncate max-w-[150px] md:max-w-xs">{{ $item->nama }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Header Judul -->
        <div class="mb-8">
            <div class="mb-3 flex flex-wrap gap-2">
                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                    {{ $item->kategori ?? 'Instansi' }}
                </span>
                <span class="bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                    PPID Pelaksana
                </span>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#0b2b4b] leading-tight mb-2">
                {{ $item->nama }}
            </h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- Kolom Kiri: Profil Instansi + Pimpinan (2/3) -->
            <div class="lg:col-span-2 space-y-6">

                <!-- Card Profil Instansi -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-100 pb-3">Profil Instansi</h3>

                    <div class="space-y-4">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-building text-[#0b2b4b] text-lg mt-0.5 w-5 text-center"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Nama Instansi</p>
                                <p class="text-sm text-gray-500">{{ $item->nama }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fas fa-map-marker-alt text-[#0b2b4b] text-lg mt-0.5 w-5 text-center"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Alamat</p>
                                <p class="text-sm text-gray-500">{{ $item->alamat ?: '-' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fas fa-phone text-[#0b2b4b] text-lg mt-0.5 w-5 text-center"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Telepon</p>
                                <p class="text-sm text-gray-500">{{ $item->telepon ?: '-' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fas fa-envelope text-[#0b2b4b] text-lg mt-0.5 w-5 text-center"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Email</p>
                                @if(!empty($item->email) && $item->email !== '-')
                                    <a href="mailto:{{ $item->email }}" class="text-sm text-[#0b2b4b] hover:text-[#f7c35c] transition">{{ $item->email }}</a>
                                @else
                                    <p class="text-sm text-gray-400">-</p>
                                @endif
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fas fa-globe text-[#0b2b4b] text-lg mt-0.5 w-5 text-center"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Website</p>
                                @if(!empty($item->website))
                                    <a href="{{ $item->website }}" target="_blank" rel="noopener"
                                       class="text-sm text-[#0b2b4b] hover:text-[#f7c35c] transition break-all">{{ $item->website }}</a>
                                @else
                                    <p class="text-sm text-gray-400">-</p>
                                @endif
                            </div>
                        </div>

                        <!-- Sosial Media -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-share-alt text-[#0b2b4b] text-lg mt-0.5 w-5 text-center"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800 mb-2">Sosial Media</p>
                                <div class="flex flex-wrap gap-2">
                                    @php
                                        $socials = [
                                            ['key' => 'instagram', 'icon' => 'fa-instagram', 'label' => 'Instagram', 'color' => 'hover:bg-pink-50 hover:text-pink-600 hover:border-pink-200'],
                                            ['key' => 'tiktok',    'icon' => 'fa-tiktok',    'label' => 'TikTok',    'color' => 'hover:bg-gray-100 hover:text-gray-900 hover:border-gray-300'],
                                            ['key' => 'youtube',   'icon' => 'fa-youtube',   'label' => 'YouTube',   'color' => 'hover:bg-red-50 hover:text-red-600 hover:border-red-200'],
                                            ['key' => 'facebook',  'icon' => 'fa-facebook-f','label' => 'Facebook',  'color' => 'hover:bg-blue-50 hover:text-blue-600 hover:border-blue-200'],
                                            ['key' => 'twitter',   'icon' => 'fa-twitter',   'label' => 'Twitter',   'color' => 'hover:bg-sky-50 hover:text-sky-500 hover:border-sky-200'],
                                        ];
                                        $hasSocial = collect($socials)->contains(fn ($s) => !empty($item->{$s['key']}));
                                    @endphp

                                    @foreach($socials as $s)
                                        @if(!empty($item->{$s['key']}))
                                            <a href="{{ $item->{$s['key']} }}" target="_blank" rel="noopener"
                                               class="inline-flex items-center gap-1.5 text-xs text-gray-500 border border-gray-200 rounded-lg px-2.5 py-1.5 transition {{ $s['color'] }}">
                                                <i class="fab {{ $s['icon'] }}"></i>{{ $s['label'] }}
                                            </a>
                                        @endif
                                    @endforeach

                                    @unless($hasSocial)
                                        <p class="text-sm text-gray-400">-</p>
                                    @endunless
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Pimpinan Instansi -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-100 pb-3">Pimpinan Instansi</h3>

                    <div class="flex flex-col sm:flex-row gap-5">
                        <!-- Foto -->
                        <div class="shrink-0">
                            @if(!empty($pimpinanFoto) && $pimpinanFoto !== '#' && $pimpinanFoto !== '-')
                                <img src="{{ asset('storage/' . $pimpinanFoto) }}"
                                     alt="Foto {{ $item->nama_pimpinan }}"
                                     class="w-32 h-40 object-cover rounded-xl border border-gray-200 shadow-sm">
                            @else
                                <div class="w-32 h-40 rounded-xl bg-gradient-to-br from-[#0b2b4b] to-[#1e4a75] flex flex-col items-center justify-center text-white/80 border border-gray-200">
                                    <i class="fas fa-user-tie text-4xl mb-2"></i>
                                    <span class="text-[10px] uppercase tracking-wider">Foto Pimpinan</span>
                                </div>
                            @endif
                        </div>

                        <!-- Data Pimpinan -->
                        <div class="flex-1 space-y-3">
                            <div>
                                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Nama Pimpinan</p>
                                <p class="text-base font-bold text-[#0b2b4b]">{{ $item->pimpinan_nama ?: '-' }}</p>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div>
                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">NIP</p>
                                    <p class="text-sm text-gray-700">{{ $item->pimpinan_nip ?: '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Pangkat</p>
                                    <p class="text-sm text-gray-700">{{ $item->pimpinan_pangkat ?: '-' }}</p>
                                </div>
                                <div>
                                    <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Golongan</p>
                                    <p class="text-sm text-gray-700">{{ $item->pimpinan_golongan ?: '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card Peta -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gray-100 p-3 border-b border-gray-200 flex justify-between items-center">
                        <span class="text-sm font-semibold text-gray-700">
                            <i class="fas fa-map text-[#0b2b4b] mr-2"></i>Lokasi Kantor
                        </span>
                    </div>
                    <div class="w-full h-[350px] md:h-[420px] bg-gray-200">
                        @php
                            $finalSrc = '';
                            
                            if (!empty($mapsEmbed)) {
                                // 1. Jika user menempel kode <iframe src="..."></iframe> lengkap
                                if (preg_match('/src="([^"]+)"/', $mapsEmbed, $matches)) {
                                    $finalSrc = $matches[1];
                                } 
                                // 2. Jika user hanya menempel URL biasa
                                elseif (filter_var($mapsEmbed, FILTER_VALIDATE_URL)) {
                                    $finalSrc = $mapsEmbed;
                                }
                            } else {
                                // 3. JIKA KOSONG: Otomatis cari peta berdasarkan Nama OPD
                                // Gunakan $document->opd_name atau $item->nama sesuai variabel di controller Anda
                                $opdName = $item->nama . ' Bondowoso' ?? 'Kantor PPID Bondowoso';
                                $finalSrc = 'https://www.google.com/maps?q=' . urlencode($opdName) . '&output=embed';
                            }
                        @endphp

                        @if($finalSrc)
                            <iframe src="{{ $finalSrc }}"
                                    class="w-full h-full border-0"
                                    style="border:0;" allowfullscreen=""
                                    loading="lazy" referrerpolicy="no-referrer-when-downgrade"
                                    title="Peta Lokasi {{ $document->opd_name ?? 'PPID' }}"></iframe>
                        @else
                            <div class="flex flex-col items-center justify-center w-full h-full text-gray-500">
                                <i class="fas fa-map-marked-alt text-6xl mb-4 text-gray-400"></i>
                                <p>Peta lokasi tidak dapat dimuat.</p>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Card Dokumen Terkait --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">

                    <!-- Header: Judul di Kiri, Tombol di Kanan -->
                    <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4 mb-5 pb-4 border-b border-gray-100">
                        <div class="flex-1 min-w-0">
                            <h3 class="text-lg font-bold text-gray-800 leading-tight">
                                Dokumen Instansi
                            </h3>
                            <p class="text-sm text-gray-500 mt-1 truncate" title="{{ $item->nama }}">
                                {{ $item->nama }}
                            </p>
                        </div>
                        
                        <!-- Tombol Lihat Semua (Selalu di kanan, tidak akan turun) -->
                        <a href="{{ route('public.documents.index', ['opd_code' => $item->skpd_code]) }}"
                        class="shrink-0 inline-flex items-center justify-center gap-1.5 px-3 py-1.5 bg-gray-50 hover:bg-[#f7c35c] text-[#0b2b4b] text-xs font-semibold rounded-lg border border-gray-200 transition duration-200">
                            Lihat Semua ({{ number_format($totalDocuments, 0, ',', '.') }})
                            <i class="fas fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>

                    {{-- Quick filter tahun --}}
                    @if($availableYears->isNotEmpty())
                        <div class="flex flex-wrap gap-1.5 mb-5">
                            @foreach($availableYears as $year)
                                <a href="{{ route('public.documents.index', ['opd_code' => $item->skpd_code, 'year' => $year]) }}"
                                class="text-[11px] font-semibold px-2.5 py-1 rounded-full border border-gray-200 text-gray-600 hover:border-[#f7c35c] hover:text-[#0b2b4b] transition">
                                    {{ $year }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    @if($documents->isEmpty())
                        {{-- Empty state --}}
                        <div class="text-center py-10">
                            <i class="fas fa-folder-open text-5xl text-gray-300 mb-3"></i>
                            <p class="text-sm text-gray-500">Belum ada dokumen yang dipublikasikan oleh instansi ini.</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach($documents as $doc)
                                <a href="{{ route('public.documents.show', $doc->slug) }}"
                                class="group flex items-start gap-3 p-3 rounded-xl border border-gray-200 hover:border-[#f7c35c] hover:bg-[#f7c35c]/5 transition duration-200">
                                    {{-- Ikon file --}}
                                    <div class="w-10 h-10 rounded-lg bg-red-50 text-red-500 flex items-center justify-center shrink-0">
                                        <i class="fas fa-file-pdf"></i>
                                    </div>

                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-bold text-[#0b2b4b] leading-tight line-clamp-2 group-hover:text-[#0b2b4b]">
                                            {{ $doc->title }}
                                        </p>
                                        <div class="flex flex-wrap items-center gap-x-2 gap-y-0.5 mt-1 text-[11px] text-gray-500">
                                            <span class="inline-flex items-center gap-1">
                                                <i class="fas fa-calendar-alt text-[9px]"></i>
                                                {{ \Carbon\Carbon::parse($doc->published_date)->format('d M Y') }}
                                            </span>
                                            <span class="text-gray-300">•</span>
                                            <span class="inline-flex items-center gap-1">
                                                <i class="fas fa-download text-[9px]"></i>
                                                {{ number_format($doc->download_count, 0, ',', '.') }}
                                            </span>
                                            <span class="text-gray-300">•</span>
                                            <span class="inline-flex items-center gap-1">
                                                <i class="fas fa-eye text-[9px]"></i>
                                                {{ number_format($doc->view_count, 0, ',', '.') }}
                                            </span>
                                        </div>
                                    </div>

                                    <i class="fas fa-arrow-right text-xs text-gray-300 group-hover:text-[#f7c35c] group-hover:translate-x-1 transition mt-1"></i>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Kolom Kanan: Ringkasan & Kontak Cepat (1/3) -->
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">Ringkasan</h3>

                    <div class="space-y-5">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Kategori</p>
                                <p class="text-sm text-gray-500">{{ $item->kategori ?? 'Instansi' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Pimpinan</p>
                                <p class="text-sm text-gray-500">{{ $item->pimpinan_nama ?: '-' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Telepon</p>
                                <p class="text-sm text-gray-500">{{ $item->telepon ?: '-' }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Email</p>
                                <p class="text-sm text-gray-500 break-all">{{ $item->email ?: '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="mt-8 pt-6 border-t border-gray-100 space-y-3">
                        @if(!empty($item->email) && $item->email !== '-')
                            <a href="mailto:{{ $item->email }}"
                               class="w-full inline-flex items-center justify-center gap-2 bg-[#0b2b4b] hover:bg-[#f7c35c] hover:text-[#0b2b4b] text-white font-bold py-3 px-4 rounded-xl transition duration-300 shadow-md">
                                <i class="fas fa-envelope"></i> Hubungi via Email
                            </a>
                        @endif
                        @if(!empty($item->website))
                            <a href="{{ $item->website }}" target="_blank" rel="noopener"
                               class="w-full inline-flex items-center justify-center gap-2 bg-white border border-gray-200 hover:border-[#f7c35c] hover:text-[#0b2b4b] text-gray-700 font-bold py-3 px-4 rounded-xl transition duration-300">
                                <i class="fas fa-globe"></i> Kunjungi Website
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection