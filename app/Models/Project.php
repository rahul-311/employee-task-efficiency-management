<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;
    protected $fillable=['company_id','client_id','created_by','project_title','desc','start_date','end_date','status','is_recurring','recurring_type'];

    protected $casts = [
        // 'start_date' => 'date',
        'end_date' => 'date',
        'is_recurring' => 'boolean',

    ];


    public function client(){
        return $this->belongsTo(Client::class);
    }
    public function task(){
        return $this->hasMany(Task::class);
    }


    


    

}
