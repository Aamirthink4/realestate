<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SocialSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'facebook',
        'facebook_status',
        'instagram',
        'instagram_status',
        'twitter',
        'twitter_status',
        'youtube',
        'youtube_status',
    ];

    protected $casts = [
        'facebook_status' => 'boolean',
        'instagram_status' => 'boolean',
        'twitter_status' => 'boolean',
        'youtube_status' => 'boolean',
    ];
}
