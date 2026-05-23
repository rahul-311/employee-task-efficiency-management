<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class OverdueApproval extends Model
{

    use HasFactory;
    
    protected $fillable = [
        'overdue_request_id',
        'task_id',
        'approver_id',
        'status',
        'comments',
        'acted_at'
    ];

    public function overdueRequest()
    {
        return $this->belongsTo(OverdueRequest::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approver_id');
    }

    public function task()
    {
        return $this->belongsTo(Task::class);
    }



}
