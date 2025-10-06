<?php

namespace App\Enums\UserAuto;

enum PrivodType: string
{
    case FRONT = 'FWD';
    case BACK = 'RWD';
    case SWITCHED = 'AWD';
    case FULL = '4WD';
    case HALF = '2WD';

    public static function list(): array
    {
        return [
            self::FRONT->name => self::FRONT->value,
            self::BACK->name => self::BACK->value,
            self::FULL->name => self::FULL->value,
            self::SWITCHED->name => self::SWITCHED->value,
            self::HALF->name => self::HALF->value,
        ];
    }
}
