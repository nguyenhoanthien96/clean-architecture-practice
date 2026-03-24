<?php

namespace App\Domains\Delivery\Carriers;

use App\Domains\Delivery\Contracts\CarrierInterface;
use App\Domains\Delivery\Builders\ShipmentContext;

class InternalCarrier implements CarrierInterface
{
    public function calculateFee(ShipmentContext $context): float
    {
        // Đồng giá 30k cho nội thành
        return 30000;
    }

    public function book(ShipmentContext $context): array
    {
        return ['provider' => 'Internal', 'tracking_code' => 'INTERNAL_' . uniqid()];
    }
}