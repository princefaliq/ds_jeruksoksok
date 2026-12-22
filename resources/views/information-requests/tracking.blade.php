{{-- resources/views/public/information-requests/tracking.blade.php --}}
@extends('layouts.public')

@section('title', 'Lacak Permintaan Informasi')
@section('description', 'Lacak status permintaan informasi publik Anda di PPID Kabupaten Bondowoso.')

@section('content')
    <div class="bg-gray-50 min-h-screen py-10">
        {{-- ✅ max-w-6xl, sama dengan ppid-pelaksana/index & show --}}
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Breadcrumb -->
            <nav class="flex text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
                <ol class="inline-flex items-center space-x-1 md:space-x-3">
                    <li class="inline-flex items-center">
                        <a href="/" class="hover:text-[#0b2b4b] transition">
                            <i class="fas fa-home mr-2"></i>Beranda
                        </a>
                    </li>
                    <li aria-current="page">
                        <div class="flex items-center">
                            <i class="fas fa-chevron-right text-xs mx-2 text-gray-400"></i>
                            <span class="text-gray-800 font-medium">Lacak Permintaan</span>
                        </div>
                    </li>
                </ol>
            </nav>

            <!-- Header -->
            <div class="mb-8">
                <h1 class="text-2xl md:text-3xl font-extrabold text-[#0b2b4b] leading-tight mb-2">
                    Lacak Permintaan Informasi
                </h1>
                <p class="text-gray-500 text-sm md:text-base">
                    Masukkan nomor tiket yang Anda terima saat mengajukan permintaan informasi publik untuk melihat status terkini.
                </p>
            </div>

            {{-- Alert jika tiket tidak ditemukan --}}
            @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg flex items-start gap-3">
                    <i class="fas fa-exclamation-circle text-red-500 mt-0.5"></i>
                    <p class="text-sm text-red-700">{{ session('error') }}</p>
                </div>
            @endif

            {{-- ✅ Grid 3 kolom seperti halaman show ppid-pelaksana --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Kolom Kiri: Form & Hasil (2/3) -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- Card Form Pencarian -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 md:p-8">
                        <div class="flex items-center gap-3 mb-5 pb-4 border-b border-gray-100">
                            <div class="w-11 h-11 rounded-xl bg-[#0b2b4b] text-[#f7c35c] flex items-center justify-center shrink-0">
                                <i class="fas fa-search text-lg"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-bold text-gray-800">Cek Status Permintaan</h3>
                                <p class="text-sm text-gray-500">Format nomor tiket: <span class="font-mono font-semibold text-[#0b2b4b]">PPID-2026-XXXX</span></p>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('public.information-requests.tracking.check') }}" class="flex flex-col sm:flex-row gap-3">
                            @csrf
                            <div class="flex-1 relative">
                                <i class="fas fa-ticket-alt absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                                <input type="text" name="ticket_number" value="{{ old('ticket_number', $ticketNumber ?? '') }}"
                                       placeholder="Contoh: PPID-2026-0001"
                                       required autocomplete="off"
                                       class="w-full pl-9 pr-3 py-3 text-sm border-2 border-[#d4dde8] rounded-xl focus:outline-none focus:border-[#f7c35c] focus:ring-2 focus:ring-[#f7c35c]/20 transition uppercase">
                            </div>
                            <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 bg-[#0b2b4b] hover:bg-[#f7c35c] hover:text-[#0b2b4b] text-white font-bold py-3 px-6 rounded-xl transition duration-300 shadow-md">
                                <i class="fas fa-paper-plane text-xs"></i> Lacak Sekarang
                            </button>
                        </form>

                        @error('ticket_number')
                        <p class="mt-3 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- ============================================
                         HASIL PELACAKAN
                    ============================================ --}}
                    @isset($request)
                        @php
                            $statusMap = [
                                'pending'    => [
                                    'label'   => 'Menunggu Diproses',
                                    'icon'    => 'fa-clock',
                                    'color'   => 'amber',
                                    'bg'      => 'bg-amber-50',
                                    'text'    => 'text-amber-700',
                                    'border'  => 'border-amber-200',
                                    'message' => 'Permintaan Anda telah diterima dan sedang dalam antrean verifikasi oleh petugas PPID.',
                                    'step'    => 1,
                                ],
                                'processing' => [
                                    'label'   => 'Sedang Diproses',
                                    'icon'    => 'fa-spinner',
                                    'color'   => 'blue',
                                    'bg'      => 'bg-blue-50',
                                    'text'    => 'text-blue-700',
                                    'border'  => 'border-blue-200',
                                    'message' => 'Permintaan Anda sedang ditindaklanjuti oleh PPID Pelaksana terkait.',
                                    'step'    => 2,
                                ],
                                'completed'  => [
                                    'label'   => 'Selesai',
                                    'icon'    => 'fa-check-circle',
                                    'color'   => 'emerald',
                                    'bg'      => 'bg-emerald-50',
                                    'text'    => 'text-emerald-700',
                                    'border'  => 'border-emerald-200',
                                    'message' => 'Permintaan informasi Anda telah selesai diproses. Informasi telah dikirimkan sesuai metode yang dipilih.',
                                    'step'    => 3,
                                ],
                                'rejected'   => [
                                    'label'   => 'Ditolak',
                                    'icon'    => 'fa-times-circle',
                                    'color'   => 'red',
                                    'bg'      => 'bg-red-50',
                                    'text'    => 'text-red-700',
                                    'border'  => 'border-red-200',
                                    'message' => 'Mohon maaf, permintaan Anda tidak dapat diproses. Silakan hubungi PPID untuk informasi lebih lanjut.',
                                    'step'    => 0,
                                ],
                            ];

                            $current = $statusMap[$request->status] ?? $statusMap['pending'];

                            $steps = [
                                1 => ['key' => 'pending',    'label' => 'Diterima',  'icon' => 'fa-inbox'],
                                2 => ['key' => 'processing', 'label' => 'Diproses',  'icon' => 'fa-cogs'],
                                3 => ['key' => 'completed',  'label' => 'Selesai',   'icon' => 'fa-check'],
                            ];

                            $isRejected = $request->status === 'rejected';
                            $currentStep = $current['step'];

                            $receiveMethodLabels = [
                                'email'    => 'Email',
                                'whatsapp' => 'WhatsApp',
                                'pickup'   => 'Ambil di Kantor',
                            ];
                        @endphp

                        {{-- Card Status Utama --}}
                        <div class="bg-white rounded-2xl shadow-sm border {{ $current['border'] }} overflow-hidden">
                            <div class="{{ $current['bg'] }} px-6 py-5 border-b {{ $current['border'] }}">
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 h-12 rounded-full {{ $current['bg'] }} border-2 {{ $current['border'] }} flex items-center justify-center shrink-0">
                                            <i class="fas {{ $current['icon'] }} {{ $current['text'] }} text-xl {{ $request->status === 'processing' ? 'fa-spin' : '' }}"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Status Permintaan</p>
                                            <p class="text-lg font-extrabold {{ $current['text'] }}">{{ $current['label'] }}</p>
                                        </div>
                                    </div>
                                    <div class="text-left sm:text-right">
                                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Nomor Tiket</p>
                                        <p class="text-base font-bold font-mono text-[#0b2b4b] tracking-wider">{{ $request->ticket_number }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="p-6">
                                <p class="text-sm text-gray-600 leading-relaxed mb-6">{{ $current['message'] }}</p>

                                {{-- Timeline Progress (kecuali rejected) --}}
                                @unless($isRejected)
                                    <div class="relative">
                                        <div class="flex items-center justify-between relative">
                                            <div class="absolute top-5 left-0 right-0 h-0.5 bg-gray-200 z-0"></div>
                                            <div class="absolute top-5 left-0 h-0.5 bg-[#f7c35c] z-0 transition-all duration-500"
                                                 style="width: {{ $currentStep > 1 ? (($currentStep - 1) / 2 * 100) : 0 }}%"></div>

                                            @foreach($steps as $num => $step)
                                                @php
                                                    $isDone    = $num <= $currentStep;
                                                    $isActive  = $num === $currentStep;
                                                @endphp
                                                <div class="relative z-10 flex flex-col items-center flex-1">
                                                    <div class="w-10 h-10 rounded-full flex items-center justify-center border-2 transition
                                                    {{ $isDone ? 'bg-[#0b2b4b] border-[#0b2b4b] text-[#f7c35c]' : 'bg-white border-gray-300 text-gray-400' }}
                                                    {{ $isActive ? 'ring-4 ring-[#f7c35c]/30' : '' }}">
                                                        <i class="fas {{ $step['icon'] }} text-xs"></i>
                                                    </div>
                                                    <p class="mt-2 text-[11px] sm:text-xs font-semibold text-center
                                                    {{ $isDone ? 'text-[#0b2b4b]' : 'text-gray-400' }}">
                                                        {{ $step['label'] }}
                                                    </p>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endunless
                            </div>
                        </div>

                        {{-- Grid Detail --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                            {{-- Detail Pemohon --}}
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                                <h3 class="text-sm font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100 flex items-center gap-2">
                                    <i class="fas fa-user-circle text-[#0b2b4b]"></i> Data Pemohon
                                </h3>
                                <dl class="space-y-3 text-sm">
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-gray-500">Nama</dt>
                                        <dd class="font-semibold text-gray-800 text-right">{{ $request->name }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-gray-500">NIK</dt>
                                        <dd class="font-mono text-gray-800 text-right">{{ substr($request->nik, 0, 6) . '******' . substr($request->nik, -4) }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-gray-500">Email</dt>
                                        <dd class="text-gray-800 text-right break-all">{{ $request->email }}</dd>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-gray-500">No. WhatsApp</dt>
                                        <dd class="text-gray-800 text-right">{{ $request->phone }}</dd>
                                    </div>
                                    @if($request->job)
                                        <div class="flex justify-between gap-3">
                                            <dt class="text-gray-500">Pekerjaan</dt>
                                            <dd class="text-gray-800 text-right">{{ $request->job }}</dd>
                                        </div>
                                    @endif
                                </dl>
                            </div>

                            {{-- Detail Permintaan --}}
                            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                                <h3 class="text-sm font-bold text-gray-800 mb-4 pb-3 border-b border-gray-100 flex items-center gap-2">
                                    <i class="fas fa-file-alt text-[#0b2b4b]"></i> Detail Permintaan
                                </h3>
                                <dl class="space-y-3 text-sm">
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-gray-500">Tanggal Ajuan</dt>
                                        <dd class="font-semibold text-gray-800 text-right">
                                            {{ $request->created_at->translatedFormat('d F Y') }}
                                        </dd>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-gray-500">Waktu</dt>
                                        <dd class="text-gray-800 text-right">{{ $request->created_at->format('H:i') }} WIB</dd>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-gray-500">PPID Tujuan</dt>
                                        <dd class="font-semibold text-gray-800 text-right">
                                            {{ $request->target_opd_name ?: ($request->target_opd_code ?: '-') }}
                                        </dd>
                                    </div>
                                    <div class="flex justify-between gap-3">
                                        <dt class="text-gray-500">Cara Perolehan</dt>
                                        <dd class="text-gray-800 text-right">
                                            {{ $receiveMethodLabels[$request->receive_method] ?? $request->receive_method }}
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>

                        {{-- Informasi yang Dibutuhkan --}}
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-sm font-bold text-gray-800 mb-3 pb-3 border-b border-gray-100 flex items-center gap-2">
                                <i class="fas fa-info-circle text-[#0b2b4b]"></i> Informasi yang Dibutuhkan
                            </h3>
                            <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $request->information_needed }}</p>
                        </div>

                        {{-- Tujuan Penggunaan --}}
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-sm font-bold text-gray-800 mb-3 pb-3 border-b border-gray-100 flex items-center gap-2">
                                <i class="fas fa-bullseye text-[#0b2b4b]"></i> Alasan &amp; Tujuan Penggunaan
                            </h3>
                            <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $request->purpose }}</p>
                        </div>
                    @endisset
                </div>

                <!-- Kolom Kanan: Sidebar (1/3) -->
                <div class="lg:col-span-1 space-y-6">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 sticky top-24">

                        @isset($request)
                            {{-- Sidebar: Ringkasan Status --}}
                            <h3 class="text-xl font-bold text-gray-800 mb-6">Ringkasan</h3>

                            <div class="space-y-5">
                                <div class="flex items-start gap-3">
                                    <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">Status</p>
                                        <p class="text-sm {{ $current['text'] }} font-semibold">{{ $current['label'] }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">Nomor Tiket</p>
                                        <p class="text-sm font-mono text-gray-500 break-all">{{ $request->ticket_number }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">Tanggal Ajuan</p>
                                        <p class="text-sm text-gray-500">{{ $request->created_at->translatedFormat('d M Y') }}</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <i class="fas fa-check-circle text-green-500 text-xl mt-0.5"></i>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">PPID Tujuan</p>
                                        <p class="text-sm text-gray-500 break-all">{{ $request->target_opd_name ?: ($request->target_opd_code ?: '-') }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="mt-8 pt-6 border-t border-gray-100 space-y-3">
                                <a href="{{ route('public.information-requests.tracking') }}"
                                   class="w-full inline-flex items-center justify-center gap-2 bg-[#0b2b4b] hover:bg-[#f7c35c] hover:text-[#0b2b4b] text-white font-bold py-3 px-4 rounded-xl transition duration-300 shadow-md">
                                    <i class="fas fa-search"></i> Lacak Tiket Lain
                                </a>
                                <a href="/"
                                   class="w-full inline-flex items-center justify-center gap-2 bg-white border border-gray-200 hover:border-[#f7c35c] hover:text-[#0b2b4b] text-gray-700 font-bold py-3 px-4 rounded-xl transition duration-300">
                                    <i class="fas fa-home"></i> Kembali ke Beranda
                                </a>
                            </div>
                        @else
                            {{-- Sidebar: Info bantuan saat belum submit --}}
                            <h3 class="text-xl font-bold text-gray-800 mb-6">Informasi</h3>

                            <div class="space-y-5">
                                <div class="flex items-start gap-3">
                                    <i class="fas fa-lightbulb text-[#f7c35c] text-xl mt-0.5"></i>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">Nomor Tiket</p>
                                        <p class="text-sm text-gray-500">Diberikan otomatis setelah permintaan berhasil dikirim. Format: <span class="font-mono">PPID-2026-XXXX</span></p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <i class="fas fa-clock text-[#f7c35c] text-xl mt-0.5"></i>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">Waktu Proses</p>
                                        <p class="text-sm text-gray-500">Maksimal 10 hari kerja sesuai UU KIP No. 14 Tahun 2008.</p>
                                    </div>
                                </div>

                                <div class="flex items-start gap-3">
                                    <i class="fas fa-info-circle text-[#f7c35c] text-xl mt-0.5"></i>
                                    <div>
                                        <p class="text-sm font-semibold text-gray-800">Belum Mengajukan?</p>
                                        <p class="text-sm text-gray-500">Klik tombol <strong>Permintaan Informasi</strong> di pojok kanan bawah halaman untuk mengajukan permintaan baru.</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Tombol Aksi -->
                            <div class="mt-8 pt-6 border-t border-gray-100 space-y-3">
                                <a href="/"
                                   class="w-full inline-flex items-center justify-center gap-2 bg-[#0b2b4b] hover:bg-[#f7c35c] hover:text-[#0b2b4b] text-white font-bold py-3 px-4 rounded-xl transition duration-300 shadow-md">
                                    <i class="fas fa-home"></i> Kembali ke Beranda
                                </a>
                            </div>
                        @endisset
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
