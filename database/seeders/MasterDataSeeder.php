<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\FundingSource;
use App\Models\Shelf;
use Illuminate\Database\Seeder;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['code' => '000', 'name' => 'Karya Umum'],
            ['code' => '300', 'name' => 'Ilmu Sosial'],
            ['code' => '400', 'name' => 'Bahasa'],
            ['code' => '500', 'name' => 'Sains'],
            ['code' => '800', 'name' => 'Sastra'],
            ['code' => 'PAK', 'name' => 'Buku Paket BOS'],
        ] as $c) {
            Category::query()->updateOrCreate(['code' => $c['code']], $c);
        }

        foreach ([
            ['code' => 'R-01', 'name' => 'Rak Paket Kelas VII', 'location' => 'Ruang Koleksi'],
            ['code' => 'R-02', 'name' => 'Rak Paket Kelas VIII', 'location' => 'Ruang Koleksi'],
            ['code' => 'R-03', 'name' => 'Rak Fiksi', 'location' => 'Ruang Baca'],
            ['code' => 'R-REF', 'name' => 'Rak Referensi', 'location' => 'Ruang Referensi'],
        ] as $s) {
            Shelf::query()->updateOrCreate(['code' => $s['code']], $s);
        }

        foreach ([
            ['code' => 'BOSREG-2026', 'name' => 'BOS Reguler 2026', 'fiscal_year' => 2026],
            ['code' => 'HIBAH', 'name' => 'Hibah / Donasi', 'fiscal_year' => null],
        ] as $f) {
            FundingSource::query()->updateOrCreate(['code' => $f['code']], $f + ['is_active' => true]);
        }
    }
}
