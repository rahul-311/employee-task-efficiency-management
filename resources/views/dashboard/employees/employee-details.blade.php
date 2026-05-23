@extends('dashboard.layouts.app')
@section('title','Employee Profile Details')
@section('content')


<!-- Success Toast Notification -->
<div id="toast-employee-password-success" class="fixed top-[20%] right-10 z-50 hidden bg-green-300 text-white text-sm font-semibold py-2 px-4 rounded-lg shadow-lg">
    <span id="toast-employee-message-success">Password updated successfully.</span>
</div>

<!-- Error Toast Notification -->
<div id="toast-employee-password-error" class="fixed top-[20%] right-10 z-50 hidden bg-red-300 text-white text-sm font-semibold py-2 px-4 rounded-lg shadow-lg">
    <span id="toast-employee-message-error">Error updating password.</span>
</div>


<div class="md:pl-30 mt-14 bg-gray-200 h-full md:pr-4">
    <div class="pt-5">
        <div class="flex flex-row gap-4 relative py-2">
            <div class="w-full">
                <!-- Wrapper -->
                <div class="bg-gray-100">
                    <!-- Card Container -->
                    <div class="rounded overflow-hidden shadow-sm shadow-gray-100 bg-white relative">
                        <!-- Cover Image -->
                        <div class="relative ">
                            <img src="{{ asset('dashboard/assets/img/profile-cover.jpg') }}" alt="Cover"
                                class="w-full object-cover rounded-t-lg h-24 md:h-40">

                            <div class="px-3 md:px-5 flex justify-between items-center">
                                <div class="flex -mt-10 p">
                                    <!-- Avatar Image (Positioned to Overlap Cover) -->
                                    <div class="z-50 relative">

                                        @if ($employees->profile_picture)

                                               <img class="h-18 w-18 md:w-26 md:h-26 rounded-full border-2 border-white shadow-lg "
                                            src="{{ asset('storage/employees/'.$employees->profile_picture) }}" alt="Avatar">

                                        @else

                                               <img class="h-18 w-18 md:w-26 md:h-26 rounded-full border-2 border-white shadow-lg "
                                            src="{{ asset('dashboard/assets/img/user_avatar.jpg') }}" alt="Avatar">

                                        @endif


                                     

                                        <span
                                            class="flex  absolute right-0 bottom-10 sm:bottom-16 md:bottom-10 h-4 w-4 rounded-full border border-white bg-green-500"></span>
                                    </div>
                                    <div class="pl-3 pt-12 pb-2 md:pt-14 md:pb-4 h-26 md:h-32">
                                        <h2 class="text-lg md:text-2xl font-bold">{{ $employees->name }}</h2>
                                        <p class="text-sm text-gray-600 font-semibold">{{ $employees->designation->name }}</p>
                                    </div>
                                </div>

                                @if ($users->role_id===1 || $users->role_id===3 || $employees->id===$users->id)

                                <div>
                                    <a href="{{ route('edit.employee.details',$employees->id) }}"
                                        class="px-3 py-2 hover:text-white hover:bg-blue-500 rounded-md border-2 border-blue-500 text-blue-500 font-semibold">Edit
                                        Profile</a>
                                </div>
                                    
                                @endif

                             
                            </div>

                        </div>

                        <!-- Content below avatar -->

                    </div>
                </div>
                <!-- Navigation -->
                <div class="bg-white shadow-sm shadow-gray-100  ">
                    <div class="rounded-lg w-full">
                        <!-- Tabs Navigation -->
                        <div class="flex gap-2">
                            <button class="tab-button text-blue-500 text-md m-0 font-semibold py-3 w-40 "
                                data-tab="overview">Profile Analytic</button>
                            <button class="tab-button text-slate-500 py-3 text-md font-semibold w-32 m-0"
                                data-tab="task">Task</button>
                        
                        </div>
                    </div>
                </div>

                <!-- Tab Content -->
                <div class=" ">
                    <div id="overview" class="tab-content hidden  rounded-sm ">
                        <div class="grid md:grid-cols-2 gap-3 px-2 md:p-0">
                            <div class="mt-5 bg-white shadow-md shadow-gray-100 rounded">
                                <div class="border-b-1 bg-gradient-to-l from-blue-200 to-blue-600 rounded-t-md border-gray-300 border-dashed py-3 px-3 flex ">
                                    <h2 class="font-bold text-lg text-white">
                                        About Me
                                    </h2>
                                </div>
                                <div class="p-4 flex flex-col gap-y-3">

                                  

                                    <div class="grid grid-cols-2 md:grid-cols-3 gap-2">

                                        <div class="group flex gap-2 items-center bg-gradient-to-r from-blue-300 to-blue-100 px-2 py-2 rounded-md  transform transition-all duration-300 hover:scale-105 hover:shadow-md">
                                            <!-- Icon with animation on hover -->
                                            <div class="bg-blue-200 h-10 w-10 flex justify-center items-center rounded-full transition-all duration-300 transform group-hover:scale-110 group-hover:rotate-6">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4 fill-blue-600 transition-transform duration-300">
                                                    <path d="M4 22C4 17.5817 7.58172 14 12 14C16.4183 14 20 17.5817 20 22H18C18 18.6863 15.3137 16 12 16C8.68629 16 6 18.6863 6 22H4ZM12 13C8.685 13 6 10.315 6 7C6 3.685 8.685 1 12 1C15.315 1 18 3.685 18 7C18 10.315 15.315 13 12 13ZM12 11C14.21 11 16 9.21 16 7C16 4.79 14.21 3 12 3C9.79 3 8 4.79 8 7C8 9.21 9.79 11 12 11Z"></path>
                                                </svg>
                                            </div>

                                            <!-- Text content -->
                                            <div class="flex flex-col">
                                                <h4 class="text-sm font-bold uppercase text-blue-800">Employee Id
                                                </h4>
                                                <p class="text-xs font-semibold text-gray-700">{{ $employees->employee_id }}</p>
                                            </div>
                                        </div>

                                        <div class="group flex gap-3 items-center bg-gradient-to-r from-red-300 to-red-100 px-2 py-2 rounded-lg  transform transition-all duration-300 ease-in-out hover:scale-[1.03] hover:shadow-md">
                                            <!-- Icon with animation on hover -->
                                            <div class="bg-red-200 h-10 w-14 flex justify-center items-center rounded-full transition-transform duration-300 ease-in-out transform group-hover:scale-110 group-hover:rotate-6">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-red-500 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M2.24283 6.85435L11.4895 1.3086C11.8062 1.11865 12.2019 1.11872 12.5185 1.30878L21.7573 6.85433C21.9079 6.9447 22 7.10743 22 7.28303V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V7.28315C2 7.10748 2.09218 6.94471 2.24283 6.85435ZM4 8.13261V19H20V8.13214L12.0037 3.33237L4 8.13261ZM12.0597 13.6983L17.3556 9.23532L18.6444 10.7647L12.074 16.3017L5.36401 10.7717L6.63599 9.2283L12.0597 13.6983Z"></path>
                                                </svg>
                                            </div>

                                            <!-- Text content -->
                                            <div class="flex flex-col break-words whitespace-normal overflow-hidden">
                                                <h4 class="text-sm font-bold uppercase text-red-800">Email</h4>
                                                <p class="text-xs font-semibold text-gray-700 break-all">
                                                    {{ $employees->email  }}</p>
                                            </div>
                                        </div>

                                        <div class="group flex gap-3 items-center bg-gradient-to-r from-teal-300 to-teal-100 px-2 py-2 rounded-lg  transform transition-all duration-300 ease-in-out hover:scale-[1.03] hover:shadow-md">
                                            <!-- Icon with animation on hover -->
                                            <div class="bg-teal-200 h-10 w-10 flex justify-center items-center rounded-full transition-transform duration-300 ease-in-out transform group-hover:scale-110 group-hover:rotate-6">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-teal-500 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M9.36556 10.6821C10.302 12.3288 11.6712 13.698 13.3179 14.6344L14.2024 13.3961C14.4965 12.9845 15.0516 12.8573 15.4956 13.0998C16.9024 13.8683 18.4571 14.3353 20.0789 14.4637C20.599 14.5049 21 14.9389 21 15.4606V19.9234C21 20.4361 20.6122 20.8657 20.1022 20.9181C19.5723 20.9726 19.0377 21 18.5 21C9.93959 21 3 14.0604 3 5.5C3 4.96227 3.02742 4.42771 3.08189 3.89776C3.1343 3.38775 3.56394 3 4.07665 3H8.53942C9.0611 3 9.49513 3.40104 9.5363 3.92109C9.66467 5.54288 10.1317 7.09764 10.9002 8.50444C11.1427 8.9484 11.0155 9.50354 10.6039 9.79757L9.36556 10.6821ZM6.84425 10.0252L8.7442 8.66809C8.20547 7.50514 7.83628 6.27183 7.64727 5H5.00907C5.00303 5.16632 5 5.333 5 5.5C5 12.9558 11.0442 19 18.5 19C18.667 19 18.8337 18.997 19 18.9909V16.3527C17.7282 16.1637 16.4949 15.7945 15.3319 15.2558L13.9748 17.1558C13.4258 16.9425 12.8956 16.6915 12.3874 16.4061L12.3293 16.373C10.3697 15.2587 8.74134 13.6303 7.627 11.6707L7.59394 11.6126C7.30849 11.1044 7.05754 10.5742 6.84425 10.0252Z"></path>
                                                </svg>
                                            </div>

                                            <!-- Text content -->
                                            <div class="flex flex-col break-words whitespace-normal overflow-hidden">
                                                <h4 class="text-sm font-bold uppercase text-teal-800">Phone</h4>
                                                <p class="text-xs font-semibold text-gray-700 break-all">{{ $employees->mobile_num }}</p>
                                            </div>
                                        </div>
                                        <div class="group flex gap-2 items-center bg-gradient-to-r from-purple-300 to-purple-100 px-2 py-2 rounded-md  transform transition-all duration-300 ease-in-out hover:scale-[1.03] hover:shadow-md">
                                            <div class="bg-purple-200 h-10 w-10 flex justify-center items-center rounded-full transition-transform duration-300 transform group-hover:scale-110 group-hover:rotate-6">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-purple-500" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M9 1V3H15V1H17V3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3H7V1H9ZM20 11H4V19H20V11ZM7 5H4V9H20V5H17V7H15V5H9V7H7V5Z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div class="flex flex-col break-words whitespace-normal overflow-hidden">
                                                <h4 class="text-sm font-bold uppercase text-purple-800">Date of
                                                    Birth</h4>
                                                <p class="text-xs font-semibold text-gray-700 break-all">{{ $employees->birth_date }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="group flex gap-2 items-center bg-gradient-to-r from-orange-300 to-orange-100 px-2 py-2 rounded-md  transform transition-all duration-300 ease-in-out hover:scale-[1.03] hover:shadow-md">
                                            <div class="bg-orange-200 h-10 w-10 flex justify-center items-center rounded-full transition-transform duration-300 transform group-hover:scale-110 group-hover:rotate-6">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-orange-500" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M9 1V3H15V1H17V3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3H7V1H9ZM20 10H4V19H20V10ZM15.0355 11.136L16.4497 12.5503L11.5 17.5L7.96447 13.9645L9.37868 12.5503L11.5 14.6716L15.0355 11.136ZM7 5H4V8H20V5H17V6H15V5H9V6H7V5Z">
                                                    </path>
                                                </svg>
                                            </div>
                                            <div class="flex flex-col break-words whitespace-normal overflow-hidden">
                                                <h4 class="text-sm font-bold uppercase text-orange-800">Joining Date
                                                </h4>
                                                <p class="text-xs font-semibold text-gray-700 break-all">{{ $employees->joining_date }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="group flex gap-3 items-center bg-gradient-to-r from-rose-300 to-rose-100 px-2 py-2 rounded-lg  transform transition-all duration-300 ease-in-out hover:scale-[1.03] hover:shadow-md">
                                            <!-- Icon with animation on hover -->
                                            <div class="bg-rose-200 h-10 w-10 flex justify-center items-center rounded-full transition-transform duration-300 ease-in-out transform group-hover:scale-110 group-hover:rotate-6">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-rose-500 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M17 2V4H20C20.5523 4 21 4.44772 21 5V21C21 21.5523 20.5523 22 20 22H4C3.44772 22 3 21.5523 3 21V5C3 4.44772 3.44772 4 4 4H7V2H17ZM7 6H5V20H19V6H17V8H7V6ZM13 11V13H15V15H12.999L13 17H11L10.999 15H9V13H11V11H13ZM15 4H9V6H15V4Z"></path>
                                                </svg>
                                            </div>

                                            <!-- Text content -->
                                            <div class="flex flex-col break-words whitespace-normal overflow-hidden">
                                                <h4 class="text-sm font-bold uppercase text-rose-800">Blood Group
                                                </h4>
                                                <p class="text-xs font-semibold text-gray-700 break-all">{{ $employees->blood_group }}</p>
                                            </div>
                                        </div>
                                       
                                        <div class="group flex gap-3 items-center bg-gradient-to-r from-cyan-300 to-cyan-100 px-2 py-2 rounded-lg  transform transition-all duration-300 ease-in-out hover:scale-[1.03] hover:shadow-md">
                                            <!-- Icon with hover animation -->
                                            <div class="bg-cyan-200 h-10 w-10 flex justify-center items-center rounded-full transition-transform duration-300 ease-in-out transform group-hover:scale-110 group-hover:rotate-6">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-cyan-500 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M6 19H18V9.15745L12 3.7029L6 9.15745V19ZM19 21H5C4.44772 21 4 20.5523 4 20V11L1 11L11.3273 1.6115C11.7087 1.26475 12.2913 1.26475 12.6727 1.6115L23 11L20 11V20C20 20.5523 19.5523 21 19 21ZM7.5 13H9.5C9.5 14.3807 10.6193 15.5 12 15.5C13.3807 15.5 14.5 14.3807 14.5 13H16.5C16.5 15.4853 14.4853 17.5 12 17.5C9.51472 17.5 7.5 15.4853 7.5 13Z">
                                                    </path>
                                                </svg>
                                            </div>

                                            <!-- Text content -->
                                            <div class="flex flex-col break-words whitespace-normal overflow-hidden">
                                                <h4 class="text-sm font-bold uppercase text-cyan-800">Department
                                                </h4>
                                                <p class="text-xs font-semibold text-gray-700 break-all">{{ $employees->department->name }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="group flex gap-3 items-center bg-gradient-to-r from-indigo-300 to-indigo-100 px-2 py-2 rounded-lg  transform transition-all duration-300 ease-in-out hover:scale-[1.03] hover:shadow-md">
                                            <!-- Icon with animation -->
                                            <div class="bg-indigo-200 h-10 w-10 flex justify-center items-center rounded-full transition-transform duration-300 ease-in-out transform group-hover:scale-110 group-hover:rotate-6">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-indigo-500 transition-transform duration-300" viewBox="0 0 24 24" fill="currentColor">
                                                    <path d="M11 15.9339C7.33064 15.445 4.5 12.3031 4.5 8.5C4.5 4.35786 7.85786 1 12 1C16.1421 1 19.5 4.35786 19.5 8.5C19.5 12.3031 16.6694 15.445 13 15.9339V18H18V20H13V24H11V20H6V18H11V15.9339ZM12 14C15.0376 14 17.5 11.5376 17.5 8.5C17.5 5.46243 15.0376 3 12 3C8.96243 3 6.5 5.46243 6.5 8.5C6.5 11.5376 8.96243 14 12 14Z">
                                                    </path>
                                                </svg>
                                            </div>

                                            <!-- Text content -->
                                            <div class="flex flex-col break-words whitespace-normal overflow-hidden">
                                                <h4 class="text-sm font-bold uppercase text-indigo-800">Gender</h4>
                                                <p class="text-xs font-semibold text-gray-700 break-all">{{ $employees->gender }}</p>
                                            </div>
                                        </div>
                                        <div class="group flex gap-2 items-center bg-gradient-to-r from-green-300 to-green-100 px-3 py-2 rounded-md  transform transition-all duration-300 ease-in-out hover:scale-[1.03] hover:shadow-md">
                                            <div class="bg-green-200 h-10 w-10 flex justify-center items-center rounded-full transition-transform duration-300 transform group-hover:scale-110 group-hover:rotate-6">
                                               
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 fill-green-500" viewBox="0 0 24 24" fill="currentColor"><path d="M5.23379 7.72989C6.65303 5.48625 9.15342 4 12.0002 4C14.847 4 17.3474 5.48625 18.7667 7.72989L20.4569 6.66071C18.6865 3.86199 15.5612 2 12.0002 2C8.43928 2 5.31393 3.86199 3.54356 6.66071L5.23379 7.72989ZM12.0002 20C9.15342 20 6.65303 18.5138 5.23379 16.2701L3.54356 17.3393C5.31393 20.138 8.43928 22 12.0002 22C15.5612 22 18.6865 20.138 20.4569 17.3393L18.7667 16.2701C17.3474 18.5138 14.847 20 12.0002 20ZM12 8C12.5523 8 13 8.44772 13 9C13 9.55228 12.5523 10 12 10C11.4477 10 11 9.55228 11 9C11 8.44772 11.4477 8 12 8ZM12 12C13.6569 12 15 10.6569 15 9C15 7.34315 13.6569 6 12 6C10.3431 6 9 7.34315 9 9C9 10.6569 10.3431 12 12 12ZM12 15C10.8954 15 10 15.8954 10 17H8C8 14.7909 9.79086 13 12 13C14.2091 13 16 14.7909 16 17H14C14 15.8954 13.1046 15 12 15ZM3 11C2.44772 11 2 11.4477 2 12C2 12.5523 2.44772 13 3 13C3.55228 13 4 12.5523 4 12C4 11.4477 3.55228 11 3 11ZM0 12C0 10.3431 1.34315 9 3 9C4.65685 9 6 10.3431 6 12C6 13.6569 4.65685 15 3 15C1.34315 15 0 13.6569 0 12ZM20 12C20 11.4477 20.4477 11 21 11C21.5523 11 22 11.4477 22 12C22 12.5523 21.5523 13 21 13C20.4477 13 20 12.5523 20 12ZM21 9C19.3431 9 18 10.3431 18 12C18 13.6569 19.3431 15 21 15C22.6569 15 24 13.6569 24 12C24 10.3431 22.6569 9 21 9Z"></path></svg>
                                            </div>
                                            <div class="flex flex-col break-words whitespace-normal overflow-hidden">
                                                <h4 class="text-sm font-bold uppercase text-green-800">Position</h4>
                                                <p class="text-xs font-semibold text-gray-700 break-all">{{ $employees->designation->name }}</p>
                                            </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            <div class=" sm:mt-5 lg:mt-5 xl:mt-5 bg-white shadow-md shadow-gray-100 rounded">

                                <div
                                    class="border-b-1 bg-gradient-to-l from-blue-200 to-blue-600 rounded-t-md border-gray-300 border-dashed py-2.5 px-3 flex justify-between items-center">
                                    <h2 class="font-bold text-lg text-white">
                                        On-Going Projects
                                    </h2>
                                    <a href="{{ route('projects') }}"
                                        class="relative inline-block px-4 py-2 text-white font-semibold text-xs  
          border border-white/90 hover:border-white z-10  inset-0 
          bg-gradient-to-r from-blue-400 to-blue-600 
          rounded-md transition-all duration-300 
          hover:scale-105">View
                                        All</a>
                                </div>
                                <!-- Employee Table -->
                                <div class="text-black ">

                                    <table class="w-full p-0 text-left">

                                        <tbody class="text-gray-700 text-sm overflow-y-scroll h-48">
                                            @forelse ($projects as $project)
                                                <tr class="hover:bg-gray-50 flex items-center justify-between border-b-1 border-gray-200 border-dashed">
                                                    <td class="p-2 text-md font-semibold text-gray-800 hover:text-blue-500">
                                                        <a href="{{ route('project.details',$project->id) }}">
                                                            <div class="flex gap-2 items-center justify-start">
                                                                <div class="border border-gray-200 shadow shadow-gray-100 p-1 rounded-md">
                                                                    <img src="{{ asset('storage/clients/'.$project->client->logo) }}" alt=""
                                                                         class="w-12 h-10 object-contain rounded-lg p-0.5">
                                                                </div>
                                                                <h3 class="capitalize font-bold text-md">the {{ $project->project_title }}</h3>
                                                            </div>
                                                        </a>
                                                    </td>
                                                    <td class="p-2 text-sm font-semibold text-gray-800/80">
                                                        <div>{{ $project->client->name }}</div>
                                                    </td>
                                                    <td class="p-2">
                                                        <div class="text-sm text-gray-800/70 font-semibold whitespace-nowrap">
                                                            {{ $project->start_date }}
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($project->end_date->isPast())
                                                            <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full mr-2">
                                                                {{ $project->end_date->diffForHumans() }} (Overdue)
                                                            </span>
                                                        @else
                                                            <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full mr-2">
                                                                {{ $project->end_date->diffForHumans() }} remaining
                                                            </span>
                                                        @endif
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

                        </div>
                        <div class="grid md:grid-cols-2 gap-3 px-2 md:p-0">
                            <div class="mt-3 bg-white shadow shadow-gray-100 rounded-sm ">
                                <div
                                    class="border-b-1 bg-gradient-to-l from-blue-200 to-blue-600 rounded-t-md border-gray-300 border-dashed py-2.5 px-3 flex justify-between items-center">
                                    <h2 class="font-bold text-lg text-white">
                                        Personal Feed
                                    </h2>
                                    <a href="{{ route('dashboard.feed') }}"
                                        class="prelative inline-block px-4 py-2 text-white font-semibold text-xs  
          border border-white/90 hover:border-white z-10  inset-0 
          bg-gradient-to-r from-blue-400 to-blue-600 
          rounded-md transition-all duration-300 
          hover:scale-105">View
                                        All</a>
                                </div>
                                <div class="p-4 grid grid-cols-row gap-y-3 overflow-y-scroll h-96">
                            
                                @forelse ($feeds as $feed)

                                    <div
                                         class="relative break-words  card rounded-lg border border-gray-200  flex flex-col lg:flex-row">

                                        <div class="flex w-full grow flex-col p-4 sm:px-5">
                                            <div
                                                class="-mt-2 flex items-center justify-between ltr:-mr-1.5 rtl:-ml-1.5">

                                                <div class="-mr-1.5 flex space-x-1 ">
                                                    <div class="relative inline-block text-left"
                                                        data-headlessui-state=""></div>
                                                </div>
                                            </div>
                                            <div>
                                        </div>

                                        <p class="mt-1 line-clamp-3 text-sm font-semibold text-gray-500">  @php
                                            $cleanContent = preg_replace('/<br\s*\/?>/i', '[BR]', $feed->content);
                                            $cleanContent = nl2br($cleanContent);
                                            $cleanContent = str_replace('[BR]', '<br />', $cleanContent);
                                        @endphp
                                        {!! $cleanContent !!}   
                                        </p>


                                        @if ($feed->images)
                                        @php
                                            $images = explode(',', $feed->images);
                                        @endphp
                                        <div class="feed-images flex flex-wrap gap-2 mt-4 mb-4">
                                            @foreach ($images as $image)
                                                <figure class="max-w-lg">
                                                    <img class="w-32 object-contain h-32 rounded-lg" src="{{ asset('storage/images/' . $image) }}" alt="Feed Image">
                                                </figure>
                                            @endforeach
                                        </div>
                                        @endif
                        
                                        @if ($feed->docs)
                                            <div class="flex gap-1">
                                                <p class="text-gray-700 font-medium">File:</p>
                                                <span class="flex justify-center text-gray-600 font-normal">
                                                    <svg class="h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                        <path d="M3 8L9.00319 2H19.9978C20.5513 2 21 2.45531 21 2.9918V21.0082C21 21.556 20.5551 22 20.0066 22H3.9934C3.44476 22 3 21.5501 3 20.9932V8ZM10 3.5L4.5 9H10V3.5Z"></path>
                                                    </svg>
                                                    <a href="{{ asset('storage/docs/' . $feed->docs) }}" class="text-blue-500"  download>{{ $feed->docs }}</a>
                                                </span>
                                            </div>
                                        @endif
                        
                                        @if ($feed->pdfs)
                                            <div class="flex gap-1">
                                                <p class="text-gray-700 font-medium ">PDF:</p>
                                                <span class="flex justify-center text-gray-600 font-normal">
                                                    <svg class="h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                                                        <path d="M3 8L9.00319 2H19.9978C20.5513 2 21 2.45531 21 2.9918V21.0082C21 21.556 20.5551 22 20.0066 22H3.9934C3.44476 22 3 21.5501 3 20.9932V8ZM10 3.5L4.5 9H10V3.5Z"></path>
                                                    </svg>
                                                    <a href="{{ asset('storage/pdfs/' . $feed->pdfs) }}" class="text-blue-500" download>{{ $feed->pdfs }}</a>
                                                </span>
                                            </div>
                                        @endif
                        
                                        @if ($feed->tagMembers)
                                        <div class="">
                                            {{-- <p class="text-gray-700 font-medium right-2">Tag Member:</p> --}}
                                            @foreach ($feed->tagMembers as $tagMember)
                                                <span class="text-gray-800 font-bold">{{ '#'.$tagMember->user->name }}</span>
                                            @endforeach
                                        </div>
                                        @endif
                                        <div class="mt-4 grow">
                                            <div class="flex items-center text-xs"><a href="##"
                                                    class="flex min-w-0 items-center space-x-2 hover:text-gray-800 ">
                                                    <div class="avatar relative inline-flex shrink-0"
                                                        style="height: 1.5rem; width: 1.5rem;"><img
                                                            class="avatar-image avatar-display relative h-full w-full before:absolute before:inset-0 before:rounded-[inherit] before:bg-gray-150 "
                                                            alt="John Doe" loading="lazy"
                                                            src="{{ asset('storage/employees/'.$feed->user->profile_picture) }}"></div><span
                                                        class="truncate">{{ $feed->user->name }}</span>
                                                </a>
                                                <div
                                                    class="mx-3 my-1 w-px self-stretch bg-gray-200 ">
                                                </div><span
                                                    class="shrink-0 text-gray-400 ">{{ $feed->feed_time }}</span>
                                            </div>
                                        </div>
                                       </div>
                                    </div>

                                @empty

                                <div class="flex flex-col items-center justify-center">
                                    <img src="{{ asset('dashboard/assets/img/project-svg.svg') }}" alt="No projects" class="w-24 h-24 mb-3">
                                    <p class="text-md font-semibold">No Feed to display</p>
                                </div>
                                
                                @endforelse

                                </div>
                            </div>
                            <div class="grid grid-cols-1 gap-3 mt-3">
                                <div class=" bg-white shadow shadow-gray-100  rounded-sm">
                                    <div class="border-b-1 bg-gradient-to-l from-blue-200 to-blue-600 rounded-t-md border-gray-300 border-dashed py-3 px-3 flex ">
                                        <h2 class="font-bold text-lg text-white">
                                            My Team
                                        </h2>
                                    </div>
                                    <div class="flex flex-col h-96 overflow-y-scroll">
                                       
                                        <div class="grid md:grid-cols-2 p-5 gap-3 items-center bg-gradient-to-b from-whiteto-white">
                                           
                                            @foreach ($teammembers as $team)
                                            
                                             <div class="flex justify-center items-center rounded-lg ">
                                                <div class="bg-gradient-to-br from-[#A3D8FF] to-[#3B82F6] p-6 rounded-lg w-72 text-center shadow-lg transition-transform duration-300 hover:scale-105">
                                                    <div class="relative w-24 h-24 mx-auto">
                                                        <img src="{{ asset('storage/employees/'.$team->profile_picture) }}" alt="Profile" class="rounded-full w-full h-full object-cover border-4 border-white shadow-md">
                                                        <div class="absolute bottom-0 right-0 bg-white p-1.5 rounded-full border-2 border-blue-400">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-blue-500" viewBox="0 0 20 20" fill="currentColor">
                                                                <path d="M15.414 2.586a2 2 0 00-2.828 0l-1.586 1.586 2.828 2.828 1.586-1.586a2 2 0 000-2.828zM10 6.414L3 13.414V17h3.586l7-7L10 6.414z"></path>
                                                            </svg>
                                                        </div>
                                                    </div>
                                                    <h2 class="text-white text-lg font-bold mt-2">{{ $team->name }}</h2>
                                                    <div class="inline-block mt-2 px-4 py-1 bg-blue-600 border border-white/70 text-white font-bold text-sm rounded-full transition duration-300">
                                                        {{ $team->designation->name }}
                                                    </div>
                                                </div>
                                            </div>


                                            @endforeach

                                           
                                            
                                        </div>

                                    </div>

                                </div>
                               
                            </div>
                        </div>
                    </div>
                    <!-- tab content -->
                    <div id="task" class="tab-content hidden mt-5">
                        <div>
                            <div>
                                <div class="w-full ">
                                    <!-- Project Content Sections -->
                                    <div id="project1" class="project-content pb-4 rounded-lg ">
                                        <div>
                                            <div
                                                class="h-20 border-b border-dashed border-gray-400 p-4 bg-white flex justify-between items-center">
                                                <div>
                                                <h2 class="text-xl font-bold text-gray-800"> Manage Your Tasks
                                                    </h2>
                                                </div>
                                            </div>
                                            <!-- Employee Table -->
                                            <div class="text-black overflow-x-auto shadow-sm shadow-gray-200 mt-5">

                                                <table class="w-full p-0 text-left" id="example">
                                                    <thead class="h-12 text-xs text-gray-800 capitalize">
                                                        <tr class="font-medium  text-gray-700 ">
                                                            <th
                                                                class=" border-gray-800/7 font-bold text-[15px] px-3">
                                                                Project Name</th>
                                                            <th
                                                                class=" border-gray-800/7 font-bold text-[15px] px-3">
                                                                Client</th>
                                                            <th
                                                                class=" border-gray-800/7 font-bold text-[15px] px-3">
                                                                Status</th>

                                                            <th class=" border-gray-800/7 font-bold text-[15px] px-3">Priority</th>

                                                            <th
                                                                class=" border-gray-800/7 font-bold text-[15px] px-3">
                                                                Start Date</th>
                                                            <th
                                                                class=" border-gray-800/7 font-bold text-[15px] px-3">
                                                                End Date</th>
                                                           
                                                        </tr>

                                                    </thead>
                                                    <tbody
                                                        class="text-gray-700 text-sm bg-white  hover:bg-gray-50 ">
                                                        @foreach ($tasks as $task)
                                                        <tr
                                                        class="border-t-[1px] border-gray-200  hover:bg-gray-50 h-16">

                                                        <td
                                                            class="p-3 text-md font-semibold text-gray-800 hover:text-blue-500 ">
                                                            <a href="#">
                                                                <div
                                                                    class="open-modal-userprofile flex gap-2 items-center justify-start " data-task-id="{{ $task->id }}">
                                                                    <div
                                                                        class="border border-gray-200 shadow shadow-gray-100 p-1 rounded-md">
                                                            <img src="{{ asset('storage/clients/'.$task->client->logo) }}"
                                                                            alt="" srcset=""
                                                                            class="w-12 h-10 object-contain rounded-lg p-0.5">
                                                                    </div>

                                                                    <h3
                                                                        class="capitalize font-bold text-[16px]">
                                                                      {{ $task->name }}
                                                                    </h3>
                                                                </div>
                                                            </a>
                                                        </td>
                                                        <td
                                                            class="p-3 text-md font-semibold text-gray-800/80  ">

                                                            <div class=" ">
                                                             {{ $task->client->name }}
                                                            </div>
                                                        </td>
                                                        <td
                                                            class="p-3 text-md font-semibold text-gray-800/80  ">

                                                            <div
                                                                class=" rounded-full border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent text-blue-500 bg-blue-500/30 hover:text-blue-500 capitalize">
                                                                {{ $task->status }}
                                                            
                                                            </div>
                                                        </td>

                                                        <td class="p-3 ">
                                                            <div class="rounded-full border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent 
                                                            text-white {{ $task->priority === 'High' ? 'bg-red-500' : ($task->priority === 'Medium' ? 'bg-yellow-500' : 'bg-green-500') }}">
                                                                {{ $task->priority }}
                                                            </div>
                                                        </td>
                                                      
                                                        <td class="p-3 text-center">
                                                            <div
                                                                class="text-md text-gray-800/70  font-bold whitespace-nowrap">
                                                                {{ $task->start_date }}
                                                            </div>
                                                        </td>
                                                        <td class="p-3   ">
                                                          
                                                                {{-- {{ $task->start_date }} --}}

                                                                @if ($task->end_date->isPast())
                                               
                                                                <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full mr-2">{{ $task->end_date->diffForHumans() }} (Overdue)</span>
                                                                
                                                                    @else
                                                                
                                                                    <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full mr-2">{{ $task->end_date->diffForHumans() }} remaining</span>
                                                                
                                                                    @endif
                                                            
                                                        </td>

                                                    </tr>
                                                    @endforeach
                                                       

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!-- Project Task Modal -->
                            <div class="bg-gray-100 flex items-center justify-center ">
                                <!-- Overlay -->
                                <div id="modalOverlayUserProfile" class="fixed inset-0 bg-slate-500/70 hidden z-40"></div>
                                <!-- Modal -->
                                <div id="projectModalUserProfile"
                                    class="fixed top-0 right-0 w-full max-w-xl h-full bg-white shadow-lg transform translate-x-full transition-transform duration-300 ease-in-out z-50">
                                    <div class=" flex flex-col h-full relative">
                                        <!-- Close Button (Top-Right) -->
                                        <button id="closeModalUserProfile"
                                            class="absolute top-2 right-4 px-3 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                                            ⛌
                                        </button>
                                        <div>
                                            <div>
                                                <div>
                                                   
                                                </div>
                                                <div class="grid grid-cols-1 ">
                                                    <div class="flex flex-col ">
                                                        <div
                                                            class="border-b border-gray-500/10 px-5 flex justify-start flex-col">
                                                            <div
                                                                class="h-full min-h-24 flex justify-start items-center ">
                                                                <div class="flex flex-col ">
                                                                    <div class="flex flex-col items-baseline gap-2">
                                                                        <h4 class="text-2xl font-semibold">
                                                                            Task Name : <span class="text-xl font-semibold" id="profile-modal-task-title"></span>
                                                                        </h4>
                                                                      
                                                                         <div>
                                                                            <p>Desc : <span class="font-light" id="profile-modal-task-desc"></span></p>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="grid grid-cols-3 gap-3 p-5">

                                                            <div class="flex flex-col gap-2">
                                                                <div class="flex justify-start items-center gap-2">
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
                                                                    <div class="text-md font-semibold">
                                                                        Assigned</div>
                                                                </div>
                                                                <div>
                                                                    <div class="flex items-center gap-3">
                                                                        <div id="profile-task-assignees-individual" class="relative w-max-content flex -space-x-3 avatarGroup items-center"></div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="flex flex-col gap-2">
                                                                <div class="flex justify-start items-center gap-2">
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
                                                                    <div class="text-md font-semibold">
                                                                        Priority</div>
                                                                </div>
                                                                <div>
                                                                    <div class="flex items-center gap-3">
                                                                        <h4
                                                                            class="text-gray-500 font-semibold text-sm" id="profile-modal-task-priority">
                                                                            High</h4>
                                                                    </div>
                                                                </div>
                                                            </div>



                                                            <div class="flex flex-col gap-2">
                                                                <div class="flex justify-start items-center gap-2">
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
                                                                    <div class="text-md font-semibold">
                                                                        Status</div>
                                                                </div>
                                                                <div>
                                                                    <div class="flex items-center gap-3">
                                                                     <h4 class="text-gray-500 font-semibold text-sm" id="profile-modal-task-status">
                                                                    </h4>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                         

                                                        </div>
                                                        <div class="grid grid-cols-3 gap-3 pb-5 px-5">

                                                            <div class="flex flex-col gap-2">
                                                                <div class="flex justify-start items-center gap-2">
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
                                                                    <div class="text-md font-semibold">
                                                                       Start Date</div>
                                                                </div>
                                                                <div>
                                                                    <div
                                                                        class="text-gray-500 font-semibold text-sm" id="profile-modal-task-start-date">
                                                                      
                                                                    </div>
                                                                </div>
                                                            </div>


                                                            <div class="flex flex-col gap-2">
                                                                <div class="flex justify-start items-center gap-2">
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
                                                                    <div class="text-md font-semibold">
                                                                       End Date</div>
                                                                </div>
                                                                <div>
                                                                    <div
                                                                        class="text-gray-500 font-semibold text-sm" id="profile-modal-task-end-date">
                                                                      
                                                                    </div>
                                                                    
                                                                </div>
                                                            </div>

                                                         

                                                        </div>
                                                        <div
                                                        class="border-b border-gray-500/10  flex justify-start flex-col">
                                                        <div
                                                            class="flex justify-start items-center border-b border-gray-500/20 p-5">
                                                            <div class="flex flex-col">
                                                                <div class="flex justify-start items-center gap-2">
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
                                                                            Subtask Tracking
                                                                        </h2>

                                                                    </div>
                                                                </div>

                                                            </div>
                                                        </div>
                                                       
                                                      
                                                        <div id="profile-task-comments" class="h-6/10 overflow-y-scroll flex flex-col mt-4">
                                                            <!-- Comment blocks go here -->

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
        const modalTasks = document.getElementById("projectModalUserProfile");
        const overlayTasks = document.getElementById("modalOverlayUserProfile");
        const closeModalTasks = document.getElementById("closeModalUserProfile");
    
        document.querySelectorAll(".open-modal-userprofile").forEach((element) => {
            element.addEventListener("click", function (event) {
                event.preventDefault(); 


                const taskId = this.getAttribute("data-task-id");

                modalTasks.classList.remove("translate-x-full");
                overlayTasks.classList.remove("hidden"); // Show overlay


                 // Fetch task + project data via AJAX
         
                 fetch(`/get-task-details/${taskId}`)
                .then((res) => res.json())
                .then((data) => {

                    // Fill in modal fields
                    document.getElementById("profile-modal-task-title").textContent = data.task.name;
                    document.getElementById("profile-modal-task-desc").textContent = data.task.desc;
                    document.getElementById("profile-modal-task-status").textContent = data.task.status;
                    document.getElementById("profile-modal-task-priority").textContent = data.task.priority;
                    document.getElementById("profile-modal-task-start-date").textContent = data.task.start_date;
                    // document.getElementById("profile-modal-task-end-date").textContent = data.task.end_date;

                    const endDate = data.task.end_date; 
                    const statusContainer = document.getElementById("profile-modal-task-end-date");
                    
                    const dueDate = dayjs(endDate);
                    const now = dayjs();

                    let statusHTML = "";

                    if (dueDate.isBefore(now)) {
                        statusHTML = `
                            <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full mr-2">
                                ${dueDate.fromNow()} (Overdue)
                            </span>`;
                    } else {
                        statusHTML = `
                            <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full mr-2">
                                ${dueDate.fromNow(true)} remaining
                            </span>`;
                    }

                    // Inject into your status container
                    statusContainer.innerHTML = statusHTML;




                    const assigneesContainer = document.getElementById("profile-task-assignees-individual");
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


                    const commentContainer = document.getElementById("profile-task-comments");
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
                    // alert("Failed to load task/project data.");
                });






            });
        });
    
        // Close modal when clicking the button
        closeModalTasks.addEventListener("click", function () {
            modalTasks.classList.add("translate-x-full");
            overlayTasks.classList.add("hidden"); // Hide overlay
        });
    
        // Close modal when clicking on the overlay
        overlayTasks.addEventListener("click", function () {
            modalTasks.classList.add("translate-x-full");
            overlayTasks.classList.add("hidden"); // Hide overlay
        });
    });

</script>




@if (session('success'))
    <script>
        // Success Toast
        const successToast = document.getElementById('toast-employee-password-success');
        const successMessage = document.getElementById('toast-employee-message-success');
        
        // Set the success message dynamically from the session
        successMessage.innerText = "{{ session('success') }}";
        
        // Show the success toast
        successToast.classList.remove('hidden');
        
        // Hide the success toast after 3 seconds
        setTimeout(() => {
            successToast.classList.add('hidden');
        }, 3000);
    </script>
@endif

@if (session('error'))
    <script>
        // Error Toast
        const errorToast = document.getElementById('toast-employee-password-error');
        const errorMessage = document.getElementById('toast-employee-message-error');
        
        // Set the error message dynamically from the session
        errorMessage.innerText = "{{ session('error') }}";
        
        // Show the error toast
        errorToast.classList.remove('hidden');
        
        // Hide the error toast after 3 seconds
        setTimeout(() => {
            errorToast.classList.add('hidden');
        }, 3000);
    </script>
@endif

    
@endsection
