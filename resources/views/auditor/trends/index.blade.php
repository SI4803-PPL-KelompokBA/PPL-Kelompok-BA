<x-app-layout>
    <div class="min-h-screen bg-slate-50">

        {{-- HEADER --}}
        <div class="bg-gradient-to-r from-slate-950 via-slate-900 to-emerald-950">
            <div class="max-w-7xl mx-auto px-6 py-9">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                    <div>
                        <div class="flex items-center gap-2 text-emerald-300 text-xs font-semibold uppercase tracking-[0.2em] mb-3">
                            <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                            Auditor Workspace
                        </div>

                        <h1 class="text-3xl md:text-4xl font-bold text-white tracking-tight">
                            Tren Efisiensi Karbon
                        </h1>

                        <p class="text-slate-300 mt-2 text-sm md:text-base">
                            Analisis perkembangan emisi dan efektivitas pengurangan karbon.
                        </p>
                    </div>

                    <div class="rounded-xl border border-white/15 bg-white/10 px-5 py-3">
                        <p class="text-xs text-slate-300">Total Periode</p>
                        <p class="text-2xl font-bold text-white">
                            {{ $periods->count() }}
                            <span class="text-sm font-normal text-slate-300">periode</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-8 space-y-7">

            {{-- FILTER --}}
            <section class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
                <div class="flex items-center gap-3 mb-5">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4h18M6 8h12m-9 4h6m-4 4h2m-1 0v4"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-800">Filter Analisis</h2>
                        <p class="text-xs text-slate-500">
                            Pilih lahan untuk melihat tren secara spesifik.
                        </p>
                    </div>
                </div>

                <form method="GET" action="{{ route('auditor.trends.index') }}"
                    class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">

                    <div class="md:col-span-2">
                        <label for="land_id" class="block text-sm font-semibold text-slate-700 mb-2">
                            Lokasi Lahan
                        </label>

                        <select name="land_id" id="land_id"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-500 focus:ring-emerald-500">

                            <option value="">Semua Lahan</option>

                            @foreach ($lands as $land)
                                <option value="{{ $land->id }}"
                                    @selected((string) $landId === (string) $land->id)>
                                    {{ $land->nama_lahan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                            class="flex-1 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-sm px-5 py-3 transition">
                            Terapkan Filter
                        </button>

                        <a href="{{ route('auditor.trends.index') }}"
                            class="rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 font-semibold text-sm px-4 py-3 transition">
                            Reset
                        </a>
                    </div>
                </form>
            </section>

            {{-- STATISTIK --}}
            <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">

                {{-- TOTAL EMISI --}}
                <div class="relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Emisi</p>
                            <h3 class="text-2xl font-bold text-slate-800 mt-3">
                                {{ number_format($periods->sum('total_emisi'), 2, ',', '.') }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-2">kg CO₂e</p>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-red-50 text-red-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 3v3m0 12v3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1M3 12h3m12 0h3M5.6 18.4l2.1-2.1m8.6-8.6 2.1-2.1"/>
                            </svg>
                        </div>
                    </div>

                    <div class="absolute bottom-0 left-0 h-1 w-full bg-red-500"></div>
                </div>

                {{-- TOTAL PENYERAPAN --}}
                <div class="relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-6 shadow-sm">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Penyerapan</p>
                            <h3 class="text-2xl font-bold text-emerald-600 mt-3">
                                {{ number_format($periods->sum('total_serapan'), 2, ',', '.') }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-2">kg CO₂e</p>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4"/>
                            </svg>
                        </div>
                    </div>

                    <div class="absolute bottom-0 left-0 h-1 w-full bg-emerald-500"></div>
                </div>

                {{-- NET EMISI --}}
                <div class="relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-6 shadow-sm sm:col-span-2 xl:col-span-1">
                    <div class="flex justify-between items-start">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Akumulasi Net Emisi</p>
                            <h3 class="text-2xl font-bold text-blue-700 mt-3">
                                {{ number_format($periods->sum('net_emisi'), 2, ',', '.') }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-2">kg CO₂e</p>
                        </div>

                        <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 17l6-6 4 4 8-8"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 7h6v6"/>
                            </svg>
                        </div>
                    </div>

                    <div class="absolute bottom-0 left-0 h-1 w-full bg-blue-500"></div>
                </div>
            </section>

            {{-- RINGKASAN --}}
            <section class="rounded-2xl overflow-hidden bg-gradient-to-r from-emerald-700 to-teal-600 shadow-sm">
                <div class="p-6 md:p-7">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                        <div>
                            <div class="flex items-center gap-2 text-emerald-100 text-xs font-semibold uppercase tracking-wider">
                                <span class="w-2 h-2 rounded-full bg-white"></span>
                                Insight Efisiensi
                            </div>

                            @if ($summary)
                                <h2 class="text-2xl font-bold text-white mt-3">
                                    @if ($summary['persentase'] > 0)
                                        Net Emisi Berhasil Turun
                                    @elseif ($summary['persentase'] < 0)
                                        Net Emisi Mengalami Kenaikan
                                    @else
                                        Net Emisi Tidak Berubah
                                    @endif
                                </h2>

                                <p class="text-emerald-50 text-sm mt-2">
                                    Net emisi
                                    {{ $summary['persentase'] > 0 ? 'turun' : ($summary['persentase'] < 0 ? 'naik' : 'tidak berubah') }}
                                    sebesar
                                    {{ number_format(abs($summary['persentase']), 2, ',', '.') }}%
                                    dari {{ $summary['periode_sebelumnya'] }}
                                    ke {{ $summary['periode_sekarang'] }}.
                                </p>
                            @else
                                <h2 class="text-2xl font-bold text-white mt-3">
                                    Belum Ada Perbandingan
                                </h2>

                                <p class="text-emerald-50 text-sm mt-2">
                                    Perbandingan reduksi belum dapat dihitung karena data periode sebelumnya belum tersedia atau net emisinya tidak lebih besar dari nol.
                                </p>
                            @endif
                        </div>

                        @if ($summary)
                            <div class="rounded-2xl bg-white/15 border border-white/20 px-7 py-5 text-center">
                                <p class="text-xs text-emerald-50">Perubahan Net Emisi</p>

                                <p class="text-4xl font-bold text-white mt-1">
                                    {{ $summary['persentase'] > 0 ? '+' : '' }}{{ number_format($summary['persentase'], 2, ',', '.') }}%
                                </p>
                            </div>
                        @endif
                    </div>

                    @if ($selectedLand)
                        <div class="mt-5 pt-4 border-t border-white/20 text-sm text-emerald-50">
                            Target pengurangan lahan:
                            <strong class="text-white">
                                {{ number_format((float) $selectedLand->target_pengurangan_emisi, 2, ',', '.') }}%
                            </strong>
                        </div>
                    @endif
                </div>
            </section>

            {{-- GRAFIK NET EMISI --}}
            <section class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">
                            Visualisasi Tren Net Emisi
                        </h2>

                        <p class="text-sm text-slate-500 mt-1">
                            Perkembangan net emisi karbon dari satu periode ke periode berikutnya.
                        </p>
                    </div>

                    <span class="text-xs font-semibold bg-blue-50 text-blue-700 px-3 py-2 rounded-lg">
                        kg CO₂e
                    </span>
                </div>

                @if ($periods->isNotEmpty())
                    <div class="relative h-80">
                        <canvas id="trendChart"></canvas>
                    </div>
                @else
                    <div class="py-16 text-center">
                        <p class="text-slate-500 text-sm">
                            Belum ada data untuk divisualisasikan.
                        </p>
                    </div>
                @endif
            </section>

            {{-- TABEL RIWAYAT TREN --}}
            <section class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-6 border-b border-slate-100">
                    <h2 class="text-lg font-bold text-slate-800">
                        Riwayat Tren per Periode
                    </h2>

                    <p class="text-sm text-slate-500 mt-1">
                        Rincian kinerja emisi dan pencapaian target setiap periode pelaporan.
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm whitespace-nowrap">
                        <thead class="bg-slate-50 text-slate-500 uppercase text-xs tracking-wide">
                            <tr>
                                <th class="px-5 py-4 text-left">Periode</th>
                                <th class="px-5 py-4 text-right">Total Emisi</th>
                                <th class="px-5 py-4 text-right">Penyerapan</th>
                                <th class="px-5 py-4 text-right">Net Emisi</th>
                                <th class="px-5 py-4 text-right">Reduksi</th>
                                <th class="px-5 py-4 text-right">Intensitas</th>
                                <th class="px-5 py-4 text-center">Status Audit</th>

                                @if ($selectedLand)
                                    <th class="px-5 py-4 text-center">Target</th>
                                @endif
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @forelse ($periods as $period)
                                <tr class="hover:bg-slate-50/80 transition">
                                    <td class="px-5 py-4 font-semibold text-slate-800">
                                        {{ $period->nama }}
                                    </td>

                                    <td class="px-5 py-4 text-right text-red-600 font-medium">
                                        {{ number_format($period->total_emisi, 2, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-right text-emerald-600 font-medium">
                                        {{ number_format($period->total_serapan, 2, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4 text-right font-bold text-slate-800">
                                        {{ number_format($period->net_emisi, 2, ',', '.') }}
                                    </td>

                                    {{-- PERSENTASE REDUKSI --}}
                                    <td class="px-5 py-4 text-right">
                                        @if ($period->persentase_reduksi !== null)
                                            <span class="inline-flex items-center gap-1 font-semibold {{ $period->persentase_reduksi >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                                                {{ $period->persentase_reduksi > 0 ? '+' : '' }}{{ number_format($period->persentase_reduksi, 2, ',', '.') }}%
                                            </span>
                                        @else
                                            <span class="text-slate-400">-</span>
                                        @endif
                                    </td>

                                    {{-- INTENSITAS --}}
                                    <td class="px-5 py-4 text-right text-slate-600">
                                        {{ $period->intensitas !== null ? number_format($period->intensitas, 4, ',', '.') : '-' }}
                                    </td>

                                    {{-- STATUS AUDIT --}}
                                    <td class="px-5 py-4 text-center">
                                        @php
                                            $statusClass = match ($period->status_laporan) {
                                                'menunggu' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200',
                                                'disetujui' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200',
                                                'revisi' => 'bg-red-50 text-red-700 ring-1 ring-red-200',
                                                'draft' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200',
                                                default => 'bg-slate-100 text-slate-600 ring-1 ring-slate-200',
                                            };

                                            $statusLabel = match ($period->status_laporan) {
                                                'belum ada' => 'Belum Ada',
                                                'menunggu' => 'Menunggu',
                                                'disetujui' => 'Disetujui',
                                                'revisi' => 'Revisi',
                                                'draft' => 'Draft',
                                                default => ucfirst($period->status_laporan),
                                            };
                                        @endphp

                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>

                                    {{-- TARGET PENGURANGAN --}}
                                    @if ($selectedLand)
                                        <td class="px-5 py-4 text-center">
                                            <div class="flex flex-col items-center gap-2">

                                                <span class="font-semibold text-slate-700">
                                                    @if ($period->target_pengurangan_emisi !== null)
                                                        {{ number_format($period->target_pengurangan_emisi, 2, ',', '.') }}%
                                                    @else
                                                        -
                                                    @endif
                                                </span>

                                                @if ($period->target_tercapai === true)
                                                    <span class="inline-flex px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-semibold">
                                                        Tercapai
                                                    </span>
                                                @elseif ($period->target_tercapai === false)
                                                    <span class="inline-flex px-3 py-1 rounded-full bg-red-50 text-red-700 text-xs font-semibold">
                                                        Belum tercapai
                                                    </span>
                                                @else
                                                    <span class="inline-flex px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-semibold">
                                                        Belum dapat dihitung
                                                    </span>
                                                @endif

                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $selectedLand ? 8 : 7 }}"
                                        class="px-5 py-14 text-center text-slate-500">
                                        Belum ada data periode pelaporan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 text-xs text-slate-500">
                    Seluruh nilai emisi dan penyerapan ditampilkan dalam kg CO₂e.
                </div>
            </section>

        </div>
    </div>

    {{-- CHART.JS --}}
    @if ($periods->isNotEmpty())
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const canvas = document.getElementById('trendChart');

                if (!canvas || typeof Chart === 'undefined') {
                    return;
                }

                new Chart(canvas, {
                    type: 'line',

                    data: {
                        labels: @json($periods->pluck('nama')->values()),

                        datasets: [
                            {
                                label: 'Net Emisi',
                                data: @json($periods->pluck('net_emisi')->values()),
                                borderColor: '#3b82f6',
                                backgroundColor: 'rgba(59, 130, 246, 0.10)',
                                fill: true,
                                tension: 0.35,
                                borderWidth: 3,
                                pointRadius: 4,
                                pointHoverRadius: 6
                            }
                        ]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },

                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    padding: 22,
                                    font: {
                                        size: 12
                                    }
                                }
                            },

                            tooltip: {
                                backgroundColor: '#0f172a',
                                padding: 12,
                                displayColors: true
                            }
                        },

                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: '#64748b'
                                }
                            },

                            y: {
                                grid: {
                                    color: '#f1f5f9'
                                },
                                ticks: {
                                    color: '#64748b'
                                },
                                title: {
                                    display: true,
                                    text: 'kg CO₂e',
                                    color: '#64748b'
                                }
                            }
                        }
                    }
                });
            });
        </script>
    @endif
</x-app-layout>