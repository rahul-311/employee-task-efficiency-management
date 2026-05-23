  <table class="w-full min-w-[1000px] text-left border-2 border-dashed border-gray-200">
      <thead class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12  border-2 border-dashed border-gray-200">
          <tr class="">

              <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky   left-0">Task Name</th>
              <th class=" px-2 py-3 font-bold ">Department</th>
              <th class=" px-2 py-3 font-bold ">Confirmation status</th>
              <th class=" px-2 py-3 font-bold ">Time Spend</th>
              <th class=" px-2 py-3 font-bold">
                  Assigned
              </th>

              <th class=" px-2 py-3 font-bold ">Start Date</th>
              <th class=" px-2 py-3 font-bold ">End Date</th>
              <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky right-0">Actions</th>
          </tr>
      </thead>
      <tbody id="pending_taskTableBody" class="text-gray-700 text-sm bg-white  hover:bg-gray-50 ">
          @foreach ($pending_approval_tasks as $pending_approval_task)
              @include('dashboard.tasks.partials.pending-approval-tasks', [
                  'pending_approval_task' => $pending_approval_task,
              ])
          @endforeach
      </tbody>
  </table>

   </div>

  <div id="pendingapprovalPagination" class="my-2 mx-2">

      @include('dashboard.tasks.partials.pending-approval-tasks-pagination', [
          'paginator' => $pending_approval_tasks,
      ])

  </div>
