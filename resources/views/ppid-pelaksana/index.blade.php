{{-- resources/views/public/ppid-pelaksana/index.blade.php --}}
@extends('layouts.public')

@section('title', 'PPID Pelaksana - PPID Bondowoso')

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
                        <span class="text-gray-800 font-medium">PPID Pelaksana</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#0b2b4b] leading-tight mb-2">
                PPID Pelaksana
            </h1>
            <p class="text-gray-500 text-sm md:text-base">
                Daftar Pejabat Pengelola Informasi dan Dokumentasi pelaksana di lingkungan Pemerintah Kabupaten Bondowoso.
            </p>
        </div>

        <!-- Filter & Pencarian -->
        <form method="GET" action="{{ route('public.ppid-pelaksana.index') }}"
              class="bg-white rounded-2xl shadow-sm border border-gray-200 p-4 mb-6 flex flex-col md:flex-row gap-3">
            <div class="flex-1 relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="q" value="{{ $q }}"
                       placeholder="Cari nama instansi..."
                       class="w-full pl-9 pr-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f7c35c] focus:border-[#f7c35c] outline-none transition">
            </div>
            <select name="kategori"
                    class="py-2.5 px-3 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#f7c35c] focus:border-[#f7c35c] outline-none transition">
                <option value="">Semua Kategori</option>
                @foreach($kategoriList as $kat)
                    <option value="{{ $kat }}" @selected($kategori == $kat)>{{ $kat }}</option>
                @endforeach
            </select>
            <button type="submit"
                    class="inline-flex items-center justify-center gap-2 bg-[#0b2b4b] hover:bg-[#f7c35c] hover:text-[#0b2b4b] text-white font-bold py-2.5 px-5 rounded-xl transition duration-300">
                <i class="fas fa-filter text-xs"></i> Filter
            </button>
        </form>

        <!-- Grid Kartu -->
        @if($items->isEmpty())
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-12 text-center">
                <i class="fas fa-inbox text-5xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">Tidak ada PPID Pelaksana yang cocok dengan pencarian.</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($items as $item)
                    {{-- ▼ Gunakan skpd_code sebagai parameter route, object access ▼ --}}
                    <a href="{{ route('public.ppid-pelaksana.show', $item->skpd_code) }}"
                       class="group bg-white rounded-2xl shadow-sm border border-gray-200 p-5 hover:border-[#f7c35c] hover:shadow-md hover:-translate-y-1 transition duration-200 flex flex-col">
                        <div class="flex items-start gap-3 mb-3">
                            <div class="w-11 h-11 rounded-xl bg-[#0b2b4b] text-[#f7c35c] flex items-center justify-center shrink-0">
                                <i class="fas fa-building text-lg"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <span class="inline-block bg-blue-50 text-blue-700 px-2 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider mb-1">
                                    {{ $item->kategori }}
                                </span>
                                <h3 class="text-sm font-bold text-[#0b2b4b] leading-tight line-clamp-2">
                                    {{ $item->nama }}
                                </h3>
                            </div>
                        </div>

                        <ul class="space-y-1.5 text-xs text-gray-500 mb-4 flex-1">
                            <li class="flex items-start gap-2">
                                <i class="fas fa-map-marker-alt text-[#f7c35c] mt-0.5 w-3"></i>
                                <span class="line-clamp-2">{{ $item->alamat ?: '-' }}</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i class="fas fa-phone text-[#f7c35c] w-3"></i>
                                <span>{{ $item->telepon ?: '-' }}</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <i class="fas fa-envelope text-[#f7c35c] w-3"></i>
                                <span class="truncate">{{ $item->email ?: '-' }}</span>
                            </li>
                        </ul>

                        <div class="pt-3 border-t border-gray-100 flex items-center justify-between">
                            <span class="text-[11px] text-gray-400 truncate">
                                <i class="fas fa-user-tie mr-1"></i>{{ $item->nama_pimpinan ?: '-' }}
                            </span>
                            <i class="fas fa-arrow-right text-xs text-gray-300 group-hover:text-[#f7c35c] group-hover:translate-x-1 transition shrink-0"></i>
                        </div>
                    </a>
                @endforeach
            </div>
            {{-- Di bawah grid --}}
            <div class="mt-10 pt-6 border-t border-gray-200 flex justify-center">
                {{ $items->links('vendor.pagination.tailwind') }}
            </div>
        @endif
    </div>
</div>
@endsection