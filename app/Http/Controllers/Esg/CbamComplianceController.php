<?php

namespace App\Http\Controllers\Esg;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CbamComplianceController extends Controller
{
    /**
     * Pilihan mata uang harga karbon yang umum digunakan.
     *
     * @var array<string, string>
     */
    private const CURRENCIES = [
        'EUR' => 'EUR — Euro (Uni Eropa)',
        'USD' => 'USD — Dolar Amerika Serikat',
        'GBP' => 'GBP — Pound Sterling',
        'SGD' => 'SGD — Dolar Singapura',
        'AUD' => 'AUD — Dolar Australia',
        'JPY' => 'JPY — Yen Jepang',
        'IDR' => 'IDR — Rupiah Indonesia',
    ];

    /**
     * Menampilkan halaman pengaturan dan informasi CBAM Compliance.
     */
    public function index(): View
    {
        $keys = array_keys(Setting::DEFAULTS);

        $settings = [];
        foreach ($keys as $key) {
            $settings[$key] = Setting::get($key);
        }

        $latestSetting = Setting::query()
            ->whereIn('key', $keys)
            ->latest('updated_at')
            ->first();

        $currencies = self::CURRENCIES;
        $activeCurrency = strtoupper((string) $settings['mata_uang_harga']);
        if ($activeCurrency !== '' && ! array_key_exists($activeCurrency, $currencies)) {
            $currencies[$activeCurrency] = $activeCurrency;
        }

        return view('esg.compliance.index', [
            'settings' => $settings,
            'currencies' => $currencies,
            'lastUpdated' => $latestSetting?->updated_at,
            'hasSavedSettings' => $latestSetting !== null,
        ]);
    }

    /**
     * Memvalidasi dan menyimpan pengaturan CBAM Compliance.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'harga_karbon' => ['required', 'numeric', 'min:0'],
                'mata_uang_harga' => ['required', 'string', 'size:3', 'regex:/^[A-Za-z]{3}$/'],
                'kurs_ke_idr' => ['required', 'numeric', 'min:0'],
                'periode_harga' => ['required', 'string', 'max:100'],
                'sumber_harga' => ['required', 'string', 'max:255'],
                'benchmark_emisi' => ['required', 'numeric', 'min:0'],
                'faktor_cbam' => ['required', 'numeric', 'min:0', 'max:1'],
            ],
            [
                'harga_karbon.required' => 'Harga karbon wajib diisi.',
                'harga_karbon.numeric' => 'Harga karbon harus berupa angka.',
                'harga_karbon.min' => 'Harga karbon tidak boleh kurang dari 0.',

                'mata_uang_harga.required' => 'Mata uang harga karbon wajib dipilih.',
                'mata_uang_harga.string' => 'Mata uang harga karbon harus berupa teks.',
                'mata_uang_harga.size' => 'Kode mata uang harga karbon harus tepat 3 huruf (contoh: EUR, USD).',
                'mata_uang_harga.regex' => 'Kode mata uang harga karbon hanya boleh terdiri dari 3 huruf.',

                'kurs_ke_idr.required' => 'Kurs konversi ke Rupiah wajib diisi.',
                'kurs_ke_idr.numeric' => 'Kurs konversi ke Rupiah harus berupa angka.',
                'kurs_ke_idr.min' => 'Kurs konversi ke Rupiah tidak boleh kurang dari 0.',

                'periode_harga.required' => 'Periode harga karbon wajib diisi.',
                'periode_harga.string' => 'Periode harga karbon harus berupa teks.',
                'periode_harga.max' => 'Periode harga karbon maksimal 100 karakter.',

                'sumber_harga.required' => 'Sumber harga karbon wajib diisi.',
                'sumber_harga.string' => 'Sumber harga karbon harus berupa teks.',
                'sumber_harga.max' => 'Sumber harga karbon maksimal 255 karakter.',

                'benchmark_emisi.required' => 'Benchmark emisi wajib diisi.',
                'benchmark_emisi.numeric' => 'Benchmark emisi harus berupa angka.',
                'benchmark_emisi.min' => 'Benchmark emisi tidak boleh kurang dari 0.',

                'faktor_cbam.required' => 'Faktor CBAM wajib diisi.',
                'faktor_cbam.numeric' => 'Faktor CBAM harus berupa angka.',
                'faktor_cbam.min' => 'Faktor CBAM tidak boleh kurang dari 0.',
                'faktor_cbam.max' => 'Faktor CBAM tidak boleh lebih dari 1.',
            ]
        );

        $validated['mata_uang_harga'] = strtoupper($validated['mata_uang_harga']);

        DB::transaction(function () use ($validated): void {
            foreach ($validated as $key => $value) {
                Setting::put($key, $value);
            }
        });

        return redirect()
            ->route('esg.compliance.index')
            ->with('success', 'Pengaturan CBAM Compliance berhasil disimpan.');
    }
}
