<?php

namespace App\Http\Controllers\Esg;

use App\Http\Controllers\Controller;
use App\Models\Land;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class TargetController extends Controller
{
    /**
     * Menampilkan halaman monitoring dan simulasi target pengurangan emisi.
     */
    public function index(Request $request): View
    {
        $year = (int) $request->query('year', now()->year);
        $year = max(2000, min($year, (int) now()->year + 10));
        $previousYear = $year - 1;

        $categories = config('cbam.kategori', []);

        $startDate = "{$previousYear}-01-01";
        $endDate = "{$year}-12-31";

        $lands = Land::query()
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
            ->get()
            ->map(function (Land $land) use ($year, $previousYear, $categories) {
                return $this->calculateLandMetrics($land, $year, $previousYear, $categories);
            });

        $summary = $this->calculateSummaryStatistics($lands);

        return view('esg.targets.index', compact(
            'lands',
            'year',
            'previousYear',
            'categories',
            'summary'
        ));
    }

    /**
     * Menyimpan target baru atau memperbarui target pengurangan emisi lahan.
     */
    public function update(Request $request, Land $land): RedirectResponse
    {
        $validated = $request->validateWithBag(
            'target_' . $land->id,
            [
                'target_pengurangan_emisi' => [
                    'required',
                    'numeric',
                    'gte:0',
                    'lte:100',
                ],
                'year' => [
                    'nullable',
                    'integer',
                    'min:2000',
                    'max:' . (now()->year + 10),
                ],
            ],
            [
                'target_pengurangan_emisi.required' => 'Target pengurangan emisi wajib diisi.',
                'target_pengurangan_emisi.numeric' => 'Target harus berupa angka.',
                'target_pengurangan_emisi.gte' => 'Target minimal 0%.',
                'target_pengurangan_emisi.lte' => 'Target maksimal 100%.',
            ]
        );

        $land->update([
            'target_pengurangan_emisi' => (float) $validated['target_pengurangan_emisi'],
        ]);

        return redirect()
            ->route('esg.targets.index', [
                'year' => $validated['year'] ?? now()->year,
            ])
            ->with('success', 'Target pengurangan emisi untuk ' . $land->nama_lahan . ' berhasil disimpan.');
    }

    /**
     * Menghapus (mengosongkan) target pengurangan emisi lahan.
     * Data kebun dan histori emisi tetap dipertahankan.
     */
    public function destroy(Request $request, Land $land): RedirectResponse
    {
        $land->update([
            'target_pengurangan_emisi' => null,
        ]);

        return redirect()
            ->route('esg.targets.index', [
                'year' => $request->input('year', now()->year),
            ])
            ->with('success', 'Target pengurangan emisi untuk ' . $land->nama_lahan . ' berhasil dihapus.');
    }

    /**
     * Menghitung metrik dekarbonisasi untuk setiap lahan sesuai urutan prioritas kondisi.
     */
    private function calculateLandMetrics(
        Land $land,
        int $year,
        int $previousYear,
        array $categories
    ): Land {
        $baseline = $land->baseline_emission !== null ? (float) $land->baseline_emission : null;
        $current = $land->current_emission !== null ? (float) $land->current_emission : null;
        $target = $land->target_pengurangan_emisi !== null ? (float) $land->target_pengurangan_emisi : null;

        $reduction = null;
        $progress = null;
        $targetCap = null;
        $gap = null;
        $statusCode = '';
        $statusLabel = '';
        $statusDescription = '';

        // Hitung batas emisi maksimal (Target Cap) jika baseline dan target valid
        if ($baseline !== null && $baseline > 0 && $target !== null && $target >= 0) {
            $targetCap = $baseline * (1 - ($target / 100));
        }

        // Hitung reduksi aktual jika baseline dan data aktual tersedia
        if ($baseline !== null && $baseline > 0 && $current !== null) {
            $reduction = (($baseline - $current) / $baseline) * 100;
        }

        // EVALUASI URUTAN PRIORITAS KONDISI STATUS:
        // 1. Periksa ketersediaan baseline
        if ($baseline === null || $baseline <= 0) {
            $statusCode = 'no_baseline';
            $statusLabel = 'Belum Ada Baseline';
            $statusDescription = 'Data tahun baseline belum tersedia atau tidak valid.';
            $reduction = null;
            $progress = null;
            $targetCap = null;
            $gap = null;
        }
        // 2. Periksa ketersediaan data aktual
        elseif ($current === null) {
            $statusCode = 'incomplete';
            $statusLabel = 'Data Emisi Belum Tersedia';
            $statusDescription = 'Belum ada data emisi pada tahun monitoring yang dipilih.';
            $reduction = null;
            $progress = null;
            $gap = null;
        }
        // 3. Periksa apakah target NULL
        elseif ($target === null) {
            $statusCode = 'no_target';
            $statusLabel = 'Belum Ada Target';
            $statusDescription = 'Lahan ini belum memiliki target pengurangan emisi.';
            $progress = null;
            $gap = null;
        }
        // 4. Periksa apakah target bernilai 0
        elseif ($target <= 0.0) {
            $statusCode = 'zero_target';
            $statusLabel = 'Target 0% (Tanpa Pengurangan)';
            $statusDescription = 'Target ditetapkan 0%, tidak ada pengurangan yang ditargetkan.';
            $progress = 0.0;
            $gap = null;
        }
        // 5. Periksa apakah reduksi aktual <= 0 (emisi naik atau tetap)
        elseif ($reduction <= 0.0) {
            $statusCode = 'not_achieved';
            $statusLabel = 'Belum Tercapai';
            $statusDescription = 'Belum ada reduksi emisi (emisi naik atau tetap).';
            $progress = 0.0;
            $gap = $target - $reduction;
        }
        // 6. Periksa apakah reduksi aktual >= target
        elseif ($reduction >= $target) {
            $statusCode = 'achieved';
            $statusLabel = 'Target Tercapai';
            $statusDescription = 'Pengurangan emisi sudah memenuhi atau melampaui target.';
            $progress = 100.0;
            $gap = $target - $reduction;
        }
        // 7. Selain kondisi tersebut: Dalam Progres
        else {
            $statusCode = 'in_progress';
            $statusLabel = 'Dalam Progres';
            $statusDescription = 'Sudah ada pengurangan emisi, tetapi belum mencapai target.';
            $progress = max(0.0, min(100.0, ($reduction / $target) * 100));
            $gap = $target - $reduction;
        }

        // Breakdown emisi per kategori dari data Inputter
        $breakdown = $this->buildCategoryBreakdown($land, $year, $previousYear, $categories);

        $land->baseline_emission = $baseline;
        $land->current_emission = $current;
        $land->reduction_percentage = $reduction;
        $land->progress_percentage = $progress;
        $land->target_cap = $targetCap;
        $land->gap_percentage = $gap;
        $land->status_code = $statusCode;
        $land->status_label = $statusLabel;
        $land->status_description = $statusDescription;
        $land->emission_breakdown = $breakdown;

        return $land;
    }

    /**
     * Menyusun rincian kontribusi per kategori aktivitas emisi.
     */
    private function buildCategoryBreakdown(
        Land $land,
        int $year,
        int $previousYear,
        array $categories
    ): array {
        $emissions = $land->emissions ?? collect();

        $baselineEmissions = $emissions->filter(function ($e) use ($previousYear) {
            return $e->tanggal_aktivitas && $e->tanggal_aktivitas->year === $previousYear;
        });

        $currentEmissions = $emissions->filter(function ($e) use ($year) {
            return $e->tanggal_aktivitas && $e->tanggal_aktivitas->year === $year;
        });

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
                'is_sink' => ($slug === 'penyerapan'),
                'baseline' => $baselineSum,
                'current' => $currentSum,
                'difference' => $currentSum - $baselineSum,
            ];
        }

        return $items;
    }

    /**
     * Menghitung ringkasan statistik pemantauan.
     */
    private function calculateSummaryStatistics(Collection $lands): array
    {
        $totalLands = $lands->count();

        $withTarget = $lands->filter(fn (Land $l) => $l->target_pengurangan_emisi !== null);
        $totalTargets = $withTarget->count();

        $achievedCount = $lands->where('status_code', 'achieved')->count();
        $inProgressCount = $lands->where('status_code', 'in_progress')->count();
        $notAchievedCount = $lands->where('status_code', 'not_achieved')->count();
        $zeroTargetCount = $lands->where('status_code', 'zero_target')->count();
        $noTargetCount = $lands->where('status_code', 'no_target')->count();
        $noBaselineCount = $lands->where('status_code', 'no_baseline')->count();
        $incompleteCount = $lands->where('status_code', 'incomplete')->count();

        $pendingDataCount = $noBaselineCount + $incompleteCount + $noTargetCount + $zeroTargetCount;

        // Rata-rata progres hanya dihitung dari lahan yang sedang dievaluasi (target > 0 dan data lengkap)
        $evaluableLands = $lands->filter(function (Land $l) {
            return in_array($l->status_code, ['achieved', 'in_progress', 'not_achieved']);
        });

        $avgProgress = $evaluableLands->isNotEmpty()
            ? (float) $evaluableLands->avg('progress_percentage')
            : 0.0;

        $targetCoveragePct = $totalLands > 0
            ? round(($totalTargets / $totalLands) * 100, 1)
            : 0.0;

        // Card 1: Total Emisi Baseline dari seluruh lahan valid (> 0)
        $totalBaselineEmission = (float) $lands->filter(fn (Land $l) => $l->baseline_emission !== null && $l->baseline_emission > 0)->sum('baseline_emission');

        // Card 2: Total Emisi Aktual pada tahun monitoring terpilih
        $totalCurrentEmission = (float) $lands->filter(fn (Land $l) => $l->current_emission !== null)->sum('current_emission');

        // Card 3: Rata-rata Pengurangan Emisi Aktual
        $landsWithReduction = $lands->filter(fn (Land $l) => $l->reduction_percentage !== null);
        $avgReduction = $landsWithReduction->isNotEmpty()
            ? (float) $landsWithReduction->avg('reduction_percentage')
            : 0.0;

        // Card 4: Total Lahan dengan Target Aktif (> 0%)
        $activeTargetCount = $lands->filter(fn (Land $l) => $l->target_pengurangan_emisi !== null && $l->target_pengurangan_emisi > 0)->count();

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
}
