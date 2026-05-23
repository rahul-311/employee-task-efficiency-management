@foreach ($assigntome_tasks as $assigntome_task)

    <tr data-task-id="{{ $assigntome_task->id }}" class="  hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200">


        <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky left-0 bg-blue-100 shadow-[-4px_0px_10px_rgba(0,0,0,0.1)] z-20">
            <a href="javascript:void(0)" class="open-modal-tasks flex gap-2 items-center transition h-18 justify-start"  data-task-id="{{ $assigntome_task->id }}">
                <h3 class="capitalize font-semibold ">{{ $assigntome_task->name }}</h3>
            </a>
        </td>



        <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">

            <h3 class="capitalize font-semibold ">{{ $assigntome_task->department->name }}</h3>

        </td>



        <td class="p-3 border border-dashed border-gray-200">
            <div class="rounded-full w-32 border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2
                           text-blue-500 bg-blue-500/30
                        capitalize">
                {{ $assigntome_task->status }}
            </div>
        </td>



        <td class="p-3 text-md text-gray-800/70  font-bold whitespace-nowrap border border-dashed border-gray-200">

            @php
            $hours_atm = floor($assigntome_task->time_consumed / 60);
            $minutes_atm = $assigntome_task->time_consumed % 60;
            @endphp

            {{ $hours_atm }}h {{ $minutes_atm }}m

        </td>


            <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">

            @php
            $hours_abm_est = floor($assigntome_task->estimate_time / 60);
            $minutes_abm_est = $assigntome_task->estimate_time % 60;
            @endphp

            {{ $hours_abm_est }}h {{ $minutes_abm_est }}m

        </td>


        <td class="p-3 border border-dashed border-gray-200">
            <div class="flex items-center gap-3">
                <div id="assign-avatars-{{ $assigntome_task->id }}" class="relative w-max-content  flex -space-x-3 avatarGroup items-center">
                @foreach($assigntome_task->taskAssignments as $assignment)

                            <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                        <img class="aspect-square size-full"
                                src="{{ asset('storage/employees/' . $assignment->assignBy->profile_picture) }}"
                                alt="{{ $assignment->assignBy->name }}'s Profile Picture">
                            </span>

                    @endforeach
                </div>
            </div>
        </td>




        <td class="p-3 border border-dashed border-gray-200">
            <div class="flex items-center gap-3">
                <div id="assign-avatars-{{ $assigntome_task->id }}" class="relative w-max-content  flex -space-x-3 avatarGroup items-center">
                @foreach($assigntome_task->taskAssignments as $assignment)

                            <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                        <img class="aspect-square size-full"
                                src="{{ asset('storage/employees/' . $assignment->assignTo->profile_picture) }}"
                                alt="{{ $assignment->assignTo->name }}'s Profile Picture">
                            </span>

                    @endforeach
                </div>
            </div>
        </td>



        <td class="p-3 border border-dashed border-gray-200">
            <div class="flex items-center justify-center rounded-full border text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent
            text-white {{ $assigntome_task->priority === 'High' ? 'bg-red-500' : ($assigntome_task->priority === 'Medium' ? 'bg-yellow-500' : 'bg-green-500') }}">
                {{ $assigntome_task->priority }}
            </div>
        </td>
        <td class="p-3 ">
            <div class="text-md text-gray-800/70  font-bold whitespace-nowrap">
                {{ \Carbon\Carbon::parse($assigntome_task->start_date)->format('d M, Y') }}
            </div>

        </td>

        <td class="p-3 border border-dashed border-gray-200">
            <div class="text-md text-gray-800/70  font-bold whitespace-nowrap">
                @if ($assigntome_task->end_date->isPast())
                    <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                        {{ $assigntome_task->end_date->diffForHumans() }} (Overdue)
                    </span>
                @else
                    <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                        {{ $assigntome_task->end_date->diffForHumans() }} remaining
                    </span>
                @endif
            </div>

        </td>

        <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky right-0 bg-blue-100">
            <div class="flex justify-center items-center gap-4">


            <div x-data="{ open: false }" class="relative inline-block text-left !w-0">
                <button @click="open = !open" class="p-2 text-gray-600 hover:text-gray-800 focus:outline-none">
                    <i class="fas fa-ellipsis-v"></i>
                </button>

                <div x-show="open" @click.away="open = false"
                x-transition
                class="absolute right-10  mt-2 w-64 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50" style="top: -38px">
                    <div class="py-1 flex flex-wrap">

                        @auth
                            @if(auth()->user()->role_id == 4)
                                <button
                                    class="w-full text-left px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 assign-btn"
                                    data-task-id="{{ $assigntome_task->id }}"
                                >
                                    <i class="fas fa-user-plus mr-2"></i> Assign to Team Member
                                </button>
                            @endif
                        @endauth




                        @if(today()->gte($assigntome_task->end_date) && !$assigntome_task->hasPendingOverdueRequest())
                            <button
                                class="w-full text-left px-4 py-2 text-sm text-yellow-600 hover:bg-yellow-50"
                                onclick="openOverdueModal({{ $assigntome_task->id }})"
                            >
                                <i class="fas fa-clock mr-2"></i> Request Deadline Extension
                            </button>

                        @endif




                    </div>
                </div>
            </div>


            </div>
        </td>

    </tr>
@endforeach
