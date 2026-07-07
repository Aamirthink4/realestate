<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'email',
        'phone',
        'whatsapp',
        'support_email',
        'enquiry_email',
        'address',
        'description',
        'google_map',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];
}