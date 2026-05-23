@if ($tasks->hasPages())
<nav role="navigation" aria-label="Pagination" class="flex justify-end py-2 pr-4">
  <ul class="inline-flex items-center -space-x-px text-sm">
    {{-- Prev --}}
    @if ($tasks->onFirstPage())
      <li><span class="px-3 py-2 text-gray-500 border rounded-l cursor-not-allowed">&laquo;</span></li>
    @else
      <li><a href="{{ $tasks->previousPageUrl() }}" class="px-3 py-2 text-gray-700 border rounded-l hover:bg-gray-100">&laquo;</a></li>
    @endif

    {{-- Numbers --}}
    @foreach ($tasks->getUrlRange(1, $tasks->lastPage()) as $num => $url)
      @if ($num == $tasks->currentPage())
        <li><span class="px-3 py-2 bg-blue-600 text-white border">{{ $num }}</span></li>
      @else
        <li><a href="{{ $url }}" class="px-3 py-2 text-gray-700 border hover:bg-gray-100">{{ $num }}</a></li>
      @endif
    @endforeach

    {{-- Next --}}
    @if ($tasks->hasMorePages())
      <li><a href="{{ $tasks->nextPageUrl() }}" class="px-3 py-2 text-gray-700 border rounded-r hover:bg-gray-100">&raquo;</a></li>
    @else
      <li><span class="px-3 py-2 text-gray-500 border rounded-r cursor-not-allowed">&raquo;</span></li>
    @endif
  </ul>
</nav>
@endif
