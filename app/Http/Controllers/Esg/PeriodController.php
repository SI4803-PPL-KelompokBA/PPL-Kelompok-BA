<?php

namespace App\Http\Controllers\Esg;

use App\Http\Controllers\Controller;
use App\Models\Period;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PeriodController extends Controller
{
    public function index(): View
    {
        $periods = Period::query()
            ->withCount('reports')
            ->orderByDesc('tanggal_mulai')
            ->paginate(15);

        foreach ($periods as $period) {
            $emissions = $period->emissionsQuery()
                ->selectRaw("
                    COUNT(*) as jumlah_entri,
                    COALESCE(SUM(CASE WHEN total_emisi_kotor > 0
                        THEN total_emisi_kotor ELSE 0 END), 0) as total_emisi,
                    COALESCE(SUM(CASE WHEN total_emisi_kotor < 0
                        THEN ABS(total_emisi_kotor) ELSE 0 END), 0) as penyerapan
                ")
                ->first();

            $period->jumlah_entri = $emissions->jumlah_entri;
            $period->total_emisi = $emissions->total_emisi;
            $period->penyerapan = $emissions->penyerapan;
            $period->net_emisi = $period->total_emisi - $period->penyerapan;
        }

        return view('esg.periods.index', compact('periods'));
    }

    public function create(): View
    {
        return view('esg.periods.create', [
            'period' => new Period(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        Period::create($data);

        return redirect()
            ->route('esg.periods.index')
            ->with('success', 'Periode pelaporan berhasil ditambahkan.');
    }

    public function edit(Period $period): View
    {
        return view('esg.periods.edit', compact('period'));
    }

    public function update(Request $request, Period $period): RedirectResponse
    {
        if ($period->reports()->exists()) {
            return back()->withErrors([
                'periode' => 'Tanggal periode tidak dapat diubah karena sudah memiliki laporan.',
            ]);
        }

        $data = $this->validated($request, $period);

        $period->update($data);

        return redirect()
            ->route('esg.periods.index')
            ->with('success', 'Periode pelaporan berhasil diperbarui.');
    }

    public function destroy(Period $period): RedirectResponse
    {
        if (
            $period->reports()->exists()
            || $period->emissionsQuery()->exists()
        ) {
            return redirect()
                ->route('esg.periods.index')
                ->withErrors([
                    'hapus' => 'Periode tidak dapat dihapus karena sudah memiliki data emisi atau laporan.',
                ]);
        }

        $period->delete();

        return redirect()
            ->route('esg.periods.index')
            ->with('success', 'Periode pelaporan berhasil dihapus.');
    }

    public function toggle(Period $period): RedirectResponse
    {
        if ($period->status === 'terbuka') {
            $period->update(['status' => 'ditutup']);
        } else {
            $adaLaporanAktif = $period->reports()
                ->whereIn('status_audit', ['menunggu_audit', 'disetujui'])
                ->exists();

            if ($adaLaporanAktif) {
                return back()->withErrors([
                    'status' => 'Periode tidak dapat dibuka kembali karena memiliki laporan yang sedang menunggu audit atau sudah disetujui.',
                ]);
            }

            $period->update(['status' => 'terbuka']);
        }

        return back()->with(
            'success',
            'Status periode berhasil diperbarui.'
        );
    }

    private function validated(
        Request $request,
        ?Period $period = null
    ): array {
        $data = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('periods', 'nama')->ignore($period?->id),
            ],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
            'status' => [
                'required',
                Rule::in(['terbuka', 'ditutup']),
            ],
        ], [
            'nama.required' => 'Nama periode wajib diisi.',
            'nama.max' => 'Nama periode maksimal 100 karakter.',
            'nama.unique' => 'Nama periode sudah digunakan.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            'status.required' => 'Status periode wajib dipilih.',
            'status.in' => 'Status periode tidak valid.',
        ]);

        $bentrok = Period::query()
            ->where('id', '!=', $period?->id ?? 0)
            ->whereDate('tanggal_mulai', '<=', $data['tanggal_selesai'])
            ->whereDate('tanggal_selesai', '>=', $data['tanggal_mulai'])
            ->exists();

        if ($bentrok) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'tanggal_mulai' => 'Rentang tanggal periode bertabrakan dengan periode lain.',
            ]);
        }

        return $data;
    }
}
