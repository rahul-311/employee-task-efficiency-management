<?php

namespace App\Models;

use Carbon\Carbon;
use App\Models\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Task extends Model
{
    use HasFactory;

    protected $fillable = ['company_id','project_id','department_id','main_task_id','name','desc','created_by','status','priority','start_date','end_date','time_consumed','estimate_time','confirmation_status', 'confirmed_by', 'rejection_reason','client_id','task_completion_date','extended_end_date','is_recurring','recurrence_type','next_recurrence_date'];

    protected $casts = [
        // 'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function company(){
        return $this->belongsTo(Company::class);
    }

    public function project(){
        return $this->belongsTo(Project::class);
    }

    public function client(){
        return $this->belongsTo(Client::class,'client_id');
    }

    public function department(){
        return $this->belongsTo(Department::class);
    }

    public function creator(){
        return $this->belongsTo(User::class);
    }


    public function taskAssignments()
    {
        return $this->hasMany(TaskAssignment::class, 'task_id');
    }


    public function isAssignedToCurrentUser()
    {
        return $this->taskAssignments()->where('assign_to', auth()->id())->exists();
    }


    public function assignedMembers()
    {
        return $this->hasMany(TaskAssignment::class, 'task_id');
    }

    public function subtasks(){
        return $this->hasMany(Subtask::class);
    }


    public function taskApprovals()
    {
        return $this->hasMany(TaskApproval::class);
    }

    public function nextPendingApproval()
    {
        return $this->taskApprovals()->whereIn('status', ['Pending','Rejected'])->first();
    }


    public function user()
    {
        return $this->belongsTo(User::class,'confirmed_by');
    }


    public function overdueRequests()
    {
        return $this->hasMany(OverdueRequest::class);
    }


    public function overdueReq()
    {
        return $this->hasOne(OverdueRequest::class);
    }



    public function hasPendingOverdueRequest()
    {
        return $this->overdueRequests()->where('status', 'pending')->exists();
    }



    public function pendingOverdueRequest()
    {
        return $this->hasOne(OverdueRequest::class, 'task_id')
                    ->where('status', 'Pending');
    }

    public function isOverdue()
    {
        return $this->end_date && $this->end_date < Carbon::now() && $this->status != 'Completed';
    }



    public function latestPendingOverdueRequest()
    {
        return $this->overdueRequests()
            ->where('status', 'pending')
            ->latest()
            ->with('overdueApprovals')
            ->first();
    }




    public function mainTask()
    {
        return $this->belongsTo(MainTask::class, 'main_task_id');
    }


}
