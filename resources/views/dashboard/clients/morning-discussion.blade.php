@extends('dashboard.layouts.app')
@section('title', 'Morning Discussion')
@section('content')

<div class="bg-gray-100 h-full">
    <main class="pl-2 md:pl-30 pr-5 md:pr-7 mt-14 pt-1 mx-auto min-h-screen">

        {{-- Page Header --}}
        <div class="mt-6">
            <div class="shadow-lg flex flex-col justify-between w-full items-center h-full border border-dashed border-white rounded-lg bg-[#2b7fff]">
                <div class="w-full">
                    <div class="flex items-center justify-between h-14 px-5 rounded-t bg-gradient-to-l from-blue-200 to-blue-600">
                        <div class="flex items-center gap-3">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 text-white">
                                <path d="M2 8.99997H5V21H2C1.44772 21 1 20.5523 1 20V9.99997C1 9.44769 1.44772 8.99997 2 8.99997ZM7.29289 7.70708L13.6934 1.30661C13.8693 1.13066 14.1479 1.11087 14.3469 1.26016L15.1995 1.8996C15.6842 2.26312 15.9026 2.88253 15.7531 3.46966L14.5998 8H21C22.1046 8 23 8.89543 23 10V12.1043C23 12.3656 22.9488 12.6243 22.8494 12.8658L19.755 20.3807C19.6007 20.7554 19.2355 21 18.8303 21H8C7.44772 21 7 20.5523 7 20V8.41419C7 8.14897 7.10536 7.89462 7.29289 7.70708Z"></path>
                            </svg>
                            <h1 class="font-bold text-lg text-white">Morning Discussion</h1>
                        </div>
                        <div class="flex items-center gap-2">
                            <button onclick="changeDiscussionDate(-1)" class="w-7 h-7 flex items-center justify-center rounded-md bg-white/20 text-white hover:bg-white/30 transition-all" title="Previous day">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M10.8284 12.0007L15.7782 16.9504L14.364 18.3646L8 12.0007L14.364 5.63672L15.7782 7.05093L10.8284 12.0007Z"></path></svg>
                            </button>
                            <div class="relative">
                                <input type="date" id="discussion-date" value="{{ now()->timezone('Asia/Kolkata')->format('Y-m-d') }}" max="{{ now()->timezone('Asia/Kolkata')->format('Y-m-d') }}" class="opacity-0 absolute inset-0 w-full h-full cursor-pointer z-10" onchange="onDiscussionDateChange()" />
                                <span id="discussion-date-label" class="text-sm text-white/90 bg-white/20 px-3 py-1 rounded-md font-medium cursor-pointer select-none">
                                    {{ now()->timezone('Asia/Kolkata')->format('d M Y, l') }}
                                </span>
                            </div>
                            <button id="next-date-btn" onclick="changeDiscussionDate(1)" class="w-7 h-7 flex items-center justify-center rounded-md bg-white/20 text-white hover:bg-white/30 transition-all opacity-50 pointer-events-none" title="Next day">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4"><path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Employee Listing by Department --}}
        <div class="mt-5 space-y-5 pb-8">
            @foreach ($employees as $departmentName => $deptEmployees)
                <div class="bg-white rounded-lg shadow-md border border-gray-200/60 overflow-hidden">
                    {{-- Department Header --}}
                    <div class="flex items-center justify-between px-5 py-3 bg-gradient-to-r from-blue-50 to-white border-b border-blue-100">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-lg bg-blue-500 flex items-center justify-center shadow-sm">
                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5 text-white">
                                    <path d="M21 19H23V21H1V19H3V4C3 3.44772 3.44772 3 4 3H14C14.5523 3 15 3.44772 15 4V19H19V11H17V9H20C20.5523 9 21 9.44772 21 10V19ZM5 5V19H13V5H5ZM7 11H11V13H7V11ZM7 7H11V9H7V7Z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-md font-bold text-gray-800">{{ $departmentName }}</h2>
                            </div>
                        </div>
                        <span class="text-xs bg-blue-100 text-blue-700 px-2.5 py-1 rounded-full font-semibold">
                            {{ $deptEmployees->count() }} {{ Str::plural('member', $deptEmployees->count()) }}
                        </span>
                    </div>

                    {{-- Employee Cards Grid --}}
                    <div class="p-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3">
                            @foreach ($deptEmployees as $employee)
                                <div onclick="openEmployeeTasks({{ $employee->id }})" class="cursor-pointer group bg-white rounded-lg border-2 border-dashed border-blue-200 p-3 flex items-center gap-3 transition-all duration-300 ease-in-out hover:shadow-lg hover:scale-[1.02] hover:bg-blue-50 hover:border-blue-400">
                                    <div class="flex-shrink-0">
                                        @if ($employee->profile_picture)
                                            <img src="{{ asset('storage/employees/' . $employee->profile_picture) }}"
                                                alt="{{ $employee->name }}"
                                                class="w-11 h-11 rounded-full object-cover ring-2 ring-blue-200 group-hover:ring-blue-400 transition-all duration-300">
                                        @else
                                            <div class="w-11 h-11 rounded-full bg-gradient-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white font-bold text-sm ring-2 ring-blue-200 group-hover:ring-blue-400 transition-all duration-300">
                                                {{ strtoupper(substr($employee->name, 0, 1)) }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        <h3 class="text-sm font-semibold text-gray-800 truncate group-hover:text-blue-700 transition-colors duration-300">{{ $employee->name }}</h3>
                                        <p class="text-xs text-gray-500 truncate mt-0.5">{{ $employee->designation->name ?? '—' }}</p>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4 text-gray-300 group-hover:text-blue-500 transition-colors duration-300">
                                            <path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path>
                                        </svg>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </main>
</div>

{{-- Employee Tasks Modal --}}
{{-- Backdrop --}}
<div id="task-modal-backdrop" onclick="closeTaskModal()" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:9998; transition:opacity 0.3s; opacity:0;"></div>
{{-- Modal --}}
<div id="task-modal-content" style="display:none; position:fixed; top:50%; left:50%; transform:translate(-50%,-50%) scale(0.95); z-index:9999; width:90vw; max-width:680px; max-height:80vh; transition:transform 0.3s, opacity 0.3s; opacity:0;" class="bg-white rounded-xl shadow-2xl flex flex-col">
    {{-- Modal Header --}}
    <div class="bg-gradient-to-l from-blue-200 to-blue-600 rounded-t-xl flex-shrink-0">
        <div class="flex items-center justify-between px-5 py-3">
            <div class="flex items-center gap-3 min-w-0">
                <div id="modal-avatar" class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center text-white font-bold ring-2 ring-white/40 flex-shrink-0"></div>
                <div class="min-w-0">
                    <h2 id="modal-emp-name" class="text-white font-bold text-sm truncate"></h2>
                    <p id="modal-emp-designation" class="text-blue-100 text-xs truncate"></p>
                </div>
            </div>
            <div class="flex items-center gap-2 flex-shrink-0">
                <span id="modal-task-count" class="text-[11px] text-white/90 bg-white/20 px-2.5 py-1 rounded-md font-semibold whitespace-nowrap"></span>
                <button onclick="closeTaskModal()" class="w-7 h-7 flex items-center justify-center rounded-lg bg-white/20 text-white hover:bg-white/30 transition-all">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
                        <path d="M12.0007 10.5865L16.9504 5.63672L18.3646 7.05093L13.4149 12.0007L18.3646 16.9504L16.9504 18.3646L12.0007 13.4149L7.05093 18.3646L5.63672 16.9504L10.5865 12.0007L5.63672 7.05093L7.05093 5.63672L12.0007 10.5865Z"></path>
                    </svg>
                </button>
            </div>
        </div>
        {{-- Date filter row --}}
        <div class="flex items-center justify-center gap-2 px-5 pb-4">
            <button onclick="changeModalDate(-1)" class="w-6 h-6 flex items-center justify-center rounded bg-white/20 text-white hover:bg-white/30 transition-all" title="Previous day">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5"><path d="M10.8284 12.0007L15.7782 16.9504L14.364 18.3646L8 12.0007L14.364 5.63672L15.7782 7.05093L10.8284 12.0007Z"></path></svg>
            </button>
            <div class="relative">
                <input type="date" id="modal-date-input" class="opacity-0 absolute inset-0 w-full h-full cursor-pointer z-10" onchange="onModalDateChange()" />
                <span id="modal-date-label" class="text-xs text-white/90 bg-white/20 px-3 py-1 rounded font-medium cursor-pointer select-none whitespace-nowrap"></span>
            </div>
            <button id="modal-next-date-btn" onclick="changeModalDate(1)" class="w-6 h-6 flex items-center justify-center rounded bg-white/20 text-white hover:bg-white/30 transition-all" title="Next day">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5"><path d="M13.1717 12.0007L8.22192 7.05093L9.63614 5.63672L16.0001 12.0007L9.63614 18.3646L8.22192 16.9504L13.1717 12.0007Z"></path></svg>
            </button>
        </div>
    </div>

    {{-- Modal Body --}}
    <div class="overflow-y-auto flex-1 p-4" id="modal-task-body">
        {{-- Loading spinner --}}
        <div id="task-loading" class="flex flex-col items-center justify-center py-10">
            <div style="width:32px;height:32px;border:3px solid #dbeafe;border-top-color:#2563eb;border-radius:50%;animation:spin 0.8s linear infinite;"></div>
            <p class="text-sm text-gray-400 mt-3">Loading tasks...</p>
        </div>
        <style>@@keyframes spin{to{transform:rotate(360deg)}}</style>

        {{-- Task list container --}}
        <div id="task-list" class="hidden space-y-2.5"></div>

        {{-- Empty state --}}
        <div id="task-empty" class="hidden flex flex-col items-center justify-center py-10">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-12 h-12 text-green-300 mb-3">
                <path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM11.0026 16L18.0737 8.92893L16.6595 7.51472L11.0026 13.1716L8.17421 10.3431L6.75999 11.7574L11.0026 16Z"></path>
            </svg>
            <p class="text-sm font-semibold text-gray-500">All tasks completed!</p>
            <p class="text-xs text-gray-400 mt-1">No pending tasks for this employee.</p>
        </div>
    </div>
</div>

<script>
let currentModalEmployeeId = null;

function getModalToday() {
    const now = new Date();
    return now.getFullYear() + '-' + String(now.getMonth()+1).padStart(2,'0') + '-' + String(now.getDate()).padStart(2,'0');
}

function updateModalDateLabel() {
    const input = document.getElementById('modal-date-input');
    const label = document.getElementById('modal-date-label');
    const nextBtn = document.getElementById('modal-next-date-btn');
    const d = new Date(input.value + 'T00:00:00');
    const days = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
    const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    label.textContent = String(d.getDate()).padStart(2,'0') + ' ' + months[d.getMonth()] + ' ' + d.getFullYear() + ', ' + days[d.getDay()];
    const today = getModalToday();
    if (input.value >= today) {
        nextBtn.classList.add('opacity-50', 'pointer-events-none');
    } else {
        nextBtn.classList.remove('opacity-50', 'pointer-events-none');
    }
}

function changeModalDate(offset) {
    const input = document.getElementById('modal-date-input');
    const d = new Date(input.value + 'T00:00:00');
    d.setDate(d.getDate() + offset);
    const today = getModalToday();
    const newVal = d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0');
    if (newVal > today) return;
    input.value = newVal;
    updateModalDateLabel();
    fetchModalTasks();
}

function onModalDateChange() {
    const input = document.getElementById('modal-date-input');
    const today = getModalToday();
    if (input.value > today) input.value = today;
    updateModalDateLabel();
    fetchModalTasks();
}

function openEmployeeTasks(employeeId) {
    currentModalEmployeeId = employeeId;

    const backdrop = document.getElementById('task-modal-backdrop');
    const content = document.getElementById('task-modal-content');

    // Sync modal date from main page date picker
    const mainDate = document.getElementById('discussion-date').value;
    document.getElementById('modal-date-input').value = mainDate;
    updateModalDateLabel();

    // Show modal
    backdrop.style.display = 'block';
    content.style.display = 'flex';
    setTimeout(() => {
        backdrop.style.opacity = '1';
        content.style.opacity = '1';
        content.style.transform = 'translate(-50%, -50%) scale(1)';
    }, 10);

    fetchModalTasks();
}

function fetchModalTasks() {
    const loading = document.getElementById('task-loading');
    const taskList = document.getElementById('task-list');
    const taskEmpty = document.getElementById('task-empty');

    // Reset state
    loading.classList.remove('hidden');
    taskList.classList.add('hidden');
    taskEmpty.classList.add('hidden');
    taskList.innerHTML = '';

    const selectedDate = document.getElementById('modal-date-input').value;
    const employeeId = currentModalEmployeeId;

    fetch(`/employee/${employeeId}/pending-tasks?date=${selectedDate}`, {
        headers: { 'Accept': 'application/json' }
    })
    .then(res => {
        if (!res.ok) throw new Error('Failed');
        return res.json();
    })
    .then(data => {
        loading.classList.add('hidden');

        // Set employee info
        const emp = data.employee;
        document.getElementById('modal-emp-name').textContent = emp.name;
        document.getElementById('modal-emp-designation').textContent = emp.designation;
        const statusLabel = data.is_today ? 'active' : 'completed';
        document.getElementById('modal-task-count').textContent = data.total + ' ' + statusLabel + ' ' + (data.total === 1 ? 'task' : 'tasks');

        const avatar = document.getElementById('modal-avatar');
        if (emp.profile_picture) {
            avatar.innerHTML = `<img src="/storage/employees/${emp.profile_picture}" class="w-10 h-10 rounded-full object-cover ring-2 ring-white/40">`;
        } else {
            avatar.innerHTML = `<span class="text-sm">${emp.name.charAt(0).toUpperCase()}</span>`;
        }

        if (data.tasks.length === 0) {
            const emptyMsg = document.querySelector('#task-empty .text-sm');
            const emptyDesc = document.querySelector('#task-empty .text-xs');
            if (data.is_today) {
                emptyMsg.textContent = 'All tasks completed!';
                emptyDesc.textContent = 'No pending tasks for this employee.';
            } else {
                emptyMsg.textContent = 'No completed tasks';
                emptyDesc.textContent = 'No tasks were completed on this date.';
            }
            taskEmpty.classList.remove('hidden');
            return;
        }

        taskList.classList.remove('hidden');
        data.tasks.forEach((task, i) => {
            const priorityColors = {
                'High': 'bg-red-50 text-red-700 border border-red-200',
                'Medium': 'bg-yellow-50 text-yellow-700 border border-yellow-200',
                'Low': 'bg-green-50 text-green-700 border border-green-200',
            };
            const priorityClass = priorityColors[task.priority] || 'bg-gray-100 text-gray-600';

            const formatTime = (mins) => {
                const m = parseFloat(mins);
                if (!m && m !== 0) return '-';
                const h = Math.floor(m / 60);
                const r = Math.round(m % 60);
                if (h === 0) return r + 'm';
                return r > 0 ? h + 'h ' + r + 'm' : h + 'h';
            };

            const isDelegated = !!task.delegated_to;
            const cardBorder = isDelegated
                ? 'border-dashed border-amber-300 bg-amber-50/40 border-l-4 border-l-amber-400'
                : (task.is_overdue ? 'border-red-200 border-l-4 border-l-red-500 bg-red-50/30' : 'border-gray-200');

            const chainHtml = (task.assignment_chain && task.assignment_chain.length > 0)
                ? task.assignment_chain.slice().reverse().map((name, idx, arr) => idx === arr.length - 1 ? '<strong class="text-gray-700">' + name + '</strong>' : '<span class="text-gray-400">' + name + '</span>').join(' <span class="text-gray-300">\u2192</span> ')
                : '';

            const delegatedBadge = isDelegated
                ? '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-700 border border-amber-300"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3 h-3"><path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM11 7H13V9H11V7ZM11 11H13V17H11V11Z"></path></svg>Observer</span>'
                : '';

            const delegatedToLine = isDelegated
                ? '<div class="flex items-center gap-1.5 mt-2"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-amber-500"><path d="M14 14.252V16.3414C13.3744 16.1203 12.7013 16 12 16C8.68629 16 6 18.6863 6 22H4C4 17.5817 7.58172 14 12 14C12.6906 14 13.3608 14.0875 14 14.252ZM12 13C8.685 13 6 10.315 6 7C6 3.685 8.685 1 12 1C15.315 1 18 3.685 18 7C18 10.315 15.315 13 12 13ZM12 11C14.21 11 16 9.21 16 7C16 4.79 14.21 3 12 3C9.79 3 8 4.79 8 7C8 9.21 9.79 11 12 11ZM18 17V14H20V17H23V19H20V22H18V19H15V17H18Z"></path></svg><span class="text-[11px] text-amber-600">Delegated to <strong class="text-amber-800">' + task.delegated_to + '</strong></span></div>'
                : '';

            taskList.innerHTML += `
                <div class="border ${cardBorder} rounded-lg p-4 hover:shadow-md transition-shadow duration-200">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span class="text-xs font-bold text-gray-400">#${i + 1}</span>
                                <h4 class="text-sm font-semibold ${isDelegated ? 'text-gray-500' : 'text-gray-800'}">${task.name}</h4>
                            </div>
                            <div class="flex flex-wrap items-center gap-2 mt-2">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-semibold ${task.status === 'Completed' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-blue-50 text-blue-700 border border-blue-200'}">
                                    <span class="w-1.5 h-1.5 rounded-full ${task.status === 'Completed' ? 'bg-green-500' : 'bg-blue-500'}"></span>
                                    ${task.status}
                                </span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-semibold ${priorityClass}">
                                    ${task.priority} Priority
                                </span>
                                ${!isDelegated && task.is_overdue ? '<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-red-500 text-white"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3 h-3"><path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM11 15V17H13V15H11ZM11 7V13H13V7H11Z"></path></svg>Overdue</span>' : ''}
                                ${delegatedBadge}
                            </div>
                            ${delegatedToLine}
                        </div>
                        <div class="text-right flex-shrink-0">
                            <p class="text-[11px] text-gray-400">Due Date</p>
                            <p class="text-xs font-semibold ${task.is_overdue ? 'text-red-600' : 'text-gray-700'}">${task.end_date || '-'}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 mt-2.5 px-2 py-1.5 rounded-md ${isDelegated ? 'bg-amber-50/60' : 'bg-gray-50'}">
                        <div class="flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-blue-400"><path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path></svg>
                            <span class="text-[11px] text-gray-500">Assigned: <strong class="text-gray-700">${formatTime(task.estimate_time)}</strong></span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 ${parseFloat(task.time_consumed) > parseFloat(task.estimate_time) ? 'text-red-400' : 'text-green-400'}"><path d="M12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12C22 17.5228 17.5228 22 12 22ZM12 20C16.4183 20 20 16.4183 20 12C20 7.58172 16.4183 4 12 4C7.58172 4 4 7.58172 4 12C4 16.4183 7.58172 20 12 20ZM13 12H17V14H11V7H13V12Z"></path></svg>
                            <span class="text-[11px] text-gray-500">Consumed: <strong class="${parseFloat(task.time_consumed) > parseFloat(task.estimate_time) ? 'text-red-600' : 'text-green-700'}">${formatTime(task.time_consumed)}</strong></span>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 mt-2.5 pt-2.5 border-t ${isDelegated ? 'border-amber-200' : (task.is_overdue ? 'border-red-100' : 'border-gray-100')}">
                        ${chainHtml ? '<div class="flex items-center gap-1.5 flex-wrap"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-blue-400 flex-shrink-0"><path d="M14 14.252V16.3414C13.3744 16.1203 12.7013 16 12 16C8.68629 16 6 18.6863 6 22H4C4 17.5817 7.58172 14 12 14C12.6906 14 13.3608 14.0875 14 14.252ZM12 13C8.685 13 6 10.315 6 7C6 3.685 8.685 1 12 1C15.315 1 18 3.685 18 7C18 10.315 15.315 13 12 13ZM12 11C14.21 11 16 9.21 16 7C16 4.79 14.21 3 12 3C9.79 3 8 4.79 8 7C8 9.21 9.79 11 12 11ZM18 17V14H20V17H23V19H20V22H18V19H15V17H18Z"></path></svg><span class="text-[11px] text-gray-500">' + chainHtml + '</span></div>' : ''}
                        ${task.client !== '-' ? '<div class="flex items-center gap-1.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-gray-400"><path d="M12 11C14.7614 11 17 13.2386 17 16V22H15V16C15 14.4023 13.7511 13.0963 12.1763 13.0051L12 13C10.4023 13 9.09634 14.2489 9.00509 15.8237L9 16V22H7V16C7 13.2386 9.23858 11 12 11ZM5.5 14C5.77885 14 6.05009 14.0326 6.3101 14.0942C6.14202 14.594 6.03873 15.122 6.00896 15.6693L6 16L6.0007 16.0856C5.88757 16.0456 5.76821 16.0187 5.64446 16.0069L5.5 16C4.7203 16 4.07955 16.5949 4.00687 17.3555L4 17.5V22H2V17.5C2 15.567 3.567 14 5.5 14ZM18.5 14C20.433 14 22 15.567 22 17.5V22H20V17.5C20 16.7203 19.4051 16.0796 18.6445 16.0069L18.5 16C18.3248 16 18.1566 16.03 18.0003 16.0852L18 16C18 15.3343 17.8916 14.694 17.6915 14.0956C17.9499 14.0326 18.2211 14 18.5 14ZM12 2C14.2091 2 16 3.79086 16 6C16 8.20914 14.2091 10 12 10C9.79086 10 8 8.20914 8 6C8 3.79086 9.79086 2 12 2ZM12 4C10.8954 4 10 4.89543 10 6C10 7.10457 10.8954 8 12 8C13.1046 8 14 7.10457 14 6C14 4.89543 13.1046 4 12 4Z"></path></svg><span class="text-[11px] text-gray-500">' + task.client + '</span></div>' : ''}
                        ${task.project !== '-' ? '<div class="flex items-center gap-1.5"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-3.5 h-3.5 text-gray-400"><path d="M12.4142 5H21C21.5523 5 22 5.44772 22 6V20C22 20.5523 21.5523 21 21 21H3C2.44772 21 2 20.5523 2 20V4C2 3.44772 2.44772 3 3 3H10.4142L12.4142 5Z"></path></svg><span class="text-[11px] text-gray-500">' + task.project + '</span></div>' : ''}
                    </div>
                </div>`;
        });
    })
    .catch(err => {
        loading.classList.add('hidden');
        taskList.classList.remove('hidden');
        taskList.innerHTML = `<div class="text-center py-8"><p class="text-sm text-red-500">Failed to load tasks. Please try again.</p></div>`;
        console.error(err);
    });
}

function closeTaskModal() {
    const backdrop = document.getElementById('task-modal-backdrop');
    const content = document.getElementById('task-modal-content');
    backdrop.style.opacity = '0';
    content.style.opacity = '0';
    content.style.transform = 'translate(-50%, -50%) scale(0.95)';
    setTimeout(() => {
        backdrop.style.display = 'none';
        content.style.display = 'none';
    }, 300);
}

// Close on Escape key
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeTaskModal();
});

function getToday() {
    const now = new Date();
    return now.getFullYear() + '-' + String(now.getMonth()+1).padStart(2,'0') + '-' + String(now.getDate()).padStart(2,'0');
}

function updateDateLabel() {
    const input = document.getElementById('discussion-date');
    const label = document.getElementById('discussion-date-label');
    const nextBtn = document.getElementById('next-date-btn');
    const d = new Date(input.value + 'T00:00:00');
    const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
    const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    label.textContent = String(d.getDate()).padStart(2,'0') + ' ' + months[d.getMonth()] + ' ' + d.getFullYear() + ', ' + days[d.getDay()];

    const today = getToday();
    if (input.value >= today) {
        nextBtn.classList.add('opacity-50', 'pointer-events-none');
    } else {
        nextBtn.classList.remove('opacity-50', 'pointer-events-none');
    }
}

function changeDiscussionDate(offset) {
    const input = document.getElementById('discussion-date');
    const d = new Date(input.value + 'T00:00:00');
    d.setDate(d.getDate() + offset);

    const today = getToday();
    const newVal = d.getFullYear() + '-' + String(d.getMonth()+1).padStart(2,'0') + '-' + String(d.getDate()).padStart(2,'0');
    if (newVal > today) return;

    input.value = newVal;
    updateDateLabel();
}

function onDiscussionDateChange() {
    const input = document.getElementById('discussion-date');
    const today = getToday();
    if (input.value > today) {
        input.value = today;
    }
    updateDateLabel();
}
</script>

@endsection
