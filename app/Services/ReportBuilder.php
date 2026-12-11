<?php

namespace App\Services;

use App\Models\Period;
use App\Models\Report;
use Illuminate\Support\Collection;

/**
 * Kontrak (dipakai juga oleh Auditor, PBI 15):
 *   totals(int $landId, Period $period): array{emisi: float, serap: float, net: float}
 *   build(Report $report): array
 */
class ReportBuilder
{
    public function totals(int $landId, Period $period): array
    {
        $base = $period->emissionsQuery($landId);

        $emisi = (float) (clone $base)->where('total_emisi_kotor', '>', 0)->sum('total_emisi_kotor');
        $serap = abs((float) (clone $base)->where('total_emisi_kotor', '<', 0)->sum('total_emisi_kotor'));

        return [
            'emisi' => round($emisi, 4),
            'serap' => round($serap, 4),
            'net'   => round($emisi - $serap, 4),
        ];
    }

    public function build(Report $report): array
    {
        $report->loadMissing('land');
        $period = $report->period_id ? Period::find($report->period_id) : null;

        /** @var Collection $entries */
        $entries = $period
            ? $period->emissionsQuery($report->land_id)->with('factor')
                ->orderBy('tanggal_aktivitas')->orderBy('id')->get()
            : collect();

        // Ringkasan memakai SNAPSHOT yang tersimpan di laporan.
        $net      = (float) $report->net_emisi;
        $produksi = $report->total_produksi_kg !== null ? (float) $report->total_produksi_kg : null;
        $pcf      = ($produksi !== null && $produksi > 0) ? round($net / $produksi, 6) : null;

        return [
            'land'    => $report->land,
            'periode' => $period,
            'ringkasan' => [
                'emisi'         => (float) $report->total_emisi_dihasilkan,
                'serap'         => (float) $report->total_karbon_diserap,
                'net'           => $net,
                'produksi_kg'   => $produksi,
                'pcf'           => $pcf,
                'target_persen' => $report->land?->target_pengurangan_emisi,
            ],
            'per_kategori' => $this->perKategori($entries),
            'per_scope'    => $this->perScope($entries),
            'lampiran'     => $entries,
        ];
    }

    private function perKategori(Collection $entries): Collection
    {
        $urutan = array_keys(config('cbam.kategori', []));

        return $entries->groupBy('kategori_aktivitas')
            ->map(fn ($g, $slug) => [
                'slug'   => $slug,
                'label'  => config("cbam.kategori.$slug.label", ucwords(str_replace('_', ' ', $slug))),
                'entri'  => $g->count(),
                'jumlah' => (float) $g->sum('jumlah_penggunaan'),
                'emisi'  => (float) $g->sum('total_emisi_kotor'),
            ])
            ->sortBy(fn ($row) => ($pos = array_search($row['slug'], $urutan, true)) === false ? 99 : $pos)
            ->values();
    }

    /** Scope 1-3 selalu tampil; penyerapan jadi baris terpisah. */
    private function perScope(Collection $entries): Collection
    {
        $serapan = $entries->where('kategori_aktivitas', 'penyerapan');
        $emisi   = $entries->where('kategori_aktivitas', '!=', 'penyerapan');

        $rows = collect([1, 2, 3])->map(fn ($s) => [
            'scope' => $s,
            'label' => "Scope $s",
            'emisi' => (float) $emisi->filter(fn ($e) => (int) $e->factor?->scope === $s)->sum('total_emisi_kotor'),
        ]);

        $tanpaScope = $emisi->filter(fn ($e) => ! in_array((int) $e->factor?->scope, [1, 2, 3], true));
        if ($tanpaScope->isNotEmpty()) {
            $rows->push(['scope' => null, 'label' => 'Tanpa scope', 'emisi' => (float) $tanpaScope->sum('total_emisi_kotor')]);
        }

        $rows->push(['scope' => null, 'label' => 'Penyerapan', 'emisi' => (float) $serapan->sum('total_emisi_kotor')]);

        return $rows->values();
    }
}