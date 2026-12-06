<?php

namespace App\Enums;

enum OrderStatus: string
{
    case NEW = 'new';
    case IN_PROGRESS = 'in_progress';
    case FINISHED = 'finished';
    case CANCELED = 'canceled';

    public function label(): string
    {
        return match($this) {
            self::NEW => 'Новый',
            self::IN_PROGRESS => 'В работе',
            self::FINISHED => 'Завершён',
            self::CANCELED => 'Отменён',
        };
    }
}