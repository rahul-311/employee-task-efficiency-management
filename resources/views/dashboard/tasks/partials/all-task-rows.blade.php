@foreach ($tasks as $task)
<tr class="hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200 ">
    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky left-0 bg-blue-100 shadow-[-4px_0px_10px_rgba(0,0,0,0.1)] z-20">
        <a href="javascript:void(0)" class="open-modal-tasks flex gap-2 items-center transition h-18 justify-start" data-task-id="{{ $task->id }}">
            <h3 class="capitalize font-semibold">{{ $task->name }}</h3>
        </a>
    </td>

    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
        <h3 class="capitalize font-semibold">{{ $task->department->name }}</h3>
    </td>

    <td class="p-3 border border-dashed border-gray-200">
        @if ($task->status === 'Completed')

             <div class="rounded-full border w-32 text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2
                            bg-green-200 text-green-500
                        capitalize">
                {{ $task->status }}
            </div>

        @elseif ($task->status === 'Under View')

             <div class="rounded-full w-32 border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2
                            bg-orange-200 text-orange-500
                        capitalize">
                {{ $task->status }}
            </div>

        @else

            <div class="rounded-full w-32 border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2
                            bg-blue-500/30 text-blue-500
                        capitalize">
                {{ $task->status }}
            </div>


        @endif
    </td>


    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
        @php
            $hours = floor($task->time_consumed / 60);
            $minutes = $task->time_consumed % 60;
        @endphp
        {{ $hours }}h {{ $minutes }}m
    </td>


      <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">

            @php
            $hours_abm_est = floor($task->estimate_time / 60);
            $minutes_abm_est = $task->estimate_time % 60;
            @endphp

            {{ $hours_abm_est }}h {{ $minutes_abm_est }}m

        </td>


      <td class="text-md font-semibold text-gray-800   hover:text-blue-500 border border-dashed border-gray-200 px-2">
       <div>
        <div class="flex items-center justify-center gap-3">
            <div class="relative flex -space-x-3 avatarGroup   items-center">
                @foreach($task->taskAssignments as $assignment)
                    @if($assignment->assignBy && $assignment->assignBy->profile_picture)
                        <span class="relative  flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                            <img class="aspect-square size-full" src="{{ asset('storage/employees/' . $assignment->assignBy->profile_picture) }}" alt="{{ $assignment->assignBy->name }}">
                        </span>
                    @else
                        <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                            <img class="aspect-square size-full" src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}" alt="Default Avatar">
                        </span>
                    @endif
                @endforeach
            </div>
        </div>

    </td>

    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
       <div>
        <div class="flex items-center justify-center gap-3">
            <div class="relative flex -space-x-3 avatarGroup   items-center">
                @foreach($task->taskAssignments as $assignment)
                    @if($assignment->assignTo && $assignment->assignTo->profile_picture)
                        <span class="relative  flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                            <img class="aspect-square size-full" src="{{ asset('storage/employees/' . $assignment->assignTo->profile_picture) }}" alt="{{ $assignment->assignTo->name }}">
                        </span>
                    @else
                        <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                            <img class="aspect-square size-full" src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}" alt="Default Avatar">
                        </span>
                    @endif
                @endforeach
            </div>
        </div>

    </td>

    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
        <div class="rounded-full text-center text-xs font-semibold text-white
            {{ $task->priority === 'High' ? 'bg-red-500' : ($task->priority === 'Medium' ? 'bg-yellow-500' : 'bg-green-500') }}">
            {{ $task->priority }}
        </div>
    </td>

    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
        <div class="text-gray-800/70 font-semibold whitespace-nowrap">
            {{ \Carbon\Carbon::parse($task->start_date)->format('d M, Y') }}
        </div>
    </td>

    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
        <div class="text-gray-800/70 font-semibold whitespace-nowrap">
            {{-- {{ \Carbon\Carbon::parse($task->end_date)->format('d M, Y') }} --}}

               @if ($task->end_date->isPast())
                    <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                        {{ $task->end_date->diffForHumans() }} (Overdue)
                    </span>
                @else
                    <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                        {{ $task->end_date->diffForHumans() }} remaining
                    </span>
                @endif
        </div>
    </td>

    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky right-0 bg-blue-100">
        <div class="flex justify-center items-center gap-4">
            <button class="text-blue-500 hover:text-blue-700 p-2 rounded-md border border-blue-500 editTaskBtn" data-task-id="{{ $task->id }}">
                 <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    class="h-4 w-4 fill-blue-500"
                    fill="rgba(0,0,0,0.7294117647058823)">
                    <path
                        d="M6.41421 15.89L16.5563 5.74785L15.1421 4.33363L5 14.4758V15.89H6.41421ZM7.24264 17.89H3V13.6473L14.435 2.21231C14.8256 1.82179 15.4587 1.82179 15.8492 2.21231L18.6777 5.04074C19.0682 5.43126 19.0682 6.06443 18.6777 6.45495L7.24264 17.89ZM3 19.89H21V21.89H3V19.89Z">
                    </path>
                </svg>
            </button>


            <button data-task-id="{{ $task->id }}"
                class="delete-task-btn text-red-500 hover:text-red-700 border p-2 rounded-md border-amber-500">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                    class="h-4 w-4 fill-amber-500">
                    <path
                        d="M17 6H22V8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8H2V6H7V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V6ZM18 8H6V20H18V8ZM9 11H11V17H9V11ZM13 11H15V17H13V11ZM9 4V6H15V4H9Z">
                    </path>
                </svg>
            </button>

        </div>
    </td>
</tr>
@endforeach

