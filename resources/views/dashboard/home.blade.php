@extends('dashboard.layouts.app')
@section('title','Dashboard')
@section('content')

<main class="p-2 md:pl-30 md:pr-8  pt-1 bg-gray-100 mx-auto pb-10">
    <div class="grid grid-cols-1 sm:grid-cols-3 lg:grid-cols-3 xl:grid-cols-3 gap-5 mt-5">

        <!-- Card 1 -->
        <div
            class="group bg-white rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full min-w-[250px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02] h-24">
            <div class="flex justify-between items-center h-full">
                <div>
                    <h6 class="text-sm font-semibold text-gray-800 flex items-center">
                        Total Tasks
                        <span class="text-green-600 text-xs font-semibold ml-1">3.1%</span>
                    </h6>
                    <div class="flex items-center gap-2 mt-2">
                        <h4 class="text-green-600 font-bold text-2xl">{{ getTaskCountForUser() }}</h4>
                        <p class="text-gray-500 text-sm truncate max-w-[110px]">All tasks this month</p>
                    </div>
                </div>
                <div
                    class="bg-green-100 text-green-600 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-7 w-7">
                        <path
                            d="M5.37833 4.51335C7.14264 2.95113 9.46301 2.00275 12.0049 2.00275C17.5277 2.00275 22.0049 6.4799 22.0049 12.0027C22.0049 14.1277 21.3421 16.0978 20.212 17.7177L17.5049 12.0027H20.0049C20.0049 7.58447 16.4232 4.00275 12.0049 4.00275C9.76058 4.00275 7.73213 4.92691 6.27932 6.41544L5.37833 4.51335ZM18.6314 19.4921C16.8671 21.0544 14.5468 22.0027 12.0049 22.0027C6.48204 22.0027 2.00488 17.5256 2.00488 12.0027C2.00488 9.8778 2.66767 7.90766 3.79778 6.28776L6.50488 12.0027H4.00488C4.00488 16.421 7.5866 20.0027 12.0049 20.0027C14.2492 20.0027 16.2776 19.0786 17.7304 17.59L18.6314 19.4921ZM13.0049 13.5383H16.0049V15.5383H13.0049V17.5383H11.0049V15.5383H8.00488V13.5383H11.0049V12.5383H8.00488V10.5383H10.5907L8.46935 8.41696L9.88356 7.00275L12.0049 9.12407L14.1262 7.00275L15.5404 8.41696L13.4191 10.5383H16.0049V12.5383H13.0049V13.5383Z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

         <!-- Card 2 -->
         <div
         class="group bg-white rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full min-w-[250px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02] h-24">
         <div class="flex justify-between items-center h-full">
             <div>
                 <h6 class="text-sm font-semibold text-gray-800 flex items-center">
                     Completed Tasks
                     <span class="text-green-600 text-xs font-semibold ml-1">3.1%</span>
                 </h6>
                 <div class="flex items-center gap-2 mt-2">
                     <h4 class="text-green-600 font-bold text-2xl">{{ getCompletedTaskCountForUser() }}</h4>
                     <p class="text-gray-500 text-sm truncate max-w-[110px]">Completed tasks this month</p>
                 </div>
             </div>
             <div
                 class="bg-green-100 text-green-600 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                 <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-7 w-7">
                     <path
                         d="M5.37833 4.51335C7.14264 2.95113 9.46301 2.00275 12.0049 2.00275C17.5277 2.00275 22.0049 6.4799 22.0049 12.0027C22.0049 14.1277 21.3421 16.0978 20.212 17.7177L17.5049 12.0027H20.0049C20.0049 7.58447 16.4232 4.00275 12.0049 4.00275C9.76058 4.00275 7.73213 4.92691 6.27932 6.41544L5.37833 4.51335ZM18.6314 19.4921C16.8671 21.0544 14.5468 22.0027 12.0049 22.0027C6.48204 22.0027 2.00488 17.5256 2.00488 12.0027C2.00488 9.8778 2.66767 7.90766 3.79778 6.28776L6.50488 12.0027H4.00488C4.00488 16.421 7.5866 20.0027 12.0049 20.0027C14.2492 20.0027 16.2776 19.0786 17.7304 17.59L18.6314 19.4921ZM13.0049 13.5383H16.0049V15.5383H13.0049V17.5383H11.0049V15.5383H8.00488V13.5383H11.0049V12.5383H8.00488V10.5383H10.5907L8.46935 8.41696L9.88356 7.00275L12.0049 9.12407L14.1262 7.00275L15.5404 8.41696L13.4191 10.5383H16.0049V12.5383H13.0049V13.5383Z">
                     </path>
                 </svg>
             </div>
         </div>
     </div>


        <!-- Card 3 -->
        <div
            class="group bg-white rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full min-w-[250px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02]">
            <div class="flex justify-between items-center h-full">
                <div>
                    <h6 class="text-sm font-bold text-gray-600 flex items-center">
                        On Going Tasks
                        <span class="text-yellow-500 text-xs font-semibold ml-1">0.20%</span>
                    </h6>
                    <div class="flex items-center gap-2 mt-2">
                        <h4 class="text-yellow-500 font-bold text-2xl">{{ getInProcessTaskCountForUser() }}</h4>
                        <p class="text-gray-500 text-sm truncate max-w-[110px]">In-Process tasks this month</p>
                    </div>
                </div>
                <div
                    class="bg-yellow-100 text-yellow-500 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M17.6177 5.9681L19.0711 4.51472L20.4853 5.92893L19.0319 7.38231C20.2635 8.92199 21 10.875 21 13C21 17.9706 16.9706 22 12 22C7.02944 22 3 17.9706 3 13C3 8.02944 7.02944 4 12 4C14.125 4 16.078 4.73647 17.6177 5.9681ZM12 20C15.866 20 19 16.866 19 13C19 9.13401 15.866 6 12 6C8.13401 6 5 9.13401 5 13C5 16.866 8.13401 20 12 20ZM11 8H13V14H11V8ZM8 1H16V3H8V1Z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 4 -->
        <div
            class="group bg-white rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full min-w-[250px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02]">
            <div class="flex justify-between items-center h-full">
                <div>
                    <h6 class="text-sm font-bold text-gray-600 flex items-center">
                        Under View Tasks
                        <span class="text-green-500 text-xs font-semibold ml-1">1.1%</span>
                    </h6>
                    <div class="flex items-center gap-2 mt-2">
                        <h4 class="text-green-500 font-bold text-2xl">{{ getUnderViewTaskCountForUser() }}</h4>
                        <p class="text-gray-500 text-sm truncate max-w-[110px]">Under-view tasks this month</p>
                    </div>
                </div>
                <div
                    class="bg-green-100 text-green-500 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M12.0003 3C17.3924 3 21.8784 6.87976 22.8189 12C21.8784 17.1202 17.3924 21 12.0003 21C6.60812 21 2.12215 17.1202 1.18164 12C2.12215 6.87976 6.60812 3 12.0003 3ZM12.0003 19C16.2359 19 19.8603 16.052 20.7777 12C19.8603 7.94803 16.2359 5 12.0003 5C7.7646 5 4.14022 7.94803 3.22278 12C4.14022 16.052 7.7646 19 12.0003 19ZM12.0003 16.5C9.51498 16.5 7.50026 14.4853 7.50026 12C7.50026 9.51472 9.51498 7.5 12.0003 7.5C14.4855 7.5 16.5003 9.51472 16.5003 12C16.5003 14.4853 14.4855 16.5 12.0003 16.5ZM12.0003 14.5C13.381 14.5 14.5003 13.3807 14.5003 12C14.5003 10.6193 13.381 9.5 12.0003 9.5C10.6196 9.5 9.50026 10.6193 9.50026 12C9.50026 13.3807 10.6196 14.5 12.0003 14.5Z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Card 5 -->
        <div
            class="group bg-white rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full min-w-[250px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02]">
            <div class="flex justify-between items-center h-full">
                <div>
                    <h6 class="text-sm font-bold text-gray-600 flex items-center">
                        Pending Approval
                        <span class="text-red-500 text-xs font-semibold ml-1">2.10%</span>
                    </h6>
                    <div class="flex items-center gap-2 mt-2">
                        <h4 class="text-red-500 font-bold text-2xl">{{ getPendingApprovalTaskCount() }}</h4>
                        <p class="text-gray-500 text-sm truncate max-w-[110px]">Pending tasks this month</p>
                    </div>
                </div>
                <div
                    class="bg-red-100 text-red-500 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor">
                        <path
                            d="M18.5374 19.5674C16.7844 21.0831 14.4993 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 14.1361 21.3302 16.1158 20.1892 17.7406L17 12H20C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20C14.1502 20 16.1022 19.1517 17.5398 17.7716L18.5374 19.5674Z">
                        </path>
                    </svg>
                </div>
            </div>
        </div>

         <!-- Card 6 -->
         <div
         class="group bg-white rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full min-w-[250px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02]">
         <div class="flex justify-between items-center h-full">
             <div>
                 <h6 class="text-sm font-bold text-gray-600 flex items-center">
                     Overdue Task
                     <span class="text-red-500 text-xs font-semibold ml-1">2.10%</span>
                 </h6>
                 <div class="flex items-center gap-2 mt-2">
                     <h4 class="text-red-500 font-bold text-2xl">{{ getOverdueTaskCount() }}</h4>
                     <p class="text-gray-500 text-sm truncate max-w-[110px]">Pending tasks this month</p>
                 </div>
             </div>
             <div
                 class="bg-red-100 text-red-500 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                 <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor">
                     <path
                         d="M18.5374 19.5674C16.7844 21.0831 14.4993 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 14.1361 21.3302 16.1158 20.1892 17.7406L17 12H20C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20C14.1502 20 16.1022 19.1517 17.5398 17.7716L18.5374 19.5674Z">
                     </path>
                 </svg>
             </div>
         </div>
     </div>

    </div>

    <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-1 lg:grid-cols-2 gap-4 mt-5">


        <div class="bg-white  rounded-lg ">
            <div
            class="flex justify-between items-center h-14 px-4 rounded-t-md  bg-gradient-to-l from-blue-200 to-blue-600">
            <h2 class="font-bold text-xl text-white ">Projects Overview</h2>

        </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-2 xl:grid-cols-2 gap-5 mt-6 px-5">
                <!-- Card 1 -->
                <div
                    class="group bg-blue-50 rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full min-w-[230px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02] h-26">
                    <div class="flex justify-between items-center h-full">
                        <div>
                            <h6 class="text-sm font-bold text-gray-600 flex items-center">
                                Total Projects
                                <span class="text-blue-600 text-xs font-semibold ml-1">3.1%</span>
                            </h6>
                            <div class="flex items-center gap-2 mt-2">
                                <h4 class="text-blue-600 font-bold text-xl">{{ getTotalProjectCountForUser() }}</h4>
                                <p class="text-gray-500 text-sm truncate max-w-[110px]">All Projects This Month</p>
                            </div>
                        </div>
                        <div
                            class="bg-blue-100 text-blue-600 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M6 7V4C6 3.44772 6.44772 3 7 3H13.4142L15.4142 5H21C21.5523 5 22 5.44772 22 6V16C22 16.5523 21.5523 17 21 17H18V20C18 20.5523 17.5523 21 17 21H3C2.44772 21 2 20.5523 2 20V8C2 7.44772 2.44772 7 3 7H6ZM6 9H4V19H16V17H6V9ZM8 5V15H20V7H14.5858L12.5858 5H8Z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div
                    class="group bg-orange-50 rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full min-w-[230px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02] h-26">
                    <div class="flex justify-between items-center h-full">
                        <div>
                            <h6 class="text-sm font-bold text-gray-600 flex items-center">
                                On-Going Projects
                                <span class="text-orange-600 text-xs font-semibold ml-1">3.1%</span>
                            </h6>
                            <div class="flex items-center gap-2 mt-2">
                                <h4 class="text-orange-600 font-bold text-xl">{{ getInProcessProjectCountForUser() }}</h4>
                                <p class="text-gray-500 text-sm truncate max-w-[110px]">On-Going Projects This Month</p>
                            </div>
                        </div>
                        <div
                            class="bg-orange-100 text-orange-600 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24"
                                fill="currentColor">
                                <path
                                    d="M20.0833 15.1999L21.2854 15.9212C21.5221 16.0633 21.5989 16.3704 21.4569 16.6072C21.4146 16.6776 21.3557 16.7365 21.2854 16.7787L12.5144 22.0412C12.1977 22.2313 11.8021 22.2313 11.4854 22.0412L2.71451 16.7787C2.47772 16.6366 2.40093 16.3295 2.54301 16.0927C2.58523 16.0223 2.64413 15.9634 2.71451 15.9212L3.9166 15.1999L11.9999 20.0499L20.0833 15.1999ZM20.0833 10.4999L21.2854 11.2212C21.5221 11.3633 21.5989 11.6704 21.4569 11.9072C21.4146 11.9776 21.3557 12.0365 21.2854 12.0787L11.9999 17.6499L2.71451 12.0787C2.47772 11.9366 2.40093 11.6295 2.54301 11.3927C2.58523 11.3223 2.64413 11.2634 2.71451 11.2212L3.9166 10.4999L11.9999 15.3499L20.0833 10.4999ZM12.5144 1.30864L21.2854 6.5712C21.5221 6.71327 21.5989 7.0204 21.4569 7.25719C21.4146 7.32757 21.3557 7.38647 21.2854 7.42869L11.9999 12.9999L2.71451 7.42869C2.47772 7.28662 2.40093 6.97949 2.54301 6.7427C2.58523 6.67232 2.64413 6.61343 2.71451 6.5712L11.4854 1.30864C11.8021 1.11864 12.1977 1.11864 12.5144 1.30864ZM11.9999 3.33233L5.88723 6.99995L11.9999 10.6676L18.1126 6.99995L11.9999 3.33233Z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>
                <div
                    class="group bg-green-50 rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full min-w-[230px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02] h-26">
                    <div class="flex justify-between items-center h-full">
                        <div>
                            <h6 class="text-sm font-bold text-gray-600 flex items-center">
                                Completed Projects
                                <span class="text-green-600 text-xs font-semibold ml-1">3.1%</span>
                            </h6>
                            <div class="flex items-center gap-2 mt-2">
                                <h4 class="text-green-600 font-bold text-xl">{{ getCompletedProjectCountForUser() }}</h4>
                                <p class="text-gray-500 text-sm truncate max-w-[110px]">COmpleted Projects This Month</p>
                            </div>
                        </div>
                        <div
                            class="bg-green-100 text-green-600 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                class="h-8 w-8">
                                <path
                                    d="M5.37833 4.51335C7.14264 2.95113 9.46301 2.00275 12.0049 2.00275C17.5277 2.00275 22.0049 6.4799 22.0049 12.0027C22.0049 14.1277 21.3421 16.0978 20.212 17.7177L17.5049 12.0027H20.0049C20.0049 7.58447 16.4232 4.00275 12.0049 4.00275C9.76058 4.00275 7.73213 4.92691 6.27932 6.41544L5.37833 4.51335ZM18.6314 19.4921C16.8671 21.0544 14.5468 22.0027 12.0049 22.0027C6.48204 22.0027 2.00488 17.5256 2.00488 12.0027C2.00488 9.8778 2.66767 7.90766 3.79778 6.28776L6.50488 12.0027H4.00488C4.00488 16.421 7.5866 20.0027 12.0049 20.0027C14.2492 20.0027 16.2776 19.0786 17.7304 17.59L18.6314 19.4921ZM13.0049 13.5383H16.0049V15.5383H13.0049V17.5383H11.0049V15.5383H8.00488V13.5383H11.0049V12.5383H8.00488V10.5383H10.5907L8.46935 8.41696L9.88356 7.00275L12.0049 9.12407L14.1262 7.00275L15.5404 8.41696L13.4191 10.5383H16.0049V12.5383H13.0049V13.5383Z">
                                </path>
                            </svg>
                        </div>
                    </div>
                </div>
                {{-- <div
                    class="group bg-purple-50 rounded-xl border border-dashed border-gray-300 px-4 py-3 w-full min-w-[230px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02] h-26">
                    <div class="flex justify-between items-center h-full">
                        <div>
                            <h6 class="text-sm font-bold text-gray-600 flex items-center">
                                Team Members
                                <span class="text-purple-600 text-xs font-semibold ml-1">3.1%</span>
                            </h6>
                            <div class="flex items-center gap-2 mt-2">
                                <h4 class="text-purple-600 font-bold text-xl">499</h4>
                                <p class="text-gray-500 text-sm truncate max-w-[110px]">All Projects This Month</p>
                            </div>
                        </div>
                        <div class="bg-purple-100 flex items-center justify-center">
                            <div class="flex -space-x-4 rtl:space-x-reverse" id="avatarGroup">
                                <img class="w-8 h-8 border-1 border-blue-500/50 rounded-full"
                                    src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}" alt="">
                                <img class="w-8 h-8 border-1 border-white rounded-full"
                                    src="{{ asset('dashboard/assets/img/admin.webp') }}" alt="">
                                <img class="w-8 h-8 border-1 border-white rounded-full"
                                    src="{{ asset('dashboard/assets/img/avatar-9.jpg') }}" alt="">
                                <img class="w-8 h-8 border-1 border-white rounded-full"
                                    src="{{ asset('dashboard/assets/img/admin.webp') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div> --}}
            </div>

            {{-- <div class="wrapper">
                <div class="carousel pt-2">
                    <div class="">
                        <div
                            class="flex border border-dashed border-gray-400 bg-blue-50 rounded h-14 gap-3 justify-center items-center">
                            <div class="object-fit">
                                <img src="https://picsum.photos/300/200?random=1" class="w-10 h-10 rounded-full">
                            </div>
                            <div>
                                <h4 class="capitalize text-sm font-semibold text-gray-700">Aditya Shinde</h4>
                                <p class="capitalize text-xs font-semibold text-gray-400">Web Developer</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div
                            class="flex border border-dashed border-gray-400 bg-blue-50 rounded h-14 gap-3 justify-center items-center">
                            <div class="object-fit">
                                <img src="https://picsum.photos/300/200?random=6" class="w-10 h-10 rounded-full">
                            </div>
                            <div>
                                <h4 class="capitalize text-sm font-semibold text-gray-700">Aditya Shinde</h4>
                                <p class="capitalize text-xs font-semibold text-gray-400">Web Developer</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div
                            class="flex border border-dashed border-gray-400 bg-blue-50 rounded h-14 gap-3 justify-center items-center">
                            <div class="object-fit">
                                <img src="https://picsum.photos/300/200?random=2" class="w-10 h-10 rounded-full">
                            </div>
                            <div>
                                <h4 class="capitalize text-sm font-semibold text-gray-700">Aditya Shinde</h4>
                                <p class="capitalize text-xs font-semibold text-gray-400">Web Developer</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div
                            class="flex border border-dashed border-gray-400 bg-blue-50 rounded h-14 gap-3 justify-center items-center">
                            <div class="object-fit">
                                <img src="https://picsum.photos/300/200?random=3" class="w-10 h-10 rounded-full">
                            </div>
                            <div>
                                <h4 class="capitalize text-sm font-semibold text-gray-700">Aditya Shinde</h4>
                                <p class="capitalize text-xs font-semibold text-gray-400">Web Developer</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div
                            class="flex border border-dashed border-gray-400 bg-blue-50 rounded h-14 gap-3 justify-center items-center">
                            <div class="object-fit">
                                <img src="https://picsum.photos/300/200?random=4" class="w-10 h-10 rounded-full">
                            </div>
                            <div>
                                <h4 class="capitalize text-sm font-semibold text-gray-700">Aditya Shinde</h4>
                                <p class="capitalize text-xs font-semibold text-gray-400">Web Developer</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div
                            class="flex border border-dashed border-gray-400 bg-blue-50 rounded h-14 gap-3 justify-center items-center">
                            <div class="object-fit">
                                <img src="https://picsum.photos/300/200?random=5" class="w-10 h-10 rounded-full">
                            </div>
                            <div>
                                <h4 class="capitalize text-sm font-semibold text-gray-700">Aditya Shinde</h4>
                                <p class="capitalize text-xs font-semibold text-gray-400">Web Developer</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
        </div>
        <div class="bg-white  rounded-lg">
            <div
            class="flex justify-between items-center h-14 px-4 rounded-t-md  bg-gradient-to-l from-blue-200 to-blue-600">
            <h2 class="font-bold text-xl text-white ">Projects Progress</h2>

        </div>
            <div id="chartProject" class="px-3 pt-5"></div>

            <script>
                const optionsProject = {
                    chart: {
                        type: 'line',
                        height: 350,
                        toolbar: {
                            show: true
                        }
                    },
                    series: [
                        {
                            name: 'Completed',
                            data: [70, 20, 50, 40, 60, 70]
                        },
                        {
                            name: 'In Progress',
                            data: [15, 40, 38, 37, 80, 45]
                        },
                        {
                            name: 'Not Start Yet',
                            data: [50, 10, 60, 15, 30, 30]
                        },
                        {
                            name: 'Cancelled',
                            data: [30, 60, 20, 20, 50, 15]
                        }
                    ],
                    colors: ['#3f51b5', '#ff9800', '#9c27b0', '#f44336'],
                    stroke: {
                        curve: 'smooth',
                        width: 3
                    },
                    markers: {
                        size: 6,
                        shape: 'circle',
                    },
                    xaxis: {
                        categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun']
                    },
                    yaxis: {
                        labels: {
                            formatter: function (value) {
                                return value + "%";
                            }
                        },
                        max: 100
                    },
                    legend: {
                        position: 'top',
                        horizontalAlign: 'left'
                    },
                    tooltip: {
                        y: {
                            formatter: function (val) {
                                return val + "%";
                            }
                        }
                    }
                };

                const chart = new ApexCharts(document.querySelector("#chartProject"), optionsProject);
                chart.render();
            </script>
        </div>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-1 md:grid-cols-1 lg:grid-cols-2 gap-4 mt-5">
        <div>
            <div class="bg-white  rounded-lg ">
                <div
                    class="flex justify-between items-center h-14 px-4 rounded-t-md  bg-gradient-to-l from-blue-200 to-blue-600">
                    <h2 class="font-bold text-xl text-white ">Latest Feeds</h2>

                    <a href="{{ route('all.feeds') }}" class="relative inline-block px-4 py-2 text-white font-semibold text-xs  
      border border-white/90 hover:border-white z-10  inset-0 
      bg-gradient-to-r from-blue-400 to-blue-600 
      rounded-md transition-all duration-300 
      hover:scale-105">
                        View All
                    </a>
                </div>

                <div class="h-96 overflow-y-scroll pb-2 pt-3">
                    <div class="w-full mx-auto flex flex-col gap-4">


                        @if ($feeds->isEmpty())
                        <div class="flex flex-col justify-center items-center h-[60vh] text-center space-y-4">
                            <img src="{{ asset('dashboard/assets/img/project-svg.svg') }}" alt="No Feeds" class="w-48 h-48 object-contain">
                            <h3 class="text-lg font-semibold text-gray-600">No feeds available</h3>
                            <p class="text-gray-500 text-sm">This employee hasn't posted any feed yet.</p>
                        </div>
                        @else
                        @foreach ($feeds as $feed)

                        <div
                            class="w-full md:max-w-xl mx-auto shadow shadow-gray-100 bg-white rounded-xl border border-dashed border-gray-300 overflow-hidden p-4">
                            <!-- Header -->
                            <div class="flex items-center space-x-3 mb-2">
                                <div
                                    class="bg-blue-600 text-white rounded-full w-10 h-10 flex items-center justify-center font-bold">
                                    <img src="{{ asset('storage/employees/'.$feed->user->profile_picture) }}"  alt="Avatar" class="w-14 h-14  transition-transform rounded-md duration-500 hover:scale-110 " />
                                </div>
                                <div>
                                    <h2 class="font-semibold text-gray-800">{{ $feed->user->name }}</h2>
                                    <p class="text-sm text-gray-500">{{ $feed->feed_time }}</p>
                                </div>
                            </div>
                            <hr class="my-2" />

                            <!-- Post Body -->
                            <div class="bg-gray-50 p-4 rounded-xl">
                               

                                <div class="text-gray-600 font-normal">
                                    @php
                                        $cleanContent = preg_replace('/<br\s*\/?>/i', '[BR]', $feed->content);
                                        $cleanContent = nl2br($cleanContent);
                                        $cleanContent = str_replace('[BR]', '<br />', $cleanContent);
                                    @endphp
                                    {!! $cleanContent !!}
                                </div> 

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


                            </div>
                        </div>


                        @endforeach

                        @endif
                      
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white  rounded-lg">
            <div class=" ">
                <div
                    class="flex justify-between items-center h-14 px-4 rounded-t-md  bg-gradient-to-l from-blue-200 to-blue-600">
                    <h2 class="font-bold text-xl text-white "> Projects Contributions</h2>

                    <a href="#" class="relative inline-block px-4 py-2 text-white font-semibold text-xs  
      border border-white/90 hover:border-white z-10  inset-0 
      bg-gradient-to-r from-blue-400 to-blue-600 
      rounded-md transition-all duration-300 
      hover:scale-105">
                        View All
                    </a>
                </div>

                <!-- Employee Table -->
                <div class=" h-96 overflow-y-scroll bg-white">
                    <div class="overflow-x-auto">
                        <table class="min-w-full text-left border-collapse">
                            <tbody class="text-gray-700 text-sm">
                                @forelse ($projects as $project)
                                <tr class="hover:bg-gray-50 border-b border-gray-200">
                                    <td class="p-3">
                                        <a href="{{ route('project.details',$project->id) }}" class="flex items-center gap-2">
                                            <div class="border border-gray-200 shadow-sm p-1 rounded-md">
                                                <img src="{{ asset('storage/clients/'.$project->client->logo) }}" alt=""
                                                     class="w-12 h-10 object-contain rounded-lg">
                                            </div>
                                            <span class="capitalize font-bold text-md">the {{ $project->project_title }}</span>
                                        </a>
                                    </td>
                                    <td class="p-3 text-sm font-semibold text-gray-800/80">
                                        {{ $project->client->name }}
                                    </td>
                                    <td class="p-3 text-sm text-gray-800/70 font-semibold whitespace-nowrap">
                                        {{ $project->start_date }}
                                    </td>
                                    <td class="p-3 text-center">
                                        @if ($project->end_date->isPast())
                                            <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                                                {{ $project->end_date->diffForHumans() }} (Overdue)
                                            </span>
                                        @else
                                            <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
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
                            @endforelse @forelse ($projects as $project)
                            <tr class="hover:bg-gray-50 border-b border-gray-200">
                                <td class="p-3">
                                    <a href="{{ route('project.details',$project->id) }}" class="flex items-center gap-2">
                                        <div class="border border-gray-200 shadow-sm p-1 rounded-md">
                                            <img src="{{ asset('storage/clients/'.$project->client->logo) }}" alt=""
                                                 class="w-12 h-10 object-contain rounded-lg">
                                        </div>
                                        <span class="capitalize font-bold text-md">the {{ $project->project_title }}</span>
                                    </a>
                                </td>
                                <td class="p-3 text-sm font-semibold text-gray-800/80">
                                    {{ $project->client->name }}
                                </td>
                                <td class="p-3 text-sm text-gray-800/70 font-semibold whitespace-nowrap">
                                    {{ $project->start_date }}
                                </td>
                                <td class="p-3 text-center">
                                    @if ($project->end_date->isPast())
                                        <span class="inline-block px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                                            {{ $project->end_date->diffForHumans() }} (Overdue)
                                        </span>
                                    @else
                                        <span class="inline-block px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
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
        </div>
    </div>
</main>


@endsection