<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReportReviewedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Report $report
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $disetujui = $this->report->status_audit === 'disetujui';

        return [
            'report_id' => $this->report->id,
            'status_audit' => $this->report->status_audit,
            'message' => $disetujui
                ? "Laporan {$this->report->periode_laporan} telah disetujui oleh Auditor."
                : "Laporan {$this->report->periode_laporan} perlu direvisi. Catatan: {$this->report->catatan_auditor}",
            'url' => route('esg.reports.show', $this->report),
        ];
    }
}
