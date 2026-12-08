<?php

namespace Database\Seeders;

use App\Models\Period;
use Illuminate\Database\Seeder;

class PeriodSeeder extends Seeder
{
    public function run(): void
    {
        Period::updateOrCreate(['nama' => 'Tahun 2025'], [
            'tanggal_mulai' => '2025-01-01', 'tanggal_selesai' => '2025-12-31', 'status' => 'ditutup',
        ]);
        Period::updateOrCreate(['nama' => 'Tahun 2026'], [
            'tanggal_mulai' => '2026-01-01', 'tanggal_selesai' => '2026-12-31', 'status' => 'terbuka',
        ]);
    }
}