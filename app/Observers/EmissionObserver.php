<?php

namespace App\Observers;

use App\Models\ActivityLog;
use App\Models\Emission;
use App\Services\ActivityLogger;

class EmissionObserver
{
    private function auditValues(array $values): array
    {
        unset($values['bukti_dokumen']);

        return $values;
    }

    public function created(Emission $emission): void
    {
        app(ActivityLogger::class)->log(
            ActivityLog::ACTION_CREATE,
            $emission,
            null,
            $this->auditValues($emission->getAttributes()),
            'Menambahkan data aktivitas emisi.'
        );
    }

    public function updated(Emission $emission): void
    {
        $changes = $emission->getChanges();
        $original = $emission->getOriginal();

        unset($changes['bukti_dokumen']);

        if (empty($changes)) {
            return;
        }

        $oldValues = [];

        foreach (array_keys($changes) as $key) {
            $oldValues[$key] = $original[$key] ?? null;
        }

        app(ActivityLogger::class)->log(
            ActivityLog::ACTION_UPDATE,
            $emission,
            $this->auditValues($oldValues),
            $this->auditValues($changes),
            'Memperbarui data aktivitas emisi.'
        );
    }

    public function deleted(Emission $emission): void
    {
        app(ActivityLogger::class)->log(
            ActivityLog::ACTION_DELETE,
            $emission,
            $this->auditValues($emission->getOriginal()),
            null,
            'Menghapus data aktivitas emisi.'
        );
    }
}
