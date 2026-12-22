@extends('layouts.public')

@section('title', $page->title)
@section('description', Str::limit(strip_tags($page->content), 150))

@push('head')
    <style>
        [id^="pdf-canvas-"] {
            flex-shrink: 0;
            max-width: none;
            display: block;
        }
        [id^="pdf-scroll-"] {
            -webkit-overflow-scrolling: touch;
        }
    </style>
@endpush

@section('content')
<div class="bg-gray-50 dark:bg-slate-900 min-h-screen py-10">
    {{-- ✅ max-w-6xl, sama dengan ppid-pelaksana & information-requests/tracking --}}
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Breadcrumb -->
        <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-3">
                <li class="inline-flex items-center">
                    <a href="{{ url('/') }}" class="hover:text-[#0b2b4b] transition">
                        <i class="fas fa-home mr-2"></i>Beranda
                    </a>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <i class="fas fa-chevron-right text-xs mx-2 text-gray-400"></i>
                        <span class="text-gray-800 font-medium">{{ $page->title }}</span>
                    </div>
                </li>
            </ol>
        </nav>

        <!-- Header Judul -->
        <div class="mb-8">
            <div class="flex items-start gap-4">
                <div class="w-11 h-11 rounded-xl bg-[#0b2b4b] text-[#f7c35c] flex items-center justify-center shrink-0 mt-1">
                    <i class="fas fa-file-alt text-lg"></i>
                </div>
                <div class="min-w-0">
                    <h1 class="text-2xl md:text-3xl font-extrabold text-[#0b2b4b] dark:text-[#f7c35c] leading-tight mb-2">
                        {{ $page->title }}
                    </h1>
                    <p class="text-gray-500 dark:text-gray-400 text-sm md:text-base flex items-center gap-2">
                        <i class="fas fa-clock text-xs"></i>
                        Terakhir diperbarui: {{ $page->updated_at->translatedFormat('d F Y') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Konten Utama --}}
        <div class="bg-white dark:bg-slate-800 rounded-2xl shadow-sm border border-gray-200 dark:border-slate-700 p-6 md:p-8 lg:p-10 space-y-10">

            {{-- EDITOR (TEKS) --}}
            @if(in_array($page->content_type, ['editor', 'editor_pdf']) && $page->content)
                <div class="prose prose-slate prose-base md:prose-lg max-w-none dark:prose-invert
                            prose-headings:font-bold prose-headings:text-[#0b2b4b]
                            prose-a:text-[#0b2b4b] hover:prose-a:text-[#f7c35c]
                            prose-img:rounded-xl prose-img:shadow-md">
                    {!! $page->content !!}
                </div>
            @endif

            {{-- PDF PREVIEW --}}
            @if(in_array($page->content_type, ['pdf', 'editor_pdf']) && !empty($page->pdfs))
                @if($page->content_type === 'editor_pdf' && $page->content)
                    <hr class="border-slate-200 dark:border-slate-700">
                @endif

                <div>
                    <h3 class="text-lg font-bold text-[#0b2b4b] dark:text-white mb-5 pb-3 border-b border-gray-100 dark:border-slate-700 flex items-center gap-2">
                        <i class="fas fa-folder-open text-[#0b2b4b] dark:text-[#f7c35c]"></i> Dokumen
                    </h3>

                    <div class="space-y-8">
                        @foreach($page->pdfs as $index => $pdf)
                            @php
                                if (is_array($pdf)) {
                                    $filePath = $pdf['path'] ?? $pdf['url'] ?? $pdf['file'] ?? reset($pdf);
                                } else {
                                    $filePath = $pdf;
                                }
                                $fileName = is_array($pdf) ? ($pdf['keterangan'] ?? basename($filePath)) : basename($filePath);
                                $pdfUrl = Storage::url($filePath);
                            @endphp

                            <div class="border border-gray-200 dark:border-slate-700 rounded-2xl overflow-hidden bg-gray-50 dark:bg-slate-900 shadow-sm">

                                {{-- Header PDF --}}
                                <div class="bg-gray-100 dark:bg-slate-800 px-3 py-3 border-b border-gray-200 dark:border-slate-700 flex flex-wrap justify-between items-center gap-2">

                                    {{-- Kiri: Nama File --}}
                                    <div class="flex items-center gap-2 text-gray-700 dark:text-slate-300 font-semibold text-sm min-w-0">
                                        <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z" clip-rule="evenodd"></path></svg>
                                        <span class="truncate max-w-[140px] md:max-w-xs">{{ $fileName }}</span>
                                    </div>

                                    {{-- Kanan: Kontrol --}}
                                    <div class="flex items-center gap-2 flex-wrap">

                                        {{-- Navigasi Halaman --}}
                                        <div class="flex items-center bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-lg overflow-hidden shadow-sm">
                                            <button onclick="pdfPrevPage({{ $index }})" class="px-2.5 py-1.5 text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-600 transition" title="Halaman Sebelumnya">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                                            </button>
                                            <span class="px-2 text-xs font-semibold text-gray-700 dark:text-slate-200 border-x border-gray-300 dark:border-slate-600 flex items-center gap-1 whitespace-nowrap">
                                                <span id="page-current-{{ $index }}">-</span>
                                                <span class="text-gray-400">/</span>
                                                <span id="page-total-{{ $index }}">-</span>
                                            </span>
                                            <button onclick="pdfNextPage({{ $index }})" class="px-2.5 py-1.5 text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-600 transition" title="Halaman Selanjutnya">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                            </button>
                                        </div>

                                        {{-- Zoom --}}
                                        <div class="flex items-center bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-lg overflow-hidden shadow-sm">
                                            <button onclick="pdfZoom({{ $index }}, -25)" class="px-2.5 py-1.5 text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-600 transition" title="Perkecil">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"/></svg>
                                            </button>
                                            <span class="px-2 text-xs font-semibold text-gray-500 dark:text-slate-400 border-x border-gray-300 dark:border-slate-600" id="zoom-text-{{ $index }}">100%</span>
                                            <button onclick="pdfZoom({{ $index }}, 25)" class="px-2.5 py-1.5 text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-600 transition" title="Perbesar">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                            </button>
                                        </div>

                                        {{-- Rotate --}}
                                        <button onclick="pdfRotate({{ $index }})" class="p-2 bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-lg text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-600 transition shadow-sm" title="Putar 90°">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg>
                                        </button>

                                        {{-- Fit Width --}}
                                        <button onclick="pdfFitWidth({{ $index }})" class="p-2 bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-lg text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-600 transition shadow-sm" title="Sesuaikan Lebar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/></svg>
                                        </button>

                                        {{-- Download --}}
                                        <a href="{{ $pdfUrl }}" download class="p-2 bg-white dark:bg-slate-700 border border-gray-300 dark:border-slate-600 rounded-lg text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-600 transition shadow-sm" title="Unduh">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                        </a>
                                    </div>
                                </div>

                                {{-- Area Canvas PDF --}}
                                <div id="pdf-scroll-{{ $index }}" class="w-full h-[600px] md:h-[900px] bg-gray-200 dark:bg-slate-700 overflow-auto relative">

                                    {{-- Loading --}}
                                    <div id="pdf-loading-{{ $index }}" class="absolute inset-0 flex items-center justify-center bg-gray-200 dark:bg-slate-700">
                                        <div class="flex flex-col items-center gap-3">
                                            <svg class="animate-spin w-8 h-8 text-[#0b2b4b] dark:text-[#f7c35c]" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                                            </svg>
                                            <span class="text-sm text-gray-500 dark:text-slate-400">Memuat PDF...</span>
                                        </div>
                                    </div>

                                    <div class="min-h-full p-4 flex items-start" id="pdf-canvas-container-{{ $index }}">
                                        <canvas id="pdf-canvas-{{ $index }}" class="shadow-lg rounded bg-white block"></canvas>
                                    </div>

                                    {{-- Error --}}
                                    <div id="pdf-error-{{ $index }}" class="hidden absolute inset-0 flex-col items-center justify-center bg-gray-200 dark:bg-slate-700 p-6 text-center">
                                        <svg class="w-12 h-12 text-red-500 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                        <p class="text-gray-700 dark:text-slate-300 font-medium">Gagal memuat PDF</p>
                                        <a href="{{ $pdfUrl }}" target="_blank" class="mt-3 text-sm text-[#0b2b4b] dark:text-[#f7c35c] hover:underline">Buka di tab baru</a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        {{-- Tombol Kembali --}}
        <div class="mt-8 flex justify-center">
            <a href="{{ url('/') }}"
               class="inline-flex items-center gap-2 px-6 py-3 bg-white dark:bg-slate-800 border border-gray-200 dark:border-slate-700 text-gray-700 dark:text-slate-300 font-bold rounded-xl hover:border-[#f7c35c] hover:text-[#0b2b4b] dark:hover:text-[#f7c35c] transition shadow-sm">
                <i class="fas fa-home"></i> Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

{{-- ========================================== --}}
{{-- SCRIPT PDF.JS VIEWER --}}
{{-- ========================================== --}}
@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js"></script>
<script>
(function() {
    'use strict';

    if (typeof pdfjsLib !== 'undefined') {
        pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.worker.min.js';
    }

    const pdfDocs = {};

    document.addEventListener('DOMContentLoaded', function() {
        const pdfList = [
            @foreach($page->pdfs ?? [] as $index => $pdf)
                @php
                    $fp = is_array($pdf) ? ($pdf['path'] ?? $pdf['url'] ?? $pdf['file'] ?? reset($pdf)) : $pdf;
                @endphp
                {
                    index: {{ $index }},
                    url: "{{ Storage::url($fp) }}"
                },
            @endforeach
        ];

        pdfList.forEach(function(item) {
            loadPdf(item.index, item.url);
        });
    });

    function loadPdf(index, url) {
        if (typeof pdfjsLib === 'undefined') {
            showError(index);
            return;
        }

        pdfjsLib.getDocument(url).promise.then(function(pdf) {
            pdfDocs[index] = {
                pdf: pdf,
                currentPage: 1,
                scale: 1.0,
                rotation: 0,
                totalPages: pdf.numPages
            };

            document.getElementById('page-total-' + index).innerText = pdf.numPages;
            document.getElementById('pdf-loading-' + index).classList.add('hidden');
            renderPage(index);

        }).catch(function(error) {
            console.error('PDF load error:', error);
            showError(index);
        });
    }

    function showError(index) {
        document.getElementById('pdf-loading-' + index).classList.add('hidden');
        const err = document.getElementById('pdf-error-' + index);
        err.classList.remove('hidden');
        err.classList.add('flex');
    }

    function renderPage(index) {
        const state = pdfDocs[index];
        if (!state) return;

        state.pdf.getPage(state.currentPage).then(function(page) {
            const canvas = document.getElementById('pdf-canvas-' + index);
            const context = canvas.getContext('2d');

            let viewport = page.getViewport({ scale: state.scale, rotation: state.rotation });
            const outputScale = window.devicePixelRatio || 1;

            canvas.width = Math.floor(viewport.width * outputScale);
            canvas.height = Math.floor(viewport.height * outputScale);
            canvas.style.width = Math.floor(viewport.width) + 'px';
            canvas.style.height = Math.floor(viewport.height) + 'px';

            const transform = outputScale !== 1 ? [outputScale, 0, 0, outputScale, 0, 0] : null;

            page.render({
                canvasContext: context,
                viewport: viewport,
                transform: transform
            });

            document.getElementById('page-current-' + index).innerText = state.currentPage;
            document.getElementById('zoom-text-' + index).innerText = Math.round(state.scale * 100) + '%';
        });
    }

    window.pdfZoom = function(index, delta) {
        const state = pdfDocs[index];
        if (!state) return;
        let newScale = state.scale + (delta / 100);
        if (newScale < 0.25) newScale = 0.25;
        if (newScale > 4.0) newScale = 4.0;
        state.scale = newScale;
        renderPage(index);
    };

    window.pdfPrevPage = function(index) {
        const state = pdfDocs[index];
        if (!state || state.currentPage <= 1) return;
        state.currentPage--;
        renderPage(index);
    };

    window.pdfNextPage = function(index) {
        const state = pdfDocs[index];
        if (!state || state.currentPage >= state.totalPages) return;
        state.currentPage++;
        renderPage(index);
    };

    window.pdfRotate = function(index) {
        const state = pdfDocs[index];
        if (!state) return;
        state.rotation = (state.rotation + 90) % 360;
        renderPage(index);
    };

    window.pdfFitWidth = function(index) {
        const state = pdfDocs[index];
        if (!state) return;

        state.pdf.getPage(state.currentPage).then(function(page) {
            const container = document.getElementById('pdf-scroll-' + index);
            const containerWidth = container.clientWidth - 32;

            const baseViewport = page.getViewport({ scale: 1 });
            const newScale = containerWidth / baseViewport.width;

            state.scale = newScale;
            renderPage(index);
        });
    };

})();
</script>
@endpush
@endsection