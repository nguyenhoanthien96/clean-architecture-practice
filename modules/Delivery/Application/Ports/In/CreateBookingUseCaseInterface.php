<?php
namespace Modules\Delivery\Application\Ports\In;

use Modules\Delivery\Application\UseCase\CreateBooking\CreateBookingCommand;

interface CreateBookingUseCaseInterface
{
    // "Create" ở đây hàm ý là Business Process (Quy trình tạo mới).
    public function create(CreateBookingCommand $command): void;
}