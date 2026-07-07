<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $table = 'plans';

    protected $fillable = [
        'name',
        'property_limit',
        'price',
        'duration_days',
    ];

    public function userPlans()
    {
        return $this->hasMany(UserPlan::class);
    }
}
