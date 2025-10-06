<?php

namespace App\Enums\Tickets;

enum TicketType: int
{
    case BUY_CAR = 1;
    case REPAIR_CAR = 2;
    case REPAIR_CAR_BODY = 3;
    case TECHNICAL_EXAMINATION = 4;
    case REQUEST_CALL = 5;
    case REQUEST_EXAMINATION = 6;
    case REQUEST_CONSULTATION = 7;

    public static function getName(mixed $ticketType): string
    {
        if (is_numeric($ticketType)) {
            $ticketType = self::from($ticketType);
        }

        return match ($ticketType) {
            self::BUY_CAR => 'Покупка автомобиля',
            self::REPAIR_CAR => 'Ремонт автомобиля',
            self::REPAIR_CAR_BODY => 'Ремонт кузова',
            self::TECHNICAL_EXAMINATION => 'Техосмотр',
            self::REQUEST_CALL => 'Запрос обратного звонка',
            self::REQUEST_EXAMINATION => 'Запись на СТО',
            self::REQUEST_CONSULTATION => 'Запрос консультации'
        };
    }

    public static function list(): array
    {
        return [
            self::BUY_CAR->value => self::getName(self::BUY_CAR),
            self::REPAIR_CAR->value => self::getName(self::REPAIR_CAR),
            self::REPAIR_CAR_BODY->value => self::getName(self::REPAIR_CAR_BODY),
            self::TECHNICAL_EXAMINATION->value => self::getName(self::TECHNICAL_EXAMINATION),
            self::REQUEST_CALL->value => self::getName(self::REQUEST_CALL),
            self::REQUEST_EXAMINATION->value => self::getName(self::REQUEST_EXAMINATION),
            self::REQUEST_CONSULTATION->value => self::getName(self::REQUEST_CONSULTATION),
        ];
    }
}
