<?php

namespace Database\Seeders;

use App\Enums\BookSource;
use App\Enums\CopyCondition;
use App\Enums\CopyLocation;
use App\Enums\MemberKind;
use App\Enums\MovementType;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookMovement;
use App\Models\Category;
use App\Models\FundingSource;
use App\Models\Member;
use App\Models\MemberType;
use App\Models\Publisher;
use App\Models\Shelf;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $siswa = MemberType::query()->where('code', 'SISWA')->first();
        $guru = MemberType::query()->where('code', 'GURU')->first();
        $catPaket = Category::query()->where('code', 'PAK')->first();
        $catSastra = Category::query()->where('code', '800')->first();
        $shelf = Shelf::query()->where('code', 'R-01')->first();
        $fund = FundingSource::query()->where('code', 'BOSREG-2026')->first();

        $members = [
            ['member_no' => 'AG-2026-0001', 'name' => 'Budi Santoso', 'kind' => MemberKind::Siswa, 'nis_nip' => '2026001', 'class_name' => 'VII-A', 'rfid_uid' => '04A1B2C301', 'barcode' => 'MBR-2026001', 'member_type_id' => $siswa?->id],
            ['member_no' => 'AG-2026-0002', 'name' => 'Siti Aminah', 'kind' => MemberKind::Siswa, 'nis_nip' => '2026002', 'class_name' => 'VII-A', 'rfid_uid' => '04A1B2C302', 'barcode' => 'MBR-2026002', 'member_type_id' => $siswa?->id],
            ['member_no' => 'AG-2026-0003', 'name' => 'Ibu Rina, S.Pd.', 'kind' => MemberKind::Guru, 'nis_nip' => '198501012010012001', 'class_name' => null, 'rfid_uid' => '04A1B2C303', 'barcode' => 'MBR-2026003', 'member_type_id' => $guru?->id],
        ];
        foreach ($members as $m) {
            Member::query()->updateOrCreate(['member_no' => $m['member_no']], $m + [
                'qr_token' => Str::random(32), 'is_active' => true, 'membership_expires_at' => now()->addYear()->toDateString(),
            ]);
        }

        $penerbitPusat = Publisher::query()->firstOrCreate(['name' => 'Pusat Kurikulum'], ['city' => 'Jakarta']);
        $penerbitBentang = Publisher::query()->firstOrCreate(['name' => 'Bentang Pustaka'], ['city' => 'Yogyakarta']);

        $books = [
            ['title' => 'Bahasa Indonesia Kelas VII', 'isbn' => '9786020000001', 'author' => 'Kemendikbudristek', 'publisher_id' => $penerbitPusat->id, 'year' => 2023, 'category_id' => $catPaket?->id, 'shelf_id' => $shelf?->id, 'source' => BookSource::Sibi, 'grade_level' => 'SMP/MTs Kelas VII', 'price' => 45000],
            ['title' => 'Matematika Kelas VII', 'isbn' => '9786020000002', 'author' => 'Kemendikbudristek', 'publisher_id' => $penerbitPusat->id, 'year' => 2023, 'category_id' => $catPaket?->id, 'shelf_id' => $shelf?->id, 'source' => BookSource::Sibi, 'grade_level' => 'SMP/MTs Kelas VII', 'price' => 48000],
            ['title' => 'Laskar Pelangi', 'isbn' => '9789791227001', 'author' => 'Andrea Hirata', 'publisher_id' => $penerbitBentang->id, 'year' => 2005, 'category_id' => $catSastra?->id, 'shelf_id' => $shelf?->id, 'source' => BookSource::Lokal, 'grade_level' => 'Umum', 'price' => 85000],
        ];
        $adminId = User::query()->where('email', 'admin@perpustakaan.sch.id')->value('id') ?? User::query()->value('id');

        foreach ($books as $b) {
            $book = Book::query()->updateOrCreate(['isbn' => $b['isbn']], $b + ['format' => 'cetak']);
            for ($i = 1; $i <= 2; $i++) {
                $copy = BookCopy::query()->updateOrCreate(
                    ['barcode' => 'BK-'.substr($b['isbn'], -6).'-0'.$i],
                    [
                        'book_id' => $book->id, 'inventory_number' => 'INV-'.substr($b['isbn'], -4).'-0'.$i, 'qr_token' => Str::random(32),
                        'acquisition_type' => 'pembelian', 'received_at' => now()->toDateString(), 'purchase_year' => 2026,
                        'purchase_price' => $b['price'], 'funding_source_id' => $fund?->id, 'shelf_id' => $shelf?->id,
                        'condition' => CopyCondition::Baik, 'location' => CopyLocation::DiRak,
                    ]
                );

                $hasMovement = BookMovement::query()
                    ->where('book_copy_id', $copy->id)
                    ->where('movement_type', MovementType::Masuk)
                    ->exists();

                if (! $hasMovement) {
                    BookMovement::query()->create([
                        'book_copy_id' => $copy->id,
                        'user_id' => $adminId,
                        'movement_type' => MovementType::Masuk,
                        'from_location' => null,
                        'to_location' => CopyLocation::DiRak->value,
                        'from_condition' => null,
                        'to_condition' => CopyCondition::Baik->value,
                        'notes' => 'Seeder demo: eksemplar awal masuk rak.',
                        'occurred_at' => $copy->received_at?->startOfDay() ?? now(),
                        'created_at' => now(),
                    ]);
                }
            }
        }
    }
}
