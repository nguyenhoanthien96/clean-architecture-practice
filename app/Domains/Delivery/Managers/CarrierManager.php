<?php

namespace App\Domains\Delivery\Managers;

use Illuminate\Support\Manager;
use App\Domains\Delivery\Carriers\GhnCarrier;
use App\Domains\Delivery\Carriers\GrabCarrier;
use App\Domains\Delivery\Carriers\InternalCarrier;

class CarrierManager extends Manager
{
    // Hàm này bắt buộc phải có: Mặc định xài thằng nào?
    public function getDefaultDriver()
    {
        return 'internal';
    }

    // --- KHU VỰC ĐĂNG KÝ DRIVER ---
    // Laravel dùng quy tắc naming: create[TênDriver]Driver

    public function createGhnDriver()
    {
        return new GhnCarrier();
    }

    public function createGrabDriver()
    {
        return new GrabCarrier();
    }

    public function createInternalDriver()
    {
        return new InternalCarrier();
    }
}