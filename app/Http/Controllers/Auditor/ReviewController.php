<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Models\User;
use App\Notifications\ReportReviewedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class ReviewController extends Controller
{
    /**
     * Menyetujui laporan yang sedang menunggu audit.
     */
    public function approve(Request $request, Report $report): RedirectResponse
    {
        $data = $request->validate([
            'catatan_auditor' => ['nullable', 'string', 'max:2000'],
        ], [
            'catatan_auditor.string' => 'Catatan Auditor harus berupa teks.',
            'catatan_auditor.max' => 'Catatan Auditor maksimal 2000 karakter.',
        ]);

        if ($report->status_audit !== 'menunggu_audit') {
            return back()->withErrors([
                'aksi' => 'Laporan ini sudah diproses atau tidak sedang menunggu audit.',
            ]);
        }

        DB::transaction(function () use ($report, $data) {
            $report->forceFill([
                'status_audit' => 'disetujui',
                'tanggal_audit' => now()->toDateString(),
                'catatan_auditor' => $data['catatan_auditor'] ?? null,
            ])->save();
        });

        $this->notifyEsgOfficers($report);

        return back()->with('success', 'Laporan berhasil disetujui.');
    }

    /**
     * Meminta revisi laporan yang sedang menunggu audit.
     */
    public function revise(Request $request, Report $report): RedirectResponse
    {
        $data = $request->validate([
            'catatan_auditor' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'catatan_auditor.required' => 'Catatan revisi wajib diisi.',
            'catatan_auditor.string' => 'Catatan revisi harus berupa teks.',
            'catatan_auditor.min' => 'Catatan revisi minimal 10 karakter.',
            'catatan_auditor.max' => 'Catatan revisi maksimal 2000 karakter.',
        ]);

        if ($report->status_audit !== 'menunggu_audit') {
            return back()->withErrors([
                'aksi' => 'Laporan ini sudah diproses atau tidak sedang menunggu audit.',
            ]);
        }

        DB::transaction(function () use ($report, $data) {
            $report->forceFill([
                'status_audit' => 'revisi',
                'tanggal_audit' => now()->toDateString(),
                'catatan_auditor' => $data['catatan_auditor'],
            ])->save();
        });

        $this->notifyEsgOfficers($report);

        return back()->with('success', 'Permintaan revisi berhasil dikirim kepada ESG Officer.');
    }

    /**
     * Mengirim notifikasi hasil audit kepada seluruh ESG Officer.
     */
    private function notifyEsgOfficers(Report $report): void
    {
        $users = User::where('role', User::ROLE_ESG)->get();

        Notification::send(
            $users,
            new ReportReviewedNotification($report)
        );
    }
}
