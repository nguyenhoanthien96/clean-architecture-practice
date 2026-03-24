<?php

namespace App\Domains\Delivery\Data\ValueObjects;

use InvalidArgumentException;

// Dùng readonly của PHP 8.2 cho nó bất biến (Immutable)
readonly class Weight
{
    // Luôn lưu trữ dưới dạng đơn vị chuẩn (ví dụ: Gram) để dễ tính toán
    public function __construct(public int $grams)
    {
        if ($grams < 0) {
            throw new InvalidArgumentException("Cân nặng sao âm được cha nội!");
        }
    }

    // Factory Method: Tạo từ KG (cho dễ dùng)
    public static function fromKg(float $kg): self
    {
        return new self((int) ($kg * 1000));
    }

    // Factory Method: Tạo từ Gram
    public static function fromGrams(int $grams): self
    {
        return new self($grams);
    }

    // --- LOGIC NGHIỆP VỤ NẰM Ở ĐÂY ---

    public function toKg(): float
    {
        return $this->grams / 1000;
    }

    // Cộng cân nặng (Trả về object mới)
    public function add(Weight $other): self
    {
        return new self($this->grams + $other->grams);
    }

    // So sánh lớn hơn
    public function greaterThan(Weight $other): bool
    {
        return $this->grams > $other->grams;
    }

    // Hiển thị format đẹp
    public function __toString(): string
    {
        return $this->toKg() . ' kg';
    }
}