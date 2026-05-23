<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OverdueRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'requested_by',
        'overdue_reason',
        'original_end_date',
        'requested_extended_date',
        'approved_extended_date',
        'status'
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

   

    public function approvals()
    {
        return $this->hasMany(OverdueApproval::class, 'overdue_request_id');
    }


    public function overdueApprovals()
    {
        return $this->hasMany(OverdueApproval::class, 'overdue_request_id');
    }

    

    
}
