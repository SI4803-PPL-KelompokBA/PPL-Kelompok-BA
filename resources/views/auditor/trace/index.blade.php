<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Penelusuran Data Emisi
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Telusuri data emisi dan penyerapan karbon dari seluruh lahan.
            </p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Filter Periode --}}
            <div class="bg-white shadow-sm rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Filter Periode
                </h3>

                <form method="GET"
                      action="{{ route('auditor.trace.index') }}"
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

            {{-- Ringkasan Seluruh Lahan --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white shadow-sm rounded-lg p-6">
                    <p class="text-sm text-gray-500">Total Emisi</p>
                    <p class="text-2xl font-bold text-red-600 mt-2">
                        {{ number_format($ringkasan->total_emisi, 4, ',', '.') }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">kg CO₂e</p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6">
                    <p class="text-sm text-gray-500">Total Penyerapan</p>
                    <p class="text-2xl font-bold text-green-600 mt-2">
                        {{ number_format($ringkasan->total_penyerapan, 4, ',', '.') }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">kg CO₂e</p>
                </div>

                <div class="bg-white shadow-sm rounded-lg p-6">
                    <p class="text-sm text-gray-500">Net Emisi</p>
                    <p class="text-2xl font-bold text-gray-800 mt-2">
                        {{ number_format($ringkasan->net_emisi, 4, ',', '.') }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">kg CO₂e</p>
                </div>

            </div>

            {{-- Tabel Seluruh Lahan --}}
            <div class="bg-white shadow-sm rounded-lg overflow-hidden">

                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Ringkasan Emisi Berdasarkan Lahan
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Pilih lahan untuk melihat rincian emisi dan penyerapan karbon.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Nama Lahan
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Lokasi
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Koordinat
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                    Emisi (kg CO₂e)
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                    Penyerapan (kg CO₂e)
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                    Net (kg CO₂e)
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">
                                    Kontribusi
                                </th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                    Aksi
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">

                            @forelse ($dataLahan as $land)
                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-800">
                                        {{ $land->nama_lahan }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        {{ $land->lokasi }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600">
                                        @if ($land->latitude !== null && $land->longitude !== null)
                                            {{ $land->latitude }}, {{ $land->longitude }}
                                        @else
                                            <span class="text-gray-400">
                                                Belum tersedia
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 text-sm text-right text-red-600">
                                        {{ number_format($land->total_emisi, 4, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-right text-green-600">
                                        {{ number_format($land->total_penyerapan, 4, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-right font-medium text-gray-800">
                                        {{ number_format($land->net_emisi, 4, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-right text-gray-800">
                                        {{ number_format($land->kontribusi, 2, ',', '.') }}%
                                    </td>

                                    <td class="px-6 py-4 text-center">
                                        <a href="{{ route('auditor.trace.land', [
                                            'land' => $land->id,
                                            'dari' => $dari,
                                            'sampai' => $sampai
                                        ]) }}"
                                           class="!text-blue-600 underline hover:text-blue-800 font-medium">
                                            Telusuri
                                        </a>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="8"
                                        class="px-6 py-8 text-center text-sm text-gray-500">
                                        Belum ada data lahan yang tersedia.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>