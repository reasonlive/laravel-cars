<?php

namespace App\Enums\UserAuto;

enum EngineType: string
{
    case PETROL = 'PETROL';
    case DIESEL = 'DIESEL';
    case GAS = 'GAS';
    case HYBRID = 'HYBRID';
    case ELECTRIC = 'ELECTRIC';

    public static function list(): array
    {
        return [
            self::PETROL->value => self::getName(self::PETROL),
            self::DIESEL->value => self::getName(self::DIESEL),
            self::GAS->value => self::getName(self::GAS),
            self::HYBRID->value => self::getName(self::HYBRID),
            self::ELECTRIC->value => self::getName(self::ELECTRIC),
        ];
    }

    public static function getName(mixed $engineType, $locale = 'ru'): string
    {
        if (is_string($engineType)) {
            $engineType = self::from($engineType);
        }

        return match ($engineType) {
            self::DIESEL => $locale === 'ru' ? 'ДИЗЕЛЬ' : self::DIESEL->value,
            self::GAS => $locale === 'ru' ? 'ГАЗ' : self::GAS->value,
            self::HYBRID => $locale === 'ru' ? 'ГИБРИД' : self::HYBRID->value,
            self::ELECTRIC => $locale === 'ru' ? 'ЭЛЕКТРО' : self::ELECTRIC->value,
            default => $locale === 'ru' ? 'БЕНЗИН': self::PETROL->value,
        };
    }
}
