
        <tr data-task-id="{{ $pending_approval_task->id }}" class=" hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200">
                <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky left-0 bg-blue-100 shadow-[-4px_0px_10px_rgba(0,0,0,0.1)] z-20">
                <a href="javascript:void(0)" class="open-modal-tasks flex gap-2 items-center transition h-18 justify-start"  data-task-id="{{ $pending_approval_task->id }}">
                            <h3 class="capitalize font-semibold ">{{ $pending_approval_task->name }}</h3>
                        </a>
            </td>

            <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2  ">

                    <h3 class="capitalize font-semibold ">{{ $pending_approval_task->department->name }}</h3>

            </td>


            <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
                <div class="rounded-full border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2
                           text-blue-500 bg-blue-500/30
                        capitalize">

                    {{ $pending_approval_task->confirmation_status }}
                </div>
            </td>


            <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">

                @php
                $hours_og = floor($pending_approval_task->time_consumed / 60);
                $minutes_og = $pending_approval_task->time_consumed % 60;
            @endphp

            {{ $hours_og }}h {{ $minutes_og }}m

            </td>

            <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
                <div class="flex items-center justify-center gap-3">
                    <div class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                        @foreach($pending_approval_task->taskAssignments as $assignment)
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


            <td class="p-3 ">
                <div class=" text-gray-800/70  font-semibold whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($pending_approval_task->start_date)->format('d M, Y') }}
                </div>

            </td>

            <td class="p-3 ">
                <div class=" text-gray-800/70  font-semibold whitespace-nowrap">
                    {{ \Carbon\Carbon::parse($pending_approval_task->end_date)->format('d M, Y') }}
                </div>

            </td>




        @php
        $nextApprover = $pending_approval_task->nextPendingApproval();
        @endphp

        <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky right-0 bg-blue-100">
            <div class="flex justify-center items-center">
                <!-- Dots Button -->
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="p-2 rounded-full hover:bg-gray-100 focus:outline-none">
                        <svg class="w-6 h-6 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M6 10a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0zm6 0a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div
                        x-show="open"
                        @click.away="open = false"
                        x-transition
                        class="absolute right-9 bottom-[20%] mb-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg z-50"
                    >
                        <ul class="py-1 text-sm text-gray-700">


                            @if ($nextApprover && $nextApprover->approver_id == auth()->id())
                                <li>
                                    <button class="w-full text-left px-4 py-2 hover:bg-gray-100 approveTaskBtn"
                                            data-task-id="{{ $pending_approval_task->id }}">
                                        ✅ Approve
                                    </button>
                                </li>
                                <li>

                                <button
                                    class="w-full text-left px-4 py-2 hover:bg-gray-100"
                                    onclick="openRejectModal({{ $pending_approval_task->id }})"
                                    >
                                    ❌ Reject
                                </button>

                                </li>
                            @else
                            <li>
                                <button class="w-full text-left px-4 py-2 hover:bg-gray-100 text-red-300"
                                        >
                                Waiting for first approval
                                </button>
                            </li>
                            @endif
                        </ul>
                    </div>
                </div>
            </div>
        </td>



        </tr>
