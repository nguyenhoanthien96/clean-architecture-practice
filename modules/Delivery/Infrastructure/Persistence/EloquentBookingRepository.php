<?php

namespace Modules\Delivery\Infrastructure\Persistence;

use Modules\Delivery\Application\Ports\Out\BookingRepositoryInterface;
use Modules\Delivery\Domain\Booking;
use Modules\Delivery\Infrastructure\Persistence\BookingEloquentModel;

class EloquentBookingRepository implements BookingRepositoryInterface
{
    public function save(Booking $booking): void
    {
        // Dùng hàm updateOrCreate của Laravel cho tiện
        BookingEloquentModel::updateOrCreate(
            ['id' => $booking->getId()], // Điều kiện tìm
            [
                'sender' => $booking->getSender(),
                'receiver' => $booking->getReceiver(),
                'weight' => $booking->getWeight()->value(), // Nhớ lấy value từ VO
                'service_type' => $booking->getServiceType()->value, // Lấy value từ Enum
                'price' => $booking->getPrice(),
                'status' => $booking->getStatus()->name, // Lưu tên Enum
            ]
        );
    }
}