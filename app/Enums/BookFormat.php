<?php

namespace App\Enums;

enum BookFormat: string
{
    case Cetak = 'cetak';
    case Pdf = 'pdf';
    case Audio = 'audio';

    public function label(): string
    {
        return match ($this) {
            self::Cetak => 'Cetak',
            self::Pdf => 'PDF',
            self::Audio => 'Audio',
        };
    }
}
