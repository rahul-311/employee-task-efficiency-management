 <table class="w-full p-0 text-left" id="">

    <thead
        class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12  ">
        <tr class="">

            <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky   left-0">Task Name</th>

            <th class="px-2 py-3 font-bold">Confirmation status</th>
            <th class="px-2 py-3 font-bold">Time Spend</th>

            <th class="px-2 py-3 font-bold">Due Date</th>

            <th class="px-2 py-3 font-bold">Rejection Reason</th>

            <th class="px-2 py-3 font-bold">Reject By</th>

            <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky right-0">Actions</th>
        </tr>
    </thead>
    <tbody id="under-view-tasks-tbl"
        class="text-gray-700 text-sm bg-white  hover:bg-gray-50 d">

        @foreach ($underview_tasks as $underview_task)
            @include(
                'dashboard.tasks.partials.under_view_task_row',
                ['underview_task' => $underview_task]
            )
        @endforeach

    </tbody>




</table>

</div>

<div id="underviewTaskPagination" class="my-2 mx-2">

         @include('dashboard.tasks.partials.under-view-tasks-pagination', [
          'paginator' => $underview_tasks,
      ])

</div>

