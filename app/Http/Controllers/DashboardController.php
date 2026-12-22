<?php

namespace App\Http\Controllers;

use App\Models\Emission;
use App\Models\Land;
use App\Models\LandCarbonData;
use App\Models\Period;
use App\Services\LandTargetMetrics;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class DashboardController extends Controller
{
    public function __invoke(Request $request, LandTargetMetrics $targetMetrics)
    {
        $role = $request->user()->role;

        if ($role === 'data_inputter') {
            $lands = Land::with([
                'emissions',
                'landCarbonData',
            ])->get();

            $totalEmisi = Emission::sum('total_emisi_kotor');

            $totalAktivitas = Emission::count();

            $totalPenyerapan = LandCarbonData::count();

            $totalLuas = Land::sum('luas_area');

            $perKategori = Emission::selectRaw(
                'kategori_aktivitas, COUNT(*) as jumlah, SUM(total_emisi_kotor) as total'
            )
                ->groupBy('kategori_aktivitas')
                ->get()
                ->keyBy('kategori_aktivitas');

            $totalLahan = $lands->count();

            return view('inputter.dashboard', compact(
                'role',
                'lands',
                'totalEmisi',
                'totalAktivitas',
                'totalPenyerapan',
                'totalLuas',
                'perKategori',
                'totalLahan'
            ));
        }

        abort_unless(in_array($role, ['esg_officer', 'auditor'], true), 403);

        $hasPeriodsTable = Schema::hasTable('periods');

        $rules = [
            'year' => [
                'nullable',
                'integer',
                'min:2000',
                'max:' . (now()->year + 10),
            ],
            'land_id' => ['nullable', 'integer', 'exists:lands,id'],
        ];

        if ($role === 'auditor') {
            $rules['period_id'] = $hasPeriodsTable
                ? ['nullable', 'integer', 'exists:periods,id']
                : ['nullable', 'integer'];
        }

        $filters = $request->validate($rules);
        $year = (int) ($filters['year'] ?? now()->year);
        $landId = isset($filters['land_id']) ? (int) $filters['land_id'] : null;
        $periodId = isset($filters['period_id']) ? (int) $filters['period_id'] : null;

        $yearStart = "{$year}-01-01";
        $yearEnd = "{$year}-12-31";

        $periods = $hasPeriodsTable
            ? Period::query()
                ->whereDate('tanggal_mulai', '<=', $yearEnd)
                ->whereDate('tanggal_selesai', '>=', $yearStart)
                ->orderBy('tanggal_mulai')
                ->get()
            : collect();

        if ($periodId && !$periods->contains('id', $periodId)) {
            throw ValidationException::withMessages([
                'period_id' => 'Periode yang dipilih tidak berada dalam tahun monitoring.',
            ]);
        }

        $selectedPeriod = $periodId
            ? $periods->firstWhere('id', $periodId)
            : null;

        $targetLands = $targetMetrics->forYear($year, $landId);
        $targetSummary = $targetMetrics->summaryStatistics($targetLands);
        $landOptions = Land::query()->orderBy('nama_lahan')->get(['id', 'nama_lahan']);

        $periodMetrics = $this->periodMetrics($periods, $year, $landId);
        if ($selectedPeriod) {
            $periodMetrics = $periodMetrics
                ->where('id', $selectedPeriod->id)
                ->values();
        }

        $scopeStart = $selectedPeriod
            ? max($selectedPeriod->tanggal_mulai->toDateString(), $yearStart)
            : $yearStart;
        $scopeEnd = $selectedPeriod
            ? min($selectedPeriod->tanggal_selesai->toDateString(), $yearEnd)
            : $yearEnd;

        $emissionTotals = Emission::query()
            ->whereBetween('tanggal_aktivitas', [$scopeStart, $scopeEnd])
            ->when($landId, fn ($query) => $query->where('land_id', $landId))
            ->selectRaw('COUNT(*) as total_activities')
            ->selectRaw('COALESCE(SUM(CASE WHEN total_emisi_kotor > 0 THEN total_emisi_kotor ELSE 0 END), 0) as gross_emissions')
            ->selectRaw('COALESCE(SUM(CASE WHEN total_emisi_kotor < 0 THEN ABS(total_emisi_kotor) ELSE 0 END), 0) as carbon_removal')
            ->selectRaw('COALESCE(SUM(total_emisi_kotor), 0) as net_emissions')
            ->first();

        $ranking = $this->landRanking(
            $targetLands,
            $selectedPeriod,
            $landId,
            $yearStart,
            $yearEnd
        );

        $evaluableCount = $targetSummary['achieved_count']
            + $targetSummary['in_progress_count']
            + $targetSummary['not_achieved_count'];

        $targetReduction = (float) $targetLands
            ->filter(fn (Land $land) => $land->baseline_emission !== null
                && $land->baseline_emission > 0
                && $land->target_pengurangan_emisi !== null)
            ->sum(fn (Land $land) => (float) $land->baseline_emission
                * (float) $land->target_pengurangan_emisi / 100);

        $stats = [
            'total_lands' => $targetLands->count(),
            'gross_emissions' => (float) $emissionTotals->gross_emissions,
            'carbon_removal' => (float) $emissionTotals->carbon_removal,
            'net_emissions' => (float) $emissionTotals->net_emissions,
            'total_activities' => (int) $emissionTotals->total_activities,
            'periods_with_data' => $periodMetrics->where('jumlah_entri', '>', 0)->count(),
            'target_reduction' => $targetReduction,
            'target_progress' => $evaluableCount > 0
                ? (float) $targetSummary['avg_progress']
                : null,
            'achieved_count' => $targetSummary['achieved_count'],
            'not_achieved_count' => $targetSummary['in_progress_count']
                + $targetSummary['not_achieved_count'],
            'unevaluable_count' => $targetSummary['pending_data_count'],
        ];

        $periodChart = $periodMetrics->map(fn (Period $period) => [
            'label' => $period->nama,
            'emissions' => $period->total_emisi,
            'removal' => $period->total_serapan,
            'net' => $period->net_emisi,
            'reduction' => $period->persentase_reduksi,
        ])->values();

        $comparisonChart = $ranking->map(fn (array $land) => [
            'label' => $land['nama_lahan'],
            'emissions' => $land['net_emissions'],
            'target_cap' => $land['target_cap'],
        ])->values();

        $landRows = $targetLands;
        $highestLand = $ranking->firstWhere('has_data', true);
        $lowestLand = $ranking
            ->where('has_data', true)
            ->sortBy('net_emissions')
            ->first();

        $viewData = compact(
            'year',
            'landId',
            'periodId',
            'selectedPeriod',
            'periods',
            'landOptions',
            'targetLands',
            'targetSummary',
            'stats',
            'periodChart',
            'comparisonChart',
            'landRows',
            'ranking',
            'highestLand',
            'lowestLand'
        );

        if ($role === 'esg_officer') {
            return view('Esg.dashboard', $viewData);
        }

        $landPeriodRows = $this->landPeriodRows(
            $periodMetrics,
            $targetLands,
            $landId,
            $yearStart,
            $yearEnd
        );

        return view('auditor.dashboard', $viewData + [
            'landPeriodRows' => $landPeriodRows,
        ]);
    }

    private function periodMetrics($periods, int $year, ?int $landId)
    {
        $yearStart = "{$year}-01-01";
        $yearEnd = "{$year}-12-31";
        $previousNet = null;

        return $periods->map(function (Period $period) use (
            $yearStart,
            $yearEnd,
            $landId,
            &$previousNet
        ) {
            $start = max(Carbon::parse($period->tanggal_mulai)->toDateString(), $yearStart);
            $end = min(Carbon::parse($period->tanggal_selesai)->toDateString(), $yearEnd);

            $totals = $period->emissionsQuery($landId)
                ->whereBetween('tanggal_aktivitas', [$start, $end])
                ->selectRaw('COUNT(*) as jumlah_entri')
                ->selectRaw('COALESCE(SUM(CASE WHEN total_emisi_kotor > 0 THEN total_emisi_kotor ELSE 0 END), 0) as total_emisi')
                ->selectRaw('COALESCE(SUM(CASE WHEN total_emisi_kotor < 0 THEN ABS(total_emisi_kotor) ELSE 0 END), 0) as total_serapan')
                ->first();

            $period->jumlah_entri = (int) $totals->jumlah_entri;
            $period->total_emisi = (float) $totals->total_emisi;
            $period->total_serapan = (float) $totals->total_serapan;
            $period->net_emisi = $period->total_emisi - $period->total_serapan;
            $period->persentase_reduksi = $previousNet !== null && $previousNet > 0
                ? (($previousNet - $period->net_emisi) / $previousNet) * 100
                : null;

            $previousNet = $period->net_emisi;

            return $period;
        });
    }

    private function landRanking(
        $targetLands,
        ?Period $selectedPeriod,
        ?int $landId,
        string $yearStart,
        string $yearEnd
    ) {
        $periodTotals = collect();

        if ($selectedPeriod) {
            $start = max(Carbon::parse($selectedPeriod->tanggal_mulai)->toDateString(), $yearStart);
            $end = min(Carbon::parse($selectedPeriod->tanggal_selesai)->toDateString(), $yearEnd);
            $periodTotals = $selectedPeriod->emissionsQuery($landId)
                ->whereBetween('tanggal_aktivitas', [$start, $end])
                ->selectRaw('land_id, COUNT(*) as jumlah_entri, COALESCE(SUM(total_emisi_kotor), 0) as net_emissions')
                ->groupBy('land_id')
                ->get()
                ->keyBy('land_id');
        }

        return $targetLands
            ->map(function (Land $land) use ($selectedPeriod, $periodTotals) {
                if ($selectedPeriod) {
                    $periodTotal = $periodTotals->get($land->id);

                    return [
                        'id' => $land->id,
                        'nama_lahan' => $land->nama_lahan,
                        'net_emissions' => (float) ($periodTotal->net_emissions ?? 0),
                        'target_cap' => null,
                        'has_data' => $periodTotal !== null,
                    ];
                }

                return [
                    'id' => $land->id,
                    'nama_lahan' => $land->nama_lahan,
                    'net_emissions' => (float) ($land->current_emission ?? 0),
                    'target_cap' => $land->target_cap !== null
                        ? (float) $land->target_cap
                        : null,
                    'has_data' => $land->current_emission !== null,
                ];
            })
            ->sortByDesc('net_emissions')
            ->values();
    }

    private function landPeriodRows(
        $periods,
        $targetLands,
        ?int $landId,
        string $yearStart,
        string $yearEnd
    ): array {
        $rows = [];

        foreach ($periods as $period) {
            $start = max(Carbon::parse($period->tanggal_mulai)->toDateString(), $yearStart);
            $end = min(Carbon::parse($period->tanggal_selesai)->toDateString(), $yearEnd);

            $totals = $period->emissionsQuery($landId)
                ->whereBetween('tanggal_aktivitas', [$start, $end])
                ->selectRaw('land_id, COUNT(*) as jumlah_entri')
                ->selectRaw('COALESCE(SUM(CASE WHEN total_emisi_kotor > 0 THEN total_emisi_kotor ELSE 0 END), 0) as total_emisi')
                ->groupBy('land_id')
                ->get()
                ->keyBy('land_id');

            foreach ($targetLands as $land) {
                $total = $totals->get($land->id);

                $rows[] = [
                    'land' => $land,
                    'period' => $period,
                    'total_emisi' => (float) ($total->total_emisi ?? 0),
                    'jumlah_entri' => (int) ($total->jumlah_entri ?? 0),
                    'target_cap' => $land->target_cap !== null
                        ? (float) $land->target_cap
                        : null,
                    'status_label' => $land->status_label,
                    'status_code' => $land->status_code,
                ];
            }
        }

        return $rows;
    }
}
