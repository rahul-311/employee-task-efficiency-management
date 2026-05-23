<?php

namespace App\Models;

use App\Models\CommentLike;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FeedComment extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','feed_id','content','comment_time'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function feed(){
        return $this->belongsTo(Feed::class);
    }

    public function likes()
    {
        return $this->hasMany(CommentLike::class);
    }

}
