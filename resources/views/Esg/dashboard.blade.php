<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <p class="text-xs font-bold uppercase tracking-[.18em] text-emerald-700">ESG Officer</p>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard Monitoring Emisi</h1>
            <p class="text-sm text-slate-500">
                Kinerja lahan, tren emisi, dan pencapaian target tahun {{ $year }}.
            </p>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-emerald-50/40 to-teal-50/30 py-7">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('dashboard') }}"
                  class="grid grid-cols-1 gap-4 rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm sm:grid-cols-3 sm:items-end">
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
                        ['label' => 'Lahan terdaftar', 'value' => number_format($stats['total_lands']), 'detail' => 'Sesuai filter lahan'],
                        ['label' => 'Total emisi positif', 'value' => number_format($stats['gross_emissions'], 2, ',', '.'), 'detail' => 'kg CO₂e · tahun ' . $year],
                        ['label' => 'Target reduksi kumulatif', 'value' => number_format($stats['target_reduction'], 2, ',', '.'), 'detail' => 'kg CO₂e · dihitung dari baseline dan target tiap lahan'],
                        ['label' => 'Rata-rata progres target', 'value' => $stats['target_progress'] === null ? 'Belum tersedia' : number_format($stats['target_progress'], 1, ',', '.') . '%', 'detail' => 'Rata-rata lahan dengan baseline dan target yang dapat dievaluasi'],
                        ['label' => 'Target tercapai', 'value' => number_format($stats['achieved_count']), 'detail' => 'Lahan yang memenuhi target tahunan'],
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
                                {{ ['bg-emerald-50 text-emerald-700', 'bg-rose-50 text-rose-700', 'bg-amber-50 text-amber-700', 'bg-teal-50 text-teal-700', 'bg-green-50 text-green-700', 'bg-orange-50 text-orange-700'][$index] }}">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    @if ($index === 0)
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 20h18M5 20V8l7-4 7 4v12M9 20v-6h6v6"/>
                                    @elseif ($index === 1 || $index === 2)
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18m0-18c-4 2-6 5-6 9 0 3 2 5 6 6m0-15c4 2 6 5 6 9 0 3-2 5-6 6"/>
                                    @elseif ($index === 3)
                                        <circle cx="12" cy="12" r="9" stroke-width="2"/><path stroke-linecap="round" stroke-width="2" d="M12 7v5l3 2"/>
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
                @foreach ([['Lahan dengan emisi net tertinggi', $highestLand, 'text-rose-700', 'bg-rose-50'], ['Lahan dengan emisi net terendah', $lowestLand, 'text-emerald-700', 'bg-emerald-50']] as [$title, $land, $color, $background])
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
                            <p class="mt-3 text-sm text-slate-500">Belum ada data emisi pada tahun {{ $year }}.</p>
                        @endif
                    </article>
                @endforeach
            </section>

            @include('dashboards.charts')

            <section class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm">
                <div class="flex flex-col gap-2 border-b border-slate-100 p-5 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Monitoring Target per Lahan</h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Baseline {{ $year - 1 }} dibandingkan dengan aktual {{ $year }}. Status mengikuti perhitungan modul Target ESG.
                        </p>
                    </div>
                    <a href="{{ route('esg.targets.index', ['year' => $year]) }}"
                       class="text-sm font-semibold text-emerald-700 hover:text-emerald-900">
                        Buka pengaturan target →
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-emerald-950 text-xs uppercase tracking-wide text-emerald-50">
                            <tr>
                                <th class="px-5 py-3 text-left">Lahan</th>
                                <th class="px-5 py-3 text-right">Baseline (kg CO₂e)</th>
                                <th class="px-5 py-3 text-right">Aktual (kg CO₂e)</th>
                                <th class="px-5 py-3 text-right">Target reduksi</th>
                                <th class="px-5 py-3 text-right">Progres</th>
                                <th class="px-5 py-3 text-left">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @forelse ($landRows as $land)
                                <tr class="hover:bg-emerald-50/50">
                                    <td class="px-5 py-4 font-semibold text-slate-800">{{ $land->nama_lahan }}</td>
                                    <td class="px-5 py-4 text-right">{{ $land->baseline_emission !== null ? number_format((float) $land->baseline_emission, 2, ',', '.') : '—' }}</td>
                                    <td class="px-5 py-4 text-right">{{ $land->current_emission !== null ? number_format((float) $land->current_emission, 2, ',', '.') : '—' }}</td>
                                    <td class="px-5 py-4 text-right">{{ $land->target_pengurangan_emisi !== null ? number_format((float) $land->target_pengurangan_emisi, 2, ',', '.') . '%' : 'Belum ditentukan' }}</td>
                                    <td class="px-5 py-4 text-right">{{ $land->progress_percentage !== null ? number_format((float) $land->progress_percentage, 1, ',', '.') . '%' : '—' }}</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold
                                            {{ $land->status_code === 'achieved' ? 'bg-emerald-100 text-emerald-800' : (in_array($land->status_code, ['in_progress', 'not_achieved'], true) ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600') }}">
                                            {{ $land->status_label }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Tidak ada lahan yang sesuai filter.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="overflow-hidden rounded-2xl border border-emerald-100 bg-white shadow-sm">
                <div class="border-b border-slate-100 p-5">
                    <h2 class="text-lg font-bold text-slate-900">Peringkat Emisi Net Lahan</h2>
                    <p class="mt-1 text-sm text-slate-500">Urutan berdasarkan total emisi bertanda pada tahun {{ $year }}.</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                            <tr><th class="px-5 py-3 text-left">Peringkat</th><th class="px-5 py-3 text-left">Lahan</th><th class="px-5 py-3 text-right">Emisi net (kg CO₂e)</th><th class="px-5 py-3 text-right">Batas target (kg CO₂e)</th></tr>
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
