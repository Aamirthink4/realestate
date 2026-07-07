<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'sub_title',
        'description',
        'background_image',
        'image',
        'order',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}

