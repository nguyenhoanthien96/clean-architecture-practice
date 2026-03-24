<?php

namespace App\Domains\Delivery\Enums;

enum CarrierProvider: string
{
    case GHN = 'ghn';
    case GRAB = 'grab';
    case INTERNAL = 'internal';

    // Hàm helper để lấy tất cả giá trị ra mảng ['ghn', 'grab', 'internal']
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}