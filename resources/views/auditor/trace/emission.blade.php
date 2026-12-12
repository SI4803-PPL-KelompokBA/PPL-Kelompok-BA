<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Penelusuran Data - Detail Aktivitas
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Detail sumber dan perhitungan aktivitas emisi.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Breadcrumb --}}
            <div class="text-sm text-gray-600">
                <a href="{{ route('auditor.trace.index', [
                    'dari' => $dari,
                    'sampai' => $sampai,
                ]) }}"
                   class="text-blue-600 hover:underline">
                    Penelusuran Data
                </a>

                <span class="mx-2">/</span>

                <a href="{{ route('auditor.trace.land', [
                    'land' => $land->id,
                    'dari' => $dari,
                    'sampai' => $sampai,
                ]) }}"
                   class="text-blue-600 hover:underline">
                    {{ $land->nama_lahan }}
                </a>

                <span class="mx-2">/</span>

                <a href="{{ route('auditor.trace.category', [
                    'land' => $land->id,
                    'kategori' => $kategori,
                    'scope' => $scope,
                    'dari' => $dari,
                    'sampai' => $sampai,
                ]) }}"
                   class="text-blue-600 hover:underline">
                    {{ $configKategori['label'] }}
                </a>

                <span class="mx-2">/</span>

                <span class="font-semibold text-gray-800">
                    Detail Aktivitas
                </span>
            </div>

            {{-- Status Verifikasi --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">
                            Status Verifikasi Perhitungan
                        </h3>

                        <p class="text-sm text-gray-500 mt-1">
                            Perbandingan hasil perhitungan ulang dengan nilai
                            emisi yang tersimpan.
                        </p>
                    </div>

                    @if ($statusVerifikasi === 'cocok')
                        <span class="inline-flex items-center px-4 py-2 rounded-full bg-green-100 text-green-800 font-semibold text-sm">
                            <span class="mr-2">✓</span>
                            Cocok
                        </span>
                    @else
                        <span class="inline-flex items-center px-4 py-2 rounded-full bg-red-100 text-red-800 font-semibold text-sm">
                            <span class="mr-2">!</span>
                            Selisih
                        </span>
                    @endif

                </div>
            </div>

            {{-- Informasi Aktivitas --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-5">
                    Informasi Aktivitas
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">

                    <div>
                        <p class="text-gray-500">Nama Lahan</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ $land->nama_lahan }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Tanggal Aktivitas</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ $emission->tanggal_aktivitas->format('d/m/Y') }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Kategori Aktivitas</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ $configKategori['label'] }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Scope</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ $factor->scope !== null
                                ? 'Scope ' . $factor->scope
                                : 'Tidak ada scope' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Faktor Emisi</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ $factor->nama_faktor }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Nilai Faktor Emisi</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ number_format($factor->nilai_emisi, 6, ',', '.') }}
                            {{ $factor->satuan }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Jumlah Penggunaan</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ number_format($emission->jumlah_penggunaan, 4, ',', '.') }}
                            {{ $factor->satuan }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">ID Aktivitas</p>
                        <p class="font-medium text-gray-800 mt-1">
                            #{{ $emission->id }}
                        </p>
                    </div>

                </div>
            </div>

            {{-- Perhitungan Emisi --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-5">
                    Perhitungan Emisi
                </h3>

                <div class="bg-gray-50 rounded-lg p-5 space-y-4">

                    <div>
                        <p class="text-sm text-gray-500">
                            Rumus perhitungan
                        </p>

                        <p class="text-lg font-semibold text-gray-800 mt-1">
                            Jumlah Penggunaan × Nilai Faktor Emisi
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500">
                            Perhitungan ulang
                        </p>

                        <p class="text-base font-medium text-gray-800 mt-1">
                            {{ number_format($emission->jumlah_penggunaan, 4, ',', '.') }}
                            ×
                            {{ number_format($factor->nilai_emisi, 6, ',', '.') }}
                            =
                            {{ number_format($hasilPerhitungan, 4, ',', '.') }}
                            kg CO₂e
                        </p>
                    </div>

                    <div class="border-t border-gray-200 pt-4 grid grid-cols-1 md:grid-cols-3 gap-4">

                        <div>
                            <p class="text-sm text-gray-500">
                                Hasil Perhitungan Ulang
                            </p>

                            <p class="text-lg font-bold text-blue-600 mt-1">
                                {{ number_format($hasilPerhitungan, 4, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Nilai Tersimpan
                            </p>

                            <p class="text-lg font-bold text-gray-800 mt-1">
                                {{ number_format($totalTersimpan, 4, ',', '.') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">
                                Besar Selisih
                            </p>

                            <p class="text-lg font-bold
                                {{ $statusVerifikasi === 'cocok' ? 'text-green-600' : 'text-red-600' }} mt-1">
                                {{ number_format($selisih, 6, ',', '.') }}
                            </p>
                        </div>

                    </div>
                </div>
            </div>

            {{-- Detail Tambahan --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-5">
                    Detail Tambahan Aktivitas
                </h3>

                @if (count($detailTambahan) > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">

                        @foreach ($detailTambahan as $detail)
                            <div>
                                <p class="text-gray-500">
                                    {{ $detail['label'] }}
                                </p>

                                <p class="font-medium text-gray-800 mt-1">
                                    {{ $detail['value'] }}
                                </p>
                            </div>
                        @endforeach

                    </div>
                @else
                    <p class="text-sm text-gray-500">
                        Tidak ada detail tambahan untuk aktivitas ini.
                    </p>
                @endif
            </div>

            {{-- Bukti Dokumen --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-5">
                    Bukti Dokumen
                </h3>

                @if ($buktiUrl)

                    @if (in_array($ekstensiBukti, ['jpg', 'jpeg', 'png']))
                        <div>
                            <p class="text-sm text-gray-500 mb-3">
                                Pratinjau gambar bukti:
                            </p>

                            <img src="{{ $buktiUrl }}"
                                 alt="Bukti aktivitas emisi"
                                 class="max-w-full max-h-[500px] rounded-lg border border-gray-200 object-contain">
                        </div>

                    @elseif ($ekstensiBukti === 'pdf')
                        <div class="space-y-3">
                            <p class="text-sm text-gray-600">
                                Dokumen bukti tersedia dalam format PDF.
                            </p>

                            <a href="{{ $buktiUrl }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 text-sm">
                                Buka Dokumen PDF
                            </a>
                        </div>

                    @else
                        <a href="{{ $buktiUrl }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="text-blue-600 hover:underline text-sm">
                            Buka Dokumen Bukti
                        </a>
                    @endif

                @else
                    <p class="text-sm text-gray-500">
                        Tidak ada bukti dokumen yang diunggah untuk aktivitas ini.
                    </p>
                @endif
            </div>

            {{-- Informasi Waktu --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-5">
                    Riwayat Pencatatan
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">

                    <div>
                        <p class="text-gray-500">Dibuat Pada</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ $emission->created_at
                                ? $emission->created_at->format('d/m/Y H:i:s')
                                : '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Terakhir Diperbarui</p>
                        <p class="font-medium text-gray-800 mt-1">
                            {{ $emission->updated_at
                                ? $emission->updated_at->format('d/m/Y H:i:s')
                                : '-' }}
                        </p>
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>