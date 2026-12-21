<?php

namespace App\Enums;

enum StructureRole: string
{
    case PenanggungJawab = 'penanggung_jawab';
    case KepalaPerpustakaan = 'kepala_perpustakaan';
    case LayananTeknis = 'layanan_teknis';
    case LayananPemustaka = 'layanan_pemustaka';
    case TiSirkulasi = 'ti_sirkulasi';

    public function label(): string
    {
        return match ($this) {
            self::PenanggungJawab => 'Penanggung Jawab',
            self::KepalaPerpustakaan => 'Kepala Perpustakaan',
            self::LayananTeknis => 'Layanan Teknis',
            self::LayananPemustaka => 'Layanan Pemustaka',
            self::TiSirkulasi => 'TI / Sirkulasi',
        };
    }
}

