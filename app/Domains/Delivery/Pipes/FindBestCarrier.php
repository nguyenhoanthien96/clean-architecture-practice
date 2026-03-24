<?php

namespace App\Domains\Delivery\Pipes;

use App\Domains\Delivery\Builders\ShipmentContext;
use App\Domains\Delivery\Managers\CarrierManager;
use Closure;
use App\Domains\Delivery\Enums\CarrierProvider;

class FindBestCarrier
{
    // 1. Inject Manager vào Pipe (Laravel tự lo việc này)
    public function __construct(protected CarrierManager $manager)
    {
    }

    public function handle(ShipmentContext $context, Closure $next)
    {
        // Lấy chiến thuật khách chọn (VD: 'BEST_PRICE', 'FASTEST' hoặc 'ghn')
        $strategy = $context->preferred_carrier;

        // 1. Kiểm tra nếu khách chọn đích danh Hãng
        // Dùng tryFrom để check xem string có nằm trong Enum không
        $provider = CarrierProvider::tryFrom($strategy);

        if ($provider) {
            $context->selected_carrier = $provider->value;
            $context->carrier_fee = $this->manager->driver($provider->value)->calculateFee($context);
            return $next($context);
        }

        // --- KHU VỰC XỬ LÝ LOGIC THÔNG MINH ---

        // Danh sách các ứng viên có thể tham gia đấu thầu
        if ($strategy === 'BEST_PRICE') {
            // Tìm thằng rẻ nhất
            $bestCarrier = null;
            $minFee = PHP_INT_MAX;

            // Lấy danh sách từ Enum -> Code không bao giờ sợ thiếu sót
            foreach (CarrierProvider::cases() as $provider) {
                $driverName = $provider->value;

                $driver = $this->manager->driver($driverName);
                $fee = $driver->calculateFee($context);

                if ($fee < $minFee) {
                    $minFee = $fee;
                    $bestCarrier = $driverName;
                }
            }

            // Chốt đơn thằng rẻ nhất
            $context->selected_carrier = $bestCarrier;
            $context->carrier_fee = $minFee; // Lưu phí luôn đỡ phải tính lại
        } elseif ($strategy === 'FASTEST') {
            // Logic giả định: Grab luôn nhanh nhất
            $context->selected_carrier = CarrierProvider::GRAB->value;
            $context->carrier_fee = $this->manager->driver(CarrierProvider::GRAB->value)->calculateFee($context);
        }

        return $next($context);
    }
}