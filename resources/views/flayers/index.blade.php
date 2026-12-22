@extends('layouts.public')

@section('title', 'Flayer & Galeri Video - PPID Bondowoso')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="/" class="hover:text-[#0b2b4b] transition"><i class="fas fa-home mr-2"></i>Beranda</a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-xs mx-2 text-gray-400"></i>
                        <span class="text-gray-800 font-medium">Flayer & Galeri</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Header Judul -->
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#0b2b4b] mb-2">Flayer & Galeri Video</h1>
            <p class="text-gray-500 text-sm">Kumpulan flayer, gambar, dan video informasi publik PPID Bondowoso.</p>
        </div>

        <!-- Search & Filter Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-8">
            <form action="{{ route('public.flayers.index') }}" method="GET" class="space-y-4" id="filterForm">
                <!-- Baris 1: Search & Submit -->
                <div class="flex flex-col md:flex-row gap-3">
                    <div class="flex-1 relative">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul atau deskripsi flayer..." 
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 focus:border-[#f7c35c] focus:ring-2 focus:ring-[#f7c35c]/20 outline-none transition">
                    </div>
                    <button type="submit" class="bg-[#0b2b4b] hover:bg-[#123a63] text-white font-bold px-8 py-3 rounded-xl transition shadow-md whitespace-nowrap">
                        Cari Flayer
                    </button>
                </div>

                <!-- Baris 2: Filter -->
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                    <!-- Tipe -->
                    <select name="type" onchange="document.getElementById('filterForm').submit()" class="w-full py-2.5 px-3 rounded-lg border border-gray-300 focus:border-[#f7c35c] outline-none text-sm text-gray-700 bg-gray-50">
                        <option value="">Semua Tipe</option>
                        <option value="image" {{ request('type') == 'image' ? 'selected' : '' }}>Gambar / Flayer ({{ $stats['image'] }})</option>
                        <option value="youtube" {{ request('type') == 'youtube' ? 'selected' : '' }}>Video YouTube ({{ $stats['youtube'] }})</option>
                        <option value="youtube_short" {{ request('type') == 'youtube_short' ? 'selected' : '' }}>YouTube Shorts ({{ $stats['youtube_short'] }})</option>
                    </select>

                    <!-- Urutkan -->
                    <select name="sort" onchange="document.getElementById('filterForm').submit()" class="w-full py-2.5 px-3 rounded-lg border border-gray-300 focus:border-[#f7c35c] outline-none text-sm text-gray-700 bg-gray-50">
                        <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="populer" {{ request('sort') == 'populer' ? 'selected' : '' }}>Urutan Default</option>
                    </select>
                </div>
                
                <!-- Tombol Reset Filter -->
                @if(request()->anyFilled(['q', 'type', 'sort']))
                    <div class="text-right pt-2">
                        <a href="{{ route('public.flayers.index') }}" class="text-sm text-red-500 hover:underline">
                            <i class="fas fa-times-circle mr-1"></i> Reset Pencarian & Filter
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <!-- Grid Flayer -->
        @if($flayers->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($flayers as $flayer)
                    <a href="{{ route('public.flayers.show', $flayer->slug) }}"
                       class="group bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-lg transition duration-300 flex flex-col">
                        
                        <!-- Thumbnail -->
                        <div class="relative aspect-video bg-gray-200 overflow-hidden">
                            @if($flayer->type === 'image')
                                @if($flayer->image_url)
                                    <img src="{{ $flayer->image_url }}" alt="{{ $flayer->title }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                                @else
                                    <div class="flex items-center justify-center w-full h-full text-gray-400">
                                        <i class="fas fa-image text-5xl"></i>
                                    </div>
                                @endif
                            @else
                                @if($flayer->youtube_thumbnail)
                                    <img src="{{ $flayer->youtube_thumbnail }}" alt="{{ $flayer->title }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                                         onerror="this.src='https://img.youtube.com/vi/{{ $flayer->youtube_id }}/hqdefault.jpg'">
                                @else
                                    <div class="flex items-center justify-center w-full h-full text-gray-400">
                                        <i class="fab fa-youtube text-5xl"></i>
                                    </div>
                                @endif
                                <!-- Play Button Overlay -->
                                {{-- <div class="absolute inset-0 flex items-center justify-center bg-black/20 group-hover:bg-black/40 transition">
                                    <div class="w-16 h-16 rounded-full bg-red-600 text-white flex items-center justify-center shadow-lg group-hover:scale-110 transition">
                                        <i class="fas fa-play text-2xl ml-1"></i>
                                    </div>
                                </div> --}}
                            @endif

                            <!-- Badge Tipe -->
                            <div class="absolute top-3 left-3">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md text-xs font-bold uppercase tracking-wider
                                    @if($flayer->type === 'image') bg-blue-600 text-white
                                    @else bg-red-600 text-white @endif">
                                    <i class="{{ $flayer->type_icon }}"></i>
                                    {{ $flayer->type === 'image' ? 'Gambar' : ($flayer->type === 'youtube' ? 'YouTube' : 'Shorts') }}
                                </span>
                            </div>
                        </div>

                        <!-- Info -->
                        <div class="p-5 flex-1 flex flex-col">
                            <h3 class="font-bold text-[#0b2b4b] text-base line-clamp-2 group-hover:text-[#d94f2b] transition mb-2">
                                {{ $flayer->title }}
                            </h3>
                            
                            @if($flayer->description)
                                <p class="text-sm text-gray-500 line-clamp-2 mb-3">
                                    {{ Str::limit(strip_tags($flayer->description), 100) }}
                                </p>
                            @endif

                            <div class="mt-auto pt-3 border-t border-gray-100 flex items-center justify-between text-xs text-gray-400">
                                @if($flayer->source)
                                    <span class="inline-flex items-center gap-1">
                                        <i class="fas fa-building"></i> {{ $flayer->source }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1">
                                        <i class="fas fa-calendar"></i> {{ $flayer->created_at->translatedFormat('d M Y') }}
                                    </span>
                                @endif
                                <span class="text-[#0b2b4b] font-semibold group-hover:underline">
                                    Lihat <i class="fas fa-arrow-right ml-1"></i>
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <!-- Pagination -->
            @if($flayers->hasPages())
                <div class="mt-8">
                    {{ $flayers->links() }}
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-12 text-center">
                <i class="fas fa-folder-open text-5xl text-gray-300 mb-4 block"></i>
                <h3 class="text-lg font-bold text-gray-700 mb-1">Belum ada flayer ditemukan</h3>
                <p class="text-sm text-gray-500">Coba ubah kata kunci atau filter pencarian Anda.</p>
                @if(request()->anyFilled(['q', 'type', 'sort']))
                    <a href="{{ route('public.flayers.index') }}" class="inline-block mt-4 text-sm text-[#0b2b4b] font-semibold hover:underline">
                        <i class="fas fa-times-circle mr-1"></i> Reset Filter
                    </a>
                @endif
            </div>
        @endif
    </div>
</div>
@endsection