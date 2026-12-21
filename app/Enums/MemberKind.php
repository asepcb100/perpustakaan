<?php

namespace App\Enums;

enum MemberKind: string
{
    case Siswa = 'siswa';
    case Guru = 'guru';
    case Staf = 'staf';
    case Kelompok = 'kelompok';

    public function label(): string
    {
        return match ($this) {
            self::Siswa => 'Siswa',
            self::Guru => 'Guru',
            self::Staf => 'Staf',
            self::Kelompok => 'Kelompok',
        };
    }
}
