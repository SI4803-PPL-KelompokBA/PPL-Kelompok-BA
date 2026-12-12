@php
    $data = $data ?? app(\App\Services\ReportBuilder::class)->build($report);
    $r    = $data['ringkasan'];
    $fmt  = fn ($v, $d = 2) => number_format((float) $v, $d, ',', '.');

    $badge = [
        'draft'          => ['Draft', 'border-slate-200 bg-slate-100 text-slate-700', 'bg-slate-400'],
        'revisi'         => ['Revisi', 'border-amber-200 bg-amber-50 text-amber-800', 'bg-amber-500'],
        'menunggu_audit' => ['Menunggu audit', 'border-sky-200 bg-sky-50 text-sky-800', 'bg-sky-500'],
        'disetujui'      => ['Disetujui', 'border-emerald-200 bg-emerald-50 text-emerald-800', 'bg-emerald-500'],
    ];
    [$statusLabel, $statusCls, $statusDot] = $badge[$report->status_audit]
        ?? [$report->status_audit, 'border-slate-200 bg-slate-100 text-slate-600', 'bg-slate-400'];

    $stat = [
        ['Emisi Dihasilkan', $fmt($r['emisi']) . ' kg CO₂e', 'border-t-slate-500', 'text-slate-900'],
        ['Karbon Diserap', $fmt($r['serap']) . ' kg CO₂e', 'border-t-teal-500', 'text-teal-700'],
        ['Net Emisi', $fmt($r['net']) . ' kg CO₂e', 'border-t-emerald-600', $r['net'] <= 0 ? 'text-emerald-700' : 'text-slate-900'],
        ['Total Produksi', $r['produksi_kg'] !== null ? $fmt($r['produksi_kg']) . ' kg' : '-', 'border-t-slate-400', 'text-slate-900'],
        ['PCF', $r['pcf'] !== null ? $fmt($r['pcf'], 4) . ' kg CO₂e/kg' : '-', 'border-t-emerald-700', 'text-emerald-700'],
        ['Target Pengurangan Lahan', $r['target_persen'] !== null ? $fmt($r['target_persen']) . '%' : '-', 'border-t-teal-600', 'text-slate-900'],
    ];
    $th = 'bg-gradient-to-r from-emerald-900 to-teal-900 text-[11px] font-bold uppercase tracking-wider text-emerald-100';
@endphp

<div class="space-y-7 text-sm">

    {{-- Header --}}
    <div class="flex flex-wrap items-start justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600">Laporan Keberlanjutan</p>
            <h3 class="mt-1 text-xl font-extrabold tracking-tight text-slate-900">{{ $data['land']->nama_lahan ?? '-' }}</h3>
            <p class="text-xs text-slate-500">Periode: {{ $report->periode_laporan }}</p>
        </div>
        <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-[11px] font-bold {{ $statusCls }}">
            <span class="h-1.5 w-1.5 rounded-full {{ $statusDot }}"></span>{{ $statusLabel }}
        </span>
    </div>

    @if ($report->status_audit === 'revisi' && $report->catatan_auditor)
        <div class="rounded-2xl border border-amber-200 bg-amber-50 p-4 text-amber-900">
            <p class="text-xs font-bold uppercase tracking-wider">Catatan Auditor</p>
            <p class="mt-1 text-sm">{{ $report->catatan_auditor }}</p>
        </div>
    @endif

    {{-- Ringkasan --}}
    <section>
        <h4 class="mb-3 text-base font-bold text-slate-900">Ringkasan</h4>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($stat as [$label, $value, $border, $color])
                <div class="rounded-2xl border border-t-4 border-slate-200/80 {{ $border }} bg-white p-4 shadow-sm">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">{{ $label }}</p>
                    <p class="mt-2 font-mono text-lg font-extrabold {{ $color }}">{{ $value }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Per kategori --}}
    <section>
        <h4 class="mb-3 text-base font-bold text-slate-900">Per Kategori</h4>
        <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
            <table class="min-w-full divide-y divide-slate-200 text-left text-xs sm:text-sm">
                <thead class="{{ $th }}">
                    <tr>
                        <th class="py-3 pl-4 pr-3">Kategori</th>
                        <th class="px-3 py-3 text-right">Jumlah Entri</th>
                        <th class="px-3 py-3 text-right">Total Jumlah</th>
                        <th class="py-3 pl-3 pr-4 text-right">Total Emisi (kg CO₂e)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($data['per_kategori'] as $k)
                        <tr class="hover:bg-emerald-50/50">
                            <td class="py-3 pl-4 pr-3 font-bold text-slate-900">{{ $k['label'] }}</td>
                            <td class="px-3 py-3 text-right font-mono">{{ $k['entri'] }}</td>
                            <td class="px-3 py-3 text-right font-mono">{{ $fmt($k['jumlah']) }}</td>
                            <td class="py-3 pl-3 pr-4 text-right font-mono font-bold {{ $k['emisi'] < 0 ? 'text-emerald-700' : 'text-slate-900' }}">{{ $fmt($k['emisi']) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-6 text-center text-xs text-slate-500">Tidak ada entri.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Per scope --}}
    <section>
        <h4 class="mb-3 text-base font-bold text-slate-900">Per Scope</h4>
        <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
            <table class="min-w-full divide-y divide-slate-200 text-left text-xs sm:text-sm">
                <thead class="{{ $th }}">
                    <tr>
                        <th class="py-3 pl-4 pr-3">Scope</th>
                        <th class="py-3 pl-3 pr-4 text-right">Total Emisi (kg CO₂e)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @foreach ($data['per_scope'] as $s)
                        <tr class="hover:bg-emerald-50/50">
                            <td class="py-3 pl-4 pr-3 font-bold {{ $s['label'] === 'Penyerapan' ? 'text-emerald-700' : 'text-slate-900' }}">{{ $s['label'] }}</td>
                            <td class="py-3 pl-3 pr-4 text-right font-mono font-bold {{ $s['emisi'] < 0 ? 'text-emerald-700' : 'text-slate-900' }}">{{ $fmt($s['emisi']) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- Lampiran --}}
    <section>
        <h4 class="mb-3 text-base font-bold text-slate-900">Lampiran: Daftar Entri</h4>
        <div class="overflow-x-auto rounded-2xl border border-slate-200/80">
            <table class="min-w-full divide-y divide-slate-200 text-left text-xs sm:text-sm">
                <thead class="{{ $th }}">
                    <tr>
                        <th class="py-3 pl-4 pr-3">Tanggal</th>
                        <th class="px-3 py-3">Kategori</th>
                        <th class="px-3 py-3">Faktor</th>
                        <th class="px-3 py-3 text-right">Jumlah</th>
                        <th class="px-3 py-3 text-right">Emisi (kg CO₂e)</th>
                        <th class="py-3 pl-3 pr-4">Bukti</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse ($data['lampiran'] as $e)
                        <tr class="hover:bg-emerald-50/50">
                            <td class="whitespace-nowrap py-3 pl-4 pr-3">{{ $e->tanggal_aktivitas?->format('d/m/Y') }}</td>
                            <td class="px-3 py-3">{{ config("cbam.kategori.{$e->kategori_aktivitas}.label", ucwords(str_replace('_', ' ', $e->kategori_aktivitas))) }}</td>
                            <td class="px-3 py-3">{{ $e->factor->nama_faktor ?? '-' }}</td>
                            <td class="px-3 py-3 text-right font-mono">{{ $fmt($e->jumlah_penggunaan) }}</td>
                            <td class="px-3 py-3 text-right font-mono font-bold {{ $e->total_emisi_kotor < 0 ? 'text-emerald-700' : 'text-slate-900' }}">{{ $fmt($e->total_emisi_kotor) }}</td>
                            <td class="py-3 pl-3 pr-4">
                                @if ($e->bukti_dokumen)
                                    <a href="{{ asset('storage/'.$e->bukti_dokumen) }}" target="_blank"
                                       class="font-semibold text-emerald-700 underline hover:text-emerald-900">Lihat</a>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-xs text-slate-500">Tidak ada entri.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>