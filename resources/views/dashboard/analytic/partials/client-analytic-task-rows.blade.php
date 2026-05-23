@foreach ($client_tasks as $task)
 <tr class="hover:bg-gray-50 border-b border-gray-200">
    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2   z-20 ">
        <div class="border border-gray-200 shadow-sm p-1 rounded-md">
            <img src="{{ asset('storage/clients/'.$task->client_logo) }}"
                alt="Client Logo" class="w-32 h-10 object-contain rounded-lg">
        </div>

    </td>

    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2   z-20">
        {{ $task->main_task_name ?? '-' }}
    </td>

    <td class="p-3 text-xs text-gray-800/70 border border-dashed border-gray-200 font-semibold whitespace-nowrap">
        {{ $task->task_name }}
    </td>

    <td class="p-3 text-xs text-gray-800/70 border border-dashed border-gray-200 font-semibold whitespace-nowrap">


    <div class="flex items-center gap-3">
        <div class="relative w-max-content flex -space-x-3 avatarGroup items-center">

            @if($task->employee_avatars)
                    @foreach(explode(',', $task->employee_avatars) as $avatar)
                        <span class="relative flex shrink-0 overflow-hidden rounded-full h-12 w-12 ring-1 ring-emerald-500">
                            <img class="aspect-square size-full object-cover"
                                src="{{ asset('storage/employees/'.$avatar) }}"
                                alt="Employee Avatar">
                        </span>
                    @endforeach
                @else
                    <span class="text-xs text-gray-400">No Assignee</span>
                @endif

        </div>
    </div>


    </td>

    <td class="p-3 text-center text-xs border border-dashed border-gray-200">
        <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
            {{ ucfirst($task->task_status) }}
        </span>
    </td>

    <td>
        <div class="my-2 mx-2 px-4 py-3 rounded-xl bg-gradient-to-br from-blue-50 via-white to-orange-50 border border-dashed border-gray-200 shadow-md text-xs text-left space-y-2 hover:shadow-lg transition-all duration-300 ease-in-out">
            <!-- Estimated -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-1 text-blue-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 8v4l3 3"></path><circle cx="12" cy="12" r="10"></circle></svg>
                    <span class="font-medium">Estimated</span>
                </div>
                <span class="font-semibold text-blue-700">{{ $task->estimate_time }}h</span>
            </div>

            <!-- Consumed -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-1 text-orange-500">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 7l-7 7-7-7"></path></svg>
                    <span class="font-medium">Consumed</span>
                </div>
                <span class="font-semibold text-orange-600">{{ $task->time_consumed }}h</span>
            </div>

            <!-- Remaining -->
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-1 text-gray-600">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round"
                        d="M17 9V7a4 4 0 00-8 0v2"></path><path stroke-linecap="round" stroke-linejoin="round"
                        d="M5 11h14l-1.5 9h-11z"></path></svg>
                    <span class="font-medium">Remaining</span>
                </div>
                <span class="font-semibold text-gray-700">
                    {{ max(0, $task->estimate_time - $task->time_consumed) }}h
                </span>
            </div>
        </div>



    </td>

    <td class="p-3 text-xs text-gray-800/70 border border-dashed border-gray-200 font-semibold whitespace-nowrap">

            {{ \Carbon\Carbon::parse($task->start_date)->format('d M Y') }}
        </span>
    </td>

    <td class="p-3 text-xs text-gray-800/70 font-semibold whitespace-nowrap">

            {{ \Carbon\Carbon::parse($task->end_date)->format('d M Y') }}
        </span>
    </td>

    <td class="p-3 text-center w-44 border border-dashed border-gray-200">
 @if($task->estimate_time && $task->time_consumed)
    @php
        $eff = ($task->time_consumed / $task->estimate_time) * 100;
        $strokeDasharray = 282.6;
        $strokeDashoffset = $strokeDasharray * (1 - min($eff, 100) / 100);

        $status = strtolower($task->task_status); // ensure status is lowercase

        // Badge logic
        if ($task->time_consumed == $task->estimate_time) {
            $badge = 'Good';
            $color = '#34d399'; // green
            $textColor = 'text-green-600';
        } elseif ($task->time_consumed < $task->estimate_time && $status === 'completed') {
            $badge = 'Excellent';
            $color = '#10b981'; // emerald
            $textColor = 'text-emerald-600';
        } elseif ($task->time_consumed < $task->estimate_time && $status === 'inprocess') {
            $badge = 'On Track';
            $color = '#38bdf8'; // sky
            $textColor = 'text-sky-600';
        } elseif ($task->time_consumed < $task->estimate_time && $status === 'overdue') {
            $badge = 'Delayed';
            $color = '#facc15'; // yellow
            $textColor = 'text-yellow-600';
        } elseif ($task->time_consumed > $task->estimate_time && $eff <= 120) {
            $badge = 'Poor';
            $color = '#f87171'; // red
            $textColor = 'text-red-600';
        } else {
            $badge = 'Very Poor';
            $color = '#b91c1c'; // dark red
            $textColor = 'text-red-800';
        }
    @endphp

    <div class="relative mx-auto w-20 h-20">
        <svg class="transform -rotate-90" width="80" height="80" viewBox="0 0 100 100">
            <!-- Background Circle -->
            <circle cx="50" cy="50" r="45" stroke="#e5e7eb" stroke-width="10" fill="none" />
            <!-- Progress Circle -->
            <circle cx="50" cy="50" r="45"
                    stroke="{{ $color }}"
                    stroke-width="10"
                    fill="none"
                    stroke-dasharray="{{ $strokeDasharray }}"
                    stroke-dashoffset="{{ $strokeDashoffset }}"
                    stroke-linecap="round" />
        </svg>
        <div class="absolute inset-0 flex items-center justify-center">
            <span class="text-[10px] font-bold {{ $textColor }}">
                {{ $badge }}
            </span>
        </div>
    </div>
    <div class="text-[10px] mt-1 text-gray-500 text-center">
        ⏱ {{ $task->time_consumed }}h / {{ $task->estimate_time }}h
    </div>
@else
    <span class="text-xs text-gray-400">N/A</span>
@endif


    </td>






</tr>

@endforeach
