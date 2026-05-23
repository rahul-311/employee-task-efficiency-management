<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TaskAssignment extends Model
{
    use HasFactory;

    protected $fillable= ['company_id','task_id','assign_by','assign_to','role_at_assignment','assigned_at','parent_assignment_id'];

    public function task(){
        return $this->belongsTo(Task::class);
    }

    public function assignBy(){
        return $this->belongsTo(User::class,'assign_by');
    }


    public function assignTo(){
        return $this->belongsTo(User::class,'assign_to');
    }

    public function assignRole(){
        return $this->belongsTo(Role::class);
    }

    public function user(){
        return $this->belongsTo(User::class, 'assign_to');
    }

    public function parentAssignment()
    {
        return $this->belongsTo(TaskAssignment::class, 'parent_assignment_id');
    }

    public function childrenAssignments()
    {
        return $this->hasMany(TaskAssignment::class, 'parent_assignment_id');
    }



}
