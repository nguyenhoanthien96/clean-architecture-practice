<?php

namespace Modules\Delivery\Infrastructure\Laravel;

use Illuminate\Support\ServiceProvider;
use Modules\Delivery\Application\Ports\Out\BookingRepositoryInterface;
use Modules\Delivery\Infrastructure\Persistence\EloquentBookingRepository;

class DeliveryServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Đây là câu thần chú nè Ní!
        // "Ê Laravel, tao có mấy cái migration nằm ở thư mục này nè, load giùm tao!"
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
    }

    public function register(): void
    {
        // Chỗ này để đăng ký Binding Interface -> Implementation sau này
        // Tí nữa mình sẽ đăng ký cái Repository ở đây luôn cho xịn.
        // Câu thần chú thứ 2:
        // "Ê Laravel, hễ ai hỏi xin cái Interface 'BookingRepositoryInterface'..."
        // "...thì mày đưa cho nó cái 'EloquentBookingRepository' nha!"
        $this->app->bind(
            BookingRepositoryInterface::class,
            EloquentBookingRepository::class
        );
    }
}