<?php

namespace App\Http\Controllers\Auditor;

use App\Http\Controllers\Controller;
use App\Models\Emission;
use App\Models\Land;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TraceController extends Controller
{
    /**
     * Mengambil rentang tanggal dari request.
     */
    private function getDateRange(Request $request): array
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => [
                'nullable',
                'date',
                'after_or_equal:dari',
            ],
        ]);

        return [
            $request->input(
                'dari',
                now()->startOfYear()->toDateString()
            ),
            $request->input(
                'sampai',
                now()->toDateString()
            ),
        ];
    }

    /**
     * Level 1: Ringkasan seluruh emisi dan penyerapan.
     */
    public function index(Request $request)
    {
        [$dari, $sampai] = $this->getDateRange($request);

        $query = Emission::query()
            ->whereBetween('tanggal_aktivitas', [$dari, $sampai]);

        $ringkasan = (clone $query)
            ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN total_emisi_kotor > 0
                        THEN total_emisi_kotor
                        ELSE 0
                    END
                ), 0) as total_emisi
            ")
            ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN total_emisi_kotor < 0
                        THEN ABS(total_emisi_kotor)
                        ELSE 0
                    END
                ), 0) as total_penyerapan
            ")
            ->selectRaw("
                COALESCE(SUM(total_emisi_kotor), 0)
                as net_emisi
            ")
            ->first();

        $dataLahan = Land::query()
            ->with(['emissions' => function ($query) use (
                $dari,
                $sampai
            ) {
                $query->whereBetween('tanggal_aktivitas', [
                    $dari,
                    $sampai,
                ]);
            }])
            ->orderBy('nama_lahan')
            ->get()
            ->map(function ($land) use ($ringkasan) {

                $land->total_emisi = $land->emissions
                    ->where('total_emisi_kotor', '>', 0)
                    ->sum('total_emisi_kotor');

                $land->total_penyerapan = abs(
                    $land->emissions
                        ->where('total_emisi_kotor', '<', 0)
                        ->sum('total_emisi_kotor')
                );

                $land->net_emisi = $land->emissions
                    ->sum('total_emisi_kotor');

                $land->kontribusi = (float) $ringkasan->net_emisi != 0
                    ? ($land->net_emisi / $ringkasan->net_emisi) * 100
                    : 0;

                return $land;
            });

        return view('auditor.trace.index', [
            'dari' => $dari,
            'sampai' => $sampai,
            'ringkasan' => $ringkasan,
            'dataLahan' => $dataLahan,
        ]);
    }

    /**
     * Level 2: Detail emisi berdasarkan lahan.
     */
    public function showLand(Request $request, Land $land)
    {
        [$dari, $sampai] = $this->getDateRange($request);

        $ringkasan = Emission::query()
            ->where('land_id', $land->id)
            ->whereBetween('tanggal_aktivitas', [$dari, $sampai])
            ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN total_emisi_kotor > 0
                        THEN total_emisi_kotor
                        ELSE 0
                    END
                ), 0) as total_emisi
            ")
            ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN total_emisi_kotor < 0
                        THEN ABS(total_emisi_kotor)
                        ELSE 0
                    END
                ), 0) as total_penyerapan
            ")
            ->selectRaw("
                COALESCE(SUM(total_emisi_kotor), 0)
                as net_emisi
            ")
            ->first();

        $kategoriEmisi = DB::table('emissions')
            ->join(
                'emission_factors',
                'emissions.emission_factor_id',
                '=',
                'emission_factors.id'
            )
            ->where('emissions.land_id', $land->id)
            ->whereBetween('emissions.tanggal_aktivitas', [
                $dari,
                $sampai,
            ])
            ->select(
                'emissions.kategori_aktivitas',
                'emission_factors.scope'
            )
            ->selectRaw('COUNT(emissions.id) as jumlah_aktivitas')
            ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN emissions.total_emisi_kotor > 0
                        THEN emissions.total_emisi_kotor
                        ELSE 0
                    END
                ), 0) as total_emisi
            ")
            ->selectRaw("
                COALESCE(SUM(
                    CASE
                        WHEN emissions.total_emisi_kotor < 0
                        THEN ABS(emissions.total_emisi_kotor)
                        ELSE 0
                    END
                ), 0) as total_penyerapan
            ")
            ->selectRaw("
                COALESCE(SUM(emissions.total_emisi_kotor), 0)
                as net_emisi
            ")
            ->groupBy(
                'emissions.kategori_aktivitas',
                'emission_factors.scope'
            )
            ->orderBy('emissions.kategori_aktivitas')
            ->orderBy('emission_factors.scope')
            ->get();

        $mapsUrl = $land->latitude !== null
            && $land->longitude !== null
            ? "https://www.google.com/maps?q={$land->latitude},{$land->longitude}"
            : null;

        return view('auditor.trace.land', [
            'land' => $land,
            'dari' => $dari,
            'sampai' => $sampai,
            'ringkasan' => $ringkasan,
            'kategoriEmisi' => $kategoriEmisi,
            'mapsUrl' => $mapsUrl,
        ]);
    }

    /**
     * Level 3: Daftar aktivitas berdasarkan kategori dan scope.
     */
    public function showCategory(
        Request $request,
        Land $land,
        string $kategori,
        string $scope
    ) {
        [$dari, $sampai] = $this->getDateRange($request);

        // Memastikan kategori tersedia di konfigurasi CBAM.
        $configKategori = config("cbam.kategori.{$kategori}");

        abort_if(!is_array($configKategori), 404);

        // Scope "none" digunakan untuk faktor tanpa scope.
        if ($scope !== 'none') {
            abort_unless(in_array($scope, ['1', '2', '3'], true), 404);
        }

        $query = Emission::query()
            ->with(['land', 'factor'])
            ->where('land_id', $land->id)
            ->where('kategori_aktivitas', $kategori)
            ->whereBetween('tanggal_aktivitas', [$dari, $sampai])
            ->whereHas('factor', function ($query) use ($scope) {
                if ($scope === 'none') {
                    $query->whereNull('scope');
                } else {
                    $query->where('scope', (int) $scope);
                }
            });

        $aktivitas = $query
            ->orderByDesc('tanggal_aktivitas')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('auditor.trace.category', [
            'land' => $land,
            'kategori' => $kategori,
            'configKategori' => $configKategori,
            'scope' => $scope,
            'dari' => $dari,
            'sampai' => $sampai,
            'aktivitas' => $aktivitas,
        ]);
    }

    /**
     * Level 4: Detail satu aktivitas emisi.
     */
    public function showEmission(
        Request $request,
        Land $land,
        string $kategori,
        string $scope,
        Emission $emission
    ) {
        [$dari, $sampai] = $this->getDateRange($request);

        $configKategori = config("cbam.kategori.{$kategori}");

        abort_if(!is_array($configKategori), 404);

        if ($scope !== 'none') {
            abort_unless(in_array($scope, ['1', '2', '3'], true), 404);
        }

        // Memastikan aktivitas memang milik lahan, kategori,
        // scope, dan periode yang sedang ditelusuri.
        $emission = Emission::query()
            ->with(['land', 'factor'])
            ->where('land_id', $land->id)
            ->where('kategori_aktivitas', $kategori)
            ->whereBetween('tanggal_aktivitas', [$dari, $sampai])
            ->whereHas('factor', function ($query) use ($scope) {
                if ($scope === 'none') {
                    $query->whereNull('scope');
                } else {
                    $query->where('scope', (int) $scope);
                }
            })
            ->findOrFail($emission->id);

        $factor = $emission->factor;

        abort_if($factor === null, 404);

        // Perhitungan ulang menggunakan nilai faktor saat ini.
        $hasilPerhitungan =
            (float) $emission->jumlah_penggunaan
            * (float) $factor->nilai_emisi;

        $totalTersimpan = (float) $emission->total_emisi_kotor;

        // Toleransi untuk perbedaan pembulatan desimal.
        $selisih = abs($hasilPerhitungan - $totalTersimpan);

        $statusVerifikasi = $selisih < 0.0001
            ? 'cocok'
            : 'selisih';

        // Mengambil label tambahan dari konfigurasi kategori.
        $detailTambahan = [];

        $dataTambahan = $emission->detail_tambahan ?? [];

        foreach ($configKategori['extra'] ?? [] as $extra) {
            $name = $extra['name'];

            if (
                array_key_exists($name, $dataTambahan)
                && $dataTambahan[$name] !== null
                && $dataTambahan[$name] !== ''
            ) {
                $detailTambahan[] = [
                    'label' => $extra['label'],
                    'value' => $dataTambahan[$name],
                ];
            }
        }

        // Mengambil URL bukti dokumen dari public storage.
        $buktiUrl = $emission->bukti_dokumen
            ? Storage::disk('public')->url($emission->bukti_dokumen)
            : null;

        $ekstensiBukti = $emission->bukti_dokumen
            ? strtolower(pathinfo(
                $emission->bukti_dokumen,
                PATHINFO_EXTENSION
            ))
            : null;

        return view('auditor.trace.emission', [
            'land' => $land,
            'kategori' => $kategori,
            'configKategori' => $configKategori,
            'scope' => $scope,
            'dari' => $dari,
            'sampai' => $sampai,
            'emission' => $emission,
            'factor' => $factor,
            'hasilPerhitungan' => $hasilPerhitungan,
            'totalTersimpan' => $totalTersimpan,
            'selisih' => $selisih,
            'statusVerifikasi' => $statusVerifikasi,
            'detailTambahan' => $detailTambahan,
            'buktiUrl' => $buktiUrl,
            'ekstensiBukti' => $ekstensiBukti,
        ]);
    }
}