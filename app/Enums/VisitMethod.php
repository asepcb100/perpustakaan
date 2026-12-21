<?php

namespace App\Enums;

enum VisitMethod: string
{
    case Rfid = 'rfid';
    case Barcode = 'barcode';
    case Qr = 'qr';
    case Manual = 'manual';

    public function label(): string
    {
        return match ($this) {
            self::Rfid => 'RFID',
            self::Barcode => 'Barcode',
            self::Qr => 'QR',
            self::Manual => 'Manual',
        };
    }
}
