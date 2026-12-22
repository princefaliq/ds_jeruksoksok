@if ($paginator->hasPages())
                <nav role="navigation" aria-label="Pagination" class="flex items-center justify-center gap-1.5">

                    {{-- Previous --}}
                    @if ($paginator->onFirstPage())
                        <span class="inline-flex items-center justify-center min-w-[2.25rem] h-9 px-2 text-xs font-semibold text-gray-400 bg-gray-50 border border-gray-200 rounded-lg cursor-not-allowed">
                            <i class="fas fa-chevron-left text-[10px]"></i>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                        class="inline-flex items-center justify-center min-w-[2.25rem] h-9 px-2 text-xs font-bold text-[#0b2b4b] bg-white border border-gray-300 rounded-lg hover:bg-[#f7c35c] hover:text-[#0b2b4b] hover:border-[#f7c35c] transition">
                            <i class="fas fa-chevron-left text-[10px]"></i>
                        </a>
                    @endif

                    {{-- Page Numbers --}}
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span class="inline-flex items-center justify-center min-w-[2.25rem] h-9 px-2 text-xs font-semibold text-gray-500">
                                {{ $element }}
                            </span>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page"
                                        class="inline-flex items-center justify-center min-w-[2.25rem] h-9 px-2 text-xs font-bold text-white bg-[#0b2b4b] border border-[#0b2b4b] rounded-lg shadow-sm">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                    class="inline-flex items-center justify-center min-w-[2.25rem] h-9 px-2 text-xs font-bold text-[#0b2b4b] bg-white border border-gray-300 rounded-lg hover:bg-[#f7c35c] hover:text-[#0b2b4b] hover:border-[#f7c35c] transition">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                        class="inline-flex items-center justify-center min-w-[2.25rem] h-9 px-2 text-xs font-bold text-[#0b2b4b] bg-white border border-gray-300 rounded-lg hover:bg-[#f7c35c] hover:text-[#0b2b4b] hover:border-[#f7c35c] transition">
                            <i class="fas fa-chevron-right text-[10px]"></i>
                        </a>
                    @else
                        <span class="inline-flex items-center justify-center min-w-[2.25rem] h-9 px-2 text-xs font-semibold text-gray-400 bg-gray-50 border border-gray-200 rounded-lg cursor-not-allowed">
                            <i class="fas fa-chevron-right text-[10px]"></i>
                        </span>
                    @endif

                </nav>
            @endif