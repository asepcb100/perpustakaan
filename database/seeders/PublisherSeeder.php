<?php

namespace Database\Seeders;

use App\Models\Publisher;
use Illuminate\Database\Seeder;

class PublisherSeeder extends Seeder
{
    public function run(): void
    {
        $publishers = [
            ['name' => 'Pusat Kurikulum', 'city' => 'Jakarta', 'address' => 'Jl. Jenderal Sudirman, Jakarta Pusat', 'phone' => '021-5700000', 'email' => 'kurikulum@kemdikbud.go.id', 'website' => 'https://kurikulum.kemdikbud.go.id', 'note' => 'Penerbit buku paket kurikulum nasional.'],
            ['name' => 'Bentang Pustaka', 'city' => 'Yogyakarta', 'address' => 'Jl. Pesanggrahan No. 8, Sleman', 'phone' => '0274-889248', 'email' => 'redaksi@bentangpustaka.com', 'website' => 'https://bentangpustaka.com', 'note' => 'Penerbit fiksi dan nonfiksi.'],
            ['name' => 'Erlangga', 'city' => 'Jakarta', 'address' => 'Jl. H. Baping Raya No. 100, Ciracas', 'phone' => '021-8717006', 'email' => 'info@erlangga.co.id', 'website' => 'https://erlangga.co.id', 'note' => 'Penerbit buku pendidikan.'],
            ['name' => 'Gramedia Pustaka Utama', 'city' => 'Jakarta', 'address' => 'Jl. Palmerah Barat No. 29-37', 'phone' => '021-53650110', 'email' => 'redaksi@gpu.id', 'website' => 'https://gpu.id', 'note' => 'Penerbit umum dan sastra.'],
            ['name' => 'Yudhistira', 'city' => 'Jakarta', 'address' => 'Jl. Garuda No. 1, Jakarta Selatan', 'phone' => '021-7983455', 'email' => 'cs@yudhistira.co.id', 'website' => 'https://yudhistira.co.id', 'note' => 'Penerbit buku pelajaran sekolah.'],
        ];

        foreach ($publishers as $publisher) {
            Publisher::query()->updateOrCreate(['name' => $publisher['name']], $publisher);
        }
    }
}
