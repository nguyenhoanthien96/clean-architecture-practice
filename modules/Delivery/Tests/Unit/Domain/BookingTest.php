<?php

namespace Modules\Delivery\Tests\Unit\Domain;

use Modules\Delivery\Domain\Booking;
use Modules\Delivery\Domain\Enums\ServiceType;
use Modules\Delivery\Domain\ValueObjects\BookingWeight;
use Exception;

test('tạo booking STANDARD quá 50kg là toang', function () {
    // Giả lập cân nặng 51kg
    $heavyWeight = new BookingWeight(51);

    expect(fn() => Booking::create(
        'Sender',
        'Receiver',
        $heavyWeight,
        ServiceType::STANDARD
    ))->toThrow(Exception::class, 'Hàng thường tối đa 50kg thôi!');
});

test('tạo booking EXPRESS quá 15kg là toang', function () {
    $heavyWeight = new BookingWeight(16);

    expect(fn() => Booking::create(
        'Sender',
        'Receiver',
        $heavyWeight,
        ServiceType::EXPRESS
    ))->toThrow(Exception::class, 'Hàng Express tối đa 15kg thôi cha nội!');
});

test('tính tiền dịch vụ STANDARD đúng công thức', function () {
    // 10kg * 10,000 = 100,000
    $booking = Booking::create(
        'A',
        'B',
        new BookingWeight(10),
        ServiceType::STANDARD
    );

    $booking->calculatePrice();

    expect($booking->getPrice())->toBe(100000.0);
});

test('tính tiền dịch vụ EXPRESS đúng công thức', function () {
    // 10kg * 20,000 + 15,000 = 215,000
    $booking = Booking::create(
        'A',
        'B',
        new BookingWeight(10),
        ServiceType::EXPRESS
    );

    $booking->calculatePrice();

    expect($booking->getPrice())->toBe(215000.0);
});