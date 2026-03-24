<?php

namespace App\Domains\Delivery\Carriers;

use App\Domains\Delivery\Contracts\CarrierInterface;
use App\Domains\Delivery\Builders\ShipmentContext;

class GhnCarrier implements CarrierInterface
{
    // public function calculateFee(ShipmentContext $context): float
    // {
    //     // Logic giả định: 10k/kg
    //     // Ní thấy cái __get magic method phát huy tác dụng chưa? 
    //     // Viết $context->items sướng tay không?

    //     $totalWeight = collect($context->items)->sum('weight');
    //     return $totalWeight * 10000;
    // }

    public function calculateFee(ShipmentContext $context): float
    {
        // 1. Lấy cân nặng thực tế (VO)
        $chargeableWeight = $context->weight;

        // 2. Nếu có kích thước -> So sánh với trọng lượng quy đổi
        if ($context->dimensions) {
            // GHN dùng công thức chia 5000
            $volumetric = $context->dimensions->toVolumetricWeight(5000);

            // Logic so sánh nằm gọn trong VO, cực dễ đọc
            if ($volumetric->greaterThan($chargeableWeight)) {
                $chargeableWeight = $volumetric;
            }
        }

        // 3. Tính tiền: 10k mỗi kg
        // Không sợ sai đơn vị vì hàm toKg() đã lo hết
        return $chargeableWeight->toKg() * 10000;
    }

    public function book(ShipmentContext $context): array
    {
        return ['provider' => 'GHN', 'tracking_code' => 'GHN_' . uniqid()];
    }
}