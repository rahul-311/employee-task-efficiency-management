@extends('dashboard.layouts.app')
@section('title', 'Tasks')
@section('content')

    <script src="//unpkg.com/alpinejs" defer></script>

    <style>
        #toast-reopen-success {
            transition: opacity 0.3s ease-in-out;
        }

        [x-cloak] {
            display: none !important;
        }
    </style>


    <div id="task-toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>


    <main class="pl-2 md:pl-28 p-5 mt-14 pb-6 pt-1 h-screen mx-auto bg-gray-100">


        {{-- alert messaging --}}

        <div id="toast-success"
            class="flex items-center w-full fixed z-[99999] right-2 max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow  hidden"
            role="alert">
            <div
                class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg ">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                    viewBox="0 0 20 20">
                    <path
                        d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                </svg>
                <span class="sr-only">Check icon</span>
            </div>
            <div class="ml-3 text-sm font-normal">Task added successfully!</div>
        </div>


        {{-- task reopen status --}}

        <div id="toast-reopen-success"
            class="flex items-center w-full fixed z-[99999] right-2 top-4 max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow hidden"
            role="alert">

            <div
                class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg">
                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                </svg>
                <span class="sr-only">Success icon</span>
            </div>

            <div class="ml-3 text-sm font-normal" id="toast-reopen-message">Task reopened successfully!</div>
        </div>



        {{-- task reopen status --}}


        <div id="toast-danger"
            class="flex items-center fixed z-[99999] right-2 w-full max-w-xs p-4 mb-4 text-red-500 bg-red-300 rounded-lg shadow "
            role="alert" style="display: none;">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg ">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                    viewBox="0 0 20 20">
                    <path
                        d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z" />
                </svg>
                <span class="sr-only">Error icon</span>
            </div>
            <div class="ml-3 text-sm font-normal" id="toast-message"></div>

        </div>


        {{-- alert messaging --}}

        <div>
            <div class="fle min-h-screen gap-4 relative">
                <div
                    class="shadow flex flex-col mt-6 mb-3 pt-4 border border-dashed border-white bg-[#2b7fff] items-center hidden md:flex h-full pb-4">

                    {{-- @if (auth()->user()->role_id == 1 ||
                            auth()->user()->role_id == 2 ||
                            auth()->user()->role_id == 3 ||
                            auth()->user()->role_id == 4 ||
                            auth()->user()->department_id == 3)
                        <!-- Add Task Button -->
                        <div
                            class="tab w-full cursor-pointer tracking-normal active-tab active pb-3 border-b border-white/40 px-3">
                            <a href="javascript:void(0)" onclick="openModalTaskAddF()"
                                class="tab-link flex items-center justify-center rounded-sm px-2 py-2.5 whitespace-nowrap active w-full bg-blue-500 text-white">
                                <div class="flex justify-center items-center gap-1">
                                    <span class="w-5 h-5">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="rgba(0,0,0,0.7294117647058823)">
                                            <path d="M11 11V5H13V11H19V13H13V19H11V13H5V11H11Z"></path>
                                        </svg>
                                    </span>
                                    <p class="text-sm font-bold">Add Task ..</p>
                                </div>
                            </a>
                        </div>
                    @endif --}}



                    <!-- Create task modal -->

                    <div id="modalTaskAdd"
                        class="fixed inset-0  bg-black/50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 ease-in-out z-50">
                        <div
                            class="bg-white  mt-16 h-[500px] w-full max-w-2xl p-6 rounded-lg shadow-lg transform scale-95 transition-transform duration-300 ease-in-out">
                            <!-- Close Button -->
                            <button onclick="closeModalTaskAddF()"
                                class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 transition">
                                ✖
                            </button>
                            <h2 class="text-xl font-semibold border-b pb-3">Create New Task</h2>
                            <form id="createtaskForm"
                                class="overflow-y-scroll h-[400px] space-y-3 border border-gray-200/50 bg-white px-6 pb-5 pt-3 rounded-sm shadow-[5px]">

                                <input type="hidden" id="project_id" value="">
                                <!-- Form Content -->
                                <div class="grid md:grid-cols-1 gap-3">

                                    <div>
                                        <div>
                                            <label for="project_des" class="block mb-2 text-sm font-medium text-gray-900 ">
                                                Task Name
                                            </label>
                                            <input type="text" name="task_name" id="task_name"
                                                class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:border-2 active:border-blue-600 active:ring-blue-600 block w-full p-2 placeholder:text-sm focus-visible:ring-blue-600 !important"
                                                placeholder="Enter task name" required="">
                                        </div>


                                    </div>

                                    <div>
                                        <div>
                                            <label for="project_des" class="block mb-2 text-sm font-medium text-gray-900 ">
                                                Task Description
                                            </label>
                                            <textarea type="text" name="task_des" id="task_des"
                                                class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:border-2 active:border-blue-600 active:ring-blue-600 block w-full p-2 placeholder:text-sm focus-visible:ring-blue-600 !important"
                                                placeholder="Project Description" required=""></textarea>
                                        </div>


                                    </div>



                                </div>
                                <div class="grid md:grid-cols-1 gap-3 pt-2">


                                    <div>
                                        <label for="clientSelect" name="client_id"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Select Client
                                        </label>

                                        <select id="clientSelect" name="client_id"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm">
                                            <option value="" selected disabled>Select Client</option>
                                            @foreach ($client as $client)
                                                <option value="{{ $client->id }}">{{ $client->name }}</option>
                                            @endforeach
                                        </select>

                                    </div>



                                </div>

                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="department_id"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">Select Department</label>
                                        <select id="department_id"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                            required="">
                                            <option value="" selected disabled>Select Department</option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label for="assign_to" class="block mb-2 text-sm font-medium text-gray-900 ">Assign
                                            Person</label>
                                        <select id="assign_to" name="assign_to"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                            required="">
                                            <option value="" selected disabled>Assign To</option>
                                        </select>
                                    </div>
                                </div>


                                <div class="grid md:grid-cols-1 gap-3 pt-2">

                                    <div>
                                        <label for="main_task_id"
                                            class="block mb-2 text-sm font-medium text-gray-900">Main Task</label>
                                        <select id="main_task_id" name="main_task_id"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                            required>
                                            <option value="" selected disabled>Select Main Task</option>
                                        </select>
                                    </div>



                                </div>





                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="Started Date" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Started Date</label>
                                        <input type="date" name="start_date" id="start_date"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            placeholder="Started Date" required="">
                                    </div>
                                    <div>
                                        <label for="End Date" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            End Date</label>
                                        <input type="date" name="end_date" id="end_date"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            placeholder="End Date" required="">
                                    </div>




                                </div>

                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="status"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">Status</label>
                                        <select id="status" name="status"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            required="">

                                            <option value="" selected disabled>Select task status</option>

                                            <option value="Not Started">Not Started</option>
                                            <option value="In Process">In Process</option>
                                            {{-- <option value="Completed">Completed</option> --}}
                                            <option value="On Hold">On Hold</option>
                                            <option value="Overdue">Overdue</option>


                                        </select>
                                    </div>

                                    <div>
                                        <label for="priority"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">Priority</label>
                                        <select id="priority" name="priority"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            required="">

                                            <option value="" selected disabled>Select task priority</option>

                                            <option value="High">High</option>
                                            <option value="Low">Low</option>
                                            <option value="Medium">Medium</option>

                                        </select>
                                    </div>


                                </div>


                                <div class="grid md:grid-cols-2 gap-3">

                                    <div>
                                        <label for="is_recurring" class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Enable Task Recursion
                                        </label>
                                        <select id="is_recurring" name="is_recurring"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm">
                                            <option value="" selected disabled>enable recursion</option>
                                            <option value="1">Yes – enable recursion</option>
                                            <option value="0">No – do not enable recursion</option>
                                        </select>

                                    </div>

                                    <div class="mb-4">
                                        <label for="recurrence_type"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Recurrence Type
                                        </label>
                                        <select id="recurrence_type" name="recurrence_type"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm">
                                            <option value="" disabled selected>Select recurrence type</option>
                                            <option value="daily">Daily</option>
                                            <option value="weekly">Weekly</option>
                                            <option value="monthly">Monthly</option>
                                        </select>
                                    </div>
                                </div>




                                <div class="grid md:grid-cols-2 gap-3">

                                    <!-- Estimated Time in Minutes -->
                                    <div>
                                        <label for="estimated_minutes"
                                            class="block mb-2 text-sm font-medium text-gray-900">
                                            Estimated Time
                                        </label>
                                        <div class="flex gap-2">
                                            <input type="number" name="estimated_hours" id="estimated_hours"
                                                min="0" max="999" step="1"
                                                class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                                placeholder="Hours" required>
                                            <input type="number" name="estimated_minutes" id="estimated_minutes"
                                                min="0" max="59" step="1"
                                                class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                                placeholder="Minute" required>
                                        </div>
                                    </div>

                                    <!-- Estimated Time in Hours -->


                                </div>


                                <div class="flex gap-5">
                                    <button type="submit"
                                        class="w-full mt-1 md:w-64 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ">Add
                                        New Task</button>
                                </div>


                            </form>
                        </div>
                    </div>

                    {{-- create task modal end --}}


                    {{-- edit task modal  --}}

                    <div id="modalTaskEdit"
                        class="fixed inset-0 bg-black/50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 ease-in-out z-50">
                        <div
                            class="bg-white mt-16 h-[500px] w-full max-w-2xl p-6 rounded-lg shadow-lg transform scale-95 transition-transform duration-300 ease-in-out">
                            <!-- Close Button -->
                            <button onclick="closeModalTaskEditF()"
                                class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 transition">
                                ✖
                            </button>
                            <h2 class="text-xl font-semibold border-b pb-3">Edit Task</h2>
                            <form id="editTaskForm"
                                class="overflow-y-scroll h-[400px] space-y-3 border border-gray-200/50 bg-white px-6 pb-5 pt-3 rounded-sm shadow-[5px]">

                                <input type="hidden" id="edit_task_id" name="task_id" value="">
                                <input type="hidden" id="edit_project_id" value="">

                                <div class="grid md:grid-cols-1 gap-3">
                                    <div>
                                        <label for="edit_task_name"
                                            class="block mb-2 text-sm font-medium text-gray-900">Task Name</label>
                                        <input type="text" name="task_name" id="edit_task_name"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                            placeholder="Enter task name" required>
                                    </div>

                                    <div>
                                        <label for="edit_task_des"
                                            class="block mb-2 text-sm font-medium text-gray-900">Task Description</label>
                                        <textarea name="task_des" id="edit_task_des"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                            placeholder="Task Description" required></textarea>
                                    </div>
                                </div>

                                <div class="grid md:grid-cols-1 gap-3 pt-2">
                                    <div>
                                        <label for="edit_client_id"
                                            class="block mb-2 text-sm font-medium text-gray-900">Select Client</label>
                                        <select id="edit_client_id" name="client_id"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm">
                                            <option value="" selected disabled>Select Client</option>
                                            @foreach ($edit_client as $cli)
                                                <option value="{{ $cli->id }}">{{ $cli->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="edit_department_id"
                                            class="block mb-2 text-sm font-medium text-gray-900">Select Department</label>
                                        <select id="edit_department_id" name="department_id"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                            required>
                                            <option value="" selected disabled>Select Department</option>
                                            @foreach ($departments as $department)
                                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div>
                                        <label for="edit_assign_to"
                                            class="block mb-2 text-sm font-medium text-gray-900">Assign Person</label>
                                        <select id="edit_assign_to" name="assign_to"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                            required>
                                            <option value="" selected disabled>Assign To</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="grid md:grid-cols-1 gap-3 pt-2">
                                    <div>
                                        <label for="edit_main_task_id"
                                            class="block mb-2 text-sm font-medium text-gray-900">Main Task</label>
                                        <select id="edit_main_task_id" name="main_task_id"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                            required>
                                            <option value="" selected disabled>Select Main Task</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="edit_start_date"
                                            class="block mb-2 text-sm font-medium text-gray-900">Start Date</label>
                                        <input type="date" name="start_date" id="edit_start_date"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2"
                                            required>
                                    </div>
                                    <div>
                                        <label for="edit_end_date"
                                            class="block mb-2 text-sm font-medium text-gray-900">End Date</label>
                                        <input type="date" name="end_date" id="edit_end_date"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2"
                                            required>
                                    </div>
                                </div>

                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="edit_status"
                                            class="block mb-2 text-sm font-medium text-gray-900">Status</label>
                                        <select id="edit_status" name="status"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2"
                                            required>
                                            <option value="" selected disabled>Select task status</option>
                                            <option value="Not Started">Not Started</option>
                                            <option value="In Process">In Process</option>
                                            <option value="Completed">Completed</option>
                                            <option value="Under View">Under View</option>
                                            <option value="On Hold">On Hold</option>
                                            <option value="Overdue">Overdue</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label for="edit_priority"
                                            class="block mb-2 text-sm font-medium text-gray-900">Priority</label>
                                        <select id="edit_priority" name="priority"
                                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2"
                                            required>
                                            <option value="" selected disabled>Select task priority</option>
                                            <option value="High">High</option>
                                            <option value="Medium">Medium</option>
                                            <option value="Low">Low</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="edit_estimated_time"
                                            class="block mb-2 text-sm font-medium text-gray-900">Estimated Time</label>
                                        <div class="flex gap-2">
                                            <input type="number" name="estimated_hours" id="edit_estimated_hours"
                                                min="0" max="999" step="1"
                                                class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2"
                                                placeholder="Hours" required>
                                            <input type="number" name="estimated_minutes" id="edit_estimated_minutes"
                                                min="0" max="59" step="1"
                                                class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2"
                                                placeholder="Minutes" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex gap-5">
                                    <button type="submit"
                                        class="w-full mt-1 md:w-64 text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
                                        Update Task
                                    </button>
                                </div>

                            </form>
                        </div>
                    </div>


                    {{-- edit task modal end --}}


                    {{-- ============================================================ --}}
                    {{-- EXPORT MODAL (admin only) --}}
                    {{-- ============================================================ --}}
                    @if(auth()->user()->role_id == 1)
                    <div id="exportModal"
                        class="fixed inset-0 bg-black/50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 ease-in-out z-50">
                        <div class="bg-white w-full max-w-md p-6 rounded-xl shadow-2xl transform scale-95 transition-transform duration-300 ease-in-out">

                            <div class="flex items-center justify-between mb-5">
                                <div class="flex items-center gap-2">
                                    <span class="bg-blue-100 text-blue-600 p-2 rounded-lg">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M13 10H18L12 16L6 10H11V3H13V10ZM4 19H20V12H22V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V12H4V19Z"/>
                                        </svg>
                                    </span>
                                    <h2 class="text-lg font-bold text-gray-800">Export Tasks Report</h2>
                                </div>
                                <button onclick="closeExportModal()" class="text-gray-400 hover:text-gray-600 transition">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                        <path d="M11.9997 10.5865L16.9495 5.63672L18.3637 7.05093L13.4139 12.0007L18.3637 16.9504L16.9495 18.3646L11.9997 13.4149L7.04996 18.3646L5.63574 16.9504L10.5855 12.0007L5.63574 7.05093L7.04996 5.63672L11.9997 10.5865Z"/>
                                    </svg>
                                </button>
                            </div>

                            <p class="text-xs text-gray-500 mb-5">
                                Download an Excel sheet of all employees, their tasks and subtasks for a specific client within the selected date range.
                            </p>

                            <form action="{{ route('tasks.export') }}" method="GET" id="exportForm">
                                @csrf

                                <div class="space-y-4">
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">From Date <span class="text-red-500">*</span></label>
                                            <input type="date" name="from_date" id="export_from_date" required
                                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        </div>
                                        <div>
                                            <label class="block text-xs font-semibold text-gray-700 mb-1">To Date <span class="text-red-500">*</span></label>
                                            <input type="date" name="to_date" id="export_to_date" required
                                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-gray-700 mb-1">Client <span class="text-gray-400 font-normal">(optional — leave blank for all)</span></label>
                                        <select name="client_id" id="export_client_id"
                                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                            <option value="">All Clients</option>
                                            @foreach($edit_client as $cl)
                                                <option value="{{ $cl->id }}">{{ $cl->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="flex gap-3 mt-6">
                                    <button type="button" onclick="closeExportModal()"
                                        class="flex-1 px-4 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                                        Cancel
                                    </button>
                                    <button type="submit"
                                        class="flex-1 flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-lg transition">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                            <path d="M13 10H18L12 16L6 10H11V3H13V10ZM4 19H20V12H22V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V12H4V19Z"/>
                                        </svg>
                                        Download Excel
                                    </button>
                                </div>
                            </form>

                        </div>
                    </div>
                    @endif
                    {{-- EXPORT MODAL END --}}



                    <div class="w-full">


                        <!-- tasks  Tabs -->
                        <div class="w-full mx-autorounded-lg">
                            <ul id="project-tabs"
                                class="w-full px-5 grid grid-cols-4  gap-3 text-gray-700 text-sm font-medium items-center ">

                                @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                    <!-- All tasks Tab -->
                                    <li class="project-tab cursor-pointer tracking-normal group active-project-tab w-full  text-blue-500 font-semibold "
                                        data-project="project1">
                                        <a href="javascript:void(0)"
                                            class="project-link flex border border-amber-100 items-start justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100 ">
                                            <div class="flex justify-center items-center gap-1">
                                                <span class="w-5 h-5">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        fill="currentColor" class="group-hover:fill-blue-500">
                                                        <path
                                                            d="M21 6.757L19 8.757V4H10V9H5V20H19V17.243L21 15.243V21.008C21 21.556 20.555 22 20.006 22H3.993C3.445 22 3 21.55 3 20.993V8L9.003 2H19.998C20.551 2 21 2.455 21 2.992V6.757ZM21.778 8.808L23.192 10.222L15.414 18L13.998 17.998L14 16.586L21.778 8.808Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <p class="text-sm font-bold group-hover:text-blue-600">All Tasks</p>
                                            </div>
                                        </a>
                                    </li>
                                @endif



                                <!-- assign task by me -->
                                @if (auth()->user()->role_id == 1 ||
                                        auth()->user()->role_id == 2 ||
                                        auth()->user()->role_id == 4 ||
                                        auth()->user()->role_id == 3)
                                    <li class="project-tab cursor-pointer tracking-normal w-full  group text-gray-700 "
                                        data-project="project4">
                                        <a href="javascript:void(0)"
                                            class="project-link flex border border-amber-100 items-start justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100">
                                            <div class="flex justify-center items-center gap-1 ">
                                                <span class="w-5 h-5">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="group-hover:fill-blue-500" viewBox="0 0 24 24"
                                                        fill="currentColor">
                                                        <path
                                                            d="M11.124 1.091H12.875L12.927 1.945C13.223 6.851 17.149 10.777 22.055 11.073L22.909 11.125V12.876L22.055 12.927C17.149 13.223 13.223 17.15 12.927 22.055L12.875 22.91H11.124L11.073 22.055C10.777 17.15 6.85 13.223 1.945 12.927L1.091 12.876V11.125L1.945 11.073C6.85 10.777 10.777 6.851 11.073 1.945L11.124 1.091ZM11.999 5.85C10.83 8.615 8.615 10.83 5.85 12C8.615 13.17 10.83 15.385 11.999 18.15C13.17 15.385 15.385 13.17 18.15 12C15.385 10.83 13.17 8.615 11.999 5.85Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <p class="text-sm font-bold group-hover:text-blue-600 ">Tasks Assign By me
                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                                <!-- Assign task by me task Tab -->




                                @if (auth()->user()->role_id != 1)
                                    <!-- Assign task by me task Tab -->
                                    <li class="project-tab cursor-pointer tracking-normal w-full  group text-gray-700"
                                        data-project="project2">
                                        <a href="javascript:void(0)"
                                            class="project-link flex items-start border border-amber-100 justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100">
                                            <div class="flex justify-center items-center gap-1">
                                                <span class="w-5 h-5">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="group-hover:fill-blue-500" viewBox="0 0 24 24"
                                                        fill="currentColor">
                                                        <path
                                                            d="M11.124 1.091H12.875L12.927 1.945C13.223 6.851 17.149 10.777 22.055 11.073L22.909 11.125V12.876L22.055 12.927C17.149 13.223 13.223 17.15 12.927 22.055L12.875 22.91H11.124L11.073 22.055C10.777 17.15 6.85 13.223 1.945 12.927L1.091 12.876V11.125L1.945 11.073C6.85 10.777 10.777 6.851 11.073 1.945L11.124 1.091ZM11.999 5.85C10.83 8.615 8.615 10.83 5.85 12C8.615 13.17 10.83 15.385 11.999 18.15C13.17 15.385 15.385 13.17 18.15 12C15.385 10.83 13.17 8.615 11.999 5.85Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <p class="text-sm font-bold group-hover:text-blue-600"> In Process Task
                                                    <span id="in-process-count"
                                                        class="ml-1 text-xs text-gray-600">(0)</span>

                                                </p>

                                            </div>
                                        </a>
                                    </li>
                                @endif




                                @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                    <!-- Ongoing Projects Tab -->
                                    <li class="project-tab cursor-pointer tracking-normal w-full  group text-gray-700"
                                        data-project="project5">
                                        <a href="javascript:void(0)"
                                            class="project-link border border-amber-100 flex items-start justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100">
                                            <div class="flex justify-center items-center gap-1">
                                                <span class="w-5 h-5">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="group-hover:fill-blue-500" viewBox="0 0 24 24"
                                                        fill="currentColor">
                                                        <path
                                                            d="M11.124 1.091H12.875L12.927 1.945C13.223 6.851 17.149 10.777 22.055 11.073L22.909 11.125V12.876L22.055 12.927C17.149 13.223 13.223 17.15 12.927 22.055L12.875 22.91H11.124L11.073 22.055C10.777 17.15 6.85 13.223 1.945 12.927L1.091 12.876V11.125L1.945 11.073C6.85 10.777 10.777 6.851 11.073 1.945L11.124 1.091ZM11.999 5.85C10.83 8.615 8.615 10.83 5.85 12C8.615 13.17 10.83 15.385 11.999 18.15C13.17 15.385 15.385 13.17 18.15 12C15.385 10.83 13.17 8.615 11.999 5.85Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <p class="text-sm font-bold group-hover:text-blue-600">Ongoing Tasks</p>
                                            </div>
                                        </a>
                                    </li>
                                @endif



                                <!-- Completed Projects Tab -->
                                <li class="project-tab cursor-pointer tracking-normal w-full group text-gray-700"
                                    data-project="project3">
                                    <a href="javascript:void(0)"
                                        class="project-link flex border border-amber-100 items-start justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100">
                                        <div class="flex justify-center items-center gap-1">
                                            <span class="w-5 h-5">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    fill="currentColor" class="group-hover:fill-blue-500">
                                                    <path
                                                        d="M11.602 13.76L13.014 15.172L21.48 6.706L22.894 8.121L13.014 18L6.65 11.636L8.064 10.222L10.189 12.347L11.602 13.76ZM11.604 10.932L16.556 5.98L17.967 7.39L13.014 12.342L11.604 10.932ZM8.777 16.587L7.364 18L1 11.636L2.414 10.222L3.827 11.635L3.826 11.636L8.777 16.587Z">
                                                    </path>
                                                </svg>
                                            </span>
                                            <p class="text-sm font-bold group-hover:text-blue-600">Completed Tasks
                                            </p>
                                        </div>
                                    </a>
                                </li>




                                @if (auth()->user()->role_id != 1)
                                    <!-- under view Tab -->
                                    <li class="project-tab cursor-pointer tracking-normal w-full group text-gray-700"
                                        data-project="project6">
                                        <a href="javascript:void(0)"
                                            class="project-link flex border border-amber-100 items-start justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100">
                                            <div class="flex justify-center items-center gap-1">
                                                <span class="w-5 h-5">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        fill="currentColor" class="group-hover:fill-blue-500">
                                                        <path
                                                            d="M11.602 13.76L13.014 15.172L21.48 6.706L22.894 8.121L13.014 18L6.65 11.636L8.064 10.222L10.189 12.347L11.602 13.76ZM11.604 10.932L16.556 5.98L17.967 7.39L13.014 12.342L11.604 10.932ZM8.777 16.587L7.364 18L1 11.636L2.414 10.222L3.827 11.635L3.826 11.636L8.777 16.587Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <p class="text-sm font-bold group-hover:text-blue-600">

                                                    Under view Task <span id="completed-count"
                                                        class="ml-1 text-xs text-gray-600">(0)</span>

                                                </p>
                                            </div>
                                        </a>
                                    </li>
                                @endif


                                <!-- All tasks Tab -->
                                <li class="project-tab cursor-pointer tracking-normal group active-project-tab w-full text-blue-500 font-semibold"
                                    data-project="project8">
                                    <a href="javascript:void(0)"
                                        class="project-link flex border border-amber-100 items-start justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100">
                                        <div class="flex justify-center items-center gap-1">
                                            <span class="w-5 h-5">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    fill="currentColor" class="group-hover:fill-blue-500">
                                                    <path
                                                        d="M21 6.757L19 8.757V4H10V9H5V20H19V17.243L21 15.243V21.008C21 21.556 20.555 22 20.006 22H3.993C3.445 22 3 21.55 3 20.993V8L9.003 2H19.998C20.551 2 21 2.455 21 2.992V6.757ZM21.778 8.808L23.192 10.222L15.414 18L13.998 17.998L14 16.586L21.778 8.808Z">
                                                    </path>
                                                </svg>
                                            </span>
                                            <p class="text-sm font-bold group-hover:text-blue-600">Overdue Task</p>
                                        </div>
                                    </a>
                                </li>





                                @if (auth()->user()->role_id != 5)
                                    <!-- Pending tasks to confirm view Tab -->

                                    <li class="project-tab cursor-pointer tracking-normal w-full group text-gray-700"
                                        data-project="project7">
                                        <a href="javascript:void(0)"
                                            class="project-link border border-amber-100 flex items-start justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100">
                                            <div class="flex justify-center items-center gap-1">
                                                <span class="w-5 h-5">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        fill="currentColor" class="group-hover:fill-blue-500">
                                                        <path
                                                            d="M11.602 13.76L13.014 15.172L21.48 6.706L22.894 8.121L13.014 18L6.65 11.636L8.064 10.222L10.189 12.347L11.602 13.76ZM11.604 10.932L16.556 5.98L17.967 7.39L13.014 12.342L11.604 10.932ZM8.777 16.587L7.364 18L1 11.636L2.414 10.222L3.827 11.635L3.826 11.636L8.777 16.587Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <p class="text-sm font-bold group-hover:text-blue-600">Pending Task to
                                                    Confirmed
                                                </p>
                                            </div>
                                        </a>
                                    </li>

                                    <!-- Pending tasks to confirm view Tab -->
                                @endif


                                @if (auth()->user()->role_id != 5)
                                    <!-- Pending tasks to confirm view Tab -->

                                    <li class="project-tab cursor-pointer tracking-normal w-full group text-gray-700"
                                        data-project="project9">
                                        <a href="javascript:void(0)"
                                            class="project-link border border-amber-100 flex items-start justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100">
                                            <div class="flex justify-center items-center gap-1">
                                                <span class="w-5 h-5">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        fill="currentColor" class="group-hover:fill-blue-500">
                                                        <path
                                                            d="M11.602 13.76L13.014 15.172L21.48 6.706L22.894 8.121L13.014 18L6.65 11.636L8.064 10.222L10.189 12.347L11.602 13.76ZM11.604 10.932L16.556 5.98L17.967 7.39L13.014 12.342L11.604 10.932ZM8.777 16.587L7.364 18L1 11.636L2.414 10.222L3.827 11.635L3.826 11.636L8.777 16.587Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <p class="text-sm font-bold group-hover:text-blue-600">Recursive Tasks
                                                </p>
                                            </div>
                                        </a>
                                    </li>

                                    <!-- Pending tasks to confirm view Tab -->
                                @endif

                  @if (auth()->user()->role_id == 1 ||
                            auth()->user()->role_id == 2 ||
                            auth()->user()->role_id == 3 ||
                            auth()->user()->role_id == 4 ||
                            auth()->user()->department_id == 3)
                        <!-- Add Task Button -->
                        <div
                            class="tab w-full cursor-pointer tracking-normal active-tab active ">
                            <a href="javascript:void(0)" onclick="openModalTaskAddF()"
                                class="tab-link flex border border-amber-100 items-center justify-center rounded-sm px-2 py-2.5 whitespace-nowrap active w-full bg-blue-500 text-white">
                                <div class="flex justify-center items-center gap-1">
                                    <span class="w-5 h-5">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="rgba(0,0,0,0.7294117647058823)">
                                            <path d="M11 11V5H13V11H19V13H13V19H11V13H5V11H11Z"></path>
                                        </svg>
                                    </span>
                                    <p class="text-sm font-bold">Add Task </p>
                                </div>
                            </a>
                        </div>
                    @endif




                            </ul>
                        </div>


                    </div>
                </div>



                <main class="fle h-screen overflow-y-auto sticky top-40 z-10 ">

                    <!-- Main content wrapper -->
                    <div class="fle  py-2">

                        <!-- Project Section Wrapper -->
                        <div class="">

                            <!-- All Tasks Section -->
                            <div id="project1" class="project-content pb-4 rounded-lg">
                                <div class="w-full">

                                    <!-- Header Row -->
                                    <div
                                        class="flex sticky top-0 z-40 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                                        <h2 class="font-bold text-md text-white">All Tasks list</h2>
                                        <div class="flex items-center gap-3">
                                        @if(auth()->user()->role_id == 1)
                                        <button onclick="openExportModal()" title="Export to Excel"
                                            class="flex items-center gap-1.5 bg-green-500 hover:bg-green-600 text-white text-xs font-semibold px-3 py-2 rounded-lg transition shadow">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M13 10H18L12 16L6 10H11V3H13V10ZM4 19H20V12H22V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V12H4V19Z"/>
                                            </svg>
                                            Export
                                        </button>
                                        @endif
                                        <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md">
                                            <svg class="h-5 w-5 mr-2 fill-gray-400" viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path d="...your path here..." />
                                            </svg>
                                            <input type="text" id="alltasksSearchInput"
                                                placeholder="Search tasks here....."
                                                class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">
                                        </div>
                                        </div>
                                    </div>

                                    <!-- Table Scrollable X -->
                                    <div
                                        class="scrollable-table relative w-full overflow-hidden text-black shadow-sm shadow-gray-200">

                                        <!-- Scroll Left Button -->
                                        <button
                                            class="scroll-left absolute flex justify-end items-center translate-x-1/2 top-1/2 -translate-y-1/2 z-40 text-gray-800 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-left: -106px; display: none;">
`
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8 " viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M8.3685 12L13.1162 3.03212L14.8838 3.9679L10.6315 12L14.8838 20.0321L13.1162 20.9679L8.3685 12Z">
                                                </path>
                                            </svg>
                                        </button>

                                        <!-- Table Container -->
                                        <div class="table-container whitespace-nowrap overflow-x-scroll relative">
                                            <table class="border-2 border-dotted  w-full min-w-[1000px] text-left  border-gray-200 ">
                                                <thead
                                                    class="bg-gray-100 border-2 border-dotted border-gray-200  text-xs text-gray-800 uppercase tracking-wider h-12 ">
                                                    <tr class="sticky top-0 z-10">
                                                        <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky   left-0">Task Name</th>
                                                        <th class="px-2 py-3 font-bold">Department</th>
                                                        <th class="px-2 py-3 font-bold">Status</th>
                                                        <th class="px-2 py-3 font-bold w-32">Time Spend</th>
                                                        <th class="px-2 py-3 font-bold">Estimated Time</th>
                                                        <th class="px-2 py-3 font-bold">Assign By</th>
                                                        <th class="px-2 py-3 font-bold">Assigned</th>
                                                        <th class="px-2 py-3 font-bold">Priority</th>
                                                        <th class="px-2 py-3 font-bold">Start Date</th>
                                                        <th class="px-2 py-3 font-bold">End Date</th>
                                                        <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky right-0">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="taskTableBody"
                                                    class="text-gray-700 text-sm bg-white hover:bg-gray-50">
                                                    @include('dashboard.tasks.partials.all-task-rows', [
                                                        'tasks' => $tasks,
                                                    ])
                                                </tbody>
                                            </table>



                                        </div>

                                        <!-- Pagination -->
                                        <div id="alltasksPagination" class="my-2 mx-2">
                                            {{-- {!! $tasks->withQueryString()->appends(['type' => 'all_tasks'])->links() !!} --}}
                                            @include(
                                                'dashboard.tasks.partials.all-task-rows-pagination',
                                                ['paginator' => $tasks]
                                            )
                                        </div>


                                        <!-- Scroll Right Button -->
                                        <button
                                            class="scroll-right absolute flex justify-start items-center right-0 top-1/2 -translate-y-1/2 z-40 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-right: -60px; display: none;">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8" viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M15.6315 12L10.8838 3.03212L9.11622 3.9679L13.3685 12L9.11622 20.0321L10.8838 20.9679L15.6315 12Z">
                                                </path>
                                            </svg>

                                        </button>
                                    </div>


                                </div>
                            </div>

                            <!-- All Tasks Section -->

                            {{-- assign task to me --}}

                            <div id="project2" class="project-content pb-4 bg-gray-50 rounded-lg hidden">

                                <div class="w-full  ">
                                    <div class="w-full">
                                        <div
                                            class="flex justify-between items-center sticky top-0 bg-white w-full  font-semibold  h-14 px-4 rounded-t-md  bg-gradient-to-l from-blue-200 to-blue-600">
                                            <h2 class="font-bold text-md text-white ">In Process Task list</h2>
                                            <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md w-fit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 fill-gray-400"
                                                    viewBox="0 0 24 24" fill="currentColor">
                                                    <path
                                                        d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z">
                                                    </path>
                                                </svg>
                                                <input type="text" id="inProcessTasksSearchInput"
                                                    placeholder="Search tasks here....."
                                                    class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">
                                            </div>
                                        </div>

                                        <!-- Table Scrollable X -->
                                        <div
                                            class="scrollable-table relative w-full overflow-hidden text-black shadow-sm shadow-gray-200">

                                            <!-- Scroll Left Button -->
                                            <button
                                                class="scroll-left absolute flex justify-end items-center translate-x-1/2 top-1/2 -translate-y-1/2 z-40 text-gray-800 bg-blue-500/10 rounded-full w-24 h-24"
                                                style="margin-left: -106px; display: none;">

                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="fill-blue-500 font-semibold h-8 w-8 " viewBox="0 0 24 24"
                                                    fill="currentColor">
                                                    <path
                                                        d="M8.3685 12L13.1162 3.03212L14.8838 3.9679L10.6315 12L14.8838 20.0321L13.1162 20.9679L8.3685 12Z">
                                                    </path>
                                                </svg>
                                            </button>

                                            <!-- Table Container -->
                                            <div class="table-container whitespace-nowrap overflow-x-scroll relative">
                                                <table class="w-full min-w-[1000px] text-left">
                                                    <thead
                                                        class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12 ">
                                                        <tr class="hover:bg-gray-50 h-12 ">

                                                            <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky   left-0">Task Name</th>
                                                            <th class="px-2 py-3 font-bold">Department</th>
                                                            <th class="px-2 py-3 font-bold">Status</th>
                                                            <th class="px-2 py-3 font-bold">Time Spend</th>
                                                            <th class="px-2 py-3 font-bold">Estimated Time</th>
                                                            <th class="px-2 py-3 font-bold">
                                                                Assign By
                                                            </th>
                                                            <th class="px-2 py-3 font-bold">
                                                                Assigned
                                                            </th>

                                                            <th class="px-2 py-3 font-bold">Priority</th>
                                                            <th class="px-2 py-3 font-bold">Start Date</th>
                                                            <th class="px-2 py-3 font-bold">End Date</th>
                                                            <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky right-0">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="inprocess-task-tbody"
                                                        class="text-gray-700 text-sm bg-white  hover:bg-gray-50 ">


                                                        @include(
                                                            'dashboard.tasks.partials.assign-task-to-me',
                                                            ['assigntome_tasks' => $assigntome_tasks]
                                                        )


                                                    </tbody>
                                                </table>


                                            </div>

                                            <div id="assignTasksToMePagination" class="my-2 mx-2">

                                                    @include('dashboard.tasks.partials.assign-task-to-me-pagination',['paginator' => $assigntome_tasks])

                                            </div>
                                            <!-- Scroll Right Button -->
                                            <button
                                                class="scroll-right absolute flex justify-start items-center right-0 top-1/2 -translate-y-1/2 z-40 bg-blue-500/10 rounded-full w-24 h-24"
                                                style="margin-right: -60px; display: none;">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="fill-blue-500 font-semibold h-8 w-8" viewBox="0 0 24 24"
                                                    fill="currentColor">
                                                    <path
                                                        d="M15.6315 12L10.8838 3.03212L9.11622 3.9679L13.3685 12L9.11622 20.0321L10.8838 20.9679L15.6315 12Z">
                                                    </path>
                                                </svg>

                                            </button>
                                        </div>
                                    </div>
                                </div>

                            </div>

                            {{-- assign task to me end --}}


                            {{-- completed tasks  --}}

                            <div id="project3" class="project-content pb-4 bg-gray-50 rounded-lg hidden">
                                <div class="w-full ">
                                    <div
                                        class="flex sticky top-0 z-40 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                                        <h2 class="font-bold text-md text-white ">Manage Your Completed Tasks</h2>
                                        <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md w-fit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 fill-gray-400"
                                                viewBox="0 0 24 24" fill="currentColor">
                                                <path
                                                    d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z">
                                                </path>
                                            </svg>
                                            <input type="text" id="completedTasksSearchInput"
                                                placeholder="Search tasks here....."
                                                class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">
                                        </div>
                                    </div>

                                    <!-- Table Scrollable X -->
                                    <div
                                        class="scrollable-table relative w-full overflow-hidden text-black shadow-sm shadow-gray-200">

                                        <!-- Scroll Left Button -->
                                        <button
                                            class="scroll-left absolute flex justify-end items-center translate-x-1/2 top-1/2 -translate-y-1/2 z-40 text-gray-800 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-left: -106px; display: none;">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8 " viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M8.3685 12L13.1162 3.03212L14.8838 3.9679L10.6315 12L14.8838 20.0321L13.1162 20.9679L8.3685 12Z">
                                                </path>
                                            </svg>
                                        </button>

                                        <!-- Table Container -->
                                        <div class="table-container whitespace-nowrap overflow-x-scroll relative">

                                            <table class="w-full min-w-[1000px] text-left border-2 border-dashed border-gray-200">
                                                <thead
                                                    class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12 border-2 border-dashed border-gray-200">
                                                    <tr class="">

                                                        <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky   left-0">Task Name</th>
                                                        <th class=" px-2 py-3 font-bold ">Department</th>
                                                        <th class=" px-2 py-3 font-bold ">Status</th>
                                                        <th class=" px-2 py-3 font-bold ">Time Spend</th>
                                                        <th class=" px-2 py-3 font-bold ">Estimated Spend</th>
                                                        <th class=" px-2 py-3 font-bold">
                                                            Assign By
                                                        </th>
                                                        <th class=" px-2 py-3 font-bold">
                                                            Assigned
                                                        </th>
                                                        {{-- <th class=" px-2 py-3 font-bold">Assigned</th> --}}
                                                        <th class=" px-2 py-3 font-bold">Priority</th>
                                                        <th class=" px-2 py-3 font-bold">Start Date</th>
                                                        <th class=" px-2 py-3 font-bold">End Date</th>

                                                    </tr>
                                                </thead>
                                                <tbody id="completed_taskTableBody"
                                                    class="text-gray-700 text-sm bg-white  hover:bg-gray-50 ">
                                                    @include('dashboard.tasks.partials.completed-task', [
                                                        'completed_tasks' => $completed_tasks,
                                                    ])

                                                </tbody>
                                            </table>


                                        </div>


                                        <div id="completedTaskPagination" class="my-2 mx-2">


                                        @include('dashboard.tasks.partials.completed-task-pagination',
                                            ['paginator' => $completed_tasks] )

                                        </div>

                                        <!-- Scroll Right Button -->
                                        <button
                                            class="scroll-right absolute flex justify-start items-center right-0 top-1/2 -translate-y-1/2 z-40 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-right: -60px; display: none;">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8" viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M15.6315 12L10.8838 3.03212L9.11622 3.9679L13.3685 12L9.11622 20.0321L10.8838 20.9679L15.6315 12Z">
                                                </path>
                                            </svg>

                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- completed tasks end  --}}


                            {{-- created tasks by me  --}}

                            <div id="project4" class="project-content pb-4 bg-gray-50 rounded-lg  hidden">


                                <div class="w-full ">
                                    <div
                                        class="flex sticky top-0 z-40 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                                        <h2 class="font-bold text-md text-white "> Tasks created by me</h2>
                                        <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md w-fit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 fill-gray-400"
                                                viewBox="0 0 24 24" fill="currentColor">
                                                <path
                                                    d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z">
                                                </path>
                                            </svg>
                                            <input type="text" id="tasksassignbymeSearchInput"
                                                placeholder="Search tasks here....."
                                                class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">
                                        </div>
                                    </div>


                                    <!-- Table Scrollable X -->
                                    <div
                                        class="scrollable-table relative w-full overflow-hidden text-black shadow-sm shadow-gray-200">

                                        <!-- Scroll Left Button -->
                                        <button
                                            class="scroll-left absolute flex justify-end items-center translate-x-1/2 top-1/2 -translate-y-1/2 z-40 text-gray-800 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-left: -106px; display: none;">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8 " viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M8.3685 12L13.1162 3.03212L14.8838 3.9679L10.6315 12L14.8838 20.0321L13.1162 20.9679L8.3685 12Z">
                                                </path>
                                            </svg>
                                        </button>

                                        <!-- Table Container -->
                                        <div class="table-container whitespace-nowrap overflow-x-scroll relative">

                                            <table class="w-full min-w-[1000px] text-left border-2 border-dashed border-gray-200">
                                                <thead
                                                    class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12 border-2 border-dashed border-gray-200">
                                                    <tr class="">

                                                        <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky   left-0">Task Name</th>
                                                        <th class="px-2 py-3 font-bold">Department</th>
                                                        <th class="px-2 py-3 font-bold">Status</th>
                                                        <th class="px-2 py-3 font-bold">Time spend</th>
                                                        <th class="px-2 py-3 font-bold">Estimated Time</th>
                                                        <th class="px-2 py-3 font-bold">
                                                            Assign By
                                                        </th>
                                                        <th class="px-2 py-3 font-bold">
                                                            Assigned
                                                        </th>
                                                        {{-- <th class="px-2 py-3 font-bold">Assigned</th> --}}
                                                        <th class="px-2 py-3 font-bold">Priority</th>
                                                        <th class="px-2 py-3 font-bold">Start Date</th>
                                                        <th class="px-2 py-3 font-bold">End Date</th>
                                                        <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky right-0">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="assign_by_table"
                                                    class="text-gray-700 text-sm bg-white  hover:bg-gray-50 ">

                                                    @include(
                                                        'dashboard.tasks.partials.task-created-by-me',
                                                        ['assignbyme_tasks' => $assignbyme_tasks]
                                                    )

                                                </tbody>
                                            </table>










                                        </div>

                                          <div id="assignByMePagination" class="my-2 mx-2">
                                                @include(
                                                    'dashboard.tasks.partials.task-created-by-pagination',
                                                    ['paginator' => $assignbyme_tasks]
                                                )
                                            </div>

                                        <!-- Scroll Right Button -->
                                        <button
                                            class="scroll-right absolute flex justify-start items-center right-0 top-1/2 -translate-y-1/2 z-40 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-right: -60px; display: none;">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8" viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M15.6315 12L10.8838 3.03212L9.11622 3.9679L13.3685 12L9.11622 20.0321L10.8838 20.9679L15.6315 12Z">
                                                </path>
                                            </svg>

                                        </button>

                                    </div>
                                </div>
                            </div>

                            {{-- created tasks by me end  --}}



                            {{-- ongoing tasks  --}}

                            <div id="project5" class="project-content pb-4 bg-gray-50 rounded-lg hidden">
                                <div class="w-full ">
                                    <div
                                        class="flex sticky top-0 z-40 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                                        <h2 class="font-bold text-md text-white ">Ongoing tasks list</h2>

                                        <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md w-fit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 fill-gray-400"
                                                viewBox="0 0 24 24" fill="currentColor">
                                                <path
                                                    d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z">
                                                </path>
                                            </svg>
                                            <input type="text" id="onGoingTaskSearchInput"
                                                placeholder="Search tasks here....."
                                                class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">
                                        </div>
                                    </div>
                                    <!-- Table Scrollable X -->
                                    <div
                                        class="scrollable-table relative w-full overflow-hidden text-black shadow-sm shadow-gray-200">

                                        <!-- Scroll Left Button -->
                                        <button
                                            class="scroll-left absolute flex justify-end items-center translate-x-1/2 top-1/2 -translate-y-1/2 z-40 text-gray-800 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-left: -106px; display: none;">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8 " viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M8.3685 12L13.1162 3.03212L14.8838 3.9679L10.6315 12L14.8838 20.0321L13.1162 20.9679L8.3685 12Z">
                                                </path>
                                            </svg>
                                        </button>

                                        <!-- Table Container -->
                                        <div class="table-container whitespace-nowrap overflow-x-scroll relative">
                                            <table class="w-full min-w-[1000px] text-left border-2 border-dashed border-gray-200">
                                                <thead
                                                    class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12 border-2 border-dashed border-gray-200">
                                                    <tr class="">

                                                        <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky   left-0">Task Name</th>
                                                        <th class="px-2 py-3 font-bold">Department</th>
                                                        <th class="px-2 py-3 font-bold">Status</th>
                                                        <th class="px-2 py-3 font-bold">Time Spend</th>
                                                        <th class="px-2 py-3 font-bold">Estimated Time</th>
                                                        <th class="px-2 py-3 font-bold">
                                                            Assign By
                                                        </th>
                                                        <th class="px-2 py-3 font-bold">
                                                            Assigned
                                                        </th>
                                                        {{-- <th class="px-2 py-3 font-bold">Assigned</th> --}}
                                                        <th class="px-2 py-3 font-bold">Priority</th>
                                                        <th class="px-2 py-3 font-bold">Start Date</th>
                                                        <th class="px-2 py-3 font-bold">End Date</th>
                                                        <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky right-0">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="ongoing_taskTableBody"
                                                    class="text-gray-700 text-sm bg-white  hover:bg-gray-50 ">
                                                    @include('dashboard.tasks.partials.on-going-task', [
                                                        'ongoing_tasks' => $ongoing_tasks,
                                                    ])
                                                </tbody>
                                            </table>


                                        </div>



                                        <div id="ongoingTaskPagination_new" class="my-2 mx-2">

                                            @include(
                                                'dashboard.tasks.partials.on-going-task-pagination',
                                                ['paginator' => $ongoing_tasks]
                                            )

                                        </div>

                                        <!-- Scroll Right Button -->
                                        <button
                                            class="scroll-right absolute flex justify-start items-center right-0 top-1/2 -translate-y-1/2 z-40 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-right: -60px; display: none;">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8" viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M15.6315 12L10.8838 3.03212L9.11622 3.9679L13.3685 12L9.11622 20.0321L10.8838 20.9679L15.6315 12Z">
                                                </path>
                                            </svg>

                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- ongoing tasks  --}}


                            {{-- Under view tasks  --}}

                            <div id="project6" class="project-content pb-4  bg-gray-50 rounded-lg hidden">
                                <div>

                                    <div
                                        class="flex justify-between items-center bg-white w-full  font-semibold  h-14 px-4 rounded-t-md  bg-gradient-to-l from-blue-200 to-blue-600">
                                        <h2 class="font-bold text-md text-white "> Under View Task List</h2>
                                        <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md w-fit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 fill-gray-400"
                                                viewBox="0 0 24 24" fill="currentColor">
                                                <path
                                                    d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z">
                                                </path>
                                            </svg>
                                            <input type="text" id="underViewSearchInput"
                                                placeholder="Search tasks here....."
                                                class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">
                                        </div>
                                    </div>

                                    <!-- Table Scrollable X -->
                                    <div
                                        class="scrollable-table relative w-full overflow-hidden text-black shadow-sm shadow-gray-200">

                                        <!-- Scroll Left Button -->
                                        <button
                                            class="scroll-left absolute flex justify-end items-center translate-x-1/2 top-1/2 -translate-y-1/2 z-40 text-gray-800 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-left: -106px; display: none;">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8 " viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M8.3685 12L13.1162 3.03212L14.8838 3.9679L10.6315 12L14.8838 20.0321L13.1162 20.9679L8.3685 12Z">
                                                </path>
                                            </svg>
                                        </button>

                                        <!-- Table Container -->
                                        <div id="underViewTaskDataContainer" class="table-container whitespace-nowrap overflow-x-scroll relative">



                                            @include('dashboard.tasks.partials.under-view-tasks-wrapper',['underview_tasks'=> $underview_tasks])



                                        <!-- Scroll Right Button -->
                                        <button
                                            class="scroll-right absolute flex justify-start items-center right-0 top-1/2 -translate-y-1/2 z-40 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-right: -60px; display: none;">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8" viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M15.6315 12L10.8838 3.03212L9.11622 3.9679L13.3685 12L9.11622 20.0321L10.8838 20.9679L15.6315 12Z">
                                                </path>
                                            </svg>

                                        </button>
                                    </div>
                                </div>
                            </div>
                            {{-- Under view tasks  --}}


                            {{-- Pending tasks to confirm  --}}

                            <div id="project7" class="project-content  bg-gray-50 rounded-lg hidden">
                                <div class="w-full ">
                                    <div
                                        class="flex sticky top-0 z-40 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                                        <h2 class="font-bold text-md text-white ">Pending task confirmation</h2>
                                        <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md w-fit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 fill-gray-400"
                                                viewBox="0 0 24 24" fill="currentColor">
                                                <path
                                                    d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z">
                                                </path>
                                            </svg>
                                            <input type="text" id="pendingTaskApprovalSearchInput"
                                                placeholder="Search tasks here....."
                                                class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">
                                        </div>
                                    </div>



                                    <!-- Table Scrollable X -->
                                    <div
                                        class="scrollable-table relative w-full overflow-hidden text-black shadow-sm shadow-gray-200">

                                        <!-- Scroll Left Button -->
                                        <button
                                            class="scroll-left absolute flex justify-end items-center translate-x-1/2 top-1/2 -translate-y-1/2 z-40 text-gray-800 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-left: -106px; display: none;">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8 " viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M8.3685 12L13.1162 3.03212L14.8838 3.9679L10.6315 12L14.8838 20.0321L13.1162 20.9679L8.3685 12Z">
                                                </path>
                                            </svg>
                                        </button>

                                        <!-- Table Container -->
                                        <div id="pendingApprovalDataContainer"
                                            class="table-container whitespace-nowrap overflow-x-scroll relative">

                                            @include('dashboard.tasks.partials.pending-approval-tasks-wrapper',['pending_approval_tasks' => $pending_approval_tasks])




                                        <!-- Scroll Right Button -->
                                        <button
                                            class="scroll-right absolute flex justify-start items-center right-0 top-1/2 -translate-y-1/2 z-40 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-right: -60px; display: none;">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8" viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M15.6315 12L10.8838 3.03212L9.11622 3.9679L13.3685 12L9.11622 20.0321L10.8838 20.9679L15.6315 12Z">
                                                </path>
                                            </svg>

                                        </button>
                                    </div>
                                </div>
                            </div>



                            {{-- Pending tasks to confirm  --}}



                            {{-- overdue task --}}

                            <div id="project8" class="project-content  pb-4 bg-gray-50 rounded-lg hidden">
                                <div class="w-full  ">
                                    <div class="w-full">
                                        <div
                                            class="flex sticky top-0 z-40 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                                            <h2 class="font-bold text-md text-white ">Overdue Task list</h2>

                                            <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md w-fit">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 fill-gray-400"
                                                    viewBox="0 0 24 24" fill="currentColor">
                                                    <path
                                                        d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z">
                                                    </path>
                                                </svg>
                                                <input type="text" id="overdueSearchInput"
                                                    placeholder="Search tasks here....."
                                                    class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">
                                            </div>
                                        </div>


                                        <!-- Table Scrollable X -->
                                        <div
                                            class="scrollable-table relative w-full overflow-hidden text-black shadow-sm shadow-gray-200">

                                            <!-- Scroll Left Button -->
                                            <button
                                                class="scroll-left absolute flex justify-end items-center translate-x-1/2 top-1/2 -translate-y-1/2 z-40 text-gray-800 bg-blue-500/10 rounded-full w-24 h-24"
                                                style="margin-left: -106px; display: none;">

                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="fill-blue-500 font-semibold h-8 w-8 " viewBox="0 0 24 24"
                                                    fill="currentColor">
                                                    <path
                                                        d="M8.3685 12L13.1162 3.03212L14.8838 3.9679L10.6315 12L14.8838 20.0321L13.1162 20.9679L8.3685 12Z">
                                                    </path>
                                                </svg>
                                            </button>

                                            <!-- Table Container -->
                                            <div class="table-container whitespace-nowrap overflow-x-scroll relative">
                                                <table class="w-full min-w-[1000px] text-left border-2 border-dashed border-gray-200">
                                                    <thead
                                                        class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12 border-2 border-dashed border-gray-200">
                                                        <tr class="">

                                                            <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky   left-0">Task Name</th>

                                                            <th class="  px-2 py-3 font-bold ">Status</th>

                                                            <th class="  px-2 py-3 font-bold ">
                                                                Assigned
                                                            </th>

                                                            <th class="  px-2 py-3 font-bold ">Priority</th>
                                                            <th class="  px-2 py-3 font-bold ">Start Date</th>
                                                            <th class="  px-2 py-3 font-bold ">Due Date</th>
                                                            <th class="  px-2 py-3 font-bold ">Comment</th>
                                                            <th class="  px-2 py-3 font-bold ">Overdue Reason</th>
                                                            <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky right-0">Actions</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="overdue-task-tbody"
                                                        class="text-gray-700 text-sm bg-white  hover:bg-gray-50 ">

                                                        @include('dashboard.tasks.partials.overdue-task', [
                                                            'overdue_tasks' => $overdue_tasks,
                                                        ])

                                                    </tbody>
                                                </table>


                                            </div>


                                             <div id="overduetaskPagination" class="my-2 mx-2">

                                                    @include(
                                                        'dashboard.tasks.partials.overdue-task-pagination',
                                                        ['paginator' => $overdue_tasks]
                                                    )
                                             </div>

                                            <!-- Scroll Right Button -->
                                            <button
                                                class="scroll-right absolute flex justify-start items-center right-0 top-1/2 -translate-y-1/2 z-40 bg-blue-500/10 rounded-full w-24 h-24"
                                                style="margin-right: -60px; display: none;">
                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                    class="fill-blue-500 font-semibold h-8 w-8" viewBox="0 0 24 24"
                                                    fill="currentColor">
                                                    <path
                                                        d="M15.6315 12L10.8838 3.03212L9.11622 3.9679L13.3685 12L9.11622 20.0321L10.8838 20.9679L15.6315 12Z">
                                                    </path>
                                                </svg>

                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            {{-- overdue task end --}}



                            {{-- recursive tasks  --}}

                            <div id="project9" class="project-content pb-4 bg-gray-50 rounded-lg hidden">
                                <div class="w-full ">
                                    <div
                                        class="flex sticky top-0 z-40 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                                        <h2 class="font-bold text-md text-white ">Recursive tasks list</h2>

                                        <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md w-fit">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 fill-gray-400"
                                                viewBox="0 0 24 24" fill="currentColor">
                                                <path
                                                    d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z">
                                                </path>
                                            </svg>
                                            <input type="text" id="recursiveTaskSearchInput"
                                                placeholder="Search tasks here....."
                                                class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">
                                        </div>
                                    </div>
                                    <!-- Table Scrollable X -->
                                    <div
                                        class="scrollable-table relative w-full overflow-hidden text-black shadow-sm shadow-gray-200">

                                        <!-- Scroll Left Button -->
                                        <button
                                            class="scroll-left absolute flex justify-end items-center translate-x-1/2 top-1/2 -translate-y-1/2 z-40 text-gray-800 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-left: -106px; display: none;">

                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8 " viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M8.3685 12L13.1162 3.03212L14.8838 3.9679L10.6315 12L14.8838 20.0321L13.1162 20.9679L8.3685 12Z">
                                                </path>
                                            </svg>
                                        </button>

                                        <!-- Table Container -->
                                        <div class="table-container whitespace-nowrap overflow-x-scroll relative">
                                            <table class="w-full min-w-[1000px] text-left border-2 border-dashed border-gray-200">
                                                <thead
                                                    class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12 border-2 border-dashed border-gray-200">
                                                    <tr class="">

                                                        <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky   left-0">Task Name</th>
                                                        <th class="px-2 py-3 font-bold">Department</th>

                                                        <th class="px-2 py-3 font-bold">Client</th>

                                                        <th class="px-2 py-3 font-bold">
                                                            Assign By
                                                        </th>
                                                        <th class="px-2 py-3 font-bold">
                                                            Assigned
                                                        </th>

                                                        <th class="px-2 py-3 font-bold">Recursion Type</th>
                                                        <th class="px-2 py-3 font-bold">Start Date</th>

                                                        <th class="px-2 py-3 font-bold bg-[#f3f4f6] sticky right-0">Actions</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="recursive_taskTableBody"
                                                    class="text-gray-700 text-sm bg-white  hover:bg-gray-50 ">
                                                    @include('dashboard.tasks.partials.recursive-task', [
                                                        'recursive_tasks' => $recursive_tasks,
                                                    ])
                                                </tbody>
                                            </table>



                                        </div>

                                        <div id="recursiveTaskPagination_new" class="my-2 mx-2">
                                                @include('dashboard.tasks.partials.recursive-task-pagination', [
                                                        'paginator' => $recursive_tasks,
                                                    ])
                                        </div>
                                        <!-- Scroll Right Button -->
                                        <button
                                            class="scroll-right absolute flex justify-start items-center right-0 top-1/2 -translate-y-1/2 z-40 bg-blue-500/10 rounded-full w-24 h-24"
                                            style="margin-right: -60px; display: none;">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="fill-blue-500 font-semibold h-8 w-8" viewBox="0 0 24 24"
                                                fill="currentColor">
                                                <path
                                                    d="M15.6315 12L10.8838 3.03212L9.11622 3.9679L13.3685 12L9.11622 20.0321L10.8838 20.9679L15.6315 12Z">
                                                </path>
                                            </svg>

                                        </button>
                                    </div>
                                </div>
                            </div>

                            {{-- recursive tasks  --}}



                        </div>

                    </div>
                </main>

                {{-- all tasks end --}}



            </div>

        </div>
        </div>

        <!-- Project Task Modal -->
        <div class="bg-gray-100 flex items-center justify-center ">
            <!-- Overlay -->
            <div id="modalOverlayTasks" class="fixed inset-0 bg-slate-500/70 hidden z-40"></div>
            <!-- Modal -->
            <div id="projectModalTasks"
                class="fixed top-0 right-0 w-full max-w-6xl h-full bg-white shadow-lg transform translate-x-full transition-transform duration-300 ease-in-out z-50">
                <div class=" flex flex-col h-full relative">
                    <!-- Close Button (Top-Right) -->
                    <button id="closeModalTasks"
                        class="absolute top-2 right-4 px-3 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                        ⛌
                    </button>
                    <div>
                        <div>
                            <div>
                                <div
                                    class="flex flex-col text-center sm:text-left sm:flex-row justify-between gap-3 space-y-0  px-2 xl:px-3 py-3 bg-gradient-to-l from-blue-200 to-blue-600">
                                    <div class="flex items-center gap-2">
                                        <div class="text-md font-semibold text-white  py-[2px]  rounded">
                                            Task Details Page</div>
                                        <div class="w-fit px-1">
                                            <button type="button" role="combobox" aria-controls="radix-:rj9:"
                                                aria-expanded="false" aria-autocomplete="none" dir="ltr"
                                                data-state="closed" data-placeholder="">
                                            </button>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="grid grid-cols-2 ">
                                <div class=" flex flex-col h-screen overflow-y-scroll">
                                    <div class="border-b-2 border-blue-100 px-2 flex justify-start flex-col">
                                        <div class="h-full min-h-16 py-1 flex justify-start items-center ">
                                            <div class="flex flex-col ">
                                                <div class=" items-baseline gap-2">
                                                    <h4>
                                                        <span class="text-lg font-semibold">Task name :</span> <span
                                                            class="text-md font-semibold" id="modal-task-title1"></span>
                                                    </h4>
                                                    <div>

                                                        <p class="font-semibold">Desc: <span class="text-sm text-gray-500"
                                                                id="modal-task-desc1"></span></p>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>


                                    <div class="grid grid-cols-3 gap-2 px-4 pt-4 pb-2 justify-between items-center">
                                        <div class="flex flex-col gap-2">
                                            <div class="flex justify-start gap-1 items-center">
                                                <div
                                                    class=" bg-blue-500/20 w-9 h-9 flex justify-center items-center rounded-full">

                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="w-5 h-5 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                        <path
                                                            d="M11 5.07089C7.93431 5.5094 5.5094 7.93431 5.07089 11H7V13H5.07089C5.5094 16.0657 7.93431 18.4906 11 18.9291V17H13V18.9291C16.0657 18.4906 18.4906 16.0657 18.9291 13H17V11H18.9291C18.4906 7.93431 16.0657 5.5094 13 5.07089V7H11V5.07089ZM3.05493 11C3.51608 6.82838 6.82838 3.51608 11 3.05493V1H13V3.05493C17.1716 3.51608 20.4839 6.82838 20.9451 11H23V13H20.9451C20.4839 17.1716 17.1716 20.4839 13 20.9451V23H11V20.9451C6.82838 20.4839 3.51608 17.1716 3.05493 13H1V11H3.05493ZM14 12C14 13.1046 13.1046 14 12 14C10.8954 14 10 13.1046 10 12C10 10.8954 10.8954 10 12 10C13.1046 10 14 10.8954 14 12Z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-bold text-gray-700">
                                                        Priority</div>
                                                    <div class="flex items-center gap-3">
                                                        <h4 class="text-gray-500 font-semibold text-xs"
                                                            id="modal-task-priority1">
                                                            High</h4>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                        <div class="flex flex-col gap-2">
                                            <div class="flex justify-start gap-1 items-center">
                                                <div
                                                    class=" bg-blue-500/20 w-9 h-9 flex justify-center items-center rounded-full">

                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="w-5 h-5 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                        <path
                                                            d="M8 4H21V6H8V4ZM4.5 6.5C3.67157 6.5 3 5.82843 3 5C3 4.17157 3.67157 3.5 4.5 3.5C5.32843 3.5 6 4.17157 6 5C6 5.82843 5.32843 6.5 4.5 6.5ZM4.5 13.5C3.67157 13.5 3 12.8284 3 12C3 11.1716 3.67157 10.5 4.5 10.5C5.32843 10.5 6 11.1716 6 12C6 12.8284 5.32843 13.5 4.5 13.5ZM4.5 20.4C3.67157 20.4 3 19.7284 3 18.9C3 18.0716 3.67157 17.4 4.5 17.4C5.32843 17.4 6 18.0716 6 18.9C6 19.7284 5.32843 20.4 4.5 20.4ZM8 11H21V13H8V11ZM8 18H21V20H8V18Z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-bold text-gray-700">
                                                        Status</div>
                                                    <div class="flex items-center gap-3">
                                                        <h4 class="text-gray-500 font-semibold text-xs"
                                                            id="modal-task-status1">
                                                        </h4>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>

                                        <div class="flex flex-col gap-2">
                                            <div class="flex justify-start gap-1 items-center">
                                                <div
                                                    class=" bg-blue-500/20 w-9 h-9 flex justify-center items-center rounded-full">

                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="w-5 h-5 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                        <path
                                                            d="M9 1V3H15V1H17V3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3H7V1H9ZM20 11H4V19H20V11ZM7 5H4V9H20V5H17V7H15V5H9V7H7V5Z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-bold text-gray-700">
                                                        Start Date</div>
                                                    <div class="text-gray-500 font-semibold text-xs"
                                                        id="modal-task-start-date1">

                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>


                                    <div class="grid grid-cols-3 gap-2 px-4 pb-4 pt-2 justify-between items-center">
                                        <div class="flex flex-col gap-2">
                                            <div class="flex justify-start gap-1 items-center">
                                                <div
                                                    class=" bg-blue-500/20 w-9 h-9 flex justify-center items-center rounded-full">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="w-5 h-5 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                        <path
                                                            d="M19 7H24V9H19V7ZM17 12H24V14H17V12ZM20 17H24V19H20V17ZM2 22C2 17.5817 5.58172 14 10 14C14.4183 14 18 17.5817 18 22H16C16 18.6863 13.3137 16 10 16C6.68629 16 4 18.6863 4 22H2ZM10 13C6.685 13 4 10.315 4 7C4 3.685 6.685 1 10 1C13.315 1 16 3.685 16 7C16 10.315 13.315 13 10 13ZM10 11C12.21 11 14 9.21 14 7C14 4.79 12.21 3 10 3C7.79 3 6 4.79 6 7C6 9.21 7.79 11 10 11Z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="">
                                                    <div class="text-sm font-bold text-gray-700 pb-1">Assigned</div>
                                                    <div class="flex items-center gap-3">
                                                        <div id="task-assignees-individual"
                                                            class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                                        </div>

                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                        <div class="flex flex-col gap-2 w-48">
                                            <div class="flex justify-start gap-1 items-center">
                                                <div
                                                    class=" bg-blue-500/20 w-9 h-9 flex justify-center items-center rounded-full">

                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="w-5 h-5 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                        <path
                                                            d="M9 1V3H15V1H17V3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3H7V1H9ZM20 11H4V19H20V11ZM7 5H4V9H20V5H17V7H15V5H9V7H7V5Z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <div class="text-sm font-bold text-gray-700">Due Date</div>
                                                    <div class="text-gray-500 font-semibold text-xs"
                                                        id="modal-task-due-date1"></div>
                                                </div>

                                            </div>

                                        </div>

                                        <div class="flex flex-col gap-2 w-48">
                                            <div class="flex justify-start gap-1 items-center">

                                                <div>

                                                    <div class="text-gray-500 font-semibold text-sm leading-1.5 text-center"
                                                        id="modal-task-client-logo"></div>
                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                    <div id="subtask-comment-section" class="pb-5 hidden pb-10">
                                        <div
                                            class="flex gap-2 items-center h-14 bg-gradient-to-l from-blue-200 to-blue-600 border-t border-gray-500/40 px-6">
                                            <div class=" flex gap-2 h-14 items-center border-b border-blue-500 ">
                                                <span>
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        fill="rgba(0,0,0,0.7294117647058823)" class="h-6 w-6 fill-white">
                                                        <path
                                                            d="M21 8V20.9932C21 21.5501 20.5552 22 20.0066 22H3.9934C3.44495 22 3 21.556 3 21.0082V2.9918C3 2.45531 3.4487 2 4.00221 2H14.9968L21 8ZM19 9H14V4H5V20H19V9ZM8 7H11V9H8V7ZM8 11H16V13H8V11ZM8 15H16V17H8V15Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <span class="text-md font-semibold text-white">
                                                    Add New Subtasks
                                                </span>
                                            </div>
                                        </div>
                                        <div class="px-3 py-5">
                                            <div class="mb-1">
                                                <h3 class="text-sm font-semibold text-gray-700 ">
                                                    Add Comment</h3>
                                            </div>

                                            <div class="border-b border-dashed border-gray-300 cursor-pointer pb-4">
                                                <div>
                                                    <form id="subtask-comment-form1">

                                                        @csrf

                                                        <input type="hidden" name="task_id" id="modal-task-id1">
                                                        <div>

                                                            <textarea type="text" name="subtask_comment" id="subtask_comment"
                                                                class="bg-gray-50/40 border border-gray-200 text-gray-900 rounded-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:border-2 active:border-blue-600 active:ring-blue-600 block w-full p-2 placeholder:text-sm focus-visible:ring-blue-600 !important"
                                                                placeholder="Write comment here..." required=""></textarea>
                                                        </div>

                                                        <div class="grid grid-cols-2 gap-2">

                                                            <div class=" mt-4">
                                                                <label for="time_consume"
                                                                    class="text-sm font-semibold text-gray-700">Time
                                                                    Spent*
                                                                </label>
                                                                <div class="flex items-center space-x-2 mt-1">
                                                                    <input type="number" name="hours" id="hours"
                                                                        class="flex w-full p-2 bg-white  placeholder-gray-500 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:border-2 "
                                                                        placeholder="Hours" min="0" step="1"
                                                                        name="hours" required aria-label="Hours">
                                                                    <!-- <span class="text-gray-600">hrs</span> -->
                                                                    <input type="number" name="minutes" id="minutes"
                                                                        class="flex w-full p-2 bg-white placeholder-gray-500 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:border-2 "
                                                                        placeholder="Minutes" min="0"
                                                                        max="59" step="1" name="minutes"
                                                                        required aria-label="Minutes">

                                                                </div>
                                                            </div>

                                                            <div class="w-[100%] mt-4">

                                                                <label for="time_consume"
                                                                    class="text-sm font-semibold text-gray-700">Status*
                                                                </label>
                                                                <div class="w-full mt-1">
                                                                    <select type="text" name="status"
                                                                        id="task_status"
                                                                        class="w-full bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:border-2 active:border-blue-600 active:ring-blue-600 block w-full p-2 placeholder:text-sm focus-visible:ring-blue-600 !important"
                                                                        required="">
                                                                        <option value="" selected disabled>Select the
                                                                            status</option>
                                                                        <option value="In Process">In Process</option>
                                                                        <option value="Completed">Completed</option>
                                                                    </select>
                                                                </div>

                                                            </div>

                                                        </div>




                                                        <div class="flex gap-5 mt-4">
                                                            <button type="submit"
                                                                class="w-full max-w-40 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ">Add
                                                                Comment</button>

                                                        </div>
                                                    </form>
                                                </div>
                                                <div></div>
                                            </div>

                                        </div>

                                    </div>



                                </div>

                                <div class="border-b border-gray-500/10 flex justify-start flex-col">
                                    <div class="flex justify-start items-center border-b-2 border-blue-100  px-4 py-5">
                                        <div class="flex flex-col">
                                            <div class="flex justify-start  gap-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="w-6 h-6 duration-300 fill-blue-600"
                                                    fill="rgba(0,0,0,0.7294117647058823)">
                                                    <path
                                                        d="M7.29117 20.8242L2 22L3.17581 16.7088C2.42544 15.3056 2 13.7025 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C10.2975 22 8.6944 21.5746 7.29117 20.8242ZM7.58075 18.711L8.23428 19.0605C9.38248 19.6745 10.6655 20 12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 13.3345 4.32549 14.6175 4.93949 15.7657L5.28896 16.4192L4.63416 19.3658L7.58075 18.711Z">
                                                    </path>
                                                </svg>
                                                <div>
                                                    <h2 class="text-md font-bold text-blue-600 ">
                                                        Subtask Tracking
                                                    </h2>

                                                </div>
                                            </div>

                                        </div>
                                    </div>


                                    {{-- <div
                                    class="h-screen overflow-y-scroll flex flex-col">
                                    <div
                                        class="flex gap-4 px-6 py-4 shadow-md rounded-lg mx-4 mb-4 bg-white border border-gray-200">
                                        <div class="flex-none">
                                            <span
                                                class="relative flex h-10 w-10 shrink-0 overflow-hidden rounded-full">
                                                <span
                                                    class="flex size-full items-center justify-center rounded-full bg-blue-100 font-semibold text-sm">CS</span>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <div
                                                class="flex items-center gap-4">
                                                <div
                                                    class="text-base font-medium text-gray-900 capitalize">
                                                    Noah Price</div>
                                                <div
                                                    class="text-xs text-gray-500">
                                                    July 4, 2025</div>
                                                <div
                                                    class="text-xs text-gray-500">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        width="24"
                                                        height="24"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="w-4 h-4">
                                                        <polyline
                                                            points="20 6 9 17 4 12">
                                                        </polyline>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div
                                                class="mt-2 text-gray-700 font-medium">
                                                Sponte valetudo amiculum
                                                comitatus confido voluptates
                                                perferendis earum vapulus.
                                                Barba ademptio conturbo
                                                thorax vix terreo.
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="flex gap-4 px-6 py-4 shadow-md rounded-lg mx-4 mb-4 bg-white border border-gray-200">
                                        <div class="flex-none">
                                            <span
                                                class="relative flex h-10 w-10 shrink-0 overflow-hidden rounded-full">
                                                <span
                                                    class="flex size-full items-center justify-center rounded-full bg-blue-100 font-semibold text-sm">CS</span>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <div
                                                class="flex items-center gap-4">
                                                <div
                                                    class="text-base font-medium text-gray-900 capitalize">
                                                    Noah Price</div>
                                                <div
                                                    class="text-xs text-gray-500">
                                                    July 4, 2025</div>
                                                <div
                                                    class="text-xs text-gray-500">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        width="24"
                                                        height="24"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="w-4 h-4">
                                                        <polyline
                                                            points="20 6 9 17 4 12">
                                                        </polyline>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div
                                                class="mt-2 text-gray-700 font-medium">
                                                Sponte valetudo amiculum
                                                comitatus confido voluptates
                                                perferendis earum vapulus.
                                                Barba ademptio conturbo
                                                thorax vix terreo.
                                            </div>
                                        </div>
                                    </div>

                                    <div
                                        class="flex gap-4 px-6 py-4 shadow-md rounded-lg mx-4 mb-4 bg-white border border-gray-200">
                                        <div class="flex-none">
                                            <span
                                                class="relative flex h-10 w-10 shrink-0 overflow-hidden rounded-full">
                                                <span
                                                    class="flex size-full items-center justify-center rounded-full bg-blue-100 font-semibold text-sm">CS</span>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <div
                                                class="flex items-center gap-4">
                                                <div
                                                    class="text-base font-medium text-gray-900 capitalize">
                                                    Noah Price</div>
                                                <div
                                                    class="text-xs text-gray-500">
                                                    July 4, 2025</div>
                                                <div
                                                    class="text-xs text-gray-500">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        width="24"
                                                        height="24"
                                                        viewBox="0 0 24 24"
                                                        fill="none"
                                                        stroke="currentColor"
                                                        stroke-width="2"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="w-4 h-4">
                                                        <polyline
                                                            points="20 6 9 17 4 12">
                                                        </polyline>
                                                    </svg>
                                                </div>
                                            </div>
                                            <div
                                                class="mt-2 text-gray-700 font-medium">
                                                Sponte valetudo amiculum
                                                comitatus confido voluptates
                                                perferendis earum vapulus.
                                                Barba ademptio conturbo
                                                thorax vix terreo.
                                            </div>
                                        </div>
                                    </div>
                                </div> --}}

                                    <div id="task-comments1" class="h-[450px] overflow-y-scroll flex flex-col mt-4 pb-20">
                                        <!-- Comment blocks go here -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Project task modal end -->



        <!-- Modal Container -->
        <div id="assignTeamMemberModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 hidden">
            <!-- Modal Content -->
            <div class="bg-white w-full max-w-md rounded-xl shadow-2xl p-6 relative">
                <h2 class="text-2xl font-semibold text-gray-800 mb-4 border-b pb-2">Forward Task</h2>

                <!-- Team Members List -->
                <div id="team-member-list" class="space-y-3 max-h-64 overflow-y-auto">
                    <!-- Dynamically loaded -->
                </div>

                <!-- Close Button -->
                <button onclick="closeAssignModal()"
                    class="absolute top-3 right-4 text-gray-400 hover:text-gray-800 text-2xl">
                    &times;
                </button>
            </div>
        </div>

        <div id="toast"
            class="fixed bottom-6 right-6 bg-emerald-500 text-white px-4 py-2 rounded shadow-lg hidden z-50">
            User assigned successfully!
        </div>

        <!-- Modal Container -->

        <!-- Reject Task Modal -->
        <div id="rejectTaskModal" class="fixed inset-0 z-[99999] flex items-center justify-center bg-black/50  hidden">
            <div class="bg-white p-6 rounded-lg shadow-lg w-full max-w-md">
                <h2 class="text-lg font-semibold mb-2">Reject Task</h2>
                <form id="rejectTaskForm">
                    <input type="hidden" name="task_id" id="rejectTaskId">
                    <label class="block text-sm mb-1">Reason for rejection:</label>
                    <textarea name="reason" id="rejectionReason" rows="4" class="w-full p-2 border rounded" required></textarea>
                    <div class="flex justify-end mt-4 space-x-2">
                        <button type="button" onclick="closeRejectModal()"
                            class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded">Reject</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- Reject Task Modal end -->


        {{-- overdue task handling --}}


        <!-- Overdue Request Modal -->
        <div id="overdueRequestModal"
            class="fixed inset-0 z-50 hidden bg-gray-900/50 bg-opacity-50 flex items-center justify-center">
            <div class="bg-white rounded-lg p-6 w-full max-w-lg relative">
                <button class="absolute top-2 right-2 text-gray-600 hover:text-gray-900"
                    onclick="closeOverdueModal()">✕</button>
                <h2 class="text-xl font-bold mb-4">Request Task Extension</h2>
                <form id="overdueRequestForm">
                    @csrf
                    <input type="hidden" name="task_id" id="task_id">
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Reason for Extension</label>
                        <textarea name="overdue_reason" rows="4" class="w-full border px-3 py-2 rounded" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium mb-1">Requested New End Date</label>
                        <input type="date" name="requested_extended_date" class="w-full border px-3 py-2 rounded"
                            required>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Submit
                        Request</button>
                </form>
            </div>
        </div>
        <!-- Overdue Request Modal -->


        {{-- First approval modal --}}

        <div id="firstApprovalModal"
            class="fixed inset-0 bg-gray-900/50  bg-opacity-50 hidden z-50 flex items-center justify-center">
            <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
                <h2 class="text-xl font-bold mb-4">Approve and Forward</h2>
                <form id="firstApprovalForm">
                    @csrf
                    <p>Are you sure you want to approve and forward this request?</p>
                    <div class="mt-4 flex justify-end space-x-2">
                        <button type="button" onclick="closeModal('firstApprovalModal')"
                            class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Approve</button>
                    </div>
                </form>
            </div>
        </div>


        {{-- First approval modal --}}


        {{-- final approval modal --}}

        <div id="finalApprovalModal"
            class="fixed inset-0 bg-gray-900/50  bg-opacity-50 hidden z-50 flex items-center justify-center">
            <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
                <h2 class="text-xl font-bold mb-4">Final Approval</h2>
                <form id="finalApprovalForm">
                    @csrf



                    <label class="block mb-2">New End Date</label>
                    <input type="date" name="final_end_date" id="final_end_date"
                        class="w-full border px-2 py-1 rounded mb-4">

                    <label class="block mb-2">Comments</label>
                    <textarea name="comments" class="w-full border px-2 py-1 rounded mb-4" placeholder="Any comments?"></textarea>

                    <div class="mt-4 flex justify-end space-x-2">
                        <button type="button" onclick="closeModal('finalApprovalModal')"
                            class="px-4 py-2 bg-gray-300 rounded">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded">Final Approve</button>
                    </div>
                </form>
            </div>
        </div>


        {{-- final approval modal --}}

        {{-- overdue task handling --}}



    </main>





    {{-- add new subtask --}}

@section('script')

    <script>
        const currentUserId = {{ auth()->id() }};
        const currentUserRole_Id = {{ auth()->user()->role_id }};
    </script>

    <script>
        $(document).ready(function() {
            $('#createtaskForm').submit(function(e) {
                e.preventDefault(); // Prevent default form submission

                let $submitBtn = $(this).find('button[type="submit"]');
                $submitBtn.prop('disabled', true).text('Submitting...');


                let formData = {
                    project_id: $('#project_id').val(),
                    name: $('#task_name').val(),
                    description: $('#task_des').val(),
                    start_date: $('#start_date').val(),
                    end_date: $('#end_date').val(),
                    department_id: $('#department_id').val(),
                    client_id: $('#clientSelect').val(),
                    assign_to: $('#assign_to').val(),
                    priority: $('#priority').val(),
                    status: $('#status').val(),
                    main_task: $('#main_task_id').val(),
                    estimated_hours: $('#estimated_hours').val(),
                    estimated_minutes: $('#estimated_minutes').val(),

                    is_recurring: $('#is_recurring').val(),

                    recurrence_type: $('#recurrence_type').val(),

                    _token: "{{ csrf_token() }}" // CSRF token for security
                };

                $.ajax({
                    url: "{{ route('store.new.tasks') }}",
                    type: "POST",
                    data: formData,
                    success: function(response) {

                        $submitBtn.prop('disabled', false).text('Add New Task');

                        if (response.success) {





                            let task = response.task;
                            let assignedUser = response.assigned_user;
                            let assignBy = response.assign_by_user;
                            let department = response.department;

                            // Conditionally display profile picture
                            let profileImage = assignedUser.profile_picture ?
                                `{{ asset('storage/employees/') }}/${assignedUser.profile_picture}` :
                                `{{ asset('dashboard/assets/img/avatar-9.jpg') }}`;

                            let assignByImage = assignBy.profile_picture ?
                                `{{ asset('storage/employees/') }}/${assignBy.profile_picture}` :
                                `{{ asset('dashboard/assets/img/avatar-9.jpg') }}`;



                            let hours = Math.floor(task.estimate_time / 60);
                            let minutes = task.estimate_time % 60;



                            const start_date = dayjs(task.start_date).format('DD MMM, YYYY');
                            const end_date = dayjs(task.end_date).format('DD MMM, YYYY');
                            // Add new row to table dynamically
                            let newRow = `
                           <tr data-task-id="${task.id}" class="hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200">

                             <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky left-0 bg-blue-100 shadow-[-4px_0px_10px_rgba(0,0,0,0.1)] z-20">
                                <a href="javascript:void(0)" class="open-modal-tasks flex gap-2 items-center transition h-18 justify-start"  data-task-id="${task.id}">
                                     <h3 class="capitalize font-semibold">${task.name}</h3>
                                 </a>
                             </td>

                             <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">

                            <h3 class="capitalize font-semibold ">${department.name}</h3>

                             </td>
                             <td class="p-3 border border-dashed border-gray-200">
                                 <div class="rounded-full w-32 border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2
                           text-blue-500 bg-blue-500/30
                        capitalize">${task.status}</div>
                             </td>

                            <td class="p-3 text-md text-gray-800/70 border border-dashed border-gray-200 font-bold whitespace-nowrap">

                            0h 0m

                            </td>


                            <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2">

                            ${hours}h ${minutes}m

                            </td>

                            <td class="p-3 border border-dashed border-gray-200">
                                 <div class="flex items-center gap-3">
                                     <div id="assign-avatars-${task.id}" class="relative w-max-content  flex -space-x-3 avatarGroup items-center">
                                         <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                                             <img class="aspect-square size-full" src="${assignByImage}">
                                         </span>
                                     </div>
                                 </div>
                             </td>



                             <td class="p-3 border border-dashed border-gray-200">
                                 <div class="flex items-center gap-3">
                                     <div id="assign-avatars-${task.id}" class="relative w-max-content  flex -space-x-3 avatarGroup items-center">
                                         <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                                             <img class="aspect-square size-full" src="${profileImage}">
                                         </span>
                                     </div>
                                 </div>
                             </td>
                             <td class="p-3 border border-dashed border-gray-200">
                                 <div class="flex items-center justify-center rounded-full border text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent text-white ${task.priority === 'High' ? 'bg-red-500' : task.priority === 'Medium' ? 'bg-yellow-500' : 'bg-green-500'}">
                                     ${task.priority}
                                 </div>
                             </td>
                             <td class="p-3 border border-dashed border-gray-200">
                                 <div class="text-md text-gray-800/70  font-bold whitespace-nowrap">
                                     ${start_date}
                                 </div>
                             </td>


                             <td class="p-3 border border-dashed border-gray-200">
                                 <div class="text-md text-gray-800/70  font-bold whitespace-nowrap">
                                     ${end_date}
                                 </div>
                             </td>`;


                            let newRowFull = newRow + `
                           <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky right-0 bg-blue-100">
                                 <div class="flex justify-center items-center gap-4">
                                     <button class="text-blue-500 hover:text-blue-700 p-2 rounded-md border border-blue-500 editTaskBtn" data-task-id="${task.id}">

                                         <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            class="h-4 w-4 fill-blue-500"
                                            fill="rgba(0,0,0,0.7294117647058823)">
                                            <path
                                                d="M6.41421 15.89L16.5563 5.74785L15.1421 4.33363L5 14.4758V15.89H6.41421ZM7.24264 17.89H3V13.6473L14.435 2.21231C14.8256 1.82179 15.4587 1.82179 15.8492 2.21231L18.6777 5.04074C19.0682 5.43126 19.0682 6.06443 18.6777 6.45495L7.24264 17.89ZM3 19.89H21V21.89H3V19.89Z">
                                            </path>
                                        </svg>

                                    </button>

                                    <button data-task-id="${task.id}"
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
                         </tr>`;


                            //  let newRowWithoutActions = newRow + `</tr>`;



                            let inProcessActionTd = `
                        <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky right-0 bg-blue-100">
                            <div class="flex justify-center items-center gap-4">
                                <div x-data="{ open: false }" class="relative inline-block text-left">
                                    <button @click="open = !open" class="p-2 text-gray-600 hover:text-gray-800 focus:outline-none">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div x-show="open" @click.away="open = false"
                                        x-transition
                                        class="absolute right-0 mt-2 w-64 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                                        <div class="py-1">
                                            ${currentUserRole_Id == 4 ? `
                                                    <button
                                                        class="w-full text-left px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 assign-btn"
                                                        data-task-id="${task.id}">
                                                        <i class="fas fa-user-plus mr-2"></i> Assign to Team Member
                                                    </button>` : ''}

                                            ${(dayjs().isAfter(dayjs(task.end_date)) && !task.has_pending_overdue_request) ? `
                                                    <button
                                                        class="w-full text-left px-4 py-2 text-sm text-yellow-600 hover:bg-yellow-50"
                                                        onclick="openOverdueModal(${task.id})">
                                                        <i class="fas fa-clock mr-2"></i> Request Deadline Extension
                                                    </button>` : ''}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    `;

                            let newRowWithoutActions = newRow + inProcessActionTd + `</tr>`;



                            $('#taskTableBody').prepend(newRowFull);

                            $('#assign_by_table').prepend(newRowFull);

                            $('#ongoing_taskTableBody').prepend(newRowFull);


                            if (assignedUser.id == currentUserId) {
                                $('#inprocess-task-tbody').prepend(newRowWithoutActions);
                            }

                            // Reset form after submission
                            $('#createtaskForm')[0].reset();



                            // Show success toast
                            $('#toast-success').removeClass('hidden');

                            // Hide success toast after 5 seconds
                            setTimeout(function() {
                                $('#toast-success').addClass('hidden');
                            }, 5000);

                            // Hide the modal
                            $('#modalTaskAdd').addClass('hidden');
                        } else {
                            // Show error toast with message
                            $('#toast-message').text(response.message || 'An error occurred!');
                            $('#toast-danger').fadeIn();

                            // Hide error toast after 5 seconds
                            setTimeout(function() {
                                $('#toast-danger').fadeOut();
                            }, 5000);
                        }
                    },
                    error: function(xhr) {
                        // Handle server errors
                        let errorMessage = 'Something went wrong!';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        }
                        $('#toast-message').text(errorMessage);
                        $('#toast-danger').fadeIn();

                        setTimeout(function() {
                            $('#toast-danger').fadeOut();
                        }, 5000);
                    }
                });
            });
        });
    </script>

    {{-- add new subtask  end --}}




    {{-- task_sidebar --}}

    <script>
        function formatTime(minutes) {
            const hrs = Math.floor(minutes / 60);
            const mins = minutes % 60;

            let timeStr = '';
            if (hrs > 0) {
                timeStr += `${hrs} hr${hrs > 1 ? 's' : ''} `;
            }
            if (mins > 0) {
                timeStr += `${mins} minute${mins > 1 ? 's' : ''}`;
            }

            return timeStr.trim() || '0 minutes';
        }


        const CURRENT_USER_ID = {{ auth()->user()->id }};


        document.addEventListener("DOMContentLoaded", function() {
            const modalTasks = document.getElementById("projectModalTasks");
            const overlayTasks = document.getElementById("modalOverlayTasks");
            const closeModalTasks = document.getElementById("closeModalTasks");

            // Use event delegation on document for dynamically added elements
            document.addEventListener("click", function(event) {
                const target = event.target.closest(".open-modal-tasks");
                if (target) {
                    event.preventDefault();

                    const taskId = target.getAttribute("data-task-id");

                    modalTasks.classList.remove("translate-x-full");
                    overlayTasks.classList.remove("hidden"); // Show overlay

                    // Fetch task + project data via AJAX
                    fetch(`/get-task-details/${taskId}`)
                        .then((res) => res.json())
                        .then((data) => {

                            // Fill in modal fields
                            document.getElementById("modal-task-title1").textContent = data.task.name;
                            document.getElementById("modal-task-desc1").textContent = data.task.desc;
                            document.getElementById("modal-task-status1").textContent = data.task
                                .status;
                            document.getElementById("modal-task-priority1").textContent = data.task
                                .priority;
                            document.getElementById("modal-task-start-date1").textContent = data.task
                                .start_date;
                            // document.getElementById("modal-task-due-date1").textContent = data.task.end_date;

                            if (data.task.end_date) {
                                const dueDate = data.task.end_date.split('T')[0]; // Splits at "T"
                                document.getElementById("modal-task-due-date1").textContent = dueDate;
                            }


                            document.getElementById("modal-task-client-logo").innerHTML = `
                        <img src="{{ asset('storage/clients/${data.task.client.logo}') }}" alt="Client Logo" class="h-24 w-32 mx-auto object-fit rounded-2xl" />
                    `;




                            // statusContainer.innerHTML = statusHTML;

                            document.getElementById("modal-task-id1").value = data.task.id;

                            const assigneesContainer = document.getElementById(
                                "task-assignees-individual");
                            assigneesContainer.innerHTML = ''; // Clear old

                            const assignees = data.assigned_members;

                            const isAssigned = assignees.some(member => Number(member.id) === Number(
                                CURRENT_USER_ID));
                            const commentSection = document.getElementById("subtask-comment-section");

                            if (isAssigned) {
                                commentSection.classList.remove("hidden");
                            } else {
                                commentSection.classList.add("hidden");
                            }

                            const maxVisible = 3;

                            assignees.slice(0, maxVisible).forEach(member => {
                                const span = document.createElement('span');
                                span.className =
                                    "relative flex shrink-0 overflow-hidden rounded-full h-10 w-10 ring-1 ring-emerald-500";
                                span.innerHTML =
                                    `<img class="aspect-square size-full" src="${member.avatar}" title="${member.name}" />`;
                                assigneesContainer.appendChild(span);
                            });

                            if (assignees.length > maxVisible) {
                                const remaining = assignees.length - maxVisible;
                                const moreSpan = document.createElement('span');
                                moreSpan.className =
                                    "relative flex shrink-0 overflow-hidden rounded-full ring-1 ring-amber-500 w-10 h-10";
                                moreSpan.innerHTML =
                                    `<span class="flex size-full items-center justify-center rounded-full bg-gray-100 border border-dashed border-gray-500/40 text-xs font-bold text-gray-600">+${remaining}</span>`;
                                assigneesContainer.appendChild(moreSpan);
                            }

                            const commentContainer = document.getElementById("task-comments1");
                            commentContainer.innerHTML = '';

                            if (data.subtasks.length > 0) {
                                data.subtasks.forEach((subtask) => {
                                    const div = document.createElement('div');
                                    div.className =
                                        "subtask-comment-wrapper flex justify-center items-center gap-4 px-3 py-2 shadow shadow-blue-200 rounded-lg mx-4 mb-2 bg-gradient-to-l from-blue-100 to-blue-100 border border-blue-200 ";
                                    div.setAttribute('id', `subtask-comment-${subtask.id}`);

                                    const initials = subtask.user.name.split(' ').map(n => n[0])
                                        .join('').substring(0, 2).toUpperCase();

                                    const statusClass = subtask.status === "Completed" ?
                                        "bg-green-500 text-white" : "bg-blue-400 text-white";

                                    div.innerHTML = `
                            <div class="flex-none">
                                <span class="relative flex h-10 w-10 shrink-0 overflow-hidden rounded-full">
                                    ${subtask.user.avatar ?
                                        `<img class="aspect-square size-full" src="${subtask.user.avatar}" alt="${subtask.user.name}" />` :
                                        `<span class="flex size-full items-center justify-center rounded-full bg-blue-100 font-semibold text-sm">${initials}</span>`}
                                </span>
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center gap-4">
                                    <div class="text-md font-bold text-blue-500 capitalize">${subtask.user.name}</div>
                                    <div class="text-xs font-bold text-blue-500">${subtask.created_time}</div>
                                    <div class="text-xs">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-blue-500" viewBox="0 0 24 24" fill="currentColor"><path d="M9.9997 15.1709L19.1921 5.97852L20.6063 7.39273L9.9997 17.9993L3.63574 11.6354L5.04996 10.2212L9.9997 15.1709Z"></path></svg>
                                    </div>

                                <div class="flex items-center justify-center rounded-full border px-2.5 py-0.5 text-sm font-semibold
                                transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent
                                ${statusClass} capitalize">${subtask.status}</div>

                                </div>
                                <div class=" text-gray-500 font-medium text-sm">${convertLinks(subtask.comment)}</div>

                                <div class="flex justify-between">
                                <div class="mt-1 text-sm text-gray-500 italic">
                                   Time Spent: ${formatTime(subtask.time_spent)}
                                </div>


                                 <div class="mt-1 text-sm text-gray-500 italic">
                                   <button data-subtaskcomment-id="${subtask.id}"
                                        class="delete-subtaskcomment-btn text-red-500 hover:text-red-700 border p-2 rounded-md border-red-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            class="h-4 w-4 fill-red-500">
                                            <path
                                                d="M17 6H22V8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8H2V6H7V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V6ZM18 8H6V20H18V8ZM9 11H11V17H9V11ZM13 11H15V17H13V11ZM9 4V6H15V4H9Z">
                                            </path>
                                        </svg>
                                    </button>
                                 </div>
                                </div>


                            </div>
                        `;

                                    commentContainer.appendChild(div);
                                });
                            } else {
                                commentContainer.innerHTML =
                                    `<p class="text-gray-500 text-center italic mt-4">No subtasks/comments available.</p>`;
                            }
                        })
                        .catch((err) => {
                            console.error(err);
                            // alert("Failed to load task/project data.");
                        });
                }
            });

            // Close modal when clicking the button
            closeModalTasks.addEventListener("click", function() {
                modalTasks.classList.add("translate-x-full");
                overlayTasks.classList.add("hidden"); // Hide overlay
            });

            // Close modal when clicking on the overlay
            overlayTasks.addEventListener("click", function() {
                modalTasks.classList.add("translate-x-full");
                overlayTasks.classList.add("hidden"); // Hide overlay
            });
        });
    </script>

    {{-- task_sidebar --}}





    {{-- add subtask comment real time --}}


    <script>
        document.getElementById('subtask-comment-form1').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);

            fetch('{{ route('subtask.comment.store') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute(
                            'content')
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        form.reset();

                        // Update comment section
                        const containerComment = document.getElementById('task-comments1');
                        containerComment.insertAdjacentHTML('afterbegin', renderCommentHTML1(data.comment));

                        const taskId = data.task_id;

                        // ✅ Handle move to under view
                        if (data.move_to_under_view && taskId && data.task_row_html) {
                            const oldRow = document.querySelector(
                                `#inprocess-task-tbody tr[data-task-id="${taskId}"]`);
                            if (oldRow) oldRow.remove();

                            const underViewTbody = document.getElementById('under-view-tasks-tbl');
                            // Remove existing row in under-view table if already exists (prevent duplicate)
                            const existingUnderView = underViewTbody.querySelector(
                                `tr[data-task-id="${taskId}"]`);
                            if (existingUnderView) existingUnderView.remove();
                            underViewTbody.insertAdjacentHTML('afterbegin', data.task_row_html);
                        }

                        // ✅ Handle pending approval row
                        if (data.pending_approval_row_html) {
                            const pendingTbody = document.getElementById('pending_taskTableBody');
                            // Remove if it already exists
                            const existingPending = pendingTbody.querySelector(`tr[data-task-id="${taskId}"]`);
                            if (existingPending) existingPending.remove();
                            pendingTbody.insertAdjacentHTML('afterbegin', data.pending_approval_row_html);
                        }

                    } else {
                        alert('Failed to add comment.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Something went wrong while adding the comment.');
                });
        });

        function renderCommentHTML1(comment) {
            const statusClass = comment.status === "Completed" ? "bg-green-500 text-white" : "bg-blue-400 text-white";

            return `
        <div class="flex gap-4 px-6 py-4 shadow-md rounded-lg mx-4 mb-4 bg-white border border-gray-200">
            <div class="flex-none">
                <span class="relative flex h-10 w-10 shrink-0 overflow-hidden rounded-full">
                    <span class="flex size-full items-center justify-center rounded-full bg-blue-100 font-semibold text-sm">
                        ${comment.user_initials}
                    </span>
                </span>
            </div>
            <div class="flex-1">
                <div class="flex items-center gap-4">
                    <div class="text-base font-medium text-gray-900 capitalize">
                        ${comment.user_name}
                    </div>
                    <div class="text-xs text-gray-500">
                        ${comment.created_time}
                    </div>
                    <div class="text-xs text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round"
                            class="w-4 h-4">
                            <polyline points="20 6 9 17 4 12"></polyline>
                        </svg>
                    </div>

                    <div class="flex items-center justify-center rounded-full border px-2.5 py-0.5 text-sm font-semibold
                        transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent
                        ${statusClass} capitalize">${comment.status}</div>
                </div>
                <div class="mt-2 text-gray-700 font-medium">
                    ${convertLinks(comment.text)}
                </div>
            </div>
        </div>`;
        }
    </script>



    {{-- delete subtask at real time --}}

    <script>
        $(document).on('click', '.delete-subtaskcomment-btn', function() {
            const button = $(this);
            const subtaskId = button.data('subtaskcomment-id');

            Swal.fire({
                title: 'Are you sure?',
                text: "This subtask comment will be deleted.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '/subtasks/' + subtaskId,
                        type: 'DELETE',
                        data: {
                            _token: $('meta[name="csrf-token"]').attr('content'),
                        },
                        success: function(response) {
                            // Remove the subtask comment from DOM
                            $(`#subtask-comment-${subtaskId}`).remove();

                            // Optionally update any time display or show message
                            Swal.fire('Deleted!', response.message, 'success');


                        },
                        error: function() {
                            Swal.fire('Error!', 'Unable to delete the comment.', 'error');
                        }
                    });
                }
            });
        });
    </script>

    {{-- delete subtask at real time --}}



    {{-- assign to task to team member --}}


    <script>
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('assign-btn')) {
                const taskId = e.target.dataset.taskId;

                // Load team members
                fetch(`/tasks/${taskId}/team-members`)
                    .then(response => response.json())
                    .then(data => {
                        const listContainer = document.getElementById('team-member-list');
                        listContainer.innerHTML = '';
                        data.forEach(user => {
                            listContainer.innerHTML += `
                            <div class="flex items-center justify-between p-3 border rounded-lg shadow-sm hover:bg-gray-50 transition">
                                <div>
                                    <p class="font-medium text-gray-700">${user.name}</p>
                                    <p class="text-sm text-gray-500">${user.role}</p>
                                </div>
                                <button
                                    class="assign-to-user bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-md text-sm transition"
                                    data-user-id="${user.id}"
                                    data-task-id="${taskId}"
                                >
                                    Assign
                                </button>
                            </div>
                        `;
                        });
                        document.getElementById('assignTeamMemberModal').classList.remove('hidden');
                    });
            }
        });

        function closeAssignModal() {
            document.getElementById('assignTeamMemberModal').classList.add('hidden');
        }

        // Delegate assignment
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('assign-to-user')) {
                const userId = e.target.dataset.userId;
                const taskId = e.target.dataset.taskId;

                fetch(`/tasks/${taskId}/assign`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            assign_to: userId
                        })
                    })
                    .then(res => res.json())
                    .then(data => {

                        // Close the modal
                        closeAssignModal(); // optional

                        // Get avatar container by ID
                        const avatarContainer = document.querySelector(`#assign-avatars-${taskId}`);
                        if (!avatarContainer) {
                            console.error(`Avatar container not found for task ID ${taskId}`);
                            return;
                        }

                        // Create avatar HTML
                        const avatarHTML = `
                    <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                        <img class="aspect-square size-full"
                            src="${data.profile_picture}"
                            alt="${data.name}">
                    </span>
                `;

                        // Append avatar
                        avatarContainer.insertAdjacentHTML('beforeend', avatarHTML);

                        // Optionally: remove assigned user from modal list
                        document.querySelector(`[data-user-id="${data.id}"]`)?.remove();


                    });
            }
        });
    </script>

    {{-- assign to task to team member --}}


    {{-- Task Approval Status --}}
    <script>
        function formatTimeConsumed(minutes) {
            const hours = Math.floor(minutes / 60);
            const mins = minutes % 60;
            return `${hours > 0 ? hours + 'h ' : ''}${mins > 0 ? mins + 'm' : ''}`.trim();
        }


        function showSuccessToast(message = 'Action completed successfully!') {
            const toast = document.getElementById('toast-success');
            toast.querySelector('.text-sm').innerText = message;
            toast.classList.remove('hidden');
            toast.classList.add('flex');

            setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
            }, 3000); // Hide after 3 seconds
        }



        $(document).on('click', '.approveTaskBtn', function() {
            const taskId = $(this).data('task-id');

            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you really want to approve this task?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#10b981', // emerald
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, approve it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.post(`/tasks/${taskId}/approve`, {
                        _token: '{{ csrf_token() }}'
                    }, function(response) {
                        showSuccessToast(response.message || 'Task approved successfully!');

                        let task = response.task;

                        let assignAvatars = '';
                        if (task.task_assignments && task.task_assignments.length > 0) {
                            task.task_assignments.forEach(assignment => {
                                let user = assignment.assign_to;
                                let profileImage = user?.profile_picture ?
                                    `{{ asset('storage/employees') }}/${user.profile_picture}` :
                                    `{{ asset('dashboard/assets/img/avatar-9.jpg') }}`;

                                assignAvatars += `
                            <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                                <img class="aspect-square size-full" src="${profileImage}">
                            </span>
                        `;
                            });
                        } else {
                            assignAvatars = `
                        <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-gray-400">
                            <img class="aspect-square size-full" src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}">
                        </span>
                    `;
                        }

                        let assignByAvatars = '';
                        if (task.task_assignments && task.task_assignments.length > 0) {
                            task.task_assignments.forEach(assignment => {
                                let user1 = assignment.assign_by;
                                let assignProfileImage = user1?.profile_picture ?
                                    `{{ asset('storage/employees') }}/${user1.profile_picture}` :
                                    `{{ asset('dashboard/assets/img/avatar-9.jpg') }}`;

                                assignByAvatars += `
                            <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                                <img class="aspect-square size-full" src="${assignProfileImage}">
                            </span>
                        `;
                            });
                        } else {
                            assignByAvatars = `
                        <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-gray-400">
                            <img class="aspect-square size-full" src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}">
                        </span>
                    `;
                        }

                        let formattedTime = formatTimeConsumed(task.time_consumed);
                        let estformattedTime = formatTimeConsumed(task.estimate_time);
                        const start_date = dayjs(task.start_date).format('DD MMM, YYYY');
                        const end_date = dayjs(task.end_date).format('DD MMM, YYYY');

                        let newRow_comp = `
                    <tr class="hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200">
                        <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky left-0 bg-blue-100 shadow-[-4px_0px_10px_rgba(0,0,0,0.1)] z-20">
                            <a href="javascript:void(0)" class="open-modal-tasks flex gap-2 items-center transition h-18 justify-start " data-task-id="${task.id}">
                                <h3 class="capitalize font-semibold ">${task.name}</h3>
                            </a>
                        </td>

                        <td class="p-3 text-md font-semibold border border-dashed border-gray-200 text-gray-800 hover:text-blue-500">
                            <h3 class="capitalize font-semibold ">${task.department.name}</h3>
                        </td>

                        <td class="p-3 border border-dashed border-gray-200">
                            <div class="rounded-full w-32 border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 text-green-500 bg-green-500/30 capitalize">${task.status}</div>
                        </td>

                        <td class="p-3 text-md text-gray-800/70 font-bold border border-dashed border-gray-200 whitespace-nowrap">${formattedTime}</td>
                        <td class="p-3 text-md text-gray-800/70 font-bold border border-dashed border-gray-200 whitespace-nowrap">${estformattedTime}</td>

                        <td class="p-3 border border-dashed border-gray-200">
                            <div class="flex items-center gap-3">
                                <div id="assign-avatars-${task.id}" class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                    ${assignByAvatars}
                                </div>
                            </div>
                        </td>

                        <td class="p-3 border border-dashed border-gray-200">
                            <div class="flex items-center gap-3">
                                <div id="assign-avatars-${task.id}" class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                    ${assignAvatars}
                                </div>
                            </div>
                        </td>

                        <td class="p-3 border border-dashed border-gray-200">
                            <div class="flex items-center justify-center rounded-full border text-xs font-semibold border-transparent text-white ${
                                task.priority === 'High' ? 'bg-red-500' : task.priority === 'Medium' ? 'bg-yellow-500' : 'bg-green-500'
                            }">${task.priority}</div>
                        </td>

                        <td class="p-3 border border-dashed border-gray-200">
                            <div class="text-md text-gray-800/70 font-bold whitespace-nowrap">${start_date}</div>
                        </td>

                        <td class="p-3 border border-dashed border-gray-200">
                            <div class="text-md text-gray-800/70 font-bold whitespace-nowrap">${end_date}</div>
                        </td>
                    </tr>
                `;

                        if (task.confirmation_status === 'Confirmed') {



                            $(`#pending_taskTableBody tr, #ongoing_taskTableBody tr, #under-view-tasks-tbl tr`)
                                .each(function() {
                                    const rowTaskId = $(this).find('.open-modal-tasks').data(
                                            'task-id') ||
                                        $(this).data('ongoingtask-id') || $(this).data(
                                            'underviewtask-id');

                                    if (rowTaskId == task.id) {
                                        $(this).remove();
                                    }
                                });

                            $('#completed_taskTableBody').prepend(newRow_comp);



                        } else {
                            $('#pending_taskTableBody tr').each(function() {
                                const rowTaskId = $(this).find('.open-modal-tasks').data(
                                    'task-id');
                                if (rowTaskId == task.id) {
                                    $(this).remove();
                                }
                            });
                        }
                    });
                }
            });
        });
    </script>

    {{-- Task Approval Status end --}}

    {{-- Task Rejected Status --}}
    <script>
        function openRejectModal(taskId) {
            document.getElementById('rejectTaskId').value = taskId;
            document.getElementById('rejectionReason').value = '';
            document.getElementById('rejectTaskModal').classList.remove('hidden');
        }

        function closeRejectModal() {
            document.getElementById('rejectTaskModal').classList.add('hidden');
        }


        // Handle reject form submission
        document.getElementById('rejectTaskForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const taskId = document.getElementById('rejectTaskId').value;
            const reason = document.getElementById('rejectionReason').value;

            $.post(`/tasks/${taskId}/reject`, {
                _token: '{{ csrf_token() }}',
                reason: reason
            }, function(response) {

                closeRejectModal();
                showSuccessToast(response.message || 'Task rejected successfully!');


                let task = response.task;

                let assignAvatars = '';
                if (task.task_assignments && task.task_assignments.length > 0) {
                    task.task_assignments.forEach(assignment => {
                        let user = assignment.assign_to;
                        let profileImage = user?.profile_picture ?
                            `{{ asset('storage/employees') }}/${user.profile_picture}` :
                            `{{ asset('dashboard/assets/img/avatar-9.jpg') }}`;

                        assignAvatars += `
                        <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                            <img class="aspect-square size-full" src="${profileImage}">
                        </span>
                    `;
                    });
                } else {
                    assignAvatars = `
                    <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-gray-400">
                        <img class="aspect-square size-full" src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}">
                    </span>
                `;
                }

                let assignByAvatars = '';
                if (task.task_assignments && task.task_assignments.length > 0) {
                    task.task_assignments.forEach(assignment => {
                        let user = assignment.assign_by;
                        let assignByprofileImage = user?.profile_picture ?
                            `{{ asset('storage/employees') }}/${user.profile_picture}` :
                            `{{ asset('dashboard/assets/img/avatar-9.jpg') }}`;

                        assignByAvatars += `
                        <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                            <img class="aspect-square size-full" src="${assignByprofileImage}">
                        </span>
                    `;



                    });
                } else {
                    assignByAvatars = `
                    <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-gray-400">
                        <img class="aspect-square size-full" src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}">
                    </span>
                `;
                }


                let formattedTime = formatTimeConsumed(task.time_consumed);
                let estimate_timeTime = formatTimeConsumed(task.estimate_time);

                // Format the dates
                const start_date = dayjs(task.start_date).format('DD MMM, YYYY');
                const end_date = dayjs(task.end_date).format('DD MMM, YYYY');


                // Build completed row
                let newRow = `
                <tr data-task-id="${task.id}" class="hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200">
                    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky left-0 bg-blue-100 shadow-[-4px_0px_10px_rgba(0,0,0,0.1)] z-20">
                        <a href="javascript:void(0)" class="open-modal-tasks flex gap-2 items-center transition h-18 justify-start " data-task-id="${task.id}">
                            <h3 class="capitalize font-semibold ">${task.name}</h3>
                        </a>
                    </td>

                    <td class="p-3 text-md font-semibold border border-dashed border-gray-200 text-gray-800 hover:text-blue-500">
                        <h3 class="capitalize font-semibold ">${task.department.name}</h3>
                    </td>

                    <td class="p-3 border border-dashed border-gray-200">
                        <div class="rounded-full border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent text-red-500 bg-red-500/30 hover:text-red-500 capitalize">Rejected</div>
                    </td>

                    <td class="p-3 border border-dashed border-gray-200 text-md text-gray-800/70 font-bold whitespace-nowrap">
                       ${formattedTime}
                    </td>

                    <td class="p-3 border border-dashed border-gray-200 text-md text-gray-800/70 font-bold whitespace-nowrap">
                       ${estimate_timeTime}
                    </td>

                    <td class="p-3 border border-dashed border-gray-200">
                        <div class="flex items-center gap-3">
                           <div id="assign-avatars-${task.id}" class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                ${assignByAvatars}
                            </div>
                        </div>
                    </td>


                      <td class="p-3 border border-dashed border-gray-200">
                        <div class="flex items-center gap-3">
                           <div id="assign-avatars-${task.id}" class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                ${assignAvatars}
                            </div>
                        </div>
                    </td>

                    <td class="p-3 border border-dashed border-gray-200">
                        <div class="flex items-center justify-center rounded-full border text-xs font-semibold border-transparent text-white ${
                            task.priority === 'High' ? 'bg-red-500' : task.priority === 'Medium' ? 'bg-yellow-500' : 'bg-green-500'
                        }">${task.priority}</div>
                    </td>

                    <td class="p-3 border border-dashed border-gray-200">
                        <div class="text-md text-gray-800/70 font-bold whitespace-nowrap">${start_date}</div>
                    </td>

                    <td class="p-3 border border-dashed border-gray-200">
                        <div class="text-md text-gray-800/70 font-bold whitespace-nowrap">${end_date}</div>
                    </td>

                    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky right-0 bg-blue-100">
                    <div class="flex justify-center items-center gap-4">
                        <button class="text-blue-500 hover:text-blue-700 p-2 rounded-md border border-blue-500 editTaskBtn" data-task-id="${task.id}">

                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            class="h-4 w-4 fill-blue-500"
                            fill="rgba(0,0,0,0.7294117647058823)">
                            <path
                                d="M6.41421 15.89L16.5563 5.74785L15.1421 4.33363L5 14.4758V15.89H6.41421ZM7.24264 17.89H3V13.6473L14.435 2.21231C14.8256 1.82179 15.4587 1.82179 15.8492 2.21231L18.6777 5.04074C19.0682 5.43126 19.0682 6.06443 18.6777 6.45495L7.24264 17.89ZM3 19.89H21V21.89H3V19.89Z">
                            </path>
                        </svg>

                    </button>

                    <button data-task-id="${task.id}"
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
            `;


                // Remove from pending list
                $(`#pending_taskTableBody tr`).each(function() {
                    const rowTaskId = $(this).find('.open-modal-tasks').data('task-id');
                    if (rowTaskId == task.id) {
                        $(this).remove();
                    }
                });


                // Update if exists or prepend if not
                let existingRow = $(`#ongoing_taskTableBody .open-modal-tasks[data-task-id="${task.id}"]`)
                    .closest('tr');

                if (existingRow.length > 0) {
                    existingRow.replaceWith(newRow);
                } else {
                    $('#ongoing_taskTableBody').prepend(newRow);
                }




                const authUserId = {{ auth()->id() }};
                const approverId = task.task_approvals?.[0]?.approver_id;
                const assignToId = task.task_assignments[0]?.assign_to?.id;

                const end_date_format = date => new Date(date).toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });

                if (authUserId == approverId && approverId == assignToId) {


                    const confirmationStatus = task.confirmation_status;
                    const statusColor = confirmationStatus == 'Pending' ?
                        'bg-yellow-500/30 text-yellow-500' :
                        confirmationStatus == 'Rejected' ? 'bg-red-500/30 text-red-500' :
                        'bg-blue-500/30 text-blue-500';

                    let underviewRow = `
                    <tr data-task-id="${task.id}" class="hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200">
                        <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky left-0 bg-blue-100 shadow-[-4px_0px_10px_rgba(0,0,0,0.1)] z-20">
                            <h3 class="capitalize font-semibold">${task.name}</h3>
                        </td>
                        <td class="p-3 border border-dashed border-gray-200">
                            <div class="rounded-full border text-center text-xs font-semibold ${statusColor} capitalize">
                                ${confirmationStatus}
                            </div>
                        </td>
                        <td class="p-3 text-md border border-dashed border-gray-200 text-gray-800/70 font-bold whitespace-nowrap">
                            ${formattedTime}
                        </td>


                       <td class="p-3 text-md border border-dashed border-gray-200 text-gray-800/70 font-bold whitespace-nowrap">
                            ${end_date_format(task.end_date)}

                        </td>

                       <td class="p-3 text-md border border-dashed border-gray-200 text-gray-800/70 font-bold whitespace-nowrap">
                            ${task.rejection_reason}
                        </td>

                        <td class="p-3 border border-dashed border-gray-200">
                            <div class="text-md  text-gray-800/70 font-bold whitespace-nowrap">
                                ${task.user.name}
                            </div>
                        </td>

                       <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky right-0 bg-blue-100">
                            <div class="flex justify-center items-center gap-4">
                                <button
                                    class="text-red-500 hover:text-red-700 p-2 rounded-md border border-red-500 reopen-task-btn"
                                    data-task-id="${task.id}">
                                    Reopen Task
                                </button>
                            </div>
                        </td>


                    </tr>
                `;


                    let existingUnderRow = $(`#under-view-tasks-tbl tr[data-task-id="${task.id}"]`);
                    if (existingUnderRow.length > 0) {
                        existingUnderRow.replaceWith(underviewRow);
                    } else {
                        $('#under-view-tasks-tbl').prepend(underviewRow);
                    }
                }






            });
        });
    </script>

    {{-- Task Rejected Status end --}}


    {{-- reopen under view task btn --}}

    <script>
        // $(document).on('click', '.reopen-task-btn', function () {
        //     const taskId = $(this).data('task-id');

        //     $.ajax({
        //         url: '{{ route('tasks.reopen') }}',
        //         type: 'POST',
        //         data: {
        //             _token: '{{ csrf_token() }}',
        //             task_id: taskId
        //         },
        //         success: function(response) {
        //             // alert(response.message);

        //             const task = response.task;

        //             // Remove from Completed Table
        //             $(`button[data-task-id="${task.id}"]`).closest('tr').remove();

        //             // Calculate hours/minutes
        //             const hours = Math.floor(task.time_consumed / 60);
        //             const minutes = task.time_consumed % 60;


        //             const estimate_time_hours = Math.floor(task.estimate_time / 60);
        //             const estimate_time_minutes = task.estimate_time % 60;

        //             // Priority color
        //             let priorityColor = 'bg-green-500';
        //             if (task.priority === 'High') priorityColor = 'bg-red-500';
        //             else if (task.priority === 'Medium') priorityColor = 'bg-yellow-500';

        //             // Generate avatars
        //             let avatarHTML = '';
        //             task.task_assignments.forEach(assign => {
        //                 avatarHTML += `
    //                     <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
    //                         <img class="aspect-square size-full"
    //                             src="/storage/employees/${assign.assign_to.profile_picture}"
    //                             alt="${assign.assign_to.name}'s Profile Picture">
    //                     </span>
    //                 `;
        //             });




        //             let assignByAvatar = '';
        //             task.task_assignments.forEach(assignBy => {
        //                 assignByAvatar += `
    //                     <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
    //                         <img class="aspect-square size-full"
    //                             src="/storage/employees/${assignBy.assign_by.profile_picture}"
    //                             alt="${assignBy.assign_by.name}'s Profile Picture">
    //                     </span>
    //                 `;
        //             });

        //             // Format dates
        //             const formatDate = date => new Date(date).toLocaleDateString('en-GB', {
        //                 day: '2-digit', month: 'short', year: 'numeric'
        //             });




        //             // Generate new row for In Process Table
        //             const newRow = `
    //                 <tr class="border-t-2 border-gray-500 hover:bg-gray-50 h-18">
    //                     <td class="p-3 text-md font-semibold text-gray-800 hover:text-blue-500">
    //                         <a href="javascript:void(0)" class="open-modal-tasks flex gap-2 items-center transition h-18 justify-start" data-task-id="${task.id}">
    //                             <h3 class="capitalize font-semibold ">${task.name}</h3>
    //                         </a>
    //                     </td>

    //                     <td class="p-3 text-md font-semibold text-gray-800 hover:text-blue-500">
    //                         <h3 class="capitalize font-semibold ">${task.department.name}</h3>
    //                     </td>

    //                     <td class="p-3">
    //                         <div class="rounded-full border text-center text-xs font-semibold text-blue-500 bg-blue-500/30 capitalize">
    //                             ${task.status}
    //                         </div>
    //                     </td>

    //                     <td class="p-3 text-md text-gray-800/70 font-bold whitespace-nowrap">
    //                         ${hours}h ${minutes}m
    //                     </td>


    //                     <td class="p-3 text-md text-gray-800/70 font-bold whitespace-nowrap">
    //                         ${estimate_time_hours}h ${estimate_time_minutes}m
    //                     </td>

    //                      <td class="p-3">
    //                         <div class="flex items-center gap-3">
    //                             <div class="relative w-max-content flex -space-x-3 avatarGroup items-center">
    //                                 ${assignByAvatar}
    //                             </div>
    //                         </div>
    //                     </td>


    //                     <td class="p-3">
    //                         <div class="flex items-center gap-3">
    //                             <div class="relative w-max-content flex -space-x-3 avatarGroup items-center">
    //                                 ${avatarHTML}
    //                             </div>
    //                         </div>
    //                     </td>

    //                     <td class="p-3">
    //                         <div class="flex items-center justify-center rounded-full border text-xs font-semibold text-white ${priorityColor}">
    //                             ${task.priority}
    //                         </div>
    //                     </td>

    //                     <td class="p-3">
    //                         <div class="text-md text-gray-800/70 font-bold whitespace-nowrap">
    //                             ${formatDate(task.start_date)}
    //                         </div>
    //                     </td>

    //                     <td class="p-3">
    //                         <div class="text-md text-gray-800/70 font-bold whitespace-nowrap">
    //                             ${formatDate(task.end_date)}
    //                         </div>
    //                     </td>

    //                     <td class="p-3">
    //                         <div class="flex justify-center items-center gap-4">
    //                             @auth
    //                             @if (auth()->user()->role_id === 4)
    //                             <button class="text-blue-500 hover:text-blue-700 p-2 rounded-md border border-blue-500 assign-btn"
    //                                 data-task-id="${task.id}">
    //                                 <i class="fas fa-user-plus"></i> Assign to Team Member
    //                             </button>
    //                             @endif
    //                             @endauth
    //                         </div>
    //                     </td>
    //                 </tr>
    //             `;

        //             // Append new row
        //             $('#inprocess-task-tbody').append(newRow);

        //             // ✅ Update counts
        //             $('#in-process-count').text(`(${$('#inprocess-task-tbody tr').length})`);
        //             $('#completed-count').text(`(${$('#under-view-tasks-tbl tr').length})`);


        //             // ✅ Show toast message and auto-close after 2 seconds
        //             $('#toast-reopen-message').text(response.message);
        //             $('#toast-reopen-success')
        //                 .removeClass('hidden')
        //                 .addClass('flex')
        //                 .fadeIn('fast');

        //             setTimeout(() => {
        //                 $('#toast-reopen-success')
        //                     .fadeOut('slow', function () {
        //                         $(this).addClass('hidden').removeClass('flex').show();
        //                     });
        //             }, 2000); // 2000ms = 2 seconds


        //         },
        //         error: function() {
        //             alert('Something went wrong. Please try again.');
        //         }
        //     });
        // });



        $(document).on('click', '.reopen-task-btn', function() {
            const taskId = $(this).data('task-id');

            $.ajax({
                url: '{{ route('tasks.reopen') }}',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}',
                    task_id: taskId
                },
                success: function(response) {
                    // alert(response.message);

                    const task = response.task;

                    // Remove from Completed Table
                    $(`button[data-task-id="${task.id}"]`).closest('tr').remove();

                    // Calculate hours/minutes
                    const hours = Math.floor(task.time_consumed / 60);
                    const minutes = task.time_consumed % 60;


                    const estimate_time_hours = Math.floor(task.estimate_time / 60);
                    const estimate_time_minutes = task.estimate_time % 60;

                    // Priority color
                    let priorityColor = 'bg-green-500';
                    if (task.priority === 'High') priorityColor = 'bg-red-500';
                    else if (task.priority === 'Medium') priorityColor = 'bg-yellow-500';

                    // Generate avatars
                    let avatarHTML = '';
                    task.task_assignments.forEach(assign => {
                        avatarHTML += `
                        <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                            <img class="aspect-square size-full"
                                src="/storage/employees/${assign.assign_to.profile_picture}"
                                alt="${assign.assign_to.name}'s Profile Picture">
                        </span>
                    `;
                    });




                    let assignByAvatar = '';
                    task.task_assignments.forEach(assignBy => {
                        assignByAvatar += `
                        <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                            <img class="aspect-square size-full"
                                src="/storage/employees/${assignBy.assign_by.profile_picture}"
                                alt="${assignBy.assign_by.name}'s Profile Picture">
                        </span>
                    `;
                    });

                    // Format dates
                    const formatDate = date => new Date(date).toLocaleDateString('en-GB', {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric'
                    });


                    let lastTd = `
                    <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky right-0 bg-blue-100">
                        <div class="flex justify-center items-center gap-4">
                            <div x-data="{ open: false }" class="relative inline-block text-left">
                                <button @click="open = !open" class="p-2 text-gray-600 hover:text-gray-800 focus:outline-none">
                                    <i class="fas fa-ellipsis-v"></i>
                                </button>

                                <div x-show="open" @click.away="open = false" x-transition
                                    class="absolute right-0 mt-2 w-64 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                                    <div class="py-1">
                `;

                    if (response.auth_user_role_id === 4) {
                        lastTd += `
                        <button
                            class="w-full text-left px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 assign-btn"
                            data-task-id="${task.id}">
                            <i class="fas fa-user-plus mr-2"></i> Assign to Team Member
                        </button>`;
                    }

                    if (task.has_pending_overdue_request === false && new Date(task.end_date) <=
                        new Date()) {
                        lastTd += `
                        <button
                            class="w-full text-left px-4 py-2 text-sm text-yellow-600 hover:bg-yellow-50"
                            onclick="openOverdueModal(${task.id})"
                        >
                            <i class="fas fa-clock mr-2"></i> Request Deadline Extension
                        </button>`;
                    }

                    lastTd += `
                                    </div>
                                </div>
                            </div>
                        </div>
                    </td>
                `;




                    // Generate new row for In Process Table
                    const newRow = `
                    <tr data-task-id="${task.id}" class="hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200">
                        <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky left-0 bg-blue-100 shadow-[-4px_0px_10px_rgba(0,0,0,0.1)] z-20">
                            <a href="javascript:void(0)" class="open-modal-tasks flex gap-2 items-center transition h-18 justify-start " data-task-id="${task.id}">
                                <h3 class="capitalize font-semibold ">${task.name}</h3>
                            </a>
                        </td>

                        <td class="p-3 text-md border border-dashed border-gray-200 font-semibold text-gray-800 hover:text-blue-500">
                            <h3 class="capitalize font-semibold ">${task.department.name}</h3>
                        </td>

                        <td class="p-3">
                            <div class="rounded-full border border-dashed border-gray-200 w-32 border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 text-blue-500 bg-blue-500/30 capitalize">

                                ${task.status}
                            </div>
                        </td>

                        <td class="p-3 text-md border border-dashed border-gray-200 text-gray-800/70 font-bold whitespace-nowrap">
                            ${hours}h ${minutes}m
                        </td>


                        <td class="p-3 text-md border border-dashed border-gray-200 text-gray-800/70 font-bold whitespace-nowrap">
                            ${estimate_time_hours}h ${estimate_time_minutes}m
                        </td>

                         <td class="p-3 border border-dashed border-gray-200">
                            <div class="flex items-center gap-3">
                                <div class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                    ${assignByAvatar}
                                </div>
                            </div>
                        </td>


                        <td class="p-3 border border-dashed border-gray-200">
                            <div class="flex items-center gap-3">
                                <div class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                    ${avatarHTML}
                                </div>
                            </div>
                        </td>

                        <td class="p-3 border border-dashed border-gray-200">
                            <div class="flex items-center justify-center rounded-full border text-xs font-semibold text-white ${priorityColor}">
                                ${task.priority}
                            </div>
                        </td>

                        <td class="p-3 border border-dashed border-gray-200">
                            <div class="text-md text-gray-800/70 font-bold whitespace-nowrap">
                                ${formatDate(task.start_date)}
                            </div>
                        </td>

                        <td class="p-3 border border-dashed border-gray-200">
                            <div class="text-md text-gray-800/70 font-bold whitespace-nowrap">
                                ${formatDate(task.end_date)}
                            </div>
                        </td>


                    ${lastTd}

                    </tr>
                `;

                    // Append new row
                    $('#inprocess-task-tbody').append(newRow);

                    // ✅ Update counts
                    $('#in-process-count').text(`(${$('#inprocess-task-tbody tr').length})`);
                    $('#completed-count').text(`(${$('#under-view-tasks-tbl tr').length})`);


                    showSuccessToast(response.message);



                },
                error: function() {
                    alert('Something went wrong. Please try again.');
                }
            });
        });
    </script>


    {{-- reopen under view task btn end --}}





    {{-- Department wise team lead --}}

    <script>
        document.getElementById('department_id').addEventListener('change', function() {
            let departmentId = this.value;

            if (departmentId) {
                // Send AJAX request to get team leads for the selected department
                fetch(`/get-team-leads?department_id=${departmentId}`)
                    .then(response => response.json())
                    .then(data => {
                        let assignToSelect = document.getElementById('assign_to');

                        // Clear the current options
                        assignToSelect.innerHTML = '<option value="" selected disabled>Assign To</option>';

                        // Add new options
                        data.forEach(user => {
                            let option = document.createElement('option');
                            option.value = user.id;
                            option.textContent = user.name;
                            assignToSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error:', error));
            }
        });
    </script>


    {{-- Department wise team lead --}}





    {{-- show main task dynamically --}}

    <script>
        $('#department_id').on('change', function() {
            var departmentId = $(this).val();

            $('#main_task_id').html('<option value="" selected disabled>Loading...</option>');

            if (departmentId) {
                $.get('/get-main-tasks/' + departmentId, function(data) {
                    let options = '<option value="" selected disabled>Select Main Task</option>';
                    $.each(data, function(index, task) {
                        options += '<option value="' + task.id + '">' + task.task_name +
                            '</option>';
                    });
                    $('#main_task_id').html(options);
                }).fail(function() {
                    $('#main_task_id').html('<option value="" selected disabled>No tasks found</option>');
                });
            } else {
                $('#main_task_id').html('<option value="" selected disabled>Select Main Task</option>');
            }
        });
    </script>


    <script>
        document.querySelector("form").addEventListener("submit", function(event) {
            const hours = document.getElementById("estimated_hours").value;
            const minutes = document.getElementById("estimated_minutes").value;

            // Validate hours (0-999)
            if (hours < 0 || hours > 999) {
                alert("Please enter a valid number of hours (0-999).");
                event.preventDefault();
                return;
            }

            // Validate minutes (0-59)
            if (minutes < 0 || minutes > 59) {
                alert("Please enter a valid number of minutes (0-59).");
                event.preventDefault();
                return;
            }
        });
    </script>


    {{-- show main task dynamically end --}}

    {{-- Overdue reason form modal --}}

    <script>
        function openOverdueModal(taskId) {
            document.getElementById('task_id').value = taskId;
            document.getElementById('overdueRequestModal').classList.remove('hidden');
        }

        function closeOverdueModal() {
            document.getElementById('overdueRequestModal').classList.add('hidden');
        }

        // AJAX Submission
        document.getElementById('overdueRequestForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const form = e.target;
            const formData = new FormData(form);
            const taskId = formData.get('task_id');

            fetch(`/tasks/${taskId}/overdue-request`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': formData.get('_token'),
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {


                        const reasonEl = document.getElementById(`reason-text-${taskId}`);
                        if (reasonEl) {
                            reasonEl.textContent = data.data.reason || 'No comment yet';
                        }

                        // Update dropdown content
                        const dropdown = document.getElementById(`dropdown-content-${taskId}`);
                        if (dropdown) {
                            dropdown.innerHTML = `
                    <button class="w-full text-left px-4 py-2 text-sm hover:bg-blue-100 hover:text-yellow-700 transition-colors duration-150 text-yellow-600">
                        Waiting for approval
                    </button>
                `;
                        }

                        closeOverdueModal();



                    } else {
                        alert(data.message || 'Something went wrong');
                    }
                })
                .catch(err => {
                    console.error(err);
                    alert('Error submitting the request.');
                });
        });
    </script>


    {{-- approval script --}}

    <script>
        let currentButton = null;
        let firstApprovalUrl = '';
        let finalApprovalUrl = '';

        function openFirstApprovalModal(url, button) {
            firstApprovalUrl = url;
            currentButton = button;
            document.getElementById('firstApprovalModal').classList.remove('hidden');
        }

        function openFinalApprovalModal(url, date, button) {
            finalApprovalUrl = url;
            currentButton = button;
            document.getElementById('final_end_date').value = date;
            document.getElementById('finalApprovalModal').classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        document.getElementById('firstApprovalForm').addEventListener('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            fetch(firstApprovalUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': formData.get('_token'),
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {

                    closeModal('firstApprovalModal');

                    // ✅ Ensure you are updating the button for the correct task
                    const taskId = data.data.task_id; // Assuming taskId is returned with the response

                    // Find the button associated with this task
                    const button = document.querySelector(`#dropdown-content-${taskId} button`);

                    // If button is found, update its text
                    if (button) {
                        button.outerHTML = `
                        <button class="w-full text-left px-4 py-2 text-sm hover:bg-blue-100 hover:text-blue-700 transition-colors duration-150 text-blue-600">
                            Waiting for final approval
                        </button>
                    `;
                    }

                });
        });

        document.getElementById('finalApprovalForm').addEventListener('submit', function(e) {
            e.preventDefault();
            let formData = new FormData(this);
            fetch(finalApprovalUrl, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': formData.get('_token'),
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {



                        closeModal('finalApprovalModal');

                        const taskId = data.task_id; // Correct key based on your controller response
                        const comment = data.comment;

                        // Update the dropdown button text
                        const button = document.querySelector(`#dropdown-content-${taskId} button`);
                        if (button) {
                            button.outerHTML = `
                            <button class="w-full text-left px-4 py-2 text-sm hover:bg-blue-100 hover:text-blue-700 transition-colors duration-150 text-blue-600">
                                Request Successfully Approved
                            </button>
                        `;
                        }

                        // Find the row with data-task-id = taskId
                        const row = document.querySelector(`#overdue-task-tbody tr[data-task-id="${taskId}"]`);
                        if (row) {

                            const endDateCell = row.querySelectorAll('td')[5];
                            if (endDateCell) {
                                endDateCell.innerHTML =
                                    `<div class="text-md text-gray-800/70 font-bold whitespace-nowrap">${data.new_end_date}</div>`;
                            }


                            // Update the status badge cell (2nd <td>)
                            // Your blade shows the status badge in the 2nd <td>, zero-based index 1
                            const statusCell = row.querySelectorAll('td')[1];
                            if (statusCell) {
                                statusCell.innerHTML = `
                                <div class="rounded-full border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent text-blue-500 bg-blue-200 hover:text-blue-500 capitalize px-2">
                                    In Process
                                </div>
                            `;
                            }

                            // Update the comment cell with id="comment-text-{taskId}"
                            const commentCell = document.getElementById(`comment-text-${taskId}`);
                            if (commentCell) {
                                commentCell.textContent = comment || 'No comment';
                            }
                        }

                    }
                });
        });
    </script>


    {{-- approval script --}}



    {{-- approval js of overdue task --}}



    {{-- Overdue reason form modal --}}


    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>


    {{-- overdue task reopen script --}}

    <script>
        $(document).on('click', '.overduereopen-task-btn', function() {
            let taskId = $(this).data('task-id');

            $.ajax({
                url: '/overduetasks/' + taskId + '/reopen',
                type: 'POST',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    if (response.success) {
                        let task = response.task;

                        // ✅ Fix: Correct selector to remove task from overdue table
                        $('#overdue-task-tbody tr[data-task-id="' + task.id + '"]').remove();

                        let timeConsumedHours = Math.floor(task.time_consumed / 60);
                        let timeConsumedMinutes = task.time_consumed % 60;

                        let esttimeConsumedHours = Math.floor(task.estimate_time / 60);
                        let esttimeConsumedMinutes = task.estimate_time % 60;

                        let assignByavatarsHtml = '';
                        task.taskAssignments.forEach(assignment => {
                            assignByavatarsHtml += `
                            <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                                <img class="aspect-square size-full" src="/storage/employees/${assignment.assignBy.profile_picture}" alt="${assignment.assignBy.name}'s Profile Picture">
                            </span>
                        `;
                        });


                        let avatarsHtml = '';
                        task.taskAssignments.forEach(assignment => {
                            avatarsHtml += `
                            <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                                <img class="aspect-square size-full" src="/storage/employees/${assignment.assignTo.profile_picture}" alt="${assignment.assignTo.name}'s Profile Picture">
                            </span>
                        `;
                        });




                        let priorityClass = 'bg-green-500';
                        if (task.priority === 'High') priorityClass = 'bg-red-500';
                        else if (task.priority === 'Medium') priorityClass = 'bg-yellow-500';

                        let startDateFormatted = new Date(task.start_date).toLocaleDateString('en-GB', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        });
                        let endDateFormatted = new Date(task.end_date).toLocaleDateString('en-GB', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        });

                        let userRoleId = window.currentUserRoleId || 0;
                        let today = new Date();
                        let taskEndDate = new Date(task.end_date);

                        let assignBtnHtml = '';
                        if (userRoleId === 4) {
                            assignBtnHtml = `
                            <button
                                class="w-full text-left px-4 py-2 text-sm text-blue-600 hover:bg-blue-50 assign-btn"
                                data-task-id="${task.id}"
                            >
                                <i class="fas fa-user-plus mr-2"></i> Assign to Team Member
                            </button>
                        `;
                        }

                        let requestExtensionBtnHtml = '';
                        if (today >= taskEndDate && !task.hasPendingOverdueRequest) {
                            requestExtensionBtnHtml = `
                            <button
                                class="w-full text-left px-4 py-2 text-sm text-yellow-600 hover:bg-yellow-50"
                                onclick="openOverdueModal(${task.id})"
                            >
                                <i class="fas fa-clock mr-2"></i> Request Deadline Extension
                            </button>
                        `;
                        }

                        let actionButtons = `
                        <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky right-0 bg-blue-100">
                            <div class="flex justify-center items-center gap-4">
                                <div x-data="{ open: false }" class="relative inline-block text-left">
                                    <button @click="open = !open" class="p-2 text-gray-600 hover:text-gray-800 focus:outline-none">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>

                                    <div x-show="open" @click.away="open = false"
                                        x-transition
                                        class="absolute right-0 mt-2 w-64 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 z-50">
                                        <div class="py-1">
                                            ${assignBtnHtml}
                                            ${requestExtensionBtnHtml}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    `;

                        let newRow = `
                        <tr data-task-id="${task.id}" class="hover:bg-gray-50 h-16 border-2 border-dashed border-gray-200" x-data>
                            <td class="text-md font-semibold text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 sticky left-0 bg-blue-100 shadow-[-4px_0px_10px_rgba(0,0,0,0.1)] z-20">
                                <a href="javascript:void(0)" class="open-modal-tasks flex gap-2 items-center transition h-18 justify-start " data-task-id="${task.id}">
                                    <h3 class="capitalize font-semibold text-[16px]">${task.name}</h3>
                                </a>
                            </td>
                            <td class="text-md font-semibold border border-dashed border-gray-200 text-gray-800 hover:text-blue-500 border border-dashed border-gray-200 px-2 ">
                                <h3 class="capitalize font-semibold text-[16px]">${task.department.name}</h3>
                            </td>
                            <td class="p-3 border border-dashed border-gray-200">
                                <div class=" rounded-full w-32 border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 text-blue-500 bg-blue-500/30 capitalize">
                                    In Process
                                </div>
                            </td>
                            <td class="p-3 border border-dashed border-gray-200 text-md text-gray-800/70 font-bold whitespace-nowrap">
                                ${timeConsumedHours}h ${timeConsumedMinutes}m
                            </td>

                            <td class="p-3 border border-dashed border-gray-200 text-md text-gray-800/70 font-bold whitespace-nowrap">
                                ${esttimeConsumedHours}h ${esttimeConsumedMinutes}m
                            </td>

                             <td class="p-3 border border-dashed border-gray-200">
                                <div class="flex items-center gap-3">
                                    <div id="assign-avatars-${task.id}" class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                        ${assignByavatarsHtml}
                                    </div>
                                </div>
                            </td>

                            <td class="p-3 border border-dashed border-gray-200">
                                <div class="flex items-center gap-3">
                                    <div id="assign-avatars-${task.id}" class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                        ${avatarsHtml}
                                    </div>
                                </div>
                            </td>
                            <td class="p-3 border border-dashed border-gray-200">
                                <div class="flex items-center justify-center rounded-full border text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent
                                text-white ${priorityClass}">
                                    ${task.priority}
                                </div>
                            </td>
                            <td class="p-3 border border-dashed border-gray-200">
                                <div class="text-md text-gray-800/70 font-bold whitespace-nowrap">
                                    ${startDateFormatted}
                                </div>
                            </td>
                            <td class="p-3 border border-dashed border-gray-200">
                                <div class="text-md text-gray-800/70 font-bold whitespace-nowrap">
                                    ${endDateFormatted}
                                </div>
                            </td>
                            ${actionButtons}
                        </tr>
                    `;

                        // ✅ Append to In Process section
                        $('#inprocess-task-tbody').prepend(newRow);

                        // ✅ Reinitialize AlpineJS to make dropdown work
                        if (typeof Alpine !== 'undefined') {
                            Alpine.initTree(document.getElementById('inprocess-task-tbody'));
                        }

                        console.log('Task moved from overdue to in-process:', task.id);

                    } else {
                        alert('Failed to reopen task. Please try again.');
                    }
                },
                error: function() {
                    alert('An error occurred while processing your request.');
                }
            });
        });
    </script>



    {{-- overdue task reopen script end --}}



    {{-- search functionality for all tasks --}}


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('alltasksSearchInput');
            const tableRows = document.querySelectorAll('#taskTableBody tr');

            searchInput.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();

                tableRows.forEach(function(row) {
                    const rowText = row.textContent.toLowerCase();
                    if (rowText.includes(searchTerm)) {
                        row.style.display = '';
                    } else {
                        row.style.display = 'none';
                    }
                });
            });
        });
    </script>

    {{-- search functionality for all tasks --}}

    {{-- edit task modal script --}}




    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const editModal = document.getElementById("modalTaskEdit");

            document.addEventListener("click", function(event) {
                if (event.target.closest(".editTaskBtn")) {
                    const button = event.target.closest(".editTaskBtn");
                    const taskId = button.dataset.taskId;

                    fetch(`/tasks/${taskId}/edit`)
                        .then(res => {
                            if (!res.ok) throw new Error("Network response was not ok");
                            return res.json();
                        })
                        .then(data => {
                            // Populate all form fields and dropdowns (your existing logic)

                            document.getElementById('edit_task_id').value = data.id || '';
                            document.getElementById('edit_task_name').value = data.name || '';
                            document.getElementById('edit_task_des').value = data.desc || '';
                            document.getElementById('edit_end_date').value = formatDateForInput(data
                                .end_date);
                            document.getElementById('edit_start_date').value = data.start_date || '';
                            document.getElementById('edit_status').value = data.status || '';
                            document.getElementById('edit_priority').value = data.priority || '';

                            const clientSelect = document.getElementById('edit_client_id');
                            clientSelect.length = 0;
                            if (data.client) {
                                clientSelect.add(new Option(data.client.name, data.client.id));
                            }
                            data.clients.forEach(client => {
                                if (!data.client || client.id !== data.client.id) {
                                    clientSelect.add(new Option(client.name, client.id));
                                }
                            });

                            const departmentSelect = document.getElementById('edit_department_id');
                            departmentSelect.length = 0;
                            if (data.department) {
                                departmentSelect.add(new Option(data.department.name, data.department
                                    .id));
                            }
                            data.departments.forEach(dept => {
                                if (!data.department || dept.id !== data.department.id) {
                                    departmentSelect.add(new Option(dept.name, dept.id));
                                }
                            });

                            const mainTaskSelect = document.getElementById('edit_main_task_id');
                            mainTaskSelect.length = 0;
                            mainTaskSelect.add(new Option('Select Main Task', '', true, false));
                            if (data.main_task) {
                                const option = new Option(data.main_task.task_name, data.main_task.id);
                                mainTaskSelect.add(option);
                                mainTaskSelect.value = data.main_task.id;
                            } else {
                                mainTaskSelect.value = '';
                            }

                            const assignToSelect = document.getElementById('edit_assign_to');
                            assignToSelect.length = 0;
                            assignToSelect.add(new Option('Assign To', '', true, false));
                            if (Array.isArray(data.assignableUsers)) {
                                data.assignableUsers.forEach(user => {
                                    const option = new Option(user.name, user.id);
                                    assignToSelect.add(option);
                                });
                            }
                            if (data.assignedUser && data.assignedUser.id) {
                                assignToSelect.value = data.assignedUser.id;
                            } else {
                                assignToSelect.value = '';
                            }

                            const totalMinutes = Number(data.estimate_time) || 0;
                            document.getElementById('edit_estimated_hours').value = Math.floor(
                                totalMinutes / 60);
                            document.getElementById('edit_estimated_minutes').value = totalMinutes % 60;

                            // Show modal
                            editModal.classList.remove('hidden', 'opacity-0');
                            editModal.classList.add('flex');
                            setTimeout(() => {
                                editModal.classList.add('opacity-100');
                            }, 10);
                        })
                        .catch(err => {
                            alert("Failed to fetch task data.");
                            console.error(err);
                        });
                }
            });


            // Close modal
            window.closeModalTaskEditF = function() {
                editModal.classList.remove('opacity-100');
                editModal.classList.add('opacity-0');
                setTimeout(() => {
                    editModal.classList.remove('flex');
                    editModal.classList.add('hidden');
                }, 300);
            }

        });

        function formatDateForInput(dateString) {
            if (!dateString) return '';
            const date = new Date(dateString);
            if (isNaN(date)) return '';
            return date.toISOString().split('T')[0]; // 'YYYY-MM-DD'
        }



        $(document).ready(function() {
            $('#editTaskForm').on('submit', function(e) {
                e.preventDefault();

                let formData = new FormData(this);
                let taskId = $('#edit_task_id').val();

                // Append CSRF token manually
                formData.append('_token', $('meta[name="csrf-token"]').attr('content'));

                $.ajax({
                    url: `/tasks/${taskId}/update`,
                    method: 'POST',
                    data: formData,
                    contentType: false,
                    processData: false,
                    success: function(response) {
                        console.log(response);
                        closeModalTaskEditF();
                        updateTaskRow(response.task);

                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                        alert("Failed to update task.");
                    }
                });
            });
        });



        function updateTaskRow(task) {

            let row = $(`[data-task-id="${task.id}"]`).closest('tr');

            row.find('h3:first').text(task.name); // Task name
            row.find('td:nth-child(2) h3').text(task.department.name); // Department

            // Status
            let statusCell = row.find('td:nth-child(3)');
            statusCell.empty();
            let statusClass = task.status === 'Completed' ? 'text-green-500 bg-green-200' :
                task.status === 'Under View' ? 'text-orange-500 bg-orange-200' :
                'text-blue-500 bg-blue-500/30';
            statusCell.append(
                `<div class="rounded-full text-center text-xs font-semibold p-1 capitalize ${statusClass}">${task.status}</div>`
            );

            // Time Consumed (optional)
            if (task.time_consumed !== undefined) {
                let hours = Math.floor(task.time_consumed / 60);
                let minutes = task.time_consumed % 60;
                row.find('td:nth-child(4)').text(`${hours}h ${minutes}m`);
            }

            // Time Consumed (optional)
            if (task.estimate_time !== undefined) {
                let hours1 = Math.floor(task.estimate_time / 60);
                let minutes1 = task.estimate_time % 60;
                row.find('td:nth-child(5)').text(`${hours1}h ${minutes1}m`);
            }

            // Assigned Avatars
            let assignByavatarCell = row.find('td:nth-child(6) .avatarGroup');
            assignByavatarCell.empty();
            task.task_assignments.forEach(assignment => {
                let imgSrcassign = assignment.assign_by?.profile_picture ?
                    `/storage/employees/${assignment.assign_by.profile_picture}` :
                    `/dashboard/assets/img/avatar-9.jpg`;

                assignByavatarCell.append(`
                <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                    <img class="aspect-square size-full" src="${imgSrcassign}" alt="${assignment.assign_by?.name || 'User'}">
                </span>
            `);
            });



            // Assigned Avatars
            let avatarCell = row.find('td:nth-child(7) .avatarGroup');
            avatarCell.empty();
            task.task_assignments.forEach(assignment => {
                let imgSrc = assignment.assign_to?.profile_picture ?
                    `/storage/employees/${assignment.assign_to.profile_picture}` :
                    `/dashboard/assets/img/avatar-9.jpg`;

                avatarCell.append(`
                <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                    <img class="aspect-square size-full" src="${imgSrc}" alt="${assignment.assign_to?.name || 'User'}">
                </span>
            `);
            });


            // Priority
            let priorityClass = task.priority === 'High' ? 'bg-red-500' : task.priority === 'Medium' ? 'bg-yellow-500' :
                'bg-green-500';
            row.find('td:nth-child(8)').html(
                `<div class="rounded-full text-center text-xs font-semibold text-white ${priorityClass}">${task.priority}</div>`
            );

            // Dates
            function formatDate(date) {
                return new Date(date).toLocaleDateString('en-GB', {
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
            }


            row.find('td:nth-child(9)').html(
                `<div class="text-gray-800/70 font-semibold whitespace-nowrap">${formatDate(task.start_date)}</div>`);


            // row.find('td:nth-child(8)').html(`<div class="text-gray-800/70 font-semibold whitespace-nowrap">${formatDate(task.end_date)}</div>`);


            let endDateCell = row.find('td:nth-child(10)');
            endDateCell.empty(); // Clear old content

            let end = dayjs(task.end_date);
            let now = dayjs();

            let overdue = end.isBefore(now);
            let timeDiffText = end.fromNow(true); // e.g., "3 days"

            let label = overdue ?
                `<span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                    ${timeDiffText} ago (Overdue)
                </span>` :
                `<span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                    ${timeDiffText} remaining
                </span>`;

            endDateCell.append(label);




            row.find('td:nth-child(11)').html(`<div class="flex justify-center items-center gap-4">
                    <button class="text-blue-500 hover:text-blue-700 p-2 rounded-md border border-blue-500 editTaskBtn" data-task-id="${task.id}">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                            class="h-4 w-4 fill-blue-500"
                            fill="rgba(0,0,0,0.7294117647058823)">
                            <path
                                d="M6.41421 15.89L16.5563 5.74785L15.1421 4.33363L5 14.4758V15.89H6.41421ZM7.24264 17.89H3V13.6473L14.435 2.21231C14.8256 1.82179 15.4587 1.82179 15.8492 2.21231L18.6777 5.04074C19.0682 5.43126 19.0682 6.06443 18.6777 6.45495L7.24264 17.89ZM3 19.89H21V21.89H3V19.89Z">
                            </path>
                        </svg>
                    </button>

                        <button data-task-id="${task.id}"
                            class="delete-task-btn text-red-500 hover:text-red-700 border p-2 rounded-md border-amber-500">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                class="h-4 w-4 fill-amber-500">
                                <path
                                    d="M17 6H22V8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8H2V6H7V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V6ZM18 8H6V20H18V8ZM9 11H11V17H9V11ZM13 11H15V17H13V11ZM9 4V6H15V4H9Z">
                                </path>
                            </svg>
                        </button>


                </div>


                `);



        }
    </script>







    {{-- edit task modal script end --}}


    {{-- Department wise team lead --}}

    <script>
        document.getElementById('edit_department_id').addEventListener('change', function() {
            let departmentId = this.value;

            if (departmentId) {
                // Send AJAX request to get team leads for the selected department
                fetch(`/get-team-leads?department_id=${departmentId}`)
                    .then(response => response.json())
                    .then(data => {
                        let assignToSelect = document.getElementById('edit_assign_to');

                        // Clear the current options
                        assignToSelect.innerHTML = '<option value="" selected disabled>Assign To</option>';

                        // Add new options
                        data.forEach(user => {
                            let option = document.createElement('option');
                            option.value = user.id;
                            option.textContent = user.name;
                            assignToSelect.appendChild(option);
                        });
                    })
                    .catch(error => console.error('Error:', error));
            }
        });
    </script>


    {{-- Department wise team lead --}}


    {{-- show main task dynamically --}}

    <script>
        $('#edit_department_id').on('change', function() {
            var departmentId = $(this).val();

            $('#edit_main_task_id').html('<option value="" selected disabled>Loading...</option>');

            if (departmentId) {
                $.get('/get-main-tasks/' + departmentId, function(data) {
                    let options = '<option value="" selected disabled>Select Main Task</option>';
                    $.each(data, function(index, task) {
                        options += '<option value="' + task.id + '">' + task.task_name +
                            '</option>';
                    });
                    $('#edit_main_task_id').html(options);
                }).fail(function() {
                    $('#edit_main_task_id').html(
                        '<option value="" selected disabled>No tasks found</option>');
                });
            } else {
                $('#edit_main_task_id').html('<option value="" selected disabled>Select Main Task</option>');
            }
        });
    </script>



    {{-- real time pagination --}}




    <script>
        $(document).ready(function() {
            function loadAllTasks(url = null) {
                const query = $('#alltasksSearchInput').val();
                const fetchUrl = url ?? "{{ route('alltasks.index') }}";

                $.ajax({
                    url: fetchUrl,
                    type: 'GET',
                    data: {
                        search: query
                    },
                    success: function(data) {
                        $('#taskTableBody').html(data.html);
                        $('#alltasksPagination').html(data.pagination);

                    }
                });
            }

            // On typing in search input
            $('#alltasksSearchInput').on('keyup', function() {
                loadAllTasks(); // Load from first page
            });


            $(document).on('click', '#alltasksPagination a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                loadAllTasks(url);
            });


            loadAllTasks();


        });
    </script>




    <script>
        $(document).ready(function() {
            function loadAssignByMeTasks(url = null) {
                const query = $('#tasksassignbymeSearchInput').val();
                const fetchUrl = url ?? "{{ route('assignByMeTasks.index') }}";

                $.ajax({
                    url: fetchUrl,
                    type: 'GET',
                    data: {
                        search: query
                    },
                    success: function(data) {
                        $('#assign_by_table').html(data.html);
                        $('#assignByMePagination').html(data.pagination);

                    }
                });
            }

            // On typing in search input
            $('#tasksassignbymeSearchInput').on('keyup', function() {
                loadAssignByMeTasks(); // Load from first page
            });


            $(document).on('click', '#assignByMePagination a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                loadAssignByMeTasks(url);
            });


            loadAssignByMeTasks();


        });
    </script>



    <script>
        $(document).ready(function() {
            function loadOnGoingTasks(url = null) {
                const query = $('#onGoingTaskSearchInput').val();
                const fetchUrl = url ?? "{{ route('onGoingTasks.index') }}";

                $.ajax({
                    url: fetchUrl,
                    type: 'GET',
                    data: {
                        search: query
                    },
                    success: function(data) {
                        $('#ongoing_taskTableBody').html(data.html);
                        $('#ongoingTaskPagination_new').html(data.pagination);

                    }
                });
            }

            // On typing in search input
            $('#onGoingTaskSearchInput').on('keyup', function() {
                loadOnGoingTasks(); // Load from first page
            });


            $(document).on('click', '#ongoingTaskPagination_new a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                loadOnGoingTasks(url);
            });


            loadOnGoingTasks();


        });
    </script>


    <script>
        $(document).ready(function() {
            function loadCompletedTasks(url = null) {
                const query = $('#completedTasksSearchInput').val();
                const fetchUrl = url ?? "{{ route('completedTasks.index') }}";

                $.ajax({
                    url: fetchUrl,
                    type: 'GET',
                    data: {
                        search: query
                    },
                    success: function(data) {
                        $('#completed_taskTableBody').html(data.html);
                        $('#completedTaskPagination').html(data.pagination);

                    }
                });
            }

            // On typing in search input
            $('#completedTasksSearchInput').on('keyup', function() {
                loadCompletedTasks(); // Load from first page
            });


            $(document).on('click', '#completedTaskPagination a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                loadCompletedTasks(url);
            });


            loadCompletedTasks();


        });
    </script>



    <script>
        $(document).ready(function() {
            function loadOverdueTasks(url = null) {
                const query = $('#overdueSearchInput').val();
                const fetchUrl = url ?? "{{ route('overdueTasks.index') }}";

                $.ajax({
                    url: fetchUrl,
                    type: 'GET',
                    data: {
                        search: query
                    },
                    success: function(data) {
                        $('#overdue-task-tbody').html(data.html);
                        $('#overduetaskPagination').html(data.pagination);

                    }
                });
            }

            // On typing in search input
            $('#overdueSearchInput').on('keyup', function() {
                loadOverdueTasks(); // Load from first page
            });


            $(document).on('click', '#overduetaskPagination a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                loadOverdueTasks(url);
            });


            loadOverdueTasks();


        });
    </script>





    <script>

        $(document).ready(function () {
            function loadPendingApprovalTasks(url = null) {
                const search = $('#pendingTaskApprovalSearchInput').val(); // If search exists
                const fetchUrl = url ?? "{{ route('pendingApprovalTasks.index') }}";

                $.ajax({
                    url: fetchUrl,
                    type: 'GET',
                    data: { search },
                    success: function (data) {
                        $('#pendingApprovalDataContainer').html(data.html);
                    },
                });
            }

            // Handle pagination click
            $(document).on('click', '#pendingapprovalPagination .pagination a', function (e) {
                e.preventDefault();
                const url = $(this).attr('href');
                loadPendingApprovalTasks(url);
            });


            $('#pendingTaskApprovalSearchInput').on('keyup', function () {
                loadPendingApprovalTasks();
            });

            loadPendingApprovalTasks();
        });

    </script>


    <script>

        $(document).ready(function () {
            function loadUnderViewTasks(url = null) {
                const search = $('#underViewSearchInput').val(); // If search exists
                const fetchUrl = url ?? "{{ route('underviewTasks.index') }}";

                $.ajax({
                    url: fetchUrl,
                    type: 'GET',
                    data: { search },
                    success: function (data) {
                        $('#underViewTaskDataContainer').html(data.html);
                    },
                });
            }

            // Handle pagination click
            $(document).on('click', '#underviewTaskPagination .pagination a', function (e) {
                e.preventDefault();
                const url = $(this).attr('href');
                loadUnderViewTasks(url);
            });


            $('#underViewSearchInput').on('keyup', function () {
                loadUnderViewTasks();
            });

            loadUnderViewTasks();
        });

    </script>



    <script>
        $(document).ready(function() {
            function loadinProcessTasks(url = null) {
                const query = $('#inProcessTasksSearchInput').val();
                const fetchUrl = url ?? "{{ route('inProcessTasks.index') }}";

                $.ajax({
                    url: fetchUrl,
                    type: 'GET',
                    data: {
                        search: query
                    },
                    success: function(data) {
                        $('#inprocess-task-tbody').html(data.html);
                        $('#assignTasksToMePagination').html(data.pagination);
                    }
                });
            }

            // On typing in search input
            $('#inProcessTasksSearchInput').on('keyup', function() {
                loadinProcessTasks(); // Load from first page
            });


            $(document).on('click', '#assignTasksToMePagination a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                loadinProcessTasks(url);
            });


            loadinProcessTasks();


        });
    </script>

    <script>
        $(document).ready(function() {
            function loadRecursiveTasks(url = null) {
                const query = $('#recursiveTaskSearchInput').val();
                const fetchUrl = url ?? "{{ route('recursiveTasks.index') }}";

                $.ajax({
                    url: fetchUrl,
                    type: 'GET',
                    data: {
                        search: query
                    },
                    success: function(data) {
                        $('#recursive_taskTableBody').html(data.html);
                        $('#recursiveTaskPagination_new').html(data.pagination);
                    }
                });
            }

            // On typing in search input
            $('#recursiveTaskSearchInput').on('keyup', function() {
                loadRecursiveTasks(); // Load from first page
            });


            $(document).on('click', '#recursiveTaskPagination_new a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                loadRecursiveTasks(url);
            });

            loadRecursiveTasks();

        });
    </script>



    {{-- delete task script  --}}



    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.addEventListener('click', function(e) {
                const button = e.target.closest('.delete-task-btn');
                if (!button) return;

                const taskId = button.dataset.taskId;

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This task will be permanently deleted.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Check for subtasks
                        fetch(`/tasks/${taskId}/check-subtasks`)
                            .then(response => response.json())
                            .then(data => {
                                if (data.hasSubtasks) {
                                    Swal.fire(
                                        'Cannot Delete!',
                                        'Sorry, you can\'t delete this task because there is a subtask associated with it.',
                                        'error'
                                    );
                                } else {
                                    // Proceed to delete
                                    fetch(`/tasks/${taskId}`, {
                                            method: 'DELETE',
                                            headers: {
                                                'X-CSRF-TOKEN': document.querySelector(
                                                        'meta[name="csrf-token"]')
                                                    .getAttribute('content'),
                                                'Content-Type': 'application/json'
                                            }
                                        })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.success) {
                                                Swal.fire(
                                                    'Deleted!',
                                                    'Task deleted successfully.',
                                                    'success'
                                                );
                                                button.closest('tr')
                                                    ?.remove(); // remove row
                                            } else {
                                                Swal.fire(
                                                    'Error!',
                                                    data.message ||
                                                    'Failed to delete the task.',
                                                    'error'
                                                );
                                            }
                                        });
                                }
                            });
                    }
                });
            });
        });
    </script>



    {{-- delete task script end --}}



    {{-- task creation recurssion type enable disaled logic --}}

    <script>
        function toggleRecurrenceType() {
            const isRecurring = document.getElementById('is_recurring').value;
            const recurrenceTypeDiv = document.getElementById('recurrence_type_wrapper');

            if (isRecurring === '1') {
                recurrenceTypeDiv.style.display = 'block';
            } else {
                recurrenceTypeDiv.style.display = 'none';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            toggleRecurrenceType(); // initial call
            document.getElementById('is_recurring').addEventListener('change', toggleRecurrenceType);
        });
    </script>


    {{-- task creation recurssion type enable disaled logic --}}



    {{-- tasks recurssion stop --}}



    <script>
    document.addEventListener('DOMContentLoaded', function () {
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('stop-recursion-task-btn')) {
                const button = e.target;
                const taskId = button.getAttribute('data-task-id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you really want to stop the recursion of this task?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, stop it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Send AJAX request
                        fetch(`/stop-task-recursion/${taskId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ task_id: taskId })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Stopped!', data.message, 'success').then(() => {
                                    const row = document.getElementById(`task-row-${taskId}`);
                                    if (row) row.remove();
                                    showSuccessToast(data.message);
                                });
                            } else {
                                Swal.fire('Error', data.message, 'error');
                            }
                        })
                        .catch(() => {
                            Swal.fire('Error', 'Something went wrong!', 'error');
                        });
                    }
                });
            }
        });
    });
</script>




    {{-- tasks recurssion stop --}}



    <script>
        function showSuccessToast(message) {
            const toast = document.createElement('div');
            toast.className =
                'bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded shadow transition-opacity duration-500';
            toast.innerHTML = `
        <div class="flex items-center justify-between">
            <span class="text-sm font-medium">${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-green-700 hover:text-green-900">&times;</button>
        </div>
    `;

            document.getElementById('task-toast-container').appendChild(toast);

            setTimeout(() => {
                toast.classList.add('opacity-0');
                setTimeout(() => toast.remove(), 500); // Wait for fade-out animation
            }, 3000);
        }
    </script>


    {{-- script for table scroll --}}

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.scrollable-table').forEach(wrapper => {
                const container = wrapper.querySelector('.table-container');
                const tableBody = wrapper.querySelector('tbody');
                const leftBtn = wrapper.querySelector('.scroll-left');
                const rightBtn = wrapper.querySelector('.scroll-right');

                const hasContent = tableBody && tableBody.querySelectorAll('tr').length > 0;

                if (!hasContent) {
                    if (leftBtn) leftBtn.style.display = 'none';
                    if (rightBtn) rightBtn.style.display = 'none';
                    return;
                }

                function updateScrollButtons() {
                    const scrollLeft = container.scrollLeft;
                    const maxScrollLeft = container.scrollWidth - container.clientWidth;

                    leftBtn.style.display = scrollLeft > 0 ? 'flex' : 'flex';
                    rightBtn.style.display = scrollLeft < maxScrollLeft ? 'flex' : 'flex';
                }

                function scrollTable(direction) {
                    const scrollAmount = 200;
                    container.scrollBy({
                        left: direction === 'left' ? -scrollAmount : scrollAmount,
                        behavior: 'smooth'
                    });
                }

                leftBtn.addEventListener('click', () => scrollTable('left'));
                rightBtn.addEventListener('click', () => scrollTable('right'));
                container.addEventListener('scroll', updateScrollButtons);

                updateScrollButtons();
            });
        });
    </script>

    @if(auth()->user()->role_id == 1)
    <script>
        function openExportModal() {
            const modal = document.getElementById('exportModal');
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.classList.remove('opacity-0');
                modal.querySelector('div').classList.remove('scale-95');
            }, 10);
        }

        function closeExportModal() {
            const modal = document.getElementById('exportModal');
            modal.classList.add('opacity-0');
            modal.querySelector('div').classList.add('scale-95');
            setTimeout(() => modal.classList.add('hidden'), 300);
        }

        document.getElementById('exportModal').addEventListener('click', function(e) {
            if (e.target === this) closeExportModal();
        });
    </script>
    @endif


@endsection

@endsection
