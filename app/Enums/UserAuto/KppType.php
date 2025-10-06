<?php

namespace App\Enums\UserAuto;

enum KppType: string
{
    //МКПП, АКПП, РКПП, CVT, DSG, PDK
    //
    case MECHANIC = 'MECHANIC';
    case AUTOMATIC = 'AUTOMATIC';
    case HALF_AUTOMATIC = 'HALF_AUTOMATIC';

    public static function list(): array
    {
        return [
            self::MECHANIC->value => 'МЕХАНИЧЕСКАЯ',
            self::AUTOMATIC->value => 'АВТОМАТ',
            self::HALF_AUTOMATIC->value => 'ПОЛУ-АВТОМАТ',
        ];
    }

    public static function getName(string $value, $locale = 'ru'): string
    {
        if ($locale === 'ru') {
            return self::list()[$value];
        }
        else {
            foreach (self::cases() as $type) {
                if ($type->value === $value) {
                    return $type->name;
                }
            }
        }

        return '';
    }
}
