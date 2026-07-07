<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NearbyPlace extends Model
{
    use HasFactory;
    protected $table = 'nearby_places';
    protected $fillable = ['property_id', 'place_name','place_type'];

    public function property()
    {
        return $this->belongsTo(Property::class);
    }
}

?>