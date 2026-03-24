<?php

namespace App\Domains\Delivery\Contracts;

use App\Domains\Delivery\Builders\ShipmentContext; // Nhớ use cái Context xịn xò nãy mình làm

interface CarrierInterface
{
    // Hãng nào cũng phải biết tính tiền dựa trên cái Context
    public function calculateFee(ShipmentContext $context): float;

    // Hãng nào cũng phải biết book đơn
    // Trả về array chứa thông tin tracking, hoặc booking_code
    public function book(ShipmentContext $context): array;
}