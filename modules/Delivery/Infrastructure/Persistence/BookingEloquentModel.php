<?php

namespace Modules\Delivery\Infrastructure\Persistence;

use Illuminate\Database\Eloquent\Model;

class BookingEloquentModel extends Model
{
    protected $table = 'bookings';

    // 2. Vì mình dùng UUID (string) làm ID, không phải số tự tăng
    // nên phải báo cho Laravel biết để nó đừng có tự cast sang int
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'sender',
        'receiver',
        'weight',
        'service_type',
        'status',
        'price',
    ];
}