<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Client;
use App\Models\MainTask;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class AnalyticController extends Controller
{
    // ─── Page Load ────────────────────────────────────────────────────────────

    public function showDepartmentAnalytics($id)
    {
        $authUser   = Auth::user();
        $isEmployee = in_array($authUser->role_id, [4, 5]);

        // Employees always see their own department — redirect if needed
        if ($isEmployee) {
            $id = $authUser->department_id;
        }

        $department       = Department::findOrFail($id);
        $departments      = Department::where('company_id', $authUser->company_id)->get();
        $employees        = DB::table('users')->where('department_id', $id)->where('status', 'active')->select('id', 'name')->get();
        $main_tasks_select = MainTask::where('department_id', $id)->get();
        $client_filter    = Client::where('status', 'active')->orderBy('name')->get();

        return view('dashboard.analytic.department-analytic',
            compact('department', 'departments', 'employees', 'main_tasks_select', 'client_filter', 'authUser', 'isEmployee'));
    }

    // ─── Helper: build base subtask query with filters ─────────────────────────

    private function baseSubtaskQuery(Request $request)
    {
        $deptId     = $request->department_id;
        $days       = $request->filled('days') ? (int) $request->days : 0;
        $employeeId = $request->employee_id;
        $clientId   = $request->client_id;

        $q = DB::table('subtasks as st')
            ->join('tasks as t',   't.id',  '=', 'st.task_id')
            ->join('users as u',   'u.id',  '=', 'st.user_id')
            ->where('t.department_id', $deptId)
            ->where('u.status', 'active');

        if ($days > 0)       $q->where('st.created_at', '>=', now()->subDays($days));
        if ($employeeId)     $q->where('st.user_id', $employeeId);
        if ($clientId)       $q->where('t.client_id', $clientId);

        // Employees can only see their own data in their own department
        if (Auth::check() && in_array(Auth::user()->role_id, [4, 5])) {
            $q->where('st.user_id', Auth::user()->id);
            $q->where('t.department_id', Auth::user()->department_id);
        }

        return $q;
    }

    // ─── KPI Summary Cards ────────────────────────────────────────────────────

    public function getAnalyticsSummary(Request $request)
    {
        $base = $this->baseSubtaskQuery($request);

        $totalMinutes    = (clone $base)->sum('st.time_spent');
        $activeEmployees = (clone $base)->distinct()->count('st.user_id');

        $topEmployee = (clone $base)
            ->select('u.name', DB::raw('SUM(st.time_spent) as total'))
            ->groupBy('u.id', 'u.name')
            ->orderByDesc('total')
            ->first();

        $topClient = (clone $base)
            ->join('clients as c', 'c.id', '=', 't.client_id')
            ->select('c.name', DB::raw('SUM(st.time_spent) as total'))
            ->groupBy('c.id', 'c.name')
            ->orderByDesc('total')
            ->first();

        return response()->json([
            'total_hours'          => round($totalMinutes / 60, 1),
            'active_employees'     => $activeEmployees,
            'top_employee'         => $topEmployee->name ?? '—',
            'top_employee_hours'   => round(($topEmployee->total ?? 0) / 60, 1),
            'top_client'           => $topClient->name ?? '—',
            'avg_hours_per_person' => $activeEmployees > 0 ? round(($totalMinutes / 60) / $activeEmployees, 1) : 0,
        ]);
    }

    // ─── Chart 1: Employee Time Breakdown (stacked bar per client) ───────────

    public function getEmployeeStackedData(Request $request)
    {
        $rows = (clone $this->baseSubtaskQuery($request))
            ->join('clients as c', 'c.id', '=', 't.client_id')
            ->select('u.name as employee', 'c.name as client', DB::raw('SUM(st.time_spent) as total'))
            ->groupBy('u.id', 'u.name', 'c.id', 'c.name')
            ->get();

        // Sort employees by their total hours desc (most active first)
        $employeeTotals = $rows->groupBy('employee')->map(fn($g) => $g->sum('total'));
        $employees      = $employeeTotals->sortDesc()->keys()->values();
        $clients        = $rows->pluck('client')->unique()->values();

        $series = $clients->map(function ($client) use ($rows, $employees) {
            return [
                'name' => $client,
                'data' => $employees->map(function ($emp) use ($rows, $client) {
                    $row = $rows->first(fn($r) => $r->employee === $emp && $r->client === $client);
                    return round(($row->total ?? 0) / 60, 2);
                })->values(),
            ];
        })->values();

        // Include per-employee totals for the quick-pick strip
        $totals = $employees->map(fn($emp) => round($employeeTotals[$emp] / 60, 1));

        return response()->json([
            'categories'     => $employees,
            'series'         => $series,
            'employee_totals'=> $totals,
        ]);
    }

    // ─── Chart 2: Main Task Time Distribution (donut) ────────────────────────

    public function getMainTaskDistribution(Request $request)
    {
        $rows = (clone $this->baseSubtaskQuery($request))
            ->join('main_tasks as mt', 'mt.id', '=', 't.main_task_id')
            ->select('mt.task_name', DB::raw('SUM(st.time_spent) as total'))
            ->groupBy('mt.id', 'mt.task_name')
            ->orderByDesc('total')
            ->get();

        return response()->json([
            'labels' => $rows->pluck('task_name')->values(),
            'series' => $rows->map(fn($r) => round($r->total / 60, 2))->values(),
        ]);
    }

    // ─── Chart 3: Daily Hours Trend (line per employee) ──────────────────────

    public function getDailyTrend(Request $request)
    {
        $days = $request->filled('days') ? (int) $request->days : 30;

        $rows = (clone $this->baseSubtaskQuery($request))
            ->where('st.created_at', '>=', now()->subDays(max($days, 30)))
            ->select('u.name as employee', DB::raw('DATE(st.created_at) as day'), DB::raw('SUM(st.time_spent) as total'))
            ->groupBy('u.id', 'u.name', DB::raw('DATE(st.created_at)'))
            ->orderBy('day')
            ->get();

        $employees = $rows->pluck('employee')->unique()->values();

        $series = $employees->map(function ($emp) use ($rows) {
            return [
                'name' => $emp,
                'data' => $rows->where('employee', $emp)->map(fn($r) => [
                    'x' => $r->day,
                    'y' => round($r->total / 60, 2),
                ])->values(),
            ];
        })->values();

        return response()->json(['series' => $series]);
    }

    // ─── Efficiency Table (per employee) ─────────────────────────────────────

    public function getEfficiencyTable(Request $request)
    {
        $days     = $request->filled('days') ? (int) $request->days : 0;
        $clientId = $request->client_id;
        $deptId   = $request->department_id;

        // Time actually logged per employee
        $spent = (clone $this->baseSubtaskQuery($request))
            ->select('u.id', 'u.name', DB::raw('SUM(st.time_spent) as spent_minutes'), DB::raw('COUNT(st.id) as subtask_count'))
            ->groupBy('u.id', 'u.name')
            ->get()
            ->keyBy('id');

        // Task counts + estimate per employee
        $taskQ = DB::table('task_assignments as ta')
            ->join('tasks as t',  't.id',  '=', 'ta.task_id')
            ->join('users as u',  'u.id',  '=', 'ta.assign_to')
            ->where('t.department_id', $deptId)
            ->where('u.status', 'active')
            ->select(
                'u.id',
                DB::raw('COUNT(DISTINCT t.id) as total_tasks'),
                DB::raw('SUM(CASE WHEN t.status = "Completed" THEN 1 ELSE 0 END) as completed_tasks'),
                DB::raw('SUM(t.estimate_time) as estimated_minutes')
            )
            ->groupBy('u.id');

        if ($days > 0) $taskQ->where('t.created_at', '>=', now()->subDays($days));
        if ($clientId) $taskQ->where('t.client_id', $clientId);
        if (in_array(Auth::user()->role_id, [4, 5])) {
            $taskQ->where('ta.assign_to', Auth::user()->id);
            $taskQ->where('t.department_id', Auth::user()->department_id);
        }

        $taskData = $taskQ->get()->keyBy('id');

        $result = $spent->map(function ($emp) use ($taskData) {
            $td         = $taskData[$emp->id] ?? null;
            $estimated  = $td->estimated_minutes ?? 0;
            $spent_min  = $emp->spent_minutes;
            $efficiency = ($estimated > 0 && $spent_min > 0)
                ? min(round(($estimated / $spent_min) * 100), 999)
                : null;

            return [
                'name'            => $emp->name,
                'total_hours'     => round($spent_min / 60, 1),
                'subtask_count'   => $emp->subtask_count,
                'total_tasks'     => $td->total_tasks ?? 0,
                'completed_tasks' => $td->completed_tasks ?? 0,
                'estimated_hours' => round($estimated / 60, 1),
                'efficiency'      => $efficiency,
            ];
        })->sortByDesc('total_hours')->values();

        return response()->json(['employees' => $result]);
    }

    // ─── Activity Detail Table ────────────────────────────────────────────────


    public function fetchFilteredTasks(Request $request)
    {
        $departmentId = $request->input('department_id');
        $mainTaskId   = $request->input('main_task_id');
        $days         = $request->input('days');
        $employeeId   = $request->input('employee_id');
        $page         = max(1, (int) $request->input('page', 1));
        $perPage      = 15;

        // Employees can only see their own activity
        if (Auth::check() && in_array(Auth::user()->role_id, [4, 5])) {
            $employeeId = Auth::user()->id;
        }

        $tasksQuery = Task::with([
            'subtasks' => function ($q) use ($employeeId) {
                if ($employeeId) $q->where('user_id', $employeeId);
            },
            'client',
            'mainTask',
        ]);

        if ($departmentId) $tasksQuery->where('department_id', $departmentId);
        if ($mainTaskId)   $tasksQuery->where('main_task_id', $mainTaskId);
        if ($days)         $tasksQuery->where('created_at', '>=', now()->subDays((int) $days));

        $tasks = $tasksQuery->get();

        if ($employeeId) {
            $tasks = $tasks->filter(fn($t) => $t->subtasks->isNotEmpty())->values();
        }

        // Flatten all subtask rows
        $rows = [];
        foreach ($tasks as $task) {
            $clientName   = $task->client->name   ?? '—';
            $mainTaskName = $task->mainTask->task_name ?? '—';
            foreach ($task->subtasks as $sub) {
                $rows[] = [
                    'client_name'    => $clientName,
                    'main_task_name' => $mainTaskName,
                    'comment'        => $sub->comment    ?? '',
                    'status'         => $sub->status     ?? '',
                    'time_spent'     => $sub->time_spent ?? 0,
                ];
            }
        }

        $total    = count($rows);
        $lastPage = max(1, (int) ceil($total / $perPage));
        $page     = min($page, $lastPage);

        return response()->json([
            'rows'         => array_slice($rows, ($page - 1) * $perPage, $perPage),
            'total'        => $total,
            'per_page'     => $perPage,
            'current_page' => $page,
            'last_page'    => $lastPage,
        ]);
    }

}
