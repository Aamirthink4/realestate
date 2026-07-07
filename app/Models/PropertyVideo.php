<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyVideo extends Model
{
    protected $fillable = [
        'property_id',
        'type',
        'video_url',
        'thumbnail'
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
