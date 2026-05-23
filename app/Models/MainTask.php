<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MainTask extends Model
{
    protected $fillable = ['department_id','task_name'];

    public function department(){
        return $this->belongsTo(Department::class);
    }

    public function tasks()
    {
        return $this->hasMany(Task::class);
    }


}
