<?php

namespace App\Enums;
enum SanctionType: string { case Peringatan='peringatan'; case Suspend='suspend';

    public function label(): string
    {
        return match ($this) {
            self::Peringatan => 'Peringatan',
            self::Suspend => 'Suspend',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::Peringatan => 'Peringatan tertulis tanpa menghentikan layanan.',
            self::Suspend => 'Penghentian sementara hak pinjam anggota.',
        };
    }
}
