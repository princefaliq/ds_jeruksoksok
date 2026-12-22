@extends('layouts.public')

@section('title', 'Dokumen Publik - PPID Bondowoso')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Breadcrumb (Sama seperti di halaman Show) -->
        <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="/" class="hover:text-[#0b2b4b] transition"><i class="fas fa-home mr-2"></i>Beranda</a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-xs mx-2 text-gray-400"></i>
                        <span class="text-gray-800 font-medium">Dokumen Publik</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Header Judul (Di luar card, sejajar dengan breadcrumb) -->
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#0b2b4b] mb-2">Dokumen Publik</h1>
            <p class="text-gray-500 text-sm">Temukan dokumen informasi publik yang telah dipublikasikan oleh PPID.</p>
        </div>

        <!-- Search & Filter Section -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-8">
            {{-- ▼▼▼ BADGE FILTER OPD AKTIF — DI SINI ▼▼▼ --}}
            @if(request('opd_code'))
                <div class="mb-4 pb-4 border-b border-gray-100">
                    <span class="inline-flex items-center gap-2 bg-blue-50 text-blue-700 text-sm px-3 py-1.5 rounded-full">
                        <i class="fas fa-building text-xs"></i>
                        Instansi: <strong>{{ $opdName ?? request('opd_code') }}</strong>
                        <a href="{{ route('public.documents.index', request()->except('opd_code', 'page')) }}"
                        class="ml-1 hover:text-red-500" title="Hapus filter instansi">
                            <i class="fas fa-times"></i>
                        </a>
                    </span>
                </div>
            @endif
            {{-- ▲▲▲ SAMPAI SINI ▲▲▲ --}}
            <form action="{{ route('public.documents.index') }}" method="GET" class="space-y-4" id="filterForm">
                @if(request('opd_code'))
                    <input type="hidden" name="opd_code" value="{{ request('opd_code') }}">
                @endif
                <!-- Baris 1: Search & Submit -->
                <div class="flex flex-col md:flex-row gap-3">
                    <div class="flex-1 relative">
                        <i class="fas fa-search absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, nomor dokumen, atau deskripsi..." 
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-gray-300 focus:border-[#f7c35c] focus:ring-2 focus:ring-[#f7c35c]/20 outline-none transition">
                    </div>
                    <button type="submit" class="bg-[#0b2b4b] hover:bg-[#123a63] text-white font-bold px-8 py-3 rounded-xl transition shadow-md whitespace-nowrap">
                        Cari Dokumen
                    </button>
                </div>

                <!-- Baris 2: Filter -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <!-- Tahun -->
                    <select name="year" onchange="document.getElementById('filterForm').submit()" class="w-full py-2.5 px-3 rounded-lg border border-gray-300 focus:border-[#f7c35c] outline-none text-sm text-gray-700 bg-gray-50">
                        <option value="">Semua Tahun</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>

                    <!-- Jenis Dokumen -->
                    <select name="type" onchange="document.getElementById('filterForm').submit()" class="w-full py-2.5 px-3 rounded-lg border border-gray-300 focus:border-[#f7c35c] outline-none text-sm text-gray-700 bg-gray-50">
                        <option value="">Semua Jenis</option>
                        @foreach($documentTypes as $type)
                            <option value="{{ $type->id }}" {{ request('type') == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                        @endforeach
                    </select>

                    <!-- Format -->
                    <select name="format" onchange="document.getElementById('filterForm').submit()" class="w-full py-2.5 px-3 rounded-lg border border-gray-300 focus:border-[#f7c35c] outline-none text-sm text-gray-700 bg-gray-50">
                        <option value="">Semua Format</option>
                        <option value="pdf" {{ request('format') == 'pdf' ? 'selected' : '' }}>PDF</option>
                        <option value="docx" {{ request('format') == 'docx' ? 'selected' : '' }}>DOCX</option>
                        <option value="xlsx" {{ request('format') == 'xlsx' ? 'selected' : '' }}>XLSX</option>
                    </select>

                    <!-- Urutkan -->
                    <select name="sort" onchange="document.getElementById('filterForm').submit()" class="w-full py-2.5 px-3 rounded-lg border border-gray-300 focus:border-[#f7c35c] outline-none text-sm text-gray-700 bg-gray-50">
                        <option value="terbaru" {{ request('sort') == 'terbaru' ? 'selected' : '' }}>Terbaru</option>
                        <option value="populer" {{ request('sort') == 'populer' ? 'selected' : '' }}>Terpopuler</option>
                    </select>
                </div>
                
                <!-- Tombol Reset Filter -->
                @if(request()->anyFilled(['q', 'year', 'type', 'format', 'sort', 'info_type', 'opd_code']))
                    <div class="text-right pt-2">
                        <a href="{{ route('public.documents.index', request()->only('opd_code')) }}"
                        class="text-sm text-red-500 hover:underline">
                            <i class="fas fa-times-circle mr-1"></i> Reset Pencarian & Filter
                        </a>
                    </div>
                @endif
            </form>
        </div>

        <!-- Hasil Pencarian / Tabel -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#0b2b4b] text-white">
                        <tr>
                            <th class="px-6 py-4 font-semibold w-16">No</th>
                            <th class="px-6 py-4 font-semibold">Judul Dokumen</th>
                            <th class="px-6 py-4 font-semibold">Instansi / OPD</th>
                            <th class="px-6 py-4 font-semibold">Jenis</th>
                            <th class="px-6 py-4 font-semibold">Tgl Terbit</th>
                            <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($documents as $index => $doc)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 text-gray-500">{{ $documents->firstItem() + $index }}</td>
                                <td class="px-6 py-4">
                                    <a href="{{ route('public.documents.show', $doc->slug) }}" class="font-bold text-[#0b2b4b] hover:text-[#d94f2b] transition line-clamp-2">
                                        {{ $doc->title }}
                                    </a>
                                    @if($doc->document_number)
                                        <div class="text-xs text-gray-500 mt-1">No: {{ $doc->document_number }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-gray-600">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-building text-gray-400"></i>
                                        {{ $doc->opd_name ?? 'PPID Pusat' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="bg-blue-50 text-blue-700 px-2.5 py-1 rounded-md text-xs font-semibold">
                                        {{ $doc->documentType->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-500 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($doc->published_date)->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('public.documents.show', $doc->slug) }}" class="inline-flex items-center justify-center p-2 bg-gray-100 hover:bg-[#f7c35c] text-[#0b2b4b] rounded-lg transition" title="Lihat Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    <i class="fas fa-folder-open text-4xl text-gray-300 mb-3 block"></i>
                                    <p class="text-lg font-medium">Tidak ada dokumen ditemukan.</p>
                                    <p class="text-sm mt-1">Coba ubah kata kunci atau filter pencarian Anda.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            @if($documents->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $documents->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection