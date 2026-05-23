
@if ($paginator->hasPages())
    <nav class="flex justify-center mt-2">
        <ul class="pagination flex justify-center items-center space-x-1 text-sm gap-6">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="px-6 py-3 bg-blue-500 text-white rounded cursor-not-allowed text-sm font-semibold">Prev</li>
            @else
                <li><a href="{{ $paginator->previousPageUrl() }}" class="px-6 py-3 bg-blue-500 text-white rounded cursor-not-allowed text-sm font-semibold">Prev</a></li>
            @endif

            {{-- Pagination Elements --}}
            @php
                $start = max($paginator->currentPage() - 2, 1);
                $end = min($paginator->currentPage() + 2, $paginator->lastPage());
            @endphp

            @if($start > 1)
                <li><a href="{{ $paginator->url(1) }}" class="p-3 bg-gray-100 text-gray-700 hover:bg-gray-300 rounded">1</a></li>
                @if($start > 2)
                    <li class="p-3 text-gray-500">...</li>
                @endif
            @endif

            @for ($i = $start; $i <= $end; $i++)
                @if ($i == $paginator->currentPage())
                    <li class="p-3 bg-blue-500 text-white rounded">{{ $i }}</li>
                @else
                    <li class="p-3 bg-gray-100 text-gray-700 hover:bg-gray-300 rounded"><a href="{{ $paginator->url($i) }}" class="">{{ $i }}</a></li>
                @endif
            @endfor

            @if($end < $paginator->lastPage())
                @if($end < $paginator->lastPage() - 1)
                    <li class=" text-gray-500 p-3">...</li>
                @endif
                <li><a href="{{ $paginator->url($paginator->lastPage()) }}" class=" bg-gray-100 text-gray-700 hover:bg-gray-300 rounded p-4">{{ $paginator->lastPage() }}</a></li>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="px-6 py-3 bg-blue-500 text-white rounded cursor-not-allowed text-sm font-semibold"><a href="{{ $paginator->nextPageUrl() }}" class="">Next</a></li>
            @else
                <li class="px-6 py-3 bg-blue-500 text-white rounded cursor-not-allowed text-sm font-semibold">Next</li>
            @endif
        </ul>
    </nav>
@endif

