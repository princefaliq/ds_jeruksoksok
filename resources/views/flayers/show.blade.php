@extends('layouts.public')

@section('title', $flayer->title . ' - PPID Bondowoso')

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
                        <a href="{{ route('public.flayers.index') }}" class="hover:text-[#0b2b4b] transition">Flayer & Galeri</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-xs mx-2 text-gray-400"></i>
                        <span class="text-gray-800 font-medium truncate max-w-[150px] md:max-w-xs">{{ $flayer->title }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Header Judul -->
        <div class="mb-8">
            <div class="mb-3 flex flex-wrap gap-2">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider
                    @if($flayer->type === 'image') bg-blue-50 text-blue-700
                    @else bg-red-50 text-red-700 @endif">
                    <i class="{{ $flayer->type_icon }}"></i>
                    {{ $flayer->type_label }}
                </span>
                @if($flayer->source)
                    <span class="bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                        <i class="fas fa-building mr-1"></i> {{ $flayer->source }}
                    </span>
                @endif
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#0b2b4b] leading-tight mb-2">
                {{ $flayer->title }}
            </h1>
            <p class="text-sm text-gray-500">
                <i class="fas fa-calendar mr-1"></i> Dipublikasikan {{ $flayer->created_at->translatedFormat('d F Y') }}
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Kolom Kiri: Media Player (2/3) -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- MEDIA PLAYER -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gray-100 p-3 border-b border-gray-200 flex justify-between items-center">
                        <span class="text-sm font-semibold text-gray-700">
                            <i class="{{ $flayer->type_icon }} mr-2 
                                @if($flayer->type === 'image') text-blue-500
                                @else text-red-500 @endif"></i>
                            {{ $flayer->type === 'image' ? 'Gambar' : 'Video Player' }}
                        </span>
                    </div>
                    
                    <div class="w-full bg-black">
                        @if($flayer->type === 'image')
                            {{-- Tampilkan Gambar --}}
                            <div class="flex items-center justify-center bg-gray-100">
                                @if($flayer->image_url)
                                    <img src="{{ $flayer->image_url }}" alt="{{ $flayer->title }}" 
                                         class="w-full h-auto max-h-[700px] object-contain">
                                @else
                                    <div class="flex flex-col items-center justify-center w-full h-[400px] text-gray-400">
                                        <i class="fas fa-image text-6xl mb-4"></i>
                                        <p>Gambar tidak tersedia.</p>
                                    </div>
                                @endif
                            </div>
                        @elseif($flayer->type === 'youtube')
                            {{-- YouTube Video Biasa (16:9) --}}
                            @if($flayer->youtube_embed_url)
                                <div class="relative w-full" style="padding-bottom: 56.25%;">
                                    <iframe src="{{ $flayer->youtube_embed_url }}" 
                                            class="absolute inset-0 w-full h-full border-0"
                                            title="{{ $flayer->title }}"
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                            allowfullscreen></iframe>
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center w-full h-[400px] text-gray-400">
                                    <i class="fab fa-youtube text-6xl mb-4"></i>
                                    <p>URL video tidak valid.</p>
                                </div>
                            @endif
                        @elseif($flayer->type === 'youtube_short')
                            {{-- YouTube Shorts (9:16 vertikal) --}}
                            @if($flayer->youtube_embed_url)
                                <div class="flex justify-center bg-black py-8">
                                    <div class="relative" style="width: 100%; max-width: 400px; padding-bottom: min(177.78%, 700px); height: 0;">
                                        <iframe src="{{ $flayer->youtube_embed_url }}?loop=1&playlist={{ $flayer->youtube_id }}" 
                                                class="absolute inset-0 w-full h-full border-0 rounded-lg"
                                                title="{{ $flayer->title }}"
                                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                                allowfullscreen></iframe>
                                    </div>
                                </div>
                            @else
                                <div class="flex flex-col items-center justify-center w-full h-[400px] text-gray-400">
                                    <i class="fab fa-youtube text-6xl mb-4"></i>
                                    <p>URL video tidak valid.</p>
                                </div>
                            @endif
                        @endif
                    </div>
                </div>

                <!-- Card Deskripsi -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-3 border-b border-gray-100 pb-3">Deskripsi</h3>
                    <div class="text-gray-600 text-sm leading-relaxed">
                        {!! ($flayer->description ?? 'Tidak ada deskripsi untuk flayer ini.') !!}
                    </div>
                </div>

                <!-- Tombol Kembali -->
                <div class="flex justify-start">
                    <a href="{{ route('public.flayers.index') }}" 
                       class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:border-[#f7c35c] hover:bg-[#f7c35c]/10 text-gray-700 font-semibold py-2.5 px-5 rounded-xl transition">
                        <i class="fas fa-arrow-left"></i> Kembali ke Galeri
                    </a>
                </div>
            </div>

            <!-- Kolom Kanan: Detail Metadata (1/3) -->
            <div class="lg:col-span-1 space-y-6">
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">Detail Flayer</h3>
                    
                    <div class="space-y-5">
                        <!-- Tipe -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Tipe Konten</p>
                                <p class="text-sm text-gray-500">{{ $flayer->type_label }}</p>
                            </div>
                        </div>

                        <!-- Sumber -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Sumber</p>
                                <p class="text-sm text-gray-500">{{ $flayer->source ?? 'PPID Bondowoso' }}</p>
                            </div>
                        </div>

                        <!-- Tanggal Publikasi -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Tanggal Publikasi</p>
                                <p class="text-sm text-gray-500">{{ $flayer->created_at->translatedFormat('d M Y H:i:s') }}</p>
                            </div>
                        </div>

                        <!-- Terakhir Diperbarui -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Terakhir Diperbarui</p>
                                <p class="text-sm text-gray-500">{{ $flayer->updated_at->translatedFormat('d M Y H:i:s') }}</p>
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Status</p>
                                <p class="text-sm">
                                    @if($flayer->is_active)
                                        <span class="inline-flex items-center gap-1 text-green-600 font-semibold">
                                            <i class="fas fa-circle text-xs"></i> Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-red-500 font-semibold">
                                            <i class="fas fa-circle text-xs"></i> Tidak Aktif
                                        </span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Jika YouTube, tampilkan link asli -->
                        @if($flayer->type !== 'image' && $flayer->youtube_url)
                            <div class="flex items-start gap-3">
                                <i class="fab fa-youtube text-red-500 text-xl mt-0.5"></i>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-gray-800">Link YouTube</p>
                                    <a href="{{ $flayer->youtube_url }}" target="_blank" rel="noopener noreferrer" 
                                       class="text-sm text-blue-600 hover:underline break-all">
                                        Buka di YouTube <i class="fas fa-external-link-alt text-xs"></i>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="mt-8 pt-6 border-t border-gray-100 space-y-3">
                        @if($flayer->type === 'image' && $flayer->image_url)
                            <a href="{{ $flayer->image_url }}" download="{{ $flayer->title }}.jpg" 
                               class="w-full inline-flex items-center justify-center gap-2 bg-[#0b2b4b] hover:bg-[#f7c35c] hover:text-[#0b2b4b] text-white font-bold py-3 px-4 rounded-xl transition duration-300 shadow-md">
                                <i class="fas fa-download"></i> Unduh Gambar
                            </a>
                        @endif
                        @if($flayer->type !== 'image' && $flayer->youtube_url)
                            <a href="{{ $flayer->youtube_url }}" target="_blank" rel="noopener noreferrer"
                               class="w-full inline-flex items-center justify-center gap-2 bg-red-600 hover:bg-red-700 text-white font-bold py-3 px-4 rounded-xl transition duration-300 shadow-md">
                                <i class="fab fa-youtube"></i> Tonton di YouTube
                            </a>
                        @endif
                        <a href="{{ route('public.flayers.index') }}" 
                           class="w-full inline-flex items-center justify-center gap-2 bg-white border border-gray-300 hover:border-[#0b2b4b] text-gray-700 font-semibold py-3 px-4 rounded-xl transition duration-300">
                            <i class="fas fa-th"></i> Lihat Semua Flayer
                        </a>
                    </div>
                </div>

                <!-- Flayer Terkait -->
                @if($related->count() > 0)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 border-b border-gray-100 pb-3">Flayer Terkait</h3>
                        <div class="space-y-3">
                            @foreach($related as $item)
                                <a href="{{ route('public.flayers.show', $item->slug) }}"
                                   class="flex gap-3 group hover:bg-gray-50 rounded-xl p-2 -mx-2 transition">
                                    <div class="w-20 h-16 flex-shrink-0 rounded-lg overflow-hidden bg-gray-200">
                                        @if($item->type === 'image')
                                            @if($item->image_url)
                                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="flex items-center justify-center w-full h-full text-gray-400">
                                                    <i class="fas fa-image"></i>
                                                </div>
                                            @endif
                                        @else
                                            @if($item->youtube_thumbnail)
                                                <img src="{{ $item->youtube_thumbnail }}" alt="{{ $item->title }}" class="w-full h-full object-cover"
                                                     onerror="this.src='https://img.youtube.com/vi/{{ $item->youtube_id }}/default.jpg'">
                                            @else
                                                <div class="flex items-center justify-center w-full h-full text-red-500">
                                                    <i class="fab fa-youtube text-xl"></i>
                                                </div>
                                            @endif
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-semibold text-gray-800 line-clamp-2 group-hover:text-[#0b2b4b] transition">
                                            {{ $item->title }}
                                        </p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ $item->type === 'image' ? 'Gambar' : 'Video' }}
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection