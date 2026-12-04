<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            KriteriaSeeder::class,
            SubkriteriaSeeder::class,
            MobilSeeder::class,
            PenilaianSeeder::class,
        ]);

        $this->command?->info('Katalog diisi dari sumber resmi produsen/distributor. Periksa docs/sumber-data-mobil.md untuk tautan, tanggal akses, dan catatan konflik.');
    }
}
