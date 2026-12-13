<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Laporan Keberlanjutan</h2>
            <p class="text-sm text-gray-500">Laporan yang telah dikirim ESG Officer untuk diaudit.</p>
        </div>
    </x-slot>

    @php
        $badge = [
            'menunggu_audit' => 'bg-yellow-100 text-yellow-800',
            'revisi'         => 'bg-red-100 text-red-800',
            'disetujui'      => 'bg-green-100 text-green-800',
        ];
    @endphp

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <x-flash />

        <form method="GET" class="bg-white border border-gray-100 shadow-sm rounded-xl p-5 grid grid-cols-1 md:grid-cols-4 gap-3">
            <select name="status" class="border-gray-300 rounded-lg text-sm">
                <option value="">Semua status</option>
                @foreach ($statuses as $key => $label)
                    <option value="{{ $key }}" @selected(request('status') === $key)>{{ $label }}</option>
                @endforeach
            </select>

            <select name="land_id" class="border-gray-300 rounded-lg text-sm">
                <option value="">Semua lahan</option>
                @foreach ($lands as $land)
                    <option value="{{ $land->id }}" @selected(request('land_id') == $land->id)>{{ $land->nama_lahan }}</option>
                @endforeach
            </select>

            <select name="period_id" class="border-gray-300 rounded-lg text-sm">
                <option value="">Semua periode</option>
                @foreach ($periods as $period)
                    <option value="{{ $period->id }}" @selected(request('period_id') == $period->id)>{{ $period->nama }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm rounded-lg">
                    Terapkan
                </button>
                <a href="{{ route('auditor.reports.index') }}"
                   class="px-4 py-2 border border-gray-300 text-gray-600 text-sm rounded-lg hover:bg-gray-50">Reset</a>
            </div>
        </form>

        <div class="bg-white border border-gray-100 shadow-sm rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="p-4 text-left">Lahan</th>
                            <th class="p-4 text-left">Periode</th>
                            <th class="p-4 text-left">Status</th>
                            <th class="p-4 text-right">Emisi (kg CO₂e)</th>
                            <th class="p-4 text-right">Serapan</th>
                            <th class="p-4 text-right">Net</th>
                            <th class="p-4 text-left">Diperbarui</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($reports as $report)
                            <tr class="hover:bg-gray-50">
                                <td class="p-4">{{ $report->land?->nama_lahan ?? '-' }}</td>
                                <td class="p-4">{{ $report->period?->nama ?? $report->periode_laporan }}</td>
                                <td class="p-4">
                                    <span class="px-2 py-1 rounded-full text-xs font-medium {{ $badge[$report->status_audit] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $statuses[$report->status_audit] ?? $report->status_audit }}
                                    </span>
                                </td>
                                <td class="p-4 text-right">{{ number_format($report->total_emisi_dihasilkan, 2) }}</td>
                                <td class="p-4 text-right text-green-600">{{ number_format($report->total_karbon_diserap, 2) }}</td>
                                <td class="p-4 text-right font-semibold">{{ number_format($report->net_emisi, 2) }}</td>
                                <td class="p-4 whitespace-nowrap">{{ $report->updated_at->format('d/m/Y H:i') }}</td>
                                <td class="p-4 text-center">
                                    <a href="{{ route('auditor.reports.show', $report) }}"
                                       class="text-indigo-600 hover:text-indigo-800 font-medium">Lihat</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-8 text-center text-gray-500">
                                    Belum ada laporan yang dikirim untuk diaudit.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($reports->hasPages())
                <div class="p-4 border-t border-gray-100">{{ $reports->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>