<?php

namespace App\Services;

use App\Models\Emission;
use App\Models\Land;
use App\Models\User;
use App\Notifications\EmissionThresholdNotification;

class ThresholdChecker
{
    public function check(Emission $emission): void
    {
        // Abaikan emisi negatif atau nol.
        if ($emission->total_emisi_kotor <= 0) {
            return;
        }

        $land = Land::find($emission->land_id);

        // Abaikan lahan yang tidak dipantau.
        if (!$land || $land->batas_emisi_maksimal === null) {
            return;
        }

        $threshold = (float) $land->batas_emisi_maksimal;
        $year = $emission->tanggal_aktivitas->year;

        // Total emisi positif sebelum entri ini.
        $previousTotal = (float) Emission::where('land_id', $land->id)
            ->whereYear('tanggal_aktivitas', $year)
            ->where('total_emisi_kotor', '>', 0)
            ->where('id', '!=', $emission->id)
            ->sum('total_emisi_kotor');

        // Total emisi positif setelah entri ini.
        $currentTotal = $previousTotal
            + (float) $emission->total_emisi_kotor;

        $level = null;

        if ($threshold > 0) {
            $previousPercentage = ($previousTotal / $threshold) * 100;
            $currentPercentage = ($currentTotal / $threshold) * 100;

            // Pertama kali mencapai 80%.
            if ($previousPercentage < 80 && $currentPercentage >= 80) {
                $level = 'mendekati';
            }

            // Pertama kali melewati 100%.
            if ($previousPercentage <= 100 && $currentPercentage > 100) {
                $level = 'terlampaui';
            }

            $percentage = $currentPercentage;
        } else {
            // Batas 0: persentase tidak terdefinisi.
            $percentage = null;

            // Setiap emisi positif pertama kali melampaui batas 0.
            if ($previousTotal <= 0 && $currentTotal > 0) {
                $level = 'terlampaui';
            }
        }

        if ($level === null) {
            return;
        }

        // Kirim notifikasi ke seluruh ESG Officer.
        $users = User::where('role', User::ROLE_ESG)->get();

        foreach ($users as $user) {
            $user->notify(
                new EmissionThresholdNotification(
                    $land,
                    $level,
                    $percentage,
                    $currentTotal,
                    $threshold
                )
            );
        }
    }
}
