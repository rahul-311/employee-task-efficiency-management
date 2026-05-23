<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feed extends Model
{
    use HasFactory;

    protected $fillable = ['company_id','user_id','content','images','docs','pdfs','feed_time'];

    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }

    public function tagMembers(){

        return $this->hasMany(FeedTagMembers::class);

    }

    public function comments(){
        return $this->hasMany(FeedComment::class);
    }


}
