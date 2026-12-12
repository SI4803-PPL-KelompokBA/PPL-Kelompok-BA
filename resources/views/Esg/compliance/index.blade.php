<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-emerald-700">
                    <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                    <span>ESG Management System</span>
                </div>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-slate-900">
                    CBAM Compliance
                </h2>
                <p class="mt-0.5 text-sm text-slate-600">
                    Pengaturan dan pengelolaan parameter referensi Carbon Border Adjustment Mechanism (CBAM).
                </p>
            </div>

            <div class="inline-flex w-fit items-center gap-2 rounded-full border px-4 py-1.5 text-xs font-semibold shadow-sm {{ $hasSavedSettings ? 'border-emerald-200 bg-emerald-50 text-emerald-800' : 'border-amber-200 bg-amber-50 text-amber-800' }}">
                <span class="h-2 w-2 rounded-full {{ $hasSavedSettings ? 'bg-emerald-600' : 'bg-amber-500' }}"></span>
                <span>
                    {{ $hasSavedSettings ? 'Menggunakan Pengaturan Tersimpan' : 'Menggunakan Nilai Default Awal' }}
                </span>
            </div>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8 antialiased">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Hero Banner — Forest & Emerald Green dengan Kontras Tinggi --}}
            <section class="relative overflow-hidden rounded-3xl bg-slate-900 bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-700 p-6 text-white shadow-xl sm:p-8">
                <div class="pointer-events-none absolute -right-12 -top-20 h-72 w-72 rounded-full border-[35px] border-white/5"></div>
                <div class="pointer-events-none absolute -bottom-24 right-1/3 h-64 w-64 rounded-full bg-emerald-400/10 blur-2xl"></div>

                <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="max-w-2xl space-y-3">
                        <div class="inline-flex items-center gap-2 rounded-full border border-white/25 bg-white/15 px-3.5 py-1 text-xs font-semibold tracking-wide text-white backdrop-blur-md">
                            <svg class="h-3.5 w-3.5 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            <span>EU CBAM Reference Parameters</span>
                        </div>

                        <h1 class="text-2xl font-extrabold tracking-tight text-white sm:text-3xl">
                            Tata Kelola Parameter Kepatuhan CBAM
                        </h1>

                        <p class="text-sm leading-relaxed text-emerald-50 sm:text-base">
                            Kelola acuan harga karbon, kurs konversi Rupiah, periode berlaku, sumber publikasi resmi, benchmark emisi, serta faktor penyesuaian CBAM secara terpusat.
                        </p>
                    </div>

                    {{-- Glass Info Card pada Hero --}}
                    <div class="min-w-[240px] shrink-0 rounded-2xl border border-white/25 bg-white/15 p-4 shadow-lg backdrop-blur-md">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl border border-white/20 bg-white/15 text-white">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-100">
                                    Periode Harga Aktif
                                </p>
                                <p class="mt-0.5 text-lg font-bold text-white">
                                    {{ $settings['periode_harga'] }}
                                </p>
                            </div>
                        </div>
                        <div class="mt-3 border-t border-white/20 pt-2.5 text-xs text-emerald-50">
                            @if ($lastUpdated)
                                Diperbarui: <strong class="font-bold text-white">{{ $lastUpdated->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB</strong>
                            @else
                                Status: <strong class="font-bold text-white">Nilai default awal</strong>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            {{-- Notifikasi Keberhasilan --}}
            @if (session('success'))
                <div class="flex items-start justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-emerald-900">Pengaturan Berhasil Disimpan</p>
                            <p class="mt-0.5 text-sm text-emerald-800">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="rounded-lg p-1.5 text-emerald-700 transition hover:bg-emerald-100" aria-label="Tutup notifikasi">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            {{-- Notifikasi Kesalahan Validasi --}}
            @if ($errors->any())
                <div class="rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-900 shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-600 text-white shadow-sm">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.24 3.86a2 2 0 00-2.94 0z" />
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm font-bold text-rose-900">Pengaturan gagal disimpan</p>
                            <p class="mt-0.5 text-xs text-rose-800">Periksa kembali input berikut sebelum menyimpan:</p>
                            <ul class="mt-2 list-disc space-y-1 pl-4 text-xs font-medium text-rose-800">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            {{-- 4 Kartu Informasi Utama (Konsisten Emerald & Slate) --}}
            <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Kartu 1: Harga Karbon --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-bold uppercase tracking-wider text-emerald-800">
                                Harga Karbon
                            </span>
                            <p class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900">
                                {{ strtoupper((string) $settings['mata_uang_harga']) }}
                                {{ number_format((float) $settings['harga_karbon'], 2, ',', '.') }}
                            </p>
                        </div>
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-3 text-xs font-medium text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                        <span>Periode: <strong class="text-slate-900">{{ $settings['periode_harga'] }}</strong></span>
                    </div>
                </div>

                {{-- Kartu 2: Kurs Konversi ke IDR --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-bold uppercase tracking-wider text-emerald-800">
                                Kurs ke IDR
                            </span>
                            <p class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900">
                                Rp {{ number_format((float) $settings['kurs_ke_idr'], 0, ',', '.') }}
                            </p>
                        </div>
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-3 text-xs font-medium text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                        <span>Nilai tukar per 1 <strong class="text-slate-900">{{ strtoupper((string) $settings['mata_uang_harga']) }}</strong></span>
                    </div>
                </div>

                {{-- Kartu 3: Benchmark Emisi --}}
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center rounded-md border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-xs font-bold uppercase tracking-wider text-slate-700">
                                Benchmark Emisi
                            </span>
                            <p class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900">
                                {{ rtrim(rtrim(number_format((float) $settings['benchmark_emisi'], 4, ',', '.'), '0'), ',') }}
                            </p>
                        </div>
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-slate-100 text-slate-700 ring-1 ring-slate-200">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center gap-2 border-t border-slate-100 pt-3 text-xs font-medium text-slate-600">
                        <span class="h-2 w-2 rounded-full bg-slate-500"></span>
                        <span>Satuan: <strong class="text-slate-900">tCO₂e / ton produk</strong></span>
                    </div>
                </div>

                {{-- Kartu 4: Faktor CBAM --}}
                @php
                    $faktorPercent = min(100, max(0, (float) $settings['faktor_cbam'] * 100));
                @endphp
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-emerald-300 hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <span class="inline-flex items-center rounded-md border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-bold uppercase tracking-wider text-emerald-800">
                                Faktor CBAM
                            </span>
                            <p class="mt-3 text-2xl font-extrabold tracking-tight text-slate-900">
                                {{ rtrim(rtrim(number_format((float) $settings['faktor_cbam'], 4, ',', '.'), '0'), ',') }}
                            </p>
                        </div>
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-3 border-t border-slate-100 pt-2.5 space-y-1.5">
                        <div class="flex items-center justify-between text-xs font-medium text-slate-600">
                            <span>Rentang regulasi (0 – 1)</span>
                            <span class="font-bold text-emerald-700">{{ number_format($faktorPercent, 0) }}%</span>
                        </div>
                        <div class="h-2 w-full overflow-hidden rounded-full bg-slate-200">
                            <div class="h-full rounded-full bg-emerald-600 transition-all duration-500" style="width: {{ $faktorPercent }}%"></div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- Konten Utama: Formulir Pengaturan & Informasi Pembaruan --}}
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12 lg:items-start">

                {{-- Kolom Kiri: Formulir Pengaturan (A, B, C) --}}
                <form method="POST" action="{{ route('esg.compliance.settings') }}" class="space-y-6 lg:col-span-7">
                    @csrf
                    @method('PUT')

                    {{-- A. Harga Karbon --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center gap-3.5 border-b border-emerald-100 bg-emerald-50 px-6 py-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-sm font-bold text-white shadow-sm">
                                A
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Harga Karbon</h3>
                                <p class="mt-0.5 text-xs text-slate-600">
                                    Atur harga karbon acuan, mata uang, kurs konversi ke Rupiah, periode berlaku, dan sumber referensi.
                                </p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-5 p-6 md:grid-cols-2">
                            <div>
                                <label for="harga_karbon" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Harga Karbon <span class="text-red-600">*</span>
                                </label>
                                <input id="harga_karbon"
                                       name="harga_karbon"
                                       type="number"
                                       step="0.01"
                                       min="0"
                                       required
                                       value="{{ old('harga_karbon', $settings['harga_karbon']) }}"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 shadow-sm transition focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/15">
                                <x-input-error :messages="$errors->get('harga_karbon')" class="mt-1.5" />
                            </div>

                            <div>
                                <label for="mata_uang_harga" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Mata Uang Harga Karbon <span class="text-red-600">*</span>
                                </label>
                                <select id="mata_uang_harga"
                                        name="mata_uang_harga"
                                        required
                                        class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 shadow-sm transition focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/15">
                                    @foreach ($currencies as $code => $label)
                                        <option value="{{ $code }}" @selected(strtoupper((string) old('mata_uang_harga', $settings['mata_uang_harga'])) === $code)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1.5 text-xs text-slate-600">Kode mata uang standar 3 huruf (contoh: EUR, USD).</p>
                                <x-input-error :messages="$errors->get('mata_uang_harga')" class="mt-1.5" />
                            </div>

                            <div>
                                <label for="kurs_ke_idr" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Kurs Konversi ke IDR <span class="text-red-600">*</span>
                                </label>
                                <div class="relative">
                                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-xs font-bold text-slate-600">
                                        Rp
                                    </span>
                                    <input id="kurs_ke_idr"
                                           name="kurs_ke_idr"
                                           type="number"
                                           step="0.01"
                                           min="0"
                                           required
                                           value="{{ old('kurs_ke_idr', $settings['kurs_ke_idr']) }}"
                                           class="w-full rounded-xl border border-slate-300 bg-white py-3 pl-10 pr-4 text-sm font-medium text-slate-900 shadow-sm transition focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/15">
                                </div>
                                <x-input-error :messages="$errors->get('kurs_ke_idr')" class="mt-1.5" />
                            </div>

                            <div>
                                <label for="periode_harga" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Periode Harga Karbon <span class="text-red-600">*</span>
                                </label>
                                <input id="periode_harga"
                                       name="periode_harga"
                                       type="text"
                                       maxlength="100"
                                       required
                                       placeholder="Contoh: Q2 2026"
                                       value="{{ old('periode_harga', $settings['periode_harga']) }}"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 placeholder-slate-400 shadow-sm transition focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/15">
                                <x-input-error :messages="$errors->get('periode_harga')" class="mt-1.5" />
                            </div>

                            <div class="md:col-span-2">
                                <label for="sumber_harga" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Sumber Harga Karbon <span class="text-red-600">*</span>
                                </label>
                                <input id="sumber_harga"
                                       name="sumber_harga"
                                       type="text"
                                       maxlength="255"
                                       required
                                       placeholder="Contoh: publikasi resmi European Commission"
                                       value="{{ old('sumber_harga', $settings['sumber_harga']) }}"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 placeholder-slate-400 shadow-sm transition focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/15">
                                <x-input-error :messages="$errors->get('sumber_harga')" class="mt-1.5" />
                            </div>
                        </div>
                    </section>

                    {{-- B. Benchmark Emisi --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center gap-3.5 border-b border-emerald-100 bg-emerald-50 px-6 py-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-sm font-bold text-white shadow-sm">
                                B
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Benchmark Emisi</h3>
                                <p class="mt-0.5 text-xs text-slate-600">
                                    Nilai ambang batas intensitas emisi referensi per ton produk.
                                </p>
                            </div>
                        </div>

                        <div class="p-6">
                            <label for="benchmark_emisi" class="mb-2 block text-sm font-semibold text-slate-800">
                                Benchmark Emisi (tCO₂e per ton produk) <span class="text-red-600">*</span>
                            </label>
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                <input id="benchmark_emisi"
                                       name="benchmark_emisi"
                                       type="number"
                                       step="0.0001"
                                       min="0"
                                       required
                                       value="{{ old('benchmark_emisi', $settings['benchmark_emisi']) }}"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 shadow-sm transition focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/15 sm:max-w-md">
                                <span class="inline-flex w-fit shrink-0 items-center rounded-xl border border-slate-200 bg-slate-100 px-3.5 py-3 text-xs font-bold text-slate-700">
                                    tCO₂e / ton produk
                                </span>
                            </div>
                            <x-input-error :messages="$errors->get('benchmark_emisi')" class="mt-1.5" />
                        </div>
                    </section>

                    {{-- C. Faktor CBAM --}}
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex items-center gap-3.5 border-b border-emerald-100 bg-emerald-50 px-6 py-4">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-sm font-bold text-white shadow-sm">
                                C
                            </div>
                            <div>
                                <h3 class="text-base font-bold text-slate-900">Faktor CBAM</h3>
                                <p class="mt-0.5 text-xs text-slate-600">
                                    Faktor penyesuaian penerapan kewajiban CBAM (bernilai antara 0 sampai 1).
                                </p>
                            </div>
                        </div>

                        <div class="space-y-4 p-6">
                            <div>
                                <label for="faktor_cbam" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Faktor CBAM (0 – 1) <span class="text-red-600">*</span>
                                </label>
                                <input id="faktor_cbam"
                                       name="faktor_cbam"
                                       type="number"
                                       step="0.0001"
                                       min="0"
                                       max="1"
                                       required
                                       value="{{ old('faktor_cbam', $settings['faktor_cbam']) }}"
                                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm font-medium text-slate-900 shadow-sm transition focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/15 sm:max-w-md">
                                <x-input-error :messages="$errors->get('faktor_cbam')" class="mt-1.5" />
                            </div>

                            <div class="flex items-start gap-3 rounded-xl border border-amber-200 bg-amber-50 p-4 text-xs leading-relaxed text-amber-800">
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p>
                                    Nilai faktor CBAM harus berada di antara <strong class="font-bold text-slate-900">0</strong> sampai <strong class="font-bold text-slate-900">1</strong> dan harus disesuaikan dengan regulasi tahun berjalan.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- Action Bar & Submit Button --}}
                    <div class="flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-2.5 text-xs font-medium text-slate-600">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700">
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </span>
                            <span>Pastikan seluruh parameter referensi CBAM telah diperiksa sebelum disimpan.</span>
                        </div>

                        <button type="submit"
                                class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-emerald-600 px-6 py-3 text-sm font-bold text-white shadow-lg shadow-emerald-600/20 transition hover:-translate-y-0.5 hover:bg-emerald-700 focus:outline-none focus:ring-4 focus:ring-emerald-500/20">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <span>Simpan Pengaturan CBAM</span>
                        </button>
                    </div>
                </form>

                {{-- Kolom Kanan: D. Informasi Pembaruan & Ringkasan Aktif --}}
                <aside class="space-y-6 lg:col-span-5">
                    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="relative overflow-hidden bg-slate-900 bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-700 px-6 py-5 text-white">
                            <div class="relative flex items-center gap-3">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-white/25 bg-white/15 text-sm font-bold text-white">
                                    D
                                </div>
                                <div>
                                    <h3 class="text-base font-bold text-white">Informasi Pembaruan</h3>
                                    <p class="mt-0.5 text-xs text-emerald-50">
                                        Status referensi dan jadwal pembaruan parameter CBAM.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4 p-6 text-sm">
                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-600">
                                    <svg class="h-4 w-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <span>Terakhir Diperbarui</span>
                                </div>
                                <p class="mt-1.5 text-sm font-bold text-slate-900">
                                    @if ($lastUpdated)
                                        {{ $lastUpdated->copy()->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB
                                    @else
                                        Belum pernah disimpan (nilai default)
                                    @endif
                                </p>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-600">
                                    <svg class="h-4 w-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                    <span>Sumber Harga Karbon</span>
                                </div>
                                <p class="mt-1.5 text-sm font-semibold text-slate-900">
                                    {{ $settings['sumber_harga'] }}
                                </p>
                            </div>

                            <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-slate-600">
                                    <svg class="h-4 w-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    <span>Informasi Pembaruan Harga</span>
                                </div>
                                <p class="mt-1.5 text-sm font-semibold text-slate-900">
                                    Periode aktif:
                                    <span class="inline-flex items-center rounded-md border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-xs font-bold text-emerald-800">
                                        {{ $settings['periode_harga'] }}
                                    </span>
                                </p>
                                <p class="mt-2 text-xs leading-relaxed text-slate-600">
                                    Pastikan nilai harga karbon, kurs ke IDR, periode, dan sumber referensi diperbarui secara berkala sesuai publikasi terbaru.
                                </p>
                            </div>

                            <div class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-xs leading-relaxed text-emerald-900">
                                <div class="flex items-center gap-2 font-bold text-emerald-900">
                                    <svg class="h-4 w-4 shrink-0 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                    </svg>
                                    <span>Catatan Regulasi CBAM</span>
                                </div>
                                <p class="mt-1.5 text-emerald-800">
                                    Harga karbon mengacu pada publikasi resmi European Commission dan perlu diperbarui setiap kuartal (setiap minggu mulai 2027). Faktor CBAM harus disesuaikan dengan regulasi tahun berjalan.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- Ringkasan Nilai Tersimpan --}}
                    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                            <h4 class="text-sm font-bold text-slate-900">Nilai Pengaturan Aktif</h4>
                            <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-800">
                                Ringkasan
                            </span>
                        </div>
                        <dl class="mt-3 divide-y divide-slate-100 text-xs">
                            <div class="flex items-center justify-between py-2.5">
                                <dt class="font-medium text-slate-600">Harga Karbon</dt>
                                <dd class="font-bold text-slate-900">{{ $settings['harga_karbon'] }} {{ strtoupper((string) $settings['mata_uang_harga']) }}</dd>
                            </div>
                            <div class="flex items-center justify-between py-2.5">
                                <dt class="font-medium text-slate-600">Kurs ke IDR</dt>
                                <dd class="font-bold text-slate-900">Rp {{ number_format((float) $settings['kurs_ke_idr'], 2, ',', '.') }}</dd>
                            </div>
                            <div class="flex items-center justify-between py-2.5">
                                <dt class="font-medium text-slate-600">Periode Harga</dt>
                                <dd class="font-bold text-slate-900">{{ $settings['periode_harga'] }}</dd>
                            </div>
                            <div class="flex items-center justify-between py-2.5">
                                <dt class="font-medium text-slate-600">Benchmark Emisi</dt>
                                <dd class="font-bold text-slate-900">{{ $settings['benchmark_emisi'] }} tCO₂e/ton</dd>
                            </div>
                            <div class="flex items-center justify-between py-2.5">
                                <dt class="font-medium text-slate-600">Faktor CBAM</dt>
                                <dd class="rounded-md border border-emerald-200 bg-emerald-50 px-2 py-0.5 font-extrabold text-emerald-800">{{ $settings['faktor_cbam'] }}</dd>
                            </div>
                        </dl>
                    </section>
                </aside>

            </div>
        </div>
    </div>
</x-app-layout>
