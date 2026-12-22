<header x-data="{ open: false, scrolled: false }"
        @scroll.window="scrolled = window.scrollY > 50"
        :class="scrolled ? 'bg-white shadow-lg' : 'bg-transparent'"
        class="fixed top-0 inset-x-0 z-50 transition-all duration-300">

    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 md:h-20">

            {{-- Logo --}}
            <a href="/" class="flex items-center gap-3">
                <div class="w-10 h-10 bg-primary rounded-lg flex items-center justify-center text-white font-bold text-lg">
                    D
                </div>
                <div :class="scrolled ? 'text-gray-900' : 'text-white'" class="font-bold text-lg leading-tight transition">
                    Desa Sukamaju
                    <span class="block text-xs font-normal opacity-75">Website Resmi</span>
                </div>
            </a>

            {{-- Desktop Menu --}}
            <ul :class="scrolled ? 'text-gray-700' : 'text-white'" class="hidden md:flex items-center gap-8 text-sm font-medium transition">
                <li><a href="/" class="hover:text-primary transition">Beranda</a></li>
                <li><a href="#profil" class="hover:text-primary transition">Profil</a></li>
                <li><a href="#umkm" class="hover:text-primary transition">UMKM</a></li>
                <li><a href="#wisata" class="hover:text-primary transition">Wisata</a></li>
                <li><a href="#berita" class="hover:text-primary transition">Berita</a></li>
                <li><a href="#kontak" class="px-4 py-2 bg-primary hover:bg-green-800 text-white rounded-lg transition">Kontak</a></li>
            </ul>

            {{-- Mobile Toggle --}}
            <button @click="open = !open" :class="scrolled ? 'text-gray-700' : 'text-white'" class="md:hidden p-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Mobile Menu --}}
        <div x-show="open" x-cloak x-transition class="md:hidden pb-4">
            <ul class="flex flex-col gap-2 bg-white rounded-xl p-4 shadow-lg text-gray-700 text-sm font-medium">
                <li><a href="/" @click="open = false" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Beranda</a></li>
                <li><a href="#profil" @click="open = false" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Profil</a></li>
                <li><a href="#umkm" @click="open = false" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">UMKM</a></li>
                <li><a href="#wisata" @click="open = false" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Wisata</a></li>
                <li><a href="#berita" @click="open = false" class="block px-4 py-2 hover:bg-gray-100 rounded-lg">Berita</a></li>
                <li><a href="#kontak" @click="open = false" class="block px-4 py-2 bg-primary text-white rounded-lg text-center">Kontak</a></li>
            </ul>
        </div>
    </nav>
</header>