@php
    $badge = [
        'draft'          => ['Draft', 'border-slate-200 bg-slate-100 text-slate-700', 'bg-slate-400'],
        'revisi'         => ['Revisi', 'border-amber-200 bg-amber-50 text-amber-800', 'bg-amber-500'],
        'menunggu_audit' => ['Menunggu audit', 'border-sky-200 bg-sky-50 text-sky-800', 'bg-sky-500'],
        'disetujui'      => ['Disetujui', 'border-emerald-200 bg-emerald-50 text-emerald-800', 'bg-emerald-500'],
    ];
    $total = $counts->sum();
    $cards = [
        ['Total Laporan', $total, 'border-t-slate-500', 'text-slate-900', 'Seluruh laporan terdaftar'],
        ['Draft / Revisi', ($counts['draft'] ?? 0) + ($counts['revisi'] ?? 0), 'border-t-amber-500', 'text-amber-700', 'Masih bisa diubah'],
        ['Menunggu Audit', $counts['menunggu_audit'] ?? 0, 'border-t-sky-500', 'text-sky-700', 'Sedang ditinjau Auditor'],
        ['Disetujui', $counts['disetujui'] ?? 0, 'border-t-emerald-600', 'text-emerald-700', 'Final, tidak bisa diubah'],
    ];
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600 sm:text-sm">ESG Management System</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Laporan Keberlanjutan</h2>
                <p class="mt-1 text-xs text-slate-500 sm:text-sm">Susun laporan emisi per lahan dan periode, lalu kirim ke Auditor.</p>
            </div>
            <a href="{{ route('esg.reports.create') }}"
               class="inline-flex items-center justify-center gap-2 self-start rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-bold text-white shadow-md shadow-emerald-600/20 transition hover:bg-emerald-700 active:scale-95 sm:self-auto">
                + Buat Laporan
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-emerald-50/40 to-teal-50/30 py-8 text-slate-800 antialiased">
        <div class="mx-auto max-w-7xl space-y-7 px-4 sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900 shadow-sm">
                    <p class="text-sm font-semibold">{{ session('success') }}</p>
                    <button type="button" onclick="this.parentElement.remove()" class="rounded-lg px-2 text-emerald-600 hover:bg-emerald-100">✕</button>
                </div>
            @endif

            @if ($errors->has('aksi'))
                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm font-semibold text-rose-800 shadow-sm">
                    {{ $errors->first('aksi') }}
                </div>
            @endif

            {{-- Hero --}}
            <header class="relative overflow-hidden rounded-2xl border border-emerald-700/50 bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-800 p-6 text-white shadow-xl shadow-emerald-950/15 sm:p-8">
                <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full bg-emerald-400/10 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-20 right-1/3 h-64 w-64 rounded-full bg-teal-300/10 blur-2xl"></div>
                <div class="relative z-10 max-w-2xl space-y-3">
                    <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-500/10 px-3.5 py-1 text-xs font-semibold text-emerald-300">
                        <span class="flex h-2 w-2 rounded-full bg-emerald-400"></span>
                        <span>Sustainability Report</span>
                    </div>
                    <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Laporan Keberlanjutan per Lahan</h1>
                    <p class="text-xs leading-relaxed text-emerald-100/90 sm:text-sm">
                        Setiap laporan merangkum aktivitas, emisi, serapan, dan jejak karbon produk (PCF) pada satu lahan dan satu periode.
                    </p>
                </div>
            </header>

            {{-- Statistik --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($cards as [$label, $val, $border, $color, $hint])
                    <div class="rounded-2xl border border-t-4 border-slate-200/80 {{ $border }} bg-white p-5 shadow-[0_10px_25px_-5px_rgba(15,23,42,0.08)]">
                        <p class="text-xs font-bold uppercase tracking-wider text-slate-500">{{ $label }}</p>
                        <p class="mt-2 font-mono text-3xl font-extrabold tracking-tight {{ $color }}">{{ $val }}</p>
                        <p class="mt-3 border-t border-slate-100 pt-2.5 text-xs text-slate-500">{{ $hint }}</p>
                    </div>
                @endforeach
            </section>

            {{-- Tabel --}}
            <section class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-[0_10px_30px_-5px_rgba(15,23,42,0.07)]">
                <div class="border-b border-slate-200/80 bg-slate-50/50 p-5 sm:p-6">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h2 class="text-base font-bold text-slate-900 sm:text-lg">Daftar Laporan</h2>
                            <p class="mt-0.5 text-xs text-slate-500 sm:text-sm">Cari berdasarkan nama lahan atau saring berdasarkan status.</p>
                        </div>

                        <form method="GET" action="{{ route('esg.reports.index') }}" class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-center">
                            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama lahan..."
                                   class="min-w-[220px] rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-medium text-slate-900 placeholder-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10 sm:text-sm">
                            <div class="relative min-w-[200px]">
                                <select name="status" onchange="this.form.submit()"
                                        style="-webkit-appearance:none;-moz-appearance:none;appearance:none;background-image:none"
                                        class="w-full rounded-xl border border-slate-300 bg-white py-2 pl-3.5 pr-10 text-xs font-medium text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10 sm:text-sm">
                                    <option value="">Semua Status</option>
                                    @foreach ($badge as $key => $b)
                                        <option value="{{ $key }}" @selected($status === $key)>{{ $b[0] }}</option>
                                    @endforeach
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400">▾</div>
                            </div>
                            <button class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700 sm:text-sm">Cari</button>
                            @if ($q !== '' || $status)
                                <a href="{{ route('esg.reports.index') }}" class="text-center text-xs font-semibold text-slate-500 underline">Reset</a>
                            @endif
                        </form>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs sm:text-sm">
                        <thead class="bg-gradient-to-r from-emerald-900 to-teal-900 text-[11px] font-bold uppercase tracking-wider text-emerald-100">
                            <tr>
                                <th class="py-4 pl-5 pr-3">Lahan</th>
                                <th class="px-3 py-4">Periode</th>
                                <th class="px-3 py-4 text-right">Net Emisi (kg CO₂e)</th>
                                <th class="px-3 py-4">Status</th>
                                <th class="py-4 pl-3 pr-5 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white">
                            @forelse ($reports as $r)
                                @php [$label, $cls, $dot] = $badge[$r->status_audit] ?? [$r->status_audit, 'border-slate-200 bg-slate-100 text-slate-600', 'bg-slate-400']; @endphp
                                <tr class="transition-colors hover:bg-emerald-50/50">
                                    <td class="py-4 pl-5 pr-3 font-bold text-slate-900">{{ $r->land->nama_lahan ?? '-' }}</td>
                                    <td class="px-3 py-4 text-slate-700">{{ $r->periode_laporan }}</td>
                                    <td class="px-3 py-4 text-right font-mono font-bold text-slate-900">{{ number_format($r->net_emisi, 2, ',', '.') }}</td>
                                    <td class="px-3 py-4">
                                        <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $cls }}">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>{{ $label }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap py-4 pl-3 pr-5 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('esg.reports.show', $r) }}"
                                               class="rounded-xl border border-slate-200 bg-slate-100 px-3 py-1.5 text-xs font-bold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700">Lihat</a>
                                            @if ($r->status_audit === 'draft')
                                                <form method="POST" action="{{ route('esg.reports.destroy', $r) }}"
                                                      onsubmit="return confirm('Hapus laporan ini?')">
                                                    @csrf @method('DELETE')
                                                    <button class="rounded-xl border border-rose-200 bg-rose-50 px-3 py-1.5 text-xs font-bold text-rose-700 transition hover:bg-rose-100">Hapus</button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="p-12 text-center">
                                        <h3 class="text-sm font-bold text-slate-800">Belum Ada Laporan</h3>
                                        <p class="mt-1 text-xs text-slate-500">Buat laporan pertama untuk lahan dan periode yang sudah memiliki data emisi.</p>
                                        <a href="{{ route('esg.reports.create') }}"
                                           class="mt-4 inline-flex rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white hover:bg-emerald-700">Buat Laporan</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($reports->hasPages())
                    <div class="border-t border-slate-100 px-5 py-4">{{ $reports->links() }}</div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>