<?php

namespace App\Domains\Delivery\Carriers;

use App\Domains\Delivery\Contracts\CarrierInterface;
use App\Domains\Delivery\Builders\ShipmentContext;

class GrabCarrier implements CarrierInterface
{
    public function calculateFee(ShipmentContext $context): float
    {
        // Logic giả định: 20k/kg + 15k phí mở cửa
        $totalWeight = collect($context->items)->sum('weight');
        return $totalWeight * 20000 + 15000;
    }

    public function book(ShipmentContext $context): array
    {
        return ['provider' => 'Grab', 'tracking_code' => 'GRAB_' . uniqid()];
    }
}