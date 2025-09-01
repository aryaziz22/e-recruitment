@if ($paginator->hasPages())
    <nav class="flex items-center justify-center" aria-label="Pagination">
        <div class="flex items-center space-x-2">
            {{-- Tombol First Page '<<' --}}
            <a href="{{ $paginator->onFirstPage() ? '#' : $paginator->url(1) }}"
               class="flex items-center justify-center w-8 h-8 bg-white rounded-full {{ $paginator->onFirstPage() ? 'text-gray-300 cursor-default' : 'text-[#17171D] hover:bg-gray-100' }}">
                <span class="sr-only">First</span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18.75 19.5l-7.5-7.5 7.5-7.5m-6 15L5.25 12l7.5-7.5" />
                </svg>
            </a>

            {{-- Tombol Previous '<' --}}
            <a href="{{ $paginator->previousPageUrl() }}"
               class="flex items-center justify-center w-8 h-8 bg-white rounded-full {{ $paginator->onFirstPage() ? 'text-gray-300 cursor-default' : 'text-[#17171D] hover:bg-gray-100' }}">
                <span class="sr-only">Previous</span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                </svg>
            </a>

            {{-- Elemen Halaman (Angka & ...) --}}
            @foreach ($elements as $element)
                {{-- Ellipsis "..." --}}
                @if (is_string($element))
                    <span class="flex items-center justify-center w-8 h-8 text-sm font-medium bg-white rounded-full text-[#17171D]">{{ $element }}</span>
                @endif

                {{-- Array Halaman --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <a href="#" aria-current="page" class="flex items-center justify-center w-8 h-8 text-sm font-medium text-white bg-[#48A7BA] rounded-full">{{ $page }}</a>
                        @else
                            <a href="{{ $url }}" class="flex items-center justify-center w-8 h-8 text-sm font-medium bg-white rounded-full text-[#17171D] hover:bg-gray-100">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Tombol Next '>' --}}
            <a href="{{ $paginator->nextPageUrl() }}"
               class="flex items-center justify-center w-8 h-8 bg-white rounded-full {{ !$paginator->hasMorePages() ? 'text-gray-300 cursor-default' : 'text-[#17171D] hover:bg-gray-100' }}">
                <span class="sr-only">Next</span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                </svg>
            </a>

            {{-- Tombol Last Page '>>' --}}
            <a href="{{ !$paginator->hasMorePages() ? '#' : $paginator->url($paginator->lastPage()) }}"
               class="flex items-center justify-center w-8 h-8 bg-white rounded-full {{ !$paginator->hasMorePages() ? 'text-gray-300 cursor-default' : 'text-[#17171D] hover:bg-gray-100' }}">
                <span class="sr-only">Last</span>
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 4.5l7.5 7.5-7.5 7.5m6-15l7.5 7.5-7.5 7.5" />
                </svg>
            </a>
        </div>
    </nav>
@endif