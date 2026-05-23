<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable=['company_id','name'];

    public function designations(){
        return $this->hasMany(Designation::class);
    }


    public function employees(){
        return $this->hasMany(User::class);
    }

    public function mainTask(){
        return $this->hasMany(MainTask::class);
    }


    public function tasks()
    {
        return $this->hasMany(Task::class);
    }



}
