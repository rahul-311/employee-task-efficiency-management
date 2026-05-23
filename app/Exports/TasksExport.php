<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TasksExport implements FromCollection, WithHeadings, WithStyles, ShouldAutoSize
{
    protected $fromDate;
    protected $toDate;
    protected $clientId;

    public function __construct(string $fromDate, string $toDate, $clientId = null)
    {
        $this->fromDate = $fromDate;
        $this->toDate   = $toDate;
        $this->clientId = $clientId;
    }

    public function collection()
    {
        return DB::table('subtasks as st')
            ->join('tasks as t',        't.id',   '=', 'st.task_id')
            ->join('users as u',        'u.id',   '=', 'st.user_id')
            ->join('clients as c',      'c.id',   '=', 't.client_id')
            ->join('departments as d',  'd.id',   '=', 't.department_id')
            ->leftJoin('main_tasks as mt', 'mt.id', '=', 't.main_task_id')
            ->where('t.company_id', Auth::user()->company_id)
            ->whereBetween('st.created_at', [
                $this->fromDate . ' 00:00:00',
                $this->toDate   . ' 23:59:59',
            ])
            ->when($this->clientId, fn ($q) => $q->where('t.client_id', $this->clientId))
            ->select(
                'u.name as Employee',
                'd.name as Department',
                'c.name as Client',
                't.name as Task',
                'mt.task_name as Main_Task',
                'st.comment as Subtask_Comment',
                'st.status as Subtask_Status',
                DB::raw('CONCAT(FLOOR(st.time_spent/60), "h ", MOD(st.time_spent, 60), "m") as Time_Spent'),
                DB::raw('DATE(st.created_at) as Date')
            )
            ->orderBy('c.name')
            ->orderBy('u.name')
            ->orderBy('t.name')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Employee',
            'Department',
            'Client',
            'Task',
            'Main Task',
            'Subtask Comment',
            'Subtask Status',
            'Time Spent',
            'Date',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'      => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'      => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF2563EB']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }
}
