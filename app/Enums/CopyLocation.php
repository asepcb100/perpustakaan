<?php

namespace App\Enums;

enum CopyLocation: string
{
    case DiRak = 'di_rak';
    case Dipinjam = 'dipinjam';
    case Ditahan = 'ditahan';
    case Perbaikan = 'perbaikan';
    case Hilang = 'hilang';
    case UsulanHapus = 'usulan_hapus';
    case Dihapus = 'dihapus';

    public function label(): string
    {
        return match ($this) {
            self::DiRak => 'Di Rak',
            self::Dipinjam => 'Dipinjam',
            self::Ditahan => 'Ditahan',
            self::Perbaikan => 'Perbaikan',
            self::Hilang => 'Hilang',
            self::UsulanHapus => 'Usulan Hapus',
            self::Dihapus => 'Dihapus',
        };
    }
}
