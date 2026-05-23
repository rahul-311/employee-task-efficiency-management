@extends('dashboard.layouts.app')
@section('title','Employee listing')
@section('content')

<style>
    .tab-content.hiddenn {
          display: none;
    }
    .active-tab-content {
        display: block;
    }
    .tab.active a,
    .tab.active-tab a {
        font-weight: bold;
        background-color: #eff6ff;
        color: #2563eb;
        border-radius: 0.5rem;
    }
    .tab.active a svg,
    .tab.active-tab a svg {
        color: #2563eb;
        fill: #2563eb;
    }
    .hiddenn {
    display: none !important;
    }

    .active-tab-content {
     display: block;
     }

    /* Hide default DataTables search (we have our own) */
    #example_filter {
        display: none !important;
    }

    /* DataTables wrapper spacing */
    #example_wrapper {
        padding: 0;
    }

    /* Show entries dropdown */
    #example_length {
        padding: 12px 16px;
        font-size: 13px;
        font-weight: 500;
        color: #6b7280;
    }
    #example_length select {
        border: 1px solid #e5e7eb;
        border-radius: 0.5rem;
        padding: 6px 28px 6px 12px;
        font-size: 13px;
        font-weight: 600;
        color: #374151;
        background-color: #f9fafb;
        margin: 0 6px;
        outline: none;
        cursor: pointer;
        transition: all 0.2s;
    }
    #example_length select:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.15);
    }

    /* Info text */
    #example_info {
        padding: 12px 16px 16px;
        font-size: 13px;
        font-weight: 500;
        color: #6b7280;
    }

    /* Pagination container */
    #example_paginate {
        padding: 8px 16px 16px;
        display: flex;
        justify-content: flex-end;
        gap: 4px;
    }

    /* Pagination buttons */
    #example_paginate .paginate_button {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 12px;
        font-size: 13px;
        font-weight: 600;
        color: #374151 !important;
        background: #f9fafb !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 0.5rem;
        cursor: pointer;
        transition: all 0.2s ease;
        text-decoration: none !important;
    }
    #example_paginate .paginate_button:hover {
        background: #eff6ff !important;
        border-color: #93c5fd !important;
        color: #2563eb !important;
    }

    /* Active page */
    #example_paginate .paginate_button.current {
        background: linear-gradient(135deg, #3b82f6, #2563eb) !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.35);
    }
    #example_paginate .paginate_button.current:hover {
        background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;
        color: #ffffff !important;
    }

    /* Disabled buttons (Previous/Next) */
    #example_paginate .paginate_button.disabled {
        opacity: 0.4;
        cursor: not-allowed;
        background: #f3f4f6 !important;
        border-color: #e5e7eb !important;
        color: #9ca3af !important;
    }
    #example_paginate .paginate_button.disabled:hover {
        background: #f3f4f6 !important;
        border-color: #e5e7eb !important;
        color: #9ca3af !important;
    }

    /* Bottom bar layout */
    #example_wrapper .row:last-child,
    #example_wrapper > div:last-child {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        border-top: 1px solid #f3f4f6;
    }

</style>

 <!-- Employee listing -->

 <section class="flex -z-50 h-100">
    <div class="md:w-[80px]">

    </div>
    <div class=" w-full md:w-full border-r border-gray-400/40 md:px-2 bg-white mt-1">
        <div class="bg-white text-white">
            <div class=" bg-[#f5f6fa] h-full p-5 relative">

                {{-- Blue gradient header --}}
                <div class="shadow-lg flex flex-col justify-between w-full items-center border border-dashed border-white rounded-lg bg-[#2b7fff] mb-5">
                    <div class="w-full">
                        <div class="flex items-center justify-between h-14 px-5 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                            <div class="flex items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-white">
                                    <path d="M12 11C14.7614 11 17 13.2386 17 16V22H15V16C15 14.4023 13.7511 13.0963 12.1763 13.0051L12 13C10.4023 13 9.09634 14.2489 9.00509 15.8237L9 16V22H7V16C7 13.2386 9.23858 11 12 11ZM5.5 14C5.77885 14 6.05009 14.0326 6.3101 14.0942C6.14202 14.594 6.03873 15.122 6.00896 15.6693L6 16L6.0007 16.0856C5.88757 16.0456 5.76821 16.0187 5.64446 16.0069L5.5 16C4.7203 16 4.07955 16.5949 4.00687 17.3555L4 17.5V22H2V17.5C2 15.567 3.567 14 5.5 14ZM18.5 14C20.433 14 22 15.567 22 17.5V22H20V17.5C20 16.7203 19.4051 16.0796 18.6445 16.0069L18.5 16C18.3248 16 18.1566 16.03 18.0003 16.0852L18 16C18 15.3343 17.8916 14.694 17.6915 14.0956C17.9499 14.0326 18.2211 14 18.5 14ZM5.5 8C6.88071 8 8 9.11929 8 10.5C8 11.8807 6.88071 13 5.5 13C4.11929 13 3 11.8807 3 10.5C3 9.11929 4.11929 8 5.5 8ZM18.5 8C19.8807 8 21 9.11929 21 10.5C21 11.8807 19.8807 13 18.5 13C17.1193 13 16 11.8807 16 10.5C16 9.11929 17.1193 8 18.5 8ZM5.5 10C5.22386 10 5 10.2239 5 10.5C5 10.7761 5.22386 11 5.5 11C5.77614 11 6 10.7761 6 10.5C6 10.2239 5.77614 10 5.5 10ZM18.5 10C18.2239 10 18 10.2239 18 10.5C18 10.7761 18.2239 11 18.5 11C18.7761 11 19 10.7761 19 10.5C19 10.2239 18.7761 10 18.5 10ZM12 2C14.2091 2 16 3.79086 16 6C16 8.20914 14.2091 10 12 10C9.79086 10 8 8.20914 8 6C8 3.79086 9.79086 2 12 2ZM12 4C10.8954 4 10 4.89543 10 6C10 7.10457 10.8954 8 12 8C13.1046 8 14 7.10457 14 6C14 4.89543 13.1046 4 12 4Z"></path>
                                </svg>
                                <h1 class="font-bold text-lg text-white">Employee Management</h1>
                            </div>
                            <span class="text-xs text-white/90 bg-white/20 px-3 py-1 rounded-md font-medium">
                                {{ $employees->count() }} Employees
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Tab navigation --}}
                <ul id="profile-tab-container" class="sticky top-15 w-full flex z-20 gap-2 text-gray-700 text-sm font-medium items-center bg-white px-3 h-16 border border-gray-200 rounded-lg shadow-sm">
                   
                    <li class="tab cursor-pointer tracking-normal active-tab active" data-tab="tab1">
                        <a href="#"
                            class="tab-link flex items-center gap-2 rounded-lg px-4 py-2.5 whitespace-nowrap text-sm font-semibold transition-all duration-300 hover:bg-blue-50 hover:text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                <path d="M12.4142 5H21C21.5523 5 22 5.44772 22 6V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3H10.4142L12.4142 5ZM4 5V19H20V7H11.5858L9.58579 5H4ZM11 9H13V17H11V9ZM15 12H17V17H15V12ZM7 14H9V17H7V14Z"></path>
                            </svg>
                            <span>Manage Employees</span>
                        </a>
                    </li>

                    <li class="tab cursor-pointer tracking-normal" data-tab="tab2">
                        <a href="#"
                            class="tab-link flex items-center gap-2 rounded-lg px-4 py-2.5 whitespace-nowrap text-sm font-semibold transition-all duration-300 hover:bg-blue-50 hover:text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                <path d="M14 14.252V16.3414C13.3744 16.1203 12.7013 16 12 16C8.68629 16 6 18.6863 6 22H4C4 17.5817 7.58172 14 12 14C12.6906 14 13.3608 14.0875 14 14.252ZM12 13C8.685 13 6 10.315 6 7C6 3.685 8.685 1 12 1C15.315 1 18 3.685 18 7C18 10.315 15.315 13 12 13ZM12 11C14.21 11 16 9.21 16 7C16 4.79 14.21 3 12 3C9.79 3 8 4.79 8 7C8 9.21 9.79 11 12 11ZM18 17V14H20V17H23V19H20V22H18V19H15V17H18Z"></path>
                            </svg>
                            <span>Add Employee</span>
                        </a>
                    </li>

                    <li class="tab cursor-pointer tracking-normal" data-tab="tab3">
                        <a href="#"
                            class="tab-link flex items-center gap-2 rounded-lg px-4 py-2.5 whitespace-nowrap text-sm font-semibold transition-all duration-300 hover:bg-blue-50 hover:text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                <path d="M21.7267 2.95694L16.2734 22.0432C16.1225 22.5716 15.7979 22.5956 15.5563 22.1126L11 13L1.9229 9.36919C1.41322 9.16532 1.41953 8.86022 1.95695 8.68108L21.0432 2.31901C21.5716 2.14285 21.8747 2.43866 21.7267 2.95694ZM19.0353 5.09647L6.81221 9.17085L12.4488 11.4255L15.4895 17.5068L19.0353 5.09647Z"></path>
                            </svg>
                            <span>Invite Employee</span>
                        </a>
                    </li>





                   

                </ul>

                <!-- Tab Content -->
                <div class="mt-5">
                    
                    <div class="tab-content" id="tab1">

                        @if(session('success'))
                        <div class="p-4 mt-2 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200" role="alert">
                            <span class="font-medium">{{ session('success') }}</span>
                        </div>
                        @endif

                        @if(session('error'))
                        <div class="p-4 mt-2 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200" role="alert">
                            <span class="font-medium">{{ session('error') }}</span>
                        </div>
                        @endif

                        <div class="bg-white rounded-lg shadow-md border border-gray-200/60 overflow-hidden">
                            {{-- Table header with search & filter --}}
                            <div class="flex items-center justify-between h-14 px-5 bg-gradient-to-l from-blue-200 to-blue-600">
                                <h2 class="font-bold text-md text-white">Manage Employees</h2>
                                <div class="flex items-center gap-3">
                                    <select id="status-filter"
                                        class="py-2 px-3 text-sm text-gray-700 border-0 rounded-lg bg-white/90 focus:ring-2 focus:ring-blue-300 font-medium cursor-pointer">
                                        <option value="active" selected>Active</option>
                                        <option value="inactive">Inactive</option>
                                        <option value="all">All</option>
                                    </select>
                                    <div class="relative w-56">
                                        <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                            <svg class="w-4 h-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20">
                                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z"/>
                                            </svg>
                                        </div>
                                        <input type="search" id="employee-search"
                                            class="block w-full py-2 ps-10 text-sm text-gray-900 border-0 rounded-lg bg-white/90 focus:ring-2 focus:ring-blue-300 placeholder:text-gray-400"
                                            placeholder="Search employees...">
                                    </div>
                                </div>
                            </div>

                            {{-- Employee Table --}}
                            <div class="overflow-x-auto">
                                <table class="w-full text-left table-auto" id="example">
                                    <thead class="bg-gray-50 border-b border-gray-200">
                                        <tr>
                                            <th class="px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">#</th>
                                            <th class="px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Employee</th>
                                            <th class="px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Position</th>
                                            <th class="px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Contact</th>
                                            <th class="px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Info</th>
                                            <th class="px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider">Status</th>
                                            <th class="px-4 py-3 text-xs font-bold text-gray-500 uppercase tracking-wider text-center">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100">

                                        @php $count = 1; @endphp

                                        @foreach ($employees as $employee)
                                        <tr class="hover:bg-blue-50/40 transition-colors duration-200 {{ ($employee->status ?? 'active') === 'inactive' ? 'opacity-50' : '' }}" data-id="{{ $employee->id }}" data-employee-status="{{ $employee->status ?? 'active' }}">

                                            <td class="px-4 py-3 text-sm font-medium text-gray-500">{{ $count++ }}</td>

                                            {{-- Employee info: photo + name --}}
                                            <td class="px-4 py-3">
                                                <a href="{{ route('employee.details', $employee->id) }}" class="flex items-center gap-3 group">
                                                    @if ($employee->profile_picture && !empty($employee->profile_picture))
                                                        <img src="{{ asset('storage/employees/' . $employee->profile_picture) }}"
                                                            class="w-10 h-10 rounded-full object-cover ring-2 ring-blue-200 group-hover:ring-blue-400 transition-all" alt="{{ $employee->name }}">
                                                    @else
                                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white font-bold text-sm ring-2 ring-blue-200">
                                                            {{ strtoupper(substr($employee->name, 0, 1)) }}
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <p class="text-sm font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">{{ $employee->name }}</p>
                                                        @if($employee->department)
                                                            <span class="text-xs text-gray-400">{{ $employee->department->name }}</span>
                                                        @endif
                                                    </div>
                                                </a>
                                            </td>

                                            {{-- Position --}}
                                            <td class="px-4 py-3">
                                                @if ($employee->designation)
                                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                                        {{ $employee->designation->name }}
                                                    </span>
                                                @else
                                                    <span class="text-xs text-gray-400 italic">No Designation</span>
                                                @endif
                                            </td>

                                            {{-- Contact --}}
                                            <td class="px-4 py-3 text-sm text-gray-600">
                                                @if ($employee->email)
                                                    <div class="flex items-center gap-1.5 mb-1">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-gray-400 flex-shrink-0">
                                                            <path d="M3 3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3ZM20 7.23792L12.0718 14.338L4 7.21594V19H20V7.23792ZM4.51146 5L12.0619 11.662L19.501 5H4.51146Z"></path>
                                                        </svg>
                                                        <span class="text-xs truncate max-w-[180px]">{{ $employee->email }}</span>
                                                    </div>
                                                @endif
                                                @if ($employee->mobile_num)
                                                    <div class="flex items-center gap-1.5">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-gray-400 flex-shrink-0">
                                                            <path d="M9.36556 10.6821C10.302 12.3288 11.6712 13.698 13.3179 14.6344L14.2024 13.3961C14.4965 12.9845 15.0516 12.8573 15.4956 13.0998C16.9024 13.8683 18.4571 14.3353 20.0789 14.4637C20.5906 14.5049 21 14.9389 21 15.4525V19.9525C21 20.4489 20.6135 20.8634 20.1193 20.9049C19.5369 20.9535 18.9478 20.978 18.3539 20.978C9.16325 20.978 1.67188 13.4866 1.67188 4.29602C1.67188 3.70208 1.69639 3.11301 1.74502 2.53065C1.78657 2.03648 2.20107 1.64999 2.69749 1.64999H7.19749C7.71107 1.64999 8.14507 2.05941 8.18627 2.57106C8.31467 4.19288 8.78167 5.74763 9.55017 7.15439C9.79265 7.59841 9.66544 8.15348 9.25387 8.44759L7.96556 9.36215Z"></path>
                                                        </svg>
                                                        <span class="text-xs">{{ $employee->mobile_num }}</span>
                                                    </div>
                                                @endif
                                            </td>

                                            {{-- Info --}}
                                            <td class="px-4 py-3 text-xs text-gray-500">
                                                @if ($employee->gender)
                                                    <span class="block">{{ $employee->gender }}</span>
                                                @endif
                                                @if ($employee->joining_date)
                                                    <span class="block text-gray-400">Joined: {{ $employee->joining_date }}</span>
                                                @endif
                                                @if ($employee->blood_group)
                                                    <span class="inline-flex items-center mt-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-red-50 text-red-600 border border-red-200">{{ $employee->blood_group }}</span>
                                                @endif
                                            </td>

                                            {{-- Status --}}
                                            <td class="px-4 py-3">
                                                @php $empStatus = $employee->status ?? 'active'; @endphp
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold {{ $empStatus === 'active' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-600 border border-red-200' }}">
                                                    <span class="w-1.5 h-1.5 rounded-full {{ $empStatus === 'active' ? 'bg-green-500' : 'bg-red-500' }}"></span>
                                                    {{ ucfirst($empStatus) }}
                                                </span>
                                            </td>

                                            {{-- Actions --}}
                                            <td class="px-4 py-3">
                                                <div class="flex justify-center items-center gap-2">
                                                    <button onclick="openEmployeModal({{ $employee->id }})" data-id="{{ $employee->id }}"
                                                        class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all duration-200" title="Edit">
                                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
                                                            <path d="M15.7279 9.57627L14.3137 8.16206L5 17.4758V18.89H6.41421L15.7279 9.57627ZM17.1421 8.16206L18.5563 6.74785L17.1421 5.33363L15.7279 6.74785L17.1421 8.16206ZM7.24264 20.89H3V16.6473L16.435 3.21231C16.8256 2.82179 17.4587 2.82179 17.8492 3.21231L20.6777 6.04074C21.0682 6.43126 21.0682 7.06443 20.6777 7.45495L7.24264 20.89Z"></path>
                                                        </svg>
                                                    </button>
                                                    <button onclick="toggleEmployeeStatus({{ $employee->id }}, this)"
                                                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold border-2 border-dashed transition-all duration-300 {{ $empStatus === 'active' ? 'bg-green-50 text-green-700 border-green-300 hover:bg-red-50 hover:text-red-700 hover:border-red-300' : 'bg-red-50 text-red-700 border-red-300 hover:bg-green-50 hover:text-green-700 hover:border-green-300' }}"
                                                        data-status="{{ $empStatus }}">
                                                        {{ $empStatus === 'active' ? 'Deactivate' : 'Activate' }}
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforeach

                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="tab-content hiddenn" id="tab2">
                        <div class=" ">
                            <div
                                class="bg-white w-full m-0 p-4 border border-gray-400/20 font-semibold text-lg text-gray-800">
                                Add Employee
                            </div>
                            <form class="space-y-3 border border-gray-200/50 bg-white p-6 rounded-sm shadow-[5px]"
                                action="{{ route('add.employee') }}" method="post" enctype="multipart/form-data">
                            @csrf
                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="name"
                                            class="block mb-2 text[5px] font-medium text-gray-900 ">
                                            Your Name</label>
                                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            placeholder="Your Name" required="">
                                         @error('name')
                                         
                                         <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                                            <span class="font-medium">{{ $message }}</div>

                                         @enderror
                                            
                                    </div>
                                    <div>
                                        <label for="Employee Id"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Employee Id</label>
                                        <input type="text" name="employee_id" id="employee_id" value="{{ old('employee_id') }}"
                                            class="bg-gray-50/70  border border-gray-300 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            placeholder="Employee Id" required="">
                                            @error('employee_id')
                                         
                                            <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                                               <span class="font-medium">{{ $message }}</div>
   
                                            @enderror
                                    </div>
                                </div>
                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="Email Id"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Your Email</label>
                                        <input type="text" name="email" id="email" value="{{ old('email') }}"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            placeholder="Email Id" required="">
                                            @error('email')
                                         
                                            <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                                               <span class="font-medium">{{ $message }}</div>
   
                                            @enderror
                                    </div>
                                    <div>
                                        <label for="Mobile Number"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Mobile Number</label>
                                        <input type="text" name="mobile_num" id="mobile_num" minlength="10" maxlength="10" value="{{ old('mobile_num') }}"
                                            class="bg-gray-50/70  border border-gray-300 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            placeholder="Mobile Number" required="">
                                            @error('mobile_num')
                                         
                                            <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                                               <span class="font-medium">{{ $message }}</div>
   
                                            @enderror
                                    </div>
                                </div>
                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="countries"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Department</label>
                                        <select id="department1" name="department" 
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" required="">

                                            <option value="" selected disabled>Select Departments</option>

                                            @foreach ($departments as $department)
                                            
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
   
                                            @endforeach
   
                                        </select>
                                    </div>
                                    <div>
                                        <label for="countries"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Designation</label>
                                        <select id="designation1" name="designation"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" required="">

                                            <option value="" selected disabled>Select Designation</option>
   
                                        </select>
                                    </div>
                                </div>
                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="role"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Role</label>
                                        <select id="roles" name="role_id"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" required="">

                                            <option value="" selected disabled>Select Role</option>
                                           @foreach ($emp_roles as $role)
                                           <option value="{{ $role->id }}">{{ $role->name }}</option>
                                           @endforeach 
                                           
                                          
                                          
                                        </select>
                                    </div>
                                    <div>
                                        <label for="Joining Date"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Joining Date</label>
                                        <input type="date" name="joining_date" id="joining_date" value="{{ old('joining_date') }}"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            placeholder="Joining Date" >
                                            @error('joining_date')
                                         
                                            <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                                               <span class="font-medium">{{ $message }}</div>
   
                                            @enderror
                                    </div>
                                  
                                </div>
                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="Birthday Date"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Birthday Date</label>
                                        <input type="date" name="dob" id="dob" value="{{ old('dob') }}"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            placeholder="Birthday Date" >
                                            @error('dob')
                                         
                                            <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                                               <span class="font-medium">{{ $message }}</div>
   
                                            @enderror
                                    </div>
                                    <div>
                                        <label for="Blood Group"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Blood Group</label>
                                        <input type="text" name="blood_group" id="blood_group" value="{{ old('blood_group') }}"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            placeholder="Blood Group" >
                                            @error('blood_group')
                                         
                                            <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                                               <span class="font-medium">{{ $message }}</div>
   
                                            @enderror
                                    </div>
                                </div>
                                <div class="grid md:grid-cols-2 gap-3">

                                    <div>
                                        <label for="gender"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Gender</label>
                                        <select id="gender" name="gender" 
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" required>

                                            <option value="" selected disabled>Select Gender</option>
                                            <option value="Male">Male</option>
                                            <option value="Female">Female</option>
                                          
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block mb-2 text-sm font-medium text-gray-900 "
                                            for="profile_picture">Upload file</label>
                                        <input
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            type="file" name="profile_picture" required>
                                            @error('profile_picture')
                                         
                                            <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                                               <span class="font-medium">{{ $message }}</div>
   
                                            @enderror
                                    </div>
                                </div>

                                <button type="submit"
                                    class="w-full mt-3 md:w-64 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ">Add
                                    Employee</button>

                            </form>
                        </div>
                    </div>

                    <div class="tab-content hiddenn" id="tab3">
                        <div class=" ">
                            <div
                                class="bg-white w-full m-0  p-4 border border-gray-400/20 font-semibold text-lg text-gray-800">
                                Invite Employee
                            </div>
                            <form class="space-y-3 border border-gray-200/50 bg-white p-6 rounded-sm shadow-[5px]"
                                action="{{ route('invite.employee') }}" method="post">

                                @csrf


                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="Email Id"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">
                                            Your Email</label>
                                        <input type="email" name="email" id="Email"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                                            placeholder="Email Id" required="">
                                        
                                        @error('email')
                                        
                                        <div class="p-4 mt-2 mb-4 text-xs text-red-800 rounded-lg bg-red-50 " role="alert">
                                            <span class="font-medium">Danger alert!</span> Change a few things up and try submitting again.
                                          </div>

                                        @enderror
                                            
                                    </div>
                                    <div>
                                        <label for="role"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">Select
                                            Role</label>
                                        <select id="role" name="role"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm">

                                            <option value="" selected disabled>Select Role</option>

                                         @foreach ($emp_roles as $role)
                                         
                                         <option value="{{ $role->id }}">{{ $role->name }}</option>

                                         @endforeach

                                           
                                           
                                        </select>
                                    </div>
                                </div>
                                <div class="grid md:grid-cols-2 gap-3">
                                    <div>
                                        <label for="department"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">Select
                                            Department</label>
                                        <select id="department" name="department"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm">

                                            <option value="" selected disabled>Select Departments</option>

                                            @foreach ($departments as $department)
                                            
                                            <option value="{{ $department->id }}">{{ $department->name }}</option>
   
                                            @endforeach
   
                                        </select>
                                    </div>
                                    <div>
                                        <label for="designation"
                                            class="block mb-2 text-sm font-medium text-gray-900 ">Select
                                            Designation</label>
                                        <select id="designation" name="designation"
                                            class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm">

                                            <option value="" selected disabled>Select Designation</option>
   
                                        </select>
                                    </div>
                                </div>
                                <button type="submit"
                                    class="w-full mt-3 md:w-64 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ">Send
                                    Invitation</button>

                            </form>
                        </div>
                    </div>


                </div>
            </div>

        </div>
    </div>
</section>
<section>
    <div class="md:ml-20 my-14 bg-white">
        <!-- Sidebar Modal -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-white/95 bg-opacity-50 hidden"></div>

        <div id="sidebar"
            class="fixed top-0 right-0 h-full border border-gray-300/40 bg-gray-100/40 transform translate-x-full transition-transform duration-300">
            <div class="p-6 mt-15 overflow-y-scroll h-full">
                <div class="flex items-center justify-between border-b border-gray-300/40 pb-3 mb-4">
                    <h2 class="text-xl font-semibold">Employees Details</h2>
                    <button id="closeSidebar" class="text-gray-500 hover:text-gray-800 text-2xl">&times;</button>
                </div>
                <form>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block  cursor-pointer text-sm font-semibold ">Employee ID</label>
                            <input type="text" class="w-full border border-gray-400/40 rounded-lg px-4 py-2 mt-1"
                                value="" placeholder="Employee ID">
                        </div>
                        <div>
                            <label class="block  cursor-pointer text-sm font-semibold ">Employee Name</label>
                            <input type="text" class="w-full border border-gray-400/40 rounded-lg px-4 py-2 mt-1"
                                value="" placeholder="Employee Name">
                        </div>
                       
                        <div class="mt-6 flex space-x-4">
                            <button class="bg-blue-600 text-white px-6 py-2 rounded-lg">Submit</button>
                            <button id="closeSidebarBtn"
                                class="bg-red-500 text-white px-6 py-2 rounded-lg">Cancel</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>



    </div>
</section>


  <!-- Modal -->
  <div id="employe-modal-container"
  class="fixed inset-0 bg-black/50 flex items-center justify-center hidden opacity-0 transition-opacity duration-300 ease-in-out z-50 ">
  <div
      class=" task-modal-content bg-white w-full max-w-2xl p-4 rounded-lg shadow-lg transform scale-95 transition-transform duration-300 ease-in-out ">
      <!-- Close Button -->
      <button onclick="closeEmployeModal()"
          class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 transition">
          ✖
      </button>

      <div class="py-2 ">
         <div
             class="bg-white w-full m-0 px-2 py-4 border border-gray-400/20 font-semibold text-lg text-gray-800">
             Edit Employee Details
         </div>
         <form id="employeeForm" class="space-y-3 border border-gray-200/50 bg-white p-4 rounded-sm shadow-[5px]"
            enctype="multipart/form-data">

            @csrf
              <input type="hidden" id="emp_employee_id" name="emp_employee_id">

             <div class="grid md:grid-cols-3 gap-3">
                 <div>
                     <label for="emp_username"
                         class="block mb-2 text[5px] font-medium text-gray-900 ">
                         Your Name</label>
                     <input type="text" name="emp_username" id="emp_username"
                         class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                         placeholder="Your Name" required="">
                 </div>
                 <div>
                     <label for="employeeId"
                         class="block mb-2 text-sm font-medium text-gray-900 ">
                         Employee Id</label>
                     <input type="text" name="employeeId" id="employeeId"
                         class="bg-gray-50/70  border border-gray-300 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                         placeholder="Employee Id" required="">
                 </div>
                 <div>
                     <label for="emp_email"
                         class="block mb-2 text-sm font-medium text-gray-900 ">
                         Your Email</label>
                     <input type="text" name="emp_email" id="emp_email"
                         class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                         placeholder="Email Id" required="">
                 </div>
             </div>
             <div class="grid md:grid-cols-3 gap-3">
                 
                 <div>
                     <label for="emp_mobile"
                         class="block mb-2 text-sm font-medium text-gray-900 ">
                         Mobile Number</label>
                     <input type="text" name="emp_mobile" id="emp_mobile"
                         class="bg-gray-50/70  border border-gray-300 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                         placeholder="Mobile Number" required="">
                 </div>
                 <div>
                     <label for="countries"
                         class="block mb-2 text-sm font-medium text-gray-900 ">Department</label>
                         <select id="emp_department" name="emp_department" 
                         class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" required="">

                         <option value="" selected disabled>Select Departments</option>

                         @foreach ($departments as $department)
                         
                         <option value="{{ $department->id }}">{{ $department->name }}</option>

                         @endforeach

                        </select>
                 </div>
                 <div>
                    <label for="designation"
                        class="block mb-2 text-sm font-medium text-gray-900 ">Designation</label>
                        <select id="emp_designation" name="emp_designation"
                        class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" required="">

                        <option value="" selected disabled>Select Designation</option>

                    </select>
                </div>
                
             </div>
             
             <div class="grid md:grid-cols-3 gap-3">
                <div>
                    <label for="emp_roles"
                        class="block mb-2 text-sm font-medium text-gray-900 ">Select
                        Role</label>

                        <select id="emp_roles" name="emp_roles"
                        class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm" required="">

                        <option value="" selected disabled>Select Role</option>
                       @foreach ($emp_roles as $role)
                       <option value="{{ $role->id }}">{{ $role->name }}</option>
                       @endforeach 
                     
                      
                    </select>
                </div>
                 <div>
                     <label for="joining_date"
                         class="block mb-2 text-sm font-medium text-gray-900 ">
                         Joining Date</label>
                     <input type="date" name="joining_date" id="joining_date"
                         class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                         placeholder="Joining Date" required="">
                 </div>
                 <div>
                     <label for="birth_date"
                         class="block mb-2 text-sm font-medium text-gray-900 ">
                         Birthday Date</label>
                     <input type="date" name="birth_date" id="birth_date"
                         class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                         placeholder="Birthday Date" required="">
                 </div>
                 
             </div>
             <div class="grid md:grid-cols-3 gap-3">
                 
                 <div>
                     <label for="blood_group"
                         class="block mb-2 text-sm font-medium text-gray-900 ">
                         Blood Group</label>
                     <input type="text" name="blood_group" id="blood_group"
                         class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm"
                         placeholder="Blood Group" required="">
                 </div>
                 <div>
                     <label for="emp_gender"
                         class="block mb-2 text-sm font-medium text-gray-900 ">
                         Gender</label>
                     <select id="emp_gender" name="emp_gender"
                         class="bg-gray-50/40  border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2  placeholder:text-sm">

                         <option value="" selected disabled>select Gender</option>
                         <option>Male</option>
                         <option>Female</option>
                       
                     </select>
                 </div>
                 <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 "
                        for="user_avatar">Upload file</label>
                    
                    <!-- Profile Picture Preview -->
                    <div id="profile-picture-preview" class="mb-2">
                        <img id="profile-picture-img" src="" alt="Profile Picture" class="w-20 h-20 object-cover rounded-full border" style="display: none;">
                    </div>
                
                    <input
                        class="bg-gray-50/40 border border-gray-300/60 text-gray-900 rounded-sm focus:ring-blue-600 focus:border-blue-600 block w-full p-2 placeholder:text-sm"
                        type="file" name="profile_picture" id="profile_picture">
                </div>
                
             </div>
           
             <button type="submit"
                 class="w-full mt-3 md:w-64 text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center ">Register
                 Employee</button>

         </form>
     </div>
  </div>
</div>





<!-- Employee listing -->


<script>
    document.addEventListener("DOMContentLoaded", function () {
        const tabs = document.querySelectorAll(".tab");

        tabs.forEach(tab => {
            tab.addEventListener("click", function (event) {
                event.preventDefault();

                // Remove active class from all tabs
                tabs.forEach(t => t.classList.remove("active"));

                // Add active class to the clicked tab
                tab.classList.add("active");
            });
        });
    });

    document.addEventListener("DOMContentLoaded", function () {
        const tabs = document.querySelectorAll(".tab");
        const contents = document.querySelectorAll(".tab-content");

        tabs.forEach(tab => {
            tab.addEventListener("click", function () {
                const target = this.getAttribute("data-tab");

                // Remove active class from all tabs and hide all contents
                tabs.forEach(t => t.classList.remove("active-tab"));
                contents.forEach(c => c.classList.add("hiddenn"));

                // Add active class to clicked tab and show corresponding content
                this.classList.add("active-tab");
                document.getElementById(target).classList.remove("hiddenn");
            });
        });
    });

</script>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#department').on('change', function() {
            var departmentId = $(this).val();

            if (departmentId) {
                $.ajax({
                    url: "{{ route('get.designations') }}",
                    type: "GET",
                    data: { department_id: departmentId },
                    success: function(response) {
                        $('#designation').empty().append('<option value="" selected disabled>Select Designation</option>');
                        $.each(response, function(key, value) {
                            $('#designation').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#designation').empty().append('<option value="" selected disabled>Select Designation</option>');
            }
        });
    });
</script>


<script>
    $(document).ready(function() {
        $('#department1').on('change', function() {
            var departmentId = $(this).val();

            if (departmentId) {
                $.ajax({
                    url: "{{ route('get.designations') }}",
                    type: "GET",
                    data: { department_id: departmentId },
                    success: function(response) {
                        $('#designation1').empty().append('<option value="" selected disabled>Select Designation</option>');
                        $.each(response, function(key, value) {
                            $('#designation1').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#designation1').empty().append('<option value="" selected disabled>Select Designation</option>');
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        $('#emp_department').on('change', function() {
            var emp_departmentId = $(this).val();

            if (emp_departmentId) {
                $.ajax({
                    url: "{{ route('get.designations') }}",
                    type: "GET",
                    data: { department_id: emp_departmentId },
                    success: function(response) {
                        $('#emp_designation').empty().append('<option value="" selected disabled>Select Designation</option>');
                        $.each(response, function(key, value) {
                            $('#emp_designation').append('<option value="' + value.id + '">' + value.name + '</option>');
                        });
                    }
                });
            } else {
                $('#emp_designation').empty().append('<option value="" selected disabled>Select Designation</option>');
            }
        });
    });
</script>





{{-- Edit script of employee details --}}
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const taskModalContainer = document.getElementById('employe-modal-container');

        function openEmployeModal(employeeId) {
            // Show the modal
            taskModalContainer.classList.remove('hidden');
            setTimeout(() => {
                taskModalContainer.classList.remove('opacity-0');
                const modalContent = taskModalContainer.querySelector('.task-modal-content');
                if (modalContent) {
                    modalContent.classList.remove('scale-95');
                    modalContent.classList.add('scale-100');
                }
            }, 10);

            // Fetch employee data
            fetch(`/employees/${employeeId}/edit`)
                .then(response => response.json())
                .then(data => {
                    // Populate the form fields
                    document.getElementById('emp_employee_id').value = data.id || '';
                    document.getElementById('emp_username').value = data.name || '';
                    document.getElementById('employeeId').value = data.employee_id || '';
                    document.getElementById('emp_email').value = data.email || '';
                    document.getElementById('emp_mobile').value = data.mobile || '';
                    document.getElementById('emp_department').value = data.department_id || '';
                    document.getElementById('emp_designation').innerHTML = `<option value="">Select Designation</option>`;
                    
                    // Populate designations based on department
                    if (data.designations && data.designations.length) {
                        data.designations.forEach(des => {
                            const selected = des.id == data.designation_id ? 'selected' : '';
                            document.getElementById('emp_designation').innerHTML += `<option value="${des.id}" ${selected}>${des.name}</option>`;
                        });
                    }

                    document.getElementById('emp_roles').value = data.role_id || '';
                    document.getElementById('joining_date').value = data.joining_date || '';
                    document.querySelectorAll('birth_date').value = data.birthday || '';
                    document.getElementById('blood_group').value = data.blood_group || '';
                    document.getElementById('emp_gender').value = data.gender || '';


                      // Set profile picture
                      const profileImage = document.getElementById('profile-picture-img');
                    if (data.profile_picture) {
                        profileImage.src = `/storage/employees/${data.profile_picture}`;
                        profileImage.style.display = 'block';
                    } else {
                        profileImage.style.display = 'none';
                    }


                });
        }

        function closeEmployeModal() {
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
                closeEmployeModal();
            }
        });

        window.openEmployeModal = openEmployeModal;
        window.closeEmployeModal = closeEmployeModal;
    });
</script>

    
<script>
    
    document.getElementById('employeeForm').addEventListener('submit', function(e) {
        e.preventDefault();
    
        const form = e.target;
        const formData = new FormData(form);
        const employeeId = formData.get('emp_employee_id');
    
        fetch(`/employees/${employeeId}`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            // Close modal
            document.getElementById('employe-modal-container').classList.add('hidden');
    
            // Update the row in the table
            updateEmployeeRow(data.employee);
    
            // Optionally, show a toast message or success alert
        })
        .catch(error => {
            console.error('Error:', error);
        });
    });
    
    function updateEmployeeRow(employee) {
        const row = document.querySelector(`tr[data-id="${employee.id}"]`);
        if (!row) return;

        const profileImage = employee.profile_picture
            ? `/storage/employees/${employee.profile_picture}`
            : null;

        const status = employee.status || 'active';
        const isActive = status === 'active';
        const statusBadgeClass = isActive ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-600 border border-red-200';
        const statusDotClass = isActive ? 'bg-green-500' : 'bg-red-500';
        const btnClass = isActive
            ? 'bg-green-50 text-green-700 border-green-300 hover:bg-red-50 hover:text-red-700 hover:border-red-300'
            : 'bg-red-50 text-red-700 border-red-300 hover:bg-green-50 hover:text-green-700 hover:border-green-300';

        const avatarHtml = profileImage
            ? `<img src="${profileImage}" class="w-10 h-10 rounded-full object-cover ring-2 ring-blue-200" alt="${employee.name}">`
            : `<div class="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white font-bold text-sm ring-2 ring-blue-200">${employee.name.charAt(0).toUpperCase()}</div>`;

        // Keep the row number from existing first td
        const currentNum = row.querySelector('td')?.textContent?.trim() || '';

        row.setAttribute('data-employee-status', status);
        row.className = `hover:bg-blue-50/40 transition-colors duration-200 ${!isActive ? 'opacity-50' : ''}`;
        row.innerHTML = `
            <td class="px-4 py-3 text-sm font-medium text-gray-500">${currentNum}</td>
            <td class="px-4 py-3">
                <a href="/employees-details/${employee.id}" class="flex items-center gap-3 group">
                    ${avatarHtml}
                    <div>
                        <p class="text-sm font-semibold text-gray-800 group-hover:text-blue-600 transition-colors">${employee.name}</p>
                        ${employee.department_name ? `<span class="text-xs text-gray-400">${employee.department_name}</span>` : ''}
                    </div>
                </a>
            </td>
            <td class="px-4 py-3">
                ${employee.designation_name ? `<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">${employee.designation_name}</span>` : '<span class="text-xs text-gray-400 italic">No Designation</span>'}
            </td>
            <td class="px-4 py-3 text-sm text-gray-600">
                ${employee.email ? `<div class="flex items-center gap-1.5 mb-1"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-gray-400"><path d="M3 3H21C21.5523 3 22 3.44772 22 4V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3ZM20 7.23792L12.0718 14.338L4 7.21594V19H20V7.23792ZM4.51146 5L12.0619 11.662L19.501 5H4.51146Z"></path></svg><span class="text-xs truncate max-w-[180px]">${employee.email}</span></div>` : ''}
                ${employee.mobile_num ? `<div class="flex items-center gap-1.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-gray-400"><path d="M9.36556 10.6821C10.302 12.3288 11.6712 13.698 13.3179 14.6344L14.2024 13.3961C14.4965 12.9845 15.0516 12.8573 15.4956 13.0998C16.9024 13.8683 18.4571 14.3353 20.0789 14.4637C20.5906 14.5049 21 14.9389 21 15.4525V19.9525C21 20.4489 20.6135 20.8634 20.1193 20.9049C19.5369 20.9535 18.9478 20.978 18.3539 20.978C9.16325 20.978 1.67188 13.4866 1.67188 4.29602C1.67188 3.70208 1.69639 3.11301 1.74502 2.53065C1.78657 2.03648 2.20107 1.64999 2.69749 1.64999H7.19749C7.71107 1.64999 8.14507 2.05941 8.18627 2.57106C8.31467 4.19288 8.78167 5.74763 9.55017 7.15439C9.79265 7.59841 9.66544 8.15348 9.25387 8.44759L7.96556 9.36215Z"></path></svg><span class="text-xs">${employee.mobile_num}</span></div>` : ''}
            </td>
            <td class="px-4 py-3 text-xs text-gray-500">
                ${employee.gender ? `<span class="block">${employee.gender}</span>` : ''}
                ${employee.joining_date ? `<span class="block text-gray-400">Joined: ${employee.joining_date}</span>` : ''}
                ${employee.blood_group ? `<span class="inline-flex items-center mt-1 px-1.5 py-0.5 rounded text-[10px] font-bold bg-red-50 text-red-600 border border-red-200">${employee.blood_group}</span>` : ''}
            </td>
            <td class="px-4 py-3">
                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold ${statusBadgeClass}">
                    <span class="w-1.5 h-1.5 rounded-full ${statusDotClass}"></span>
                    ${isActive ? 'Active' : 'Inactive'}
                </span>
            </td>
            <td class="px-4 py-3">
                <div class="flex justify-center items-center gap-2">
                    <button onclick="openEmployeModal(${employee.id})" class="w-8 h-8 flex items-center justify-center rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 hover:text-blue-800 transition-all duration-200" title="Edit">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M15.7279 9.57627L14.3137 8.16206L5 17.4758V18.89H6.41421L15.7279 9.57627ZM17.1421 8.16206L18.5563 6.74785L17.1421 5.33363L15.7279 6.74785L17.1421 8.16206ZM7.24264 20.89H3V16.6473L16.435 3.21231C16.8256 2.82179 17.4587 2.82179 17.8492 3.21231L20.6777 6.04074C21.0682 6.43126 21.0682 7.06443 20.6777 7.45495L7.24264 20.89Z"></path></svg>
                    </button>
                    <button onclick="toggleEmployeeStatus(${employee.id}, this)"
                        class="px-2.5 py-1.5 rounded-lg text-xs font-semibold border-2 border-dashed transition-all duration-300 ${btnClass}"
                        data-status="${status}">
                        ${isActive ? 'Deactivate' : 'Activate'}
                    </button>
                </div>
            </td>
        `;
    }

    // DataTables integration for status filter + search
    var employeeTable;

    $(document).ready(function () {
        // Destroy if already initialized by global javascript.js
        if ($.fn.dataTable.isDataTable('#example')) {
            $('#example').DataTable().destroy();
        }

        // Custom search: filter by status dropdown
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex) {
            if (settings.nTable.id !== 'example') return true;
            var statusFilter = $('#status-filter').val() || 'active';
            if (statusFilter === 'all') return true;
            var row = settings.aoData[dataIndex].nTr;
            var rowStatus = $(row).attr('data-employee-status') || 'active';
            return rowStatus === statusFilter;
        });

        // Initialize DataTable with custom settings
        employeeTable = $('#example').DataTable({
            pageLength: 10,
            ordering: true,
            searching: true,
            language: {
                search: '',
                searchPlaceholder: 'Search...',
                lengthMenu: 'Show _MENU_ entries',
                info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                paginate: {
                    previous: '← Prev',
                    next: 'Next →'
                }
            }
        });

        // Status dropdown change → redraw DataTable
        $('#status-filter').on('change', function () {
            employeeTable.draw();
            // Update row opacity based on status
            $('#example tbody tr').each(function () {
                var s = $(this).attr('data-employee-status') || 'active';
                $(this).css('opacity', s === 'inactive' ? '0.5' : '1');
            });
        });

        // Custom search input → use DataTables search API
        $('#employee-search').on('input', function () {
            employeeTable.search(this.value).draw();
        });

        // Initial draw to apply the default "active" filter
        employeeTable.draw();
    });

    function filterEmployeeTable() {
        if (employeeTable) employeeTable.draw();
    }

    function toggleEmployeeStatus(employeeId, btn) {
        if (!confirm(`Are you sure you want to ${btn.dataset.status === 'active' ? 'deactivate' : 'activate'} this employee?`)) return;

        btn.disabled = true;
        btn.textContent = 'Processing...';

        fetch(`/employees/${employeeId}/toggle-status`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) throw new Error('Request failed');
            return response.json();
        })
        .then(data => {
            if (data.success) {
                const isActive = data.status === 'active';
                btn.dataset.status = data.status;
                btn.textContent = isActive ? 'Deactivate' : 'Activate';
                btn.className = `px-2.5 py-1.5 rounded-lg text-xs font-semibold border-2 border-dashed transition-all duration-300 ${
                    isActive
                        ? 'bg-green-50 text-green-700 border-green-300 hover:bg-red-50 hover:text-red-700 hover:border-red-300'
                        : 'bg-red-50 text-red-700 border-red-300 hover:bg-green-50 hover:text-green-700 hover:border-green-300'
                }`;

                const row = btn.closest('tr');
                if (row) {
                    row.setAttribute('data-employee-status', data.status);
                    row.className = `hover:bg-blue-50/40 transition-colors duration-200 ${!isActive ? 'opacity-50' : ''}`;
                    // Update the status badge in the row
                    const statusCell = row.querySelectorAll('td')[5];
                    if (statusCell) {
                        statusCell.innerHTML = `
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-semibold ${isActive ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-600 border border-red-200'}">
                                <span class="w-1.5 h-1.5 rounded-full ${isActive ? 'bg-green-500' : 'bg-red-500'}"></span>
                                ${isActive ? 'Active' : 'Inactive'}
                            </span>`;
                    }
                }
                // Re-apply filters so row hides/shows based on current dropdown
                filterEmployeeTable();
            }
        })
        .catch(error => {
            alert('Failed to update status. Please try again.');
            console.error(error);
        })
        .finally(() => {
            btn.disabled = false;
        });
    }
</script>
    

   
    
@endsection
