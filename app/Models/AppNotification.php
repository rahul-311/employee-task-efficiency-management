<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AppNotification extends Model
{
    use HasFactory;

    protected $table = 'app_notifications';

    protected $fillable = [
        'company_id',
        'user_id',
        'type',
        'title',
        'message',
        'url',
        'is_read',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
