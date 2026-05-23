



 
@if ($paginator->hasPages())
    <nav class="flex justify-center mt-2">
        <ul class="pagination flex space-x-1 text-sm">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="px-2 py-1 bg-gray-200 text-gray-500 rounded cursor-not-allowed">Prev</li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" class="px-2 py-1 bg-gray-100 text-gray-700 hover:bg-gray-300 rounded">Prev</a></li>
            @endif

            {{-- Pagination Elements --}}
            @php
                $start = max($paginator->currentPage() - 2, 1);
                $end = min($paginator->currentPage() + 2, $paginator->lastPage());
            @endphp

            @if($start > 1)
                <li><a href="{{ $paginator->url(1) }}" class="px-2 py-1 bg-gray-100 text-gray-700 hover:bg-gray-300 rounded">1</a></li>
                @if($start > 2)
                    <li class="px-2 py-1 text-gray-500">...</li>
                @endif
            @endif

            @for ($i = $start; $i <= $end; $i++)
                @if ($i == $paginator->currentPage())
                    <li class="px-2 py-1 bg-blue-500 text-white rounded">{{ $i }}</li>
                @else
                    <li><a href="{{ $paginator->url($i) }}" class="px-2 py-1 bg-gray-100 text-gray-700 hover:bg-gray-300 rounded">{{ $i }}</a></li>
                @endif
            @endfor

            @if($end < $paginator->lastPage())
                @if($end < $paginator->lastPage() - 1)
                    <li class="px-2 py-1 text-gray-500">...</li>
                @endif
                <li><a href="{{ $paginator->url($paginator->lastPage()) }}" class="px-2 py-1 bg-gray-100 text-gray-700 hover:bg-gray-300 rounded">{{ $paginator->lastPage() }}</a></li>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li><a href="{{ $paginator->nextPageUrl() }}" class="px-2 py-1 bg-gray-100 text-gray-700 hover:bg-gray-300 rounded">Next</a></li>
            @else
                <li class="px-2 py-1 bg-gray-200 text-gray-500 rounded cursor-not-allowed">Next</li>
            @endif
        </ul>
    </nav>
@endif

