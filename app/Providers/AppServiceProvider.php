<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Domains\Delivery\Managers\CarrierManager;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Đăng ký dạng Singleton (Chỉ khởi tạo 1 lần dùng cho toàn request)
        $this->app->singleton(CarrierManager::class, function ($app) {
            return new CarrierManager($app);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
