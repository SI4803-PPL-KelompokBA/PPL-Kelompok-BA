<?php

namespace App\Notifications;

use App\Models\Land;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class EmissionThresholdNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Land $land,
        public string $level,
        public ?float $percentage,
        public float $total,
        public float $threshold
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $status = $this->level === 'mendekati'
            ? 'Mendekati ambang batas'
            : 'Ambang batas terlampaui';

        $percentageText = $this->percentage !== null
            ? round($this->percentage, 2) . '%'
            : 'Tidak dapat dihitung karena ambang batas bernilai 0';

        return [
            'land_id' => $this->land->id,
            'land_name' => $this->land->nama_lahan,
            'level' => $this->level,
            'percentage' => $this->percentage !== null
                ? round($this->percentage, 2)
                : null,
            'total' => round($this->total, 4),
            'threshold' => round($this->threshold, 4),
            'message' => "{$status} pada lahan {$this->land->nama_lahan}. Penggunaan emisi mencapai {$percentageText}.",
        ];
    }
}
