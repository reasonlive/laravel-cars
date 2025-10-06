<?php

namespace App\Enums\Tickets;

enum TicketStatus: string
{
    case NEW = 'NEW';
    case OPENED = 'OPENED';
    case SEEN = 'SEEN';
    case IN_PROGRESS = 'IN_PROGRESS';
    case IN_WAITING_FOR_PAYMENT = 'WAITING_PAYMENT';
    case CLOSED = 'CLOSED';
    case REOPENED = 'REOPENED';

    public static function values(): array
    {
        $result = [];
        foreach (self::cases() as $case) {
            $result[] = $case->value;
        }

        return $result;
    }

    public static function getName(mixed $status): string
    {
        if (is_string($status)) {
            $status = self::from($status);
        }

        return match ($status) {
            self::NEW => 'Новый',
            self::OPENED => 'Зарезервирован',
            self::SEEN => 'Просмотрен',
            self::IN_PROGRESS => 'Проводится проверка',
            self::IN_WAITING_FOR_PAYMENT => 'Ожидает оплаты',
            self::CLOSED => 'Закрыт',
            self::REOPENED => 'Переоткрыт',
        };
    }

    public static function list(): array
    {
        return [
            self::NEW->value => self::getName(TicketStatus::NEW),
            self::OPENED->value => self::getName(TicketStatus::OPENED),
            self::SEEN->value => self::getName(TicketStatus::SEEN),
            self::IN_PROGRESS->value => self::getName(TicketStatus::IN_PROGRESS),
            self::IN_WAITING_FOR_PAYMENT->value => self::getName(TicketStatus::IN_WAITING_FOR_PAYMENT),
            self::CLOSED->value => self::getName(TicketStatus::CLOSED),
            self::REOPENED->value => self::getName(TicketStatus::REOPENED),
        ];
    }
}
