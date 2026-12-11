@php
    $sel = 'mt-1.5 w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-4 pr-10 text-sm font-medium text-slate-900 transition hover:border-emerald-500 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10';
    $selStyle = '-webkit-appearance:none;-moz-appearance:none;appearance:none;background-image:none';
@endphp
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-600 sm:text-sm">ESG Management System</p>
                <h2 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-900 sm:text-3xl">Buat Laporan Keberlanjutan</h2>
            </div>
            <a href="{{ route('esg.reports.index') }}"
               class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-700 p-7 shadow-lg sm:p-8">
                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-medium text-emerald-50">Sustainability Report Registration</span>
                    <h3 class="mt-4 text-2xl font-bold text-white sm:text-3xl">Buat Laporan Baru</h3>
                    <p class="mt-3 text-sm leading-relaxed text-emerald-100 sm:text-base">
                        Pilih lahan aktif dan periode. Angka emisi diambil otomatis dari data Inputter pada rentang periode tersebut.
                    </p>
                </div>
                <div class="absolute -right-10 -top-20 h-64 w-64 rounded-full border-[30px] border-white/5"></div>
                <div class="absolute -bottom-24 right-20 h-52 w-52 rounded-full bg-emerald-400/10 blur-2xl"></div>
            </div>

            @if ($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 p-5">
                    <h3 class="font-semibold text-red-800">Terdapat kesalahan pengisian data</h3>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-5 sm:px-8">
                    <h3 class="text-lg font-bold text-gray-900">Informasi Laporan</h3>
                    <p class="mt-1 text-sm text-gray-500">Lengkapi data di bawah ini.</p>
                </div>

                <form method="POST" action="{{ route('esg.reports.store') }}" class="space-y-6 px-6 py-6 sm:px-8">
                    @csrf

                    <div>
                        <label for="land_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Lahan</label>
                        <div class="relative">
                            <select id="land_id" name="land_id" style="{{ $selStyle }}" class="{{ $sel }}">
                                <option value="">Pilih lahan aktif</option>
                                @foreach ($lands as $l)
                                    <option value="{{ $l->id }}" @selected(old('land_id') == $l->id)>{{ $l->nama_lahan }}</option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-400">▾</div>
                        </div>
                    </div>

                    <div>
                        <label for="period_id" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Periode</label>
                        <div class="relative">
                            <select id="period_id" name="period_id" style="{{ $selStyle }}" class="{{ $sel }}">
                                <option value="">Pilih periode</option>
                                @foreach ($periods as $p)
                                    <option value="{{ $p->id }}" @selected(old('period_id') == $p->id)>
                                        {{ $p->nama }} ({{ $p->tanggal_mulai->format('d/m/Y') }} – {{ $p->tanggal_selesai->format('d/m/Y') }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="pointer-events-none absolute inset-y-0 right-4 flex items-center text-slate-400">▾</div>
                        </div>
                        @if ($periods->isEmpty())
                            <p class="mt-1.5 text-xs font-semibold text-amber-700">
                                Belum ada periode. <a href="{{ route('esg.periods.create') }}" class="underline">Buat periode dulu</a>.
                            </p>
                        @endif
                    </div>

                    <div>
                        <label for="total_produksi_kg" class="block text-xs font-bold uppercase tracking-wider text-slate-700">Total Produksi (kg), opsional</label>
                        <input id="total_produksi_kg" name="total_produksi_kg" type="number" step="any" min="0"
                               value="{{ old('total_produksi_kg') }}" placeholder="Contoh: 1000"
                               class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-900 transition hover:border-emerald-500 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                        <p class="mt-1.5 text-[11px] text-slate-500">Diperlukan untuk menghitung PCF. Kosongkan jika belum ada.</p>
                    </div>

                    <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
                        <a href="{{ route('esg.reports.index') }}"
                           class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
                        <button class="rounded-xl bg-emerald-600 px-5 py-2 text-xs font-bold text-white shadow-md shadow-emerald-600/20 hover:bg-emerald-700 active:scale-95">
                            Buat Laporan
                        </button>
                    </div>
                </form>
            </div>

            <p class="pb-3 text-center text-xs text-gray-400">ESG Management System · Sustainability Report Registration</p>
        </div>
    </div>
</x-app-layout>