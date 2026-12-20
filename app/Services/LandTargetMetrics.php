<?php

namespace App\Services;

use App\Models\Land;
use Illuminate\Database\Eloquent\Collection;

class LandTargetMetrics
{
    public function forYear(int $year, ?int $landId = null): Collection
    {
        $previousYear = $year - 1;
        $startDate = "{$previousYear}-01-01";
        $endDate = "{$year}-12-31";
        $categories = config('cbam.kategori', []);

        /** @var Collection<int, Land> $lands */
        $lands = Land::query()
            ->when($landId, fn ($query) => $query->whereKey($landId))
            ->withSum([
                'emissions as baseline_emission' => function ($query) use ($previousYear) {
                    $query->whereYear('tanggal_aktivitas', $previousYear);
                }
            ], 'total_emisi_kotor')
            ->withSum([
                'emissions as current_emission' => function ($query) use ($year) {
                    $query->whereYear('tanggal_aktivitas', $year);
                }
            ], 'total_emisi_kotor')
            ->with(['emissions' => function ($query) use ($startDate, $endDate) {
                $query->whereBetween('tanggal_aktivitas', [$startDate, $endDate])
                    ->select([
                        'id',
                        'land_id',
                        'kategori_aktivitas',
                        'total_emisi_kotor',
                        'tanggal_aktivitas',
                    ]);
            }])
            ->orderBy('nama_lahan')
            ->get();

        foreach ($lands as $land) {
            $this->calculateLandMetrics(
                $land,
                $year,
                $previousYear,
                $categories
            );
        }

        return $lands;
    }

    public function summaryStatistics(Collection $lands): array
    {
        $totalLands = $lands->count();
        $withTarget = $lands->filter(fn (Land $land) => $land->target_pengurangan_emisi !== null);
        $totalTargets = $withTarget->count();

        $achievedCount = $lands->where('status_code', 'achieved')->count();
        $inProgressCount = $lands->where('status_code', 'in_progress')->count();
        $notAchievedCount = $lands->where('status_code', 'not_achieved')->count();
        $zeroTargetCount = $lands->where('status_code', 'zero_target')->count();
        $noTargetCount = $lands->where('status_code', 'no_target')->count();
        $noBaselineCount = $lands->where('status_code', 'no_baseline')->count();
        $incompleteCount = $lands->where('status_code', 'incomplete')->count();
        $pendingDataCount = $noBaselineCount + $incompleteCount + $noTargetCount + $zeroTargetCount;

        $evaluableLands = $lands->filter(fn (Land $land) => in_array(
            $land->status_code,
            ['achieved', 'in_progress', 'not_achieved'],
            true
        ));

        $avgProgress = $evaluableLands->isNotEmpty()
            ? (float) $evaluableLands->avg('progress_percentage')
            : 0.0;

        $targetCoveragePct = $totalLands > 0
            ? round(($totalTargets / $totalLands) * 100, 1)
            : 0.0;

        $totalBaselineEmission = (float) $lands
            ->filter(fn (Land $land) => $land->baseline_emission !== null && $land->baseline_emission > 0)
            ->sum('baseline_emission');

        $totalCurrentEmission = (float) $lands
            ->filter(fn (Land $land) => $land->current_emission !== null)
            ->sum('current_emission');

        $landsWithReduction = $lands->filter(fn (Land $land) => $land->reduction_percentage !== null);
        $avgReduction = $landsWithReduction->isNotEmpty()
            ? (float) $landsWithReduction->avg('reduction_percentage')
            : 0.0;

        $activeTargetCount = $lands
            ->filter(fn (Land $land) => $land->target_pengurangan_emisi !== null && $land->target_pengurangan_emisi > 0)
            ->count();

        return [
            'total_lands' => $totalLands,
            'total_targets' => $totalTargets,
            'achieved_count' => $achievedCount,
            'in_progress_count' => $inProgressCount,
            'not_achieved_count' => $notAchievedCount,
            'zero_target_count' => $zeroTargetCount,
            'no_target_count' => $noTargetCount,
            'no_baseline_count' => $noBaselineCount,
            'incomplete_count' => $incompleteCount,
            'pending_data_count' => $pendingDataCount,
            'avg_progress' => round($avgProgress, 1),
            'target_coverage_pct' => $targetCoveragePct,
            'total_baseline_emission' => $totalBaselineEmission,
            'total_current_emission' => $totalCurrentEmission,
            'avg_reduction' => round($avgReduction, 2),
            'active_target_count' => $activeTargetCount,
        ];
    }

    private function calculateLandMetrics(
        Land $land,
        int $year,
        int $previousYear,
        array $categories
    ): Land {
        $baseline = $land->baseline_emission !== null ? (float) $land->baseline_emission : null;
        $current = $land->current_emission !== null ? (float) $land->current_emission : null;
        $target = $land->target_pengurangan_emisi !== null
            ? (float) $land->target_pengurangan_emisi
            : null;

        $reduction = null;
        $progress = null;
        $targetCap = null;
        $gap = null;
        $statusCode = '';
        $statusLabel = '';
        $statusDescription = '';

        if ($baseline !== null && $baseline > 0 && $target !== null && $target >= 0) {
            $targetCap = $baseline * (1 - ($target / 100));
        }

        if ($baseline !== null && $baseline > 0 && $current !== null) {
            $reduction = (($baseline - $current) / $baseline) * 100;
        }

        if ($baseline === null || $baseline <= 0) {
            $statusCode = 'no_baseline';
            $statusLabel = 'Belum Ada Baseline';
            $statusDescription = 'Data tahun baseline belum tersedia atau tidak valid.';
            $reduction = null;
            $progress = null;
            $targetCap = null;
            $gap = null;
        } elseif ($current === null) {
            $statusCode = 'incomplete';
            $statusLabel = 'Data Emisi Belum Tersedia';
            $statusDescription = 'Belum ada data emisi pada tahun monitoring yang dipilih.';
            $reduction = null;
            $progress = null;
            $gap = null;
        } elseif ($target === null) {
            $statusCode = 'no_target';
            $statusLabel = 'Belum Ada Target';
            $statusDescription = 'Lahan ini belum memiliki target pengurangan emisi.';
            $progress = null;
            $gap = null;
        } elseif ($target <= 0.0) {
            $statusCode = 'zero_target';
            $statusLabel = 'Target 0% (Tanpa Pengurangan)';
            $statusDescription = 'Target ditetapkan 0%, tidak ada pengurangan yang ditargetkan.';
            $progress = 0.0;
            $gap = null;
        } elseif ($reduction <= 0.0) {
            $statusCode = 'not_achieved';
            $statusLabel = 'Belum Tercapai';
            $statusDescription = 'Belum ada reduksi emisi (emisi naik atau tetap).';
            $progress = 0.0;
            $gap = $target - $reduction;
        } elseif ($reduction >= $target) {
            $statusCode = 'achieved';
            $statusLabel = 'Target Tercapai';
            $statusDescription = 'Pengurangan emisi sudah memenuhi atau melampaui target.';
            $progress = 100.0;
            $gap = $target - $reduction;
        } else {
            $statusCode = 'in_progress';
            $statusLabel = 'Dalam Progres';
            $statusDescription = 'Sudah ada pengurangan emisi, tetapi belum mencapai target.';
            $progress = max(0.0, min(100.0, ($reduction / $target) * 100));
            $gap = $target - $reduction;
        }

        $land->baseline_emission = $baseline;
        $land->current_emission = $current;
        $land->reduction_percentage = $reduction;
        $land->progress_percentage = $progress;
        $land->target_cap = $targetCap;
        $land->gap_percentage = $gap;
        $land->status_code = $statusCode;
        $land->status_label = $statusLabel;
        $land->status_description = $statusDescription;
        $land->emission_breakdown = $this->buildCategoryBreakdown(
            $land,
            $year,
            $previousYear,
            $categories
        );

        return $land;
    }

    private function buildCategoryBreakdown(
        Land $land,
        int $year,
        int $previousYear,
        array $categories
    ): array {
        $emissions = $land->emissions ?? collect();

        $baselineEmissions = $emissions->filter(
            fn ($emission) => $emission->tanggal_aktivitas
                && $emission->tanggal_aktivitas->year === $previousYear
        );

        $currentEmissions = $emissions->filter(
            fn ($emission) => $emission->tanggal_aktivitas
                && $emission->tanggal_aktivitas->year === $year
        );

        $items = [];

        foreach ($categories as $slug => $meta) {
            $baselineSum = (float) $baselineEmissions
                ->where('kategori_aktivitas', $slug)
                ->sum('total_emisi_kotor');

            $currentSum = (float) $currentEmissions
                ->where('kategori_aktivitas', $slug)
                ->sum('total_emisi_kotor');

            $items[$slug] = [
                'label' => $meta['label'] ?? ucfirst($slug),
                'is_sink' => $slug === 'penyerapan',
                'baseline' => $baselineSum,
                'current' => $currentSum,
                'difference' => $currentSum - $baselineSum,
            ];
        }

        return $items;
    }
}
