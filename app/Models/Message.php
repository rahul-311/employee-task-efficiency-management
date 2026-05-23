<?php

namespace App\Models;

use App\Models\Chat;
use App\Models\DeletedMessage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Message extends Model
{
    use HasFactory;

    protected $fillable = ['chat_id','sender_id','message','attachments'];

    protected $casts = [
        'attachments' => 'array', 
    ];

    public function chat(){
        return $this->belongsTo(Chat::class);
    }

    public function sender(){
        return $this->belongsTo(User::class,'sender_id');
    }

    public function reads(){
        return $this->hasMany(MessageRead::class);
    }

   public function deletedMessages()
    {
        return $this->hasMany(DeletedMessage::class, 'message_id');
    }

}
