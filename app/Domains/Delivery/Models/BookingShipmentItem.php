<?php

namespace App\Domains\Delivery\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Delivery\Data\Casts\DimensionsCast;

class BookingShipmentItem extends Model
{
    protected $casts = [
        'dimensions' => DimensionsCast::class, // <--- Magic here
        // 'weight' => WeightCast::class (Ní tự làm cái này nha, tương tự)
    ];
}