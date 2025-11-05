@if ($paginator->hasPages())
    <nav class="flex flex-wrap items-center justify-center lg:justify-end mt-4 gap-2">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="px-3 py-2 bg-gray-200 text-gray-500 rounded-md cursor-not-allowed text-sm">
                {{ __('Previous') }}
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
               class="px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm">
                {{ __('Previous') }}
            </a>
        @endif

        {{-- Pagination Elements --}}
        @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
                <span class="px-3 py-2 bg-gray-200 text-gray-500 rounded-md text-sm">{{ $element }}</span>
            @endif

            {{-- Array Of Links --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    @if ($page == $paginator->currentPage())
                        <span class="px-3 py-2 bg-blue-600 text-white rounded-md text-sm">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}"
                           class="px-3 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm">
                            {{ $page }}
                        </a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next"
               class="px-3 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm">
                {{ __('Next') }}
            </a>
        @else
            <span class="px-3 py-2 bg-gray-200 text-gray-500 rounded-md cursor-not-allowed text-sm">
                {{ __('Next') }}
            </span>
        @endif
    </nav>
@endif
