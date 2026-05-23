<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $fillable =['name','contact_person','contact_email','contact_number','description','logo','instagram','facebook','linkedin','status','services'];

    protected $casts = [
        'services' => 'array',
    ];

    public function project(){
        return $this->hasMany(Project::class);
    }

    public function task(){
        return $this->hasMany(Task::class);
    }

}
