<header class="sticky top-0 z-50 glass border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-20">

            {{-- LOGO --}}
            <a href="{{ url('/') }}" class="flex items-center gap-3">
                @php
                    $logoPath = setting('site_logo');
                    $logoUrl = $logoPath ? asset('storage/' . $logoPath) : null;
                @endphp

                @if($logoUrl)
                    {{-- Logo dari setting --}}
                    <div class="w-12 h-12 rounded-xl bg-white border border-slate-200 flex items-center justify-center shadow-sm overflow-hidden p-1.5">
                        <img src="{{ $logoUrl }}"
                            alt="Logo {{ setting('village_name', 'Desa') }}"
                            class="w-full h-full object-contain">
                    </div>
                @else
                    {{-- Fallback: ikon perisai jika logo belum diatur --}}
                    <div class="w-12 h-12 rounded-xl bg-brand-600 flex items-center justify-center text-white shadow-lg shadow-brand-600/30">
                        <i class="fa-solid fa-shield-halved text-2xl"></i>
                    </div>
                @endif

                <div>
                    <span class="text-xs font-bold tracking-wider uppercase text-brand-600 block">Pemerintah Desa</span>
                    <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">{{ strtoupper(setting('village_name', 'Jeruk SokSok')) }}</h1>
                </div>
            </a>

            {{-- DESKTOP NAV (MULTILEVEL) --}}
            <nav class="hidden lg:flex items-center gap-1 bg-slate-100/80 p-1.5 rounded-full border border-slate-200">
                @foreach($menuItems ?? [] as $item)
                    @include('public.sections.menu-item', ['item' => $item, 'depth' => 0])
                @endforeach
            </nav>

            {{-- MOBILE TOGGLE --}}
            <button id="mobileMenuBtn" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100" aria-label="Toggle menu">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>
        </div>
    </div>

    {{-- MOBILE MENU (MULTILEVEL ACCORDION) --}}
    <div id="mobileMenu" class="hidden lg:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-1 max-h-[calc(100vh-5rem)] overflow-y-auto">
        @foreach($menuItems ?? [] as $item)
            @include('public.sections.menu-mobile-item', ['item' => $item, 'depth' => 0])
        @endforeach
    </div>
</header>

<script>
    function toggleMobileSub(id) {
        const el = document.getElementById(id);
        const icon = document.getElementById('icon-' + id);
        if (!el) return;
        el.classList.toggle('hidden');
        icon?.classList.toggle('rotate-180');
    }
</script>