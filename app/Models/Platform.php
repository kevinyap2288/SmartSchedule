<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Platform extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'api_key',
        'base_url',
        'settings',
    ];

    protected $casts = [
        'settings' => 'array',
    ];

    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    public function audienceEngagements()
    {
        return $this->hasMany(AudienceEngagement::class);
    }
}