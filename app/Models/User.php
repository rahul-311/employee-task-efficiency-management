<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'company_id', 'role_id', 'department_id', 'designation_id', 'name', 'email', 'mobile_num', 'employee_id', 'password', 'invite_token', 'profile_picture', 'birth_date', 'joining_date', 'blood_group', 'gender', 'status'
    ];

    // Relationship methods
    public function company(){
        return $this->belongsTo(Company::class);
    }


    public function department(){
        return $this->belongsTo(Department::class);
    }

    public function designation(){
        return $this->belongsTo(Designation::class,'designation_id');
    }


    public function role(){
        return $this->belongsTo(Role::class);
    }




    public function isTeamLead() {
        return $this->role->name === 'Team Lead';
    }


    public function chatParticipants()
    {
        return $this->hasMany(ChatParticipant::class, 'user_id');
    }

    public function chats()
    {
        return $this->belongsToMany(Chat::class, 'chat_participants', 'user_id', 'chat_id');
    }



    public function readMessages(){
        return $this->belongsToMany(Message::class,'message_reads')->withTimestamps();
    }


    public function taskAssignments()
    {
        return $this->hasMany(TaskAssignment::class, 'assigned_to');
    }

    public function taskApprovals()
    {
        return $this->hasMany(TaskApproval::class, 'approver_id');
    }

    public function subtasks()
    {
        return $this->hasMany(Subtask::class);
    }
    
}
