<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerOrder extends Model
{
    protected $fillable = [
        'customer_id',
        'customer_address_id',
        'order_number',
        'subtotal',
        'total',
        'status',
    ];

    // public function items()
    // {
    //     return $this->hasMany(
    //         CustomerOrderItem::class,
    //         'customer_order_id',
    //         'id'
    //     );
    // }
        public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function address()
    {
        return $this->belongsTo(CustomerAddress::class, 'customer_address_id');
    }

    public function items()
    {
        return $this->hasMany(CustomerOrderItem::class);
    }
}
