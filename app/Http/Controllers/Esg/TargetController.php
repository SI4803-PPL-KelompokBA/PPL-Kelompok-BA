<?php

namespace App\Http\Controllers\Esg;

use App\Http\Controllers\Controller;
use App\Models\Land;
use App\Services\LandTargetMetrics;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TargetController extends Controller
{
    public function __construct(private LandTargetMetrics $targetMetrics)
    {
    }

    /**
     * Menampilkan halaman monitoring dan simulasi target pengurangan emisi.
     */
    public function index(Request $request): View
    {
        $year = (int) $request->query('year', now()->year);
        $year = max(2000, min($year, (int) now()->year + 10));
        $previousYear = $year - 1;
        $categories = config('cbam.kategori', []);
        $lands = $this->targetMetrics->forYear($year);
        $summary = $this->targetMetrics->summaryStatistics($lands);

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

}
