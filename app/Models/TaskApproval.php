<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskApproval extends Model
{
    protected $fillable = [
        'task_id', 'approver_id', 'status', 'approved_at', 'rejection_reason'
    ];

    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
