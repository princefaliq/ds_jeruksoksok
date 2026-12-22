<!-- Kategori Informasi -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-3 w-full max-w-[820px]">

    <!-- Card 1: Informasi Berkala -->
    <a href="{{ route('public.documents.index', ['info_type' => 'berkala']) }}"
       class="relative bg-white/10 border border-white/20 rounded-xl p-3 md:p-4 flex items-center gap-3 text-left backdrop-blur-md hover:bg-[#f7c35c]/15 hover:border-[#f7c35c] hover:-translate-y-1 transition duration-200 group">
        <span class="bg-[#f7c35c] text-[#0b2b4b] w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold shrink-0">01</span>
        <div class="flex-1 min-w-0 pr-14">
            <div class="text-sm font-bold leading-tight mb-0.5">Informasi Berkala</div>
            <div class="text-[11px] opacity-70 truncate md:whitespace-normal">Dokumen rutin yang wajib dipublikasi</div>
        </div>
        <i class="fas fa-arrow-right text-xs opacity-50 group-hover:opacity-100 group-hover:translate-x-1 group-hover:text-[#f7c35c] transition shrink-0"></i>
        <!-- Badge Count: pojok kanan bawah -->
        <span class="absolute bottom-2 right-2 inline-flex items-center gap-1 bg-white/15 text-white text-[10px] leading-none px-2 py-1 rounded-full font-medium backdrop-blur-sm">
            <i class="fas fa-file-alt text-[9px] opacity-70"></i>
            {{ number_format($countBerkala ?? 0, 0, ',', '.') }}
        </span>
    </a>

    <!-- Card 2: Informasi Serta Merta -->
    <a href="{{ route('public.documents.index', ['info_type' => 'serta_merta']) }}"
       class="relative bg-white/10 border border-white/20 rounded-xl p-3 md:p-4 flex items-center gap-3 text-left backdrop-blur-md hover:bg-[#f7c35c]/15 hover:border-[#f7c35c] hover:-translate-y-1 transition duration-200 group">
        <span class="bg-[#f7c35c] text-[#0b2b4b] w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold shrink-0">02</span>
        <div class="flex-1 min-w-0 pr-14">
            <div class="text-sm font-bold leading-tight mb-0.5">Informasi Serta Merta</div>
            <div class="text-[11px] opacity-70 truncate md:whitespace-normal">Informasi mendesak & penting</div>
        </div>
        <i class="fas fa-arrow-right text-xs opacity-50 group-hover:opacity-100 group-hover:translate-x-1 group-hover:text-[#f7c35c] transition shrink-0"></i>
        <!-- Badge Count: pojok kanan bawah -->
        <span class="absolute bottom-2 right-2 inline-flex items-center gap-1 bg-white/15 text-white text-[10px] leading-none px-2 py-1 rounded-full font-medium backdrop-blur-sm">
            <i class="fas fa-file-alt text-[9px] opacity-70"></i>
            {{ number_format($countSertaMerta ?? 0, 0, ',', '.') }}
        </span>
    </a>

    <!-- Card 3: Informasi Setiap Saat -->
    <a href="{{ route('public.documents.index', ['info_type' => 'setiap_saat']) }}"
       class="relative bg-white/10 border border-white/20 rounded-xl p-3 md:p-4 flex items-center gap-3 text-left backdrop-blur-md hover:bg-[#f7c35c]/15 hover:border-[#f7c35c] hover:-translate-y-1 transition duration-200 group">
        <span class="bg-[#f7c35c] text-[#0b2b4b] w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold shrink-0">03</span>
        <div class="flex-1 min-w-0 pr-14">
            <div class="text-sm font-bold leading-tight mb-0.5">Informasi Setiap Saat</div>
            <div class="text-[11px] opacity-70 truncate md:whitespace-normal">Tersedia kapan pun diminta</div>
        </div>
        <i class="fas fa-arrow-right text-xs opacity-50 group-hover:opacity-100 group-hover:translate-x-1 group-hover:text-[#f7c35c] transition shrink-0"></i>
        <!-- Badge Count: pojok kanan bawah -->
        <span class="absolute bottom-2 right-2 inline-flex items-center gap-1 bg-white/15 text-white text-[10px] leading-none px-2 py-1 rounded-full font-medium backdrop-blur-sm">
            <i class="fas fa-file-alt text-[9px] opacity-70"></i>
            {{ number_format($countSetiapSaat ?? 0, 0, ',', '.') }}
        </span>
    </a>

</div>