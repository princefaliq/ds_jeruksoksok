@php
    $hasChildren = $item->hasChildren();
    $isActive    = $item->isActive();
    $url         = $item->getUrl();
    $depth       = $depth ?? 0;
    $uniqueId    = 'mob-' . $item->id . '-' . $depth;
@endphp

@if(!$hasChildren)
    <a href="{{ $url }}"
        style="padding-left: {{ 1 + $depth * 1 }}rem"
        class="block pr-4 py-2 rounded-xl text-sm font-medium
              {{ $depth === 0 ? '' : 'pl-' . (4 + $depth * 4) }}
              {{ $isActive ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
        {{ $item->name }}
    </a>
@else
    <div>
        <button type="button"
            onclick="toggleMobileSub('{{ $uniqueId }}')"
            style="padding-left: {{ 1 + $depth * 1 }}rem"
            class="w-full flex items-center justify-between pr-4 py-2 rounded-xl text-sm font-medium 
                       {{ $depth === 0 ? '' : 'pl-' . (4 + $depth * 4) }}
                       {{ $isActive ? 'bg-brand-50 text-brand-700 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
            <span>{{ $item->name }}</span>
            <i class="fa-solid fa-chevron-down text-[10px] transition-transform" id="icon-{{ $uniqueId }}"></i>
        </button>

        <div id="{{ $uniqueId }}" class="hidden pl-2 mt-1 space-y-1 border-l-2 border-slate-100 ml-4">
            @foreach($item->children as $child)
                @include('public.sections.menu-mobile-item', ['item' => $child, 'depth' => $depth + 1])
            @endforeach
        </div>
    </div>
@endif