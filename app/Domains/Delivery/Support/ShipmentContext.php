<?php

namespace App\Domains\Delivery\Support;

use App\Domains\Delivery\Data\ValueObjects\Weight;
use App\Domains\Delivery\Data\ValueObjects\Dimensions;
use App\Domains\Delivery\Data\ValueObjects\Money; // Giả sử Ní đã làm VO Money
use Illuminate\Contracts\Support\Arrayable; // Interface chuẩn của Laravel

class ShipmentContext implements Arrayable
{
    // --- KHAI BÁO TƯỜNG MINH (EXPLICIT PROPERTIES) ---
    // Public để các Pipe truy cập nhanh, không cần getter/setter rườm rà (DTO Style)

    public ?string $from = null;
    public ?string $to = null;

    public ?Weight $weight = null;       // VO xịn
    public ?Dimensions $dimensions = null; // VO xịn

    public array $items = [];
    public bool $insurance = false;
    public float $cod = 0; // Hoặc dùng VO Money
    public bool $is_fragile = false;

    public string $preferred_carrier = 'BEST_PRICE';
    public ?string $selected_carrier = null;
    public float $carrier_fee = 0;

    public array $customer_stats = [];

    // --- FACTORY ---
    public static function make(): self
    {
        return new self();
    }

    // --- FLUENT SETTERS (BUILDER PATTERN) ---
    // Ní thắc mắc: "Public rồi cần Setter chi?"
    // Trả lời: Để Ní CHUỖI HÓA (Chain) được -> ->from()->to()->weight()
    // Nếu không có setter trả về $this, Ní phải viết $ctx->from=...; $ctx->to=...; (Rất chán)

    public function from(string $address): self
    {
        $this->from = $address;
        return $this;
    }

    public function to(string $address): self
    {
        $this->to = $address;
        return $this;
    }

    // Setter thông minh: Nhận vào số thô, tự convert sang VO Weight
    public function weight(float $kg): self
    {
        $this->weight = Weight::fromKg($kg);
        return $this;
    }

    // Setter thông minh: Tự tạo Dimensions
    public function dimensions(float $l, float $w, float $h): self
    {
        $this->dimensions = new Dimensions($l, $w, $h);
        return $this;
    }

    // Các hàm khác tương tự...
    public function withInsurance(): self
    {
        $this->insurance = true;
        return $this;
    }

    // --- HELPER ---

    // Hàm này quan trọng để convert Object thành Mảng khi cần (ví dụ Log, Debug)
    public function toArray(): array
    {
        return [
            'from' => $this->from,
            'to' => $this->to,
            // Convert VO về primitive data khi xuất ra mảng
            'weight' => $this->weight?->toKg(),
            'dimensions' => $this->dimensions ? [
                'l' => $this->dimensions->length,
                'w' => $this->dimensions->width,
                'h' => $this->dimensions->height
            ] : null,
            // ... map hết các field còn lại
            'carrier_fee' => $this->carrier_fee,
        ];
    }
}