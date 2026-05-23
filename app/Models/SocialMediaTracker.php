<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialMediaTracker extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'client_id', 'content_type', 'topic_caption',
        'assigned_to', 'content_due_date', 'graphic_designer_id', 'graphic_due_date',
        'content_prepare', 'graphics_prepare', 'client_approval', 'scheduling',
        'no_of_post', 'no_of_approved_post', 'no_of_pending_post',
        'content_count', 'design_count', 'approval_count', 'scheduled_count',
        'post_link', 'remarks', 'company_id',
    ];

    protected $casts = [
        'content_due_date' => 'date',
        'graphic_due_date' => 'date',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function contentWriter()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function graphicDesigner()
    {
        return $this->belongsTo(User::class, 'graphic_designer_id');
    }
}
