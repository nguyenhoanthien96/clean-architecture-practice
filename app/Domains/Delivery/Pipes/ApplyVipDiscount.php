<?php

namespace App\Domains\Delivery\Pipes;

use App\Domains\Delivery\Builders\ShipmentContext;
use Closure;

class ApplyVipDiscount
{
    public function handle(ShipmentContext $context, Closure $next)
    {
        // Lấy data từ Context (Đã được chuẩn bị sẵn)
        // KHÔNG CÓ QUERY DATABASE Ở ĐÂY
        $count = $context->customer_stats['booking_count'];

        // Logic nghiệp vụ: > 10 đơn thì giảm 50%
        if ($count > 10) {
            $context->carrier_fee = $context->carrier_fee * 0.5;

            // Note lại để biết sao được giảm (Optional)
            $context->notes = "VIP Discount applied (-50%)";
        }

        return $next($context);
    }
}