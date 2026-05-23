  @foreach ($overdue_tasks as $overdue_task)
    <tr data-task-id="{{ $overdue_task->id }}" class=" hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200">


        <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border-1 border-dashed border-gray-200 px-2 sticky left-0 bg-blue-100 shadow-[-4px_0px_10px_rgba(0,0,0,0.1)] z-20">
            <a href="javascript:void(0)" class="flex gap-2 items-center transition h-18 justify-start"  data-task-id="{{ $overdue_task->id }}">
                <h3 class="capitalize font-semibold ">{{ $overdue_task->name }}</h3>
            </a>
        </td>



        <td class=" text-md font-semibold text-gray-800    hover:text-blue-500 border-1 border-dashed border-gray-200 px-2 ">

            @if ($overdue_task->end_date>now())


                <div class="rounded-full border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2
                text-blue-500 bg-blue-200
                capitalize">
                In Process
                </div>

            @else

            <div class="rounded-full border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2
                text-red-500 bg-red-200
                capitalize">
            Overdue
            </div>

            @endif

        </td>


        <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border-1 border-dashed border-gray-200 px-2 ">
            <div class="flex items-center justify-center gap-3">
                <div id="assign-avatars-{{ $overdue_task->id }}" class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                @foreach($overdue_task->taskAssignments as $assignment)

                            <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                        <img class="aspect-square size-full"
                                src="{{ asset('storage/employees/' . $assignment->assignTo->profile_picture) }}"
                                alt="{{ $assignment->assignTo->name }}'s Profile Picture">
                            </span>

                    @endforeach
                </div>
            </div>
        </td>



        <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border-1 border-dashed border-gray-200 px-2 ">
            <div class="flex items-center justify-center rounded-full border text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent
            text-white {{ $overdue_task->priority === 'High' ? 'bg-red-500' : ($overdue_task->priority === 'Medium' ? 'bg-yellow-500' : 'bg-green-500') }}">
                {{ $overdue_task->priority }}
            </div>
        </td>


        <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border-1 border-dashed border-gray-200 px-2 ">
            <div class="text-md text-gray-800/70  font-bold whitespace-nowrap">
                {{ \Carbon\Carbon::parse($overdue_task->start_date)->format('d M, Y') }}
            </div>

        </td>

        <td class=" text-md font-semibold text-gray-800 hover:text-blue-500 border-1 border-dashed border-gray-200 px-2 ">
            <div class="text-md text-gray-800/70  font-bold whitespace-nowrap">
                {{ \Carbon\Carbon::parse($overdue_task->end_date)->format('d M, Y') }}
            </div>

        </td>

        <td id="comment-text-{{ $overdue_task->id }}" class="whitespace-normal break-words text-md font-semibold text-gray-800 hover:text-blue-500 border-1 border-dashed border-gray-200 px-2">

            @if ($overdue_task->pendingOverdueRequest)
                @foreach ($overdue_task->pendingOverdueRequest->approvals as $approval)
                    <p>{{ $approval->comments }}</p>
                @endforeach
            @endif

        </td>



        <td class="whitespace-normal break-words text-md font-semibold text-gray-800 hover:text-blue-500 border-1 border-dashed border-gray-200 px-2" id="reason-text-{{ $overdue_task->id }}">
            {{ $overdue_task->latestPendingOverdueRequest()?->overdue_reason ?? 'No comment yet' }}
        </td>




        <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border-1 border-dashed border-gray-200 px-2 sticky right-0 bg-blue-100">
            <div class="flex justify-center items-center gap-4">


            <div x-data="{ open: false }" class="relative inline-block text-left" >
                <button @click="open = !open" class="p-2 text-gray-600 hover:text-gray-800 focus:outline-none">
                    <i class="fas fa-ellipsis-v"></i>
                </button>

                <div x-show="open" @click.away="open = false"
                x-transition
                class="absolute right-10 mt-2 w-64 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50" style="top: -38px">
                    <div class="py-1 flex flex-col" id="dropdown-content-{{ $overdue_task->id }}" >



                    @if($overdue_task->isOverdue() && !$overdue_task->hasPendingOverdueRequest() && $overdue_task->isAssignedToCurrentUser())
                        <button
                        onclick="openOverdueModal({{ $overdue_task->id }})"
                        class="open-overdue-modal w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-blue-100 hover:text-blue-700 transition-colors duration-150">
                        Request Extension
                        </button>
                    @endif


                    @if($overdue_task->hasPendingOverdueRequest())

                @php
                    $request = $overdue_task->latestPendingOverdueRequest();
                    $currentUserId = auth()->id();
                    $approvals = $request->overdueApprovals;

                    $finalApproval = $approvals->first(); // Most recent
                    $firstApproval = $approvals->last();  // Oldest
                    $allApproved = $approvals->every(fn($approval) => $approval->status === 'approved');

                @endphp

                {{-- ✅ Show this if all approvals are approved --}}
                @if($allApproved && ($currentUserId ==$firstApproval->approver_id || $currentUserId == $finalApproval->approver_id))
                    <button class="w-full text-left px-4 py-2 text-sm hover:bg-green-100 hover:text-green-700 transition-colors duration-150 text-green-600">
                        Request Successfully Approved
                    </button>

                {{-- ✅ Show if multiple approvals and specific approver role --}}
                @elseif($approvals->count() > 1)
                    @if($currentUserId == $firstApproval->approver_id && $firstApproval->status === 'approved')
                        <button class="w-full text-left px-4 py-2 text-sm hover:bg-blue-100 hover:text-blue-700 transition-colors duration-150 text-blue-600">
                            Waiting for final approval
                        </button>

                    @elseif($currentUserId == $finalApproval->approver_id && $firstApproval->status === 'pending')
                        <button class="w-full text-left px-4 py-2 text-sm hover:bg-blue-100 hover:text-yellow-700 transition-colors duration-150 text-yellow-600">
                            Waiting for first approval
                        </button>
                    @endif
                @endif



                @if($currentUserId == $request->requested_by)
                @if($allApproved)
                    <button
                    class="overduereopen-task-btn w-full text-left px-4 py-2 text-sm hover:bg-red-100 hover:text-red-700 transition-colors duration-150 text-red-600"
                    data-task-id="{{ $overdue_task->id }}"
                    >
                        Reopen Task to Work
                    </button>
                @else
                    <button class="w-full text-left px-4 py-2 text-sm hover:bg-blue-100 hover:text-yellow-700 transition-colors duration-150 text-yellow-600">
                        Waiting for approval
                    </button>
                @endif
            @endif



            @endif



            @foreach ($overdue_task->overdueRequests as $request)
                @php
                    $task = $request->task;
                    $assignments = $task->taskAssignments;
                    $firstAssignment = $assignments->first();

                    $firstApproverId = $firstAssignment->assign_to;
                    $finalApproverId = $firstAssignment->assign_by;

                    $approvals = $request->approvals;
                    $firstApproval = $approvals->where('approver_id', $firstApproverId)->first();
                    $finalApproval = $approvals->where('approver_id', $finalApproverId)->first();

                    $totalApprovals = $approvals->count();
                @endphp

                    @foreach ($approvals as $approval)
                        @if ($approval->approver_id == auth()->id() && $approval->status == 'pending')

                            @if ($approval->approver_id == $firstApproverId)
                                <!-- ✅ First Approver -->
                                <button
                                    class="w-full text-left px-4 py-2 text-sm hover:bg-green-100 hover:text-green-700 transition-colors duration-150 text-green-600"
                                    onclick="openFirstApprovalModal('{{ route('overdue.first.approve', $approval->id) }}', this)">
                                    Approve and Forward
                                </button>

                            @elseif ($approval->approver_id == $finalApproverId)
                                @if ($totalApprovals == 1 || ($firstApproval && $firstApproval->status === 'approved'))
                                    <!-- ✅ Final Approver: Either only one approver exists OR first has already approved -->
                                    <button
                                        class="w-full text-left px-4 py-2 text-sm hover:bg-green-100 hover:text-green-700 transition-colors duration-150 text-green-600"
                                        onclick="openFinalApprovalModal('{{ route('overdue.final.approve', $approval->id) }}', '{{ $request->requested_extended_date }}', this)">
                                        Approve Overdue of Task
                                    </button>
                                @endif
                            @endif

                        @endif
                    @endforeach
            @endforeach





                    </div>
                </div>
            </div>




            </div>
        </td>


    </tr>
  @endforeach
