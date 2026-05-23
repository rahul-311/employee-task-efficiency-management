  @foreach ($tasks as $task)
    <tr class="border-[0.5px] border-gray-800/7 hover:bg-gray-50 h-16">
        <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7 w-48">
            <a href="javascript:void(0)" class="open-modal-task-project flex gap-2 items-center transition h-18 justify-start"  data-task-id="{{ $task->id }}">
                <h3 class="capitalize font-semibold text-[16px]">{{ $task->name }}</h3>
            </a>
        </td>

        <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7 w-48">

                <h3 class="capitalize font-semibold text-[16px]">{{ $task->department->name }}</h3>

        </td>


        <td class="p-3 text-md font-semibold text-gray-800/80 w-32 border border-gray-800/7">
            <div class="flex items-center text-center justify-center rounded-full w-24 border px-2.5 py-0.5 text-sm font-semibold
            transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent
            text-blue-500 bg-blue-500/30 hover:text-blue-500 capitalize">
                {{ $task->status }}
            </div>
        </td>


         <td class="p-3 text-md font-semibold text-gray-800/80 w-24  border border-gray-800/7">


                @php
                $hours = floor($task->time_consumed / 60);
                $minutes = $task->time_consumed % 60;
                @endphp
                {{ $hours }}h {{ $minutes }}m


        </td>


        <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7">
            <div class="flex items-center gap-3">
                <div class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                    @foreach($task->taskAssignments as $assignment)
                        @if($assignment->assignTo && $assignment->assignTo->profile_picture)
                            <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                                <img class="aspect-square size-full"
                                        src="{{ asset('storage/employees/' . $assignment->assignTo->profile_picture) }}"
                                        alt="{{ $assignment->assignTo->name }}'s Profile Picture">
                            </span>
                        @else
                            <span class="relative flex shrink-0 overflow-hidden rounded-full h-12 w-12 ring-1 ring-emerald-500">
                                <img class="aspect-square size-full" src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}" alt="Default Avatar">
                            </span>

                        @endif
                    @endforeach
                </div>
            </div>
        </td>

        <td class="p-3 text-md text-center font-semibold text-gray-800/80 border border-gray-800/7">
            <div class="flex text-center items-center justify-center rounded-full border px-2.5 py-0.5 text-sm font-semibold
            transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent
            text-white {{ $task->priority === 'High' ? 'bg-red-500' : ($task->priority === 'Medium' ? 'bg-yellow-500' : 'bg-green-500') }}">
                {{ $task->priority }}
            </div>
        </td>
        <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7">
            <div class="text-sm flex items-center justify-center text-default-600 whitespace-nowrap">
                {{ \Carbon\Carbon::parse($task->start_date)->format('d M, Y') }}
            </div>
        </td>

        <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7">
            <div class="text-sm flex items-center justify-center text-default-600 whitespace-nowrap">
                {{-- {{ \Carbon\Carbon::parse($task->end_date)->format('d M, Y') }} --}}

                @if ($task->end_date->isPast())
                <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full mr-2">
                    {{ $task->end_date->diffForHumans() }} (Overdue)
                </span>
                @else
                    <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full mr-2">
                        {{ $task->end_date->diffForHumans() }} remaining
                    </span>
                @endif

            </div>
        </td>


    @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2)

        <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7 bg-blue-100">
            <div class="flex justify-center items-center gap-4">
                <button class="text-blue-500 hover:text-blue-700 p-2 rounded-md border border-blue-500 editTaskBtn"
                    data-task-id="{{ $task->id }}">
                    ✏️
                </button>

            </div>
        </td>

    @endif

    </tr>
@endforeach
