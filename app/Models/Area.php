<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    protected $fillable = ['state_id','city_id', 'area_name', 'status'];

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
