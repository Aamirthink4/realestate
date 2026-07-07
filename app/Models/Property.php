<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Property extends Model
{
    // Agar table ka naam "properties" hi hai to ye optional hai
    protected $table = 'properties';

    // Mass assignable fields
    protected $fillable = [
        'user_id',
        'plan_id',
        'state_id',
        'city_id',
        'area_id',
        'zip_code',
        'title',
        'slug',
        'property_purpose',
        'property_type',
        'description',
        'price',
        'price_type',
        'area_size',
        'area_unit',
        'address',
        'images',
        'kitchens',
        'bedrooms',
        'bathrooms',
        'balconies',
        'floors',
        'parking',
        'lift',
        'facing',
        'ownership_type',
        'property_age',

        'office_type',
        'commercial_parking',
        'plot_type',
        'water_available',
        'electricity_available',

        'seller_city',
        'seller_locality',
        'seller_sub_locality',
        'availability',
        'seller_amenities',
        'video',
        'created_by_type',
        'is_featured',
        'property_status',
        'status',

        'available_for',
        'available_from',
        'lease_duration',
        'security_deposit',
        'furnishing',
        'commission_amount'
    ];

    // Attribute casting
    protected $casts = [
        'images'      => 'array',
        'seller_amenities'   => 'array',
        'price'       => 'float',
        'area_size'   => 'float',
        'kitchens'    => 'integer',
        'bedrooms'    => 'integer',
        'bathrooms'   => 'integer',
        'balconies'   => 'integer',
        'floors'      => 'integer',
        'parking'     => 'integer',
        'is_featured' => 'boolean',
    ];

     public function getFirstImageAttribute()
{
    return $this->images[0] ?? 'default.jpg';
}

    public function shouldShowRooms(): bool
    {
        return !in_array($this->property_type, ['plot', 'commercial']);
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function state()
    {
        return $this->belongsTo(State::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function inquiries()
    {
        return $this->hasMany(PropertyInquiry::class);
    }

    public function amenities()
    {
        return $this->belongsToMany(Amenity::class, 'amenity_property');
    }

    public function images()
    {
        return $this->hasMany(PropertyImage::class);
    }

    public function videos()
    {
        return $this->hasMany(PropertyVideo::class);
    }

    public function latestVideo()
    {
        return $this->hasOne(PropertyVideo::class)->latest();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function nearbyPlaces()
    {
        return $this->hasMany(NearbyPlace::class);
    }



    // public function videos()
    // {
    //     return $this->hasMany(PropertyVideo::class);
    // }
}
