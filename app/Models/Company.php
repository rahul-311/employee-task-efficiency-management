<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    use HasFactory;

    protected $fillable=['name','email','email_verified_at','logo','phone','otp', 'is_verified'];

    public function users(){
        return $this->hasMany(User::class);
    }
}
