<?php

namespace App\Http\Controllers\Inputter;

use App\Http\Controllers\Controller;
use App\Models\Emission;
use App\Models\EmissionFactor;
use App\Models\Land;
use App\Models\LandCarbonData;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class EmissionController extends Controller
{
    private function cfg(string $kategori): array
    {
        $cfg = config("cbam.kategori.$kategori");

        abort_if(is_null($cfg), 404);

        return $cfg;
    }

    private function validationRules(array $cfg): array
    {
        $bulanan = ($cfg['tanggal_mode'] ?? 'tanggal') === 'bulan';

        $rules = [
            'land_id' => [
                'required',
                Rule::exists('lands', 'id')
                    ->where('status_operasional', 'aktif'),
            ],
            'emission_factor_id' => [
                'required',
                Rule::exists('emission_factors', 'id')
                    ->where('kategori', $cfg['faktor_kategori']),
            ],
            'tanggal_aktivitas' => [
                'required',
                'date',
                'before_or_equal:today',
            ],
            'bukti_dokumen' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:2048',
            ],
            'detail' => ['nullable', 'array'],
        ];

        // Mode periode bulanan: ganti tanggal dengan dropdown bulan + tahun
        if ($bulanan) {
            unset($rules['tanggal_aktivitas']);
            $rules['bulan'] = ['required', 'integer', 'between:1,12'];
            $rules['tahun'] = ['required', 'integer', 'between:2000,' . now()->year];
        }

        if (! isset($cfg['jumlah_dari'])) {
            $rules['jumlah_penggunaan'] = [
                'required',
                'numeric',
                'gt:0',
            ];
        }

        foreach ($cfg['extra'] as $field) {
            $fieldRules = match ($field['type']) {
                'number' => ['numeric', 'gt:0'],
                'select' => [Rule::in($field['options'])],
                default => ['string', 'max:255'],
            };

            $rules['detail.' . $field['name']] = array_merge(
                [$field['required'] ? 'required' : 'nullable'],
                $fieldRules
            );
        }

        return $rules;
    }

    /**
     * Menentukan nilai tanggal_aktivitas.
     * Mode 'bulan': dari bulan + tahun, disimpan sebagai tanggal 1 bulan tersebut
     * supaya semua fitur lain (periode, target, laporan) tetap memakai kolom tanggal.
     */
    private function resolveTanggal(array $data, array $cfg): string
    {
        if (($cfg['tanggal_mode'] ?? 'tanggal') !== 'bulan') {
            return $data['tanggal_aktivitas'];
        }

        $tanggal = Carbon::create(
            (int) $data['tahun'],
            (int) $data['bulan'],
            1
        )->startOfDay();

        if ($tanggal->greaterThan(now()->startOfMonth())) {
            throw ValidationException::withMessages([
                'bulan' => 'Periode tidak boleh di masa depan.',
            ]);
        }

        return $tanggal->toDateString();
    }

    /**
     * Menyusun atribut data emisi sebelum disimpan.
     */
    private function emissionAttributes(
        array $data,
        string $kategori,
        array $cfg
    ): array {
        $detail = $data['detail'] ?? [];

        $jumlah = isset($cfg['jumlah_dari'])
            ? array_reduce(
                $cfg['jumlah_dari'],
                fn ($total, $key) => $total * (float) $detail[$key],
                1
            )
            : (float) $data['jumlah_penggunaan'];

        $factor = EmissionFactor::where(
            'kategori',
            $cfg['faktor_kategori']
        )->findOrFail($data['emission_factor_id']);

        return [
            'land_id' => $data['land_id'],
            'kategori_aktivitas' => $kategori,
            'emission_factor_id' => $factor->id,
            'jumlah_penggunaan' => round($jumlah, 4),
            'total_emisi_kotor' => round(
                $jumlah * $factor->nilai_emisi,
                4
            ),
            'detail_tambahan' => array_filter(
                $detail,
                fn ($value) => $value !== null && $value !== ''
            ),
            'tanggal_aktivitas' => $this->resolveTanggal($data, $cfg),
        ];
    }

    public function index(Request $request)
    {
        $selectedLand = null;

        if ($request->filled('land_id')) {
            $selectedLand = Land::findOrFail(
                $request->integer('land_id')
            );
        }

        $lands = Land::query()
            ->where('status_operasional', 'aktif')
            ->withCount(['emissions', 'landCarbonData'])
            ->withSum('emissions', 'total_emisi_kotor')
            ->orderBy('nama_lahan')
            ->get();

        $landOptions = Land::query()
            ->orderBy('nama_lahan')
            ->get();

        $filterLandId = $request->query('filter_land_id');
        $kategoriFilter = $request->query('kategori');

        $emissions = Emission::with(['land', 'factor'])
            ->when(
                $filterLandId,
                fn ($query) => $query->where(
                    'land_id',
                    $filterLandId
                )
            )
            ->when(
                $kategoriFilter && $kategoriFilter !== 'penyerapan',
                fn ($query) => $query->where(
                    'kategori_aktivitas',
                    $kategoriFilter
                )
            )
            ->when(
                $kategoriFilter === 'penyerapan',
                fn ($query) => $query->whereRaw('1 = 0')
            )
            ->get()
            ->map(fn ($item) => [
                'type' => 'emisi',
                'date' => $item->tanggal_aktivitas,
                'id' => $item->id,
                'data' => $item,
            ]);

        $carbonData = LandCarbonData::with('land')
            ->when(
                $filterLandId,
                fn ($query) => $query->where(
                    'land_id',
                    $filterLandId
                )
            )
            ->when(
                $kategoriFilter && $kategoriFilter !== 'penyerapan',
                fn ($query) => $query->whereRaw('1 = 0')
            )
            ->get()
            ->map(fn ($item) => [
                'type' => 'penyerapan',
                'date' => $item->tanggal_aktivitas,
                'id' => $item->id,
                'data' => $item,
            ]);

        $activities = $emissions
            ->concat($carbonData)
            ->sortByDesc(fn ($item) => $item['date'])
            ->values();

        $perPage = 15;
        $currentPage = LengthAwarePaginator::resolveCurrentPage();

        $riwayat = new LengthAwarePaginator(
            $activities->forPage($currentPage, $perPage)->values(),
            $activities->count(),
            $perPage,
            $currentPage,
            [
                'path' => $request->url(),
                'query' => $request->query(),
                'pageName' => 'page',
            ]
        );

        return view('inputter.emissions.index', [
            'lands' => $lands,
            'landOptions' => $landOptions,
            'selectedLand' => $selectedLand,
            'riwayat' => $riwayat,
            'emissions' => $emissions,
            'carbonData' => $carbonData,
            'kategoris' => config('cbam.kategori'),
        ]);
    }

    public function create(Request $request, string $kategori)
    {
        $cfg = $this->cfg($kategori);

        $landId = $request->query('land_id');

        if (!$landId) {
            return redirect()
                ->route('inputter.emissions.index')
                ->withErrors([
                    'land_id' => 'Pilih lahan terlebih dahulu sebelum menambahkan aktivitas.',
                ]);
        }

        $selectedLand = Land::where('status_operasional', 'aktif')
            ->findOrFail($landId);

        return view('inputter.emissions.create', [
            'kategori' => $kategori,
            'cfg' => $cfg,
            'lands' => collect([$selectedLand]),
            'selectedLand' => $selectedLand,
            'factors' => EmissionFactor::where(
                'kategori',
                $cfg['faktor_kategori']
            )->orderBy('nama_faktor')->get(),
            'emission' => null,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request, string $kategori)
    {
        $cfg = $this->cfg($kategori);

        $data = $request->validate(
            $this->validationRules($cfg),
            [
                'bukti_dokumen.mimes' =>
                    'Bukti harus berformat PDF, JPG, atau PNG.',
                'bukti_dokumen.max' =>
                    'Ukuran bukti maksimal 2 MB.',
                'detail.tujuan.required' =>
                    'Fasilitas pemrosesan tujuan wajib diisi.',
            ]
        );

        $landIdFromUrl = $request->query('land_id');

        if (
            $landIdFromUrl &&
            (int) $landIdFromUrl !== (int) $data['land_id']
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'land_id' => 'Lahan yang dikirim tidak sesuai dengan lahan yang dipilih.',
                ]);
        }

        $attributes = $this->emissionAttributes(
            $data,
            $kategori,
            $cfg
        );

        if ($request->hasFile('bukti_dokumen')) {
            $attributes['bukti_dokumen'] = $request
                ->file('bukti_dokumen')
                ->store('bukti', 'public');
        }

        $emission = Emission::create($attributes);

        app(\App\Services\ThresholdChecker::class)->check($emission);

        return redirect()
            ->route('inputter.emissions.index', [
                'land_id' => $emission->land_id,
            ])
            ->with('status', "Data {$cfg['label']} berhasil disimpan.");
    }

    public function updateBukti(Request $request, Emission $emission)
    {
        $errorBag = 'bukti_' . $emission->id;

        $request->validateWithBag($errorBag, [
            'bukti_dokumen' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'bukti_dokumen.required' =>
                'Silakan pilih dokumen bukti.',
            'bukti_dokumen.file' =>
                'Dokumen bukti tidak valid.',
            'bukti_dokumen.mimes' =>
                'Bukti harus berformat PDF, JPG, atau PNG.',
            'bukti_dokumen.max' =>
                'Ukuran bukti maksimal 2 MB.',
        ]);

        $pathBaru = $request->file('bukti_dokumen')
            ->store('bukti', 'public');

        if (!$pathBaru) {
            return back()->withErrors([
                'bukti_dokumen' =>
                    'Gagal menyimpan dokumen bukti.',
            ], $errorBag);
        }

        $pathLama = $emission->bukti_dokumen;

        try {
            $berhasil = $emission->update([
                'bukti_dokumen' => $pathBaru,
            ]);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($pathBaru);

            throw $exception;
        }

        if (!$berhasil) {
            Storage::disk('public')->delete($pathBaru);

            return back()->withErrors([
                'bukti_dokumen' =>
                    'Gagal memperbarui dokumen bukti.',
            ], $errorBag);
        }

        if ($pathLama && $pathLama !== $pathBaru) {
            Storage::disk('public')->delete($pathLama);
        }

        $pesan = $pathLama
            ? 'Bukti dokumen berhasil diganti.'
            : 'Bukti dokumen berhasil diunggah.';

        return back()->with('status', $pesan);
    }

    public function edit(Emission $emission)
    {
        $kategori = $emission->kategori_aktivitas;
        $cfg = $this->cfg($kategori);

        return view('inputter.emissions.create', [
            'kategori' => $kategori,
            'cfg' => $cfg,
            'lands' => Land::where('status_operasional', 'aktif')
                ->orderBy('nama_lahan')
                ->get(),
            'selectedLand' => $emission->land,
            'factors' => EmissionFactor::where(
                'kategori',
                $cfg['faktor_kategori']
            )->orderBy('nama_faktor')->get(),
            'emission' => $emission->load(['land', 'factor']),
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Emission $emission)
    {
        $kategori = $emission->kategori_aktivitas;
        $cfg = $this->cfg($kategori);

        $data = $request->validate(
            $this->validationRules($cfg),
            [
                'bukti_dokumen.mimes' =>
                    'Bukti harus berformat PDF, JPG, atau PNG.',
                'bukti_dokumen.max' =>
                    'Ukuran bukti maksimal 2 MB.',
                'detail.tujuan.required' =>
                    'Fasilitas pemrosesan tujuan wajib diisi.',
            ]
        );

        $attributes = $this->emissionAttributes(
            $data,
            $kategori,
            $cfg
        );

        $oldDocument = $emission->bukti_dokumen;

        if ($request->hasFile('bukti_dokumen')) {
            $attributes['bukti_dokumen'] = $request
                ->file('bukti_dokumen')
                ->store('bukti', 'public');
        }

        $emission->update($attributes);

        if ($request->hasFile('bukti_dokumen') && $oldDocument) {
            Storage::disk('public')->delete($oldDocument);
        }

        return redirect()
            ->route('inputter.emissions.index', [
                'land_id' => $emission->land_id,
            ])
            ->with('status', "Data {$cfg['label']} berhasil diperbarui.");
    }

    public function destroy(Emission $emission)
    {
        $landId = $emission->land_id;

        if (\App\Models\Report::isLocked(
            $emission->land_id,
            $emission->tanggal_aktivitas
        )) {
            return redirect()
                ->route('inputter.emissions.index', [
                    'land_id' => $landId,
                ])
                ->withErrors([
                    'hapus' => 'Entri sudah masuk laporan yang sedang atau telah diaudit dan tidak dapat dihapus.',
                ]);
        }

        if ($emission->bukti_dokumen) {
            Storage::disk('public')->delete($emission->bukti_dokumen);
        }

        $emission->delete();

        return redirect()
            ->route('inputter.emissions.index', [
                'land_id' => $landId,
            ])
            ->with('status', 'Data emisi berhasil dihapus.');
    }
}