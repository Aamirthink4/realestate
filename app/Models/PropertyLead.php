<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyLead extends Model
{
    use HasFactory;

    protected $table = 'property_leads';

    protected $fillable = [
        'property_id',
        'name',
        'phone',
        'email',
        'otp_verified',
    ];

    protected $casts = [
        'otp_verified' => 'boolean',
    ];

    // Relationship (agar property table exist karti hai)
    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}