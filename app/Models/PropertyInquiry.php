<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PropertyInquiry extends Model
{
    protected $fillable = [
        'property_id',
        'seller_id',
        'user_type',
        'reason',
        'name',
        'email',
        'phone',
        'subject',
        'message'
    ];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}
