@extends('dashboard.layouts.app')
@section('title','Projects Details')
@section('content')

<main class=" md:pl-24  pt-1 bg-gray-100 mx-auto pb-10">


    <div id="toast-success"
    class="flex items-center w-full fixed z-[99999] right-2 max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow hidden"
    role="alert">
    <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg ">
        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                viewBox="0 0 20 20">
                <path
                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
            </svg>
            <span class="sr-only">Check icon</span>
        </div>
        <div class="ml-3 text-sm font-normal">Task added successfully!</div>
    </div>


    <div id="toast-danger" class="flex items-center fixed z-[99999] right-2 w-full max-w-xs p-4 mb-4 text-red-500 bg-red-300 rounded-lg shadow " role="alert" style="display: none;">
        <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg ">
            <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z" />
            </svg>
            <span class="sr-only">Error icon</span>
        </div>
        <div class="ml-3 text-sm font-normal" id="toast-message"></div>

    </div>



    <div class="flex flex-col bg-[#f3f4f6]">
        <!-- Main Content -->
        <div class="flex-grow p-4">
            <!-- Header -->
            <div class="flex justify-between items-center h-14 px-4 rounded-t-md  bg-gradient-to-l from-blue-200 to-blue-600">
                <h2 class="font-bold text-xl text-white ">Project Details</h2>

            </div>
            <div class="bg-white shadow-md shadow-gray-100 px-4 pt-4">
                <div class="flex p-3 flex-col md:flex-row items-start space-y-4 md:space-y-0 md:space-x-4">
                    <div class="flex items-center h-[140px] shadow shadow-gray-200 rounded-lg border-2 border-dashed border-blue-500">
                        <img src="{{ asset('storage/clients/'.$projects->client->logo) }}" alt="Task Image"
                        class="w-full max-w-32 h-auto object-fit ">
                    </div>

                    <div class="flex-grow">
                        <div class="flex justify-between items-center">
                            <h2 class="text-xl font-bold">{{ $projects->project_title }}</h2>
                            <div class="flex items-center space-x-2">
                                <span
                                    class="flex items-center justify-center rounded-full border px-2.5 py-0.5 text-sm font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent text-white bg-orange-500/90 hover:text-white-500 capitalize">High</span>
                                <button
                                    class="flex items-center justify-center rounded-full border px-2.5 py-0.5 text-sm font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent  hover:text-white-500 capitalize bg-cyan-100 text-cyan-700 ">{{ $projects->status }}</button>
                            </div>
                        </div>
                        <p class="text-gray-600 text-sm font-semibold">{{ $projects->desc }}
                        </p>
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            <div class="w-full md:w-[260px]">
                                <div class="group bg-blue-50 rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full md:min-w-[230px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02]">
                                    <div class="flex justify-between items-center h-full">
                                        <div>
                                            <h6 class="text-md font-bold text-gray-700 flex items-center">
                                                Start Date
                                            </h6>
                                            <div class="flex items-center ">
                                                <h4 class="text-blue-600 font-bold text-md">{{ $projects->start_date }}</h4>

                                            </div>
                                        </div>
                                        <div class="bg-blue-100 text-blue-600 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M9 1V3H15V1H17V3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3H7V1H9ZM20 10H4V19H20V10ZM15.0355 11.136L16.4497 12.5503L11.5 17.5L7.96447 13.9645L9.37868 12.5503L11.5 14.6716L15.0355 11.136ZM7 5H4V8H20V5H17V6H15V5H9V6H7V5Z">
                                                </path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="w-full md:w-[260px]">
                                <div class="group bg-red-50 rounded-xl border border-dashed border-gray-300 px-2 py-3 w-full  md:min-w-[230px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02]">
                                    <div class="flex justify-between items-center h-full">
                                        <div>
                                            <h6 class="text-md font-bold text-gray-700 flex items-center">
                                                Due Date
                                            </h6>
                                            <div class="flex items-center ">

                                                <h4 class="text-red-600 font-bold text-md">

                                                @if ($projects->end_date->isPast())
                                                    <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700  rounded-full">
                                                        {{ $projects->end_date->diffForHumans() }} (Overdue)
                                                    </span>
                                                @else
                                                    <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 rounded-full">
                                                        {{ $projects->end_date->diffForHumans() }} remaining
                                                    </span>
                                                @endif


                                                </h4>

                                            </div>
                                        </div>
                                        <div class="bg-red-100 text-red-600 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M17.6177 5.9681L19.0711 4.51472L20.4853 5.92893L19.0319 7.38231C20.2635 8.92199 21 10.875 21 13C21 17.9706 16.9706 22 12 22C7.02944 22 3 17.9706 3 13C3 8.02944 7.02944 4 12 4C14.125 4 16.078 4.73647 17.6177 5.9681ZM12 20C15.866 20 19 16.866 19 13C19 9.13401 15.866 6 12 6C8.13401 6 5 9.13401 5 13C5 16.866 8.13401 20 12 20ZM11 8H13V14H11V8ZM8 1H16V3H8V1Z">
                                                </path>
                                            </svg>


                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="w-full md:w-[260px]">
                                <div class="group bg-green-50 rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full  md:min-w-[230px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02]">
                                    <div class="flex justify-between items-center h-full">
                                        <div>
                                            <h6 class="text-md font-bold text-gray-700 flex items-center">
                                                Total Hours
                                            </h6>
                                            <div class="flex items-center ">
                                                <h4 class="text-green-600 font-bold text-md">{{ $projects->total_time_spent }}</h4>

                                            </div>
                                        </div>
                                        <div class="bg-green-100 text-green-600 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor">
                                                <path d="M17.6177 5.9681L19.0711 4.51472L20.4853 5.92893L19.0319 7.38231C20.2635 8.92199 21 10.875 21 13C21 17.9706 16.9706 22 12 22C7.02944 22 3 17.9706 3 13C3 8.02944 7.02944 4 12 4C14.125 4 16.078 4.73647 17.6177 5.9681ZM12 20C15.866 20 19 16.866 19 13C19 9.13401 15.866 6 12 6C8.13401 6 5 9.13401 5 13C5 16.866 8.13401 20 12 20ZM11 8H13V14H11V8ZM8 1H16V3H8V1Z">
                                                </path>
                                            </svg>


                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div>
                                <div class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                    @php
                                        $displayedUserIds = [];
                                    @endphp

                                    @foreach ($tasks as $task)
                                        @foreach($task->taskAssignments as $assignment)
                                            @php
                                                $user = $assignment->assignTo;
                                            @endphp

                                            @if($user && !in_array($user->id, $displayedUserIds))
                                                @php
                                                    $displayedUserIds[] = $user->id;
                                                @endphp

                                                <span class="relative flex shrink-0 overflow-hidden rounded-full h-[50px] w-[50px] ring-1 ring-emerald-500">
                                                    <img class="aspect-square size-full"
                                                        src="{{ $user->profile_picture
                                                                    ? asset('storage/employees/' . $user->profile_picture)
                                                                    : asset('dashboard/assets/img/avatar-9.jpg') }}"
                                                        alt="{{ $user->name ?? 'Default Avatar' }}">
                                                </span>
                                            @endif
                                        @endforeach
                                    @endforeach


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="bg-white shadow-sm shadow-gray-100 border-t-2 border-gray-100 border-b-2 border-b-gray-200">
                <div class="rounded-lg w-full">
                    <!-- Tabs Navigation -->
                    <div class="flex space-x-6">
                        <button class="tab-button text-md m-0 py-3 w-48 text-blue-500 px-2 font-bold border-t-3 border-blue-500 bg-blue-50" data-tab="overview">Project
                            Analytic</button>
                        <button class="tab-button text-slate-500 py-3 text-md w-48 m-0"
                            data-tab="task">Task</button>
                        <button class="tab-button text-slate-500 py-3 text-md w-48 m-0"
                            data-tab="team">Team</button>
                    </div>
                </div>
            </div>
            <!-- Tab Content -->
            <div class="mt-5 bg-white shadow-md shadow-gray-100 px-4 pt-4">

                <div id="overview" class="tab-content hidden  rounded-sm  bg-white ">
                    <div class="h-20 border-b border-dashed border-gray-400 p-4">
                        <h2 class="text-xl font-bold text-gray-800">Project overview
                        </h2>
                       @php
                            $uniqueUserIds = [];

                            foreach ($tasks as $task) {
                                foreach ($task->taskAssignments as $assignment) {
                                    if ($assignment->assignTo) {
                                        $uniqueUserIds[] = $assignment->assignTo->id;
                                    }
                                }
                            }

                            $uniqueUserCount = count(array_unique($uniqueUserIds));
                        @endphp

                        <p class="text-gray-600">Total {{ $uniqueUserCount }} assigned member{{ $uniqueUserCount > 1 ? 's' : '' }} in this project</p>

                    </div>

                    <div id="chart_project" style="max-width: 1000px; margin: auto;"></div>


                </div>
                <!-- tab content -->
                <div id="task" class="tab-content hidden">
                    <div>
                        <div>
                            <div class="w-full ">
                                <!-- Project Content Sections -->
                                <div id="project1" class="project-content pb-4 rounded-lg ">
                                    <div>
                                        <div
                                            class="h-20 border-b border-dashed border-gray-400 p-4 bg-white flex justify-between items-center">
                                            <div>

                                                <h2 class="text-xl font-bold text-gray-800"> Manage Your Project Tasks
                                                </h2>

                                            </div>

                                            <div class="flex justify-between gap-2">

                                                @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2)

                                                <a href="javascript:void(0)" onclick="openAddNewTaskToProject()"
                                                    class="flex items-center justify-center rounded-sm px-4 py-2.5 bg-blue-500 text-white hover:bg-blue-600 transition">
                                                    <div class="flex justify-center items-center gap-1">
                                                        <span class="w-5 h-5">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                class="fill-white" viewBox="0 0 24 24"
                                                                fill="rgba(0,0,0,0.7294117647058823)">
                                                                <path d="M11 11V5H13V11H19V13H13V19H11V13H5V11H11Z">
                                                                </path>
                                                            </svg>
                                                        </span>
                                                        <p class="text-sm font-bold">Add Task</p>
                                                    </div>
                                                </a>

                                                @endif

                                                 <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md">
                                                        <svg class="h-5 w-5 mr-2 fill-gray-400" viewBox="0 0 24 24" fill="currentColor">
                                                        <path d="...your path here..."></path>
                                                        </svg>
                                                        <input type="text"
                                                                data-project-id="{{ $projects->id }}"
                                                                id="taskProjectsSearchInput"
                                                                placeholder="Search tasks here....."
                                                                class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">

                                                    </div>

                                            </div>
                                            <!-- Modal -->
                                            <div id="add-new-task-to-project"
                                                class="fixed inset-0 bg-black/50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 ease-in-out z-50 ">
                                                <div
                                                    class="bg-white w-full max-w-2xl p-6 rounded-lg shadow-lg transform scale-95 transition-transform duration-300 ease-in-out ">
                                                    <!-- Close Button -->
                                                    <button onclick="closeAddNewTaskToProject()"
                                                        class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 transition">
                                                        ✖
                                                    </button>

                                                    <h2 class="text-xl font-semibold border-b pb-3">Create New Task Under Project</h2>

                                                    <form id="taskForm" class="overflow-y-scroll h-[400px] space-y-3 border border-gray-200/50 bg-white px-6 pb-5 pt-3 rounded-sm shadow-[5px]">

                                                        <input type="hidden" id="project_id" value="{{ $projects->id }}">

                                                        <input type="hidden" id="client_id" value="{{ $projects->client_id  }}">

                                                        <div class="grid md:grid-cols-1 gap-3">
                                                            <div>
                                                                <label for="task_title"
                                                                    class="block mb-2 text-sm font-medium text-gray-900 ">
                                                                    Task Title</label>
                                                                <input type="text" name="name" id="name"
                                                                    class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                                                    placeholder="Enter task title" required="">
                                                            </div>
                                                            <div>
                                                                <label for="description"
                                                                    class="block mb-2 text-sm font-medium text-gray-900 ">
                                                                Task Description</label>
                                                                <textarea name="description" id="description"
                                                                    class="bg-gray-50/70  border border-gray-300 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2   placeholder:text-sm"
                                                                    placeholder="Write task description..." required=""></textarea>
                                                            </div>
                                                        </div>
                                                        <div class="grid md:grid-cols-2 gap-3">
                                                            <div>
                                                                <label for="Started Date"
                                                                    class="block mb-2 text-sm font-medium text-gray-900 ">
                                                                    Started Date</label>
                                                                <input type="date" name="start_date" id="start_date"
                                                                    class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                                                    placeholder="Started Date" required="">
                                                            </div>
                                                            <div>
                                                                <label for="End Date"
                                                                    class="block mb-2 text-sm font-medium text-gray-900 ">
                                                                    End Date</label>
                                                                <input type="date" name="end_date" id="end_date"
                                                                    class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                                                    placeholder="End Date" required="">
                                                            </div>
                                                        </div>
                                                        <div class="grid md:grid-cols-2 gap-3">
                                                            <div>
                                                                <label for="department_id" class="block mb-2 text-sm font-medium text-gray-900 ">Select Department</label>
                                                                <select id="department_id" class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm" required="">
                                                                    <option value="" selected disabled>Select Department</option>
                                                                    @foreach ($departments as $department)
                                                                        <option value="{{ $department->id }}">{{ $department->name }}</option>
                                                                    @endforeach
                                                                </select>
                                                            </div>

                                                            <div>
                                                                <label for="assign_to" class="block mb-2 text-sm font-medium text-gray-900 ">Assign Person</label>
                                                                <select id="assign_to" name="assign_to" class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm" required="">
                                                                    <option value="" selected disabled>Assign Team Lead</option>
                                                                </select>
                                                            </div>
                                                        </div>


                                                        <div class="grid md:grid-cols-2 gap-3 pt-2">

                                                            <div>
                                                                <label for="main_task_id" class="block mb-2 text-sm font-medium text-gray-900">Main Task</label>
                                                                <select id="main_task_id" name="main_task_id" class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm" required>
                                                                    <option value="" selected disabled>Select Main Task</option>
                                                                </select>
                                                            </div>
                              <div>
                                                                <label for="status"
                                                                    class="block mb-2 text-sm font-medium text-gray-900 ">Status</label>
                                                                <select id="status" name="status"
                                                                    class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" required="">

                                                                    <option value="" selected disabled>Select task status</option>

                                                                    <option value="Not Started">Not Started</option>
                                                                    <option value="In Process">In Process</option>
                                                                    {{-- <option value="Completed">Completed</option> --}}
                                                                    <option value="On Hold">On Hold</option>
                                                                    <option value="Overdue">Overdue</option>


                                                                </select>
                                                            </div>



                                                        </div>



                                                        <div class="grid md:grid-cols-2 gap-3">

                                                            <div>
                                                                <label for="priority"
                                                                    class="block mb-2 text-sm font-medium text-gray-900 ">Priority</label>
                                                                <select id="priority" name="priority"
                                                                    class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" required="">

                                                                    <option value="" selected disabled>Select task priority</option>

                                                                    <option value="High">High</option>
                                                                    <option value="Low">Low</option>
                                                                    <option value="Medium">Medium</option>



                                                                </select>
                                                            </div>
                                                            <!-- Estimated Time in Minutes -->
                                                            <div>
                                                                <label for="estimated_minutes"
                                                                    class="block mb-2 text-sm font-medium text-gray-900">
                                                                    Estimated Time
                                                                </label>
                                                                <div class="flex gap-2">
                                                                <input type="number" name="estimated_hours" id="estimated_hours" min="0" max="999" step="1"
                                                                    class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                                                    placeholder="Hours" required>
                                                                <input type="number" name="estimated_minutes" id="estimated_minutes" min="0" max="59" step="1"
                                                                class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                                                placeholder="Minute" required>
                                                                </div>
                                                            </div>

                                                            <!-- Estimated Time in Hours -->
                                                        </div>

                                                        <div class="grid md:grid-cols-2 gap-3">




                                                        </div>

                                                        <div class="flex gap-5 text-center">

                                                            <button type="submit" class="w-full mt-1 md:w-64 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ">Add Task</button>

                                                        </div>


                                                    </form>





                                                </div>
                                            </div>
                                        </div>


                                        <!-- Employee Table -->
                                        <div class="md:p-3 bg-white text-black overflow-x-auto  mt-4">
                                            <table
                                                class="overflow-x-auto w-full text-left border border-gray-800/7 border-collaps "
                                                >
                                                <thead
                                                    class="h-12 text-xs text-gray-700 uppercase bg-gray-50  border-[0.5px] border-gray-800/7">
                                                    <tr
                                                        class="font-medium text-xs text-center text-gray-700 border-[0.5px] border-gray-800/7 h-16">
                                                        <th
                                                            class="border-[0.5px] border-gray-800/7 text-center text-[13px] px-2">
                                                            Task Name
                                                        </th>

                                                        <th
                                                        class="border-[0.5px] border-gray-800/7 text-center text-[13px] px-2">
                                                       Department
                                                        </th>

                                                        <th
                                                            class="border-[0.5px] border-gray-800/7 text-center text-[13px] px-2">
                                                            Status
                                                        </th>

                                                        <th
                                                            class="border-[0.5px] border-gray-800/7 text-center text-[13px] px-2">
                                                            Time Spend
                                                        </th>

                                                        <th
                                                            class="border-[0.5px] border-gray-800/7 text-center text-[13px] px-2">
                                                            Assigned
                                                        </th>
                                                        <th
                                                            class="border-[0.5px] border-gray-800/7 text-center text-[13px] px-2">
                                                            Priority
                                                        </th>
                                                        <th
                                                            class="border-[0.5px] border-gray-800/7 text-center text-[13px] px-2">
                                                            Start Date
                                                        </th>

                                                        <th
                                                        class="border-[0.5px] border-gray-800/7 text-center text-[13px] px-2">
                                                        Due Date
                                                        </th>

                                                        <th
                                                            class="border-[0.5px] border-gray-800/7 text-center text-[13px] px-2">
                                                            Actions
                                                        </th>
                                                    </tr>
                                                </thead>
                                              <tbody id="projecttaskTableBody"
                                                class="text-gray-700 text-sm bg-white border border-gray-600 hover:bg-gray-50 ">

                                                @include('dashboard.projects.partials.all-project-details-task-table', ['tasks' => $tasks])


                                              </tbody>

                                            </table>


                                             <div id="allProjectTaskPagination" class="my-2 mx-2 w-full flex justify-end mt-4 ">

                                                @include('dashboard.projects.partials.all-project-details-task-pagination', ['tasks' => $tasks])


                                              </div>






                                        <!-- Project Task Modal -->
                                        <div class="bg-gray-100 flex items-center justify-center ">
                                            <!-- Overlay -->
                                            <div id="modalOverlayTask"
                                                class="fixed inset-0 bg-slate-500/70 hidden z-40"></div>
                                            <!-- Modal -->
                                            <div id="projectModalTask"
                                                class="fixed top-0 right-0 w-full max-w-6xl h-full bg-white shadow-lg transform translate-x-full transition-transform duration-300 ease-in-out z-50">
                                                <div class=" flex flex-col h-full relative">
                                                    <!-- Close Button (Top-Right) -->
                                                    <button id="closeModalTask"
                                                        class="absolute top-4 right-4 px-3 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                                                        ⛌
                                                    </button>
                                                    <div>
                                                        <div>
                                                            <div>
                                                                <div
                                                                    class="flex flex-col text-center sm:text-left border-gray-200/50 border sm:flex-row justify-between gap-3 space-y-0 border-b border-border px-2 xl:px-6 py-5">
                                                                    <div class="flex items-center gap-2">
                                                                        <div
                                                                            class="text-md font-semibols text-default-600 bg-default-100 py-[2px] px-3 rounded">
                                                                            Task Details</div>
                                                                        <div class="w-fit px-1">
                                                                            <button type="button"
                                                                                role="combobox"
                                                                                aria-controls="radix-:rj9:"
                                                                                aria-expanded="false"
                                                                                aria-autocomplete="none"
                                                                                dir="ltr" data-state="closed"
                                                                                data-placeholder="">
                                                                            </button>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <div class="grid grid-cols-2 ">
                                                                <div
                                                                    class="flex flex-col h-screen overflow-y-scroll mb-10">
                                                                    <div
                                                                        class="border-b border-gray-500/10 px-5 flex justify-start flex-col">
                                                                        <div
                                                                            class="h-full min-h-24 flex justify-start items-center ">
                                                                            <div class="flex flex-col ">
                                                                                <div
                                                                                    class=" items-baseline gap-2">
                                                                                    <h4
                                                                                        class="text-2xl font-semibold" >
                                                                                        Task name :  <span class="text-xl font-semibold" id="modal-task-title"></span>
                                                                                    </h4>
                                                                                    <div>

                                                                                        <p class="font-semibold">Desc: <span class="font-light" id="modal-task-desc"></span></p>
                                                                                    </div>
                                                                                </div>

                                                                            </div>
                                                                        </div>
                                                                    </div>

                                                                    <div class="grid grid-cols-3 gap-3 p-5">

                                                                        <div class="flex flex-col gap-2">
                                                                            <div
                                                                                class="flex justify-start items-center gap-2">
                                                                                <div
                                                                                    class=" bg-blue-500/20 w-7 h-7 flex justify-center items-center rounded-full">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                                        viewBox="0 0 24 24"
                                                                                        class="w-4 h-4 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                                                        <path
                                                                                            d="M19 7H24V9H19V7ZM17 12H24V14H17V12ZM20 17H24V19H20V17ZM2 22C2 17.5817 5.58172 14 10 14C14.4183 14 18 17.5817 18 22H16C16 18.6863 13.3137 16 10 16C6.68629 16 4 18.6863 4 22H2ZM10 13C6.685 13 4 10.315 4 7C4 3.685 6.685 1 10 1C13.315 1 16 3.685 16 7C16 10.315 13.315 13 10 13ZM10 11C12.21 11 14 9.21 14 7C14 4.79 12.21 3 10 3C7.79 3 6 4.79 6 7C6 9.21 7.79 11 10 11Z">
                                                                                        </path>
                                                                                    </svg>
                                                                                </div>
                                                                                <div
                                                                                    class="text-md font-semibold">
                                                                                    Assigned</div>
                                                                            </div>
                                                                            <div>
                                                                                <div
                                                                                    class="flex items-center gap-3">
                                                                                    <div id="task-assignees" class="relative w-max-content flex -space-x-3 avatarGroup items-center"></div>

                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="flex flex-col gap-2">
                                                                            <div
                                                                                class="flex justify-start items-center gap-2">
                                                                                <div
                                                                                    class=" bg-blue-500/20 w-7 h-7 flex justify-center items-center rounded-full">

                                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                                        viewBox="0 0 24 24"
                                                                                        class="w-4 h-4 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                                                        <path
                                                                                            d="M11 5.07089C7.93431 5.5094 5.5094 7.93431 5.07089 11H7V13H5.07089C5.5094 16.0657 7.93431 18.4906 11 18.9291V17H13V18.9291C16.0657 18.4906 18.4906 16.0657 18.9291 13H17V11H18.9291C18.4906 7.93431 16.0657 5.5094 13 5.07089V7H11V5.07089ZM3.05493 11C3.51608 6.82838 6.82838 3.51608 11 3.05493V1H13V3.05493C17.1716 3.51608 20.4839 6.82838 20.9451 11H23V13H20.9451C20.4839 17.1716 17.1716 20.4839 13 20.9451V23H11V20.9451C6.82838 20.4839 3.51608 17.1716 3.05493 13H1V11H3.05493ZM14 12C14 13.1046 13.1046 14 12 14C10.8954 14 10 13.1046 10 12C10 10.8954 10.8954 10 12 10C13.1046 10 14 10.8954 14 12Z">
                                                                                        </path>
                                                                                    </svg>
                                                                                </div>
                                                                                <div
                                                                                    class="text-md font-semibold">
                                                                                    Priority</div>
                                                                            </div>
                                                                            <div>
                                                                                <div
                                                                                    class="flex items-center gap-3">
                                                                                    <h4
                                                                                        class="text-gray-500 font-semibold text-sm" id="modal-task-priority">
                                                                                        High</h4>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                        <div class="flex flex-col gap-2">
                                                                            <div
                                                                                class="flex justify-start items-center gap-2">
                                                                                <div
                                                                                    class=" bg-blue-500/20 w-7 h-7 flex justify-center items-center rounded-full">

                                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                                        viewBox="0 0 24 24"
                                                                                        class="w-4 h-4 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                                                        <path
                                                                                            d="M8 4H21V6H8V4ZM4.5 6.5C3.67157 6.5 3 5.82843 3 5C3 4.17157 3.67157 3.5 4.5 3.5C5.32843 3.5 6 4.17157 6 5C6 5.82843 5.32843 6.5 4.5 6.5ZM4.5 13.5C3.67157 13.5 3 12.8284 3 12C3 11.1716 3.67157 10.5 4.5 10.5C5.32843 10.5 6 11.1716 6 12C6 12.8284 5.32843 13.5 4.5 13.5ZM4.5 20.4C3.67157 20.4 3 19.7284 3 18.9C3 18.0716 3.67157 17.4 4.5 17.4C5.32843 17.4 6 18.0716 6 18.9C6 19.7284 5.32843 20.4 4.5 20.4ZM8 11H21V13H8V11ZM8 18H21V20H8V18Z">
                                                                                        </path>
                                                                                    </svg>
                                                                                </div>
                                                                                <div
                                                                                    class="text-md font-semibold">
                                                                                    Status</div>
                                                                            </div>
                                                                            <div>
                                                                                <div
                                                                                    class="flex items-center gap-3">
                                                                                    <h4
                                                                                        class="text-gray-500 font-semibold text-sm" id="modal-task-status">
                                                                                    </h4>
                                                                                </div>
                                                                            </div>
                                                                        </div>

                                                                    </div>
                                                                    <div
                                                                        class="grid grid-cols-3 gap-3 pb-5 px-5">

                                                                        <div class="flex flex-col gap-2">
                                                                            <div
                                                                                class="flex justify-start items-center gap-2">
                                                                                <div
                                                                                    class=" bg-blue-500/20 w-7 h-7 flex justify-center items-center rounded-full">

                                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                                        viewBox="0 0 24 24"
                                                                                        class="w-4 h-4 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                                                        <path
                                                                                            d="M9 1V3H15V1H17V3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3H7V1H9ZM20 11H4V19H20V11ZM7 5H4V9H20V5H17V7H15V5H9V7H7V5Z">
                                                                                        </path>
                                                                                    </svg>
                                                                                </div>
                                                                                <div
                                                                                    class="text-md font-semibold">
                                                                                Start Date</div>
                                                                            </div>
                                                                            <div>
                                                                                <div
                                                                                    class="text-gray-500 font-semibold text-sm" id="modal-task-start-date">

                                                                                </div>
                                                                            </div>
                                                                        </div>


                                                                        <div class="flex flex-col gap-2">
                                                                            <div
                                                                                class="flex justify-start items-center gap-2">
                                                                                <div
                                                                                    class=" bg-blue-500/20 w-7 h-7 flex justify-center items-center rounded-full">

                                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                                        viewBox="0 0 24 24"
                                                                                        class="w-4 h-4 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                                                        <path
                                                                                            d="M9 1V3H15V1H17V3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3H7V1H9ZM20 11H4V19H20V11ZM7 5H4V9H20V5H17V7H15V5H9V7H7V5Z">
                                                                                        </path>
                                                                                    </svg>
                                                                                </div>
                                                                                <div
                                                                                    class="text-md font-semibold">
                                                                                Due Date</div>
                                                                            </div>
                                                                            <div>
                                                                                <div
                                                                                    class="text-gray-500 font-semibold text-sm" id="modal-task-due-date">

                                                                                </div>
                                                                            </div>
                                                                        </div>



                                                                    </div>
                                                                    <div id="subtask-comment-section-project" class="p-5 pb-30">
                                                                        <div
                                                                            class="flex gap-2 items-center h-14 bg-slate-100/80 border-t border-gray-500/40 px-6">
                                                                            <div
                                                                                class=" flex gap-2 h-14 items-center border-b border-blue-500">
                                                                                <span>
                                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                                        viewBox="0 0 24 24"
                                                                                        fill="rgba(0,0,0,0.7294117647058823)"
                                                                                        class="h-4 w-4">
                                                                                        <path
                                                                                            d="M21 8V20.9932C21 21.5501 20.5552 22 20.0066 22H3.9934C3.44495 22 3 21.556 3 21.0082V2.9918C3 2.45531 3.4487 2 4.00221 2H14.9968L21 8ZM19 9H14V4H5V20H19V9ZM8 7H11V9H8V7ZM8 11H16V13H8V11ZM8 15H16V17H8V15Z">
                                                                                        </path>
                                                                                    </svg>
                                                                                </span>
                                                                                <span
                                                                                    class="text-md font-semibold">
                                                                                    Add new comment for the task
                                                                                </span>
                                                                            </div>
                                                                        </div>
                                                                        <div class="p-5 mb-12">
                                                                            <div>
                                                                                <h3
                                                                                    class="text-sm font-semibold text-gray-700">
                                                                                    Add comment</h3>
                                                                            </div>

                                                                            <div
                                                                                class="border-b border-dashed border-gray-300 cursor-pointer pb-4">
                                                                                <div>

                                                                                <form id="subtask-comment-form">
                                                                                @csrf

                                                                                <input type="hidden" name="task_id" id="modal-task-id">




                                                                                        <div>

                                                                                            <textarea
                                                                                                type="text"
                                                                                                name="subtask_comment"
                                                                                                id="subtask_comment"
                                                                                                class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm
                                                                focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:border-2

                                                                active:border-blue-600 active:ring-blue-600
                                                                block w-full p-2 placeholder:text-sm focus-visible:ring-blue-600 !important"
                                                                                                placeholder="Write comment here..."
                                                                                                required=""> </textarea>
                                                                                        </div>

                                                                                        <div class="grid grid-cols-2 gap-2">

                                                                                            <div
                                                                                            class=" mt-4">
                                                                                            <label
                                                                                                for="time_consume"
                                                                                                class="text-sm font-semibold text-gray-700">Time
                                                                                                Spent*
                                                                                            </label>
                                                                                            <div
                                                                                                class="flex items-center space-x-2 mt-1">
                                                                                                <input
                                                                                                    type="number"
                                                                                                    name="hours"
                                                                                                    id="hours"
                                                                                                    class="flex w-full p-2 bg-white
                                                                                                placeholder-gray-500 border border-gray-300/60 text-gray-900 rounded-sm
                                                                                                focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:border-2 "
                                                                                                    placeholder="Hours"
                                                                                                    min="0"
                                                                                                    step="1"
                                                                                                    name="hours"
                                                                                                    required
                                                                                                    aria-label="Hours">
                                                                                                <!-- <span class="text-gray-600">hrs</span> -->
                                                                                                <input
                                                                                                    type="number"
                                                                                                    name="minutes"
                                                                                                    id="minutes"
                                                                                                    class="flex w-full p-2 bg-white
                                                                                                placeholder-gray-500 border border-gray-300/60 text-gray-900 rounded-sm
                                                                                                focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:border-2 "
                                                                                                    placeholder="Minutes"
                                                                                                    min="0"
                                                                                                    max="59"
                                                                                                    step="1"
                                                                                                    name="minutes"
                                                                                                    required
                                                                                                    aria-label="Minutes">

                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="w-[48%] mt-4">

                                                                                        <label
                                                                                            for="time_consume"
                                                                                            class="text-sm font-semibold text-gray-700">Status*
                                                                                        </label>
                                                                                        <div class="w-full mt-1">
                                                                                            <select
                                                                                                type="text"
                                                                                                name="status"
                                                                                                id="task_status"
                                                                                                class="w-full bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm
                                                                focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:border-2

                                                                active:border-blue-600 active:ring-blue-600
                                                                block w-full p-2 placeholder:text-sm focus-visible:ring-blue-600 !important"

                                                                                                required="">
                                                                                            <option value="" selected disabled>Select the status</option>
                                                                                            <option value="In Process">In Process</option>
                                                                                            <option value="Completed">Completed</option>
                                                                                            </select>
                                                                                        </div>

                                                                                        </div>

                                                                                        </div>




                                                                                        <div
                                                                                            class="flex gap-5 mt-4">
                                                                                            <button
                                                                                                type="submit"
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

                                                                <div
                                                                    class="border-b border-gray-500/10  flex justify-start flex-col">
                                                                    <div
                                                                        class="flex justify-start items-center border-b border-gray-500/20 p-5">
                                                                        <div class="flex flex-col">
                                                                            <div
                                                                                class="flex justify-start items-center gap-2">
                                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                                    viewBox="0 0 24 24"
                                                                                    class="w-6 h-6 duration-300"
                                                                                    fill="rgba(0,0,0,0.7294117647058823)">
                                                                                    <path
                                                                                        d="M7.29117 20.8242L2 22L3.17581 16.7088C2.42544 15.3056 2 13.7025 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C10.2975 22 8.6944 21.5746 7.29117 20.8242ZM7.58075 18.711L8.23428 19.0605C9.38248 19.6745 10.6655 20 12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 13.3345 4.32549 14.6175 4.93949 15.7657L5.28896 16.4192L4.63416 19.3658L7.58075 18.711Z">
                                                                                    </path>
                                                                                </svg>
                                                                                <div>
                                                                                    <h2
                                                                                        class="text-xl text-gray-700 font-semibold">
                                                                                        comments added for task
                                                                                    </h2>

                                                                                </div>
                                                                            </div>

                                                                        </div>
                                                                    </div>

                                                                    {{-- <div
                                                                        class="relative before:absolute before:top-1/2 -translate-y-1/2 before:left-0 before:w-full before:h-[1px] before:bg-white text-center">
                                                                        <span
                                                                            class="relative bg-white  px-3">Today</span>
                                                                    </div> --}}



                                                                    <div id="task-comments" class="h-screen overflow-y-scroll flex flex-col mt-4">
                                                                        <!-- Comment blocks go here -->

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

                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>



                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <div id="team" class="tab-content hidden bg-white shadow-md shadow-gray-100 px-4 ">
                <div class="h-20 border-b border-dashed border-gray-400 p-4">
                    <h2 class="text-xl font-bold text-gray-800">Team Members
                    </h2>
                    @php
                        $uniqueUserIds = [];

                        foreach ($tasks as $task) {
                            foreach ($task->taskAssignments as $assignment) {
                                if ($assignment->assignTo) {
                                    $uniqueUserIds[] = $assignment->assignTo->id;
                                }
                            }
                        }

                        $uniqueUserCount = count(array_unique($uniqueUserIds));
                    @endphp

                    <p class="text-gray-600">Total {{ $uniqueUserCount }} assigned member{{ $uniqueUserCount > 1 ? 's' : '' }} in this project</p>

                </div>

                <div class="grid md:grid-cols-4 p-5 gap-3 items-center bg-gradient-to-b from-whiteto-white">


                    @php
                        $displayedUserIds = [];
                    @endphp

                    @foreach ($tasks as $task)
                        @foreach($task->taskAssignments as $assignment)
                            @php
                                $user = $assignment->assignTo;
                            @endphp

                            @if($user && !in_array($user->id, $displayedUserIds))
                                @php
                                    $displayedUserIds[] = $user->id;
                                @endphp


                                <div class="flex justify-center items-center rounded-lg ">
                                    <div class="bg-gradient-to-br from-[#A3D8FF] to-[#3B82F6] p-6 rounded-lg w-72 text-center shadow-lg transition-transform duration-300 hover:scale-105">
                                        <div class="relative w-24 h-24 mx-auto">
                                            <img src="{{ $user->profile_picture? asset('storage/employees/' .$user->profile_picture) : asset('dashboard/assets/img/avatar-9.jpg') }}"
                                                                    alt="{{ $user->name ?? 'Default Avatar' }}" alt="Profile" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md">
                                            <div class="absolute bottom-0 right-0 bg-white p-1.5 rounded-full border-2 border-blue-400">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500" viewBox="0 0 20 20" fill="currentColor">
                                                    <path d="M15.414 2.586a2 2 0 00-2.828 0l-1.586 1.586 2.828 2.828 1.586-1.586a2 2 0 000-2.828zM10 6.414L3 13.414V17h3.586l7-7L10 6.414z"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <h2 class="text-white text-lg font-bold mt-2">{{$user->name}}</h2>
                                        <div class="inline-block mt-2 px-4 py-1 bg-blue-600 border border-white/70 text-white font-bold text-sm rounded-full transition duration-300">
                                        {{$user->designation->name}}
                                        </div>
                                    </div>
                                </div>

                                </span>
                            @endif
                        @endforeach
                    @endforeach





                </div>
            </div>
        </div>
    </div>
    </div>
</main>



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
                <input type="hidden" id="client_id" name="client_id" value="{{ $projects->client_id  }}">

                <div class="grid md:grid-cols-1 gap-3">
                    <div>
                        <label for="edit_task_name" class="block mb-2 text-sm font-medium text-gray-900">Task Name</label>
                        <input type="text" name="task_name" id="edit_task_name"
                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                            placeholder="Enter task name" required>
                    </div>

                    <div>
                        <label for="edit_task_des" class="block mb-2 text-sm font-medium text-gray-900">Task Description</label>
                        <textarea name="task_des" id="edit_task_des"
                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-2 focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                            placeholder="Task Description" required></textarea>
                    </div>
                </div>



                <div class="grid md:grid-cols-2 gap-3">
                    <div>
                        <label for="edit_department_id" class="block mb-2 text-sm font-medium text-gray-900">Select Department</label>
                        <select id="edit_department_id" name="department_id" class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm" required>
                            <option value="" selected disabled>Select Department</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}">{{ $department->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="edit_assign_to" class="block mb-2 text-sm font-medium text-gray-900">Assign Person</label>
                        <select id="edit_assign_to" name="assign_to"
                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm" required>
                            <option value="" selected disabled>Assign To</option>
                        </select>
                    </div>
                </div>

                <div class="grid md:grid-cols-1 gap-3 pt-2">
                    <div>
                        <label for="edit_main_task_id" class="block mb-2 text-sm font-medium text-gray-900">Main Task</label>
                        <select id="edit_main_task_id" name="main_task_id"
                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm" required>
                            <option value="" selected disabled>Select Main Task</option>
                        </select>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-3">
                    <div>
                        <label for="edit_start_date" class="block mb-2 text-sm font-medium text-gray-900">Start Date</label>
                        <input type="date" name="start_date" id="edit_start_date"
                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2"
                            required>
                    </div>
                    <div>
                        <label for="edit_end_date" class="block mb-2 text-sm font-medium text-gray-900">End Date</label>
                        <input type="date" name="end_date" id="edit_end_date"
                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2"
                            required>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-3">
                    <div>
                        <label for="edit_status" class="block mb-2 text-sm font-medium text-gray-900">Status</label>
                        <select id="edit_status" name="status"
                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2" required>
                            <option value="" selected disabled>Select task status</option>
                            <option value="Not Started">Not Started</option>
                            <option value="In Process">In Process</option>
                            {{-- <option value="Completed">Completed</option> --}}
                            <option value="Under View">Under View</option>
                            <option value="On Hold">On Hold</option>
                            <option value="Overdue">Overdue</option>
                        </select>
                    </div>

                    <div>
                        <label for="edit_priority" class="block mb-2 text-sm font-medium text-gray-900">Priority</label>
                        <select id="edit_priority" name="priority"
                            class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2" required>
                            <option value="" selected disabled>Select task priority</option>
                            <option value="High">High</option>
                            <option value="Medium">Medium</option>
                            <option value="Low">Low</option>
                        </select>
                    </div>
                </div>

                <div class="grid md:grid-cols-2 gap-3">
                    <div>
                        <label for="edit_estimated_time" class="block mb-2 text-sm font-medium text-gray-900">Estimated Time</label>
                        <div class="flex gap-2">
                            <input type="number" name="estimated_hours" id="edit_estimated_hours" min="0" max="999" step="1"
                                class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2"
                                placeholder="Hours" required>
                            <input type="number" name="estimated_minutes" id="edit_estimated_minutes" min="0" max="59" step="1"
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
                    assignToSelect.innerHTML = '<option value="" selected disabled>Assign Team Lead</option>';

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


{{-- add new subtask --}}

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>

    $(document).ready(function () {
        $('#taskForm').submit(function (e) {
            e.preventDefault(); // Prevent default form submission

            let formData = {
                project_id: $('#project_id').val(),
                client_id: $('#client_id').val(),
                name: $('#name').val(),
                description: $('#description').val(),
                start_date: $('#start_date').val(),
                end_date: $('#end_date').val(),
                department_id: $('#department_id').val(),
                assign_to: $('#assign_to').val(),
                status: $('#status').val(),
                priority: $('#priority').val(),
                main_task: $('#main_task_id').val(),
                estimated_minutes: $('#estimated_minutes').val(),
                estimated_hours: $('#estimated_hours').val(),
                _token: "{{ csrf_token() }}" // CSRF token for security
            };

            $.ajax({
                url: "{{ route('store.new.tasks') }}",
                type: "POST",
                data: formData,
                success: function (response) {
                    if (response.success) {
                        let task = response.task;
                        let assignedUser = response.assigned_user;
                        let department = response.department;

                        const authRoleId = {{ auth()->user()->role_id }};


                        let lastTD = '';

                            lastTD = `
                                <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7">
                                    <div class="flex justify-center items-center gap-4">
                                        <button class="text-blue-500 hover:text-blue-700 p-2 rounded-md border border-blue-500 editTaskBtn" data-task-id="${task.id}">✏️</button>
                                    </div>
                                </td>
                            `;


                        // Conditionally display profile picture
                        let profileImage = assignedUser.profile_picture
                            ? `{{ asset('storage/employees/') }}/${assignedUser.profile_picture}`
                            : `{{ asset('dashboard/assets/img/avatar-9.jpg') }}`;


                            const start_date = dayjs(task.start_date).format('DD MMM, YYYY');
                            const end_date = dayjs(task.end_date).format('DD MMM, YYYY');

                        // Add new row to table dynamically
                        let newRow = `<tr class="border-[0.5px] border-gray-800/7 hover:bg-gray-50 h-16">
                            <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7 w-48">
                                <a href="#" class="open-modal-task-project flex gap-2 items-center transition h-18 justify-start">
                                    <h3 class="capitalize font-semibold text-[16px]">${task.name}</h3>
                                </a>
                            </td>
                            <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7 w-48">

                                    <h3 class="capitalize font-semibold text-[16px]">${department.name}</h3>

                            </td>
                            <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7">
                                <div class="flex items-center justify-center w-32 rounded-full border px-2.5 py-0.5 text-sm font-semibold
                                transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent
                                text-blue-500 bg-blue-500/30 hover:text-blue-500 capitalize">${task.status}</div>
                            </td>

                              <td class="p-3 text-md text-gray-800/70 w-24  font-bold whitespace-nowrap">

                                      0h 0m

                              </td>


                            <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7">
                                <div class="flex items-center gap-3">
                                    <div class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                        <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                                            <img class="aspect-square size-full" src="${profileImage}">
                                        </span>
                                    </div>
                                </div>
                            </td>


                            <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7">
                                <div class="flex items-center justify-center rounded-full border px-2.5 py-0.5 text-sm font-semibold
                                transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent
                                text-white ${task.priority === 'High' ? 'bg-red-500' : task.priority === 'Medium' ? 'bg-yellow-500' : 'bg-green-500'}">
                                    ${task.priority}
                                </div>
                            </td>
                            <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7">
                                <div class="text-sm flex items-center justify-center text-default-600 whitespace-nowrap">
                                    ${start_date}
                                </div>
                            </td>

                            <td class="p-3 text-md font-semibold text-gray-800/80 border border-gray-800/7">
                                <div class="text-sm flex items-center justify-center text-default-600 whitespace-nowrap">
                                    ${end_date}
                                </div>
                            </td>




                        ${lastTD}


                        </tr>`;

                        $('#projecttaskTableBody').prepend(newRow); // Append new row to the top

                        // Reset form after submission
                        $('#taskForm')[0].reset();

                        // Show success toast
                        $('#toast-success').removeClass('hidden');

                        // Hide success toast after 5 seconds
                        setTimeout(function () {
                            $('#toast-success').addClass('hidden');
                        }, 5000);

                        // Hide the modal
                        $('#add-new-task-to-project').addClass('hidden');
                    } else {
                        // Show error toast with message
                        $('#toast-message').text(response.message || 'An error occurred!');
                        $('#toast-danger').fadeIn();

                        // Hide error toast after 5 seconds
                        setTimeout(function () {
                            $('#toast-danger').fadeOut();
                        }, 5000);
                    }
                },
                error: function (xhr) {
                    // Handle server errors
                    let errorMessage = 'Something went wrong!';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    $('#toast-message').text(errorMessage);
                    $('#toast-danger').fadeIn();

                    setTimeout(function () {
                        $('#toast-danger').fadeOut();
                    }, 5000);
                }
            });
        });
    });

</script>

{{-- add new subtask  end--}}



{{-- show task details in sidebar --}}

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



        document.addEventListener("DOMContentLoaded", function () {
        const modalTask = document.getElementById("projectModalTask");
        const overlayTask = document.getElementById("modalOverlayTask");
        const closeModalTask = document.getElementById("closeModalTask");

        document.querySelectorAll(".open-modal-task-project").forEach((element) => {
            element.addEventListener("click", function (event) {
                event.preventDefault();

                const taskId = this.getAttribute("data-task-id");


                modalTask.classList.remove("translate-x-full");
                overlayTask.classList.remove("hidden"); // Show overlay



                 // Fetch task + project data via AJAX
            fetch(`/get-task-details/${taskId}`)
                .then((res) => res.json())
                .then((data) => {
                    // Fill in modal fields
                    document.getElementById("modal-task-title").textContent = data.task.name;
                    document.getElementById("modal-task-desc").textContent = data.task.desc;
                    document.getElementById("modal-task-status").textContent = data.task.status;
                    document.getElementById("modal-task-priority").textContent = data.task.priority;
                    document.getElementById("modal-task-start-date").textContent = data.task.start_date;
                    // document.getElementById("modal-task-due-date").textContent = data.task.end_date;


                    const projectEndDate = data.task.end_date;
                    const projectstatusContainer = document.getElementById("modal-task-due-date");

                    const projectDueDate = dayjs(projectEndDate);
                    const now = dayjs();

                    let statusHTML = "";

                    if (projectDueDate.isBefore(now)) {
                        projectstatusHTML = `
                            <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full mr-2">
                                ${projectDueDate.fromNow()} (Overdue)
                            </span>`;
                    } else {
                        projectstatusHTML = `
                            <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full mr-2">
                                ${projectDueDate.fromNow(true)} remaining
                            </span>`;
                    }

                    // Inject into your status container
                    projectstatusContainer.innerHTML = projectstatusHTML;


                    document.getElementById("modal-task-id").value = data.task.id;


                    // document.getElementById("modal-project-title").textContent = data.project.project_title;
                    // document.getElementById("modal-project-desc").textContent = data.project.desc;
                    // document.getElementById("modal-project-status").textContent = data.project.status;

                    const assigneesContainer = document.getElementById("task-assignees");
                    assigneesContainer.innerHTML = ''; // Clear old

                    const assignees = data.assigned_members;
                    const maxVisible = 3;

                    assignees.slice(0, maxVisible).forEach(member => {
                        const span = document.createElement('span');
                        span.className = "relative flex shrink-0 overflow-hidden rounded-full h-10 w-10 ring-1 ring-emerald-500";
                        span.innerHTML = `<img class="aspect-square size-full" src="${member.avatar}" title="${member.name}" />`;
                        assigneesContainer.appendChild(span);
                    });

                    if (assignees.length > maxVisible) {
                        const remaining = assignees.length - maxVisible;
                        const moreSpan = document.createElement('span');
                        moreSpan.className = "relative flex shrink-0 overflow-hidden rounded-full ring-1 ring-amber-500 w-10 h-10";
                        moreSpan.innerHTML = `<span class="flex size-full items-center justify-center rounded-full bg-gray-100 border border-dashed border-gray-500/40 text-xs font-bold text-gray-600">+${remaining}</span>`;
                        assigneesContainer.appendChild(moreSpan);
                    }



                    const commentContainer = document.getElementById("task-comments");
                    commentContainer.innerHTML = '';

                    if (data.subtasks.length > 0) {
                        data.subtasks.forEach((subtask) => {
                            const div = document.createElement('div');
                            div.className = "flex gap-4 px-6 py-4 shadow-md rounded-lg mx-4 mb-4 bg-white border border-gray-200";

                            const initials = subtask.user.name.split(' ').map(n => n[0]).join('').substring(0, 2).toUpperCase();

                            const statusClass = subtask.status === "Completed"? "bg-green-500 text-white": "bg-blue-400 text-white";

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
                                        <div class="text-base font-medium text-gray-900 capitalize">${subtask.user.name}</div>
                                        <div class="text-xs text-gray-500">${subtask.created_time}</div>
                                        <div class="text-xs text-gray-500">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                width="24" height="24" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round"
                                                stroke-linejoin="round" class="w-4 h-4">
                                                <polyline points="20 6 9 17 4 12"></polyline>
                                            </svg>
                                        </div>

                                    <div class="flex items-center justify-center rounded-full border px-2.5 py-0.5 text-sm font-semibold
                                    transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent
                                    ${statusClass} capitalize">${subtask.status}</div>

                                    </div>
                                    <div class="mt-2 text-gray-700 font-medium">${subtask.comment}</div>
                                    <div class="mt-1 text-xs text-gray-500 italic">
                                       Time Spent: ${formatTime(subtask.time_spent)}
                                    </div>



                                </div>
                            `;

                            commentContainer.appendChild(div);
                        });
                    } else {
                        commentContainer.innerHTML = `<p class="text-gray-500 text-center italic mt-4">No subtasks/comments available.</p>`;
                    }





                })
                .catch((err) => {
                    console.error(err);
                    alert("Failed to load task/project data.");
                });




            });

        });

        // Close modal when clicking the button
        closeModalTask.addEventListener("click", function () {
            modalTask.classList.add("translate-x-full");
            overlayTask.classList.add("hidden"); // Hide overlay
        });

        // Close modal when clicking on the overlay
        overlayTask.addEventListener("click", function () {
            modalTask.classList.add("translate-x-full");
            overlayTask.classList.add("hidden"); // Hide overlay
        });
    });

</script>


{{-- show task details in sidebar --}}


{{-- add subtask comment real time --}}

<script>

document.getElementById('subtask-comment-form').addEventListener('submit', function (e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    fetch('{{ route("subtask.comment.store") }}', {
    method: 'POST',
    headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
    },
    body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Reset the form
            form.reset();

            // Append new comment to the top/bottom of the comment thread
            const container_comment = document.getElementById('task-comments');


            container_comment.insertAdjacentHTML('afterbegin', renderCommentHTML(data.comment));

        } else {
            alert('Failed to add comment.');
        }
    })
    .catch(error => console.error('Error:', error));
});


function renderCommentHTML(comment) {

    const statusClass = comment.status === "Completed"? "bg-green-500 text-white": "bg-blue-400 text-white";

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
                ${comment.text}
            </div>
        </div>
    </div>`;
}

</script>


{{-- add subtask comment real time --}}




<script>
    $('#department_id').on('change', function () {
        var departmentId = $(this).val();

        $('#main_task_id').html('<option value="" selected disabled>Loading...</option>');

        if (departmentId) {
            $.get('/get-main-tasks/' + departmentId, function (data) {
                let options = '<option value="" selected disabled>Select Main Task</option>';
                $.each(data, function (index, task) {
                    options += '<option value="' + task.id + '">' + task.task_name + '</option>';
                });
                $('#main_task_id').html(options);
            }).fail(function () {
                $('#main_task_id').html('<option value="" selected disabled>No tasks found</option>');
            });
        } else {
            $('#main_task_id').html('<option value="" selected disabled>Select Main Task</option>');
        }
    });
</script>



<script>
$(document).ready(function () {

    function loadProjectsTasks(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function (data) {
                $('#projecttaskTableBody').html(data.html);
                $('#allProjectTaskPagination').html(data.pagination);
            },
            error: function () {
                alert('Failed to fetch data.');
            }
        });
    }

    // Get project id from data attribute once, no need to query every time
    const projectId = $('#taskProjectsSearchInput').data('project-id');

    // Search input - debounce for better UX (optional)
    let typingTimer;
    $('#taskProjectsSearchInput').on('keyup', function () {
        clearTimeout(typingTimer);
        const query = $(this).val();
        typingTimer = setTimeout(function () {
            // Append projectId and search query as URL params
            const url = `{{ route('projectsTasks.index') }}?project_id=${projectId}&search=${encodeURIComponent(query)}`;
            loadProjectsTasks(url);
        }, 300);
    });

    // Delegate click on pagination links inside #allProjectTaskPagination
    $(document).on('click', '#allProjectTaskPagination a', function (e) {
        e.preventDefault();  // STOP normal navigation!

        const query = $('#taskProjectsSearchInput').val();
        let url = $(this).attr('href');

        // Append search and project_id params to pagination url (if search exists)
        const urlObj = new URL(url, window.location.origin);

        if (query) {
            urlObj.searchParams.set('search', query);
        }
        urlObj.searchParams.set('project_id', projectId);

        loadProjectsTasks(urlObj.toString());
    });

});

</script>


<script>

    document.addEventListener("DOMContentLoaded", function () {
        const editModal = document.getElementById("modalTaskEdit");

        document.addEventListener("click", function (event) {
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
                document.getElementById('edit_end_date').value = formatDateForInput(data.end_date);
                document.getElementById('edit_start_date').value = data.start_date || '';
                document.getElementById('edit_status').value = data.status || '';
                document.getElementById('edit_priority').value = data.priority || '';


                const departmentSelect = document.getElementById('edit_department_id');
                departmentSelect.length = 0;
                if (data.department) {
                departmentSelect.add(new Option(data.department.name, data.department.id));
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

                const totalMinutes = Number(data.time_consumed) || 0;
                document.getElementById('edit_estimated_hours').value = Math.floor(totalMinutes / 60);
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
        window.closeModalTaskEditF = function () {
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



    $(document).ready(function () {
        $('#editTaskForm').on('submit', function (e) {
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
                success: function (response) {
                    console.log(response);
                    closeModalTaskEditF();
                    updateTaskRow(response.task);

                },
                error: function (xhr) {
                    console.error(xhr.responseText);
                    alert("Failed to update task.");
                }
            });
        });
    });



    function updateTaskRow(task) {


         const authRoleId = {{ auth()->user()->role_id }};

        let row = $(`[data-task-id="${task.id}"]`).closest('tr');

        row.find('h3:first').text(task.name); // Task name
        row.find('td:nth-child(2) h3').text(task.department.name); // Department

        // Status
        let statusCell = row.find('td:nth-child(3)');
        statusCell.empty();
        let statusClass = task.status === 'Completed' ? 'text-green-500 bg-green-200'
                        : task.status === 'Under View' ? 'text-orange-500 bg-orange-200'
                        : 'text-blue-500 bg-blue-500/30';
        statusCell.append(`<div class="rounded-full w-32 text-center text-xs font-semibold p-1 capitalize ${statusClass}">${task.status}</div>`);

        // Time Consumed (optional)
        if (task.time_consumed !== undefined) {
            let hours = Math.floor(task.time_consumed / 60);
            let minutes = task.time_consumed % 60;
            row.find('td:nth-child(4)').text(`${hours}h ${minutes}m`);
        }

        // Assigned Avatars
        let avatarCell = row.find('td:nth-child(5) .avatarGroup');
        avatarCell.empty();
        task.task_assignments.forEach(assignment => {
            let imgSrc = assignment.assign_to?.profile_picture
                ? `/storage/employees/${assignment.assign_to.profile_picture}`
                : `/dashboard/assets/img/avatar-9.jpg`;

            avatarCell.append(`
                <span class="relative flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                    <img class="aspect-square size-full" src="${imgSrc}" alt="${assignment.assign_to?.name || 'User'}">
                </span>
            `);
        });

        // Priority
        let priorityClass = task.priority === 'High' ? 'bg-red-500' : task.priority === 'Medium' ? 'bg-yellow-500' : 'bg-green-500';
        row.find('td:nth-child(6)').html(`<div class="rounded-full text-center text-xs font-semibold text-white ${priorityClass}">${task.priority}</div>`);

        // Dates
        function formatDate(date) {
            return new Date(date).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
        }
        row.find('td:nth-child(7)').html(`<div class="text-gray-800/70 font-semibold whitespace-nowrap">${formatDate(task.start_date)}</div>`);


        // row.find('td:nth-child(8)').html(`<div class="text-gray-800/70 font-semibold whitespace-nowrap">${formatDate(task.end_date)}</div>`);


            let endDateCell = row.find('td:nth-child(8)');
            endDateCell.empty(); // Clear old content

            let end = dayjs(task.end_date);
            let now = dayjs();

            let overdue = end.isBefore(now);
            let timeDiffText = end.fromNow(true); // e.g., "3 days"

            let label = overdue
                ? `<span class="inline-block text-center px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                    ${timeDiffText} ago (Overdue)
                </span>`
                : `<span class="inline-block px-2 py-1 text-center text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                    ${timeDiffText} remaining
                </span>`;

            endDateCell.append(label);




            // row.find('td:nth-child(9)').html(`<div class="flex justify-center items-center gap-4">
            //         <button class="text-blue-500 hover:text-blue-700 p-2 rounded-md border border-blue-500 editTaskBtn" data-task-id="${task.id}">
            //             ✏️
            //         </button>
            //     </div>`);

        if (authRoleId === 1 || authRoleId === 2) {
            row.find('td:nth-child(9)').html(`
                <div class="flex justify-center items-center gap-4">
                    <button class="text-blue-500 hover:text-blue-700 p-2 rounded-md border border-blue-500 editTaskBtn" data-task-id="${task.id}">
                        ✏️
                    </button>
                </div>
            `);
        } else {
            row.find('td:nth-child(9)').empty();
        }


    }



</script>



{{-- project timeline script --}}

<script>
    const chartData = @json($series);

    var options = {
        series: chartData,
        chart: {
            height: 600,
            type: 'rangeBar',
            toolbar: {
                show: true
            }
        },
        plotOptions: {
            bar: {
                horizontal: true,
                barHeight: '50%' // reduced from 60%
            }
        },
        xaxis: {
            type: 'datetime',
            labels: {
                format: 'dd MMM'
            }
        },
        tooltip: {
            custom: function({ series, seriesIndex, dataPointIndex, w }) {
                const data = w.config.series[seriesIndex].data[dataPointIndex];
                return `
                    <div style="padding:10px;">
                        <strong>Subtask:</strong> ${data.description || 'N/A'}<br/>
                        <strong>By:</strong> ${data.user_name || 'Unknown'}<br/>
                        <strong>Created At:</strong> ${data.created_time}<br/>
                        <strong>Time Spent:</strong> ${data.hours_spent} hour(s)
                    </div>
                `;
            }
        },
        stroke: {
            width: 1
        },
        fill: {
            type: 'solid',
            opacity: 0.7
        },
        legend: {
            position: 'top',
            horizontalAlign: 'left'
        }
    };

    var chart = new ApexCharts(document.querySelector("#chart_project"), options);
    chart.render();
</script>


{{-- project timeline script --}}

@endsection
