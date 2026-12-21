<?php

namespace Database\Seeders;

use App\Models\BookReceipt;
use App\Models\FundingSource;
use App\Models\User;
use Illuminate\Database\Seeder;

class BookReceiptSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@perpustakaan.sch.id')->first() ?? User::query()->first();
        $bos = FundingSource::query()->where('code', 'BOSREG-2026')->first();
        $hibah = FundingSource::query()->where('code', 'HIBAH')->first();

        if (! $admin) {
            return;
        }

        $receipts = [
            [
                'receipt_number' => 'BR-202604-0001',
                'received_at' => '2026-04-05',
                'source' => 'pembelian',
                'supplier' => 'CV. Buku Cerdas',
                'invoice_no' => 'INV-BC-2026-014',
                'purchased_at' => '2026-04-01',
                'funding_source_id' => $bos?->id,
                'donor_name' => null,
                'received_by' => $admin->id,
                'note' => 'Penerimaan paket buku kelas VII dari pembelian BOS reguler.',
            ],
            [
                'receipt_number' => 'BR-202604-0002',
                'received_at' => '2026-04-12',
                'source' => 'hibah',
                'supplier' => null,
                'invoice_no' => null,
                'purchased_at' => null,
                'funding_source_id' => $hibah?->id,
                'donor_name' => 'Komite Sekolah',
                'received_by' => $admin->id,
                'note' => 'Hibah buku bacaan fiksi dan referensi dari komite sekolah.',
            ],
        ];

        foreach ($receipts as $data) {
            BookReceipt::query()->updateOrCreate(
                ['receipt_number' => $data['receipt_number']],
                $data
            );
        }
    }
}
