<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserSubscription extends Model
{
    protected $table = 'user_subscriptions';

    protected $fillable = [
        'email',
        'phone',
        'subscription_plan_id',
        'used_inquiries',
        'starts_at',
        'expires_at',
        'is_active'
    ];
}
