<?php

namespace Database\Seeders;

use App\Models\Holiday;
use Illuminate\Database\Seeder;

class HolidaySeeder extends Seeder
{
    public function run(): void
    {
        $holidays = [
            ['2027-01-01', 'Tahun Baru 2027 Masehi', true],
            ['2027-01-05', 'Isra Mikraj Nabi Muhammad SAW 1448 Hijriah', false],
            ['2027-02-06', 'Tahun Baru Imlek 2578 Kongzili', false],
            ['2027-03-08', 'Hari Suci Nyepi (Tahun Baru Saka 1949)', false],
            ['2027-03-10', 'Idulfitri 1448 Hijriah', false],
            ['2027-03-11', 'Idulfitri 1448 Hijriah', false],
            ['2027-03-26', 'Wafat Yesus Kristus', false],
            ['2027-03-28', 'Kebangkitan Yesus Kristus (Paskah)', false],
            ['2027-05-01', 'Hari Buruh Internasional', true],
            ['2027-05-06', 'Kenaikan Yesus Kristus', false],
            ['2027-05-17', 'Iduladha 1448 Hijriah', false],
            ['2027-05-20', 'Hari Raya Waisak 2571 BE', false],
            ['2027-06-01', 'Hari Lahir Pancasila', true],
            ['2027-06-06', '1 Muharam Tahun Baru Islam 1449 Hijriah', false],
            ['2027-08-15', 'Maulid Nabi Muhammad SAW', false],
            ['2027-08-17', 'Proklamasi Kemerdekaan Republik Indonesia', true],
            ['2027-12-25', 'Kelahiran Yesus Kristus (Natal)', true],
            ['2027-12-26', 'Isra Mikraj Nabi Muhammad SAW 1449 Hijriah', false],

            ['2027-02-05', 'Tahun Baru Imlek 2578 Kongzili (Cuti Bersama)', false],
            ['2027-03-09', 'Idulfitri 1448 Hijriah (Cuti Bersama)', false],
            ['2027-03-12', 'Idulfitri 1448 Hijriah (Cuti Bersama)', false],
            ['2027-03-15', 'Idulfitri 1448 Hijriah (Cuti Bersama)', false],
            ['2027-03-25', 'Wafat Yesus Kristus (Cuti Bersama)', false],
            ['2027-05-18', 'Iduladha 1448 Hijriah (Cuti Bersama)', false],
            ['2027-05-19', 'Hari Raya Waisak 2571 BE (Cuti Bersama)', false],
            ['2027-12-24', 'Kelahiran Yesus Kristus (Cuti Bersama)', false],
        ];

        foreach ($holidays as [$date, $name, $isRecurring]) {
            Holiday::query()->updateOrCreate(
                ['date' => $date],
                ['name' => $name, 'is_recurring' => $isRecurring],
            );
        }
    }
}
