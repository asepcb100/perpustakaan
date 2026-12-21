<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            SchoolProfileSeeder::class,
            AdminUserSeeder::class,
            MemberTypeSeeder::class,
            MasterDataSeeder::class,
            LibrarySettingSeeder::class,
            HolidaySeeder::class,
            PublisherSeeder::class,
            BookSeeder::class,
            BookCopySeeder::class,
            ProcurementRequestSeeder::class,
            ProcurementRequestItemSeeder::class,
            BookReceiptSeeder::class,
            BookReceiptItemSeeder::class,
            DemoDataSeeder::class,
            VisitSeeder::class,
        ]);
    }
}

