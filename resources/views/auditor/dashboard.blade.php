<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-emerald-700">Auditor</p>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard Audit Emisi</h1>
            <p class="text-sm text-slate-500">Pemantauan data, perubahan emisi, dan capaian target per lahan.</p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-emerald-50/40 to-teal-50/30 py-7">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('dashboard') }}"
                  class="grid grid-cols-1 gap-4 rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm md:grid-cols-2 xl:grid-cols-4 xl:items-end">
                <div>
                    <label for="year" class="mb-1.5 block text-sm font-semibold text-slate-700">Tahun monitoring</label>
                    <input id="year" name="year" type="number" min="2000" max="{{ now()->year + 10 }}"
                           value="{{ $year }}" required
                           class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                </div>
                <div>
                    <label for="land_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Lahan</label>
                    <select id="land_id" name="land_id"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        <option value="">Semua lahan</option>
                        @foreach ($landOptions as $land)
                            <option value="{{ $land->id }}" @selected((string) $landId === (string) $land->id)>
                                {{ $land->nama_lahan }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="period_id" class="mb-1.5 block text-sm font-semibold text-slate-700">Periode</label>
                    <select id="period_id" name="period_id"
                            class="w-full rounded-xl border-slate-300 text-sm focus:border-emerald-600 focus:ring-emerald-600">
                        <option value="">Semua periode tahun {{ $year }}</option>
                        @foreach ($periods as $period)
                            <option value="{{ $period->id }}" @selected((string) $periodId === (string) $period->id)>
                                {{ $period->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button class="flex-1 rounded-xl bg-emerald-700 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-800">
                        Terapkan filter
                    </button>
                    <a href="{{ route('dashboard') }}"
                       class="rounded-xl border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-50">
                        Reset
                    </a>
                </div>
            </form>

            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @php
                    $cards = [
                        ['label' => 'Lahan dipantau', 'value' => number_format($stats['total_lands']), 'detail' => 'Sesuai filter lahan'],
                        ['label' => 'Data emisi', 'value' => number_format($stats['total_activities']), 'detail' => 'Entri pada rentang tanggal terpilih'],
                        ['label' => 'Total emisi positif', 'value' => number_format($stats['gross_emissions'], 2, ',', '.'), 'detail' => 'kg CO₂e · emisi net ' . number_format($stats['net_emissions'], 2, ',', '.') . ' kg CO₂e'],
                        ['label' => 'Periode dengan data', 'value' => number_format($stats['periods_with_data']), 'detail' => 'Dari periode yang terdaftar pada tahun ' . $year],
                        ['label' => 'Target tercapai', 'value' => number_format($stats['achieved_count']), 'detail' => 'Evaluasi target tahunan sesuai modul ESG'],
                        ['label' => 'Belum mencapai target', 'value' => number_format($stats['not_achieved_count']), 'detail' => 'Termasuk status dalam progres; ' . number_format($stats['unevaluable_count']) . ' lahan belum dapat dievaluasi'],
                    ];
                @endphp

                @foreach ($cards as $index => $card)
                    <article class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-sm font-medium text-slate-500">{{ $card['label'] }}</p>
                                <p class="mt-3 break-words text-2xl font-bold text-slate-900">{{ $card['value'] }}</p>
                            </div>
                            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl
                                {{ ['bg-emerald-50 text-emerald-700', 'bg-blue-50 text-blue-700', 'bg-rose-50 text-rose-700', 'bg-teal-50 text-teal-700', 'bg-green-50 text-green-700', 'bg-orange-50 text-orange-700'][$index] }}">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    @if ($index === 0)
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 20h18M5 20V8l7-4 7 4v12M9 20v-6h6v6"/>
                                    @elseif ($index === 1)
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                                    @elseif ($index === 2)
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18m0-18c-4 2-6 5-6 9 0 3 2 5 6 6m0-15c4 2 6 5 6 9 0 3-2 5-6 6"/>
                                    @elseif ($index === 3)
                                        <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="2"/><path stroke-linecap="round" stroke-width="2" d="M16 3v4M8 3v4M3 10h18"/>
                                    @elseif ($index === 4)
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 12 4 4L19 6"/>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0Z"/>
                                    @endif
                                </svg>
                            </span>
                        </div>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500">{{ $card['detail'] }}</p>
                    </article>
                @endforeach
            </section>

            <section class="grid grid-cols-1 gap-4 md:grid-cols-2">
                @foreach ([['Emisi net tertinggi', $highestLand, 'text-rose-700', 'bg-rose-50'], ['Emisi net terendah', $lowestLand, 'text-emerald-700', 'bg-emerald-50']] as [$title, $land, $color, $background])
                    <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                        <p class="text-sm font-medium text-slate-500">{{ $title }}</p>
                        @if ($land)
                            <div class="mt-3 flex flex-wrap items-baseline justify-between gap-2">
                                <h2 class="text-lg font-bold text-slate-900">{{ $land['nama_lahan'] }}</h2>
                                <span class="rounded-lg px-3 py-1.5 text-sm font-bold {{ $color }} {{ $background }}">
                                    {{ number_format($land['net_emissions'], 2, ',', '.') }} kg CO₂e
                                </span>
                            </div>
                        @else
                            <p class="mt-3 text-sm text-slate-500">Belum ada data emisi pada pilihan periode.</p>
                        @endif
                    </article>
                @endforeach
            </section>

            @include('dashboards.charts')

            <section class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm">
                <div class="border-b border-slate-100 p-5">
                    <h2 class="text-lg font-bold text-slate-900">Monitoring Lahan per Periode</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Emisi positif per periode; status target menggunakan evaluasi tahunan yang sama dengan modul Target ESG.
                    </p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-emerald-950 text-xs uppercase tracking-wide text-emerald-50">
                            <tr>
                                <th class="px-5 py-3 text-left">Lahan</th>
                                <th class="px-5 py-3 text-left">Periode</th>
                                <th class="px-5 py-3 text-right">Total emisi (kg CO₂e)</th>
                                <th class="px-5 py-3 text-right">Batas target tahunan (kg CO₂e)</th>
                                <th class="px-5 py-3 text-left">Status target</th>
                                <th class="px-5 py-3 text-left">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($landPeriodRows as $row)
                                <tr class="hover:bg-emerald-50/50">
                                    <td class="px-5 py-4 font-semibold text-slate-800">{{ $row['land']->nama_lahan }}</td>
                                    <td class="px-5 py-4">{{ $row['period']->nama }}</td>
                                    <td class="px-5 py-4 text-right">
                                        {{ $row['jumlah_entri'] > 0 ? number_format($row['total_emisi'], 2, ',', '.') : 'Belum ada data' }}
                                    </td>
                                    <td class="px-5 py-4 text-right">{{ $row['target_cap'] !== null ? number_format($row['target_cap'], 2, ',', '.') : 'Belum tersedia' }}</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                            {{ $row['status_code'] === 'achieved' ? 'bg-emerald-100 text-emerald-800' : (in_array($row['status_code'], ['in_progress', 'not_achieved'], true) ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600') }}">
                                            {{ $row['status_label'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        <a href="{{ route('auditor.trace.land', $row['land']) }}"
                                           class="font-semibold text-emerald-700 hover:text-emerald-900">
                                            Lihat detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Tidak ada periode atau lahan yang sesuai filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm">
                <div class="border-b border-slate-100 p-5">
                    <h2 class="text-lg font-bold text-slate-900">Peringkat Emisi Net Lahan</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        @if ($selectedPeriod)
                            Berdasarkan emisi net pada periode {{ $selectedPeriod->nama }}.
                        @else
                            Berdasarkan total emisi bertanda tahunan {{ $year }}.
                        @endif
                    </p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr><th class="px-5 py-3 text-left">Peringkat</th><th class="px-5 py-3 text-left">Lahan</th><th class="px-5 py-3 text-right">Emisi net (kg CO₂e)</th><th class="px-5 py-3 text-right">Batas target tahunan (kg CO₂e)</th></tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($ranking as $index => $land)
                                <tr><td class="px-5 py-3 font-semibold text-emerald-800">#{{ $index + 1 }}</td><td class="px-5 py-3">{{ $land['nama_lahan'] }}</td><td class="px-5 py-3 text-right">{{ $land['has_data'] ? number_format($land['net_emissions'], 2, ',', '.') : 'Belum ada data' }}</td><td class="px-5 py-3 text-right">{{ $land['target_cap'] !== null ? number_format($land['target_cap'], 2, ',', '.') : '—' }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">Tidak ada lahan yang sesuai filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
