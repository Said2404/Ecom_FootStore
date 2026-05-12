<?php

namespace App\Enum;

enum ProductStatus: string
{
    case AVAILABLE = 'available';
    case OUT_OF_STOCK = 'out_of_stock';
    case PRE_ORDER = 'pre_order';

    public function getLabel(): string
    {
        return match ($this) {
            self::AVAILABLE => 'Disponible',
            self::OUT_OF_STOCK => 'En rupture',
            self::PRE_ORDER => 'En précommande',
        };
    }
}
