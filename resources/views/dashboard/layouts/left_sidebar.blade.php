<aside id="toggleContent"
    class="hidden  overflow-y-scroll bg-white fixed transition-all transition-discrete top-0 left-24 sm:left-32 lg:ml-0 md:left-0 border-r border-blue-400/30 z-40 h-full w-full max-w-24 -translate-x-full sm:translate-x-0 sm:block "
    aria-label="Sidebar">
    <div class="flex flex-col  w-full justify-between items-center bg-blue-500/10">
        <div class="py-4 flex justify-center   ">
            <ul class="space-y-2 font-medium  ">
                <div class="flex justify-center items-center">
                    <img src="{{ asset('dashboard/assets/img/dm-logo.png') }}">
                </div>
                <li class=" transition-all duration-300 hover:bg-blue-500 group rounded-lg">
                    <a href="{{ route('dashboard.index') }}"
                        class="nav-link flex flex-col items-center justify-center rounded-lg text-gray-500  group-hover:text-white transition-all duration-300 px-4 py-3">
                        <div class="flex flex-col justify-center items-center">
                            <div class="w-8 h-8">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="rgba(0,0,0,0.73)"
                                    class="transition-all duration-300 group-hover:fill-white fill-blue-500">
                                    <path
                                        d="M12.6727 1.61162 20.7999 9H17.8267L12 3.70302 6 9.15757V19.0001H11V21.0001H5C4.44772 21.0001 4 20.5524 4 20.0001V11.0001L1 11.0001 11.3273 1.61162C11.7087 1.26488 12.2913 1.26488 12.6727 1.61162ZM14 11H23V18H14V11ZM16 13V16H21V13H16ZM24 21H13V19H24V21Z">
                                    </path>
                                </svg>
                            </div>
                            <span
                                class="mt-1 font-bold text-sm transition-all duration-300 group-hover:text-white text-blue-600 ">Home</span>
                        </div>

                    </a>
                </li>





                <li class="transition-all duration-300 hover:bg-blue-500 group rounded-lg">
                    <a href="{{ route('dashboard.chats') }}"
                        class="nav-link flex flex-col items-center justify-center rounded-lg text-gray-500 group-hover:text-white transition-all duration-300 px-4 py-3">
                        <div class="flex flex-col justify-center items-center">
                            <div class="w-8 h-8">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="rgba(0,0,0,0.73)"
                                    class="transition-all duration-300 group-hover:fill-white fill-blue-500">
                                    <path
                                        d="M7.29117 20.8242L2 22L3.17581 16.7088C2.42544 15.3056 2 13.7025 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C10.2975 22 8.6944 21.5746 7.29117 20.8242ZM7.58075 18.711L8.23428 19.0605C9.38248 19.6745 10.6655 20 12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 13.3345 4.32549 14.6175 4.93949 15.7657L5.28896 16.4192L4.63416 19.3658L7.58075 18.711ZM7 12H9C9 13.6569 10.3431 15 12 15C13.6569 15 15 13.6569 15 12H17C17 14.7614 14.7614 17 12 17C9.23858 17 7 14.7614 7 12Z">
                                    </path>
                                </svg>
                            </div>
                            <span
                                class="mt-1 font-bold text-sm transition-all duration-300 group-hover:text-white text-blue-600">Chat</span>
                        </div>
                    </a>
                </li>


                <li class="transition-all duration-300 hover:bg-blue-500 group rounded-lg">
                    <a href="{{ route('dashboard.feed') }}"
                        class="nav-link flex flex-col items-center justify-center rounded-lg text-gray-500 group-hover:text-white transition-all duration-300 px-4 py-3">
                        <div class="flex flex-col justify-center items-center">
                            <div class="w-8 h-8">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="rgba(0,0,0,0.73)"
                                    class="transition-all duration-300 group-hover:fill-white fill-blue-500">
                                    <path
                                        d="M18.0049 6.99979H21.0049C21.5572 6.99979 22.0049 7.4475 22.0049 7.99979V19.9998C22.0049 20.5521 21.5572 20.9998 21.0049 20.9998H3.00488C2.4526 20.9998 2.00488 20.5521 2.00488 19.9998V3.99979C2.00488 3.4475 2.4526 2.99979 3.00488 2.99979H18.0049V6.99979ZM4.00488 8.99979V18.9998H20.0049V8.99979H4.00488ZM4.00488 4.99979V6.99979H16.0049V4.99979H4.00488ZM15.0049 12.9998H18.0049V14.9998H15.0049V12.9998Z">
                                    </path>
                                </svg>
                            </div>
                            <span
                                class="mt-1 font-bold text-sm transition-all duration-300 group-hover:text-white text-blue-600 ">Feed</span>
                        </div>
                    </a>
                </li>

                <li class="transition-all duration-300 hover:bg-blue-500 group rounded-lg">
                    <a href="{{ route('clients') }}"
                        class="nav-link flex flex-col items-center justify-center rounded-lg text-gray-500 group-hover:text-white transition-all duration-300 px-4 py-3">
                        <div class="flex flex-col justify-center items-center">
                            <div class="w-8 h-8">


                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    class="transition-all duration-300 group-hover:fill-white fill-blue-500"
                                    fill="rgba(0,0,0,0.7294117647058823)">
                                    <path
                                        d="M19 7H24V9H19V7ZM17 12H24V14H17V12ZM20 17H24V19H20V17ZM2 22C2 17.5817 5.58172 14 10 14C14.4183 14 18 17.5817 18 22H16C16 18.6863 13.3137 16 10 16C6.68629 16 4 18.6863 4 22H2ZM10 13C6.685 13 4 10.315 4 7C4 3.685 6.685 1 10 1C13.315 1 16 3.685 16 7C16 10.315 13.315 13 10 13ZM10 11C12.21 11 14 9.21 14 7C14 4.79 12.21 3 10 3C7.79 3 6 4.79 6 7C6 9.21 7.79 11 10 11Z">
                                    </path>
                                </svg>
                            </div>
                            <span
                                class="mt-1 font-bold text-sm transition-all duration-300 group-hover:text-white text-blue-600">Clients</span>
                        </div>
                    </a>
                </li>

                <li class="transition-all duration-300 hover:bg-blue-500 group rounded-lg">
                    <a href="{{ route('projects') }}"
                        class="nav-link flex flex-col items-center justify-center rounded-lg text-gray-500 group-hover:text-white transition-all duration-300 px-4 py-3">
                        <div class="flex flex-col justify-center items-center">
                            <div class="w-8 h-8">

                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    class="transition-all duration-300 group-hover:fill-white fill-blue-500"
                                    fill="rgba(0,0,0,0.7294117647058823)">
                                    <path
                                        d="M7 5V2C7 1.44772 7.44772 1 8 1H16C16.5523 1 17 1.44772 17 2V5H21C21.5523 5 22 5.44772 22 6V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V6C2 5.44772 2.44772 5 3 5H7ZM9 13H4V19H20V13H15V16H9V13ZM20 7H4V11H9V9H15V11H20V7ZM11 11V14H13V11H11ZM9 3V5H15V3H9Z">
                                    </path>
                                </svg>
                            </div>
                            <span
                                class="mt-1 font-bold text-sm transition-all duration-300 group-hover:text-white text-blue-600">Projects</span>
                        </div>
                    </a>
                </li>

                <li class="transition-all duration-300 hover:bg-blue-500 group rounded-lg">
                    <a href="{{ route('tasks') }}"
                        class="nav-link flex flex-col items-center justify-center rounded-lg text-gray-500 group-hover:text-white transition-all duration-300 px-4 py-3">
                        <div class="flex flex-col justify-center items-center">
                            <div class="w-8 h-8">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="rgba(0,0,0,0.73)"
                                    class="transition-all duration-300 group-hover:fill-white fill-blue-500">
                                    <path
                                        d="M19 4H5V20H19V4ZM3 2.9918C3 2.44405 3.44749 2 3.9985 2H19.9997C20.5519 2 20.9996 2.44772 20.9997 3L21 20.9925C21 21.5489 20.5551 22 20.0066 22H3.9934C3.44476 22 3 21.5447 3 21.0082V2.9918ZM11.2929 13.1213L15.5355 8.87868L16.9497 10.2929L11.2929 15.9497L7.40381 12.0607L8.81802 10.6464L11.2929 13.1213Z">
                                    </path>
                                </svg>
                            </div>
                            <span
                                class="mt-1 font-bold text-sm transition-all duration-300 group-hover:text-white text-blue-600 ">Task</span>
                        </div>
                    </a>
                </li>

                <li class="transition-all duration-300 hover:bg-blue-500 group rounded-lg">
                    <a href="{{ route('morning.discussion') }}"
                        class="nav-link flex flex-col items-center justify-center rounded-lg text-gray-500 group-hover:text-white transition-all duration-300 px-4 py-3">
                        <div class="flex flex-col justify-center items-center">
                            <div class="w-8 h-8">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="rgba(0,0,0,0.73)"
                                    class="transition-all duration-300 group-hover:fill-white fill-blue-500">
                                    <path
                                        d="M2 8.99997H5V21H2C1.44772 21 1 20.5523 1 20V9.99997C1 9.44769 1.44772 8.99997 2 8.99997ZM7.29289 7.70708L13.6934 1.30661C13.8693 1.13066 14.1479 1.11087 14.3469 1.26016L15.1995 1.8996C15.6842 2.26312 15.9026 2.88253 15.7531 3.46966L14.5998 8H21C22.1046 8 23 8.89543 23 10V12.1043C23 12.3656 22.9488 12.6243 22.8494 12.8658L19.755 20.3807C19.6007 20.7554 19.2355 21 18.8303 21H8C7.44772 21 7 20.5523 7 20V8.41419C7 8.14897 7.10536 7.89462 7.29289 7.70708Z">
                                    </path>
                                </svg>
                            </div>
                            <span
                                class="mt-1 font-bold text-xs transition-all duration-300 group-hover:text-white text-blue-600 leading-tight text-center">Mor.<br>Discussion</span>
                        </div>
                    </a>
                </li>

                <li class="transition-all duration-300 hover:bg-blue-500 group rounded-lg">
                    <a href="{{ route('social-media-tracker') }}"
                        class="nav-link flex flex-col items-center justify-center rounded-lg text-gray-500 group-hover:text-white transition-all duration-300 px-4 py-3">
                        <div class="flex flex-col justify-center items-center">
                            <div class="w-8 h-8">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="rgba(0,0,0,0.73)"
                                    class="transition-all duration-300 group-hover:fill-white fill-blue-500">
                                    <path d="M12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2ZM12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4ZM12 6C14.4853 6 16.6843 7.40213 17.7553 9.58699L15.9453 10.487C15.2078 8.97828 13.6725 8 12 8C9.79086 8 8 9.79086 8 12C8 14.2091 9.79086 16 12 16C13.6725 16 15.2078 15.0217 15.9453 13.513L17.7553 14.413C16.6843 16.5979 14.4853 18 12 18C8.68629 18 6 15.3137 6 12C6 8.68629 8.68629 6 12 6Z"></path>
                                </svg>
                            </div>
                            <span
                                class="mt-1 font-bold text-xs transition-all duration-300 group-hover:text-white text-blue-600 leading-tight text-center">Social<br>Tracker</span>
                        </div>
                    </a>
                </li>

                {{-- <li class="transition-all duration-300 hover:bg-blue-500 group rounded-lg">
                <a href="javascript:void(0)"
                    class="nav-link flex flex-col items-center justify-center rounded-lg text-gray-500 group-hover:text-white transition-all duration-300 px-4 py-3">
                    <div class="flex flex-col justify-center items-center">
                        <div class="w-8 h-8">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="rgba(0,0,0,0.73)"
                                class="transition-all duration-300 group-hover:fill-white fill-blue-500">
                                <path
                                    d="M14 21C13.4477 21 13 20.5523 13 20V12C13 11.4477 13.4477 11 14 11H20C20.5523 11 21 11.4477 21 12V20C21 20.5523 20.5523 21 20 21H14ZM4 13C3.44772 13 3 12.5523 3 12V4C3 3.44772 3.44772 3 4 3H10C10.5523 3 11 3.44772 11 4V12C11 12.5523 10.5523 13 10 13H4ZM9 11V5H5V11H9ZM4 21C3.44772 21 3 20.5523 3 20V16C3 15.4477 3.44772 15 4 15H10C10.5523 15 11 15.4477 11 16V20C11 20.5523 10.5523 21 10 21H4ZM5 19H9V17H5V19ZM15 19H19V13H15V19ZM13 4C13 3.44772 13.4477 3 14 3H20C20.5523 3 21 3.44772 21 4V8C21 8.55228 20.5523 9 20 9H14C13.4477 9 13 8.55228 13 8V4ZM15 5V7H19V5H15Z">
                                </path>
                            </svg>
                        </div>
                        <span
                            class="mt-1 font-bold text-sm transition-all duration-300 group-hover:text-white text-blue-600">CRM</span>
                    </div>
                </a>
            </li> --}}


@php
    $masterActive = request()->routeIs('employee.list', 'departments.index', 'designations.index', 'maintask.index', 'employee.task.report', 'login.ip.list');
    $analyticsActive = request()->routeIs('department.analytics');
@endphp
                {{-- @if (auth()->user()->role_id === 1 || auth()->user()->role_id === 2 || auth()->user()->role_id === 3) --}}
                <li class="transition-all duration-300 hover:bg-blue-500 group rounded-lg {{ $masterActive ? 'bg-blue-500' : '' }}">
                    <a href="javascript:void(0)" id="openSidebar"
                        class="nav-link flex flex-col items-center justify-center rounded-lg text-gray-500 group-hover:text-white transition-all duration-300 px-4 py-3">
                        <div class="flex flex-col justify-center items-center">
                            <div class="w-8 h-8">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                    class="transition-all duration-300 group-hover:fill-white {{ $masterActive ? 'fill-white' : 'fill-blue-500' }}">
                                    <path
                                        d="M12 11C14.7614 11 17 13.2386 17 16V22H15V16C15 14.4023 13.7511 13.0963 12.1763 13.0051L12 13C10.4023 13 9.09634 14.2489 9.00509 15.8237L9 16V22H7V16C7 13.2386 9.23858 11 12 11ZM5.5 14C5.77885 14 6.05009 14.0326 6.3101 14.0942C6.14202 14.594 6.03873 15.122 6.00896 15.6693L6 16L6.0007 16.0856C5.88757 16.0456 5.76821 16.0187 5.64446 16.0069L5.5 16C4.7203 16 4.07955 16.5949 4.00687 17.3555L4 17.5V22H2V17.5C2 15.567 3.567 14 5.5 14ZM18.5 14C20.433 14 22 15.567 22 17.5V22H20V17.5C20 16.7203 19.4051 16.0796 18.6445 16.0069L18.5 16C18.3248 16 18.1566 16.03 18.0003 16.0852L18 16C18 15.3343 17.8916 14.694 17.6915 14.0956C17.9499 14.0326 18.2211 14 18.5 14ZM5.5 8C6.88071 8 8 9.11929 8 10.5C8 11.8807 6.88071 13 5.5 13C4.11929 13 3 11.8807 3 10.5C3 9.11929 4.11929 8 5.5 8ZM18.5 8C19.8807 8 21 9.11929 21 10.5C21 11.8807 19.8807 13 18.5 13C17.1193 13 16 11.8807 16 10.5C16 9.11929 17.1193 8 18.5 8ZM5.5 10C5.22386 10 5 10.2239 5 10.5C5 10.7761 5.22386 11 5.5 11C5.77614 11 6 10.7761 6 10.5C6 10.2239 5.77614 10 5.5 10ZM18.5 10C18.2239 10 18 10.2239 18 10.5C18 10.7761 18.2239 11 18.5 11C18.7761 11 19 10.7761 19 10.5C19 10.2239 18.7761 10 18.5 10ZM12 2C14.2091 2 16 3.79086 16 6C16 8.20914 14.2091 10 12 10C9.79086 10 8 8.20914 8 6C8 3.79086 9.79086 2 12 2ZM12 4C10.8954 4 10 4.89543 10 6C10 7.10457 10.8954 8 12 8C13.1046 8 14 7.10457 14 6C14 4.89543 13.1046 4 12 4Z">
                                    </path>
                                </svg>
                            </div>
                            <span class="mt-1 font-bold text-sm transition-all duration-300 group-hover:text-white {{ $masterActive ? 'text-white' : 'text-blue-600' }}">Master</span>
                        </div>
                    </a>
                </li>
                <li class="transition-all duration-300 hover:bg-blue-500 group rounded-lg {{ $analyticsActive ? 'bg-blue-500' : '' }}">
                    <a href="{{ route('analytics.index') }}"
                        class="nav-link flex flex-col items-center justify-center rounded-lg text-gray-500 group-hover:text-white transition-all duration-300 px-4 py-3">
                        <div class="flex flex-col justify-center items-center">
                            <div class="w-8 h-8">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="transition-all duration-300 group-hover:fill-white {{ $analyticsActive ? 'fill-white' : 'fill-blue-500' }}" fill="currentColor"><path d="M9 2.4578V4.58152C6.06817 5.76829 4 8.64262 4 12C4 16.4183 7.58172 20 12 20C15.3574 20 18.2317 17.9318 19.4185 15H21.5422C20.2679 19.0571 16.4776 22 12 22C6.47715 22 2 17.5228 2 12C2 7.52236 4.94289 3.73207 9 2.4578ZM12 2C17.5228 2 22 6.47715 22 12C22 12.3375 21.9833 12.6711 21.9506 13H11V2.04938C11.3289 2.01672 11.6625 2 12 2ZM13 4.06189V11H19.9381C19.4869 7.38128 16.6187 4.51314 13 4.06189Z"></path></svg>
                            </div>
                            <span class="mt-1 font-bold text-sm transition-all duration-300 group-hover:text-white {{ $analyticsActive ? 'text-white' : 'text-blue-600' }}">Analytics</span>
                        </div>
                    </a>
                </li>
                {{-- @endif --}}


            </ul>
        </div>

        <div class="pb-1 mx-4">
            <ul class="mt-2 border-t-4 border-indigo-500 pt-2">
                <li class="transition-all duration-300 hover:bg-blue-500 group rounded-lg">
                    <a onclick="toggleLogoutModal()"
                        class=" nav-link  flex flex-col items-center justify-center rounded-lg text-gray-500 group-hover:text-white transition-all duration-300 px-4 py-3">
                        <div class="flex flex-col justify-center items-center">
                            <div class="h-8 w-8">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="rgba(0,0,0,0.73)"
                                    class="transition-all duration-300 group-hover:fill-white fill-blue-500">
                                    <path
                                        d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C15.2713 2 18.1757 3.57078 20.0002 5.99923L17.2909 5.99931C15.8807 4.75499 14.0285 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20C14.029 20 15.8816 19.2446 17.2919 17.9998L20.0009 17.9998C18.1765 20.4288 15.2717 22 12 22ZM19 16V13H11V11H19V8L24 12L19 16Z">
                                    </path>
                                </svg>


                            </div>
                            <span
                                class="mt-1 font-bold text-md text-blue-500 transition-all duration-300 group-hover:text-white ">Logout</span>
                        </div>

                    </a>
                </li>
            </ul>
        </div>



    </div>
</aside>
<!-- sub menu -->
{{-- @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2 || auth()->user()->role_id == 3) --}}


<section>
    <div class="md:ml-20 my-14 bg-white w-64">
        <!-- Sidebar Overlay -->
        <div id="sidebarOverlay-left" class="fixed z-30 inset-0 bg-blue-50/80 hidden"></div>
        <!-- Sidebar (Moved to Left) -->
        <div id="sidebar-left"
            class="fixed z-30 top-0 md:left-22 border border-gray-300/40 bg-gray-100/40 transform -translate-x-full transition-transform duration-300 w-64">
            <div class="">
                <div class="w-full bg-blue-100">
                    <div class="block md:flex gap-8 relative w-full pt-14">
                        <div class="bg-white md:pb-3 border-blue-500 rounded-b-md border-b-2 border-r-2 border-dashed">
                            <div
                                class="border-b border-gray-300/40 flex gap-3 items-center h-14 px-4 bg-gradient-to-l from-blue-200 to-blue-600">

                                <span class="m-0 text-xl"><i class="fa-regular fa-snowflake text-white"></i></span>
                                <h2
                                    class="text-sm transition-all text-white  duration-300 group-hover:text-white text-md font-bold uppercase">
                                    master</h2>
                            </div>
                            <button id="closeSidebar" class=""></button>
                            <div class="flex flex-col justify-between">
                                <div>
                                    <ul class=" text-gray-700 md:h-full w-64 flex flex-col gap-1">

                                        @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 3)
                                            <li
                                                class="transition-all duration-300 hover:bg-blue-500 group rounded-sm ml-3 mr-1">
                                                <a href="{{ route('employee.list') }}"
                                                    class="nav-link flex flex-col  rounded-sm text-gray-500 py-3">
                                                    <div class="flex gap-4 items-center px-3">
                                                        <div class="w-5 h-5">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                viewBox="0 0 24 24"
                                                                fill="rgba(0,0,0,0.7294117647058823)"
                                                                class="transition-all duration-300 group-hover:fill-white fill-blue-500">
                                                                <path
                                                                    d="M14 14.252V16.3414C13.3744 16.1203 12.7013 16 12 16C8.68629 16 6 18.6863 6 22H4C4 17.5817 7.58172 14 12 14C12.6906 14 13.3608 14.0875 14 14.252ZM12 13C8.685 13 6 10.315 6 7C6 3.685 8.685 1 12 1C15.315 1 18 3.685 18 7C18 10.315 15.315 13 12 13ZM12 11C14.21 11 16 9.21 16 7C16 4.79 14.21 3 12 3C9.79 3 8 4.79 8 7C8 9.21 9.79 11 12 11ZM18 17V14H20V17H23V19H20V22H18V19H15V17H18Z">
                                                                </path>
                                                            </svg>
                                                        </div>
                                                        <span
                                                            class="font-bold text-sm transition-all duration-300 group-hover:text-white text-blue-600 ">
                                                            Add Employee</span>
                                                    </div>
                                                </a>
                                            </li>
                                        @endif

                                        @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 3 || auth()->user()->role_id == 2)
                                            <li
                                                class="transition-all duration-300 hover:bg-blue-500 group rounded-sm ml-3 mr-1">
                                                <a href="{{ route('departments.index') }}"
                                                    class="nav-link flex flex-col  rounded-sm text-gray-500 py-3">
                                                    <div class="flex gap-4 items-center px-3">
                                                        <div class="w-5 h-5">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                viewBox="0 0 24 24"
                                                                fill="rgba(0,0,0,0.7294117647058823)"
                                                                class="transition-all duration-300 group-hover:fill-white fill-blue-500">

                                                                <path
                                                                    d="M21 19H23V21H1V19H3V4C3 3.44772 3.44772 3 4 3H14C14.5523 3 15 3.44772 15 4V19H19V11H17V9H20C20.5523 9 21 9.44772 21 10V19ZM5 5V19H13V5H5ZM7 11H11V13H7V11ZM7 7H11V9H7V7Z">
                                                                </path>
                                                            </svg>

                                                        </div>
                                                        <span
                                                            class="font-bold text-sm transition-all duration-300 group-hover:text-white text-blue-600 ">
                                                            Departments</span>
                                                    </div>
                                                </a>
                                            </li>
                                            <li
                                                class="transition-all duration-300 hover:bg-blue-500 group rounded-sm ml-3 mr-1">
                                                <a href="{{ route('designations.index') }}"
                                                    class="nav-link flex flex-col  rounded-sm text-gray-500 py-3">
                                                    <div class="flex gap-4 items-center px-3">
                                                        <div class="w-5 h-5">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                viewBox="0 0 24 24"
                                                                fill="rgba(0,0,0,0.7294117647058823)"
                                                                class="transition-all duration-300 group-hover:fill-white fill-blue-500">

                                                                <path
                                                                    d="M4.7134 7.12811L4.46682 7.69379C4.28637 8.10792 3.71357 8.10792 3.53312 7.69379L3.28656 7.12811C2.84706 6.11947 2.05545 5.31641 1.06767 4.87708L0.308047 4.53922C-0.102682 4.35653 -0.102682 3.75881 0.308047 3.57612L1.0252 3.25714C2.03838 2.80651 2.84417 1.97373 3.27612 0.930828L3.52932 0.319534C3.70578 -0.106511 4.29417 -0.106511 4.47063 0.319534L4.72382 0.930828C5.15577 1.97373 5.96158 2.80651 6.9748 3.25714L7.69188 3.57612C8.10271 3.75881 8.10271 4.35653 7.69188 4.53922L6.93228 4.87708C5.94451 5.31641 5.15288 6.11947 4.7134 7.12811ZM15.3144 9.53285L15.4565 9.67491C16.7513 11.018 17.3306 12.9868 16.8126 14.9201C16.1644 17.3393 13.9702 18.9984 11.5016 18.9984C9.46572 18.9984 6.78847 18.3726 4.5286 17.4841C5.73449 16.0696 6.17423 14.675 6.3285 12.805C6.36574 12.3536 6.38901 12.1741 6.43185 12.0142C7.22541 9.05261 10.0168 7.40515 12.9235 8.18399C13.8549 8.43357 14.6661 8.90783 15.3144 9.53285ZM18.2278 2.3713L13.2886 6.21289C9.34224 5.23923 5.55843 7.54646 4.5 11.4966C4.39826 11.8763 4.36647 12.262 4.33317 12.666C4.21829 14.0599 4.08554 15.6707 1 17.9966C3.5 19.4966 8 20.9984 11.5016 20.9984C14.8142 20.9984 17.8463 18.7896 18.7444 15.4377C19.0836 14.1719 19.0778 12.895 18.7847 11.7067L22.6253 6.76879C22.9349 6.3707 22.8997 5.80435 22.543 5.44774L19.5488 2.45355C19.1922 2.09694 18.6259 2.06168 18.2278 2.3713ZM16.8952 8.2852C16.8319 8.21952 16.7673 8.15494 16.7015 8.09149L15.5769 6.96685L18.7589 4.49198L20.5046 6.23774L18.0297 9.41972L16.8952 8.2852Z">
                                                                </path>
                                                            </svg>

                                                        </div>
                                                        <span
                                                            class="font-bold text-sm transition-all duration-300 group-hover:text-white text-blue-600 ">Designations</span>
                                                    </div>
                                                </a>
                                            </li>
                                        @endif

                                        <li
                                            class="transition-all duration-300 hover:bg-blue-500 group rounded-sm ml-3 mr-1">
                                            <a href="{{ route('maintask.index') }}"
                                                class="nav-link flex flex-col  rounded-sm text-gray-500 py-3">
                                                <div class="flex gap-4 items-center px-3">
                                                    <div class="w-5 h-5">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                            fill="rgba(0,0,0,0.7294117647058823)"
                                                            class="transition-all duration-300 group-hover:fill-white fill-blue-500">

                                                            <path
                                                                d="M4.7134 7.12811L4.46682 7.69379C4.28637 8.10792 3.71357 8.10792 3.53312 7.69379L3.28656 7.12811C2.84706 6.11947 2.05545 5.31641 1.06767 4.87708L0.308047 4.53922C-0.102682 4.35653 -0.102682 3.75881 0.308047 3.57612L1.0252 3.25714C2.03838 2.80651 2.84417 1.97373 3.27612 0.930828L3.52932 0.319534C3.70578 -0.106511 4.29417 -0.106511 4.47063 0.319534L4.72382 0.930828C5.15577 1.97373 5.96158 2.80651 6.9748 3.25714L7.69188 3.57612C8.10271 3.75881 8.10271 4.35653 7.69188 4.53922L6.93228 4.87708C5.94451 5.31641 5.15288 6.11947 4.7134 7.12811ZM15.3144 9.53285L15.4565 9.67491C16.7513 11.018 17.3306 12.9868 16.8126 14.9201C16.1644 17.3393 13.9702 18.9984 11.5016 18.9984C9.46572 18.9984 6.78847 18.3726 4.5286 17.4841C5.73449 16.0696 6.17423 14.675 6.3285 12.805C6.36574 12.3536 6.38901 12.1741 6.43185 12.0142C7.22541 9.05261 10.0168 7.40515 12.9235 8.18399C13.8549 8.43357 14.6661 8.90783 15.3144 9.53285ZM18.2278 2.3713L13.2886 6.21289C9.34224 5.23923 5.55843 7.54646 4.5 11.4966C4.39826 11.8763 4.36647 12.262 4.33317 12.666C4.21829 14.0599 4.08554 15.6707 1 17.9966C3.5 19.4966 8 20.9984 11.5016 20.9984C14.8142 20.9984 17.8463 18.7896 18.7444 15.4377C19.0836 14.1719 19.0778 12.895 18.7847 11.7067L22.6253 6.76879C22.9349 6.3707 22.8997 5.80435 22.543 5.44774L19.5488 2.45355C19.1922 2.09694 18.6259 2.06168 18.2278 2.3713ZM16.8952 8.2852C16.8319 8.21952 16.7673 8.15494 16.7015 8.09149L15.5769 6.96685L18.7589 4.49198L20.5046 6.23774L18.0297 9.41972L16.8952 8.2852Z">
                                                            </path>
                                                        </svg>

                                                    </div>
                                                    <span
                                                        class="font-bold text-sm transition-all duration-300 group-hover:text-white text-blue-600 ">Main
                                                        Task</span>
                                                </div>
                                            </a>
                                        </li>

                                        @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 3 || auth()->user()->role_id == 2)
                                            <li
                                                class="transition-all duration-300 hover:bg-blue-500 group rounded-sm ml-3 mr-1">
                                                <a href="{{ route('employee.task.report') }}"
                                                    class="nav-link flex flex-col  rounded-sm text-gray-500 py-3">
                                                    <div class="flex gap-4 items-center px-3">
                                                        <div class="w-5 h-5">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                viewBox="0 0 24 24"
                                                                fill="rgba(0,0,0,0.7294117647058823)"
                                                                class="transition-all duration-300 group-hover:fill-white fill-blue-500">

                                                                <path
                                                                    d="M4.7134 7.12811L4.46682 7.69379C4.28637 8.10792 3.71357 8.10792 3.53312 7.69379L3.28656 7.12811C2.84706 6.11947 2.05545 5.31641 1.06767 4.87708L0.308047 4.53922C-0.102682 4.35653 -0.102682 3.75881 0.308047 3.57612L1.0252 3.25714C2.03838 2.80651 2.84417 1.97373 3.27612 0.930828L3.52932 0.319534C3.70578 -0.106511 4.29417 -0.106511 4.47063 0.319534L4.72382 0.930828C5.15577 1.97373 5.96158 2.80651 6.9748 3.25714L7.69188 3.57612C8.10271 3.75881 8.10271 4.35653 7.69188 4.53922L6.93228 4.87708C5.94451 5.31641 5.15288 6.11947 4.7134 7.12811ZM15.3144 9.53285L15.4565 9.67491C16.7513 11.018 17.3306 12.9868 16.8126 14.9201C16.1644 17.3393 13.9702 18.9984 11.5016 18.9984C9.46572 18.9984 6.78847 18.3726 4.5286 17.4841C5.73449 16.0696 6.17423 14.675 6.3285 12.805C6.36574 12.3536 6.38901 12.1741 6.43185 12.0142C7.22541 9.05261 10.0168 7.40515 12.9235 8.18399C13.8549 8.43357 14.6661 8.90783 15.3144 9.53285ZM18.2278 2.3713L13.2886 6.21289C9.34224 5.23923 5.55843 7.54646 4.5 11.4966C4.39826 11.8763 4.36647 12.262 4.33317 12.666C4.21829 14.0599 4.08554 15.6707 1 17.9966C3.5 19.4966 8 20.9984 11.5016 20.9984C14.8142 20.9984 17.8463 18.7896 18.7444 15.4377C19.0836 14.1719 19.0778 12.895 18.7847 11.7067L22.6253 6.76879C22.9349 6.3707 22.8997 5.80435 22.543 5.44774L19.5488 2.45355C19.1922 2.09694 18.6259 2.06168 18.2278 2.3713ZM16.8952 8.2852C16.8319 8.21952 16.7673 8.15494 16.7015 8.09149L15.5769 6.96685L18.7589 4.49198L20.5046 6.23774L18.0297 9.41972L16.8952 8.2852Z">
                                                                </path>
                                                            </svg>

                                                        </div>
                                                        <span
                                                            class="font-bold text-sm transition-all duration-300 group-hover:text-white text-blue-600 ">Employee
                                                            Task Report</span>
                                                    </div>
                                                </a>
                                            </li>
                                        @endif


                                        @if (auth()->user()->role_id == 1 || auth()->user()->role_id == 2)
                                            <li
                                                class="transition-all duration-300 hover:bg-blue-500 group rounded-sm ml-3 mr-1">
                                                <a href="{{ route('login.ip.list') }}"
                                                    class="nav-link flex flex-col  rounded-sm text-gray-500 py-3">
                                                    <div class="flex gap-4 items-center px-3">
                                                        <div class="w-5 h-5">
                                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                                viewBox="0 0 24 24"
                                                                fill="rgba(0,0,0,0.7294117647058823)"
                                                                class="transition-all duration-300 group-hover:fill-white fill-blue-500">

                                                                <path
                                                                    d="M4.7134 7.12811L4.46682 7.69379C4.28637 8.10792 3.71357 8.10792 3.53312 7.69379L3.28656 7.12811C2.84706 6.11947 2.05545 5.31641 1.06767 4.87708L0.308047 4.53922C-0.102682 4.35653 -0.102682 3.75881 0.308047 3.57612L1.0252 3.25714C2.03838 2.80651 2.84417 1.97373 3.27612 0.930828L3.52932 0.319534C3.70578 -0.106511 4.29417 -0.106511 4.47063 0.319534L4.72382 0.930828C5.15577 1.97373 5.96158 2.80651 6.9748 3.25714L7.69188 3.57612C8.10271 3.75881 8.10271 4.35653 7.69188 4.53922L6.93228 4.87708C5.94451 5.31641 5.15288 6.11947 4.7134 7.12811ZM15.3144 9.53285L15.4565 9.67491C16.7513 11.018 17.3306 12.9868 16.8126 14.9201C16.1644 17.3393 13.9702 18.9984 11.5016 18.9984C9.46572 18.9984 6.78847 18.3726 4.5286 17.4841C5.73449 16.0696 6.17423 14.675 6.3285 12.805C6.36574 12.3536 6.38901 12.1741 6.43185 12.0142C7.22541 9.05261 10.0168 7.40515 12.9235 8.18399C13.8549 8.43357 14.6661 8.90783 15.3144 9.53285ZM18.2278 2.3713L13.2886 6.21289C9.34224 5.23923 5.55843 7.54646 4.5 11.4966C4.39826 11.8763 4.36647 12.262 4.33317 12.666C4.21829 14.0599 4.08554 15.6707 1 17.9966C3.5 19.4966 8 20.9984 11.5016 20.9984C14.8142 20.9984 17.8463 18.7896 18.7444 15.4377C19.0836 14.1719 19.0778 12.895 18.7847 11.7067L22.6253 6.76879C22.9349 6.3707 22.8997 5.80435 22.543 5.44774L19.5488 2.45355C19.1922 2.09694 18.6259 2.06168 18.2278 2.3713ZM16.8952 8.2852C16.8319 8.21952 16.7673 8.15494 16.7015 8.09149L15.5769 6.96685L18.7589 4.49198L20.5046 6.23774L18.0297 9.41972L16.8952 8.2852Z">
                                                                </path>
                                                            </svg>

                                                        </div>
                                                        <span
                                                            class="font-bold text-sm transition-all duration-300 group-hover:text-white text-blue-600 ">Login
                                                            IP List</span>
                                                    </div>
                                                </a>
                                            </li>
                                        @endif



                                    </ul>
                                </div>

                            </div>


                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
<section>
    <div class="md:ml-20 my-14 bg-white w-64">
        <!-- Sidebar Overlay -->
        <div id="sidebarOverlay-left-sec" class="fixed z-30 inset-0 bg-blue-50/80 hidden"></div>
        <!-- Sidebar (Moved to Left) -->
        <div id="sidebar-left-sec"
            class="fixed z-30 top-0 md:left-22 border border-gray-300/40 bg-gray-100/40 transform -translate-x-full transition-transform duration-300 ">
            <div class="">
                <div class="w-full bg-blue-100">
                    <div class="block md:flex gap-8 relative w-full pt-14">
                        <div class="bg-white md:pb-3 border-blue-500 rounded-b-md border-b-2 border-r-2 border-dashed">
                            <div
                                class="border-b border-gray-300/40 flex gap-3 items-center h-14 px-4 bg-gradient-to-l from-blue-200 to-blue-600">

                                <span class="m-0 text-xl"><i class="fa-regular fa-snowflake text-white"></i></span>
                                <h2
                                    class="text-sm transition-all text-white  duration-300 group-hover:text-white text-md font-bold uppercase">
                                    Department Analytics</h2>
                            </div>
                            <button id="closeSidebar-sec" class=""></button>
                            <div class="flex flex-col justify-between">
                                <div class=" text-gray-700 h-96  overflow-y-scroll flex flex-col gap-1 w-[600px]">
                                    <div
                                        class="grid grid-cols-2 gap-3 px-4 pb-4">

                                        @foreach ($departments as $department)

                                          <!-- Card 1 -->
                                        <a href="{{ route('department.analytics',$department->id) }}"
                                            class="group bg-white rounded-xl border-2 border-dashed border-blue-300 px-4 py-3 w-full min-w-[250px] transition-all duration-300 ease-in-out hover:shadow-xl hover:scale-[1.02] h-24 hover:bg-blue-50">
                                            <div class="flex justify-between items-center h-full">
                                                <div>
                                                    <h6 class="text-sm font-semibold text-blue-800 flex items-center">
                                                        {{ $department->name }}
                                                    </h6>

                                                    <div class="flex items-center gap-3 py-3">
                                                        <div
                                                            class="relative flex -space-x-3 avatarGroup   items-center">
                                                            @foreach ($department->employees->where('status', 'active') as $employee)
                                                            <span
                                                                class="relative  flex shrink-0 overflow-hidden rounded-full h-8 w-8 ring-1 ring-emerald-500">
                                                                <img class="aspect-square size-full"
                                                                    src="{{ asset('storage/employees/'.$employee->profile_picture) }}"
                                                                    alt="{{ $employee->name }}">
                                                            </span>
                                                            @endforeach


                                                        </div>
                                                    </div>

                                                </div>
                                                <div
                                                    class="bg-green-100 text-green-600 h-12 w-12 flex items-center justify-center rounded-full transform transition-all duration-300 ease-in-out group-hover:scale-110 group-hover:rotate-12">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-7 h-7"
                                                        viewBox="0 0 24 24" fill="currentColor">
                                                        <path
                                                            d="M12.0003 3C17.3924 3 21.8784 6.87976 22.8189 12C21.8784 17.1202 17.3924 21 12.0003 21C6.60812 21 2.12215 17.1202 1.18164 12C2.12215 6.87976 6.60812 3 12.0003 3ZM12.0003 19C16.2359 19 19.8603 16.052 20.7777 12C19.8603 7.94803 16.2359 5 12.0003 5C7.7646 5 4.14022 7.94803 3.22278 12C4.14022 16.052 7.7646 19 12.0003 19ZM12.0003 16.5C9.51498 16.5 7.50026 14.4853 7.50026 12C7.50026 9.51472 9.51498 7.5 12.0003 7.5C14.4855 7.5 16.5003 9.51472 16.5003 12C16.5003 14.4853 14.4855 16.5 12.0003 16.5ZM12.0003 14.5C13.381 14.5 14.5003 13.3807 14.5003 12C14.5003 10.6193 13.381 9.5 12.0003 9.5C10.6196 9.5 9.50026 10.6193 9.50026 12C9.50026 13.3807 10.6196 14.5 12.0003 14.5Z">
                                                        </path>
                                                    </svg>
                                                </div>
                                            </div>
                                        </a>

                                        @endforeach




                                    </div>
                                </div>

                            </div>


                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
{{-- @endif --}}
