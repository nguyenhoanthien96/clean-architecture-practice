<?php

namespace Modules\Delivery\Application\UseCase\CreateBooking;

class CreateBookingCommand
{
    public function __construct(
        public readonly string $sender,
        public readonly string $receiver,
        public readonly float $weight,
        public readonly string $serviceType // Nhận string, tí nữa UseCase tự convert sang Enum
    ) {
    }
}