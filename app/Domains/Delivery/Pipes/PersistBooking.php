<?php

namespace App\Domains\Delivery\Pipes;

use App\Domains\Delivery\Builders\ShipmentContext;
use App\Domains\Delivery\Managers\CarrierManager;
use Closure;
use App\Domains\Delivery\Models\BookingShipment;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class PersistBooking
{
    // 1. Inject Manager vào Pipe (Laravel tự lo việc này)
    public function __construct(protected CarrierManager $manager)
    {
    }

    public function handle(ShipmentContext $context, Closure $next)
    {
        // --- PHASE 1: CHUẨN BỊ NGUYÊN LIỆU (OUTSIDE TRANSACTION) ---
        // Đoạn này chạy thuần PHP. Nếu lỗi ở đây, chưa tốn giọt connection nào.

        $bookingData = [
            'booking_code' => 'SHIP_' . strtoupper(Str::random(10)),
            'sender_address' => $context->from,
            'receiver_address' => $context->to,
            'carrier' => $context->selected_carrier,
            'carrier_fee' => $context->carrier_fee,
            'cod_amount' => $context->cod,
            'has_insurance' => $context->insurance,
            'is_fragile' => $context->is_fragile ?? false,
            'total_price' => $context->carrier_fee + ($context->insurance ? 5000 : 0),
            'status' => 'PENDING',
        ];

        // Chuẩn bị luôn data cho bảng con
        // (Nếu logic mapping items phức tạp thì làm ở đây luôn)
        $itemsData = $context->items;

        // --- PHASE 2: GHI VÀO SỔ (INSIDE TRANSACTION) ---
        // Chỉ mở transaction khi mọi thứ đã sẵn sàng.
        // "Vào nhanh, Ra lẹ" -> Connection Pool thở phào nhẹ nhõm.

        return DB::transaction(function () use ($bookingData, $itemsData, $next) {
            // 1. Lưu Cha
            $booking = BookingShipment::create($bookingData);
            // 2. Lưu Con
            $booking->items()->createMany($itemsData);

            // 3. Xong phim
            return $next($booking->load('items'));
        });
    }
}