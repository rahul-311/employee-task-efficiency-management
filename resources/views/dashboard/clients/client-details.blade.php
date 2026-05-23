@extends('dashboard.layouts.app')
@section('title','Clients')
@section('content')

<main class="p-2 md:pl-30  md:pr-8 pt-1 bg-gray-100 mx-auto pb-10">

    <div class="mt-5">
        <!-- Main Content -->
        <div class="  rounded-lg">
            <!-- Header -->
            <div class="flex justify-between items-center h-14 px-4 rounded-t-md  bg-gradient-to-l from-blue-200 to-blue-600">
                <h2 class="font-bold text-xl text-white ">Clinets Information In Details </h2>

                <!-- Right: Action Buttons -->
                    <div class="flex items-center gap-2 pr-2">
                        <!-- Edit Button -->
                        <a href="{{ route('edit.client',$clients->id) }}">
                        <button class="text-blue-500 hover:text-blue-700 p-2 rounded-md border border-blue-500 editClientBtn">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4 fill-blue-500">
                                <path d="M6.41421 15.89L16.5563 5.74785L15.1421 4.33363L5 14.4758V15.89H6.41421ZM7.24264 17.89H3V13.6473L14.435 2.21231C14.8256 1.82179 15.4587 1.82179 15.8492 2.21231L18.6777 5.04074C19.0682 5.43126 19.0682 6.06443 18.6777 6.45495L7.24264 17.89ZM3 19.89H21V21.89H3V19.89Z"></path>
                            </svg>
                        </button>

                        </a>

                        <!-- Delete Button -->
                        <button data-client-id="{{ $clients->id }}" class="delete-client-btn text-red-500 hover:text-red-700 border p-2 rounded-md border-amber-500">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4 fill-amber-500">
                                <path d="M17 6H22V8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8H2V6H7V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V6ZM18 8H6V20H18V8ZM9 11H11V17H9V11ZM13 11H15V17H13V11ZM9 4V6H15V4H9Z"></path>
                            </svg>
                        </button>
                    </div>
            </div>

            <div class="bg-white shadow-md shadow-gray-100  pt-4">
                <div
                    class="flex px-3 pt-4 pb-6 flex-col md:flex-row items-start space-y-4 md:space-y-0 md:space-x-4">
                    <img src="{{ asset('storage/clients/'.$clients->logo) }}" alt="Task Image"
                        class="w-32 h-32  object-fit rounded-lg border-2 border-dashed border-blue-500">
                    <div class="flex-grow">
                        <div class="flex justify-between items-center">
                            <h2 class="text-2xl font-semibold">{{ $clients->name }}</h2>

                        </div>
                        <p class="text-gray-500 font-semibold">{{ $clients->description }}
                        </p>


                    </div>
                </div>
            </div>
            <div class="mt-3 flex bg-white shadow-md shadow-gray-100 py-3 flex-wrap items-center justify-center  gap-2 my-6">
                <div class="w-full md:w-[350px]">
                    <div
                        class="group bg-blue-50 rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full md:min-w-[230px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02]">
                        <div class="flex justify-between items-center h-full">
                            <div>
                                <h6 class="text-md font-semibold text-gray-600 flex items-center">
                                   Contact Person
                                </h6>
                                <div class="flex items-center ">
                                    <h4 class="text-blue-600 font-bold text-sm"> {{ $clients->contact_person }} </h4>

                                </div>
                            </div>
                            <div
                                class="bg-blue-100 text-blue-600 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-500"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M9 1V3H15V1H17V3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3H7V1H9ZM20 10H4V19H20V10ZM15.0355 11.136L16.4497 12.5503L11.5 17.5L7.96447 13.9645L9.37868 12.5503L11.5 14.6716L15.0355 11.136ZM7 5H4V8H20V5H17V6H15V5H9V6H7V5Z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full md:w-[350px]">
                    <div
                        class="group bg-green-50 rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full  md:min-w-[230px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02]">
                        <div class="flex justify-between items-center h-full">
                            <div>
                                <h6 class="text-sm font-semibold text-gray-600 flex items-center">
                                   Total Hours Spend (Current Month)
                                </h6>
                                <div class="flex items-center ">
                                    <h4 class="text-green-600 font-bold text-sm">
                                        @php
                                            $hours = floor($totalMinutes / 60);
                                            $minutes = $totalMinutes % 60;
                                        @endphp

                                        {{ $hours }}h {{ $minutes }}m
                                    </h4>

                                </div>
                            </div>
                            <div
                                class="bg-green-100 text-green-600 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M17.6177 5.9681L19.0711 4.51472L20.4853 5.92893L19.0319 7.38231C20.2635 8.92199 21 10.875 21 13C21 17.9706 16.9706 22 12 22C7.02944 22 3 17.9706 3 13C3 8.02944 7.02944 4 12 4C14.125 4 16.078 4.73647 17.6177 5.9681ZM12 20C15.866 20 19 16.866 19 13C19 9.13401 15.866 6 12 6C8.13401 6 5 9.13401 5 13C5 16.866 8.13401 20 12 20ZM11 8H13V14H11V8ZM8 1H16V3H8V1Z">
                                    </path>
                                </svg>
                                </path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="w-full md:w-[350px]">
                    <div
                        class="group bg-red-50 rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full md:min-w-[230px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02]">
                        <div class="flex justify-between items-center h-full">
                            <div>
                                <h6 class="text-md font-semibold text-gray-600 flex items-center">
                                   E-mail
                                </h6>
                                <div class="flex items-center ">
                                    <h4 class="text-red-600 font-bold text-sm">{{ $clients->contact_email  }}</h4>

                                </div>
                            </div>
                            <div
                                class="bg-red-100 text-red-600 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5"
                                    viewBox="0 0 24 24" fill="currentColor">
                                    <path
                                        d="M2 22C2 17.5817 5.58172 14 10 14C14.4183 14 18 17.5817 18 22H16C16 18.6863 13.3137 16 10 16C6.68629 16 4 18.6863 4 22H2ZM10 13C6.685 13 4 10.315 4 7C4 3.685 6.685 1 10 1C13.315 1 16 3.685 16 7C16 10.315 13.315 13 10 13ZM10 11C12.21 11 14 9.21 14 7C14 4.79 12.21 3 10 3C7.79 3 6 4.79 6 7C6 9.21 7.79 11 10 11ZM18.2837 14.7028C21.0644 15.9561 23 18.752 23 22H21C21 19.564 19.5483 17.4671 17.4628 16.5271L18.2837 14.7028ZM17.5962 3.41321C19.5944 4.23703 21 6.20361 21 8.5C21 11.3702 18.8042 13.7252 16 13.9776V11.9646C17.6967 11.7222 19 10.264 19 8.5C19 7.11935 18.2016 5.92603 17.041 5.35635L17.5962 3.41321Z">
                                    </path>
                                </svg>
                                </path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- Navigation -->
            <!-- Navigation -->
            <div class="bg-white shadow-sm shadow-gray-100  border border-gray-100">
                <div class="rounded-lg w-full">
                    <!-- Tabs Navigation -->
                    <div class="flex gap-2">
                        <button class="tab-button text-blue-500 text-md m-0 font-bold py-3 w-48"
                            data-tab="overview">Client
                            Analytic</button>
                        <button class="tab-button text-slate-500 py-3 text-md font-bold w-48 m-0"
                            data-tab="task">Task</button>
                        <button class="tab-button text-slate-500 py-3 text-md font-bold w-48"
                            data-tab="team">Credentials</button>
                    </div>
                </div>
            </div>
            <!-- Tab Content -->
            <div class="mt-5 ">

                <div id="overview" class=" tab-content hidden border-b border-dashed border-gray-200 ">

                    <div class="block md:flex gap-3">
                        <div class="bg-white shadow-md  shadow-gray-100 flex-1 rounded-lg">

                            <div class="flex justify-between items-center h-14 px-4 rounded-t-md  bg-gradient-to-l from-blue-200 to-blue-600">
                                <h2 class="font-bold text-xl text-white ">Projects Contributions</h2>

                                    <a href="{{ route('projects') }}" class="relative inline-block px-4 py-2 text-white font-semibold text-xs
                                    border border-white/90 hover:border-white z-10  inset-0
                                    bg-gradient-to-r from-blue-400 to-blue-600
                                    rounded-md transition-all duration-300
                                    hover:scale-105">
                                    View All
                                </a>
                            </div>
                            <div class=" w-full">
                                <div class=" bg-white shadow-md shadow-gray-100 rounded">
                                    <!-- Employee Table -->
                                    <div class="text-black overflow-x-auto ">
                                        <table class="w-full p-0 text-left overflow-x-scroll">


                                            <tbody class="text-gray-700 text-sm overflow-y-scroll ">

                                                @forelse ($projects as $project)
                                                <tr
                                                    class=" hover:bg-gray-50  flex items-center justify-between border-b-1 border-gray-200 border-dashed">
                                                    <td
                                                        class="p-2 text-md font-semibold text-gray-800 hover:text-blue-500  ">
                                                        <a href="#">
                                                            <div
                                                                class="flex gap-2 items-center justify-start w-full">
                                                                <div
                                                                    class="border border-gray-200 shadow shadow-gray-100 p-1 rounded-md w-14">
                                                                    <img src="{{ asset('storage/clients/'.$clients->logo) }}" alt=""
                                                                        srcset=""
                                                                        class="w-12 h-10 object-contain rounded-lg p-0.5">
                                                                </div>
                                                                <h3 class="capitalize font-bold text-md ">
                                                                    {{ $project->project_title }}
                                                                </h3>
                                                            </div>
                                                        </a>
                                                    </td>
                                                    <td class="p-2 text-sm font-semibold text-gray-800/80  ">
                                                        @php
                                                        $hours_pro = floor($project->total_time_spent / 60);
                                                        $minutes_pro = $project->total_time_spent % 60;
                                                        @endphp

                                                    {{ $hours_pro }}h {{ $minutes_pro }}m

                                                    </td>

                                                    <td class="p-2   ">
                                                        <div
                                                            class="text-sm text-gray-800/70  font-semibold whitespace-nowrap">
                                                            {{ $project->start_date }}</div>
                                                    </td>
                                                    <td class="p-2   ">
                                                        <div
                                                            class="text-sm text-gray-800/70  font-semibold whitespace-nowrap">
                                                            @if ($project->end_date->isPast())
                                                            <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full mr-2">
                                                                {{ $project->end_date->diffForHumans() }} (Overdue)
                                                            </span>
                                                        @else
                                                            <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full mr-2">
                                                                {{ $project->end_date->diffForHumans() }} remaining
                                                            </span>
                                                        @endif
                                                        </div>
                                                    </td>
                                                </tr>
                                                @empty
                                                <tr>
                                                    <td colspan="4" class="text-center py-10 text-gray-500">
                                                        <div class="flex flex-col items-center justify-center">
                                                            <img src="{{ asset('dashboard/assets/img/project-svg.svg') }}" alt="No projects" class="w-24 h-24 mb-3">
                                                            <p class="text-md font-semibold">No projects to display</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                                 @endforelse

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div>
                                </div>
                            </div>
                        </div>
                        <div>


                        <div id="chart" class=" bg-white shadow-md gap-5 shadow-gray-100 p-4 rounded-lg">

                        </div>
                    </div>
                    </div>
                    <div class="bg-white shadow-md gap-5 shadow-gray-100 mt-5 rounded-lg">
                        <div class="flex justify-between items-center h-14 px-4 rounded-t-md  bg-gradient-to-l from-blue-200 to-blue-600">
                            <h2 class="font-bold text-xl text-white ">Monthly Performance Comparison</h2>
                        </div>
                    <div id="spline" class=" "></div>
                 </div>
                </div>
                <div id="task"
                    class="tab-content hidden bg-white shadow-md shadow-gray-100  border-b border-dashed border-gray-200 ">
                    <!-- Employee Table -->
                    <div class="flex justify-between items-center h-14 px-4 rounded-t-md  bg-gradient-to-l from-blue-200 to-blue-600">
                        <h2 class="font-bold text-xl text-white ">Tasks</h2>
                    </div>

                    <div class="text-black overflow-x-auto shadow-sm shadow-gray-200 ">
                        <div class="overflow-x-auto w-full">
                            <table class="min-w-full text-left text-sm">
                                <thead class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12 ">
                                    <tr>
                                        <th class="px-4 py-3 font-bold ">Task Name</th>
                                        <th class="px-4 py-3 font-bold ">Department Name</th>
                                        <th class="px-4 py-3 font-bold">Assigned</th>
                                        <th class="px-4 py-3 font-bold">Time Spend</th>
                                        <th class="px-4 py-3 font-bold">Start Date</th>
                                        <th class="px-4 py-3 font-bold">Start Date</th>
                                    </tr>
                                </thead>
                                <tbody class="text-gray-700 text-sm">


                                    @forelse ($tasks as $task)
                                    <tr class="hover:bg-gray-50  h-16">
                                        <td
                                            class="p-2 text-md font-semibold text-gray-800 hover:text-blue-500 border-b-1 border-gray-200 border-dashed w-72">
                                            <a href="#">
                                                <div class="flex gap-2 items-center justify-start ">

                                                    <h3 class="capitalize font-bold text-[15px] ">
                                                        {{ $task->name }}
                                                    </h3>
                                                </div>
                                            </a>
                                        </td>


                                        <td
                                        class="p-2 text-md font-semibold text-gray-800 hover:text-blue-500 border-b-1 border-gray-200 border-dashed w-72">
                                        <a href="#">
                                            <div class="flex gap-2 items-center justify-start ">

                                                    <h3 class="capitalize font-bold text-[15px] ">
                                                        {{ $task->department->name }}
                                                    </h3>
                                                </div>
                                            </a>
                                        </td>

                                        <td
                                            class="p-2 px-4 py-3 border-b-1 border-gray-200 border-dashed">


                                                <div class="flex items-center gap-3">
                                                    <div class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                                        @foreach($task->taskAssignments as $assignment)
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



                                        <td
                                        class="p-2 px-4 py-3 border-b-1 border-gray-200 border-dashed">

                                            @php
                                            $hours = floor($task->time_consumed / 60);
                                            $minutes = $task->time_consumed % 60;
                                            @endphp

                                        {{ $hours }}h {{ $minutes }}m

                                        </td>


                                        <td class="p-2 px-4 py-3  border-b-1 border-gray-200 border-dashed">

                                            {{ $task->start_date }}

                                        </td>
                                        <td class="p-2 px-4 py-3  border-b-1 border-gray-200 border-dashed">

                                            @if ($task->end_date->isPast())
                                            <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full mr-2">
                                                {{ $task->end_date->diffForHumans() }} (Overdue)
                                            </span>
                                        @else
                                            <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full mr-2">
                                                {{ $task->end_date->diffForHumans() }} remaining
                                            </span>
                                        @endif

                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-10 text-gray-500">
                                            <div class="flex flex-col items-center justify-center">
                                                <img src="{{ asset('dashboard/assets/img/project-svg.svg') }}" alt="No projects" class="w-24 h-24 mb-3">
                                                <p class="text-md font-semibold">No tasks to display</p>
                                            </div>
                                        </td>
                                    </tr>
                                     @endforelse



                                </tbody>

                            </table>
                        </div>

                    </div>
                </div>

                <div id="team"
                    class="tab-content hidden bg-white shadow-md shadow-gray-100 order-b border-dashed border-gray-200 ">
                    <div class="flex justify-between items-center h-14 px-4 rounded-t-md  bg-gradient-to-l from-blue-200 to-blue-600">
                        <h2 class="font-bold text-xl text-white ">Credentials</h2>
                <div class="flex gap-3 justify-center items-center">


                        <div>
                            <a href="javascript:void(0)" onclick="openEmployeModalCrit()"
                                class="flex items-center justify-center  relative inline-block px-2 py-2 text-white font-semibold text-xs
                                border border-white/90 hover:border-white z-10  inset-0
                                bg-gradient-to-r from-blue-400 to-blue-600
                                rounded-md transition-all duration-300
                                hover:scale-105">
                                <div class="flex justify-center items-center gap-2">
                                    <span class="w-4 h-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="fill-white" viewBox="0 0 24 24">
                                            <path d="M11 11V5H13V11H19V13H13V19H11V13H5V11H11Z"></path>
                                        </svg>
                                    </span>
                                    <p class="text-xs font-semibold">New Credentials</p>
                                </div>
                            </a>
                        </div>
                        <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md w-fit">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2 fill-gray-400" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M18.031 16.6168L22.3137 20.8995L20.8995 22.3137L16.6168 18.031C15.0769 19.263 13.124 20 11 20C6.032 20 2 15.968 2 11C2 6.032 6.032 2 11 2C15.968 2 20 6.032 20 11C20 13.124 19.263 15.0769 18.031 16.6168ZM16.0247 15.8748C17.2475 14.6146 18 12.8956 18 11C18 7.1325 14.8675 4 11 4C7.1325 4 4 7.1325 4 11C4 14.8675 7.1325 18 11 18C12.8956 18 14.6146 17.2475 15.8748 16.0247L16.0247 15.8748Z">
                                </path>
                            </svg>
                            <input type="text" id="clientCredenialSearchInput" placeholder="Search client credentials here....." class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">
                        </div>
                    </div>
                    </div>

                    <div class="text-black overflow-x-auto shadow-sm shadow-gray-200 ">
                    <div class="overflow-x-auto w-full">
                        <table class="min-w-full text-left text-sm">
                            <thead class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12 ">
                                <tr>
                                    <th class="px-4 py-3 font-bold ">Sr.No</th>
                                    <th class="px-4 py-3 font-bold">Platform</th>
                                    <th class="px-4 py-3 font-bold">Username</th>
                                    <th class="px-4 py-3 font-bold">Password</th>
                                    <th class="px-4 py-3 font-bold">Extra Message</th>
                                    <th class="px-4 py-3 font-bold">Action</th>
                                </tr>
                            </thead>

                            <tbody id="credentials-table-body" class="text-gray-700 text-sm">
                                @include('dashboard.clients.partials.credentials_table')
                            </tbody>

                        </table>
                        <div class="my-4 mx-4" id="pagination-links">
                            {!! $client_credentials->links('vendor.pagination.tailwind') !!}
                        </div>
                    </div>

                </div>


                </div>
            </div>
        </div>

    </div>
</main>



<!-- Modal -->
<div id="employe-modal-container-crit"
    class="fixed inset-0 bg-black/50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 ease-in-out z-50 ">
    <div
        class=" task-modal-content bg-white w-full max-w-2xl  rounded-lg shadow-lg transform scale-95 transition-transform duration-300 ease-in-out ">
        <!-- Close Button -->


        <div class="">
            <div
                class="border-b-1 bg-gradient-to-l from-blue-200 to-blue-600 rounded-t-md border-gray-300 border-dashed py-3 px-3  text-lg font-semibold text-white">
                Add Credentials
            </div>
            <form id="credentials-form" class="space-y-3 border border-gray-200/50 bg-white p-4 rounded-sm shadow-[5px]" action="{{ route('credentials.store') }}" method="POST">
                @csrf
                <input type="hidden" name="client_id" value="{{ $clients->id }}">

                <div class="grid md:grid-cols-1 gap-3">
                    <div>
                        <label for="Platform"
                            class="block mb-2 text[5px] font-medium text-gray-900 ">
                            Platform Name</label>
                        <input type="text" name="platform" id="platform"
                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                            placeholder="Your Platform Name" required="">
                    </div>


                </div>
                <div class="grid md:grid-cols-2 gap-3">
                    <div>
                        <label for="Username"
                            class="block mb-2 text-sm font-medium text-gray-900 ">
                            Username</label>
                        <input type="text" name="username" id="username"
                            class="bg-gray-50/70  border border-gray-300 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                            placeholder="Username" required="">
                    </div>
                    <div>
                        <label for="Password"
                            class="block mb-2 text-sm font-medium text-gray-900 ">
                            Your Password</label>
                        <input type="text" name="password" id="password"
                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                            placeholder="Password" required="">
                    </div>


                </div>
                <div class="grid md:grid-cols-1 gap-3">
                    <div>
                        <label for="Extra Message"
                            class="block mb-2 text-sm font-medium text-gray-900 ">
                            Extra Message</label>
                        <input type="text" name="meassage" id="meassage"
                            class="bg-gray-50/70  border border-gray-300 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                            placeholder="Extra Message" required="">
                    </div>
                </div>
                <button type="submit"
                    class="w-full mt-3 md:w-64 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ">Add Credentials</button>

            </form>
        </div>
    </div>
</div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const taskModalContainer = document.getElementById('employe-modal-container-crit');
        const form = document.getElementById('credentials-form');
        const tbody = document.getElementById('credentials-table-body');

        if (!taskModalContainer || !form || !tbody) return;

        function openEmployeModalCrit() {
            taskModalContainer.classList.remove('hidden');
            setTimeout(() => {
                taskModalContainer.classList.remove('opacity-0');
                const modalContent = taskModalContainer.querySelector('.task-modal-content');
                if (modalContent) {
                    modalContent.classList.remove('scale-95');
                    modalContent.classList.add('scale-100');
                }
            }, 10);
        }

        function closeEmployeModalCrit() {
            taskModalContainer.classList.add('opacity-0');
            const modalContent = taskModalContainer.querySelector('.task-modal-content');
            if (modalContent) {
                modalContent.classList.remove('scale-100');
                modalContent.classList.add('scale-95');
            }
            setTimeout(() => {
                taskModalContainer.classList.add('hidden');
            }, 300);
        }

        taskModalContainer.addEventListener('click', (e) => {
            if (e.target === taskModalContainer) {
                closeEmployeModalCrit();
            }
        });

        // Attach open/close functions globally
        window.openEmployeModalCrit = openEmployeModalCrit;
        window.closeEmployeModalCrit = closeEmployeModalCrit;

        // Handle form submit
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            const formData = new FormData(form);

            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                },
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    // Clear form
                    form.reset();

                    // Close Modal
                    closeEmployeModalCrit();

                    const newRow = document.createElement('tr');
                    newRow.classList.add('hover:bg-gray-50', 'h-16');

                    // Get next serial number
                    const currentRowCount = tbody.querySelectorAll('tr').length;
                    const serialNumber = currentRowCount + 1;

                    newRow.innerHTML = `
                        <td class="p-2 text-md font-semibold text-gray-800 hover:text-blue-500 border-b-1 border-gray-200 border-dashed px-4 py-3">
                            <h3 class="capitalize font-bold text-[15px]">${serialNumber}</h3>
                        </td>
                        <td class="p-2 text-md font-bold text-gray-800/80 border-b-1 border-gray-200 border-dashed px-4 py-3">
                            ${data.data.platform}
                        </td>
                        <td class="p-2 px-4 py-3 border-b-1 border-gray-200 border-dashed">
                            ${data.data.username}
                        </td>
                        <td class="p-2 px-4 py-3 border-b-1 border-gray-200 border-dashed">
                            ${data.data.password}
                        </td>
                        <td class="p-2 px-4 py-3 border-b-1 border-gray-200 border-dashed">
                            ${data.data.ref_url ? data.data.ref_url : '-'}
                        </td>
                        <td class="p-2 px-4 py-3 border-b-1 border-gray-200 border-dashed">
                            <button data-credential-id="${data.data.id}" class="delete-client-credentails-btn text-red-500  hover:text-red-700 border p-2 rounded-md border-amber-500">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4 fill-amber-500">
                                    <path d="M17 6H22V8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8H2V6H7V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V6ZM18 8H6V20H18V8ZM9 11H11V17H9V11ZM13 11H15V17H13V11ZM9 4V6H15V4H9Z"></path>
                                </svg>
                            </button>
                        </td>
                    `;

                    tbody.appendChild(newRow);

                    // Scroll down smoothly
                    tbody.lastElementChild.scrollIntoView({ behavior: 'smooth' });

                } else {
                    alert(data.message || 'Something went wrong!');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Server error!');
            });
        });
    });
</script>



<script>
    document.getElementById('clientCredenialSearchInput').addEventListener('keyup', function() {
        let searchValue = this.value.toLowerCase();
        let tableRows = document.querySelectorAll('#credentials-table-body tr');

        tableRows.forEach(function(row) {
            let rowText = row.textContent.toLowerCase();
            if (rowText.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>


<script>
    $(document).on('click', '#pagination-links a', function(e) {
        e.preventDefault();

        var url = $(this).attr('href');

        $.ajax({
            url: url,
            success: function(response) {
                $('#credentials-table-body').html(response.table);
                $('#pagination-links').html(response.pagination);
            },
            error: function() {
                alert('Something went wrong while fetching credentials.');
            }
        });
    });
</script>


<script>
$(document).on('click', '.delete-client-btn', function () {
    const clientId = $(this).data('client-id');
    Swal.fire({
        title: 'Are you sure?',
        text: "This will delete the client if no projects or tasks are linked.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/clients/${clientId}`,
                method: 'DELETE',
                data: {
                    _token: '{{ csrf_token() }}'
                },
                success: function (response) {
                    if (response.status === 'success') {
                        Swal.fire({
                            title: 'Deleted!',
                            text: response.message,
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '/clients'; // 👈 Your target route here
                        });
                    } else {
                        Swal.fire('Cannot delete!', response.message, 'error');
                    }
                                },
                error: function () {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                }
            });
        }
    });
});
</script>


{{-- delete credentails --}}


<script>

$(document).on('click', '.delete-client-credentails-btn', function () {
    let button = $(this);
    let credentialId = button.data('credential-id');

    Swal.fire({
        title: 'Are you sure?',
        text: "You won't be able to revert this!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!'
    }).then((result) => {
        if (result.isConfirmed) {

            $.ajax({
                url: "{{ route('client.credentials.delete') }}",
                method: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    id: credentialId
                },
                success: function (response) {
                    if (response.success) {
                        button.closest('tr').remove(); // remove row
                        Swal.fire('Deleted!', response.message, 'success');
                    } else {
                        Swal.fire('Error!', response.message, 'error');
                    }
                },
                error: function () {
                    Swal.fire('Error!', 'Something went wrong.', 'error');
                }
            });

        }
    });
});

</script>



{{-- delete cient credentails --}}


@endsection
