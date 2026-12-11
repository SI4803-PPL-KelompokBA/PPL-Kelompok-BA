<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Penelusuran Data - Daftar Aktivitas
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Daftar aktivitas emisi berdasarkan kategori dan scope.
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

                <span class="font-semibold text-gray-800">
                    {{ $configKategori['label'] }}
                    -
                    {{ $scope === 'none' ? 'Tanpa Scope' : 'Scope ' . $scope }}
                </span>
            </div>

            {{-- Informasi Kategori --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800">
                    {{ $configKategori['label'] }}
                </h3>

                <div class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500">Nama Lahan</p>
                        <p class="font-medium text-gray-800">
                            {{ $land->nama_lahan }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Kategori</p>
                        <p class="font-medium text-gray-800">
                            {{ $configKategori['label'] }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Scope</p>
                        <p class="font-medium text-gray-800">
                            {{ $scope === 'none' ? 'Tidak ada scope' : 'Scope ' . $scope }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- Filter Periode --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Filter Periode
                </h3>

                <form method="GET"
                      action="{{ route('auditor.trace.category', [
                          'land' => $land->id,
                          'kategori' => $kategori,
                          'scope' => $scope,
                      ]) }}"
                      class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <div>
                        <label for="dari"
                               class="block text-sm font-medium text-gray-700 mb-1">
                            Dari Tanggal
                        </label>

                        <input type="date"
                               id="dari"
                               name="dari"
                               value="{{ $dari }}"
                               class="w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div>
                        <label for="sampai"
                               class="block text-sm font-medium text-gray-700 mb-1">
                            Sampai Tanggal
                        </label>

                        <input type="date"
                               id="sampai"
                               name="sampai"
                               value="{{ $sampai }}"
                               class="w-full rounded-md border-gray-300 shadow-sm">
                    </div>

                    <div class="flex items-end">
                        <button type="submit"
                                class="w-full px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                            Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>

            {{-- Tabel Aktivitas --}}
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Daftar Aktivitas Emisi
                    </h3>

                    <p class="text-sm text-gray-500 mt-1">
                        Total {{ $aktivitas->total() }} aktivitas ditemukan.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Tanggal
                                </th>

                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Faktor Emisi
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                    Jumlah Penggunaan
                                </th>

                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                    Total Emisi (kg CO₂e)
                                </th>

                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                    Bukti
                                </th>

                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">

                            @forelse ($aktivitas as $item)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-800">
                                        {{ $item->tanggal_aktivitas->format('d/m/Y') }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-800">
                                        {{ $item->factor->nama_faktor ?? '-' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-right text-gray-800">
                                        {{ number_format($item->jumlah_penggunaan, 4, ',', '.') }}
                                        {{ $item->factor->satuan ?? '' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-right font-medium
                                        {{ $item->total_emisi_kotor < 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ number_format($item->total_emisi_kotor, 4, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        @if ($item->bukti_dokumen)
                                            <span class="text-green-600 text-sm">
                                                Tersedia
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-sm">
                                                Tidak ada
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('auditor.trace.emission', [
                                            'land' => $land->id,
                                            'kategori' => $kategori,
                                            'scope' => $scope,
                                            'emission' => $item->id,
                                            'dari' => $dari,
                                            'sampai' => $sampai,
                                        ]) }}"
                                           class="!text-blue-600 underline hover:text-blue-800 font-medium">
                                            Lihat Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6"
                                        class="px-6 py-8 text-center text-sm text-gray-500">
                                        Tidak ada aktivitas pada kategori dan periode ini.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($aktivitas->hasPages())
                    <div class="p-6 border-t border-gray-200">
                        {{ $aktivitas->links() }}
                    </div>
                @endif

            </div>

        </div>
    </div>
</x-app-layout>