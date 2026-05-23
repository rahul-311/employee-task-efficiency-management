<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Prism\Prism\Facades\Prism;
use Prism\Prism\Enums\Provider;
use Prism\Prism\Facades\Tool;
use Prism\Prism\ValueObjects\Messages\UserMessage;
use Prism\Prism\ValueObjects\Messages\AssistantMessage;
use Prism\Prism\Exceptions\PrismRateLimitedException;

class AnalyticsChatController extends Controller
{
    public function ask(Request $request)
    {
        $request->validate([
            'question'      => 'required|string|max:600',
            'department_id' => 'required|integer',
            'history'       => 'array',
        ]);

        $deptId      = (int) $request->department_id;
        $question    = $request->question;
        $history     = $request->input('history', []);
        $isEmployee  = (bool) $request->input('is_employee', false);
        $employeeName = $request->input('employee_name', '');

        // Build message chain from frontend history
        $messages = [];
        foreach ($history as $msg) {
            if (($msg['role'] ?? '') === 'user') {
                $messages[] = new UserMessage($msg['content']);
            } elseif (($msg['role'] ?? '') === 'assistant') {
                $messages[] = new AssistantMessage($msg['content']);
            }
        }
        $messages[] = new UserMessage($question);

        $dept = DB::table('departments')->where('id', $deptId)->value('name') ?? 'this department';

        if ($isEmployee && $employeeName) {
            $systemPrompt = "You are a personal performance assistant for '{$employeeName}' in the '{$dept}' department.
You have tools to fetch live data filtered to this employee only. Always call the relevant tool before answering — never guess numbers.
Speak directly to the employee in second person (e.g. 'You logged...', 'Your top client is...').
Be encouraging and constructive. Format numbers cleanly (e.g. 4.5h, 92%).";
        } else {
            $systemPrompt = "You are an AI analyst assistant for the '{$dept}' department's employee efficiency dashboard.
You have 5 tools to fetch live data. Always call the relevant tool before answering — never guess numbers.
Be concise and actionable. Format numbers cleanly (e.g. 4.5h, 92%). Highlight risks or top performers when relevant.
If the user asks about a specific employee or time period, pass those as tool parameters.";
        }

        $tools = [
            $this->summaryTool($deptId),
            $this->efficiencyTool($deptId),
            $this->clientBreakdownTool($deptId),
            $this->taskDistributionTool($deptId),
            $this->recentActivityTool($deptId),
        ];

        try {
            $response = Prism::text()
                ->using(Provider::Gemini, 'gemini-2.5-flash')
                ->withSystemPrompt($systemPrompt)
                ->withMessages($messages)
                ->withTools($tools)
                ->withMaxSteps(5)
                ->asText();

            return response()->json(['reply' => $response->text]);
        } catch (PrismRateLimitedException $e) {
            return response()->json([
                'reply' => '⏳ Gemini is rate-limited right now (free tier: 15 requests/min). Please wait a moment and try again.',
            ]);
        } catch (\Throwable $e) {
            Log::error('[AnalyticsChat] ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);
            return response()->json([
                'reply' => 'Sorry, something went wrong. Please try again.',
                'debug' => $e->getMessage(),
            ], 500);
        }
    }

    // ── Tools ─────────────────────────────────────────────────────────────────

    private function summaryTool(int $deptId)
    {
        return Tool::as('get_department_summary')
            ->for('Get overall stats: total hours, active employees, top employee and top client. Pass days=0 for all time.')
            ->withNumberParameter('days', 'Days to look back. 0 = all time, 7 = last week, 30 = last month.')
            ->using(function (int $days) use ($deptId): string {
                $q = $this->base($deptId, $days);
                $total    = (clone $q)->sum('st.time_spent');
                $empCount = (clone $q)->distinct()->count('st.user_id');
                $topEmp   = (clone $q)->select('u.name', DB::raw('SUM(st.time_spent) as t'))
                    ->groupBy('u.id', 'u.name')->orderByDesc('t')->first();
                $topCli   = (clone $q)->join('clients as c', 'c.id', '=', 't.client_id')
                    ->select('c.name', DB::raw('SUM(st.time_spent) as t'))
                    ->groupBy('c.id', 'c.name')->orderByDesc('t')->first();
                return json_encode([
                    'period'            => $days > 0 ? "Last {$days} days" : 'All time',
                    'total_hours'       => round($total / 60, 1),
                    'active_employees'  => $empCount,
                    'top_employee'      => $topEmp->name ?? 'N/A',
                    'top_employee_hrs'  => round(($topEmp->t ?? 0) / 60, 1),
                    'top_client'        => $topCli->name ?? 'N/A',
                    'top_client_hrs'    => round(($topCli->t ?? 0) / 60, 1),
                ]);
            });
    }

    private function efficiencyTool(int $deptId)
    {
        return Tool::as('get_employee_efficiency')
            ->for('Get per-employee efficiency: hours logged, subtasks, tasks assigned, completion count, estimated vs actual hours, and efficiency status.')
            ->withNumberParameter('days', 'Days to look back. 0 = all time.')
            ->using(function (int $days) use ($deptId): string {
                // Actual time spent per employee (from subtasks)
                $spent = $this->base($deptId, $days)
                    ->select('u.id', 'u.name',
                        DB::raw('SUM(st.time_spent) as actual_min'),
                        DB::raw('COUNT(st.id) as subtasks'))
                    ->groupBy('u.id', 'u.name')
                    ->orderByDesc('actual_min')
                    ->get()->keyBy('id');

                // Task counts + estimates via task_assignments (tasks have no user_id)
                $taskQ = DB::table('task_assignments as ta')
                    ->join('tasks as t', 't.id', '=', 'ta.task_id')
                    ->join('users as u', 'u.id', '=', 'ta.assign_to')
                    ->where('t.department_id', $deptId)
                    ->where('u.status', 'active')
                    ->select('u.id',
                        DB::raw('COUNT(DISTINCT t.id) as cnt'),
                        DB::raw('SUM(CASE WHEN t.status = "Completed" THEN 1 ELSE 0 END) as completed'),
                        DB::raw('SUM(t.estimate_time) as est'))
                    ->groupBy('u.id');
                if ($days > 0) $taskQ->where('t.created_at', '>=', now()->subDays($days));
                $taskMeta = $taskQ->get()->keyBy('id');

                return json_encode($spent->map(function ($r) use ($taskMeta) {
                    $est = $taskMeta[$r->id]->est ?? 0;
                    $pct = ($est > 0 && $r->actual_min > 0)
                        ? min(round(($est / $r->actual_min) * 100), 999)
                        : null;
                    return [
                        'employee'       => $r->name,
                        'hours_logged'   => round($r->actual_min / 60, 1),
                        'subtasks'       => $r->subtasks,
                        'tasks_assigned' => $taskMeta[$r->id]->cnt ?? 0,
                        'completed'      => $taskMeta[$r->id]->completed ?? 0,
                        'estimated_hrs'  => round($est / 60, 1),
                        'efficiency_pct' => $pct,
                        'status'         => $pct === null ? 'N/A' : ($pct >= 90 ? 'On Track' : ($pct >= 60 ? 'Over Estimate' : 'High Overrun')),
                    ];
                })->values());
            });
    }

    private function clientBreakdownTool(int $deptId)
    {
        return Tool::as('get_client_breakdown')
            ->for('Get hours spent per client. Pass employee_name as empty string for all employees.')
            ->withNumberParameter('days', 'Days to look back. 0 = all time.')
            ->withStringParameter('employee_name', 'Filter by employee name, or empty string for all.')
            ->using(function (int $days, string $employee_name) use ($deptId): string {
                $q = $this->base($deptId, $days)
                    ->join('clients as c', 'c.id', '=', 't.client_id');
                if (!empty($employee_name)) {
                    $q->where('u.name', 'like', "%{$employee_name}%");
                }
                $rows = $q->select('c.name as client', DB::raw('SUM(st.time_spent) as min'))
                    ->groupBy('c.id', 'c.name')->orderByDesc('min')->get();
                return json_encode($rows->map(fn($r) => [
                    'client' => $r->client,
                    'hours'  => round($r->min / 60, 1),
                ]));
            });
    }

    private function taskDistributionTool(int $deptId)
    {
        return Tool::as('get_task_distribution')
            ->for('Get hours broken down by main task type (e.g. SEO, Ads, Meetings). Useful for understanding where time goes.')
            ->withNumberParameter('days', 'Days to look back. 0 = all time.')
            ->using(function (int $days) use ($deptId): string {
                $q = $this->base($deptId, $days)
                    ->join('main_tasks as mt', 'mt.id', '=', 't.main_task_id');
                $rows = $q->select('mt.task_name', DB::raw('SUM(st.time_spent) as min'))
                    ->groupBy('mt.id', 'mt.task_name')->orderByDesc('min')->get();
                return json_encode($rows->map(fn($r) => [
                    'task_type' => $r->task_name,
                    'hours'     => round($r->min / 60, 1),
                ]));
            });
    }

    private function recentActivityTool(int $deptId)
    {
        return Tool::as('get_recent_activity')
            ->for('Get recent subtask-level activity: who worked on what, for which client, with comments and time spent.')
            ->withNumberParameter('days', 'Days to look back. Default is 7.')
            ->withStringParameter('employee_name', 'Filter by employee name, or empty string for all.')
            ->using(function (int $days, string $employee_name) use ($deptId): string {
                $d = $days > 0 ? $days : 7;
                $q = $this->base($deptId, $d)
                    ->join('clients as c', 'c.id', '=', 't.client_id')
                    ->join('main_tasks as mt', 'mt.id', '=', 't.main_task_id');
                if (!empty($employee_name)) {
                    $q->where('u.name', 'like', "%{$employee_name}%");
                }
                $rows = $q->select(
                    'u.name as employee', 'c.name as client',
                    'mt.task_name as task_type', 'st.comment',
                    'st.status', 'st.time_spent', 'st.created_at'
                )->orderByDesc('st.created_at')->limit(30)->get();
                return json_encode($rows->map(fn($r) => [
                    'employee'  => $r->employee,
                    'client'    => $r->client,
                    'task_type' => $r->task_type,
                    'comment'   => $r->comment,
                    'status'    => $r->status,
                    'hours'     => round($r->time_spent / 60, 2),
                    'date'      => $r->created_at,
                ]));
            });
    }

    // ── Shared base query ─────────────────────────────────────────────────────

    private function base(int $deptId, int $days)
    {
        $q = DB::table('subtasks as st')
            ->join('tasks as t', 't.id', '=', 'st.task_id')
            ->join('users as u', 'u.id', '=', 'st.user_id')
            ->where('t.department_id', $deptId)
            ->where('u.status', 'active');
        if ($days > 0) {
            $q->where('st.created_at', '>=', now()->subDays($days));
        }
        return $q;
    }
}
