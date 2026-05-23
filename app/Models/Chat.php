<?php

namespace App\Models;

use App\Models\Message;
use App\Models\Favorite;
use App\Models\ChatParticipant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;

class Chat extends Model
{
    use HasFactory,SoftDeletes;

    protected $fillable=['type','name','created_by'];

    public function participants(){
        return $this->hasMany(ChatParticipant::class,'chat_id');
    }

    public function latestMessage()
    {
        return $this->hasOne(Message::class)->latestOfMany();
    }

    
    public function messages(){
        return $this->hasMany(Message::class);
    }

    public function favorites(){
        return $this->hasMany(Favorite::class);
    }


    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }


   

}
