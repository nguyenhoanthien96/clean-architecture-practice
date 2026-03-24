<?php
namespace Modules\Delivery\Application\UseCase\CreateBooking;

use Exception;
use Modules\Delivery\Application\Ports\In\CreateBookingUseCaseInterface;
use Modules\Delivery\Application\Ports\Out\BookingRepositoryInterface;
use Modules\Delivery\Domain\Booking;
use Modules\Delivery\Domain\Enums\ServiceType;
use Modules\Delivery\Domain\Enums\BookingStatus;
use Modules\Delivery\Domain\ValueObjects\BookingWeight;

class CreateBookingUseCase implements CreateBookingUseCaseInterface
{
    // Dependency Injection: Tiêm cái Interface vào, không tiêm class cụ thể!
    public function __construct(
        private BookingRepositoryInterface $repository
    ) {
    }

    public function create(CreateBookingCommand $command): void
    {
        // 1. Generate ID (Nên dùng UUID lib, ở đây giả lập)
        $bookingId = uniqid('booking_');

        // 2. Convert Data: String -> Enum
        // Nếu string tào lao -> tryFrom trả về null -> Báo lỗi
        $serviceType = ServiceType::tryFrom($command->serviceType);
        if (!$serviceType) {
            throw new Exception("Loại dịch vụ tào lao: " . $command->serviceType);
        }

        // Nếu weight < 0, nó nổ Exception ngay tại dòng này. Chưa cần đụng tới Booking.
        $weightVO = new BookingWeight($command->weight);

        // 3. Khởi tạo Domain Entity
        // Logic validation 15kg/50kg sẽ chạy ngay trong Constructor này
        $booking = new Booking(
            $bookingId,
            $command->sender,
            $command->receiver,
            $weightVO,
            $serviceType
        );

        // 4. Thực thi hành vi nghiệp vụ (Domain Behavior)
        $booking->calculatePrice();

        // 5. Lưu kho (Persistence)
        $this->repository->save($booking);

        // Done! Không return gì cả (hoặc return ID nếu muốn)
    }
}