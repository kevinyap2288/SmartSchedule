<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'platform_id',
        'content_type_id',
        'campaign_id',
        'title',
        'description',
        'scheduled_time',
        'actual_post_time',
        'predicted_performance',
        'actual_performance',
        'status',
    ];

    protected $casts = [
        'scheduled_time' => 'datetime',
        'actual_post_time' => 'datetime',
        'predicted_performance' => 'array',
        'actual_performance' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function platform()
    {
        return $this->belongsTo(Platform::class);
    }

    public function contentType()
    {
        return $this->belongsTo(ContentType::class);
    }

    public function campaign()
    {
        return $this->belongsTo(Campaign::class);
    }
}