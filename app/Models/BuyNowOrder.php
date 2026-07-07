<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuyNowOrder extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'email',
        'phone',
        'address',
        'pincode',
        'status'
    ];

     public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
