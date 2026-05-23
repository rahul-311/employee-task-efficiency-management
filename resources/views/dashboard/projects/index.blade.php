@extends('dashboard.layouts.app')
@section('title','Projects')
@section('content')

<div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

<main class="pl-2 md:pl-24 mt-14 pb-6 h-full pt-1  mx-auto bg-gray-100 ">


    @if ($errors->any())

    @foreach ($errors->all() as $error)

            <div id="toast-danger"
            class="flex items-center fixed z-[99999] right-2 w-full max-w-xs p-4 mb-4 text-red-500 bg-red-300 rounded-lg shadow "
            role="alert">
            <div
                class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg ">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                    viewBox="0 0 20 20">
                    <path
                        d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z" />
                </svg>
                <span class="sr-only">Error icon</span>
            </div>
            <div class="ml-3 text-sm font-normal">{{ $error }}</div>
            <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 " data-dismiss-target="#toast-danger" aria-label="Close">
            <span class="sr-only">Close</span>
            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
            </svg>
            </button>
            </div>

    @endforeach

    @endif


    @if (session('success'))

            <div id="toast-success"
            class="flex items-center w-full fixed z-[99999] right-2 max-w-xs p-4 mb-4 text-gray-500 bg-white rounded-lg shadow "
            role="alert">
            <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-500 bg-green-100 rounded-lg ">
                <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 8.207-4 4a1 1 0 0 1-1.414 0l-2-2a1 1 0 0 1 1.414-1.414L9 10.586l3.293-3.293a1 1 0 0 1 1.414 1.414Z" />
                </svg>
                <span class="sr-only">Check icon</span>
            </div>
            <div class="ml-3 text-sm font-normal">{{ session('success') }}</div>

        </div>

    @endif

    @if (session('error'))
    <div id="toast-danger"
    class="flex items-center fixed z-[99999] right-2 w-full max-w-xs p-4 mb-4 text-red-500 bg-red-300 rounded-lg shadow "
    role="alert">
    <div
        class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-red-500 bg-red-100 rounded-lg ">
        <svg class="w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
            viewBox="0 0 20 20">
            <path
                d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5Zm3.707 11.793a1 1 0 1 1-1.414 1.414L10 11.414l-2.293 2.293a1 1 0 0 1-1.414-1.414L8.586 10 6.293 7.707a1 1 0 0 1 1.414-1.414L10 8.586l2.293-2.293a1 1 0 0 1 1.414 1.414L11.414 10l2.293 2.293Z" />
        </svg>
        <span class="sr-only">Error icon</span>
    </div>
        <div class="ml-3 text-sm font-normal">{{ session('error') }}</div>
        <button type="button" class="ml-auto -mx-1.5 -my-1.5 bg-white text-gray-400 hover:text-gray-900 rounded-lg focus:ring-2 focus:ring-gray-300 p-1.5 hover:bg-gray-100 inline-flex items-center justify-center h-8 w-8 " data-dismiss-target="#toast-danger" aria-label="Close">
        <span class="sr-only">Close</span>
        <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
        </svg>
    </button>
    </div>
    @endif


    <div>
        <div class=" md:f px-5 gap-2 mt-6 relative w-full ml-auto pr-5">
            <div
                class="shadow flex flex-col mt-6 mb-3 pt-4 border border-dashed border-white bg-[#2b7fff] items-center hidden md:flex h-full pb-4">
                <!-- Add project Button -->
                <div class="w-full">
                    <div class="">

                        @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2)

                        <!-- Add Project Button -->
                        <div
                            class="tab w-full cursor-pointer tracking-normal active-tab active pb-3 border-b border-white/40 px-3 ">
                            <a href="javascript:void(0)" onclick="openModalPrjectF()"
                                class="flex items-center justify-center rounded-sm px-4 py-2.5 bg-white text-white hover:bg-white/300 transition">
                                <div class="flex justify-center items-center gap-1">
                                    <span class="w-5 h-5">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="fill-blue-500" viewBox="0 0 24 24"
                                            fill="rgba(0,0,0,0.7294117647058823)">
                                            <path d="M11 11V5H13V11H19V13H13V19H11V13H5V11H11Z"></path>
                                        </svg>
                                    </span>
                                    <p class="text-sm font-bold">Add Project</p>
                                </div>
                            </a>
                        </div>

                        @endif


                        <!-- add new project Modal -->
                        <div id="modalpro"
                            class="fixed inset-0 bg-black/50 top-14 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 ease-in-out z-50 ">

                            <div
                                class="bg-white w-full max-w-2xl p-6 rounded-lg shadow-lg transform scale-95 transition-transform duration-300 ease-in-out ">
                                <!-- Close Button -->
                                <button onclick="closeModalProjectF()"
                                    class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 transition">
                                    ✖
                                </button>

                                <h2 class="text-xl font-semibold border-b pb-3">Initiate a New Project</h2>
                                <form
                                    class="space-y-3 border border-gray-200/50 bg-white px-6 pb-5 pt-3 rounded-sm shadow-[5px]"
                                    action="{{ route('add.new.projects') }}" method="POST" enctype="multipart/form-data">
                                    @csrf

                                    <div class="grid md:grid-cols-2 gap-3 pt-2">
                                        <div>
                                            <label for="project name"
                                                class="block mb-2 text-sm font-medium text-gray-900 ">
                                                Project Name</label>
                                            <input type="text" name="project_name" value="{{ old('project_name') }}" id="project_name"
                                                class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                                placeholder="Project Name" required="">
                                        </div>

                                            <div>
                                                <label for="clientSelect" name="client_id" class="block mb-2 text-sm font-medium text-gray-900 ">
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
                                            <label for="Started Date"
                                                class="block mb-2 text-sm font-medium text-gray-900 ">
                                                Started Date</label>
                                            <input type="date" name="start_date" value="{{ old('start_date') }}" id="start_date"
                                                class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                                placeholder="Start Date" required="">
                                        </div>
                                        <div>
                                            <label for="End Date"
                                                class="block mb-2 text-sm font-medium text-gray-900 ">
                                                End Date</label>
                                            <input type="date" name="end_date" value="{{ old('end_date') }}" id="end_date"
                                                class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                                placeholder="End Date" required="">
                                        </div>
                                    </div>


                                    <div class="grid md:grid-cols-2 gap-3">

                                        <div>
                                            <label for="projectRecursion" class="block mb-2 text-sm font-medium text-gray-900 ">
                                              Enable Project Recursion
                                            </label>
                                            <select id="projectRecursion" name="projectRecursion"
                                              class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm">
                                              <option value="" selected disabled>Select whether to enable recursion</option>
                                              <option value="true">Yes – enable recursion</option>
                                              <option value="false">No – do not enable recursion</option>
                                            </select>
                                    </div>

                                    <div class="mb-4">
                                            <label for="recurrence_type" class="block mb-2 text-sm font-medium text-gray-900 ">
                                                Recurrence Type
                                            </label>
                                            <select id="recurrence_type" name="recurrence_type"
                                                class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                                                >
                                                <option value="" disabled selected>Select recurrence type</option>
                                                <option value="daily">Daily</option>
                                                <option value="weekly">Weekly</option>
                                                <option value="monthly">Monthly</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="grid md:grid-cols-1 gap-3">
                                        <div>
                                            <div>
                                                <label for="project_des"
                                                    class="block mb-2 text-sm font-medium text-gray-900 ">
                                                    Project Description
                                                </label>
                                                <textarea name="project_des" id="project_des"
                                                    class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm
                                            focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:border-2

                                            active:border-blue-600 active:ring-blue-600
                                            block w-full p-2 placeholder:text-sm focus-visible:ring-blue-600 !important" placeholder="Project Description"
                                                    required="">{{ old('project_des') }}</textarea>
                                            </div>


                                        </div>
                                    </div>
                                    <div class="flex gap-5">
                                        <button type="submit"
                                            class="w-full mt-1 md:w-64 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ">Add
                                            New Project</button>
                                          </div>


                                </form>
                            </div>
                        </div>

                        {{-- edit projecct modal --}}

                        <div id="editProjectModal"
                            class="fixed inset-0 bg-black/50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 ease-in-out z-50">
                            <div class="bg-white w-full max-w-2xl p-6 rounded-lg shadow-lg transform scale-95 transition-transform duration-300 ease-in-out relative">
                                <!-- Close Button -->
                                <button onclick="closeEditModal()"
                                        class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 transition">✖</button>

                                <h2 class="text-xl font-semibold border-b pb-3">Edit Project</h2>

                                <form id="editProjectForm" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT') <!-- for Laravel -->

                                    <!-- Hidden ID -->
                                    <input type="hidden" name="project_id" id="edit_project_id">

                                    <div class="grid md:grid-cols-1 gap-3 pt-2">
                                        <div>
                                            <label class="block mb-2 text-sm font-medium">Project Name</label>
                                            <input type="text" name="project_name" id="edit_project_name" class="w-full p-2 border rounded-sm" required>
                                        </div>

                                        <div>
                                            <label class="block mb-2 text-sm font-medium">Client</label>
                                            <select name="client_id" id="edit_client_id" class="w-full p-2 border rounded-sm" required>
                                                @foreach ($editclient as $c)
                                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="grid md:grid-cols-2 gap-3 mt-3">
                                        <div>
                                            <label class="block mb-2 text-sm font-medium">Start Date</label>
                                            <input type="date" name="start_date" id="edit_start_date" class="w-full p-2 border rounded-sm" required>
                                        </div>
                                        <div>
                                            <label class="block mb-2 text-sm font-medium">End Date</label>
                                            <input type="date" name="end_date" id="edit_end_date" class="w-full p-2 border rounded-sm" required>
                                        </div>
                                    </div>

                                    <div class="grid md:grid-cols-2 gap-3 mt-3">
                                        <div>
                                            <label class="block mb-2 text-sm font-medium">Enable Project Recursion</label>
                                            <select name="projectRecursion" id="edit_projectRecursion" class="w-full p-2 border rounded-sm">
                                                 <option value="true">Yes</option>
                                                 <option value="false">No</option>
                                            </select>
                                        </div>

                                        <div>
                                            <label class="block mb-2 text-sm font-medium">Recurrence Type</label>
                                            <select name="recurrence_type" id="edit_recurrence_type" class="w-full p-2 border rounded-sm">
                                                <option value="" disabled selected>Select Recurring Type</option>
                                                <option value="daily">Daily</option>
                                                <option value="weekly">Weekly</option>
                                                <option value="monthly">Monthly</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mt-3">
                                        <label class="block mb-2 text-sm font-medium">Project Description</label>
                                        <textarea name="project_des" id="edit_project_des" class="w-full p-2 border rounded-sm" required></textarea>
                                    </div>

                                    <div class="mt-5 flex justify-end">
                                        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update Project</button>
                                    </div>
                                </form>
                            </div>
                        </div>



                    </div>

                    <!-- Project Tabs -->
                    <div class="w-full mx-autorounded-lg p-3 ">
                        <ul id="project-tabs "
                            class="w-full grid grid-cols-4  gap-3 text-gray-700 text-sm font-medium items-center">


                            <!-- Ongoing Projects Tab -->
                            <li class="project-tab cursor-pointer tracking-normal w-full group text-blue-700"
                                data-project="project2">
                                <a href="javascript:void(0)"
                                    class="project-link flex border border-amber-100  items-start justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100">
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
                                        <p class="text-sm font-bold group-hover:text-blue-600">Ongoing Projects</p>
                                    </div>
                                </a>
                            </li>

                            <!-- Completed Projects Tab -->
                            <li class="project-tab cursor-pointer tracking-normal w-full group text-blue-700 rounded-lg"
                                data-project="project3">
                                <a href="javascript:void(0)"
                                    class="project-link flex items-start border border-amber-100  justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100">
                                    <div class="flex justify-center items-center gap-1">
                                        <span class="w-5 h-5">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                fill="currentColor" class="group-hover:fill-blue-500">
                                                <path
                                                    d="M11.602 13.76L13.014 15.172L21.48 6.706L22.894 8.121L13.014 18L6.65 11.636L8.064 10.222L10.189 12.347L11.602 13.76ZM11.604 10.932L16.556 5.98L17.967 7.39L13.014 12.342L11.604 10.932ZM8.777 16.587L7.364 18L1 11.636L2.414 10.222L3.827 11.635L3.826 11.636L8.777 16.587Z">
                                                </path>
                                            </svg>
                                        </span>
                                        <p class="text-sm font-bold group-hover:text-blue-600">Completed Projects
                                        </p>
                                    </div>
                                </a>
                            </li>

                            <!-- All Projects Tab -->
                            <li class="project-tab cursor-pointer tracking-normal group text-blue-700 active-project-tab w-full font-semibold rounded-lg"
                               data-project="project1">
                               <a href="javascript:void(0)"
                                   class="project-link flex items-start border border-amber-100  justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100">
                                   <div class="flex justify-center items-center gap-1">
                                       <span class="w-5 h-5">
                                           <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                               fill="currentColor" class="group-hover:fill-blue-500">
                                               <path
                                                   d="M21 6.757L19 8.757V4H10V9H5V20H19V17.243L21 15.243V21.008C21 21.556 20.555 22 20.006 22H3.993C3.445 22 3 21.55 3 20.993V8L9.003 2H19.998C20.551 2 21 2.455 21 2.992V6.757ZM21.778 8.808L23.192 10.222L15.414 18L13.998 17.998L14 16.586L21.778 8.808Z">
                                               </path>
                                           </svg>
                                       </span>
                                       <p class="text-sm font-bold group-hover:text-blue-600">All Projects</p>
                                   </div>
                               </a>
                           </li>

                          @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                              <!-- All Projects Tab -->
                            <li class="project-tab cursor-pointer tracking-normal group text-blue-700 active-project-tab w-full font-semibold rounded-lg"
                               data-project="project4">
                               <a href="javascript:void(0)"
                                   class="project-link flex items-start border border-amber-100  justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100">
                                   <div class="flex justify-center items-center gap-1">
                                       <span class="w-5 h-5">
                                           <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                               fill="currentColor" class="group-hover:fill-blue-500">
                                               <path
                                                   d="M21 6.757L19 8.757V4H10V9H5V20H19V17.243L21 15.243V21.008C21 21.556 20.555 22 20.006 22H3.993C3.445 22 3 21.55 3 20.993V8L9.003 2H19.998C20.551 2 21 2.455 21 2.992V6.757ZM21.778 8.808L23.192 10.222L15.414 18L13.998 17.998L14 16.586L21.778 8.808Z">
                                               </path>
                                           </svg>
                                       </span>
                                       <p class="text-sm font-bold group-hover:text-blue-600">Recursive Projects</p>
                                   </div>
                               </a>
                           </li>

                            @endif


                        </ul>


                    </div>
                </div>


            </div>

            <div class="w-full ml-auto  flex-1 h-screen overflow-y-auto">
                <!-- Project Content Sections -->


                <div id="project2" class="project-content hidden mt-3 ">

                    <div class="shadow shadow-gray-200 border border-gray-200 rounded-lg">

                        <div
                                class="flex sticky top-0 z-20 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                                <h2 class="font-bold text-md text-white ">On-Going Projects List</h2>

                                <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md">
                                    <svg class="h-5 w-5 mr-2 fill-gray-400" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="...your path here..."></path>
                                    </svg>

                                    <input type="text" id="activeProjectSearchInput" placeholder="Search projects here....." class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">

                                </div>

                            </div>
                            <!-- Employee Table -->
                            <div   class="text-black overflow-x-auto shadow-sm shadow-gray-200">

                                <table class=" w-full min-w-[1000px] text-left border-2 border-dashed border-gray-200">
                                    <thead
                                    class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12 border-2 border-dashed border-gray-200">
                                        <tr class="">
                                                <th class=" px-2 py-3 font-bold">Project Name</th>
                                                <th class=" px-2 py-3 font-bold">Client</th>
                                                <th class=" px-2 py-3 font-bold">Status</th>
                                                <th class=" px-2 py-3 font-bold">Start Date</th>
                                                <th class=" px-2 py-3 font-bold">End Date</th>
                                                @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                                     <th class=" px-2 py-3 font-bold">Actions</th>
                                                @endif

                                            </tr>
                                    </thead>
                                    <tbody id="on_going_projects_tbl" class="text-gray-700 text-sm bg-white  hover:bg-gray-50 " >

                                    @include('dashboard.projects.partials.on-going-project', ['projects' => $projects])

                                    </tbody>
                                </table>

                                <div id="onGoingProjectPagination" class="my-2 mx-2 w-full flex justify-center mt-4" >


                                     @include('dashboard.projects.partials.on-going-project-pagination', ['paginator' => $projects])

                                </div>


                            </div>
                    </div>

                </div>


                <div id="project3" class="project-content mt-3  pb-4 bg-gray-50 rounded-lg hidden">
                    <div class="shadow shadow-gray-200 border border-gray-200 rounded-lg">

                    <div
                    class="flex sticky top-0 z-20 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                    <h2 class="font-bold text-md text-white ">  Completed Project List</h2>

                    <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md">
                                    <svg class="h-5 w-5 mr-2 fill-gray-400" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="...your path here..."></path>
                                    </svg>
                                    <input type="text" id="completedProjectsSearchInput" placeholder="Search projects here....." class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">

                                </div>

                </div>
                        <!-- Employee Table -->
                        <div class="text-black overflow-x-auto shadow-sm shadow-gray-200">

                            <table class=" w-full min-w-[1000px] text-left border-2 border-dashed border-gray-200" >
                                <thead
                                class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12 border-2 border-dashed border-gray-200">
                                    <tr class="">
                                            <th class=" px-2 py-3 font-bold">Project Name</th>
                                            <th class=" px-2 py-3 font-bold">Client</th>
                                            <th class=" px-2 py-3 font-bold">Status</th>
                                            <th class=" px-2 py-3 font-bold">Start Date</th>
                                            <th class=" px-2 py-3 font-bold">End Date</th>

                                        </tr>
                                </thead>
                                <tbody id="completed_projects_tbl"
                                class="text-gray-700 text-sm bg-white  hover:bg-gray-50  ">

                                 @include('dashboard.projects.partials.completed-projects', ['completed_projects' => $completed_projects])

                                </tbody>
                            </table>

                            <!-- Pagination -->
                            <div id="completedProjectPagination" class="my-2 mx-2 w-full flex justify-center mt-4">

                            @include('dashboard.projects.partials.completed-project-pagination', ['paginator' => $completed_projects])


                            </div>




                        </div>
                    </div>
                </div>

                <div id="project1" class="project-content pb-4 mt-3 rounded-lg h-screen">
                    <div class="shadow shadow-gray-200 border border-gray-200 rounded-lg">
                        <div
                        class="flex sticky top-0 z-20 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                        <h2 class="font-bold text-md text-white ">All Project List</h2>

                        <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md">
                                    <svg class="h-5 w-5 mr-2 fill-gray-400" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="...your path here..."></path>
                                    </svg>
                                    <input type="text" id="allProjectsSearchInput" placeholder="Search projects here....." class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">

                                </div>

                    </div>

                        <!-- Employee Table -->
                        <div class="text-black overflow-x-auto  shadow-sm shadow-gray-200">

                            <table class=" w-full min-w-[1000px] text-left border-2 border-dashed border-gray-200" >
                                <thead
                                class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12 border-2 border-dashed border-gray-200">
                                    <tr class="">
                                            <th class=" px-2 py-3 font-bold">Project Name</th>
                                            <th class=" px-2 py-3 font-bold">Client</th>
                                            <th class=" px-2 py-3 font-bold">Status</th>
                                            <th class=" px-2 py-3 font-bold">Start Date</th>
                                            <th class=" px-2 py-3 font-bold">End Date</th>
                                            @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                             <th class=" px-2 py-3 font-bold">Actions</th>
                                            @endif
                                        </tr>
                                </thead>
                                <tbody id="all_projects_tbl"
                                class="text-gray-700 text-sm bg-white  hover:bg-gray-50 ">

                                     @include('dashboard.projects.partials.all-projects', ['all_projects' => $all_projects])
                                </tbody>
                            </table>



                                 <!-- Pagination -->
                                <div id="allprojectsPagination" class="my-2 mx-2 w-full flex justify-center mt-4 ">

                                 @include('dashboard.projects.partials.all-project-pagination', ['paginator' => $all_projects])


                                </div>



                        </div>
                    </div>
                </div>




                 <div id="project4" class="project-content pb-4 mt-3 rounded-lg h-screen">
                    <div class="shadow shadow-blue-100 border border-gray-100 rounded-lg">
                        <div
                        class="flex sticky top-0 z-20 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                        <h2 class="font-bold text-md text-white ">Recursive Projects</h2>
                        <div class="flex items-center bg-gray-100 px-4 py-2 rounded-md">
                                    <svg class="h-5 w-5 mr-2 fill-gray-400" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="...your path here..."></path>
                                    </svg>
                                    <input type="text" id="recursiveProjectsSearchInput" placeholder="Search projects here....." class="bg-transparent focus:outline-none text-gray-700 placeholder-gray-400 placeholder:text-sm">

                                </div>

                    </div>

                        <!-- Employee Table -->
                        <div class="text-black overflow-x-auto  shadow-sm shadow-gray-200">

                            <table class=" w-full min-w-[1000px] text-left border-2 border-dashed border-gray-200" >
                                <thead
                                class="bg-gray-100 text-xs text-gray-800 uppercase tracking-wider h-12 border-2 border-dashed border-gray-200">
                                    <tr class="">
                                            <th class=" px-2 py-3 font-bold">Project Name</th>
                                            <th class=" px-2 py-3 font-bold">Client</th>
                                            <th class=" px-2 py-3 font-bold">Status</th>
                                            <th class=" px-2 py-3 font-bold">Start Date</th>
                                            <th class=" px-2 py-3 font-bold">End Date</th>
                                             @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                             <th class=" px-2 py-3 font-bold">Actions</th>
                                            @endif
                                        </tr>
                                </thead>
                                <tbody id="recursive_projects_tbl"
                                class="text-gray-700 text-sm bg-white  hover:bg-gray-50 ">

                                     @include('dashboard.projects.partials.recursive-project', ['recursive_projects' => $recursive_projects])

                                </tbody>
                            </table>



                                 <!-- Pagination -->
                                <div id="recursive-project-pagination" class="my-2 mx-2 w-full flex justify-center mt-4 ">

                                 @include('dashboard.projects.partials.recursive-project-pagination', ['paginator' => $recursive_projects])


                                </div>



                        </div>
                    </div>
                </div>
            </div>
        </div>




        <!-- Single Hidden Form (Reusable for All Tasks) -->
        <div id="task-form"
            class="absolute opacity-0 scale-95 translate-y-5 transition-all duration-300 hidden w-full max-w-2xl space-y-1 border border-gray-200/50 bg-white px-5 py-5 rounded-sm shadow-[5px]">
            <label class="block text-sm font-medium text-gray-700">Comment</label>
            <input type="text"
                class="bg-gray-50/70  border border-gray-300 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                placeholder="Enter comment">

            <label class="block text-sm font-medium text-gray-700">Date</label>
            <input type="date"
                class="bg-gray-50/70  border border-gray-300 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm">

            <button type="submit"
                class="w-full bg-blue-500 text-white rounded-md p-2 mt-2 hover:bg-blue-600 transition">
                Submit
            </button>
        </div>


</main>




@section('script')



    <!-- JavaScript -->
    <script>
        document.addEventListener("click", function (event) {
            const form = document.getElementById("task-form");
            const statusIcon = event.target.closest(".completed-status");

            if (statusIcon) {
                let parentCell = statusIcon.closest("td");

                // Get the position of the clicked status icon
                let rect = parentCell.getBoundingClientRect();
                let scrollTop = window.scrollY || document.documentElement.scrollTop;

                // Position the form below the clicked icon
                form.style.top = `${rect.bottom + scrollTop}px`;
                form.style.left = `${rect.left + rect.width / 2 - form.offsetWidth / 2}px`;

                // Show the form with animation
                form.classList.remove("hidden", "opacity-0", "scale-95", "translate-y-5");
                form.classList.add("opacity-100", "scale-100", "translate-y-0");

            } else if (!form.contains(event.target)) {
                // Hide form with animation
                form.classList.remove("opacity-100", "scale-100", "translate-y-0");
                form.classList.add("opacity-0", "scale-95", "translate-y-5");
                setTimeout(() => form.classList.add("hidden"), 300);
            }
        });
    </script>
    <!-- JavaScript for Modal -->



    <script>
        document.addEventListener("DOMContentLoaded", function () {
        const closeButton = document.querySelector('[data-dismiss-target="#toast-danger"]');
        const toastElement = document.getElementById("toast-danger");

        closeButton.addEventListener("click", function () {
            toastElement.style.display = "none";
        });


    });


    setTimeout(() => {
            const toast = document.getElementById('toast-success');
            toast.style.opacity = '0';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 500);
        }, 5000);

    </script>



{{-- edit project modal script  --}}

<script>
    function openEditModal(button) {
    const modal = document.getElementById('editProjectModal');

    // Set form action
    const projectId = button.dataset.project_id;
    document.getElementById('editProjectForm').action = `/projects/${projectId}`;
    document.getElementById('edit_project_id').value = projectId;

    // Populate values
    document.getElementById('edit_project_name').value = button.dataset.project_name;
    document.getElementById('edit_client_id').value = button.dataset.client;

    // Handle dates (convert to yyyy-mm-dd)
    const startDate = button.dataset.start_date.split(' ')[0];
    const endDate = button.dataset.end_date.split(' ')[0];
    document.getElementById('edit_start_date').value = startDate;
    document.getElementById('edit_end_date').value = endDate;

    // Handle Recursion
    const isRecurring = button.dataset.projectrecursion === '1' ? 'true' : 'false';
    document.getElementById('edit_projectRecursion').value = isRecurring;

    // Handle Recurrence Type
    const recurrenceType = button.dataset.recurrence_type;

    if (isRecurring == 'true' && recurrenceType) {
        document.getElementById('edit_recurrence_type').value = recurrenceType;
    } else {
        // Show default "Select Recurring Type"
        document.getElementById('edit_recurrence_type').selectedIndex = 0;
    }

    // Description
    document.getElementById('edit_project_des').value = button.dataset.project_des;

    // Show modal
    modal.classList.remove('hidden', 'opacity-0');
}

 function closeEditModal() {
        const modal = document.getElementById('editProjectModal');
        modal.classList.add('opacity-0', 'hidden');
    }


    document.getElementById('editProjectForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);
    const projectId = formData.get('project_id');

    fetch(`/projects/${projectId}`, {
        method: 'POST', // Or PUT/PATCH
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
    })
    .then(response => response.json())
    .then(data => {
        const row = document.querySelector(`tr[data-project-id="${projectId}"]`);
        if (row) {
            const cells = row.getElementsByTagName('td');

            window.assetBasePath = "{{ asset('storage/clients') }}";

            // Project Title & Icon (Cell 0)
            cells[0].innerHTML = `
                <a href="/project/details/${projectId}">
                    <div class="flex gap-2 items-center justify-start">

                        <h3 class="capitalize font-bold text-[16px]">${data.project_title}</h3>
                    </div>
                </a>
            `;

            // Client Logo (Cell 1)
            cells[1].innerHTML = `
                <a href="javascript:void(0)">
                    <div class="flex gap-2 items-center justify-start">
                    <img src="${window.assetBasePath}/${data.client_logo}" alt="..."
                            class="w-12 h-12 object-contain rounded-xl py-1">
                    </div>
                </a>
            `;

            // Project Status (Cell 2)
            cells[2].innerHTML = `
                <div
                    class="rounded-full p-1 border text-center text-xs font-semibold transition-colors focus:outline-hidden focus:ring-2 focus:ring-ring focus:ring-offset-2 border-transparent text-blue-500 bg-blue-500/30 hover:text-blue-500 capitalize">
                    ${data.status}
                </div>
            `;

            // Start Date (Cell 3)
            cells[3].innerHTML = `
                <div class="text-md text-gray-800/70 font-bold whitespace-nowrap">
                    ${data.start_date}
                </div>
            `;

          // Parse end_date string to Date
            const endDate = new Date(data.end_date);
            const now = new Date();

            // Calculate difference in milliseconds
            const diffMs = endDate - now;
            const diffDays = Math.ceil(diffMs / (1000 * 60 * 60 * 24));

            // Format relative time
            let endDateHtml = '';

            if (diffDays < 0) {
                endDateHtml = `
                    <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                        ${Math.abs(diffDays)} day${Math.abs(diffDays) != 1 ? 's' : ''} ago (Overdue)
                    </span>
                `;
            } else if (diffDays == 0) {
                endDateHtml = `
                    <span class="inline-block px-2 py-1 text-xs font-semibold text-yellow-800 bg-yellow-100 rounded-full">
                        Today (Due)
                    </span>
                `;
            } else {
                endDateHtml = `
                    <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                        ${diffDays} day${diffDays != 1 ? 's' : ''} from now remaining
                    </span>
                `;
            }

            cells[4].innerHTML = `
                <div class="text-md text-gray-800/70 font-bold whitespace-nowrap">
                    ${endDateHtml}
                </div>
            `;

        }

        showSuccessToast("Project updated successfully!");

        closeEditModal();

}).catch(error => {
        console.error('Update Error:', error);
        alert('Failed to update project.');
    });
});




</script>




{{-- edit project modal script  --}}

{{-- delete project script  --}}

<script>

$(document).on('click', '.delete-project-btn', function () {
    const projectId = $(this).data('project-id');

    Swal.fire({
        title: 'Delete this project?',
        text: "Are you sure? This action can't be undone.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Yes, delete it!',
        reverseButtons: true,
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/projects/delete/${projectId}`, // adjust this to your route
                type: 'DELETE',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    Swal.fire('Deleted!', response.message, 'success');
                    // Optionally remove the row
                    $(`[data-project-id="${projectId}"]`).closest('tr').remove();
                },
                error: function (xhr) {
                    const error = xhr.responseJSON?.message || 'Something went wrong.';
                    Swal.fire('Cannot Delete', error, 'error');
                }
            });
        }
    });
});

</script>


{{-- delete project end --}}





{{-- toast to show messages --}}
<script>

    function showSuccessToast(message) {
    const toast = document.createElement('div');
    toast.className = 'bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded shadow transition-opacity duration-500';
    toast.innerHTML = `
        <div class="flex items-center justify-between">
            <span class="text-sm font-medium">${message}</span>
            <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-green-700 hover:text-green-900">&times;</button>
        </div>
    `;

    document.getElementById('toast-container').appendChild(toast);

    setTimeout(() => {
        toast.classList.add('opacity-0');
        setTimeout(() => toast.remove(), 500); // Wait for fade-out animation
    }, 3000);
}

</script>

{{-- toast to show messages --}}



{{-- Real time Search & pagination --}}





<script>
    $(document).ready(function() {
        function loadActiveProjects(url = null) {
            const query = $('#activeProjectSearchInput').val();
            const fetchUrl = url ?? "{{ route('activeprojects.index') }}";

            $.ajax({
                url: fetchUrl,
                type: 'GET',
                data: {
                    search: query
                },
                success: function(data) {
                    $('#on_going_projects_tbl').html(data.html);
                    $('#onGoingProjectPagination').html(data.pagination);
                }
            });
        }

        // On typing in search input
        $('#activeProjectSearchInput').on('keyup', function() {
            loadActiveProjects(); // Load from first page
        });


        $(document).on('click', '#onGoingProjectPagination a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            loadActiveProjects(url);
        });

        loadActiveProjects();

    });
</script>



<script>
    $(document).ready(function() {
        function loadCompletedProjects(url = null) {
            const query = $('#completedProjectsSearchInput').val();
            const fetchUrl = url ?? "{{ route('completedprojects.index') }}";

            $.ajax({
                url: fetchUrl,
                type: 'GET',
                data: {
                    search: query
                },
                success: function(data) {
                    $('#completed_projects_tbl').html(data.html);
                    $('#completedProjectPagination').html(data.pagination);
                }
            });
        }

        // On typing in search input
        $('#completedProjectsSearchInput').on('keyup', function() {
            loadCompletedProjects(); // Load from first page
        });


        $(document).on('click', '#completedProjectPagination a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            loadCompletedProjects(url);
        });

        loadCompletedProjects();

    });
</script>


<script>
    $(document).ready(function() {
        function loadAllProjects(url = null) {
            const query = $('#allProjectsSearchInput').val();
            const fetchUrl = url ?? "{{ route('allprojects.index') }}";

            $.ajax({
                url: fetchUrl,
                type: 'GET',
                data: {
                    search: query
                },
                success: function(data) {
                    $('#all_projects_tbl').html(data.html);
                    $('#allprojectsPagination').html(data.pagination);
                }
            });
        }

        // On typing in search input
        $('#allProjectsSearchInput').on('keyup', function() {
            loadAllProjects(); // Load from first page
        });


        $(document).on('click', '#allprojectsPagination a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            loadAllProjects(url);
        });

        loadAllProjects();

    });
</script>



<script>
    $(document).ready(function() {
        function loadRecursiveProjects(url = null) {
            const query = $('#recursiveProjectsSearchInput').val();
            const fetchUrl = url ?? "{{ route('recursiveProjects.index') }}";

            $.ajax({
                url: fetchUrl,
                type: 'GET',
                data: {
                    search: query
                },
                success: function(data) {
                    $('#recursive_projects_tbl').html(data.html);
                    $('#recursive-project-pagination').html(data.pagination);
                }
            });
        }

        // On typing in search input
        $('#recursiveProjectsSearchInput').on('keyup', function() {
            loadRecursiveProjects(); // Load from first page
        });


        $(document).on('click', '#recursive-project-pagination a', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            loadRecursiveProjects(url);
        });

        loadRecursiveProjects();

    });
</script>





{{-- real time search end --}}



{{-- project recurssion stop --}}


<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.stop-recursion-project-btn').forEach(button => {
            button.addEventListener('click', function () {
                const projectId = this.getAttribute('data-project-id');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "Do you really want to stop the recursion of this project?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, stop it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Send AJAX request
                        fetch(`/stop-recursion/${projectId}`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({ project_id: projectId })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                Swal.fire('Stopped!', data.message, 'success').then(() => {
                                   // location.reload();

                                    const row = document.getElementById(`project-row-${projectId}`);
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
            });
        });
    });
</script>



{{-- project recurssion stop --}}



@endsection

@endsection
