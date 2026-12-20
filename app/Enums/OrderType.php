<?php

namespace App\Enums;

enum OrderType: string
{
    case Online = 'online';
    case InPerson = 'in_person';

    public function label(): string
    {
        return match ($this) {
            self::Online => 'آنلاین',
            self::InPerson => 'حضوری',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Online => 'primary',
            self::InPerson => 'success',
        };
    }
}
