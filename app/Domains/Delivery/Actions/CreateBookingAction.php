<?php

namespace App\Domains\Delivery\Actions;

use App\Domains\Delivery\Models\BookingShipment;
use App\Domains\Delivery\Builders\ShipmentContext;
use App\Domains\Delivery\Pipes\FindBestCarrier;
use App\Domains\Delivery\Pipes\ApplyVipDiscount; // Giả sử đã có pipe này
use App\Domains\Delivery\Pipes\PersistBooking;
use Illuminate\Support\Facades\Pipeline;
use Illuminate\Support\Facades\DB;

class CreateBookingAction
{
    // Inject Action con (GetCustomerStats) vào Action cha
    public function __construct(
        protected GetCustomerStats $getStats
    ) {
    }

    /**
     * Hàm execute nhận vào Dữ liệu thô (array hoặc DTO)
     * Chứ KHÔNG nhận Request (để Action này không bị dính chặt vào HTTP)
     */
    public function execute(array $data): BookingShipment
    {
        // 1. PHA ĐỌC: Gọi Action con để lấy thống kê
        // (Logic đọc DB nằm gói gọn trong GetCustomerStats)
        $stats = $this->getStats->execute($data['sender_phone']);

        // 2. PHA BUILD: Dùng Builder để tạo Context
        $context = ShipmentContext::make()
            ->from($data['from'])
            ->to($data['to'])
            ->item($data['item_name'], $data['weight'], $data['item_value'])
            ->preferredCarrier($data['preferred_carrier'])
            ->withCustomerStats($stats['booking_count']); // Bơm stats vào

        // Map thêm các field optional
        if ($data['insurance'] ?? false)
            $context->withInsurance();
        if ($data['cod'] ?? 0)
            $context->cod($data['cod']);
        if ($data['is_fragile'] ?? false)
            $context->isFragile();


        // 3. PHA XỬ LÝ: Chạy Pipeline
        // (Ní có thể bọc DB::transaction ở đây nếu muốn transaction bao trùm cả logic pipeline)
        return Pipeline::send($context)
            ->through([
                FindBestCarrier::class,
                    // ApplyVipDiscount::class, // Pipe logic giảm giá nếu có
                PersistBooking::class,
            ])
            ->thenReturn();
    }
}