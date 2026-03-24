<?php

namespace Modules\Delivery\Tests\Unit\Domain\ValueObjects;

use InvalidArgumentException;
use Modules\Delivery\Domain\ValueObjects\BookingWeight;

test('tạo cân nặng hợp lệ thì ngon lành', function () {
    $weight = new BookingWeight(10.5);

    // Pest cú pháp đọc như tiếng Anh: Mong đợi giá trị là 10.5
    expect($weight->value())->toBe(10.5);
});

test('tạo cân nặng âm hoặc bằng 0 thì phải ăn chửi (Exception)', function () {
    // Kỹ thuật test Exception: Bọc trong closure fn()
    expect(fn() => new BookingWeight(-5))
        ->toThrow(InvalidArgumentException::class);

    expect(fn() => new BookingWeight(0))
        ->toThrow(InvalidArgumentException::class);
});