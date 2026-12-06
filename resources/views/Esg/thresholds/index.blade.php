<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Ambang Batas Emisi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-4 bg-red-100 text-red-800 rounded-lg">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="text-lg font-semibold text-gray-800">
                    Pemantauan Emisi Tahun {{ $year }}
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Total emisi hanya menghitung emisi positif. Penyerapan karbon tidak termasuk.
                </p>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Nama Lahan
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Ambang Batas (kg CO₂e)
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Emisi Tahun Ini
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Persentase
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Status
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Perbarui Ambang Batas
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($lands as $land)
                                @php
                                    $percentage = $land->persentase_emisi;
                                    $progress = $percentage !== null
                                        ? min($percentage, 100)
                                        : ($land->status_ambang === 'Terlampaui' ? 100 : 0);

                                    $statusClass = match ($land->status_ambang) {
                                        'Aman' => 'bg-green-100 text-green-800',
                                        'Mendekati' => 'bg-yellow-100 text-yellow-800',
                                        'Terlampaui' => 'bg-red-100 text-red-800',
                                        default => 'bg-gray-100 text-gray-700',
                                    };

                                    $progressClass = match ($land->status_ambang) {
                                        'Aman' => 'bg-green-500',
                                        'Mendekati' => 'bg-yellow-500',
                                        'Terlampaui' => 'bg-red-500',
                                        default => 'bg-gray-400',
                                    };
                                @endphp

                                <tr>
                                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                        {{ $land->nama_lahan }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $land->batas_emisi_maksimal !== null
                                            ? number_format((float) $land->batas_emisi_maksimal, 2, ',', '.')
                                            : 'Tidak dipantau' }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ number_format((float) ($land->total_emisi_tahun_ini ?? 0), 2, ',', '.') }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-700">
                                        {{ $percentage !== null
                                            ? number_format($percentage, 2, ',', '.') . '%'
                                            : '—' }}

                                        <div class="w-32 bg-gray-200 rounded-full h-2 mt-2">
                                            <div
                                                class="{{ $progressClass }} h-2 rounded-full"
                                                style="width: {{ $progress }}%">
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusClass }}">
                                            {{ $land->status_ambang }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <form
                                            action="{{ route('esg.thresholds.update', $land) }}"
                                            method="POST"
                                            class="flex flex-col gap-2"
                                        >
                                            @csrf
                                            @method('PATCH')

                                            <input
                                                type="number"
                                                name="batas_emisi_maksimal"
                                                min="0"
                                                step="0.0001"
                                                value="{{ $land->batas_emisi_maksimal }}"
                                                placeholder="Kosongkan jika tidak dipantau"
                                                class="w-48 rounded-md border-gray-300 text-sm"
                                            >

                                            <button
                                                type="submit"
                                                class="w-fit px-3 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700"
                                            >
                                                Simpan
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                        Belum ada data lahan.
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
