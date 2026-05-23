@extends('dashboard.layouts.app')
@section('title','Clients')
@section('content')

<style>
    /* Add smooth fade-out transition */
    #toast-success {
        transition: opacity 0.5s ease-out;
        opacity: 1;
    }
</style>
<div class="bg-gray-100 h-full">


<main class="pl-2 md:pl-30 pr-5 md:pr-7 mt-14 pt-1 mx-auto min-h-screen">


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
        <div class="fle  gap-6 mt-6">
            <div
                class="shadow-lg flex  flex-col justify-between w-full  items-center  h-full border border-dashed border-white rounded-lg bg-[#2b7fff]">
                <!-- Add project Button -->
                <div class="w-full">
                    <div class="">
                        <!-- Add Project Button -->

                        <!-- Modal -->
                        <div id="modalpro"
                            class="fixed inset-0 bg-black/50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 ease-in-out z-50 ">
                            <div
                                class="bg-white w-full max-w-2xl p-6 rounded-lg shadow-lg transform scale-95 transition-transform duration-300 ease-in-out ">
                                <!-- Close Button -->
                                <button onclick="closeModalProjectF()"
                                    class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 transition">
                                    ✖
                                </button>

                                <h2 class="text-xl font-semibold border-b pb-3">Initiate a New Client</h2>
                             <form class="space-y-3 border border-gray-200/50 bg-white px-6 pb-5 pt-3 rounded-sm shadow-[5px]"
                                    action="{{ route('add.new.client') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                    <div class="grid md:grid-cols-2 gap-3 pt-2">
                                        <div>
                                            <label for="Client name"
                                                class="block mb-2 text-sm font-medium text-gray-900 ">
                                                Client Name</label>
                                            <input type="text" name="client_name" value="{{ old('client_name') }}" id="client_name"
                                                class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                                placeholder="Client Name" required="">
                                        </div>
                                         <div>
                                            <label for="Business Logo"
                                                class="block mb-2 text-sm font-medium text-gray-900 ">
                                                Attache Logo</label>
                                            <input type="file" name="client_logo" id="client_logo" accept="image/*"
                                                class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                                required="">
                                        </div>

                                    </div>

                                    <div class="grid md:grid-cols-1 gap-3">
                                        <div>

  <div>
                                                <label for="client_des"
                                                    class="block mb-2 text-sm font-medium text-gray-900 ">
                                                    Client Description
                                                </label>
                                                <textarea  name="client_des"  id="client_des"
                                                    class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm
                                            focus:ring-2 focus:ring-blue-600 focus:border-blue-600 focus:border-2

                                            active:border-blue-600 active:ring-blue-600
                                            block w-full p-2 placeholder:text-sm focus-visible:ring-blue-600 !important" placeholder="Project Description"
                                                    required="">{{ old('client_des') }}</textarea>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="grid md:grid-cols-2 gap-3">
                                        <div>
                                            <label for="Contact Person"
                                                class="block mb-2 text-sm font-medium text-gray-900 ">
                                                Contact Person</label>
                                            <input type="text" name="contact_person" value="{{ old('contact_person') }}" id="contact_person"
                                                class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                                placeholder="Contact Person Name" required="">
                                        </div>
                                        <div>
                                            <label for="Client Email"
                                                class="block mb-2 text-sm font-medium text-gray-900 ">
                                                Contact E-mail</label>
                                            <input type="email" name="client_email" value="{{ old('client_email') }}" id="client_email"
                                                class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                                placeholder="E-mail" required="">
                                        </div>

                                    </div>


                                    <div class="grid md:grid-cols-1 gap-3">
                                        <div>
                                            <label for="Contact Number"
                                                class="block mb-2 text-sm font-medium text-gray-900 ">
                                                Contact Number</label>
                                            <input type="text" name="contact_number" value="{{ old('contact_number') }}" id="contact_number"
                                                class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                                placeholder="Contact Number" minlength="10"  required="">
                                        </div>


                                    </div>


                                    <div class="grid md:grid-cols-3 gap-3">


                                        <div>
                                            <label for="Social Links"
                                                class="block mb-2 text-sm font-medium text-gray-900 ">
                                                Social Links</label>
                                            <input type="url" name="instagram" value="{{ old('instagram') }}" id="instagram"
                                                class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                                placeholder="Instagram"  >
                                        </div>
                                        <div>
                                              <label for="Contact Number"
                                                class="block mb-2 text-sm font-medium text-gray-900 ">
                                                Social Links</label>
                                            <input type="url" name="facebook" value="{{ old('facebook') }}" id="facebook"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            placeholder="facebook" >
                                        </div>

                                        <div>
                                              <label for="Contact Number"
                                                class="block mb-2 text-sm font-medium text-gray-900 ">
                                                Social Links</label>
                                            <input type="url" name="linkedin" value="{{ old('linkedin') }}" id="linkedin"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            placeholder="linkedIn"  >
                                        </div>


                                    </div>


                                    <div class="flex gap-5">

                                        <button type="submit"
                                            class="w-full mt-1 md:w-64 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ">Add
                                            New Client</button>

                                    </div>


                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Project Tabs -->
                    <div class="w-full mx-autorounded-lg p-3">
                        <ul id="project-tabs"
                            class="w-full  grid grid-cols-4 gap-1 text-gray-700 text-sm font-medium items-center pt-2 ">
                            <!-- Ongoing Projects Tab -->
                            <li class="project-tab cursor-pointer tracking-normal w-full group text-gray-700"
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
                                        <p class="text-sm font-bold group-hover:text-blue-600">Active Clients</p>
                                    </div>
                                </a>
                            </li>

                            <!-- Completed Projects Tab -->
                            <li class="project-tab cursor-pointer tracking-normal w-full group text-gray-700"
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
                                        <p class="text-sm font-bold group-hover:text-blue-600">Old Clients
                                        </p>
                                    </div>
                                </a>
                            </li>


                               <!-- All Projects Tab -->
                            <li class="project-tab cursor-pointer tracking-normal group active-project-tab w-full text-blue-500 font-semibold"
                               data-project="project1">
                               <a href="javascript:void(0)"
                                   class="project-link flex border border-amber-100  items-start justify-start rounded-sm px-3 py-2.5 whitespace-nowrap group-hover:bg-blue-100">
                                   <div class="flex justify-center items-center gap-1">
                                       <span class="w-5 h-5">
                                           <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                               fill="currentColor" class="group-hover:fill-blue-500">
                                               <path
                                                   d="M21 6.757L19 8.757V4H10V9H5V20H19V17.243L21 15.243V21.008C21 21.556 20.555 22 20.006 22H3.993C3.445 22 3 21.55 3 20.993V8L9.003 2H19.998C20.551 2 21 2.455 21 2.992V6.757ZM21.778 8.808L23.192 10.222L15.414 18L13.998 17.998L14 16.586L21.778 8.808Z">
                                               </path>
                                           </svg>
                                       </span>
                                       <p class="text-sm font-bold group-hover:text-blue-600">All Clients</p>
                                   </div>
                               </a>
                           </li>

                            <li
                            class="tab w-full cursor-pointer tracking-normal active-tab active    ">
                            <a href="#" onclick="openModalPrjectF()"
                                class="flex items-center justify-center rounded-sm px-4 py-2.5  border border-dashed border-white text-white  transition">
                                <div class="flex justify-center items-center gap-1">
                                    <span class="w-5 h-5">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                            fill="rgba(0,0,0,0.7294117647058823)">
                                            <path d="M11 11V5H13V11H19V13H13V19H11V13H5V11H11Z"></path>
                                        </svg>
                                    </span>
                                    <p class="text-sm font-bold">Add Client</p>
                                </div>
                            </a>
                        </li>

                        </ul>


                    </div>
                </div>


            </div>

            <div class="w-full  ">


                 <!-- Project Content Sections -->
                 <div id="project2" class="project-content pb-4 rounded-lg  mt-5 ">
                    <div class="w-full  ">
                        <div>
                            <div class="flex sticky top-0 z-20 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                                <div
                                    class=" font-bold text-lg text-white border-b border-gray-800/7 w-full">
                                    Active Clients
                                </div>
                                <div class="w-full">

                                        <label for="default-search"
                                            class="mb-2 text-sm font-medium text-gray-900 sr-only ">Search</label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                                <svg class="w-4 h-4 text-gray-500 "
                                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                    fill="none" viewBox="0 0 20 20">
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2"
                                                        d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                                                </svg>
                                            </div>
                                          <input type="search" id="search-client"
                                                class="block w-full p-3 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 "
                                                placeholder="Search clients..." />

                                        </div>

                                </div>
                            </div>
                          <!-- Employee Table -->
                          <div id="client-list">
                                <div class="py-4">
                                    <div  id="clients-container-active">

                                         @include('dashboard.clients.partials.active_client_cards', ['active_clients' => $active_clients])

                                    </div>

                                    <!-- Pagination -->
                                    <div id="pagination-active"  class="py-4">



                                        @include('dashboard.clients.partials.active_client_cards_pagination', ['paginator' => $active_clients])

                                    </div>
                                </div>
                          </div>



                        </div>
                    </div>

                </div>

                 <!-- Project Content Sections -->
                 <div id="project3" class="project-content pb-4 rounded-lg mt-5 ">
                    <div class="w-full  ">
                        <div>
                            <div class="flex sticky top-0 z-20 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                                <div
                                    class="  font-bold text-lg text-white border-b border-gray-800/7 w-full">
                                    Old Clients
                                </div>
                                <div class="w-full">

                                        <label for="default-search"
                                            class="mb-2 text-sm font-medium text-gray-900 sr-only ">Search</label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                                <svg class="w-4 h-4 text-gray-500 "
                                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                    fill="none" viewBox="0 0 20 20">
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2"
                                                        d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                                                </svg>
                                            </div>
                                            <input type="search" id="old-client-search"
                                                class="block w-full p-3 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 "
                                                placeholder="Search Mockups, Logos..." required />

                                        </div>

                                </div>
                            </div>
                          <!-- Employee Table -->
                          <div id="old-client-list">
                            <div class="py-4">

                                <div id="clients-container-old">

                                      @include('dashboard.clients.partials.old_client_cards', ['old_clients' => $old_clients])

                                </div>
                                    <!-- Pagination Links -->
                                <div id="pagination-old" class="py-4">


                                    @include('dashboard.clients.partials.old_client_cards_pagination', ['paginator' => $old_clients])


                                </div>


                            </div>
                          </div>

                        </div>
                    </div>

                </div>


                <!-- Project Content Sections -->
                <div id="project1" class="project-content pb-4 rounded-lg mt-5 ">
                    <div class="w-full  ">
                        <div>
                            <div class="flex sticky top-0 z-20 justify-between items-center h-14 px-4 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                                <div
                                    class="  font-bold text-lg text-white border-b border-gray-800/7 w-full">
                                    All Clients
                                </div>
                                <div class="w-full">

                                        <label for="default-search"
                                            class="mb-2 text-sm font-medium text-gray-900 sr-only ">Search</label>
                                        <div class="relative">
                                            <div
                                                class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                                <svg class="w-4 h-4 text-gray-500 "
                                                    aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                    fill="none" viewBox="0 0 20 20">
                                                    <path stroke="currentColor" stroke-linecap="round"
                                                        stroke-linejoin="round" stroke-width="2"
                                                        d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
                                                </svg>
                                            </div>
                                            <input type="search" id="all-client-search"
                                                class="block w-full p-3 ps-10 text-sm text-gray-900 border border-gray-300 rounded-lg bg-gray-50 focus:ring-blue-500 focus:border-blue-500 "
                                                placeholder="Search Mockups, Logos..." required />

                                        </div>

                                </div>
                            </div>
                          <!-- Employee Table -->

                          <div id="all-client-list">

                            <div class="py-4">

                                <div id="clients-container-all">
                                    @include('dashboard.clients.partials.all_client_cards', ['all_clients' => $all_clients])
                                </div>


                                <div id="pagination-all" class="py-4">
                                       {{-- {!! $all_clients->withQueryString()->appends(['type' => 'all'])->links() !!} --}}


                                        @include('dashboard.clients.partials.all_client_cards_pagination', ['paginator' => $all_clients])


                                </div>


                          </div>

                          </div>



                        </div>
                    </div>

                </div>

            </div>
        </div>

        <!-- Project Task Modal -->
        <div class="bg-gray-100 flex items-center justify-center h-full ">
            <!-- Overlay -->
            <div id="modalOverlayTask" class="fixed inset-0 bg-slate-500/70 hidden z-40"></div>
            <!-- Modal -->
            <div id="projectModalTask"
                class="fixed top-0 right-0 w-full max-w-7xl h-full bg-white shadow-lg transform translate-x-full transition-transform duration-300 ease-in-out z-50">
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
                                            DT 01</div>
                                        <div class="w-fit px-1">
                                            <button type="button" role="combobox" aria-controls="radix-:rj9:"
                                                aria-expanded="false" aria-autocomplete="none" dir="ltr"
                                                data-state="closed" data-placeholder="">
                                            </button>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-2 pr-5">
                                        <div class="flex items-center gap-2">
                                        </div><button
                                            class="inline-flex items-center justify-center text-sm font-semibold ring-offset-background transition-colors focus-visible:outline-hidden focus-visible:ring-0 disabled:opacity-50 whitespace-nowrap disabled:pointer-events-none cursor-pointer text-blue-500-foreground h-10 w-10 bg-transparent hover:bg-default-50 rounded-full"
                                            type="button">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true"
                                                role="img"
                                                class="w-7 h-7 text-default-500 iconify iconify--heroicons stroke-cyan-500"
                                                width="1em" height="1em" viewBox="0 0 24 24">
                                                <path fill="none" stroke="#7f7f7f" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="1.5"
                                                    d="M14.857 17.082a24 24 0 0 0 5.454-1.31A8.97 8.97 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.97 8.97 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.3 24.3 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0">
                                                </path>
                                            </svg></button>
                                        <div class="cursor-pointer"><svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true"
                                                role="img"
                                                class="w-7 h-7 text-default-500 iconify iconify--heroicons"
                                                width="1em" height="1em" viewBox="0 0 24 24">
                                                <g fill="none" stroke="#7f7f7f" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="1.5">
                                                    <path
                                                        d="M2.036 12.322a1 1 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178c.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178">
                                                    </path>
                                                    <path d="M15 12a3 3 0 1 1-6 0a3 3 0 0 1 6 0">
                                                    </path>
                                                </g>
                                            </svg></div>
                                        <div class="cursor-pointer"><svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true"
                                                role="img"
                                                class="w-7 h-7 text-default-500 iconify iconify--heroicons"
                                                width="1em" height="1em" viewBox="0 0 16 16">
                                                <path fill="currentColor"
                                                    d="M2 8a1.5 1.5 0 1 1 3 0a1.5 1.5 0 0 1-3 0m4.5 0a1.5 1.5 0 1 1 3 0a1.5 1.5 0 0 1-3 0m6-1.5a1.5 1.5 0 1 0 0 3a1.5 1.5 0 0 0 0-3">
                                                </path>
                                            </svg></div>
                                        <div class="cursor-pointer hidden xl:block">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                xmlns:xlink="http://www.w3.org/1999/xlink" aria-hidden="true"
                                                role="img"
                                                class="w-7 h-7 text-default-500 iconify iconify--heroicons"
                                                width="1em" height="1em" viewBox="0 0 24 24">
                                                <path fill="currentColor" fill-rule="evenodd"
                                                    d="M15.97 2.47a.75.75 0 0 1 1.06 0l4.5 4.5a.75.75 0 0 1 0 1.06l-4.5 4.5a.75.75 0 1 1-1.06-1.06l3.22-3.22H7.5a.75.75 0 0 1 0-1.5h11.69l-3.22-3.22a.75.75 0 0 1 0-1.06m-7.94 9a.75.75 0 0 1 0 1.06l-3.22 3.22H16.5a.75.75 0 0 1 0 1.5H4.81l3.22 3.22a.75.75 0 1 1-1.06 1.06l-4.5-4.5a.75.75 0 0 1 0-1.06l4.5-4.5a.75.75 0 0 1 1.06 0"
                                                    clip-rule="evenodd"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 ">
                                <div class="flex flex-col h-screen overflow-y-scroll">
                                    <div class="border-b border-gray-500/10 px-5 flex justify-start flex-col">
                                        <div class="h-full min-h-24 flex justify-start items-center ">
                                            <div class="flex flex-col ">
                                                <div class="flex items-baseline gap-2">
                                                    <h4 class="text-2xl font-semibold">
                                                        Project name :
                                                    </h4>
                                                    <div>
                                                        <h2 class="text-xl font-semibold">
                                                            Dashtail - Admin
                                                            Template
                                                        </h2>
                                                        <p>Create a Brand logo
                                                            design
                                                            for a
                                                            DashTail Admin.</p>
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
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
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
                                                    <div
                                                        class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                                        <span
                                                            class="relative flex shrink-0 overflow-hidden rounded-full h-6 w-6 ring-1 ring-emerald-500 ring-background ring-offset-[2px] ring-offset-background"
                                                            data-state="closed"><img class="aspect-square size-full"
                                                                src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}"></span><span
                                                            class="relative flex shrink-0 overflow-hidden rounded-full h-6 w-6 ring-1 ring-fuchsia-500 ring-background ring-offset-[2px] ring-offset-background"
                                                            data-state="closed"><img class="aspect-square size-full"
                                                                src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}"></span><span
                                                            class="relative flex shrink-0 overflow-hidden rounded-full ring-1 ring-amber-500 ring-background ring-offset-[2px] ring-offset-background w-6 h-6"><span
                                                                class="flex size-full items-center justify-center rounded-full bg-gray-100 border border-dashed border-gray-500/40 text-md font-bold text-gray-600">+4</span></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex flex-col gap-2">
                                            <div class="flex justify-start items-center gap-2">
                                                <div
                                                    class=" bg-blue-500/20 w-7 h-7 flex justify-center items-center rounded-full">

                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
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
                                                    <h4 class="text-gray-500 font-semibold text-sm">
                                                        High</h4>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex flex-col gap-2">
                                            <div class="flex justify-start items-center gap-2">
                                                <div
                                                    class=" bg-blue-500/20 w-7 h-7 flex justify-center items-center rounded-full">

                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="w-4 h-4 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                        <path
                                                            d="M8 4H21V6H8V4ZM4.5 6.5C3.67157 6.5 3 5.82843 3 5C3 4.17157 3.67157 3.5 4.5 3.5C5.32843 3.5 6 4.17157 6 5C6 5.82843 5.32843 6.5 4.5 6.5ZM4.5 13.5C3.67157 13.5 3 12.8284 3 12C3 11.1716 3.67157 10.5 4.5 10.5C5.32843 10.5 6 11.1716 6 12C6 12.8284 5.32843 13.5 4.5 13.5ZM4.5 20.4C3.67157 20.4 3 19.7284 3 18.9C3 18.0716 3.67157 17.4 4.5 17.4C5.32843 17.4 6 18.0716 6 18.9C6 19.7284 5.32843 20.4 4.5 20.4ZM8 11H21V13H8V11ZM8 18H21V20H8V18Z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="text-md font-semibold">
                                                    List</div>
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-3">
                                                    <h4 class="text-gray-500 font-semibold text-sm">
                                                        UI/UX Design</h4>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div class="grid grid-cols-3 gap-3 pb-5 px-5">

                                        <div class="flex flex-col gap-2">
                                            <div class="flex justify-start items-center gap-2">
                                                <div
                                                    class=" bg-blue-500/20 w-7 h-7 flex justify-center items-center rounded-full">

                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="w-4 h-4 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                        <path
                                                            d="M9 1V3H15V1H17V3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3H7V1H9ZM20 11H4V19H20V11ZM7 5H4V9H20V5H17V7H15V5H9V7H7V5Z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="text-md font-semibold">
                                                    Date</div>
                                            </div>
                                            <div>
                                                <div class="text-gray-500 font-semibold text-sm">
                                                    Due: 30 Feb, 2024 / 5:23AM
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex flex-col gap-2">
                                            <div class="flex justify-start items-center gap-2">
                                                <div
                                                    class=" bg-blue-500/20 w-7 h-7 flex justify-center items-center rounded-full">



                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="w-4 h-4 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                        <path
                                                            d="M12 1L20.2169 2.82598C20.6745 2.92766 21 3.33347 21 3.80217V13.7889C21 15.795 19.9974 17.6684 18.3282 18.7812L12 23L5.6718 18.7812C4.00261 17.6684 3 15.795 3 13.7889V3.80217C3 3.33347 3.32553 2.92766 3.78307 2.82598L12 1ZM12 3.04879L5 4.60434V13.7889C5 15.1263 5.6684 16.3752 6.7812 17.1171L12 20.5963L17.2188 17.1171C18.3316 16.3752 19 15.1263 19 13.7889V4.60434L12 3.04879ZM16.4524 8.22183L17.8666 9.63604L11.5026 16L7.25999 11.7574L8.67421 10.3431L11.5019 13.1709L16.4524 8.22183Z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="text-md font-semibold">
                                                    Dependency</div>
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-3">
                                                    <h4 class="text-gray-500 font-semibold text-sm">
                                                        High</h4>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="flex flex-col gap-2">
                                            <div class="flex justify-start items-center gap-2">
                                                <div
                                                    class=" bg-blue-500/20 w-7 h-7 flex justify-center items-center rounded-full">


                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        class="w-4 h-4 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                        <path
                                                            d="M7.78428 14L8.2047 10H4V8H8.41491L8.94043 3H10.9514L10.4259 8H14.4149L14.9404 3H16.9514L16.4259 8H20V10H16.2157L15.7953 14H20V16H15.5851L15.0596 21H13.0486L13.5741 16H9.58509L9.05957 21H7.04855L7.57407 16H4V14H7.78428ZM9.7953 14H13.7843L14.2047 10H10.2157L9.7953 14Z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div class="text-md font-semibold">
                                                    Story Points</div>
                                            </div>
                                            <div>
                                                <div class="flex items-center gap-3">
                                                    <h4 class="text-gray-500 font-semibold text-sm">
                                                        2</h4>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                    <div>
                                        <div
                                            class="flex gap-2 items-center h-14 bg-slate-100/80 border-t border-gray-500/40 px-6">
                                            <div class=" flex gap-2 h-14 items-center border-b border-blue-500">
                                                <span>
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        fill="rgba(0,0,0,0.7294117647058823)" class="h-4 w-4">
                                                        <path
                                                            d="M21 8V20.9932C21 21.5501 20.5552 22 20.0066 22H3.9934C3.44495 22 3 21.556 3 21.0082V2.9918C3 2.45531 3.4487 2 4.00221 2H14.9968L21 8ZM19 9H14V4H5V20H19V9ZM8 7H11V9H8V7ZM8 11H16V13H8V11ZM8 15H16V17H8V15Z">
                                                        </path>
                                                    </svg>
                                                </span>
                                                <span class="text-md font-semibold">
                                                    Subtasks
                                                </span>
                                            </div>
                                        </div>
                                        <div class="p-5">
                                            <div>
                                                <h3 class="text-xl font-semibold text-gray-700">
                                                    Progress</h3>
                                            </div>
                                            <div
                                                class="flex justify-between h-24 items-center border-b border-dashed border-gray-300 py-3 px-6 cursor-pointer">
                                                <div class="flex flex-col gap-4 py-3">
                                                    <div class="flex items-center gap-2 ">
                                                        <input type="checkbox" class="h-5 w-5" name="" id="">
                                                        <label for="bypassing"
                                                            class="font-semibold text-lg">bypassing</label>
                                                    </div>
                                                    <div class="flex gap-6">
                                                        <div
                                                            class="w-full max-w-18 rounded-full h-6 border px-2.5  text-sm font-semibold border-transparent text-white bg-orange-500/90 hover:text-white-500 capitalize">
                                                            medium</div>
                                                        <div class="flex items-center gap-2">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                viewBox="0 0 24 24"
                                                                class="w-4 h-4 transition-all duration-300 group-hover:fill-white"
                                                                fill="rgba(0,0,0,0.7294117647058823)">
                                                                <path
                                                                    d="M9 1V3H15V1H17V3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3H7V1H9ZM20 11H4V19H20V11ZM7 5H4V9H20V5H17V7H15V5H9V7H7V5Z">
                                                                </path>
                                                            </svg>
                                                            <span class="text-sm text-gray-500">June
                                                                23, 2025</span>
                                                        </div>
                                                    </div>

                                                </div>

                                                <div class="flex items-center gap-3">
                                                    <div
                                                        class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                                        <span
                                                            class="relative flex shrink-0 overflow-hidden rounded-full h-6 w-6 ring-1 ring-emerald-500 ring-background ring-offset-[2px] ring-offset-background"
                                                            data-state="closed"><img class="aspect-square size-full"
                                                                src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}"></span><span
                                                            class="relative flex shrink-0 overflow-hidden rounded-full h-6 w-6 ring-1 ring-fuchsia-500 ring-background ring-offset-[2px] ring-offset-background"
                                                            data-state="closed"><img class="aspect-square size-full"
                                                                src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}"></span><span
                                                            class="relative flex shrink-0 overflow-hidden rounded-full ring-1 ring-amber-500 ring-background ring-offset-[2px] ring-offset-background w-6 h-6"><span
                                                                class="flex size-full items-center justify-center rounded-full bg-gray-100 border border-dashed border-gray-500/40 text-md font-bold text-gray-600">+4</span></span>
                                                    </div>
                                                    <div
                                                        class=" bg-blue-500/20 w-7 h-7 flex justify-center items-center rounded-full">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                            class="w-4 h-4 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                            fill="rgba(0,0,0,0.7294117647058823)">
                                                            <path
                                                                d="M19 7H24V9H19V7ZM17 12H24V14H17V12ZM20 17H24V19H20V17ZM2 22C2 17.5817 5.58172 14 10 14C14.4183 14 18 17.5817 18 22H16C16 18.6863 13.3137 16 10 16C6.68629 16 4 18.6863 4 22H2ZM10 13C6.685 13 4 10.315 4 7C4 3.685 6.685 1 10 1C13.315 1 16 3.685 16 7C16 10.315 13.315 13 10 13ZM10 11C12.21 11 14 9.21 14 7C14 4.79 12.21 3 10 3C7.79 3 6 4.79 6 7C6 9.21 7.79 11 10 11Z">
                                                            </path>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="flex justify-between h-18 items-center border-b border-dashed border-gray-300 py-3 px-6 cursor-pointer">
                                                <div>
                                                    <div class="flex items-center gap-2">
                                                        <input type="checkbox" class="h-5 w-5" name="" id="">
                                                        <label for="bypassing"
                                                            class="font-semibold text-lg">bypassing</label>
                                                    </div>

                                                </div>

                                                <div class="flex items-center gap-3">
                                                    <div
                                                        class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                                        <span
                                                            class="relative flex shrink-0 overflow-hidden rounded-full h-6 w-6 ring-1 ring-emerald-500 ring-background ring-offset-[2px] ring-offset-background"
                                                            data-state="closed"><img class="aspect-square size-full"
                                                                src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}"></span><span
                                                            class="relative flex shrink-0 overflow-hidden rounded-full h-6 w-6 ring-1 ring-fuchsia-500 ring-background ring-offset-[2px] ring-offset-background"
                                                            data-state="closed"><img class="aspect-square size-full"
                                                                src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}"></span><span
                                                            class="relative flex shrink-0 overflow-hidden rounded-full ring-1 ring-amber-500 ring-background ring-offset-[2px] ring-offset-background w-6 h-6"><span
                                                                class="flex size-full items-center justify-center rounded-full bg-gray-100 border border-dashed border-gray-500/40 text-md font-bold text-gray-600">+4</span></span>
                                                    </div>
                                                    <div
                                                        class=" bg-blue-500/20 w-7 h-7 flex justify-center items-center rounded-full">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                            class="w-4 h-4 transition-all duration-300 group-hover:fill-white fill-blue-500"
                                                            fill="rgba(0,0,0,0.7294117647058823)">
                                                            <path
                                                                d="M19 7H24V9H19V7ZM17 12H24V14H17V12ZM20 17H24V19H20V17ZM2 22C2 17.5817 5.58172 14 10 14C14.4183 14 18 17.5817 18 22H16C16 18.6863 13.3137 16 10 16C6.68629 16 4 18.6863 4 22H2ZM10 13C6.685 13 4 10.315 4 7C4 3.685 6.685 1 10 1C13.315 1 16 3.685 16 7C16 10.315 13.315 13 10 13ZM10 11C12.21 11 14 9.21 14 7C14 4.79 12.21 3 10 3C7.79 3 6 4.79 6 7C6 9.21 7.79 11 10 11Z">
                                                            </path>
                                                        </svg>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="border-b border-gray-400">
                                                <span class="w-5 h-5">

                                                </span>
                                                <div class="relative ">
                                                    <label for="search-navbar" class="sr-only">Search</label>
                                                    <input type="text" id="search-navbar" class="block h-14 w-full pl-10  bg-white rounded-md focus:outline-none focus:ring-0
                                                placeholder-gray-500 text-gray-700"
                                                        placeholder="Add a new subtask...">

                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                        fill="#7f7f7f"
                                                        class="absolute left-3 top-1/2 -translate-y-1/2 w-6 h-6 text-gray-500">
                                                        <path d="M11 11V5H13V11H19V13H13V19H11V13H5V11H11Z">
                                                        </path>
                                                    </svg>
                                                </div>

                                            </div>

                                            <details class="border border-transparent pt-4 pb-14">
                                                <summary
                                                    class="leading-6 font-bold text-green-700 select-none text-md">
                                                    3 Completed Subtask
                                                </summary>
                                                <div class="text-sm leading-6 text-gray-600">
                                                    <div
                                                        class="flex justify-between h-24 items-center border-b border-dashed border-gray-300 py-3 px-6 cursor-pointer">
                                                        <div class="flex flex-col gap-4 py-3">
                                                            <div class="flex items-center gap-2 ">
                                                                <input type="checkbox" class="h-5 w-5" name=""
                                                                    id="">
                                                                <label for="bypassing"
                                                                    class="font-semibold text-lg">bypassing</label>
                                                            </div>
                                                            <div class="flex gap-6">
                                                                <div
                                                                    class="w-full max-w-18 rounded-full h-6 border px-2.5  text-sm font-semibold border-transparent text-white bg-orange-500/90 hover:text-white-500 capitalize">
                                                                    medium</div>
                                                                <div class="flex items-center gap-2">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        viewBox="0 0 24 24"
                                                                        class="w-4 h-4 transition-all duration-300 group-hover:fill-white"
                                                                        fill="rgba(0,0,0,0.7294117647058823)">
                                                                        <path
                                                                            d="M9 1V3H15V1H17V3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3H7V1H9ZM20 11H4V19H20V11ZM7 5H4V9H20V5H17V7H15V5H9V7H7V5Z">
                                                                        </path>
                                                                    </svg>
                                                                    <span class="text-sm text-gray-500">June
                                                                        23,
                                                                        2025</span>
                                                                </div>
                                                            </div>

                                                        </div>

                                                        <div class="flex items-center gap-3">
                                                            <div
                                                                class="relative w-max-content flex -space-x-3 avatarGroup items-center">
                                                                <span
                                                                    class="relative flex shrink-0 overflow-hidden rounded-full h-6 w-6 ring-1 ring-emerald-500 ring-background ring-offset-[2px] ring-offset-background"
                                                                    data-state="closed"><img
                                                                        class="aspect-square size-full"
                                                                        src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}"></span><span
                                                                    class="relative flex shrink-0 overflow-hidden rounded-full h-6 w-6 ring-1 ring-fuchsia-500 ring-background ring-offset-[2px] ring-offset-background"
                                                                    data-state="closed"><img
                                                                        class="aspect-square size-full"
                                                                        src="{{ asset('dashboard/assets/img/avatar-9.jpg') }} "></span><span
                                                                    class="relative flex shrink-0 overflow-hidden rounded-full ring-1 ring-amber-500 ring-background ring-offset-[2px] ring-offset-background w-6 h-6"><span
                                                                        class="flex size-full items-center justify-center rounded-full bg-gray-100 border border-dashed border-gray-500/40 text-md font-bold text-gray-600">+4</span></span>
                                                            </div>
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
                                                        </div>
                                                    </div>
                                                </div>
                                            </details>

                                        </div>

                                    </div>

                                </div>

                                <div class="border-b border-gray-500/10  flex justify-start flex-col">
                                    <div class="flex justify-start items-center border-b border-gray-500/20 p-5">
                                        <div class="flex flex-col">
                                            <div class="flex justify-start items-center gap-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="w-6 h-6 duration-300"
                                                    fill="rgba(0,0,0,0.7294117647058823)">
                                                    <path
                                                        d="M7.29117 20.8242L2 22L3.17581 16.7088C2.42544 15.3056 2 13.7025 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C10.2975 22 8.6944 21.5746 7.29117 20.8242ZM7.58075 18.711L8.23428 19.0605C9.38248 19.6745 10.6655 20 12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 13.3345 4.32549 14.6175 4.93949 15.7657L5.28896 16.4192L4.63416 19.3658L7.58075 18.711Z">
                                                    </path>
                                                </svg>
                                                <div>
                                                    <h2 class="text-xl text-gray-700 font-semibold">
                                                        <span>6</span> comments
                                                    </h2>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                    <div
                                        class="relative before:absolute before:top-1/2 -translate-y-1/2 before:left-0 before:w-full before:h-[1px] before:bg-white text-center">
                                        <span class="relative bg-white  px-3">Today</span>
                                    </div>

                                    <div class="h-screen overflow-y-scroll flex flex-col">
                                        <div
                                            class="flex gap-2 px-4 py-2 shadow-lg  rounded-lg mx-3 mb-3 border border-gray-200/50">
                                            <div class="felx-none"><span
                                                    class="relative flex h-10 w-10 shrink-0 overflow-hidden rounded-full"><span
                                                        class="flex size-full items-center justify-center rounded-full bg-gray-100 font-semibold text-sm">CS</span></span>
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 ">
                                                    <div class="text-sm font-medium text-gray-900 capitalize">
                                                        Noah Price</div>
                                                    <div class="text-xs text-gray-400">
                                                        July 4, 2025</div>
                                                    <div class="text-xs text-gray-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="w-3 h-3">
                                                            <polyline points="20 6 9 17 4 12">
                                                            </polyline>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="mt-1 text-gray-600 font-medium ">
                                                    Sponte valetudo amiculum
                                                    comitatus confido voluptates
                                                    perferendis earum vapulus.
                                                    Barba
                                                    ademptio conturbo thorax vix
                                                    terreo.</div>
                                            </div>
                                        </div>




                                        <div
                                            class="flex gap-2 px-4 py-2 shadow-lg  rounded-lg mx-3 mb-3 border border-gray-200/50">
                                            <div class="felx-none"><span
                                                    class="relative flex h-10 w-10 shrink-0 overflow-hidden rounded-full"><span
                                                        class="flex size-full items-center justify-center rounded-full bg-gray-100 font-semibold text-sm">CS</span></span>
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 ">
                                                    <div class="text-sm font-medium text-gray-900 capitalize">
                                                        Noah Price</div>
                                                    <div class="text-xs text-gray-400">
                                                        July 4, 2025</div>
                                                    <div class="text-xs text-gray-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="w-3 h-3">
                                                            <polyline points="20 6 9 17 4 12">
                                                            </polyline>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="mt-1 text-gray-600 font-medium ">
                                                    Sponte valetudo amiculum
                                                    comitatus confido voluptates
                                                    perferendis earum vapulus.
                                                    Barba
                                                    ademptio conturbo thorax vix
                                                    terreo.</div>
                                            </div>

                                        </div>

                                        <div
                                            class="flex gap-2 px-4 py-2 shadow-lg  rounded-lg mx-3 mb-3 border border-gray-200/50">
                                            <div class="felx-none"><span
                                                    class="relative flex h-10 w-10 shrink-0 overflow-hidden rounded-full"><span
                                                        class="flex size-full items-center justify-center rounded-full bg-gray-100 font-semibold text-sm">CS</span></span>
                                            </div>
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 ">
                                                    <div class="text-sm font-medium text-gray-900 capitalize">
                                                        Noah Price</div>
                                                    <div class="text-xs text-gray-400">
                                                        July 4, 2025</div>
                                                    <div class="text-xs text-gray-400">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                            height="24" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="2"
                                                            stroke-linecap="round" stroke-linejoin="round"
                                                            class="w-3 h-3">
                                                            <polyline points="20 6 9 17 4 12">
                                                            </polyline>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="mt-1 text-gray-600 font-medium ">
                                                    Sponte valetudo amiculum
                                                    comitatus confido voluptates
                                                    perferendis earum vapulus.
                                                    Barba
                                                    ademptio conturbo thorax vix
                                                    terreo.</div>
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

</div>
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


{{-- search functionality for active clients --}}

 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>




<script>
    $(document).ready(function() {
            function loadActiveClientTasks(url = null) {
                const query = $('#search-client').val();
                const fetchUrl = url ?? "{{ route('activeClients.index') }}";

                $.ajax({
                    url: fetchUrl,
                    type: 'GET',
                    data: {
                        search: query
                    },
                    success: function(data) {
                        $('#clients-container-active').html(data.html);
                        $('#pagination-active').html(data.pagination);
                    }
                });
            }

            // On typing in search input
            $('#search-client').on('keyup', function() {
                loadActiveClientTasks(); // Load from first page
            });


            $(document).on('click', '#pagination-active a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                loadActiveClientTasks(url);
            });

            loadActiveClientTasks();

        });
</script>


<script>
    $(document).ready(function() {
            function loadOldClientTasks(url = null) {
                const query = $('#old-client-search').val();
                const fetchUrl = url ?? "{{ route('oldClients.index') }}";

                $.ajax({
                    url: fetchUrl,
                    type: 'GET',
                    data: {
                        search: query
                    },
                    success: function(data) {
                        $('#clients-container-old').html(data.html);
                        $('#pagination-old').html(data.pagination);
                    }
                });
            }

            // On typing in search input
            $('#old-client-search').on('keyup', function() {
                loadOldClientTasks(); // Load from first page
            });


            $(document).on('click', '#pagination-old a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                loadOldClientTasks(url);
            });

             loadOldClientTasks();

        });
</script>


<script>
    $(document).ready(function() {
            function loadAllClientTasks(url = null) {
                const query = $('#all-client-search').val();
                const fetchUrl = url ?? "{{ route('allClients.index') }}";

                $.ajax({
                    url: fetchUrl,
                    type: 'GET',
                    data: {
                        search: query
                    },
                    success: function(data) {
                        $('#clients-container-all').html(data.html);
                        $('#pagination-all').html(data.pagination);
                    }
                });
            }

            // On typing in search input
            $('#all-client-search').on('keyup', function() {
                loadAllClientTasks(); // Load from first page
            });


            $(document).on('click', '#pagination-all a', function(e) {
                e.preventDefault();
                const url = $(this).attr('href');
                loadAllClientTasks(url);
            });

             loadAllClientTasks();

        });
</script>


{{-- search functionality for active cients --}}



@endsection
