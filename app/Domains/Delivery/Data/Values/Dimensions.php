<?php

namespace App\Domains\Delivery\Data\ValueObjects;

use InvalidArgumentException;

readonly class Dimensions
{
    public function __construct(
        public float $length, // cm
        public float $width,  // cm
        public float $height  // cm
    ) {
        if ($length <= 0 || $width <= 0 || $height <= 0) {
            throw new InvalidArgumentException("Kích thước phải > 0 nha Ní!");
        }
    }

    // --- LOGIC NGHIỆP VỤ CAO CẤP ---

    // Tính thể tích (Volume)
    public function getVolume(): float
    {
        return $this->length * $this->width * $this->height;
    }

    // TÍNH TRỌNG LƯỢNG QUY ĐỔI (Key Feature)
    // $divisor thường là 5000 (chuẩn quốc tế) hoặc 6000 (nội địa)
    public function toVolumetricWeight(int $divisor = 5000): Weight
    {
        $volumetricKg = ($this->length * $this->width * $this->height) / $divisor;

        // Trả về VO Weight đàng hoàng
        return Weight::fromKg($volumetricKg);
    }
}