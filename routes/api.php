<?php

use Illuminate\Support\Facades\Route;
use Modules\Delivery\Application\UseCase\CreateBooking\CreateBookingCommand;
use Modules\Delivery\Application\UseCase\CreateBooking\CreateBookingUseCase;
use Modules\Delivery\Infrastructure\Persistence\EloquentBookingRepository;
use App\Domains\Delivery\Http\Controllers\LogisticsController;

Route::get('/test-booking', function (CreateBookingUseCase $useCase) {
    try {
        // 1. Giả lập dữ liệu từ Request (Controller làm việc này)
        // Thử sửa weight thành 60 xem nó có chửi ko nha :))
        $cmd = new CreateBookingCommand(
            sender: "Ní Hảo",
            receiver: "Sư Phụ",
            weight: 14,
            serviceType: "EXPRESS"
        );

        // 3. Bùm! Chạy UseCase
        $useCase->create($cmd);

        return response()->json([
            'message' => 'Ngon lành cành đào! Check database đi Ní!',
            'data' => \Modules\Delivery\Infrastructure\Persistence\BookingEloquentModel::all()
        ]);

    } catch (\Exception $e) {
        // Nếu vi phạm luật (vd: > 15kg), nó sẽ nhảy vào đây
        return response()->json([
            'error' => 'Toang rồi ông giáo ạ!',
            'message' => $e->getMessage()
        ], 400);
    }
});

Route::get('/booking-shipment', [LogisticsController::class, 'book']);