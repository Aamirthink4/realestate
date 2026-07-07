<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
        protected $fillable = [
              'user_id','company_name','gst_number','pan_number',
        'address','city','state','pincode','status'
        ];

        public function user()
    {
        return $this->belongsTo(User::class);
    }
}
