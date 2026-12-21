<?php

namespace Database\Seeders;

use App\Enums\VisitMethod;
use App\Models\Member;
use App\Models\User;
use App\Models\Visit;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class VisitSeeder extends Seeder
{
    public function run(): void
    {
        $userId = User::query()->where('email', 'admin@perpustakaan.sch.id')->value('id') ?? User::query()->value('id');
        $members = Member::query()->where('is_active', true)->orderBy('name')->get();

        if ($members->isEmpty() || ! $userId) {
            return;
        }

        $purposes = ['Membaca di tempat', 'Meminjam buku', 'Mengembalikan buku', 'Mengerjakan tugas', 'Mencari referensi'];
        $methods = VisitMethod::cases();
        $base = Carbon::today()->subDays(13);

        $rows = [];
        foreach (range(0, 13) as $dayOffset) {
            $date = $base->copy()->addDays($dayOffset);
            $count = 2 + (($dayOffset % 4));
            for ($i = 0; $i < $count; $i++) {
                $member = $members[($dayOffset + $i) % $members->count()];
                $visitedAt = $date->copy()->setTime(8 + (($i * 2) % 6), (10 * $i) % 60, 0);
                $rows[] = [
                    'member_id' => $member->id,
                    'visitor_name' => $member->name,
                    'visitor_type' => 'anggota',
                    'purpose' => $purposes[($dayOffset + $i) % count($purposes)],
                    'class_name' => $member->class_name,
                    'method' => $methods[($dayOffset + $i) % count($methods)]->value,
                    'recorded_by' => $userId,
                    'visited_at' => $visitedAt,
                    'visit_date' => $visitedAt->toDateString(),
                    'notes' => null,
                ];
            }
        }

        // a few guests
        $guestRows = [
            ['visitor_name' => 'Orang Tua Siswa', 'visitor_type' => 'tamu', 'purpose' => 'Konsultasi literasi', 'class_name' => null, 'method' => VisitMethod::Manual->value, 'days' => 2, 'hour' => 9],
            ['visitor_name' => 'Rombongan Kelas VIII B', 'visitor_type' => 'rombongan', 'purpose' => 'Kunjungan literasi kelas', 'class_name' => 'VIII B', 'method' => VisitMethod::Manual->value, 'days' => 5, 'hour' => 10],
            ['visitor_name' => 'Mahasiswa PPL', 'visitor_type' => 'tamu', 'purpose' => 'Observasi perpustakaan', 'class_name' => null, 'method' => VisitMethod::Manual->value, 'days' => 9, 'hour' => 11],
        ];
        foreach ($guestRows as $g) {
            $visitedAt = Carbon::today()->subDays($g['days'])->setTime($g['hour'], 0, 0);
            $rows[] = [
                'member_id' => null,
                'visitor_name' => $g['visitor_name'],
                'visitor_type' => $g['visitor_type'],
                'purpose' => $g['purpose'],
                'class_name' => $g['class_name'],
                'method' => $g['method'],
                'recorded_by' => $userId,
                'visited_at' => $visitedAt,
                'visit_date' => $visitedAt->toDateString(),
                'notes' => 'Seeder demo kunjungan.',
            ];
        }

        foreach ($rows as $row) {
            $exists = Visit::query()
                ->whereDate('visited_at', $row['visited_at']->toDateString())
                ->where('visitor_name', $row['visitor_name'])
                ->where('purpose', $row['purpose'])
                ->where('visitor_type', $row['visitor_type'])
                ->exists();

            if (! $exists) {
                Visit::create($row);
            }
        }
    }
}
