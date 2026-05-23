@foreach ($recursive_tasks as $recursive_task)
<tr class="hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200" id="task-row-{{ $recursive_task->id }}">
    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky left-0 bg-blue-100 shadow-[-4px_0px_10px_rgba(0,0,0,0.1)] z-20">
        <a href="javascript:void(0)" class="open-modal-tasks flex gap-2 items-center transition h-18 justify-start" data-task-id="{{ $recursive_task->id }}">
            <h3 class="capitalize font-semibold">{{ $recursive_task->name }}</h3>
        </a>
    </td>

    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
        <h3 class="capitalize font-semibold">{{ $recursive_task->department->name }}</h3>
    </td>


    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">

       <span class="relative  flex shrink-0 overflow-hidden  h-24 w-24 ">
            <img class="aspect-square size-full" src="{{ asset('storage/clients/' . $recursive_task->client->logo) }}" alt="{{ $recursive_task->client->name }}">
        </span>
    </td>


      <td class="text-md font-semibold text-gray-800   hover:text-blue-500 border border-dashed border-gray-200 px-2">
       <div>
        <div class="flex items-center justify-center gap-3">
            <div class="relative flex -space-x-3 avatarGroup   items-center">
                @foreach($recursive_task->taskAssignments as $assignment)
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

    <td class="text-md font-semibold text-gray-800   hover:text-blue-500 border border-dashed border-gray-200 px-2">
       <div>
        <div class="flex items-center gap-3">
            <div class="relative flex -space-x-3 avatarGroup   items-center">
                @foreach($recursive_task->taskAssignments as $assignment)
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
      {{ $recursive_task->recurrence_type }}
    </td>

    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">
        <div class="text-gray-800/70 font-semibold whitespace-nowrap">
            {{ \Carbon\Carbon::parse($recursive_task->start_date)->format('d M, Y') }}
        </div>
    </td>



     <td
        class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky right-0 bg-blue-100">
        <div class="flex gap-2  ">

            <button data-task-id="{{ $recursive_task->id }}"
                class="stop-recursion-task-btn text-red-500 hover:text-red-700 border p-2 rounded-md border-amber-500">
                Stop Recursion
            </button>

        </div>
    </td>
</tr>
@endforeach




