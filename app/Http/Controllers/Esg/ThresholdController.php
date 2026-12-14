<?php

namespace App\Http\Controllers\Esg;

use App\Http\Controllers\Controller;
use App\Models\Land;
use Illuminate\Http\Request;

class ThresholdController extends Controller
{
    public function index()
    {
        $year = now()->year;

        $lands = Land::withSum([
            'emissions as total_emisi_tahun_ini' => function ($query) use ($year) {
                $query->whereYear('tanggal_aktivitas', $year)
                    ->where('total_emisi_kotor', '>', 0);
            }
        ], 'total_emisi_kotor')
            ->orderBy('nama_lahan')
            ->get();

        foreach ($lands as $land) {
            $total = (float) ($land->total_emisi_tahun_ini ?? 0);
            $threshold = $land->batas_emisi_maksimal;

            $land->persentase_emisi = $threshold !== null && (float) $threshold > 0
                ? ($total / (float) $threshold) * 100
                : null;

            if ($threshold === null) {
                $land->status_ambang = 'Tidak Dipantau';
            } elseif ((float) $threshold == 0) {
                $land->status_ambang = $total > 0 ? 'Terlampaui' : 'Aman';
            } elseif ($land->persentase_emisi > 100) {
                $land->status_ambang = 'Terlampaui';
            } elseif ($land->persentase_emisi >= 80) {
                $land->status_ambang = 'Mendekati';
            } else {
                $land->status_ambang = 'Aman';
            }
        }

        return view('esg.thresholds.index', compact('lands', 'year'));
    }

    public function update(Request $request, Land $land)
    {
        $validated = $request->validate([
            'batas_emisi_maksimal' => ['nullable', 'numeric', 'min:0'],
        ], [
            'batas_emisi_maksimal.numeric' => 'Ambang batas harus berupa angka.',
            'batas_emisi_maksimal.min' => 'Ambang batas tidak boleh kurang dari 0.',
        ]);

        $land->update([
            'batas_emisi_maksimal' => $validated['batas_emisi_maksimal'] ?? null,
        ]);

        return redirect()
            ->route('esg.thresholds.index')
            ->with('success', 'Ambang batas emisi berhasil diperbarui.');
    }
}
