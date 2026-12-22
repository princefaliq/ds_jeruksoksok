@extends('layouts.public')

@section('title', $document->title . ' - PPID Bondowoso')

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
                        <a href="{{ route('public.documents.index') }}" class="hover:text-[#0b2b4b] transition">Dokumen Publik</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-xs mx-2 text-gray-400"></i>
                        <span class="text-gray-800 font-medium truncate max-w-[150px] md:max-w-xs">{{ $document->title }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Header Judul -->
        <div class="mb-8">
            <div class="mb-3 flex flex-wrap gap-2">
                <span class="bg-blue-50 text-blue-700 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                    {{ $document->information_type === 'serta_merta' ? 'Serta Merta' : ucfirst($document->information_type) }}
                </span>
                <span class="bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider">
                    {{ $document->documentType->name ?? 'Dokumen' }}
                </span>
            </div>
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#0b2b4b] leading-tight mb-2">
                {{ $document->title }}
            </h1>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Kolom Kiri: Preview PDF & Deskripsi (2/3) -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- PREVIEW PDF -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                    <div class="bg-gray-100 p-3 border-b border-gray-200 flex justify-between items-center">
                        <span class="text-sm font-semibold text-gray-700"><i class="fas fa-file-pdf text-red-500 mr-2"></i>Preview Dokumen</span>
                    </div>
                    
                    <div class="w-full h-[500px] md:h-[700px] bg-gray-200">
                        @if(strtolower($document->file_type) === 'pdf' || strtolower($document->file_type) === 'application/pdf')
                            <iframe src="{{ asset('storage/' . $document->file_path) }}" class="w-full h-full border-0" title="Preview PDF"></iframe>
                        @else
                            <div class="flex flex-col items-center justify-center w-full h-full text-gray-500">
                                <i class="fas fa-file-alt text-6xl mb-4 text-gray-400"></i>
                                <p>Preview tidak tersedia untuk format {{ strtoupper($document->file_type) }}.</p>
                                <p class="text-sm mt-2">Silakan unduh file untuk melihat dokumen secara lengkap.</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Card Deskripsi -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                    <h3 class="text-lg font-bold text-gray-800 mb-3 border-b border-gray-100 pb-3">Deskripsi Dokumen</h3>
                    <div class="text-gray-600 text-sm leading-relaxed">
                        {!! nl2br(e($document->description ?? 'Tidak ada deskripsi untuk dokumen ini.')) !!}
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Detail Metadata (1/3) -->
            <div class="lg:col-span-1 space-y-6">
                
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sticky top-24">
                    <h3 class="text-xl font-bold text-gray-800 mb-6">Detail Dokumen</h3>
                    
                    <div class="space-y-5">
                        <!-- Nama Instansi -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Nama Instansi</p>
                                <p class="text-sm text-gray-500">{{ $document->opd_name ?? 'PPID Pusat' }}</p>
                            </div>
                        </div>

                        <!-- Jenis Dokumen -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Jenis Dokumen</p>
                                <p class="text-sm text-gray-500">{{ $document->documentType->name ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- Jenis Informasi -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Jenis Informasi</p>
                                <p class="text-sm text-gray-500">
                                    {{ $document->information_type === 'serta_merta' ? 'Informasi Serta Merta' : ($document->information_type === 'setiap_saat' ? 'Informasi Setiap Saat' : 'Informasi Berkala') }}
                                </p>
                            </div>
                        </div>

                        <!-- Jenis PPID (Statis/Asumsi) -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Jenis PPID</p>
                                <p class="text-sm text-gray-500">@if($document->user && $document->user->user_type === 'ppid_pusat')
                                        PPID Utama
                                    @else
                                        PPID Pembantu
                                    @endif</p>
                            </div>
                        </div>

                        <!-- Format Dokumen -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Format Dokumen</p>
                                <p class="text-sm text-gray-500">{{ $document->file_type === 'pdf' ? 'application/pdf' : $document->file_type }}</p>
                            </div>
                        </div>

                        <!-- Ukuran Dokumen -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Ukuran Dokumen</p>
                                <p class="text-sm text-gray-500">{{ $document->file_size ?? '-' }}</p>
                            </div>
                        </div>

                        <!-- Tanggal Diterbitkan -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Tanggal Diterbitkan</p>
                                <p class="text-sm text-gray-500">{{ \Carbon\Carbon::parse($document->published_date)->format('d M Y H:i:s') }}</p>
                            </div>
                        </div>

                        <!-- Tanggal Unggah -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Tanggal Unggah</p>
                                <p class="text-sm text-gray-500">{{ $document->created_at ? $document->created_at->format('d M Y H:i:s') : '01 Jan 1970 07:00:00' }}</p>
                            </div>
                        </div>

                        <!-- Jumlah Dilihat (Ganti dari Tanggal Terakhir Dilihat) -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Jumlah Dilihat</p>
                                <p class="text-sm text-gray-500">{{ number_format($document->view_count, 0, ',', '.') }} Kali</p>
                            </div>
                        </div>

                        <!-- Jumlah Diunduh -->
                        <div class="flex items-start gap-3">
                            <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">Jumlah Diunduh</p>
                                <p class="text-sm text-gray-500">{{ number_format($document->download_count, 0, ',', '.') }} Kali</p>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Unduh -->
                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <a href="{{ route('public.documents.download', $document->slug) }}" class="w-full inline-flex items-center justify-center gap-2 bg-[#0b2b4b] hover:bg-[#f7c35c] hover:text-[#0b2b4b] text-white font-bold py-3 px-4 rounded-xl transition duration-300 shadow-md">
                            <i class="fas fa-download"></i> Unduh Dokumen
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection