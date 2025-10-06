<?php

namespace App\Enums\UserAuto;

enum BodyType: int
{
    //Sedan	Coupe	Sportscars	Station wagon
    //Hatchback	Convertible	Sport-utility vehicle (SUV)	Minivan
    //Pickup truck	Jeep	Electric car	CUV/Crossover
    //Spyder	Hot hatch	Limousine	UTE
    //Pony car	Sports sedan	Military vehicle	Dragster
    case SEDAN = 1;
    case COUPE = 2;
    case CROSSOVER = 3;

    case SPORTS_CAR = 4;

    case HATCHBACK = 5;

    case LIFTBACK = 6;

    case PICKUP = 7;

    case MINIVAN = 8;
    case ELECTRIC_CAR = 9;

    case STATION_WAGON = 10; //универсал

    case SUV = 11; // внедорожник

    case PONY_CAR = 12;

    case DRAGSTER = 13;

    case MILITARY = 14;

    case SPYDER = 15;

    case LIMOUSINE = 16;

    case CONVERTIBLE = 17; // кабриолет

    case JEEP = 18;

    public static function list(): array
    {
        return [
            self::SEDAN->value => 'СЕДАН',
            self::COUPE->value => 'КУПЕ',
            self::CROSSOVER->value => 'КРОССОВЕР',
            self::SPORTS_CAR->value => 'СПОРТ-КАР',
            self::HATCHBACK->value => 'ХЭТЧБЕК',
            self::LIFTBACK->value => 'ЛИФТБЕК',
            self::PICKUP->value => 'ПИКАП',
            self::MINIVAN->value => 'МИНИВЕН',
            self::ELECTRIC_CAR->value => 'ЭЛЕКТРО-КАР',
            self::STATION_WAGON->value => 'УНИВЕРСАЛ',
            self::SUV->value => 'ВНЕДОРОЖНИК',
            self::PONY_CAR->value => 'ПОНИ-КАР',
            self::DRAGSTER->value => 'ДРАГСТЕР',
            self::MILITARY->value => 'МИЛИТАРИ',
            self::SPYDER->value => 'СПАЙДЕР',
            self::LIMOUSINE->value => 'ЛИМУЗИН',
            self::CONVERTIBLE->value => 'КАБРИОЛЕТ',
            self::JEEP->value => 'ДЖИП',
        ];
    }

    public static function getName(int $value, $locale = 'ru'): string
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
