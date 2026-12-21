<?php

namespace Database\Seeders;

use App\Models\MemberType;
use Illuminate\Database\Seeder;

class MemberTypeSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            ['name' => 'Siswa', 'code' => 'SISWA', 'max_borrow' => 3, 'borrow_days' => 7, 'max_renewals' => 1, 'fine_per_day' => 1000],
            ['name' => 'Guru / Staf', 'code' => 'GURU', 'max_borrow' => 5, 'borrow_days' => 14, 'max_renewals' => 2, 'fine_per_day' => 1000],
            ['name' => 'Paket Kelas', 'code' => 'PAKET_KELAS', 'max_borrow' => 40, 'borrow_days' => 365, 'max_renewals' => 0, 'fine_per_day' => 0],
        ];

        foreach ($defaults as $data) {
            MemberType::query()->updateOrCreate(['code' => $data['code']], $data + ['is_active' => true]);
        }
    }
}
