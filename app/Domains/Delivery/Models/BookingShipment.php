<?php

namespace App\Domains\Delivery\Models;

use Illuminate\Database\Eloquent\Model;

class BookingShipment extends Model
{
    // Mở cửa cho phép ghi hàng loạt
    protected $guarded = ['id'];

    // QUAN TRỌNG: Tự động ép kiểu JSON cho items
    protected $casts = [
        'items' => 'array',
        'insurance' => 'boolean',
        'is_fragile' => 'boolean',
    ];

    public function items()
    {
        return $this->hasMany(BookingShipmentItem::class);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'COMPLETED');
    }

    public function scopeOfSender($query, $phone)
    {
        return $query->where('sender_phone', $phone);
    }
}