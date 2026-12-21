<?php

namespace Database\Seeders;

use App\Enums\ProcurementStatus;
use App\Models\ProcurementRequest;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProcurementRequestSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@perpustakaan.sch.id')->first() ?? User::query()->first();

        if (! $admin) {
            return;
        }

        $requests = [
            [
                'number' => 'PR-202604-0001',
                'title' => 'Pengadaan Buku Paket Kelas VII TA 2026/2027',
                'target_group' => 'Siswa Kelas VII',
                'needed_by' => '2026-07-10',
                'requested_by' => $admin->id,
                'status' => ProcurementStatus::Disetujui,
                'approved_by' => $admin->id,
                'approved_at' => now(),
                'closed_reason' => null,
                'note' => 'Pengadaan buku paket kurikulum merdeka untuk tahun ajaran baru.',
            ],
            [
                'number' => 'PR-202604-0002',
                'title' => 'Penambahan Koleksi Fiksi Perpustakaan',
                'target_group' => 'Seluruh Siswa',
                'needed_by' => '2026-08-01',
                'requested_by' => $admin->id,
                'status' => ProcurementStatus::Diajukan,
                'approved_by' => null,
                'approved_at' => null,
                'closed_reason' => null,
                'note' => 'Usulan penambahan novel untuk meningkatkan minat baca.',
            ],
        ];

        foreach ($requests as $data) {
            ProcurementRequest::query()->updateOrCreate(
                ['number' => $data['number']],
                $data
            );
        }
    }
}
