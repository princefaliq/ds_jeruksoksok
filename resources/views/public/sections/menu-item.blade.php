@php
    $hasChildren = $item->hasChildren();
    $isActive    = $item->isActive();
    $url         = $item->getUrl();
    $depth       = $depth ?? 0;
@endphp

@if(!$hasChildren)
    {{-- ITEM TANPA CHILDREN --}}
    <a href="{{ $url }}"
       class="px-4 py-2 rounded-full text-sm font-{{ $depth === 0 ? 'semibold' : 'medium' }}
              {{ $isActive ? 'bg-white text-brand-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}
              transition whitespace-nowrap">
        {{ $item->name }}
    </a>
@else
    {{-- ITEM DENGAN CHILDREN (DROPDOWN) --}}
    <div class="relative group">
        <a href="{{ $url }}"
           class="px-4 py-2 rounded-full text-sm font-semibold
                  {{ $isActive ? 'bg-white text-brand-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}
                  flex items-center gap-1 transition whitespace-nowrap">
            {{ $item->name }}
            <i class="fa-solid fa-chevron-down text-[10px] transition group-hover:rotate-180"></i>
        </a>

        {{-- Dropdown level 1 --}}
        <div class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2
                    opacity-0 invisible group-hover:opacity-100 group-hover:visible
                    transition-all duration-200 z-50">
            @foreach($item->children as $child)
                @if($child->hasChildren())
                    {{-- Sub-dropdown (level 2+) --}}
                    <div class="relative group/sub">
                        <a href="{{ $child->getUrl() }}"
                           class="flex items-center justify-between px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-brand-600
                                  {{ $child->isActive() ? 'bg-brand-50 text-brand-700 font-semibold' : '' }}">
                            <span>{{ $child->name }}</span>
                            <i class="fa-solid fa-chevron-right text-[10px]"></i>
                        </a>

                        {{-- Sub-dropdown panel --}}
                        <div class="absolute right-full top-0 mr-1 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2
                                    opacity-0 invisible group-hover/sub:opacity-100 group-hover/sub:visible
                                    transition-all duration-200 z-50">
                            @foreach($child->children as $grandchild)
                                @include('public.sections.menu-item-sub', ['item' => $grandchild])
                            @endforeach
                        </div>
                    </div>
                @else
                    {{-- Child biasa (tanpa children) --}}
                    <a href="{{ $child->getUrl() }}"
                       class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-brand-600
                              {{ $child->isActive() ? 'bg-brand-50 text-brand-700 font-semibold' : '' }}">
                        {{ $child->name }}
                    </a>
                @endif
            @endforeach
        </div>
    </div>
@endif