<!-- ===== FLOATING ACTION BUTTONS ===== -->
<div class="fixed right-3 bottom-3 md:right-6 md:bottom-6 z-[999] flex flex-row items-center gap-2 md:gap-3 pointer-events-none">

    <!-- Tombol Permintaan (Kiri) -->
    <button id="fabPermintaan"
            class="pointer-events-auto cursor-pointer flex items-center justify-center gap-2 px-3 py-2.5 md:px-5 md:py-3.5 bg-[#f7c35c] text-[#0b2b4b] rounded-full shadow-lg hover:scale-105 hover:bg-[#ffb82e] transition-all duration-300 group">
        <i class="fas fa-file-signature text-base md:text-xl group-hover:rotate-12 transition-transform"></i>
        <span class="font-bold text-xs md:text-base whitespace-nowrap">Permintaan Informasi</span>
    </button>

    <!-- Tombol Pengaduan (Kanan) dengan Efek Pulse Zoom-Out -->
    <a href="https://kanda.bondowosokab.go.id" target="_blank" rel="noopener"
       class="pointer-events-auto cursor-pointer relative flex items-center justify-center gap-2 px-3 py-2.5 md:px-5 md:py-3.5 bg-[#d94f2b] text-white rounded-full shadow-lg 
              /* Class untuk animasi pulse ring */
              before:absolute before:inset-0 before:rounded-full before:bg-[#d94f2b] before:animate-ping before:opacity-40 before:-z-10
              hover:scale-105 hover:bg-[#e85c35] transition-all duration-300 group">
        
        <i class="fas fa-bullhorn text-base md:text-xl group-hover:-rotate-12 transition-transform relative z-10"></i>
        <span class="font-bold text-xs md:text-base whitespace-nowrap relative z-10">Pengaduan</span>
    </a>

</div>