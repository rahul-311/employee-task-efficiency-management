<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subtask extends Model
{
    use HasFactory;

    protected $fillable = ['task_id','user_id','comment','time_spent','status','created_time'];

    public function task(){
        return $this->belongsTo(Task::class,'task_id');
    }

    public function user(){

        return $this->belongsTo(User::class,'user_id');

    }

}
