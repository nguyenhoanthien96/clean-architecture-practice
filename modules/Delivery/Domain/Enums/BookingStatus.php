<?php

namespace Modules\Delivery\Domain\Enums;

enum BookingStatus
{
    case PENDING;
    case CONFIRMED;
    case CANCELLED;
    case SHIPPED;
}