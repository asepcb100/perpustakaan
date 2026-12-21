<?php

namespace Database\Seeders;

use App\Models\SchoolProfile;
use Illuminate\Database\Seeder;

class SchoolProfileSeeder extends Seeder
{
    public function run(): void
    {
        SchoolProfile::query()->firstOrCreate([], [
            'name' => 'SMP Negeri 1 Cirebon',
            'npsn' => '20200000',
            'level' => 'SMP/MTs',
            'address' => 'Cirebon, Jawa Barat',
            'email' => 'perpustakaan@sekolah.sch.id',
            'kiosk_pin' => '123456',
        ]);
    }
}
