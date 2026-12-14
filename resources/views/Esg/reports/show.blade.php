<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600 sm:text-sm">ESG Management System</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Detail Laporan</h2>
                <p class="mt-1 text-xs text-slate-500 sm:text-sm">{{ $report->land->nama_lahan ?? '-' }} · {{ $report->periode_laporan }}</p>
            </div>
            <a href="{{ route('esg.reports.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-emerald-50/40 to-teal-50/30 py-8 text-slate-800 antialiased">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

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

            {{-- Bar aksi --}}
            <div class="flex flex-wrap items-center justify-end gap-3 rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
                <a href="{{ route('esg.reports.print', $report) }}" target="_blank"
                   class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-slate-50 active:scale-95">Cetak</a>

                @if ($editable)
                    <form method="POST" action="{{ route('esg.reports.regenerate', $report) }}">
                        @csrf
                        <button class="rounded-xl border border-slate-200 bg-slate-100 px-4 py-2 text-xs font-bold text-slate-700 transition hover:bg-emerald-50 hover:text-emerald-700 active:scale-95">Hitung Ulang</button>
                    </form>
                    <form method="POST" action="{{ route('esg.reports.submit', $report) }}"
                          onsubmit="return confirm('Kirim laporan ke Auditor? Laporan tidak bisa diubah setelah dikirim.')">
                        @csrf
                        <button class="rounded-xl bg-emerald-600 px-4 py-2 text-xs font-bold text-white shadow-md shadow-emerald-600/20 transition hover:bg-emerald-700 active:scale-95">Kirim ke Auditor</button>
                    </form>
                @endif

                @if ($report->status_audit === 'draft')
                    <form method="POST" action="{{ route('esg.reports.destroy', $report) }}"
                          onsubmit="return confirm('Hapus laporan ini?')">
                        @csrf @method('DELETE')
                        <button class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-100 active:scale-95">Hapus</button>
                    </form>
                @endif
            </div>

            @if ($editable)
                <aside class="rounded-2xl border border-slate-200/80 bg-white p-4 text-xs leading-relaxed text-slate-600 shadow-sm">
                    <p class="font-bold text-slate-900">Tentang angka laporan</p>
                    <p>Angka ringkasan adalah snapshot saat laporan dibuat atau terakhir dihitung ulang. Klik "Hitung Ulang" jika data emisi berubah. Saat dikirim, snapshot disegarkan otomatis.</p>
                </aside>
            @endif

            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-[0_10px_30px_-5px_rgba(15,23,42,0.07)] sm:p-8">
                @include('reports._detail', ['report' => $report, 'data' => $data])
            </div>
        </div>
    </div>
</x-app-layout>