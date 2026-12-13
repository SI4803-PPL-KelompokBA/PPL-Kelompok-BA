<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'land_id', 'periode_laporan', 'total_produksi_kg', 'total_emisi_dihasilkan',
        'total_karbon_diserap', 'net_emisi', 'status_audit', 'catatan_auditor', 'tanggal_audit',
    ];

    protected $casts = ['tanggal_audit' => 'date'];

    public function land() { return $this->belongsTo(Land::class); }
    public function period() { return $this->belongsTo(Period::class); }

    public static function isLocked(int $landId, $tanggal): bool
    {
        return self::query()
            ->where('land_id', $landId)
            ->whereIn('status_audit', ['menunggu_audit', 'disetujui'])
            ->whereHas('period', function ($query) use ($tanggal) {
                $query->whereDate('tanggal_mulai', '<=', $tanggal)
                    ->whereDate('tanggal_selesai', '>=', $tanggal);
            })
            ->exists();
    }
}
