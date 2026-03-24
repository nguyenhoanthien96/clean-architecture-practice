<?php

namespace Modules\Delivery\Domain\ValueObjects;

use InvalidArgumentException;

// Value Object không cần ID. Nó chỉ chứa dữ liệu và logic validate chính nó.
class BookingWeight
{
    private float $value;

    public function __construct(float $value)
    {
        // 1. Tự bảo vệ chính mình (Self-Validation)
        if ($value <= 0) {
            throw new InvalidArgumentException("Cân nặng phải lớn hơn 0kg. Ông tính gửi không khí hả?");
        }

        $this->value = $value;
    }

    // 2. Getter lấy giá trị ra
    public function value(): float
    {
        return $this->value;
    }

    // 3. Logic so sánh (Equality): So sánh giá trị, không so sánh vùng nhớ
    public function equals(BookingWeight $other): bool
    {
        return $this->value === $other->value();
    }

    // 4. Logic nghiệp vụ nhỏ nằm gọn ở đây (Ví dụ đổi ra Gram)
    public function toGrams(): float
    {
        return $this->value * 1000;
    }

    // toString để tiện debug
    public function __toString(): string
    {
        return (string) $this->value;
    }
}