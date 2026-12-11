<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    /**
     * Nilai default pengaturan CBAM Compliance.
     *
     * @var array<string, mixed>
     */
    public const DEFAULTS = [
        'harga_karbon' => 75.28,
        'mata_uang_harga' => 'EUR',
        'kurs_ke_idr' => 18000,
        'periode_harga' => 'Q2 2026',
        'sumber_harga' => 'publikasi resmi European Commission',
        'benchmark_emisi' => 1.2,
        'faktor_cbam' => 1,
    ];

    /**
     * Atribut yang dapat diisi secara massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'key',
        'value',
    ];

    /**
     * Mengambil nilai pengaturan berdasarkan key.
     * Nilai yang tersimpan di database tidak akan tertimpa oleh nilai default.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $setting = static::query()->where('key', $key)->first();

        if ($setting !== null) {
            return $setting->value;
        }

        return $default ?? (self::DEFAULTS[$key] ?? null);
    }

    /**
     * Menyimpan atau memperbarui nilai pengaturan berdasarkan key.
     */
    public static function put(string $key, mixed $value): self
    {
        $setting = static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value === null ? null : (string) $value]
        );

        if (! $setting->wasRecentlyCreated && ! $setting->wasChanged()) {
            $setting->touch();
        }

        return $setting;
    }
}
