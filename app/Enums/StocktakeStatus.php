<?php

namespace App\Enums;

enum StocktakeStatus: string
{
    case Draft = 'draft';
    case Berlangsung = 'berlangsung';
    case Selesai = 'selesai';
    case Dibatalkan = 'dibatalkan';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Berlangsung => 'Berlangsung',
            self::Selesai => 'Selesai',
            self::Dibatalkan => 'Dibatalkan',
        };
    }

    public function isEditable(): bool
    {
        return in_array($this, [self::Draft, self::Berlangsung], true);
    }
}
