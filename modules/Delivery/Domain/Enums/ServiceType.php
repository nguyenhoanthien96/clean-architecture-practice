<?php
namespace Modules\Delivery\Domain\Enums;

// Thêm cái ": string" vào đây thì nó mới đẻ ra hàm tryFrom
enum ServiceType: string
{
    case STANDARD = 'STANDARD'; // Phải gán giá trị cụ thể
    case EXPRESS = 'EXPRESS';
}