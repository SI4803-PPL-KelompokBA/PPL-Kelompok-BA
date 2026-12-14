<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\Land;
use App\Models\Period;
use App\Models\Report;
use App\Services\ReportBuilder;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /** Auditor tidak boleh melihat laporan yang masih draft. */
    private const VISIBLE = ['menunggu_audit', 'revisi', 'disetujui'];

    public const STATUS_LABEL = [
        'menunggu_audit' => 'Menunggu audit',
        'revisi'         => 'Perlu revisi',
        'disetujui'      => 'Disetujui',
    ];

    public function index(Request $request)
    {
        $reports = Report::with(['land', 'period'])
            ->whereIn('status_audit', self::VISIBLE)
            ->when($request->status, fn ($q, $v) => $q->where('status_audit', $v))
            ->when($request->land_id, fn ($q, $v) => $q->where('land_id', $v))
            ->when($request->period_id, fn ($q, $v) => $q->where('period_id', $v))
            ->orderByRaw("status_audit = 'menunggu_audit' desc")
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('auditor.reports.index', [
            'reports'  => $reports,
            'lands'    => Land::orderBy('nama_lahan')->get(),
            'periods'  => Period::orderByDesc('tanggal_mulai')->get(),
            'statuses' => self::STATUS_LABEL,
        ]);
    }

    public function show(Report $report, ReportBuilder $builder)
    {
        abort_unless(in_array($report->status_audit, self::VISIBLE, true), 404);

        $report->load(['land', 'period']);

        return view('auditor.reports.show', [
            'report' => $report,
            'detail' => $builder->build($report),
            'statuses' => self::STATUS_LABEL,
        ]);
    }
}