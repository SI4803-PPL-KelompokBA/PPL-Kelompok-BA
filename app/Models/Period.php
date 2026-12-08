<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Period extends Model
{
    protected $fillable = ['nama', 'tanggal_mulai', 'tanggal_selesai', 'status'];

    protected $casts = [
        'tanggal_mulai'   => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function reports() { return $this->hasMany(Report::class); }

    /** Semua entri emisi yang tanggalnya jatuh di dalam periode ini (opsional per lahan). */
    public function emissionsQuery(?int $landId = null)
    {
        return Emission::query()
            ->whereBetween('tanggal_aktivitas', [$this->tanggal_mulai, $this->tanggal_selesai])
            ->when($landId, fn ($q, $v) => $q->where('land_id', $v));
    }
}