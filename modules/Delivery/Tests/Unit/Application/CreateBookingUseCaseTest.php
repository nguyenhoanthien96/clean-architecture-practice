<?php

namespace Modules\Delivery\Tests\Unit\Application;

use Modules\Delivery\Application\Ports\Out\BookingRepositoryInterface;
use Modules\Delivery\Application\UseCase\CreateBooking\CreateBookingCommand;
use Modules\Delivery\Application\UseCase\CreateBooking\CreateBookingUseCase;
use Modules\Delivery\Domain\Booking;
use Mockery;

test('tạo booking thành công thì phải gọi repo save', function () {
    // 1. THUÊ DIỄN VIÊN (MOCK)
    // Tạo một cái Mock object dựa trên Interface
    $mockRepo = Mockery::mock(BookingRepositoryInterface::class);

    // 2. SOẠN KỊCH BẢN (EXPECTATION)
    // "Tao mong đợi hàm save được gọi 1 lần. 
    // Và tham số truyền vào phải là class Booking."
    $mockRepo->shouldReceive('save')
        ->once()
        ->with(Mockery::type(Booking::class));

    // 3. CHẠY USE CASE
    $useCase = new CreateBookingUseCase($mockRepo); // Nhét diễn viên vào

    $command = new CreateBookingCommand(
        sender: 'Ní Hảo',
        receiver: 'Sư Phụ',
        weight: 10,
        serviceType: 'STANDARD'
    );

    $useCase->create($command);

    // Nếu chạy xong mà hàm save KHÔNG được gọi -> Test Fail.
    // Nếu được gọi đúng -> Test Pass.
    // (Pest tự động check cái Mockery expectation khi kết thúc test)
});