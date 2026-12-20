<?php

namespace App\Enums;

enum ProductCondition: string
{
    case New = 'new';
    case SecondHand = 'second_hand';
    case Working = 'working';

    public function label(): string
    {
        return match ($this) {
            self::New => 'نو',
            self::SecondHand => 'دسته دوم',
            self::Working => 'کارکرد',
        };
    }

    public function frontClasses(): string
    {
        return match ($this) {
            self::New => 'bg-emerald-500 text-white',
            self::SecondHand => 'bg-amber-500 text-white',
            self::Working => 'bg-blue-500 text-white',
        };
    }

    public function adminColor(): string
    {
        return match ($this) {
            self::New => 'success',
            self::SecondHand => 'warning',
            self::Working => 'info',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
