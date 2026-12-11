<?php

namespace App\Http\Controllers\Esg;

use App\Http\Controllers\Controller;
use App\Models\Land;
use App\Models\Period;
use App\Models\Report;
use App\Services\ReportBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    /** Status yang masih boleh diubah ESG Officer. */
    private const EDITABLE = ['draft', 'revisi'];

    private const STATUSES = ['draft', 'menunggu_audit', 'revisi', 'disetujui'];

    public function __construct(private ReportBuilder $builder) {}

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $q      = trim((string) $request->query('q'));

        $reports = Report::with('land')
            ->when(in_array($status, self::STATUSES, true),
                fn ($x) => $x->where('status_audit', $status))
            ->when($q !== '',
                fn ($x) => $x->whereHas('land', fn ($l) => $l->where('nama_lahan', 'like', "%{$q}%")))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = Report::selectRaw('status_audit, COUNT(*) as total')
            ->groupBy('status_audit')
            ->pluck('total', 'status_audit');

        return view('esg.reports.index', compact('reports', 'counts', 'q', 'status'));
    }

    public function create(): View
    {
        return view('esg.reports.create', [
            'lands'   => Land::where('status_operasional', 'aktif')->orderBy('nama_lahan')->get(),
            'periods' => Period::orderByDesc('tanggal_mulai')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'land_id'           => ['required', Rule::exists('lands', 'id')->where('status_operasional', 'aktif')],
            'period_id'         => ['required', 'exists:periods,id'],
            'total_produksi_kg' => ['nullable', 'numeric', 'min:0'],
        ], [
            'land_id.required'          => 'Lahan wajib dipilih.',
            'land_id.exists'            => 'Lahan tidak valid atau tidak aktif.',
            'period_id.required'        => 'Periode wajib dipilih.',
            'period_id.exists'          => 'Periode tidak valid.',
            'total_produksi_kg.numeric' => 'Total produksi harus berupa angka.',
            'total_produksi_kg.min'     => 'Total produksi tidak boleh negatif.',
        ]);

        $period = Period::findOrFail($data['period_id']);

        $duplikat = Report::where('land_id', $data['land_id'])
            ->where(fn ($q) => $q->where('period_id', $period->id)->orWhere('periode_laporan', $period->nama))
            ->exists();

        if ($duplikat) {
            return back()->withInput()->withErrors(['period_id' => 'Laporan untuk lahan dan periode ini sudah ada']);
        }

        if (! $period->emissionsQuery((int) $data['land_id'])->exists()) {
            return back()->withInput()->withErrors(['period_id' => 'Tidak ada entri emisi pada lahan dan periode ini.']);
        }

        $t = $this->builder->totals((int) $data['land_id'], $period);

        $report = new Report();
        $report->forceFill([
            'land_id'                => $data['land_id'],
            'period_id'              => $period->id,
            'periode_laporan'        => $period->nama,
            'total_produksi_kg'      => $data['total_produksi_kg'] ?? null,
            'total_emisi_dihasilkan' => $t['emisi'],
            'total_karbon_diserap'   => $t['serap'],
            'net_emisi'              => $t['net'],
            'status_audit'           => 'draft',
        ])->save();

        return redirect()->route('esg.reports.show', $report)
            ->with('success', 'Laporan berhasil dibuat sebagai draft.');
    }

    public function show(Report $report): View
    {
        return view('esg.reports.show', [
            'report'   => $report->load('land'),
            'data'     => $this->builder->build($report),
            'editable' => $this->editable($report),
        ]);
    }

    public function print(Report $report): View
    {
        return view('esg.reports.print', [
            'report' => $report->load('land'),
            'data'   => $this->builder->build($report),
        ]);
    }

    public function regenerate(Report $report): RedirectResponse
    {
        if (! $this->editable($report)) {
            return back()->withErrors(['aksi' => 'Laporan ini tidak bisa diubah pada status saat ini.']);
        }

        if (! $this->refreshSnapshot($report)) {
            return back()->withErrors(['aksi' => 'Periode laporan tidak ditemukan.']);
        }

        return back()->with('success', 'Snapshot laporan berhasil dihitung ulang.');
    }

    public function submit(Report $report): RedirectResponse
    {
        if (! $this->editable($report)) {
            return back()->withErrors(['aksi' => 'Laporan ini tidak bisa dikirim pada status saat ini.']);
        }

        $period = $report->period_id ? Period::find($report->period_id) : null;

        if (! $period || ! $period->emissionsQuery($report->land_id)->exists()) {
            return back()->withErrors(['aksi' => 'Laporan tidak bisa dikirim karena tidak ada entri emisi.']);
        }

        // Snapshot disegarkan agar yang diterima Auditor sama dengan data terkini.
        $this->refreshSnapshot($report);
        $report->forceFill(['status_audit' => 'menunggu_audit'])->save();

        return back()->with('success', 'Laporan berhasil dikirim ke Auditor.');
    }

    public function destroy(Report $report): RedirectResponse
    {
        if ($report->status_audit !== 'draft') {
            return back()->withErrors(['aksi' => 'Hanya laporan berstatus draft yang bisa dihapus.']);
        }

        $report->delete();

        return redirect()->route('esg.reports.index')->with('success', 'Laporan berhasil dihapus.');
    }

    private function editable(Report $report): bool
    {
        return in_array($report->status_audit, self::EDITABLE, true);
    }

    private function refreshSnapshot(Report $report): bool
    {
        $period = $report->period_id ? Period::find($report->period_id) : null;
        if (! $period) {
            return false;
        }

        $t = $this->builder->totals($report->land_id, $period);

        $report->forceFill([
            'total_emisi_dihasilkan' => $t['emisi'],
            'total_karbon_diserap'   => $t['serap'],
            'net_emisi'              => $t['net'],
        ])->save();

        return true;
    }
}