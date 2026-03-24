<?php
namespace Modules\Delivery\Application\Ports\Out;

use Modules\Delivery\Domain\Booking;

interface BookingRepositoryInterface
{
    public function save(Booking $booking): void;
}