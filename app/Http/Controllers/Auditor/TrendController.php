<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\Land;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrendController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'land_id' => ['nullable', 'integer', 'exists:lands,id'],
        ]);

        $landId = $request->input('land_id');

        $lands = Land::orderBy('nama_lahan')->get();

        $selectedLand = $landId
            ? Land::findOrFail($landId)
            : null;

        $periods = Period::query()
            ->orderBy('tanggal_mulai')
            ->get();

        $previousNet = null;
        $previousName = null;
        $summary = null;

        foreach ($periods as $period) {
            // Menghitung emisi dan penyerapan berdasarkan periode dan lahan.
            $emissions = $period->emissionsQuery($landId)
                ->selectRaw("
                    COUNT(*) as jumlah_entri,
                    COALESCE(SUM(CASE
                        WHEN total_emisi_kotor > 0
                        THEN total_emisi_kotor ELSE 0
                    END), 0) as total_emisi,
                    COALESCE(SUM(CASE
                        WHEN total_emisi_kotor < 0
                        THEN ABS(total_emisi_kotor) ELSE 0
                    END), 0) as total_serapan
                ")
                ->first();

            $period->total_emisi = (float) $emissions->total_emisi;
            $period->total_serapan = (float) $emissions->total_serapan;
            $period->net_emisi = $period->total_emisi - $period->total_serapan;
            $period->jumlah_entri = (int) $emissions->jumlah_entri;

            // Mengambil laporan sesuai periode dan filter lahan.
            $reports = $period->reports()
                ->when(
                    $landId,
                    fn ($query) => $query->where('land_id', $landId)
                );

            // Menghitung total produksi.
            $period->total_produksi = (float) (clone $reports)
                ->sum('total_produksi_kg');

            // Menghitung intensitas emisi.
            $period->intensitas = $period->total_produksi > 0
                ? $period->net_emisi / $period->total_produksi
                : null;

            // Menentukan status laporan.
            $statuses = (clone $reports)->pluck('status_audit');

            if ($statuses->isEmpty()) {
                $period->status_laporan = 'belum ada';
            } elseif ($statuses->contains('menunggu_audit')) {
                $period->status_laporan = 'menunggu';
            } elseif ($statuses->contains('disetujui')) {
                $period->status_laporan = 'disetujui';
            } elseif ($statuses->contains('revisi')) {
                $period->status_laporan = 'revisi';
            } else {
                $period->status_laporan = 'draft';
            }

            // Menghitung persentase reduksi dibanding periode sebelumnya.
            if ($previousNet !== null && $previousNet > 0) {
                $period->persentase_reduksi =
                    (($previousNet - $period->net_emisi) / $previousNet) * 100;
            } else {
                $period->persentase_reduksi = null;
            }

            // Mengambil target pengurangan dari lahan yang dipilih.
            $period->target_pengurangan_emisi = $selectedLand
                && $selectedLand->target_pengurangan_emisi !== null
                    ? (float) $selectedLand->target_pengurangan_emisi
                    : null;

            // Menentukan pencapaian target.
            // null berarti belum dapat dihitung.
            if (
                $period->persentase_reduksi !== null
                && $period->target_pengurangan_emisi !== null
            ) {
                $period->target_tercapai =
                    $period->persentase_reduksi >= $period->target_pengurangan_emisi;
            } else {
                $period->target_tercapai = null;
            }

            // Membuat ringkasan tren jika reduksi dapat dihitung.
            if ($period->persentase_reduksi !== null) {
                $summary = [
                    'persentase' => $period->persentase_reduksi,
                    'periode_sebelumnya' => $previousName,
                    'periode_sekarang' => $period->nama,
                ];
            }

            $previousNet = $period->net_emisi;
            $previousName = $period->nama;
        }

        return view('auditor.trends.index', compact(
            'periods',
            'lands',
            'selectedLand',
            'landId',
            'summary'
        ));
    }
}
