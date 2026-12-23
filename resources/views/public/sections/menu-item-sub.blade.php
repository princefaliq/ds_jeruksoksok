@php
    $hasChildren = $item->hasChildren();
    $isActive    = $item->isActive();
    $url         = $item->getUrl();
@endphp

@if(!$hasChildren)
    <a href="{{ $url }}"
       class="block px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-brand-600
              {{ $isActive ? 'bg-brand-50 text-brand-700 font-semibold' : '' }}">
        {{ $item->name }}
    </a>
@else
    <div class="relative group/sub2">
        <a href="{{ $url }}"
           class="flex items-center justify-between px-4 py-2 text-sm text-slate-600 hover:bg-slate-50 hover:text-brand-600
                  {{ $isActive ? 'bg-brand-50 text-brand-700 font-semibold' : '' }}">
            <span>{{ $item->name }}</span>
            <i class="fa-solid fa-chevron-right text-[10px]"></i>
        </a>

        <div class="absolute right-full top-0 mr-1 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2
                    opacity-0 invisible group-hover/sub2:opacity-100 group-hover/sub2:visible
                    transition-all duration-200 z-50">
            @foreach($item->children as $sub)
                @include('public.sections.menu-item-sub', ['item' => $sub])
            @endforeach
        </div>
    </div>
@endif