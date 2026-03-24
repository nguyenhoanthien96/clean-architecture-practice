<?php

namespace Modules\Delivery\Tests\Feature\Infrastructure;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Delivery\Domain\Booking;
use Modules\Delivery\Domain\Enums\BookingStatus;
use Modules\Delivery\Domain\Enums\ServiceType;
use Modules\Delivery\Domain\ValueObjects\BookingWeight;
use Modules\Delivery\Infrastructure\Persistence\BookingEloquentModel;
use Modules\Delivery\Infrastructure\Persistence\EloquentBookingRepository;
use Tests\TestCase; // Nhớ extend TestCase của Laravel để dùng được DB

class EloquentBookingRepositoryTest extends TestCase
{
    use RefreshDatabase; // <--- Thần chú dọn dẹp DB

    public function test_save_booking_to_database_successfully()
    {
        // 1. CHUẨN BỊ (ARRANGE)
        // Tạo một Entity Booking "xịn" (Domain Object)
        $booking = new Booking(
            id: 'booking_123', // ID tự bịa
            sender: 'Ní Hảo',
            receiver: 'Sư Phụ',
            weight: new BookingWeight(10),
            serviceType: ServiceType::STANDARD
        );
        $booking->calculatePrice(); // Tính tiền luôn cho đủ data

        // Khởi tạo Repo thật (Không Mock nữa nha!)
        $repo = new EloquentBookingRepository();

        // 2. HÀNH ĐỘNG (ACT)
        // Lưu xuống DB thật (SQLite/MySQL test)
        $repo->save($booking);

        // 3. KIỂM TRA (ASSERT)
        // Kiểm tra xem trong bảng 'bookings' đã có dữ liệu chưa
        $this->assertDatabaseHas('bookings', [
            'id' => 'booking_123',
            'sender' => 'Ní Hảo',
            'weight' => 10,
            'service_type' => 'STANDARD', // Check xem Enum có convert sang string đúng ko
            'price' => 100000,
            'status' => 'PENDING'
        ]);

        // Kỹ hơn nữa: Lấy model ra check
        $model = BookingEloquentModel::find('booking_123');
        expect($model)->not->toBeNull();
        expect($model->receiver)->toBe('Sư Phụ');
    }
}