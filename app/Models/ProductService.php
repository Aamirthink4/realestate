<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ProductService extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'home_description',
        'description',
        'banner_image',
        'image_one',
        'image_two',
        'image_three',
        'status',
    ];

    protected static function booted()
    {
        static::creating(function ($service) {
            $service->slug = Str::slug($service->title);
        });

        static::updating(function ($service) {
            $service->slug = Str::slug($service->title);
        });
    }

    protected $casts = [
        'status' => 'boolean',
    ];
}