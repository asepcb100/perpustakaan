<?php

namespace App\Enums;

enum MovementType: string
{
    case Masuk = 'masuk';
    case Dipinjam = 'dipinjam';
    case Dikembalikan = 'dikembalikan';
    case Perpanjangan = 'perpanjangan';
    case Rusak = 'rusak';
    case Hilang = 'hilang';
    case Perbaikan = 'perbaikan';
    case KembaliKeRak = 'kembali_ke_rak';
    case UsulanHapus = 'usulan_hapus';
    case Dihapus = 'dihapus';
    case DigantiBaru = 'diganti_baru';
}
