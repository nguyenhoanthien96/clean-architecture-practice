<?php

namespace Modules\Delivery\Domain;

use Modules\Delivery\Domain\ValueObjects\BookingWeight;
use Modules\Delivery\Domain\Enums\ServiceType;
use Modules\Delivery\Domain\Enums\BookingStatus;
use Exception;

class Booking
{
    private string $id;
    private string $sender;
    private string $receiver;
    private BookingWeight $weight;
    private ServiceType $serviceType;
    private BookingStatus $status;
    private float $price = 0.0;

    // Constructor nhận vào: id, sender, receiver, weight, serviceType.
    // Mặc định status là PENDING.
    // Constructor phải check ngay Luật 1 (Weight limit). Nếu sai -> Exception.
    public function __construct(string $id, string $sender, string $receiver, BookingWeight $weight, ServiceType $serviceType)
    {
        $this->id = $id;
        $this->sender = $sender;
        $this->receiver = $receiver;
        $this->weight = $weight;
        $this->serviceType = $serviceType;
        $this->status = BookingStatus::PENDING;
        $this->ensureWeightIsValidForService();
    }

    private function ensureWeightIsValidForService(): void
    {
        $weight = $this->weight->value();
        if ($this->serviceType === ServiceType::EXPRESS && $weight > 15) {
            throw new Exception("Hàng Express tối đa 15kg thôi cha nội!");
        }
        if ($this->serviceType === ServiceType::STANDARD && $weight > 50) {
            throw new Exception("Hàng thường tối đa 50kg thôi!");
        }
    }

    public static function create(string $sender, string $receiver, BookingWeight $weight, ServiceType $serviceType): self
    {
        $bookingId = uniqid('booking_');
        return new self($bookingId, $sender, $receiver, $weight, $serviceType);
    }

    public function calculatePrice(): void
    {
        // Tính toán xong gán vào property
        if ($this->serviceType === ServiceType::EXPRESS) {
            $this->price = $this->weight->value() * 20000 + 15000;
        } else {
            $this->price = $this->weight->value() * 10000;
        }
    }

    /**
     * Khi mới tạo, đơn hàng luôn ở trạng thái: PENDING.
     *
     * Chỉ được phép chuyển sang CONFIRMED khi đơn hàng đã có giá tiền hợp lệ (> 0).
     *
     * Chỉ được phép hủy (CANCELLED) khi đơn hàng CHƯA đi giao (SHIPPED). Một khi đã SHIPPED, cấm hủy!
     */
    public function cancel(): void
    {
        if ($this->status === BookingStatus::SHIPPED) {
            throw new Exception("Không thể hủy đơn hàng đã đi giao");
        }

        $this->status = BookingStatus::CANCELLED;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getSender(): string
    {
        return $this->sender;
    }

    public function getReceiver(): string
    {
        return $this->receiver;
    }

    public function getWeight(): BookingWeight
    {
        return $this->weight;
    }

    public function getServiceType(): ServiceType
    {
        return $this->serviceType;
    }

    public function getStatus(): BookingStatus
    {
        return $this->status;
    }
}