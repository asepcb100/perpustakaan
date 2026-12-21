<?php

namespace Database\Seeders;

use App\Models\LibraryHour;
use App\Models\LibrarySetting;
use Illuminate\Database\Seeder;

class LibrarySettingSeeder extends Seeder
{
    public function run(): void
    {
        $hours = [
            [1,'07:00','15:00',false],[2,'07:00','15:00',false],[3,'07:00','15:00',false],
            [4,'07:00','15:00',false],[5,'07:00','11:30',false],[6,'07:00','12:00',false],[0,null,null,true],
        ];
        foreach ($hours as [$day,$open,$close,$closed]) {
            LibraryHour::query()->updateOrCreate(['day_of_week'=>$day],[
                'open_time'=>$open,'close_time'=>$close,'is_closed'=>$closed,
            ]);
        }

        foreach ([
            ['key'=>'fine_per_day_default','value'=>'1000','type'=>'integer','description'=>'Denda per hari (fallback)'],
            ['key'=>'max_fine_amount','value'=>'50000','type'=>'integer','description'=>'Batas maksimal denda'],
            ['key'=>'reservation_hold_days','value'=>'2','type'=>'integer','description'=>'Hari tahan reservasi'],
            ['key'=>'visit_dedupe_minutes','value'=>'30','type'=>'integer','description'=>'Anti duplikasi kunjungan (menit)'],
            ['key'=>'due_date_mode','value'=>'shift','type'=>'string','description'=>'Mode jatuh tempo: shift/count_open_days'],
            ['key'=>'academic_year_end','value'=>'2026-06-20','type'=>'date','description'=>'Akhir tahun ajaran paket kelas'],
        ] as $s) {
            LibrarySetting::query()->updateOrCreate(['key'=>$s['key']], $s);
        }
    }
}
