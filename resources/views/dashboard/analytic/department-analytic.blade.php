@extends('dashboard.layouts.app')
@section('title', '{{ $department->name }} Analytics')
{{-- ============================================================
     FULL REWRITE: Employee Efficiency Analytics Dashboard
     ============================================================ --}}



@section('content')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

@php
    $deptId     = $department->id;
    $isEmployee = $isEmployee ?? false;
    $authUserId = $authUser->id ?? null;
@endphp

<main class="pl-2 md:pl-30 pr-4 md:pr-6 pb-8 pt-2 bg-gray-100 min-h-screen">

    {{-- ── Page Header ────────────────────────────────────────────── --}}
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-3 mb-5 mt-4">
        <div>
            @if($isEmployee)
                <div class="flex items-center gap-2 mb-0.5">
                    <span class="inline-flex items-center gap-1 text-xs font-semibold bg-blue-100 text-blue-700 px-2 py-0.5 rounded-full">Your Performance</span>
                </div>
                <h1 class="text-xl font-bold text-gray-800">{{ $authUser->name }}</h1>
                <p class="text-xs text-gray-500 mt-0.5">{{ $department->name }} — Personal efficiency & activity</p>
            @else
                <h1 class="text-xl font-bold text-gray-800">{{ $department->name }} — Analytics</h1>
                <p class="text-xs text-gray-500 mt-0.5">Employee efficiency, time distribution & activity</p>
            @endif
        </div>
        {{-- Department Switcher --}}
        <select id="dept_switcher" onchange="window.location='/department-analytics/'+this.value"
            class="text-sm border border-gray-300 rounded-lg px-3 py-2 bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
            @foreach($departments as $dept)
                <option value="{{ $dept->id }}" {{ $dept->id == $department->id ? 'selected' : '' }}>{{ $dept->name }}</option>
            @endforeach
        </select>
    </div>

    {{-- ── Global Filters Bar ─────────────────────────────────────── --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-5">
        <div class="flex flex-wrap gap-3 items-center">
            <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide">Filters</span>

            @if(!$isEmployee)
            <select id="f_employee" class="text-sm border border-gray-200 rounded-lg px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">All Employees</option>
                @foreach($employees as $emp)
                    <option value="{{ $emp->id }}">{{ $emp->name }}</option>
                @endforeach
            </select>
            @else
            <div class="text-sm border border-blue-200 bg-blue-50 text-blue-700 font-medium rounded-lg px-3 py-2">
                Viewing: <strong>{{ $authUser->name }}</strong>
            </div>
            @endif

            <select id="f_client" class="text-sm border border-gray-200 rounded-lg px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">All Clients</option>
                @foreach($client_filter as $cl)
                    <option value="{{ $cl->id }}">{{ $cl->name }}</option>
                @endforeach
            </select>

            <select id="f_days" class="text-sm border border-gray-200 rounded-lg px-3 py-2 text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-400">
                <option value="">All Time</option>
                <option value="7">Last 7 Days</option>
                <option value="14">Last 14 Days</option>
                <option value="30" selected>Last 30 Days</option>
                <option value="60">Last 60 Days</option>
                <option value="90">Last 90 Days</option>
            </select>

            <button onclick="refreshAll()" class="ml-auto flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2 rounded-lg transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M5.46257 4.43262C7.21556 2.91688 9.5007 2 12 2C17.5228 2 22 6.47715 22 12C22 14.1361 21.3302 16.1158 20.1892 17.7406L17 12H20C20 7.58172 16.4183 4 12 4C9.84982 4 7.89777 4.84827 6.46023 6.23612L5.46257 4.43262ZM18.5374 19.5674C16.7844 21.0831 14.4993 22 12 22C6.47715 22 2 17.5228 2 12C2 9.86386 2.66979 7.88416 3.81078 6.25944L7 12H4C4 16.4183 7.58172 20 12 20C14.1502 20 16.1022 19.1517 17.5398 17.7639L18.5374 19.5674Z"/></svg>
                Refresh
            </button>
        </div>
    </div>

    {{-- ── KPI Summary Cards ──────────────────────────────────────── --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-5">
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Total Hours Logged</p>
            <p id="kpi_total_hours" class="text-2xl font-bold text-blue-600 mt-1">—</p>
            <p class="text-xs text-gray-400 mt-0.5">{{ $isEmployee ? 'your logged hours' : 'across all employees' }}</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Active Employees</p>
            <p id="kpi_active_emp" class="text-2xl font-bold text-green-600 mt-1">—</p>
            <p id="kpi_avg" class="text-xs text-gray-400 mt-0.5">avg — hrs/person</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Top Employee</p>
            <p id="kpi_top_emp" class="text-lg font-bold text-gray-800 mt-1 truncate">—</p>
            <p id="kpi_top_emp_hrs" class="text-xs text-gray-400 mt-0.5">— hrs</p>
        </div>
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wide">Top Client</p>
            <p id="kpi_top_client" class="text-lg font-bold text-purple-600 mt-1 truncate">—</p>
            <p class="text-xs text-gray-400 mt-0.5">most hours consumed</p>
        </div>
    </div>

    {{-- ── Employee Quick-Pick Strip ───────────────────────────────── --}}
    <div id="emp_strip" class="flex flex-wrap gap-2 mb-4"></div>

    {{-- ── Row 1: Horizontal Bar + Donut ─────────────────────────────── --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-4">

        {{-- Horizontal Stacked Bar: Employee comparison --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-start justify-between mb-1">
                <div>
                    <h3 class="text-sm font-semibold text-gray-700">Employee Time by Client</h3>
                    <p class="text-xs text-gray-400">Sorted by total hours — click a bar to spotlight that employee</p>
                </div>
                <span id="chart_spotlight_label" class="hidden text-xs bg-blue-100 text-blue-700 font-semibold px-2 py-1 rounded-full"></span>
            </div>
            <div id="chart_stacked" class="w-full"></div>
        </div>

        {{-- Donut: Main Task Distribution --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4">
            <div class="flex items-start justify-between mb-1">
                <div>
                    <h3 class="text-sm font-semibold text-gray-700">Task Type Distribution</h3>
                    <p class="text-xs text-gray-400" id="donut_subtitle">All employees · by main task</p>
                </div>
                <button id="donut_reset" onclick="resetSpotlight()" class="hidden text-xs text-gray-400 hover:text-blue-600 transition">↺ Reset</button>
            </div>
            <div id="chart_donut" class="min-h-[300px]"></div>
        </div>
    </div>

    {{-- ── Row 2: Daily Trend ──────────────────────────────────────── --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-4 mb-4">
        <h3 class="text-sm font-semibold text-gray-700 mb-1">Daily Hours Logged</h3>
        <p class="text-xs text-gray-400 mb-3">Per-employee daily activity trend — quickly spot who is active and when</p>
        <div id="chart_trend" class="min-h-[260px]"></div>
    </div>

    {{-- ── Row 3: Efficiency Table ─────────────────────────────────── --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 mb-4 overflow-hidden">
        <div class="flex items-center justify-between h-12 px-4 bg-gradient-to-r from-blue-600 to-blue-400">
            <h3 class="text-sm font-bold text-white">Employee Efficiency</h3>
            <span class="text-xs text-blue-100">Estimated vs Actual time · higher efficiency = on/under estimate</span>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3 text-left">Employee</th>
                        <th class="px-4 py-3 text-right">Hours Logged</th>
                        <th class="px-4 py-3 text-right">Subtasks</th>
                        <th class="px-4 py-3 text-right">Tasks Assigned</th>
                        <th class="px-4 py-3 text-right">Completed</th>
                        <th class="px-4 py-3 text-right">Estimated Hrs</th>
                        <th class="px-4 py-3 text-center">Efficiency</th>
                    </tr>
                </thead>
                <tbody id="efficiency_tbody" class="divide-y divide-gray-100 text-gray-700">
                    <tr><td colspan="7" class="text-center py-8 text-gray-400 text-xs">Loading…</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- ── Row 4: Activity Detail Table ───────────────────────────── --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="flex flex-wrap items-center gap-3 h-auto px-4 py-3 bg-gradient-to-r from-blue-600 to-blue-400">
            <h3 class="text-sm font-bold text-white">Activity Detail</h3>
            <select id="f_main_task" class="ml-auto text-xs border-0 rounded-lg px-3 py-1.5 text-gray-700 focus:outline-none focus:ring-2 focus:ring-white">
                <option value="">All Main Tasks</option>
                @foreach($main_tasks_select as $mt)
                    <option value="{{ $mt->id }}">{{ $mt->task_name }}</option>
                @endforeach
            </select>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3 text-left">Client</th>
                        <th class="px-4 py-3 text-left">Main Task</th>
                        <th class="px-4 py-3 text-left">Subtask / Comment</th>
                        <th class="px-4 py-3 text-center">Status</th>
                        <th class="px-4 py-3 text-right">Time Spent</th>
                    </tr>
                </thead>
                <tbody id="activity_tbody" class="divide-y divide-gray-100 text-gray-700">
                    <tr><td colspan="5" class="text-center py-8 text-gray-400 text-xs">Loading…</td></tr>
                </tbody>
            </table>
        </div>
        {{-- Pagination bar --}}
        <div id="activity_pagination" class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 border-t border-gray-100 text-xs text-gray-500"></div>
    </div>

</main>

<script>
const DEPT_ID      = {{ $deptId }};
const IS_EMPLOYEE  = {{ $isEmployee ? 'true' : 'false' }};
const SELF_ID      = {{ $authUserId ?? 'null' }};
let stackedChart = null, donutChart = null, trendChart = null;
let spotlightEmployee = null;  // name of clicked employee (for donut drill-down)

function getFilters() {
    const empEl = document.getElementById('f_employee');
    return {
        department_id: DEPT_ID,
        employee_id:   IS_EMPLOYEE ? SELF_ID : (empEl ? empEl.value : ''),
        client_id:     document.getElementById('f_client').value,
        days:          document.getElementById('f_days').value,
    };
}

function buildParams(extra = {}) {
    const p = new URLSearchParams({ ...getFilters(), ...extra });
    return p.toString();
}

function noData(el) {
    el.innerHTML = '<p class="text-center text-gray-400 py-10 text-xs">No data for this selection.</p>';
}

// ── KPI Summary ──────────────────────────────────────────────────────────────
function loadSummary() {
    fetch('/analytics/summary?' + buildParams())
        .then(r => r.json())
        .then(d => {
            document.getElementById('kpi_total_hours').textContent = d.total_hours + 'h';
            document.getElementById('kpi_active_emp').textContent  = d.active_employees;
            document.getElementById('kpi_avg').textContent         = 'avg ' + d.avg_hours_per_person + ' hrs/person';
            document.getElementById('kpi_top_emp').textContent     = d.top_employee;
            document.getElementById('kpi_top_emp_hrs').textContent = d.top_employee_hours + ' hrs';
            document.getElementById('kpi_top_client').textContent  = d.top_client;
        })
        .catch(() => {});
}

// ── Employee Quick-Pick Strip ─────────────────────────────────────────────────
function buildEmployeeStrip(categories, totals) {
    const strip = document.getElementById('emp_strip');
    strip.innerHTML = categories.map((name, i) => {
        const isActive = spotlightEmployee === name;
        return `<button onclick="spotlightEmp('${name.replace(/'/g, "\\'")}')"
            class="flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full border transition
                   ${isActive
                     ? 'bg-blue-600 text-white border-blue-600 shadow'
                     : 'bg-white text-gray-700 border-gray-200 hover:border-blue-400 hover:text-blue-600'}"
            title="${totals[i]}h total">
            <span class="w-2 h-2 rounded-full" style="background:${clientColors[i % clientColors.length]}"></span>
            ${name} <span class="${isActive ? 'text-blue-200' : 'text-gray-400'} font-normal">${totals[i]}h</span>
        </button>`;
    }).join('');
}

const clientColors = ['#3B82F6','#10B981','#F97316','#8B5CF6','#EF4444','#06B6D4','#84CC16','#F59E0B','#EC4899'];

function spotlightEmp(name) {
    if (spotlightEmployee === name) {
        resetSpotlight();
    } else {
        spotlightEmployee = name;
        // Update donut for this employee by name — map name to id via strip
        const empSelect = document.getElementById('f_employee');
        const matchOpt = empSelect ? Array.from(empSelect.options).find(o => o.text.trim() === name.trim()) : null;
        const empId = IS_EMPLOYEE ? SELF_ID : (matchOpt ? matchOpt.value : '');
        loadDonutChart(empId);
        document.getElementById('donut_subtitle').textContent = name + ' · by main task';
        document.getElementById('donut_reset').classList.remove('hidden');
        document.getElementById('chart_spotlight_label').textContent = '👤 ' + name;
        document.getElementById('chart_spotlight_label').classList.remove('hidden');
        // Re-render strip to highlight active
        if (window._lastStripData) buildEmployeeStrip(window._lastStripData.categories, window._lastStripData.totals);
    }
}

function resetSpotlight() {
    spotlightEmployee = null;
    loadDonutChart();
    document.getElementById('donut_subtitle').textContent = 'All employees · by main task';
    document.getElementById('donut_reset').classList.add('hidden');
    document.getElementById('chart_spotlight_label').classList.add('hidden');
    if (window._lastStripData) buildEmployeeStrip(window._lastStripData.categories, window._lastStripData.totals);
}

// ── Chart 1: Horizontal Stacked Bar ──────────────────────────────────────────
function loadStackedChart() {
    fetch('/analytics/employee-stacked?' + buildParams())
        .then(r => r.json())
        .then(d => {
            const el = document.getElementById('chart_stacked');
            if (!d.series.length) { noData(el); return; }
            if (stackedChart) { stackedChart.destroy(); stackedChart = null; }
            el.innerHTML = '';

            // Save for strip re-renders
            window._lastStripData = { categories: d.categories, totals: d.employee_totals };
            buildEmployeeStrip(d.categories, d.employee_totals);

            const rowHeight = 52;
            const chartHeight = Math.max(240, d.categories.length * rowHeight + 60);

            stackedChart = new ApexCharts(el, {
                series: d.series,
                chart: {
                    type: 'bar',
                    height: chartHeight,
                    stacked: true,
                    toolbar: { show: false },
                    events: {
                        dataPointSelection: (event, ctx, config) => {
                            const name = d.categories[config.dataPointIndex];
                            if (name) spotlightEmp(name);
                        }
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: true,
                        borderRadius: 4,
                        dataLabels: { position: 'center' }
                    }
                },
                xaxis: {
                    title: { text: 'Hours' },
                    labels: { formatter: v => v + 'h', style: { fontSize: '11px' } }
                },
                yaxis: {
                    labels: { style: { fontSize: '12px', fontWeight: '600' }, maxWidth: 160 }
                },
                tooltip: { y: { formatter: v => v + ' hrs' } },
                legend:  { position: 'bottom', fontSize: '11px' },
                colors:  clientColors,
                dataLabels: { enabled: false },
                grid: { xaxis: { lines: { show: true } }, yaxis: { lines: { show: false } } },
            });
            stackedChart.render();
        });
}

// ── Chart 2: Donut ───────────────────────────────────────────────────────────
function loadDonutChart(overrideEmployeeId) {
    const params = overrideEmployeeId !== undefined
        ? buildParams({ employee_id: overrideEmployeeId })
        : buildParams();
    fetch('/analytics/main-task-dist?' + params)
        .then(r => r.json())
        .then(d => {
            const el = document.getElementById('chart_donut');
            if (!d.series.length) { noData(el); return; }
            if (donutChart) { donutChart.destroy(); donutChart = null; }
            el.innerHTML = '';
            donutChart = new ApexCharts(el, {
                series: d.series,
                labels: d.labels,
                chart:  { type: 'donut', height: 320, toolbar: { show: false } },
                tooltip:{ y: { formatter: v => v + ' hrs' } },
                legend: { position: 'bottom', fontSize: '11px' },
                colors: ['#3B82F6','#10B981','#F97316','#8B5CF6','#EF4444','#06B6D4'],
                plotOptions: { pie: { donut: { size: '65%' } } },
                dataLabels: { formatter: (v) => v.toFixed(1) + '%' },
            });
            donutChart.render();
        });
}

// ── Chart 3: Daily Trend ─────────────────────────────────────────────────────
function loadTrendChart() {
    fetch('/analytics/daily-trend?' + buildParams())
        .then(r => r.json())
        .then(d => {
            const el = document.getElementById('chart_trend');
            if (!d.series.length) { noData(el); return; }
            if (trendChart) { trendChart.destroy(); trendChart = null; }
            el.innerHTML = '';
            trendChart = new ApexCharts(el, {
                series: d.series,
                chart:  { type: 'line', height: 260, toolbar: { show: false }, zoom: { enabled: false } },
                xaxis:  { type: 'datetime', labels: { format: 'dd MMM', style: { fontSize: '11px' } } },
                yaxis:  { title: { text: 'Hours' }, labels: { formatter: v => v + 'h' } },
                stroke: { curve: 'smooth', width: 2 },
                markers:{ size: 4 },
                tooltip:{ x: { format: 'dd MMM yy' }, y: { formatter: v => v + ' hrs' } },
                legend: { position: 'top' },
                colors: ['#3B82F6','#10B981','#F97316','#8B5CF6','#EF4444','#06B6D4','#84CC16'],
                grid:   { borderColor: '#f1f5f9' },
            });
            trendChart.render();
        });
}

// ── Efficiency Table ─────────────────────────────────────────────────────────
function loadEfficiencyTable() {
    fetch('/analytics/efficiency-table?' + buildParams())
        .then(r => r.json())
        .then(d => {
            const tbody = document.getElementById('efficiency_tbody');
            if (!d.employees.length) {
                tbody.innerHTML = '<tr><td colspan="7" class="text-center py-8 text-gray-400 text-xs">No data for this selection.</td></tr>';
                return;
            }
            tbody.innerHTML = d.employees.map(emp => {
                const effLabel = emp.efficiency === null
                    ? '<span class="text-gray-400 text-xs">—</span>'
                    : effBadge(emp.efficiency);
                const completionRate = emp.total_tasks > 0
                    ? Math.round((emp.completed_tasks / emp.total_tasks) * 100)
                    : 0;
                return `<tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 font-semibold text-gray-800">${emp.name}</td>
                    <td class="px-4 py-3 text-right text-blue-600 font-bold">${emp.total_hours}h</td>
                    <td class="px-4 py-3 text-right text-gray-600">${emp.subtask_count}</td>
                    <td class="px-4 py-3 text-right text-gray-600">${emp.total_tasks}</td>
                    <td class="px-4 py-3 text-right">
                        <span class="text-green-600 font-semibold">${emp.completed_tasks}</span>
                        <span class="text-gray-400 text-xs"> / ${emp.total_tasks}</span>
                        ${emp.total_tasks > 0 ? `<div class="w-full bg-gray-100 rounded-full h-1 mt-1"><div class="bg-green-500 h-1 rounded-full" style="width:${completionRate}%"></div></div>` : ''}
                    </td>
                    <td class="px-4 py-3 text-right text-gray-500">${emp.estimated_hours}h</td>
                    <td class="px-4 py-3 text-center">${effLabel}</td>
                </tr>`;
            }).join('');
        });
}

function effBadge(pct) {
    let color = pct >= 90 ? 'green' : pct >= 60 ? 'yellow' : 'red';
    let label = pct >= 90 ? 'On Track' : pct >= 60 ? 'Over Estimate' : 'High Overrun';
    let bg    = pct >= 90 ? 'bg-green-100 text-green-700' : pct >= 60 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700';
    return `<span class="inline-flex items-center gap-1 ${bg} text-xs font-semibold px-2 py-1 rounded-full">
        ${pct}% <span class="font-normal">${label}</span>
    </span>`;
}

// ── Activity Detail ──────────────────────────────────────────────────────────
let activityPage = 1;

function loadActivityTable(page) {
    if (page !== undefined) activityPage = page;
    const mainTaskId = document.getElementById('f_main_task').value;
    fetch('/fetch-tasks?' + buildParams({ main_task_id: mainTaskId, page: activityPage }))
        .then(r => r.json())
        .then(d => {
            const tbody = document.getElementById('activity_tbody');
            if (!d.rows || !d.rows.length) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-center py-8 text-gray-400 text-xs">No records found.</td></tr>';
                document.getElementById('activity_pagination').innerHTML = '';
                return;
            }
            tbody.innerHTML = d.rows.map(row => {
                const h = Math.floor(row.time_spent / 60), m = row.time_spent % 60;
                const sc = row.status === 'Completed'
                    ? 'bg-green-100 text-green-700'
                    : row.status === 'In Process'
                    ? 'bg-blue-100 text-blue-700'
                    : 'bg-gray-100 text-gray-600';
                return `<tr class="hover:bg-gray-50">
                    <td class="px-4 py-2.5 text-xs font-semibold text-gray-700">${row.client_name}</td>
                    <td class="px-4 py-2.5 text-xs font-semibold text-gray-700">${row.main_task_name}</td>
                    <td class="px-4 py-2.5 text-xs text-gray-600 max-w-xs break-words">${row.comment || '—'}</td>
                    <td class="px-4 py-2.5 text-center">
                        <span class="inline-block px-2 py-0.5 text-xs font-semibold ${sc} rounded-full">${row.status}</span>
                    </td>
                    <td class="px-4 py-2.5 text-right text-xs font-semibold text-gray-700">${h}h ${m}m</td>
                </tr>`;
            }).join('');
            renderActivityPagination(d);
        });
}

function renderActivityPagination(d) {
    const bar = document.getElementById('activity_pagination');
    if (d.last_page <= 1) { bar.innerHTML = ''; return; }
    const from = (d.current_page - 1) * d.per_page + 1;
    const to   = Math.min(d.current_page * d.per_page, d.total);
    const btnClass = (active) => `px-2.5 py-1 rounded border text-xs font-semibold transition ${
        active ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-600 border-gray-200 hover:border-blue-400 hover:text-blue-600'
    }`;
    let pages = '';
    for (let p = 1; p <= d.last_page; p++) {
        if (d.last_page > 7 && p > 2 && p < d.last_page - 1 && Math.abs(p - d.current_page) > 1) {
            if (p === 3 || p === d.last_page - 2) pages += `<span class="px-1 text-gray-400">…</span>`;
            continue;
        }
        pages += `<button onclick="loadActivityTable(${p})" class="${btnClass(p === d.current_page)}">${p}</button>`;
    }
    bar.innerHTML = `
        <span>Showing ${from}–${to} of ${d.total} rows</span>
        <div class="flex items-center gap-1">
            <button onclick="loadActivityTable(${d.current_page - 1})" ${ d.current_page === 1 ? 'disabled' : ''}
                class="px-2.5 py-1 rounded border text-xs font-semibold bg-white text-gray-600 border-gray-200 hover:border-blue-400 disabled:opacity-40 disabled:cursor-not-allowed">&lsaquo; Prev</button>
            ${pages}
            <button onclick="loadActivityTable(${d.current_page + 1})" ${ d.current_page === d.last_page ? 'disabled' : ''}
                class="px-2.5 py-1 rounded border text-xs font-semibold bg-white text-gray-600 border-gray-200 hover:border-blue-400 disabled:opacity-40 disabled:cursor-not-allowed">Next &rsaquo;</button>
        </div>`;
}

// ── Refresh All ──────────────────────────────────────────────────────────────
function refreshAll() {
    spotlightEmployee = null;
    document.getElementById('donut_reset').classList.add('hidden');
    document.getElementById('chart_spotlight_label').classList.add('hidden');
    document.getElementById('donut_subtitle').textContent = 'All employees · by main task';
    loadSummary();
    loadStackedChart();
    loadDonutChart();
    loadTrendChart();
    loadEfficiencyTable();
    activityPage = 1;
    loadActivityTable();
}

// ── Filter listeners ─────────────────────────────────────────────────────────
['f_employee','f_client','f_days'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('change', refreshAll);
});
document.getElementById('f_main_task').addEventListener('change', () => {
    activityPage = 1;
    loadActivityTable();
});

// ── Initial load ─────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', refreshAll);
</script>


{{-- ═══════════════════════════════════════════════════════════════════════
     AI Chat Assistant — appended independently, no existing code changed
═══════════════════════════════════════════════════════════════════════ --}}

{{-- Floating bubble --}}
<button id="ai_chat_bubble"
    onclick="toggleAiChat()"
    class="fixed bottom-6 right-6 z-[9999] w-14 h-14 rounded-full bg-gradient-to-br from-blue-600 to-indigo-600 text-white shadow-xl flex items-center justify-center hover:scale-105 transition-transform"
    title="AI Efficiency Assistant">
    <svg id="ai_bubble_icon_open" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7" viewBox="0 0 24 24" fill="currentColor">
        <path d="M12 2C6.48 2 2 6.02 2 11c0 2.95 1.4 5.57 3.59 7.33L5 21l2.8-1.4A9.91 9.91 0 0 0 12 20c5.52 0 10-4.02 10-9S17.52 2 12 2Zm1 13h-2v-2h2v2Zm0-4h-2V7h2v4Z"/>
    </svg>
    <svg id="ai_bubble_icon_close" xmlns="http://www.w3.org/2000/svg" class="w-7 h-7 hidden" viewBox="0 0 24 24" fill="currentColor">
        <path d="M19 6.41 17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"/>
    </svg>
</button>

{{-- Chat panel --}}
<div id="ai_chat_panel"
    class="fixed bottom-24 right-6 z-[9999] w-80 bg-white rounded-2xl shadow-2xl border border-gray-200 flex flex-col hidden"
    style="height:460px;">

    {{-- Header --}}
    <div class="flex items-center gap-2 px-4 py-3 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-t-2xl">
        <div class="w-7 h-7 rounded-full bg-white/20 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor">
                <path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2Zm1 13h-2v-2h2v2Zm0-4h-2V7h2v4Z"/>
            </svg>
        </div>
        <div class="flex-1 min-w-0">
            <p class="text-white text-xs font-bold leading-none">AI Efficiency Assistant</p>
            <p class="text-blue-100 text-xs mt-0.5 truncate">{{ $department->name }}</p>
        </div>
        <button onclick="clearAiChat()" title="Clear chat" class="text-blue-200 hover:text-white transition text-xs">✕ Clear</button>
    </div>

    {{-- Messages --}}
    <div id="ai_messages" class="flex-1 overflow-y-auto px-3 py-3 space-y-3 text-sm"></div>

    {{-- Suggestions --}}
    <div id="ai_suggestions" class="px-3 pb-2 flex flex-wrap gap-1">
        <button onclick="sendSuggestion('Who logged the most hours this month?')"   class="ai-chip">Top employee</button>
        <button onclick="sendSuggestion('Which employee is over estimate?')"         class="ai-chip">Over estimate</button>
        <button onclick="sendSuggestion('Which client consumes most time?')"         class="ai-chip">Top client</button>
        <button onclick="sendSuggestion('Give me a weekly department summary')"      class="ai-chip">Weekly summary</button>
    </div>

    {{-- Input --}}
    <div class="flex items-center gap-2 px-3 pb-3">
        <input id="ai_input"
            type="text"
            placeholder="Ask anything about the team…"
            onkeydown="if(event.key==='Enter') sendAiMessage()"
            class="flex-1 text-xs border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400 bg-gray-50">
        <button onclick="sendAiMessage()"
            class="w-8 h-8 rounded-lg bg-blue-600 hover:bg-blue-700 flex items-center justify-center transition flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor">
                <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
            </svg>
        </button>
    </div>
</div>

<style>
    .ai-chip {
        font-size: 0.65rem;
        padding: 2px 8px;
        border-radius: 9999px;
        border: 1px solid #bfdbfe;
        background: #eff6ff;
        color: #2563eb;
        cursor: pointer;
        transition: background 0.15s;
        white-space: nowrap;
    }
    .ai-chip:hover { background: #dbeafe; }
    .ai-msg-user { display:flex; justify-content:flex-end; }
    .ai-msg-user span {
        background:#2563eb; color:#fff;
        padding:6px 10px; border-radius:14px 14px 2px 14px;
        max-width:85%; font-size:0.72rem; line-height:1.4;
        word-break:break-word;
    }
    .ai-msg-bot { display:flex; justify-content:flex-start; align-items:flex-start; gap:6px; }
    .ai-msg-bot .ai-avatar {
        width:22px; height:22px; border-radius:50%;
        background:linear-gradient(135deg,#2563eb,#6366f1);
        flex-shrink:0; display:flex; align-items:center; justify-content:center;
    }
    .ai-msg-bot span {
        background:#f3f4f6; color:#1f2937;
        padding:6px 10px; border-radius:14px 14px 14px 2px;
        max-width:90%; font-size:0.72rem; line-height:1.5;
        word-break:break-word; white-space:pre-wrap;
    }
    .ai-typing > span {
        display:inline-flex !important;
        align-items:center;
        gap:3px;
        white-space:nowrap !important;
        padding:8px 12px;
    }
    .ai-typing > span > span {
        display:inline-block; width:7px; height:7px; border-radius:50%;
        background:#9ca3af; flex-shrink:0;
        animation: aiDot 1.2s infinite;
    }
    .ai-typing > span > span:nth-child(2){ animation-delay:.2s; }
    .ai-typing > span > span:nth-child(3){ animation-delay:.4s; }
    @keyframes aiDot { 0%,80%,100%{transform:scale(0.6);opacity:.4} 40%{transform:scale(1);opacity:1} }
</style>

<script>
(function () {
    const DEPT_ID_CHAT    = {{ $deptId }};
    const CHAT_IS_EMP     = {{ $isEmployee ? 'true' : 'false' }};
    const CHAT_EMP_NAME   = "{{ $isEmployee ? addslashes($authUser->name) : '' }}";
    let chatHistory = [];   // [{role:'user'|'assistant', content:'...'}]
    let chatOpen    = false;

    // ── Toggle panel ─────────────────────────────────────────────────────────
    window.toggleAiChat = function () {
        chatOpen = !chatOpen;
        document.getElementById('ai_chat_panel').classList.toggle('hidden', !chatOpen);
        document.getElementById('ai_bubble_icon_open').classList.toggle('hidden', chatOpen);
        document.getElementById('ai_bubble_icon_close').classList.toggle('hidden', !chatOpen);
        if (chatOpen && chatHistory.length === 0) showWelcome();
    };

    // ── Clear conversation ────────────────────────────────────────────────────
    window.clearAiChat = function () {
        chatHistory = [];
        document.getElementById('ai_messages').innerHTML = '';
        showWelcome();
    };

    function showWelcome() {
        if (CHAT_IS_EMP) {
            appendBot(`👋 Hi **${CHAT_EMP_NAME}**! I'm your personal performance assistant.\n\nAsk me about your hours logged, tasks completed, clients you worked on, or how you're tracking against estimates.`);
        } else {
            appendBot("👋 Hi! I'm your AI efficiency analyst for **{{ $department->name }}**.\n\nAsk me anything — who's over estimate, top clients, weekly summary, or specific employee activity.");
        }
    }

    // ── Suggestion chips ──────────────────────────────────────────────────────
    window.sendSuggestion = function (text) {
        document.getElementById('ai_input').value = text;
        sendAiMessage();
    };

    // ── Send message ──────────────────────────────────────────────────────────
    window.sendAiMessage = function () {
        const input = document.getElementById('ai_input');
        const text  = input.value.trim();
        if (!text) return;
        input.value = '';

        appendUser(text);
        chatHistory.push({ role: 'user', content: text });

        // Hide suggestions after first message
        document.getElementById('ai_suggestions').classList.add('hidden');

        const typingId = appendTyping();

        fetch('/analytics/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                question:      text,
                department_id: DEPT_ID_CHAT,
                history:       chatHistory.slice(0, -1),
                is_employee:   CHAT_IS_EMP,
                employee_name: CHAT_EMP_NAME,
            }),
        })
        .then(r => r.json())
        .then(d => {
            removeTyping(typingId);
            const reply = d.reply || 'Sorry, no response received.';
            if (d.debug) console.error('[AI Chat Error]', d.debug);
            appendBot(reply);
            chatHistory.push({ role: 'assistant', content: reply });
        })
        .catch(err => {
            removeTyping(typingId);
            appendBot('⚠️ Connection error: ' + err.message);
        });
    };

    // ── DOM helpers ───────────────────────────────────────────────────────────
    function appendUser(text) {
        const box = document.getElementById('ai_messages');
        const div = document.createElement('div');
        div.className = 'ai-msg-user';
        div.innerHTML = `<span>${escHtml(text)}</span>`;
        box.appendChild(div);
        box.scrollTop = box.scrollHeight;
    }

    function appendBot(text) {
        const box = document.getElementById('ai_messages');
        const div = document.createElement('div');
        div.className = 'ai-msg-bot';
        div.innerHTML = `
            <div class="ai-avatar">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2Z"/>
                </svg>
            </div>
            <span>${mdToHtml(text)}</span>`;
        box.appendChild(div);
        box.scrollTop = box.scrollHeight;
    }

    function appendTyping() {
        const box = document.getElementById('ai_messages');
        const id  = 'typing_' + Date.now();
        const div = document.createElement('div');
        div.id        = id;
        div.className = 'ai-msg-bot ai-typing';
        div.innerHTML = `<div class="ai-avatar"><svg xmlns="http://www.w3.org/2000/svg" class="w-3 h-3 text-white" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 1 0 0 20A10 10 0 0 0 12 2Z"/></svg></div><span><span></span><span></span><span></span></span>`;
        box.appendChild(div);
        box.scrollTop = box.scrollHeight;
        return id;
    }

    function removeTyping(id) {
        const el = document.getElementById(id);
        if (el) el.remove();
    }

    function escHtml(s) {
        return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
    }

    // Minimal markdown: bold, bullet lists, line breaks
    function mdToHtml(s) {
        return escHtml(s)
            .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>')
            .replace(/^• (.+)$/gm, '<li style="margin-left:12px;list-style:disc">$1</li>')
            .replace(/^- (.+)$/gm,  '<li style="margin-left:12px;list-style:disc">$1</li>')
            .replace(/\n/g, '<br>');
    }
})();
</script>

@endsection
