<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OwnerOtp extends Model
{
    use HasFactory;

    protected $table = 'owner_otps';

    protected $fillable = [
        'phone',
        'email',
        'otp',
        'purpose',
        'expires_at',
        'is_verified',
        'attempts',
    ];

    protected $casts = [
        'expires_at' => 'datetime',
        'is_verified' => 'boolean',
        'attempts' => 'integer',
    ];
}