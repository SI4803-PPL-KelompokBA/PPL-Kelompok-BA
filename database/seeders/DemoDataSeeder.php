<?php

namespace Database\Seeders;

use App\Models\Emission;
use App\Models\EmissionFactor;
use App\Models\Land;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([2025 => 1.0, 2026 => 0.85] as $tahun => $skala) {   // 2026 dibuat lebih efisien
            foreach (Land::all() as $land) {
                foreach (config('cbam.kategori') as $slug => $cfg) {
                    $factor = EmissionFactor::where('kategori', $cfg['faktor_kategori'])->first();
                    if (! $factor) continue;

                    $s = $factor->nilai_emisi > 0 ? $skala : 1.0;      // penyerapan tidak diskalakan

                    foreach (range(1, 10) as $bulan) {
                        $detail = [];
                        if (isset($cfg['jumlah_dari'])) {
                            $detail = ['jarak_km' => rand(50, 400), 'muatan_ton' => rand(5, 20)];
                            $jumlah = $detail['jarak_km'] * $detail['muatan_ton'];
                        } else {
                            $jumlah = rand(50, 500);
                        }
                        $jumlah = round($jumlah * $s, 2);

                        Emission::create([
                            'land_id'            => $land->id,
                            'kategori_aktivitas' => $slug,
                            'emission_factor_id' => $factor->id,
                            'jumlah_penggunaan'  => $jumlah,
                            'total_emisi_kotor'  => round($jumlah * $factor->nilai_emisi, 4),
                            'detail_tambahan'    => $detail ?: null,
                            'tanggal_aktivitas'  => sprintf('%d-%02d-15', $tahun, $bulan),
                        ]);
                    }
                }
            }
        }
    }
}