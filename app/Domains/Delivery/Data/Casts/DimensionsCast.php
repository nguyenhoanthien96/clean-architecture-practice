<?php

namespace App\Domains\Delivery\Data\Casts;

use App\Domains\Delivery\Data\ValueObjects\Dimensions;
use Illuminate\Contracts\Database\Eloquent\CastsAttributes;

class DimensionsCast implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        if (!$value)
            return null;

        $data = json_decode($value, true);
        return new Dimensions($data['l'], $data['w'], $data['h']);
    }

    public function set($model, string $key, $value, array $attributes)
    {
        if (!$value instanceof Dimensions) {
            throw new \InvalidArgumentException('Phải đưa Dimensions xịn đây!');
        }

        return json_encode([
            'l' => $value->length,
            'w' => $value->width,
            'h' => $value->height,
        ]);
    }
}