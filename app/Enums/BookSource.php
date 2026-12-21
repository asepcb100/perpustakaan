<?php

namespace App\Enums;

enum BookSource: string
{
    case Lokal = 'lokal';
    case Sibi = 'sibi';

    public function label(): string
    {
        return match ($this) {
            self::Lokal => 'Lokal',
            self::Sibi => 'SIBI',
        };
    }
}
