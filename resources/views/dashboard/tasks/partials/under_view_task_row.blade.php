

<tr data-underviewtask-id="{{ $underview_task->id }}" class="hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200 ">
    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky left-0 bg-blue-100 shadow-[-4px_0px_10px_rgba(0,0,0,0.1)] z-20">
        <h3 class="capitalize font-semibold">{{ $underview_task->name }}</h3>
    </td>

    <td class="p-3 border border-dashed border-gray-200">
        <div class="rounded-full border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2

            @if($underview_task->confirmation_status === 'Pending')
                    bg-yellow-500/30 text-yellow-500
                @elseif($underview_task->confirmation_status === 'Rejected')
                    bg-red-500/30 text-red-500
                @else
                    bg-blue-500/30 text-blue-500
                @endif
                capitalize">
                {{ $underview_task->confirmation_status }}
        </div>
    </td>

    <td class="p-3 text-md text-gray-800/70 border border-dashed border-gray-200 font-bold whitespace-nowrap">
        @php
            $hours = floor($underview_task->time_consumed / 60);
            $minutes = $underview_task->time_consumed % 60;
        @endphp
        {{ $hours }}h {{ $minutes }}m
    </td>

    <td class="p-3 text-md text-gray-800/70 border border-dashed border-gray-200 font-bold whitespace-nowrap">
        {{ \Carbon\Carbon::parse($underview_task->end_date)->format('d M, Y') }}
    </td>

    <td class="whitespace-normal break-words text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
        {{ $underview_task->rejection_reason ?? '—' }}
    </td>

    <td class="p-3 border border-dashed border-gray-200">
        @if ($underview_task->user)
            <div class="text-md text-gray-800/70 font-bold whitespace-nowrap">
                {{ $underview_task->user->name }}
            </div>
        @else
            <div class="text-md text-gray-400 italic">Unassigned</div>
        @endif
    </td>

    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky right-0 bg-blue-100">
        <div class="flex justify-center items-center gap-4">
            @if ($underview_task->confirmation_status === 'Rejected')
                <button
                    class="text-red-500 hover:text-red-700 p-2 rounded-md border border-red-500 reopen-task-btn"
                    data-task-id="{{ $underview_task->id }}">
                    Reopen Task
                </button>
            @else
                <button
                    class="text-gray-500 p-2 rounded-md border border-gray-300 cursor-not-allowed" disabled>
                    Waiting for approval
                </button>
            @endif
        </div>
    </td>
</tr>


