<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'short_description',
        'description',
        'product_service_id',
        'price',
        'discount',
        'quantity',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }

    public function productfirstImage()
    {
        return $this->hasOne(ProductImage::class)->oldestOfMany();
    }


    public function productService()
    {
        return $this->belongsTo(ProductService::class);
    }
}