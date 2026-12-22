@php
    $url = $menu->url;
    $path = trim(parse_url($url, PHP_URL_PATH) ?? '', '/');

    $children = $menu->children ?? collect();
    $hasChildren = $children->count() > 0;
    $level = $level ?? 0;

    if ($hasChildren) {
        $isActive = $children->contains(function ($c) {
            if ($c->url === '#' || $c->url === '') return false;
            $p = trim(parse_url($c->url, PHP_URL_PATH) ?? '', '/');
            if ($p === '') return false;
            return request()->is($p) || request()->is($p . '/*');
        });
    } else {
        if ($url === '#' || $url === '') {
            $isActive = false;
        } elseif ($path === '') {
            $isActive = $level === 0 && request()->path() === '/';
        } else {
            $isActive = request()->is($path) || request()->is($path . '/*');
        }
    }

    // Override final: url '#' atau kosong tidak pernah aktif
    if ($url === '#' || $url === '') {
        $isActive = false;
    }
@endphp
<li class="w-full md:w-auto relative group">

    @if($hasChildren)
        <div class="flex items-center justify-between md:justify-start">
            {{-- PARENT DENGAN CHILD: TIDAK ADA GARIS BAWAH SAMA SEKALI --}}
            <a href="{{ $url }}"
               class="submenu-trigger inline-flex items-center gap-1 py-2 md:py-0 pb-1 font-semibold text-sm
                      {{ $isActive ? 'text-[#f7c35c]' : 'text-white hover:text-[#f7c35c]' }}
                      transition-colors duration-200">
                {{ $menu->name }}
                <i class="fas fa-chevron-down text-[10px] hidden md:inline-block transition-transform group-hover:rotate-180"></i>
            </a>
            <button type="button"
                    class="submenu-toggle md:hidden text-white px-2 py-2"
                    aria-expanded="false">
                <i class="fas fa-chevron-down text-xs transition-transform"></i>
            </button>
        </div>

        <div class="submenu-wrap
                    hidden md:block md:absolute
                    {{ $level === 0 ? 'md:left-0 md:top-full md:min-w-[240px]' : 'md:left-full md:top-[-12px] md:min-w-[220px]' }}
                    {{ $level === 0 ? 'md:pt-3' : 'md:pl-2' }}
                    md:opacity-0 md:invisible md:group-hover:opacity-100 md:group-hover:visible
                    md:transition-all md:duration-200
                    z-[60]">

            <ul class="submenu hidden md:block
                       bg-[#0f355a] border border-[#2d4b6e] rounded-xl
                       shadow-2xl shadow-black/40 overflow-hidden
                       w-full md:w-auto list-none pl-4 md:pl-0 py-2">
                @foreach($children as $child)
                    @include('partials.menu-item', ['menu' => $child, 'level' => $level + 1])
                @endforeach
            </ul>
        </div>

    @else
        {{-- LEVEL 0 TANPA CHILD (mis. Beranda): garis bawah hanya jika aktif --}}
        @if($level === 0)
            <a href="{{ $url }}"
            class="block py-2 md:py-0 font-semibold text-sm pb-1 border-b-2
                    {{ $isActive
                            ? 'border-[#f7c35c] text-white'
                            : 'border-transparent text-white hover:text-[#f7c35c] hover:border-[#f7c35c]' }}
                    transition-colors duration-200">
                {{ $menu->name }}
            </a>
        @else
            {{-- CHILD (level >= 1): indikator border kiri, tanpa garis bawah --}}
            <a href="{{ $url }}"
               class="flex items-center gap-2 px-4 py-3 text-sm font-medium border-l-4
                      {{ $isActive ? 'border-[#f7c35c] text-[#f7c35c] bg-white/5' : 'border-transparent text-gray-100 hover:text-[#f7c35c] hover:bg-white/10' }}
                      transition-colors duration-200">
                {{ $menu->name }}
            </a>
        @endif
    @endif

</li>