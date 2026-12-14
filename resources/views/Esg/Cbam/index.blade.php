@php
    $n   = fn ($v, $d = 2) => number_format((float) $v, $d, ',', '.');
    $f   = fn ($v) => rtrim(rtrim(number_format((float) $v, 6, ',', '.'), '0'), ',');
    $sel = 'w-full rounded-xl border border-slate-300 bg-white py-2 pl-3.5 pr-10 text-xs font-medium text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10 sm:text-sm';
    $selStyle = '-webkit-appearance:none;-moz-appearance:none;appearance:none;background-image:none';
    $th = 'bg-gradient-to-r from-emerald-900 to-teal-900 text-[11px] font-bold uppercase tracking-wider text-emerald-100';
    $blockStyle = [
        'A' => ['border-t-emerald-600', 'bg-emerald-500'],
        'B' => ['border-t-sky-500', 'bg-sky-500'],
        'C' => ['border-t-teal-500', 'bg-teal-500'],
    ];
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600 sm:text-sm">ESG Management System</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Laporan CBAM</h2>
                <p class="mt-1 text-xs text-slate-500 sm:text-sm">Rincian emisi terkandung dalam produk ekspor per scope, kategori, dan faktor.</p>
            </div>
            @if ($data)
                <a href="{{ route('esg.cbam.export', $query) }}"
                   class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-md shadow-emerald-600/20 transition hover:bg-emerald-700 active:scale-95 sm:self-auto">
                    Unduh CSV
                </a>
            @endif
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-emerald-50/40 to-teal-50/30 py-8 text-slate-800 antialiased">
        <div class="mx-auto max-w-7xl space-y-7 px-4 sm:px-6 lg:px-8">

            {{-- Banner simulasi --}}
            <div class="flex items-start gap-3 rounded-2xl border border-amber-300 bg-amber-50 p-4 text-amber-900 shadow-sm">
                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-500 text-xs font-bold text-white">!</span>
                <div>
                    <p class="text-sm font-bold">Simulasi kesiapan pelaporan CBAM, bukan dokumen resmi</p>
                    <p class="mt-0.5 text-xs text-amber-800">Halaman ini hanya membantu menyiapkan data. Angka dihitung langsung dari data emisi dan tidak disimpan.</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 shadow-sm">
                    <p class="text-sm font-bold text-rose-800">Terdapat kesalahan pada filter</p>
                    <ul class="mt-1 list-disc space-y-0.5 pl-5 text-xs text-rose-700">
                        @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
                    </ul>
                </div>
            @endif

            {{-- Hero --}}
            <header class="relative overflow-hidden rounded-2xl border border-emerald-700/50 bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-800 p-6 text-white shadow-xl shadow-emerald-950/15 sm:p-8">
                <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full bg-emerald-400/10 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-20 right-1/3 h-64 w-64 rounded-full bg-teal-300/10 blur-2xl"></div>
                <div class="relative z-10 max-w-2xl space-y-3">
                    <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-500/10 px-3.5 py-1 text-xs font-semibold text-emerald-300">
                        <span class="flex h-2 w-2 rounded-full bg-emerald-400"></span>
                        <span>CBAM Readiness</span>
                    </div>
                    <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Emisi Terkandung Produk Ekspor</h1>
                    <p class="text-xs leading-relaxed text-emerald-100/90 sm:text-sm">
                        Pilih periode, lalu lihat rincian Scope 1 + 2 sebagai emisi terkandung produk, Scope 3 sebagai informasi rantai pasok, dan penyerapan karbon sebagai blok terpisah.
                    </p>
                </div>
            </header>

            {{-- Filter --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-[0_10px_30px_-5px_rgba(15,23,42,0.07)]">
                <div class="border-b border-slate-200/80 bg-slate-50/50 p-5 sm:p-6">
                    <h2 class="text-base font-bold text-slate-900 sm:text-lg">Filter Laporan</h2>
                    <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">Periode wajib dipilih. Lahan kosong berarti semua lahan.</p>
                </div>

                <form method="GET" action="{{ route('esg.cbam.index') }}" class="grid grid-cols-1 gap-4 p-5 sm:p-6 md:grid-cols-4 md:items-end">
                    <div>
                        <label for="period_id" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Periode</label>
                        <div class="relative">
                            <select id="period_id" name="period_id" style="{{ $selStyle }}" class="{{ $sel }}">
                                <option value="">Pilih periode</option>
                                @foreach ($periods as $p)
                                    <option value="{{ $p->id }}" @selected(($query['period_id'] ?? '') == $p->id)>{{ $p->nama }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400">▾</div>
                        </div>
                    </div>

                    <div>
                        <label for="land_id" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Lahan</label>
                        <div class="relative">
                            <select id="land_id" name="land_id" style="{{ $selStyle }}" class="{{ $sel }}">
                                <option value="">Semua lahan</option>
                                @foreach ($lands as $l)
                                    <option value="{{ $l->id }}" @selected(($query['land_id'] ?? '') == $l->id)>{{ $l->nama_lahan }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400">▾</div>
                        </div>
                    </div>

                    <div>
                        <label for="produksi_kg" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-slate-700">Produksi (kg)</label>
                        <input id="produksi_kg" name="produksi_kg" type="number" step="any" min="0"
                               value="{{ $query['produksi_kg'] ?? '' }}" placeholder="Contoh: 1000"
                               class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs font-bold text-slate-900 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10 sm:text-sm">
                    </div>

                    <div class="flex items-center gap-3">
                        <button class="rounded-xl bg-emerald-600 px-5 py-2 text-xs font-bold text-white shadow-md shadow-emerald-600/20 hover:bg-emerald-700 active:scale-95 sm:text-sm">Tampilkan</button>
                        @if ($query)
                            <a href="{{ route('esg.cbam.index') }}" class="text-xs font-semibold text-slate-500 underline">Reset</a>
                        @endif
                    </div>
                </form>

                @if ($data)
                    <div class="border-t border-slate-100 bg-slate-50/50 px-5 py-3 text-xs text-slate-600 sm:px-6">
                        Sumber produksi: <strong class="text-slate-800">{{ $data['produksi_sumber'] }}</strong>
                        @if ($data['ada_laporan'] && $data['produksi_input'] !== null)
                            · Input manual ({{ $n($data['produksi_input']) }} kg) tidak dipakai karena laporan sudah ada.
                        @endif
                        · {{ $data['entriCount'] }} entri emisi pada {{ $data['land']?->nama_lahan ?? 'semua lahan' }}.
                    </div>
                @endif
            </section>

            @if (! $data)
                {{-- State kosong --}}
                @if (! $errors->any())
                    <section class="rounded-2xl border border-slate-200/80 bg-white p-12 text-center shadow-sm">
                        <h3 class="text-sm font-bold text-slate-800">Pilih Periode untuk Melihat Rincian</h3>
                        <p class="mt-1 text-xs text-slate-500">Rincian emisi per scope akan muncul setelah periode dipilih.</p>
                        @if ($periods->isEmpty())
                            <a href="{{ route('esg.periods.create') }}"
                               class="mt-4 inline-flex rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700">Buat Periode</a>
                        @endif
                    </section>
                @endif
            @else
                @php
                    $t = $data['totals'];
                    $i = $data['intensitas'];
                    $stat = [
                        ['Scope 1 + 2', $n($t['scope12']), 'kg CO₂e', 'border-t-emerald-600', 'text-emerald-700', 'Emisi terkandung produk'],
                        ['Scope 3', $n($t['scope3']), 'kg CO₂e', 'border-t-sky-500', 'text-sky-700', 'Informasi rantai pasok'],
                        ['Penyerapan', $n($t['serapan']), 'kg CO₂e', 'border-t-teal-500', 'text-teal-700', 'Karbon diserap'],
                        ['Net Emisi', $n($t['net']), 'kg CO₂e', 'border-t-slate-500', $t['net'] <= 0 ? 'text-emerald-700' : 'text-slate-900', 'Total bruto dikurangi penyerapan'],
                    ];
                    $intens = [
                        ['Intensitas Scope 1 + 2', $i['scope12'], 'border-t-emerald-600'],
                        ['Intensitas Total Bruto', $i['bruto'], 'border-t-sky-500'],
                        ['Intensitas Net', $i['net'], 'border-t-slate-500'],
                    ];
                @endphp

                {{-- Ringkasan --}}
                <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($stat as [$label, $val, $unit, $border, $color, $hint])
                        <div class="rounded-2xl border border-t-4 border-slate-200/80 {{ $border }} bg-white p-5 shadow-[0_10px_25px_-5px_rgba(15,23,42,0.08)]">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ $label }}</p>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="font-mono text-2xl font-extrabold tracking-tight {{ $color }}">{{ $val }}</span>
                                <span class="text-xs font-bold text-slate-500">{{ $unit }}</span>
                            </div>
                            <p class="mt-3 border-t border-slate-100 pt-2.5 text-xs text-slate-500">{{ $hint }}</p>
                        </div>
                    @endforeach
                </section>

                {{-- Intensitas --}}
                <section class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                    @foreach ($intens as [$label, $val, $border])
                        <div class="rounded-2xl border border-t-4 border-slate-200/80 {{ $border }} bg-white p-5 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ $label }}</p>
                            <p class="mt-2 font-mono text-2xl font-extrabold text-slate-900">
                                {{ $val !== null ? $n($val, 4) : '-' }}
                                @if ($val !== null)<span class="text-xs font-bold text-slate-500">kg CO₂e/kg</span>@endif
                            </p>
                            @if ($val === null)
                                <p class="mt-2 text-[11px] text-slate-500">Isi produksi (&gt; 0) untuk menghitung intensitas.</p>
                            @endif
                        </div>
                    @endforeach
                </section>

                {{-- Tiga blok rincian --}}
                @foreach ($data['blocks'] as $block)
                    @php [$border, $dot] = $blockStyle[$block['key']]; @endphp
                    <section class="overflow-hidden rounded-2xl border border-t-4 border-slate-200/80 {{ $border }} bg-white shadow-[0_10px_30px_-5px_rgba(15,23,42,0.07)]">
                        <div class="flex flex-wrap items-start justify-between gap-3 border-b border-slate-200/80 bg-slate-50/50 p-5 sm:p-6">
                            <div class="max-w-2xl">
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full {{ $dot }}"></span>
                                    <h2 class="text-base font-bold text-slate-900 sm:text-lg">{{ $block['title'] }}</h2>
                                </div>
                                <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">{{ $block['subtitle'] }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Total Blok</p>
                                <p class="font-mono text-xl font-extrabold {{ $block['subtotal'] < 0 ? 'text-emerald-700' : 'text-slate-900' }}">{{ $n($block['subtotal']) }}
                                    <span class="text-xs font-bold text-slate-500">kg CO₂e</span></p>
                            </div>
                        </div>

                        <div class="divide-y divide-slate-200">
                            @foreach ($block['scopes'] as $scope)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full text-left text-xs sm:text-sm">
                                        <thead class="{{ $th }}">
                                            <tr>
                                                <th class="py-3 pl-5 pr-3">{{ $scope['label'] }}: Kategori / Faktor</th>
                                                <th class="px-3 py-3 text-right">Jumlah</th>
                                                <th class="px-3 py-3">Satuan</th>
                                                <th class="px-3 py-3 text-right">Nilai Faktor</th>
                                                <th class="py-3 pl-3 pr-5 text-right">Emisi (kg CO₂e)</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-slate-100 bg-white">
                                            @forelse ($scope['categories'] as $cat)
                                                <tr class="bg-slate-50">
                                                    <td colspan="4" class="py-2 pl-5 pr-3 text-xs font-bold uppercase tracking-wider text-slate-700">{{ $cat['label'] }}</td>
                                                    <td class="py-2 pl-3 pr-5 text-right font-mono text-xs font-bold {{ $cat['subtotal'] < 0 ? 'text-emerald-700' : 'text-slate-700' }}">{{ $n($cat['subtotal']) }}</td>
                                                </tr>
                                                @foreach ($cat['rows'] as $r)
                                                    <tr class="hover:bg-emerald-50/50">
                                                        <td class="py-2.5 pl-9 pr-3 font-medium text-slate-900">{{ $r['nama'] }}</td>
                                                        <td class="px-3 py-2.5 text-right font-mono">{{ $n($r['jumlah']) }}</td>
                                                        <td class="px-3 py-2.5 text-slate-600">{{ $r['satuan'] }}</td>
                                                        <td class="px-3 py-2.5 text-right font-mono">
                                                            {{ $f($r['nilai']) }}
                                                            <span class="block text-[10px] text-slate-400">{{ $r['satuan_faktor'] }}</span>
                                                        </td>
                                                        <td class="py-2.5 pl-3 pr-5 text-right font-mono font-bold {{ $r['emisi'] < 0 ? 'text-emerald-700' : 'text-slate-900' }}">{{ $n($r['emisi']) }}</td>
                                                    </tr>
                                                @endforeach
                                            @empty
                                                <tr><td colspan="5" class="p-5 text-center text-xs text-slate-500">Tidak ada entri pada {{ $scope['label'] }}.</td></tr>
                                            @endforelse
                                        </tbody>
                                        <tfoot>
                                            <tr class="bg-emerald-50/60">
                                                <td colspan="4" class="py-3 pl-5 pr-3 text-xs font-bold uppercase tracking-wider text-emerald-900">Subtotal {{ $scope['label'] }}</td>
                                                <td class="py-3 pl-3 pr-5 text-right font-mono font-extrabold {{ $scope['subtotal'] < 0 ? 'text-emerald-700' : 'text-slate-900' }}">{{ $n($scope['subtotal']) }}</td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach

                {{-- Total bruto dan net --}}
                <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                    <table class="min-w-full text-sm">
                        <tbody class="divide-y divide-slate-100">
                            <tr><td class="py-3 pl-5 pr-3 text-slate-600">Emisi terkandung produk (Scope 1 + 2)</td><td class="py-3 pl-3 pr-5 text-right font-mono font-bold">{{ $n($t['scope12']) }}</td></tr>
                            <tr><td class="py-3 pl-5 pr-3 text-slate-600">Emisi rantai pasok (Scope 3)</td><td class="py-3 pl-3 pr-5 text-right font-mono font-bold">{{ $n($t['scope3']) }}</td></tr>
                            <tr class="bg-slate-50"><td class="py-3 pl-5 pr-3 font-bold text-slate-900">Total bruto</td><td class="py-3 pl-3 pr-5 text-right font-mono font-extrabold">{{ $n($t['bruto']) }}</td></tr>
                            <tr><td class="py-3 pl-5 pr-3 text-slate-600">Penyerapan karbon</td><td class="py-3 pl-3 pr-5 text-right font-mono font-bold text-emerald-700">-{{ $n($t['serapan']) }}</td></tr>
                            <tr class="bg-emerald-50/60"><td class="py-3 pl-5 pr-3 font-bold text-emerald-900">Net emisi (kg CO₂e)</td><td class="py-3 pl-3 pr-5 text-right font-mono text-lg font-extrabold {{ $t['net'] <= 0 ? 'text-emerald-700' : 'text-slate-900' }}">{{ $n($t['net']) }}</td></tr>
                        </tbody>
                    </table>
                </section>

                <aside class="rounded-2xl border border-slate-200/80 bg-white p-4 text-xs leading-relaxed text-slate-600 shadow-sm">
                    <p class="font-bold text-slate-900">Catatan perhitungan</p>
                    <p>Total bruto adalah Scope 1 + 2 + 3. Net emisi adalah total bruto dikurangi penyerapan karbon. Angka dihitung langsung dari data emisi pada periode terpilih sehingga sama dengan halaman Periode dan Laporan Keberlanjutan, kecuali laporan yang sudah dibuat belum dihitung ulang.</p>
                </aside>
            @endif

            <p class="pb-3 text-center text-xs text-slate-400">ESG Management System · Simulasi kesiapan pelaporan CBAM</p>
        </div>
    </div>
</x-app-layout>