
<table id="subtaskTable" class="w-full text-sm text-left text-gray-500 shadow shadow-gray-300/30">
    <thead class="text-xs text-gray-700 uppercase bg-gray-50">
        <tr class="bg-gradient-to-l from-blue-200 to-blue-600 text-white">
            <th class="p-4">Sr.No</th>
            <th class="px-6 py-3">Date</th>
            <th class="px-6 py-3">Status</th>
            <th class="px-6 py-3">Main Task</th>
            <th class="px-6 py-3">Sub Task</th>
            <th class="px-6 py-3">Time</th>
            <th class="px-6 py-3">Client</th>
        </tr>
    </thead>
    <tbody>
        @forelse($subtasks as $index => $subtask)
            <tr class="bg-white border-b hover:bg-gray-50">
                <td class="p-4">{{ $subtasks->firstItem() + $index }}</td>
                <td class="px-6 py-4">{{ $subtask->created_at->format('Y-m-d') }}</td>
                <td class="px-6 py-4">{{ $subtask->status }}</td>
                <td class="px-6 py-4">{{ optional($subtask->task->mainTask)->task_name ?? '-' }}</td>
                <td class="px-6 py-4">{{ $subtask->comment }}</td>
                <td class="px-6 py-4">
                  @php
                    $hours = floor($subtask->time_spent / 60);
                    $minutes = $subtask->time_spent % 60;
                   @endphp
                   {{ $hours }} hrs {{ $minutes }} min
                </td>
                <td class="px-6 py-4">{{ optional($subtask->task->client)->name ?? '-' }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center py-4 text-gray-400">No records found.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination -->


<div id="paginationLinks" class="mt-4">
    @if ($subtasks->lastPage() > 1)
        <nav class="flex justify-center space-x-2">
            {{-- Previous --}}
            @if ($subtasks->onFirstPage())
                <button disabled class="px-3 py-1 bg-gray-300 text-white rounded-md">Previous</button>
            @else
                <button data-page="{{ $subtasks->currentPage() - 1 }}" class="px-3 py-1 bg-blue-500 text-white rounded-md hover:bg-blue-600">Previous</button>
            @endif

            {{-- Current Page --}}
            <span class="px-3 py-1 text-sm font-semibold text-gray-700 bg-white border rounded-md">
                Page {{ $subtasks->currentPage() }} of {{ $subtasks->lastPage() }}
            </span>

            {{-- Next --}}
            @if ($subtasks->hasMorePages())
                <button data-page="{{ $subtasks->currentPage() + 1 }}" class="px-3 py-1 bg-blue-500 text-white rounded-md hover:bg-blue-600">Next</button>
            @else
                <button disabled class="px-3 py-1 bg-gray-300 text-white rounded-md">Next</button>
            @endif
        </nav>
    @endif
</div>



@if(isset($totalTimeFormatted))
    <div class="text-right font-bold text-blue-700 mt-2 mr-2">
        Total Time Spent: {{ $totalTimeFormatted }} hrs
    </div>
@endif

