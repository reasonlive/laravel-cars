<?php

namespace App\Enums\UserAuto;

enum FuelType: string
{
    case AI92 = 'АИ92';
    case AI95 = 'АИ95';
    case AI98 = 'АИ98';
    case AI80 = "АИ80";
    case DT = "ДТ";
    case GAS = 'ГАЗ';

    public static function getName(FuelType $type): string
    {
        switch ($type) {
            case self::DT:
                return 'ДИЗЕЛЬ';
            case self::GAS:
                return 'ГАЗ';
            default:
                return 'БЕНЗИН';
        }
    }
}
