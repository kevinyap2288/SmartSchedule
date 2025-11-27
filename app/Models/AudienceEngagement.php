<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AudienceEngagement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'platform_id',
        'date',
        'active_hours',
        'interactions',
        'trending_topics',
    ];

    protected $casts = [
        'active_hours' => 'array',
        'interactions' => 'array',
        'trending_topics' => 'array',
        'date' => 'date',
        'engagement_rate' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function platform()
    {
        return $this->belongsTo(Platform::class);
    }
}