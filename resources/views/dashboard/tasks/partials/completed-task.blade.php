   @foreach ($completed_tasks as $completed_task)
        <tr class="hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200">
            <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky left-0 bg-blue-100 shadow-[-4px_0px_10px_rgba(0,0,0,0.1)] z-20">
                <a href="javascript:void(0)" class="open-modal-tasks flex gap-2 items-center transition h-18 justify-start"  data-task-id="{{ $completed_task->id }}">
                    <h3 class="capitalize font-semibold ">{{ $completed_task->name }}</h3>
                </a>
            </td>

            <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">

                    <h3 class="capitalize font-semibold ">{{ $completed_task->department->name }}</h3>

            </td>


            <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
                <div class="rounded-full border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent text-green-500 bg-green-200 hover:text-green-500 capitalize">
                    {{ $completed_task->status }}
                </div>
            </td>

            <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">

                @php
                $hours1_com= floor($completed_task->time_consumed / 60);
                $minutes_com = $completed_task->time_consumed % 60;
                @endphp

                {{ $hours1_com }}h {{ $minutes_com }}m

            </td>

              <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">

                @php
                $hours1_est= floor($completed_task->estimate_time / 60);
                $minutes_est = $completed_task->estimate_time % 60;
                @endphp

                {{ $hours1_est }}h {{ $minutes_est }}m

            </td>

              <td class=" text-md font-semibold  text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
                <div class="flex items-center justify-center gap-3">
                    <div class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                        @foreach($completed_task->taskAssignments as $assignment)
                            @if($assignment->assignBy && $assignment->assignBy->profile_picture)
                                <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                                    <img class="aspect-square size-full"
                                        src="{{ asset('storage/employees/' . $assignment->assignBy->profile_picture) }}"
                                        alt="{{ $assignment->assignBy->name }}'s Profile Picture">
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

            <td class=" text-md font-semibold  text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
                <div class="flex items-center justify-center gap-3">
                    <div class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                        @foreach($completed_task->taskAssignments as $assignment)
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

            <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
                <div class="flex items-center justify-center rounded-full border text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent
                text-white {{ $completed_task->priority === 'High' ? 'bg-red-500' : ($completed_task->priority === 'Medium' ? 'bg-yellow-500' : 'bg-green-500') }}">
                    {{ $completed_task->priority }}
                </div>
            </td>
            <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
                <div class=" text-gray-800/70  font-semibold whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($completed_task->start_date)->format('d M, Y') }}
                </div>

            </td>

            <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
                <div class=" text-gray-800/70  font-semibold whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($completed_task->end_date)->format('d M, Y') }}
                </div>

            </td>


        </tr>
  @endforeach
