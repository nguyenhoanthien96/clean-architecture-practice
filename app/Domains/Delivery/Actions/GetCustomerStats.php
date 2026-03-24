<?php

namespace App\Domains\Delivery\Actions;

use App\Domains\Delivery\Models\BookingShipment;

class GetCustomerStats
{
    // Hàm execute (hoặc handle) là chuẩn chung của Action
    public function execute(string $phoneNumber): array
    {
        // 1. Logic query gói gọn ở đây (Controller không cần biết Ní query bảng nào)
        $count = BookingShipment::ofSender($phoneNumber)->completed()->count();

        // 2. Trả về định dạng dữ liệu mà Context cần
        return [
            'booking_count' => $count,
            'is_vip' => $count > 10, // Có thể tính luôn logic VIP ở đây nếu muốn
        ];
    }
}