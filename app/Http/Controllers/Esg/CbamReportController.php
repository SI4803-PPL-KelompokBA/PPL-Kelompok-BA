<?php

namespace App\Http\Controllers\Esg;

use App\Http\Controllers\Controller;
use App\Models\Land;
use App\Models\Period;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CbamReportController extends Controller
{
    private const CSV_DELIMITER = ';';

    private const MESSAGES = [
        'period_id.required' => 'Periode wajib dipilih.',
        'period_id.exists'   => 'Periode tidak valid.',
        'land_id.exists'     => 'Lahan tidak valid.',
        'produksi_kg.numeric' => 'Produksi harus berupa angka.',
        'produksi_kg.min'    => 'Produksi tidak boleh negatif.',
    ];

    public function index(Request $request)
    {
        $query     = $request->only(['period_id', 'land_id', 'produksi_kg']);
        $submitted = $request->hasAny(['period_id', 'land_id', 'produksi_kg']);

        $base = [
            'periods' => Period::orderByDesc('tanggal_mulai')->get(),
            'lands'   => Land::orderBy('nama_lahan')->get(),
            'query'   => $query,
            'data'    => null,
        ];

        if (! $submitted) {
            return view('esg.cbam.index', $base);
        }

        $validator = $this->validator($request);
        if ($validator->fails()) {
            return view('esg.cbam.index', $base)->withErrors($validator);
        }

        $base['data'] = $this->compute($request);

        return view('esg.cbam.index', $base);
    }

    public function export(Request $request)
    {
        $validator = $this->validator($request);
        if ($validator->fails()) {
            return redirect()->route('esg.cbam.index', $request->only(['period_id', 'land_id', 'produksi_kg']))
                ->withErrors($validator);
        }

        $d    = $this->compute($request);
        $name = 'laporan-cbam-' . Str::slug($d['period']->nama) . '-' . now()->format('Ymd') . '.csv';

        return response()->streamDownload(function () use ($d) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); 

            $row = fn (array $cols) => fputcsv($out, $cols, self::CSV_DELIMITER);
            $n   = fn ($v, $dec = 2) => number_format((float) $v, $dec, ',', '.');
            $f   = fn ($v) => rtrim(rtrim(number_format((float) $v, 6, ',', '.'), '0'), ',');

            $row(['SIMULASI KESIAPAN PELAPORAN CBAM - BUKAN DOKUMEN RESMI']);
            $row(['Periode', $d['period']->nama]);
            $row(['Lahan', $d['land']?->nama_lahan ?? 'Semua lahan']);
            $row(['Produksi (kg)', $d['produksi'] !== null ? $n($d['produksi']) : '-']);
            $row(['Sumber produksi', $d['produksi_sumber']]);
            $row([]);

            $row(['RINCIAN EMISI']);
            $row(['Blok', 'Scope', 'Kategori', 'Faktor', 'Jumlah', 'Satuan', 'Nilai Faktor', 'Satuan Faktor', 'Emisi (kg CO2e)']);
            foreach ($d['blocks'] as $block) {
                foreach ($block['scopes'] as $scope) {
                    foreach ($scope['categories'] as $cat) {
                        foreach ($cat['rows'] as $r) {
                            $row([$block['title'], $scope['label'], $cat['label'], $r['nama'],
                                $n($r['jumlah'], 4), $r['satuan'], $f($r['nilai']), $r['satuan_faktor'], $n($r['emisi'], 4)]);
                        }
                    }
                    $row([$block['title'], 'Subtotal ' . $scope['label'], '', '', '', '', '', '', $n($scope['subtotal'], 4)]);
                }
                $row([$block['title'], 'TOTAL BLOK', '', '', '', '', '', '', $n($block['subtotal'], 4)]);
            }
            $row([]);

            $t = $d['totals'];
            $i = $d['intensitas'];
            $row(['RINGKASAN']);
            $row(['Emisi terkandung produk (Scope 1 + 2)', $n($t['scope12'], 4)]);
            $row(['Emisi rantai pasok (Scope 3)', $n($t['scope3'], 4)]);
            $row(['Total bruto', $n($t['bruto'], 4)]);
            $row(['Penyerapan karbon', $n($t['serapan'], 4)]);
            $row(['Net emisi', $n($t['net'], 4)]);
            $row(['Intensitas Scope 1+2 (kg CO2e/kg produk)', $i['scope12'] !== null ? $n($i['scope12'], 4) : '-']);
            $row(['Intensitas total bruto (kg CO2e/kg produk)', $i['bruto'] !== null ? $n($i['bruto'], 4) : '-']);
            $row(['Intensitas net (kg CO2e/kg produk)', $i['net'] !== null ? $n($i['net'], 4) : '-']);

            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function validator(Request $request)
    {
        return Validator::make($request->all(), [
            'period_id'   => ['required', 'exists:periods,id'],
            'land_id'     => ['nullable', 'exists:lands,id'],
            'produksi_kg' => ['nullable', 'numeric', 'min:0'],
        ], self::MESSAGES);
    }

    
    private function compute(Request $request): array
    {
        $period = Period::findOrFail($request->input('period_id'));
        $landId = $request->filled('land_id') ? (int) $request->input('land_id') : null;
        $land   = $landId ? Land::find($landId) : null;

        $entries = $period->emissionsQuery($landId)->with('factor')->orderBy('id')->get();

        $serapan = $entries->where('kategori_aktivitas', 'penyerapan');
        $emisi   = $entries->where('kategori_aktivitas', '!=', 'penyerapan');

        $scopeOf = fn ($e) => in_array((int) $e->factor?->scope, [1, 2, 3], true) ? (int) $e->factor->scope : 0;

        $s1 = $this->scopeBlock('Scope 1', $emisi->filter(fn ($e) => $scopeOf($e) === 1));
        $s2 = $this->scopeBlock('Scope 2', $emisi->filter(fn ($e) => $scopeOf($e) === 2));
        $s3 = $this->scopeBlock('Scope 3', $emisi->filter(fn ($e) => $scopeOf($e) === 3));
        $s0 = $this->scopeBlock('Tanpa scope', $emisi->filter(fn ($e) => $scopeOf($e) === 0));
        $sp = $this->scopeBlock('Penyerapan Karbon', $serapan);

        $blokB = [$s3];
        if ($s0['categories']->isNotEmpty()) {
            $blokB[] = $s0;
        }

        $blocks = [
            $this->block('A', 'Emisi terkandung produk (Scope 1 + 2)',
                'Emisi langsung dan emisi listrik, komponen yang dihitung dalam mekanisme CBAM.', [$s1, $s2]),
            $this->block('B', 'Emisi rantai pasok (Scope 3)',
                'Transportasi dan logistik. Hanya informasi tambahan untuk PCF, bukan bagian perhitungan CBAM resmi.', $blokB),
            $this->block('C', 'Penyerapan karbon',
                'Karbon yang diserap, ditampilkan terpisah dan bernilai negatif.', [$sp]),
        ];

        $scope12 = $blocks[0]['subtotal'];
        $scope3  = $blocks[1]['subtotal'];
        $bruto   = $scope12 + $scope3;
        $serap   = abs($blocks[2]['subtotal']);
        $net     = $bruto - $serap;

        $reports = Report::query()
            ->where(fn ($q) => $q->where('period_id', $period->id)->orWhere('periode_laporan', $period->nama))
            ->when($landId, fn ($q, $v) => $q->where('land_id', $v))
            ->get();
        $produksiLaporan = (float) $reports->sum('total_produksi_kg');
        $produksiInput   = $request->filled('produksi_kg') ? (float) $request->input('produksi_kg') : null;

        if ($produksiLaporan > 0) {
            $produksi = $produksiLaporan;
            $sumber   = 'Laporan keberlanjutan (' . $reports->whereNotNull('total_produksi_kg')->count() . ' laporan)';
        } elseif ($produksiInput !== null && $produksiInput > 0) {
            $produksi = $produksiInput;
            $sumber   = 'Input manual';
        } else {
            $produksi = null;
            $sumber   = 'Belum diisi';
        }

        $bagi = fn ($v) => $produksi ? round($v / $produksi, 6) : null;

        return [
            'period'          => $period,
            'land'            => $land,
            'entriCount'      => $entries->count(),
            'blocks'          => $blocks,
            'totals'          => [
                'scope12' => round($scope12, 4),
                'scope3'  => round($scope3, 4),
                'bruto'   => round($bruto, 4),
                'serapan' => round($serap, 4),
                'net'     => round($net, 4),
            ],
            'produksi'        => $produksi,
            'produksi_sumber' => $sumber,
            'produksi_input'  => $produksiInput,
            'ada_laporan'     => $produksiLaporan > 0,
            'intensitas'      => [
                'scope12' => $bagi($scope12),
                'bruto'   => $bagi($bruto),
                'net'     => $bagi($net),
            ],
        ];
    }

    private function block(string $key, string $title, string $subtitle, array $scopes): array
    {
        return [
            'key'      => $key,
            'title'    => $title,
            'subtitle' => $subtitle,
            'scopes'   => $scopes,
            'subtotal' => round(collect($scopes)->sum('subtotal'), 4),
        ];
    }

    /** Satu scope: kategori -> faktor, lengkap dengan subtotal. */
    private function scopeBlock(string $label, Collection $entries): array
    {
        $urutan = array_keys(config('cbam.kategori', []));

        $categories = $entries->groupBy('kategori_aktivitas')
            ->map(function (Collection $group, string $slug) {
                $rows = $group->groupBy('emission_factor_id')->map(function (Collection $g) {
                    $factor = $g->first()->factor;
                    $satuan = (string) ($factor->satuan ?? '');

                    return [
                        'nama'          => $factor->nama_faktor ?? 'Faktor tidak ditemukan',
                        'jumlah'        => (float) $g->sum('jumlah_penggunaan'),
                        'satuan'        => Str::contains($satuan, '/') ? trim(Str::afterLast($satuan, '/')) : '-',
                        'nilai'         => (float) ($factor->nilai_emisi ?? 0),
                        'satuan_faktor' => $satuan !== '' ? $satuan : '-',
                        'emisi'         => (float) $g->sum('total_emisi_kotor'),
                    ];
                })->values();

                return [
                    'slug'     => $slug,
                    'label'    => config("cbam.kategori.$slug.label", ucwords(str_replace('_', ' ', $slug))),
                    'subtotal' => (float) $group->sum('total_emisi_kotor'),
                    'rows'     => $rows,
                ];
            })
            ->sortBy(fn ($c) => ($pos = array_search($c['slug'], $urutan, true)) === false ? 99 : $pos)
            ->values();

        return [
            'label'      => $label,
            'subtotal'   => round((float) $categories->sum('subtotal'), 4),
            'categories' => $categories,
        ];
    }
}