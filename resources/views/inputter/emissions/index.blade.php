<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Input & Riwayat Aktivitas
            </h2>
            <p class="text-sm text-gray-500">
                Pilih lahan untuk mencatat dan memantau aktivitas emisi serta penyerapan karbon.
            </p>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <x-flash />

        @if (!$selectedLand)

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">Pilih Lahan</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Pilih lahan yang akan menjadi lokasi pencatatan aktivitas.
                    </p>
                </div>

                <div class="text-sm text-gray-500">
                    {{ $lands->count() }} lahan tersedia
                </div>
            </div>

            @if ($lands->isEmpty())
                <div class="bg-white border border-gray-100 shadow-sm rounded-xl p-10 text-center">
                    <div class="text-4xl mb-3">🌱</div>
                    <h3 class="font-semibold text-gray-800">Belum Ada Lahan Aktif</h3>
                    <p class="text-sm text-gray-500 mt-2">
                        Lahan yang dibuat dan diaktifkan oleh ESG Officer akan muncul di halaman ini.
                    </p>
                </div>
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
                    @foreach ($lands as $land)
                        <a
                            href="{{ route('inputter.emissions.index', ['land_id' => $land->id]) }}"
                            class="group bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md hover:border-indigo-300 transition overflow-hidden"
                        >
                            <div class="h-2 bg-gradient-to-r from-green-500 to-emerald-400"></div>

                            <div class="p-5 space-y-4">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <h3 class="font-semibold text-gray-800 text-lg group-hover:text-indigo-700">
                                            {{ $land->nama_lahan }}
                                        </h3>
                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ $land->lokasi ?: 'Lokasi belum diisi' }}
                                        </p>
                                    </div>

                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                        Aktif
                                    </span>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div class="bg-gray-50 rounded-lg p-3">
                                        <p class="text-xs text-gray-500">Luas Area</p>
                                        <p class="font-semibold text-gray-800 mt-1">
                                            {{ number_format((float) $land->luas_area, 2, ',', '.') }} ha
                                        </p>
                                    </div>

                                    <div class="bg-gray-50 rounded-lg p-3">
                                        <p class="text-xs text-gray-500">Aktivitas Emisi</p>
                                        <p class="font-semibold text-gray-800 mt-1">
                                            {{ $land->emissions_count }}
                                        </p>
                                    </div>

                                    <div class="bg-gray-50 rounded-lg p-3">
                                        <p class="text-xs text-gray-500">Aktivitas Penyerapan</p>
                                        <p class="font-semibold text-gray-800 mt-1">
                                            {{ $land->land_carbon_data_count }}
                                        </p>
                                    </div>

                                    <div class="bg-gray-50 rounded-lg p-3">
                                        <p class="text-xs text-gray-500">Target Pengurangan</p>
                                        <p class="font-semibold text-gray-800 mt-1">
                                            {{ number_format((float) $land->target_pengurangan_emisi, 2, ',', '.') }}
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                                    <span class="text-sm text-indigo-600 font-medium">
                                        Pilih lahan
                                    </span>
                                    <span class="text-indigo-600 group-hover:translate-x-1 transition">
                                        →
                                    </span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="bg-white border border-gray-100 shadow-sm rounded-xl p-5">
                <div class="mb-4">
                    <h3 class="font-semibold text-gray-800">Filter Riwayat Aktivitas</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Tampilkan riwayat berdasarkan lahan dan kategori aktivitas.
                    </p>
                </div>

                <form
                    method="GET"
                    action="{{ route('inputter.emissions.index') }}"
                    class="flex flex-col sm:flex-row gap-3"
                >
                    <select
                        name="filter_land_id"
                        class="border-gray-300 rounded-lg text-sm w-full sm:max-w-xs"
                    >
                        <option value="">Semua lahan</option>
                        @foreach ($landOptions as $land)
                            <option
                                value="{{ $land->id }}"
                                @selected((string) request('filter_land_id') === (string) $land->id)
                            >
                                {{ $land->nama_lahan }}
                            </option>
                        @endforeach
                    </select>

                    <select
                        name="kategori"
                        class="border-gray-300 rounded-lg text-sm w-full sm:max-w-xs"
                    >
                        <option value="">Semua kategori</option>
                        @foreach ($kategoris as $slug => $category)
                            <option
                                value="{{ $slug }}"
                                @selected(request('kategori') === $slug)
                            >
                                {{ $category['label'] }}
                            </option>
                        @endforeach
                    </select>

                    <div class="flex gap-2">
                        <button
                            type="submit"
                            class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-lg transition"
                        >
                            Terapkan Filter
                        </button>

                        <a
                            href="{{ route('inputter.emissions.index') }}"
                            class="px-4 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50 transition"
                        >
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <div class="bg-white border border-gray-100 shadow-sm rounded-xl overflow-hidden">
                <div class="p-5 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800">Riwayat Aktivitas</h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Gabungan seluruh aktivitas emisi dan penyerapan karbon dari semua lahan.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="p-4 text-left">Tanggal / Periode</th>
                                <th class="p-4 text-left">Lahan</th>
                                <th class="p-4 text-left">Kategori</th>
                                <th class="p-4 text-left">Informasi Aktivitas</th>
                                <th class="p-4 text-right">Emisi (kg CO₂e)</th>
                                <th class="p-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($riwayat as $item)
                                @php
                                    $data = $item['data'];
                                @endphp

                                <tr class="hover:bg-gray-50 align-top">
                                    <td class="p-4 whitespace-nowrap">
                                        @if (
                                            $item['type'] === 'emisi' &&
                                            ($kategoris[$data->kategori_aktivitas]['tanggal_mode'] ?? 'tanggal') === 'bulan'
                                        )
                                            {{ \Carbon\Carbon::parse($item['date'])->locale('id')->translatedFormat('F Y') }}
                                        @else
                                            {{ \Carbon\Carbon::parse($item['date'])->format('d/m/Y') }}
                                        @endif
                                    </td>

                                    <td class="p-4">
                                        {{ $data->land?->nama_lahan ?? '-' }}
                                    </td>

                                    <td class="p-4">
                                        @if ($item['type'] === 'emisi')
                                            <span class="inline-flex px-2 py-1 rounded-full text-xs bg-orange-100 text-orange-700">
                                                {{ $kategoris[$data->kategori_aktivitas]['label'] ?? $data->kategori_aktivitas }}
                                            </span>
                                        @else
                                            <span class="inline-flex px-2 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                                Penyerapan Karbon Alam
                                            </span>
                                        @endif
                                    </td>

                                    <td class="p-4 min-w-64">
                                        @if ($item['type'] === 'emisi')
                                            <div class="space-y-1">
                                                <p>
                                                    <span class="text-gray-500">Faktor:</span>
                                                    {{ $data->factor?->nama_faktor ?? '-' }}
                                                </p>

                                                @if ($data->kategori_aktivitas === 'transportasi_lokal')
                                                    <p>
                                                        <span class="text-gray-500">Asal:</span>
                                                        {{ data_get($data->detail_tambahan, 'asal') ?: '-' }}
                                                    </p>
                                                    <p>
                                                        <span class="text-gray-500">Tujuan:</span>
                                                        {{ data_get($data->detail_tambahan, 'tujuan') ?: '-' }}
                                                    </p>
                                                    <p>
                                                        <span class="text-gray-500">Jarak:</span>
                                                        {{ number_format((float) data_get($data->detail_tambahan, 'jarak_km', 0), 2) }} km
                                                    </p>
                                                    <p>
                                                        <span class="text-gray-500">Muatan:</span>
                                                        {{ number_format((float) data_get($data->detail_tambahan, 'muatan_ton', 0), 2) }} ton
                                                    </p>
                                                    <p class="text-xs text-indigo-600 font-medium">
                                                        {{ number_format((float) $data->jumlah_penggunaan, 4) }} ton-km
                                                    </p>
                                                @else
                                                    @php
                                                        $labels = collect($kategoris[$data->kategori_aktivitas]['extra'] ?? [])->pluck('label', 'name');
                                                    @endphp

                                                    <p>
                                                        <span class="text-gray-500">Jumlah penggunaan:</span>
                                                        {{ number_format((float) $data->jumlah_penggunaan, 2) }}
                                                    </p>

                                                    @foreach (($data->detail_tambahan ?? []) as $key => $value)
                                                        <p class="text-xs">
                                                            <span class="text-gray-400">{{ $labels[$key] ?? $key }}:</span>
                                                            {{ $value }}
                                                        </p>
                                                    @endforeach
                                                @endif
                                            </div>
                                        @else
                                            <div class="space-y-1">
                                                <p>
                                                    <span class="text-gray-500">Pohon ditanam:</span>
                                                    {{ number_format((float) $data->trees_planted, 0, ',', '.') }}
                                                </p>
                                                <p>
                                                    <span class="text-gray-500">Luas tanaman penutup:</span>
                                                    {{ number_format((float) $data->cover_crop_area, 2, ',', '.') }} ha
                                                </p>
                                                <p>
                                                    <span class="text-gray-500">Metode pengolahan tanah:</span>
                                                    @switch($data->tillage_method)
                                                        @case('no_till')
                                                            Tanpa Olah Tanah
                                                            @break
                                                        @case('minimum_tillage')
                                                            Olah Tanah Minimum
                                                            @break
                                                        @case('conventional_tillage')
                                                            Olah Tanah Konvensional
                                                            @break
                                                        @default
                                                            {{ $data->tillage_method ?: '-' }}
                                                    @endswitch
                                                </p>
                                                <p>
                                                    <span class="text-gray-500">Biochar:</span>
                                                    {{ number_format((float) $data->biochar_amount, 2, ',', '.') }} kg
                                                </p>
                                                <p>
                                                    <span class="text-gray-500">Kompos:</span>
                                                    {{ number_format((float) $data->compost_amount, 2, ',', '.') }} kg
                                                </p>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="p-4 text-right whitespace-nowrap">
                                        @if ($item['type'] === 'emisi')
                                            <span class="font-semibold text-gray-800">
                                                {{ number_format((float) $data->total_emisi_kotor, 4) }}
                                            </span>
                                        @else
                                            <span class="text-gray-400">-</span>
                                        @endif
                                    </td>

                                    <td class="p-4">
                                        @if ($item['type'] === 'emisi')
                                            <div class="flex flex-col gap-2 min-w-36">
                                                @if ($data->bukti_dokumen)
                                                    <a
                                                        href="{{ Storage::url($data->bukti_dokumen) }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="text-indigo-600 hover:underline"
                                                    >
                                                        Lihat bukti
                                                    </a>
                                                @else
                                                    <span class="text-xs text-gray-400">Belum ada bukti</span>
                                                @endif

                                                <form
                                                    method="POST"
                                                    enctype="multipart/form-data"
                                                    action="{{ route('inputter.emissions.bukti.update', $data) }}"
                                                    class="space-y-2"
                                                >
                                                    @csrf
                                                    @method('PATCH')

                                                    <input
                                                        type="file"
                                                        name="bukti_dokumen"
                                                        accept=".pdf,.jpg,.jpeg,.png"
                                                        required
                                                        class="block w-full text-xs text-gray-600"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="text-indigo-600 hover:text-indigo-800 text-xs font-medium"
                                                    >
                                                        {{ $data->bukti_dokumen ? 'Ganti bukti' : 'Unggah bukti' }}
                                                    </button>
                                                </form>

                                                @if ($errors->hasBag('bukti_' . $data->id))
                                                    <x-input-error
                                                        :messages="$errors->getBag('bukti_' . $data->id)->get('bukti_dokumen')"
                                                    />
                                                @endif

                                                <a
                                                    href="{{ route('inputter.emissions.edit', $data) }}"
                                                    class="text-indigo-600 hover:text-indigo-800"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="{{ route('inputter.emissions.destroy', $data) }}"
                                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus data ini?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <div class="flex flex-col gap-2">
                                                <a
                                                    href="{{ route('inputter.land-carbon-data.show', $data) }}"
                                                    class="text-gray-600 hover:text-gray-800"
                                                >
                                                    Detail
                                                </a>

                                                <a
                                                    href="{{ route('inputter.land-carbon-data.edit', $data) }}"
                                                    class="text-indigo-600 hover:text-indigo-800"
                                                >
                                                    Edit
                                                </a>

                                                <form
                                                    method="POST"
                                                    action="{{ route('inputter.land-carbon-data.destroy', $data) }}"
                                                    onsubmit="return confirm('Apakah kamu yakin ingin menghapus data penyerapan karbon alam ini?')"
                                                >
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-8 text-center text-gray-500">
                                        Belum ada riwayat aktivitas yang tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($riwayat->hasPages())
                    <div class="p-4 border-t border-gray-100">
                        {{ $riwayat->links() }}
                    </div>
                @endif
            </div>

        @else

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <a
                    href="{{ route('inputter.emissions.index') }}"
                    class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-white border border-indigo-200 rounded-xl text-sm font-semibold text-indigo-600 shadow-sm hover:bg-indigo-50 hover:border-indigo-400 hover:shadow-md transition-all duration-200"
                >
                    <span class="text-lg">←</span>
                    Kembali ke daftar lahan
                </a>

                @if ($selectedLand->status_operasional === 'aktif')
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-green-200 bg-green-50 text-green-700 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-green-500"></span>
                        Lahan Aktif
                    </span>
                @else
                    <span class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-gray-200 bg-gray-50 text-gray-600 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-gray-400"></span>
                        Lahan Nonaktif
                    </span>
                @endif
            </div>

            <div class="bg-white border border-gray-100 shadow-sm rounded-xl overflow-hidden">
                <div class="p-6">
                    <div class="flex flex-col md:flex-row md:items-start md:justify-between gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Lahan yang dipilih</p>
                            <h3 class="text-2xl font-bold text-gray-800 mt-1">
                                {{ $selectedLand->nama_lahan }}
                            </h3>
                            <p class="text-sm text-gray-500 mt-2">
                                {{ $selectedLand->lokasi ?: 'Lokasi belum diisi' }}
                            </p>
                        </div>

                        <div class="bg-green-50 border border-green-100 text-green-700 rounded-xl px-5 py-3">
                            <p class="text-xs">Luas Area</p>
                            <p class="text-xl font-bold mt-1">
                                {{ number_format((float) $selectedLand->luas_area, 2, ',', '.') }}
                                <span class="text-sm font-normal">ha</span>
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mt-6">
                        <div class="rounded-xl border border-gray-200 p-4">
                            <p class="text-sm text-gray-500">Jumlah Aktivitas Emisi</p>
                            <p class="text-2xl font-bold text-gray-800 mt-1">
                                {{ $selectedLand->emissions()->count() }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-gray-200 p-4">
                            <p class="text-sm text-gray-500">Jumlah Aktivitas Penyerapan</p>
                            <p class="text-2xl font-bold text-gray-800 mt-1">
                                {{ $selectedLand->landCarbonData()->count() }}
                            </p>
                        </div>

                        <div class="rounded-xl border border-gray-200 p-4">
                            <p class="text-sm text-gray-500">Target Pengurangan Emisi</p>
                            <p class="text-2xl font-bold text-gray-800 mt-1">
                                {{ number_format((float) $selectedLand->target_pengurangan_emisi, 2, ',', '.') }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1">Sesuai target lahan</p>
                        </div>
                    </div>
                </div>
            </div>

            @if ($selectedLand->status_operasional === 'aktif')
                <div class="bg-white border border-gray-100 shadow-sm rounded-xl p-5">
                    <div class="mb-5">
                        <h3 class="font-semibold text-gray-800 text-lg">Tambah Aktivitas</h3>
                        <p class="text-sm text-gray-500 mt-1">
                            Semua aktivitas berikut akan dicatat pada lahan {{ $selectedLand->nama_lahan }}.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach ($kategoris as $slug => $category)
                            <a
                                href="{{ $slug === 'penyerapan'
                                    ? route('inputter.land-carbon-data.create', ['land_id' => $selectedLand->id])
                                    : route('inputter.emissions.create', ['kategori' => $slug, 'land_id' => $selectedLand->id]) }}"
                                class="group flex items-center justify-between gap-3 bg-white border border-gray-200 rounded-xl p-4 shadow-sm hover:border-indigo-400 hover:bg-indigo-50 hover:shadow-md hover:-translate-y-0.5 transition-all duration-200"
                            >
                                <div>
                                    <p class="font-semibold text-gray-800 group-hover:text-indigo-700">
                                        {{ $category['label'] }}
                                    </p>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Tambahkan data aktivitas
                                    </p>
                                </div>

                                <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 text-xl font-medium group-hover:bg-indigo-600 group-hover:text-white transition-all duration-200">
                                    +
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @else
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                    <p class="text-sm text-gray-600">
                        Lahan ini sudah nonaktif. Penambahan aktivitas baru tidak tersedia.
                    </p>
                </div>
            @endif

        @endif
    </div>
</x-app-layout>