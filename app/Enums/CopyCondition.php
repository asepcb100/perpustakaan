<?php

namespace App\Enums;

enum CopyCondition: string
{
    case Baik = 'baik';
    case Rusak = 'rusak';
    case Hilang = 'hilang';

    public function label(): string
    {
        return match ($this) {
            self::Baik => 'Baik',
            self::Rusak => 'Rusak',
            self::Hilang => 'Hilang',
        };
    }
}
