<x-app-layout>
    @php
        $totalLands = $summary['total_lands'] ?? $lands->count();
        $totalTargets = $summary['total_targets'] ?? 0;
        $achievedCount = $summary['achieved_count'] ?? 0;
        $inProgressCount = $summary['in_progress_count'] ?? 0;
        $notAchievedCount = $summary['not_achieved_count'] ?? 0;
        $zeroTargetCount = $summary['zero_target_count'] ?? 0;
        $noTargetCount = $summary['no_target_count'] ?? 0;
        $noBaselineCount = $summary['no_baseline_count'] ?? 0;
        $incompleteCount = $summary['incomplete_count'] ?? 0;
        $pendingDataCount = $summary['pending_data_count'] ?? ($noBaselineCount + $incompleteCount + $noTargetCount + $zeroTargetCount);
        $avgProgress = $summary['avg_progress'] ?? 0;
        $targetCoveragePct = $summary['target_coverage_pct'] ?? 0;
        $totalBaselineEmission = $summary['total_baseline_emission'] ?? 0;
        $totalCurrentEmission = $summary['total_current_emission'] ?? 0;
        $avgReduction = $summary['avg_reduction'] ?? 0;
        $activeTargetCount = $summary['active_target_count'] ?? 0;
    @endphp

    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-xs sm:text-sm font-semibold tracking-wider text-emerald-600 uppercase">
                    ESG Management System
                </p>
                <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                    Target Pengurangan Emisi
                </h2>
                <p class="mt-1 text-xs sm:text-sm text-slate-500">
                    Pantau perkembangan pengurangan emisi setiap lahan berdasarkan target yang telah ditetapkan.
                </p>
            </div>

            {{-- Breadcrumb Badge --}}
            <div class="inline-flex items-center gap-2 rounded-xl border border-emerald-200 bg-emerald-50 px-3.5 py-2 text-xs font-semibold text-emerald-800 shadow-xs self-start sm:self-auto">
                <span class="flex h-2 w-2 rounded-full bg-emerald-500"></span>
                <span>Modul ESG</span>
                <span class="text-emerald-400">/</span>
                <span>Target Emisi</span>
            </div>
        </div>
    </x-slot>

    {{-- 1. LATAR BELAKANG HALAMAN BERGRADASI LEMBUT --}}
    <div class="min-h-screen bg-gradient-to-br from-slate-100 via-emerald-50/40 to-teal-50/30 py-8 text-slate-800 antialiased">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 space-y-7">

            {{-- NOTIFIKASI SUKSES / ERROR --}}
            @if (session('success'))
                <div class="flex items-center justify-between gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-900 shadow-sm backdrop-blur-xs transition">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-600 text-white shadow-xs">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-emerald-900">Berhasil Disimpan</p>
                            <p class="text-xs text-emerald-700">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="rounded-lg p-1.5 text-emerald-600 hover:bg-emerald-100 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="flex items-center justify-between gap-3 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-rose-900 shadow-sm backdrop-blur-xs">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-rose-600 text-white shadow-xs">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold text-rose-900">Validasi Gagal</p>
                            <p class="text-xs text-rose-700">Terdapat kesalahan pada input target. Silakan periksa formulir konfigurasi target lahan terkait.</p>
                        </div>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="rounded-lg p-1.5 text-rose-600 hover:bg-rose-100 transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            @endif

            {{-- 2. HEADER ESG BERDIMENSI DENGAN EFEK GLOW & GLASS --}}
            <header class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-800 text-white p-6 sm:p-8 shadow-xl shadow-emerald-950/15 border border-emerald-700/50">
                {{-- Blurred Glow Circles --}}
                <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full bg-emerald-400/10 blur-2xl"></div>
                <div class="pointer-events-none absolute right-1/3 -bottom-20 h-64 w-64 rounded-full bg-teal-300/10 blur-2xl"></div>

                <div class="relative z-10 flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
                    <div class="space-y-3 max-w-2xl">
                        {{-- Breadcrumb Badge --}}
                        <div class="inline-flex items-center gap-2 rounded-full border border-emerald-400/30 bg-emerald-500/10 px-3.5 py-1 text-xs font-semibold tracking-wide text-emerald-300 backdrop-blur-md shadow-inner">
                            <span class="flex h-2 w-2 rounded-full bg-emerald-400 animate-pulse"></span>
                            <span>ESG Management System</span>
                            <span class="text-emerald-500">•</span>
                            <span>Target Pengurangan Emisi</span>
                        </div>

                        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-white drop-shadow-xs">
                            Target Pengurangan Emisi
                        </h1>

                        <p class="text-xs sm:text-sm text-emerald-100/90 leading-relaxed font-normal">
                            Pantau perkembangan pengurangan emisi setiap lahan berdasarkan target yang telah ditetapkan.
                        </p>

                        <div class="inline-flex items-center gap-2 text-xs font-medium text-emerald-200/90 pt-1">
                            <svg class="h-4 w-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>Monitoring tahun <strong class="text-white underline decoration-emerald-400 underline-offset-2">{{ $year }}</strong> dibandingkan dengan baseline tahun <strong class="text-white underline decoration-emerald-400 underline-offset-2">{{ $previousYear }}</strong>.</span>
                        </div>
                    </div>

                    {{-- Panel Filter Periode Monitoring Berdesain Frosted Glass --}}
                    <div class="relative shrink-0 rounded-2xl bg-white/10 backdrop-blur-md border border-white/20 p-4 sm:p-5 shadow-lg shadow-black/10">
                        <div class="flex items-center gap-2 mb-2">
                            <div class="flex h-6 w-6 items-center justify-center rounded-lg bg-emerald-400/20 text-emerald-300">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h2 class="text-xs font-bold uppercase tracking-wider text-emerald-200">
                                Periode Monitoring
                            </h2>
                        </div>
                        <p class="text-[11px] text-emerald-100/80 mb-3 max-w-xs leading-tight">
                            Data emisi dan pencapaian target ditampilkan berdasarkan tahun yang dipilih.
                        </p>

                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5">
                            <form method="GET" action="{{ route('esg.targets.index') }}" class="inline-block">
                                <label for="year" class="sr-only">Pilih Tahun Monitoring</label>
                                <div class="relative inline-block w-full sm:w-auto">
                                    <select name="year"
                                            id="year"
                                            onchange="this.form.submit()"
                                            style="-webkit-appearance: none; -moz-appearance: none; appearance: none; background-image: none !important;"
                                            class="w-full sm:w-44 appearance-none bg-none pr-10 rounded-xl border border-white/30 bg-slate-900/60 py-2.5 pl-3.5 text-xs sm:text-sm font-bold text-white shadow-inner transition hover:bg-slate-900/80 focus:border-emerald-400 focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-emerald-400/30">
                                        @for ($y = now()->year - 5; $y <= now()->year + 2; $y++)
                                            <option value="{{ $y }}" @selected((int) $year === $y) class="bg-slate-900 text-white font-medium">
                                                Tahun {{ $y }}
                                            </option>
                                        @endfor
                                    </select>
                                    <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-emerald-300">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </form>

                            @if ((int) $year !== (int) now()->year)
                                <a href="{{ route('esg.targets.index') }}"
                                   class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-white/25 bg-white/15 px-3 py-2.5 text-xs font-semibold text-white shadow-xs transition hover:bg-white/25 active:scale-95"
                                   title="Kembali ke tahun berjalan">
                                    <svg class="h-3.5 w-3.5 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                    </svg>
                                    <span>Tahun {{ now()->year }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </header>

            {{-- 3. KARTU STATISTIK 3D (ELEVATED & HOVER LIFT) --}}
            <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Kartu 1: Total Emisi Baseline (Aksen Slate) --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-slate-500 p-5 shadow-[0_10px_25px_-5px_rgba(15,23,42,0.08),0_4px_10px_-6px_rgba(15,23,42,0.05)] hover:-translate-y-1 hover:shadow-[0_20px_30px_-10px_rgba(16,185,129,0.15)] transition-all duration-200">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Emisi Baseline</p>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 font-mono">
                                    {{ number_format($totalBaselineEmission, 2, ',', '.') }}
                                </span>
                                <span class="text-xs font-bold text-slate-500">kg CO₂e</span>
                            </div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-slate-100 to-slate-200 text-slate-700 shadow-inner ring-1 ring-slate-300/60">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-slate-500 border-t border-slate-100 pt-2.5">
                        Akumulasi baseline seluruh lahan valid (Tahun {{ $previousYear }})
                    </p>
                </div>

                {{-- Kartu 2: Total Emisi Aktual (Aksen Teal) --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-teal-500 p-5 shadow-[0_10px_25px_-5px_rgba(15,23,42,0.08),0_4px_10px_-6px_rgba(15,23,42,0.05)] hover:-translate-y-1 hover:shadow-[0_20px_30px_-10px_rgba(16,185,129,0.15)] transition-all duration-200">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Total Emisi Aktual</p>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 font-mono">
                                    {{ number_format($totalCurrentEmission, 2, ',', '.') }}
                                </span>
                                <span class="text-xs font-bold text-slate-500">kg CO₂e</span>
                            </div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-teal-50 to-teal-100 text-teal-700 shadow-inner ring-1 ring-teal-200/60">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-slate-500 border-t border-slate-100 pt-2.5">
                        Realisasi emisi kotor Inputter (Tahun {{ $year }})
                    </p>
                </div>

                {{-- Kartu 3: Rata-rata Pengurangan Emisi (Aksen Emerald) --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-emerald-500 p-5 shadow-[0_10px_25px_-5px_rgba(15,23,42,0.08),0_4px_10px_-6px_rgba(15,23,42,0.05)] hover:-translate-y-1 hover:shadow-[0_20px_30px_-10px_rgba(16,185,129,0.15)] transition-all duration-200">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Rata-rata Pengurangan</p>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="text-2xl sm:text-3xl font-extrabold tracking-tight font-mono {{ $avgReduction >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">
                                    {{ $avgReduction >= 0 ? '↓ ' : '↑ ' }}{{ number_format(abs($avgReduction), 2, ',', '.') }}
                                </span>
                                <span class="text-xs font-bold {{ $avgReduction >= 0 ? 'text-emerald-700' : 'text-rose-600' }}">%</span>
                            </div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-50 to-emerald-100 text-emerald-700 shadow-inner ring-1 ring-emerald-200/60">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-slate-500 border-t border-slate-100 pt-2.5">
                        {{ $avgReduction >= 0 ? 'Penurunan emisi rata-rata terhadap baseline' : 'Kenaikan emisi rata-rata terhadap baseline' }}
                    </p>
                </div>

                {{-- Kartu 4: Target Tercapai (Aksen Hijau Tua) --}}
                <div class="bg-white rounded-2xl border border-slate-200/80 border-t-4 border-t-emerald-700 p-5 shadow-[0_10px_25px_-5px_rgba(15,23,42,0.08),0_4px_10px_-6px_rgba(15,23,42,0.05)] hover:-translate-y-1 hover:shadow-[0_20px_30px_-10px_rgba(16,185,129,0.15)] transition-all duration-200">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Target Tercapai</p>
                            <div class="mt-2 flex items-baseline gap-1.5">
                                <span class="text-2xl sm:text-3xl font-extrabold tracking-tight text-emerald-700 font-mono">
                                    {{ $achievedCount }}
                                </span>
                                <span class="text-xs font-bold text-slate-500">dari {{ $activeTargetCount }} Lahan Bertarget</span>
                            </div>
                        </div>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-emerald-100 to-teal-100 text-emerald-800 shadow-inner ring-1 ring-emerald-300/60">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-3 text-xs text-slate-500 border-t border-slate-100 pt-2.5">
                        Lahan memenuhi target (Target 0% tidak dihitung)
                    </p>
                </div>
            </section>

            {{-- 4. TABEL MONITORING & PROGRESS BAR BERDIMENSI --}}
            <section class="bg-white rounded-2xl shadow-[0_10px_30px_-5px_rgba(15,23,42,0.07)] border border-slate-200/80 overflow-hidden">
                {{-- Header Filter Bar --}}
                <div class="border-b border-slate-200/80 p-5 sm:p-6 bg-slate-50/50">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                        <div>
                            <h2 class="text-base sm:text-lg font-bold text-slate-900">
                                Monitoring Pengurangan Emisi per Lahan
                            </h2>
                            <p class="mt-0.5 text-xs sm:text-sm text-slate-500">
                                Daftar seluruh unit lahan, perbandingan emisi baseline vs aktual, serta capaian target dekarbonisasi.
                            </p>
                        </div>

                        {{-- Search & Dropdown Filter --}}
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            {{-- Input Pencarian --}}
                            <div class="relative min-w-[240px]">
                                <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                                    </svg>
                                </div>
                                <input type="search"
                                       id="landSearch"
                                       name="landSearch"
                                       placeholder="Cari nama lahan..."
                                       class="w-full rounded-xl border border-slate-300 bg-white py-2 pl-10 pr-4 text-xs sm:text-sm font-medium text-slate-900 placeholder-slate-400 shadow-2xs transition hover:border-emerald-500 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                            </div>

                            {{-- Dropdown Filter Status --}}
                            <div class="relative min-w-[220px]">
                                <select id="statusFilter"
                                        name="statusFilter"
                                        onchange="applyFilters()"
                                        style="-webkit-appearance: none; -moz-appearance: none; appearance: none; background-image: none !important;"
                                        class="w-full appearance-none bg-none pr-10 rounded-xl border border-slate-300 bg-white py-2 pl-3.5 text-xs sm:text-sm font-medium text-slate-800 shadow-2xs transition hover:border-emerald-500 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                                    <option value="all">Semua Status</option>
                                    <option value="achieved">Target Tercapai</option>
                                    <option value="in_progress">Dalam Progres</option>
                                    <option value="not_achieved">Belum Tercapai (Emisi Naik/Tetap)</option>
                                    <option value="zero_target">Target 0% (Tanpa Pengurangan)</option>
                                    <option value="no_target">Belum Ada Target</option>
                                    <option value="no_baseline">Belum Ada Baseline</option>
                                    <option value="incomplete">Data Emisi Belum Tersedia</option>
                                </select>
                                <div class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-slate-400">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Tabel Data Monitoring dengan Header Kontras --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-xs sm:text-sm">
                        {{-- Header Tabel Kontras (Emerald to Teal Gradient) --}}
                        <thead class="bg-gradient-to-r from-emerald-900 to-teal-900 text-white text-[11px] font-bold uppercase tracking-wider shadow-sm">
                            <tr>
                                <th scope="col" class="py-4 pl-5 pr-3 text-emerald-100">Nama Lahan</th>
                                <th scope="col" class="px-3 py-4 text-right text-emerald-100">Emisi Baseline</th>
                                <th scope="col" class="px-3 py-4 text-right text-emerald-100">Emisi Aktual</th>
                                <th scope="col" class="px-3 py-4 text-right text-emerald-100">Pengurangan Emisi</th>
                                <th scope="col" class="px-3 py-4 text-right text-emerald-100">Target</th>
                                <th scope="col" class="px-4 py-4 text-emerald-100">Progress Target</th>
                                <th scope="col" class="px-3 py-4 text-emerald-100">Status</th>
                                <th scope="col" class="py-4 pl-3 pr-5 text-center text-emerald-100">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 bg-white" id="land-table-body">
                            @forelse ($lands as $land)
                                @php
                                    $statusCode = $land->status_code ?? 'no_target';
                                    $statusLabel = $land->status_label ?? 'Belum Ada Target';
                                    $statusDesc = $land->status_description ?? '';
                                    $progress = $land->progress_percentage;
                                    $reduction = $land->reduction_percentage;
                                    $target = $land->target_pengurangan_emisi;
                                    $baseline = $land->baseline_emission;
                                    $current = $land->current_emission;
                                    $targetCap = $land->target_cap;
                                    $gap = $land->gap_percentage;

                                    $isOperasionalAktif = ($land->status_operasional === 'aktif');

                                    // Status badge styling
                                    if ($statusCode === 'achieved') {
                                        $statusBadgeClass = 'border-emerald-200 bg-emerald-50 text-emerald-800';
                                        $statusDotClass = 'bg-emerald-500';
                                        $barGradient = 'bg-gradient-to-r from-emerald-500 to-teal-400 shadow-xs';
                                    } elseif ($statusCode === 'in_progress') {
                                        $statusBadgeClass = 'border-amber-200 bg-amber-50 text-amber-800';
                                        $statusDotClass = 'bg-amber-500';
                                        $barGradient = 'bg-gradient-to-r from-amber-400 to-orange-400 shadow-xs';
                                    } elseif ($statusCode === 'not_achieved') {
                                        $statusBadgeClass = 'border-rose-200 bg-rose-50 text-rose-800';
                                        $statusDotClass = 'bg-rose-500';
                                        $barGradient = 'bg-gradient-to-r from-rose-400 to-rose-500 shadow-xs';
                                    } elseif ($statusCode === 'zero_target') {
                                        $statusBadgeClass = 'border-slate-300 bg-slate-100 text-slate-800';
                                        $statusDotClass = 'bg-slate-500';
                                        $barGradient = 'bg-slate-300';
                                    } else {
                                        $statusBadgeClass = 'border-slate-200 bg-slate-100 text-slate-600';
                                        $statusDotClass = 'bg-slate-400';
                                        $barGradient = 'bg-slate-300';
                                    }

                                    $errorBag = $errors->getBag('target_' . $land->id);
                                    $hasError = $errorBag->has('target_pengurangan_emisi');
                                @endphp

                                <tr class="land-row transition-colors duration-150 hover:bg-emerald-50/50"
                                    id="land-row-{{ $land->id }}"
                                    data-land-id="{{ $land->id }}"
                                    data-name="{{ strtolower($land->nama_lahan ?? $land->name ?? '') }}"
                                    data-status="{{ $statusCode }}">

                                    {{-- Kolom 1: Nama Lahan --}}
                                    <td class="py-4 pl-5 pr-3">
                                        <div class="flex items-center gap-2.5">
                                            <div>
                                                <div class="flex items-center gap-2">
                                                    <span class="font-bold text-slate-900">{{ $land->nama_lahan }}</span>
                                                    @if ($isOperasionalAktif)
                                                        <span class="inline-flex items-center gap-1 rounded-md px-1.5 py-0.5 text-[10px] font-bold text-emerald-700 bg-emerald-50 ring-1 ring-emerald-200 shadow-2xs">
                                                            Aktif
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center gap-1 rounded-md px-1.5 py-0.5 text-[10px] font-bold text-slate-600 bg-slate-100 ring-1 ring-slate-200 shadow-2xs">
                                                            Nonaktif
                                                        </span>
                                                    @endif
                                                </div>
                                                <div class="mt-0.5 flex items-center gap-2 text-[11px] text-slate-400 font-medium">
                                                    <span>{{ $land->lokasi ?? 'Lokasi -' }}</span>
                                                    <span>•</span>
                                                    <span>{{ number_format((float) $land->luas_area, 1, ',', '.') }} Ha</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Kolom 2: Emisi Baseline --}}
                                    <td class="px-3 py-4 text-right whitespace-nowrap">
                                        @if ($baseline !== null && $baseline > 0)
                                            <div class="font-bold text-slate-900 font-mono">{{ number_format((float) $baseline, 2, ',', '.') }}</div>
                                            <div class="text-[10px] text-slate-400">kg CO₂e ({{ $previousYear }})</div>
                                        @else
                                            <span class="inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-500 shadow-2xs">
                                                Belum ada data
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Kolom 3: Emisi Aktual --}}
                                    <td class="px-3 py-4 text-right whitespace-nowrap">
                                        @if ($current !== null)
                                            <div class="font-bold text-slate-900 font-mono">{{ number_format((float) $current, 2, ',', '.') }}</div>
                                            <div class="text-[10px] text-slate-400">kg CO₂e ({{ $year }})</div>
                                        @else
                                            <span class="inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-500 shadow-2xs">
                                                Belum ada data
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Kolom 4: Pengurangan Emisi Aktual (%) --}}
                                    <td class="px-3 py-4 text-right whitespace-nowrap">
                                        @if ($reduction !== null)
                                            <div class="font-bold font-mono {{ $reduction > 0 ? 'text-emerald-700' : ($reduction < 0 ? 'text-rose-600' : 'text-slate-700') }}">
                                                {{ $reduction > 0 ? '↓ ' : ($reduction < 0 ? '↑ ' : '') }}{{ number_format(abs($reduction), 2, ',', '.') }}%
                                            </div>
                                            <div class="text-[10px] text-slate-400">
                                                {{ $reduction > 0 ? 'Turun vs baseline' : ($reduction < 0 ? 'Emisi naik' : 'Emisi tetap') }}
                                            </div>
                                        @else
                                            <span class="text-slate-400 font-medium">-</span>
                                        @endif
                                    </td>

                                    {{-- Kolom 5: Target Pengurangan (%) --}}
                                    <td class="px-3 py-4 text-right whitespace-nowrap">
                                        @if ($target !== null)
                                            <div class="font-bold font-mono text-slate-900">{{ number_format((float) $target, 2, ',', '.') }}%</div>
                                            @if ($targetCap !== null)
                                                <div class="text-[10px] text-slate-400" title="Batas maksimal emisi">Maks: {{ number_format($targetCap, 0, ',', '.') }} kg</div>
                                            @endif
                                        @else
                                            <span class="inline-flex rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-500 shadow-2xs">
                                                Belum ada target
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Kolom 6: Progress Target & Bar Berdimensi --}}
                                    <td class="px-4 py-4 min-w-[170px]">
                                        <div class="space-y-1.5">
                                            <div class="flex items-center justify-between text-xs">
                                                <span class="font-bold text-slate-800 font-mono">
                                                    @if ($progress !== null)
                                                        {{ number_format(max(0, min(100, $progress)), 1, ',', '.') }}%
                                                    @else
                                                        -
                                                    @endif
                                                </span>
                                            </div>
                                            {{-- Track Progress Bar dengan Efek Kedalaman (Inner Shadow) --}}
                                            <div class="h-2 w-full rounded-full bg-slate-200/80 shadow-inner overflow-hidden p-0.5">
                                                <div class="h-full rounded-full {{ $barGradient }} transition-all duration-300"
                                                     style="width: {{ $progress !== null ? max(0, min(100, $progress)) : 0 }}%">
                                                </div>
                                            </div>
                                            <p class="text-[10px] text-slate-500 leading-tight">
                                                @if ($statusCode === 'achieved')
                                                    Target tercapai (100% terpenuhi)
                                                @elseif ($statusCode === 'in_progress')
                                                    Mencapai {{ number_format($progress, 1, ',', '.') }}% dari target {{ number_format($target, 1, ',', '.') }}%
                                                @elseif ($statusCode === 'not_achieved')
                                                    Belum ada reduksi (0%)
                                                @elseif ($statusCode === 'zero_target')
                                                    Target 0% (tanpa reduksi)
                                                @elseif ($statusCode === 'no_target')
                                                    Target belum diset
                                                @elseif ($statusCode === 'no_baseline')
                                                    Baseline belum tersedia
                                                @elseif ($statusCode === 'incomplete')
                                                    Data aktual belum ada
                                                @endif
                                            </p>
                                        </div>
                                    </td>

                                    {{-- Kolom 7: Status --}}
                                    <td class="px-3 py-4">
                                        <div class="space-y-1">
                                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-bold {{ $statusBadgeClass }} shadow-xs">
                                                <span class="h-1.5 w-1.5 rounded-full {{ $statusDotClass }}"></span>
                                                <span>{{ $statusLabel }}</span>
                                            </span>
                                            <p class="text-[10px] text-slate-500 leading-tight">
                                                {{ $statusDesc }}
                                            </p>
                                        </div>
                                    </td>

                                    {{-- Kolom 8: Aksi (Atur Target & Toggle Rincian) --}}
                                    <td class="py-4 pl-3 pr-5 text-center whitespace-nowrap" x-data="{ showModal: {{ $hasError ? 'true' : 'false' }} }">
                                        <div class="flex items-center justify-center gap-2">
                                            {{-- Tombol Atur / Edit Target --}}
                                            <button type="button"
                                                    @click="showModal = true"
                                                    class="inline-flex items-center gap-1 rounded-xl {{ $target !== null ? 'bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 text-slate-700 border border-slate-200 shadow-2xs' : 'bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm shadow-emerald-600/30' }} px-3 py-1.5 text-xs font-bold transition-all duration-150 active:scale-95">
                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                <span>{{ $target !== null ? 'Ubah Target' : 'Atur Target' }}</span>
                                            </button>

                                            {{-- Tombol Toggle Rincian Emisi Inputter --}}
                                            @if (!empty($land->emission_breakdown))
                                                <button type="button"
                                                        id="btn-detail-{{ $land->id }}"
                                                        onclick="toggleDetail('{{ $land->id }}')"
                                                        class="detail-toggle-btn inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 hover:text-emerald-700 shadow-2xs transition-all duration-150 active:scale-95"
                                                        title="Lihat rincian emisi per kategori dari Inputter">
                                                    <svg class="h-3.5 w-3.5 text-slate-500 detail-icon transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                    </svg>
                                                    <span class="detail-label">Rincian</span>
                                                </button>
                                            @endif
                                        </div>

                                        {{-- MODAL PENGATURAN TARGET --}}
                                        <div x-show="showModal"
                                             x-cloak
                                             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs transition-opacity"
                                             @keydown.escape.window="showModal = false">

                                            <div class="relative w-full max-w-lg rounded-3xl bg-white p-6 sm:p-7 shadow-[0_25px_50px_-12px_rgba(15,23,42,0.25)] border border-slate-200/90 text-left"
                                                 @click.away="showModal = false">

                                                {{-- Header Modal --}}
                                                <div class="flex items-start justify-between border-b border-slate-100 pb-4">
                                                    <div>
                                                        <h3 class="text-lg font-bold text-slate-900">
                                                            Konfigurasi Target Pengurangan Emisi
                                                        </h3>
                                                        <p class="text-xs text-slate-500 mt-0.5">
                                                            Lahan: <strong class="text-slate-800">{{ $land->nama_lahan }}</strong> ({{ $land->lokasi ?? 'Lokasi -' }}, {{ number_format((float) $land->luas_area, 1, ',', '.') }} Ha)
                                                        </p>
                                                    </div>
                                                    <button type="button"
                                                            @click="showModal = false"
                                                            class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition">
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </div>

                                                {{-- Referensi Ringkas Baseline & Emisi Aktual --}}
                                                <div class="mt-4 rounded-xl border border-slate-100 bg-slate-50/80 p-3.5 text-xs grid grid-cols-3 gap-2">
                                                    <div>
                                                        <span class="block text-[10px] font-bold uppercase text-slate-400">Baseline ({{ $previousYear }})</span>
                                                        <span class="font-bold text-slate-800 font-mono">
                                                            {{ $baseline !== null && $baseline > 0 ? number_format((float) $baseline, 2, ',', '.') . ' kg' : 'Belum ada' }}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="block text-[10px] font-bold uppercase text-slate-400">Aktual ({{ $year }})</span>
                                                        <span class="font-bold text-slate-800 font-mono">
                                                            {{ $current !== null ? number_format((float) $current, 2, ',', '.') . ' kg' : 'Belum ada' }}
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <span class="block text-[10px] font-bold uppercase text-slate-400">Target Aktif</span>
                                                        <span class="font-bold text-emerald-700 font-mono">
                                                            {{ $target !== null ? number_format((float) $target, 2, ',', '.') . '%' : 'Belum diset' }}
                                                        </span>
                                                    </div>
                                                </div>

                                                {{-- Form Pengaturan Target --}}
                                                <form id="target-form-{{ $land->id }}"
                                                      method="POST"
                                                      action="{{ route('esg.targets.update', $land->id) }}"
                                                      class="mt-5 space-y-4">
                                                    @csrf
                                                    @method('PATCH')

                                                    <input type="hidden" name="year" value="{{ $year }}">

                                                    <div>
                                                        <label for="target-input-{{ $land->id }}" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                                                            Target Pengurangan Emisi (%)
                                                        </label>
                                                        <div class="relative">
                                                            <input type="number"
                                                                   id="target-input-{{ $land->id }}"
                                                                   name="target_pengurangan_emisi"
                                                                   min="0"
                                                                   max="100"
                                                                   step="0.01"
                                                                   required
                                                                   value="{{ old('target_pengurangan_emisi', $target) }}"
                                                                   placeholder="Contoh: 15.00"
                                                                   class="w-full rounded-xl border {{ $hasError ? 'border-rose-400 bg-rose-50/50' : 'border-slate-300 bg-white' }} py-2.5 pl-4 pr-10 text-sm font-bold text-slate-900 shadow-2xs transition hover:border-emerald-500 focus:border-emerald-500 focus:outline-none focus:ring-4 focus:ring-emerald-500/10">
                                                            <div class="pointer-events-none absolute right-4 top-1/2 -translate-y-1/2 text-sm font-bold text-slate-400">
                                                                %
                                                            </div>
                                                        </div>
                                                        <p class="mt-1.5 text-[11px] text-slate-500">
                                                            Masukkan target reduksi dalam rentang 0% hingga 100%. Target 0% berarti mempertahankan emisi tidak melebihi baseline.
                                                        </p>

                                                        @if ($hasError)
                                                            <p class="mt-1.5 text-xs font-semibold text-rose-600 flex items-center gap-1">
                                                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                                </svg>
                                                                <span>{{ $errorBag->first('target_pengurangan_emisi') }}</span>
                                                            </p>
                                                        @endif
                                                    </div>
                                                </form>

                                                {{-- Form Terpisah untuk Reset/Hapus Target (Menghindari Nested Form) --}}
                                                @if ($target !== null)
                                                    <form id="delete-form-{{ $land->id }}"
                                                          method="POST"
                                                          action="{{ route('esg.targets.destroy', $land->id) }}"
                                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus target pengurangan emisi lahan {{ $land->nama_lahan }}? Data lahan dan riwayat emisi Inputter tetap aman.')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="year" value="{{ $year }}">
                                                    </form>
                                                @endif

                                                {{-- Footer Modal: Tombol Aksi --}}
                                                <div class="mt-6 flex flex-col-reverse sm:flex-row items-stretch sm:items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                                    <div>
                                                        @if ($target !== null)
                                                            <button type="submit"
                                                                    form="delete-form-{{ $land->id }}"
                                                                    class="inline-flex w-full sm:w-auto items-center justify-center gap-1.5 rounded-xl border border-rose-200 bg-rose-50 px-3.5 py-2 text-xs font-bold text-rose-700 transition hover:bg-rose-100 active:scale-95">
                                                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                </svg>
                                                                <span>Hapus / Reset Target</span>
                                                            </button>
                                                        @endif
                                                    </div>

                                                    <div class="flex items-center gap-2 justify-end">
                                                        <button type="button"
                                                                @click="showModal = false"
                                                                class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition active:scale-95">
                                                            Batal
                                                        </button>
                                                        <button type="submit"
                                                                form="target-form-{{ $land->id }}"
                                                                class="rounded-xl bg-emerald-600 px-5 py-2 text-xs font-bold text-white shadow-md shadow-emerald-600/20 hover:bg-emerald-700 transition active:scale-95">
                                                            Simpan Target
                                                        </button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </td>
                                </tr>

                                {{-- SUB-ROW ACCORDION RINCIAN EMISI PER KATEGORI DARI INPUTTER --}}
                                @if (!empty($land->emission_breakdown))
                                    <tr class="detail-row hidden bg-slate-50/70 border-b border-slate-100"
                                        id="detail-{{ $land->id }}"
                                        data-parent-id="{{ $land->id }}">
                                        <td colspan="8" class="p-4 sm:px-6 sm:py-4">
                                            <div class="rounded-xl border border-slate-200/90 bg-white p-4 text-xs shadow-sm">
                                                <div class="flex items-center justify-between border-b border-slate-100 pb-2 mb-3">
                                                    <span class="font-bold text-slate-800 flex items-center gap-1.5">
                                                        <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                                        </svg>
                                                        Rincian Komposisi Emisi dari Data Inputter ({{ $land->nama_lahan }})
                                                    </span>
                                                    <span class="text-[11px] text-slate-400">Satuan: kg CO₂e</span>
                                                </div>

                                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                                                    @foreach ($land->emission_breakdown as $slug => $cat)
                                                        <div class="rounded-lg border border-slate-100 bg-slate-50/60 p-2.5 shadow-2xs">
                                                            <div class="flex items-center justify-between text-[11px] font-bold text-slate-700">
                                                                <span class="flex items-center gap-1">
                                                                    <span class="h-1.5 w-1.5 rounded-full {{ $cat['is_sink'] ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                                                    {{ $cat['label'] }}
                                                                </span>
                                                                @if ($cat['is_sink'])
                                                                    <span class="text-[9px] font-semibold text-emerald-700 bg-emerald-50 px-1 rounded">Sink</span>
                                                                @endif
                                                            </div>
                                                            <div class="mt-2 space-y-1 text-[11px]">
                                                                <div class="flex justify-between text-slate-500">
                                                                    <span>Baseline {{ $previousYear }}:</span>
                                                                    <span class="font-mono font-semibold text-slate-700">{{ number_format($cat['baseline'], 2, ',', '.') }}</span>
                                                                </div>
                                                                <div class="flex justify-between text-slate-500">
                                                                    <span>Aktual {{ $year }}:</span>
                                                                    <span class="font-mono font-semibold {{ $cat['is_sink'] && $cat['current'] < 0 ? 'text-emerald-700' : 'text-slate-900' }}">{{ number_format($cat['current'], 2, ',', '.') }}</span>
                                                                </div>
                                                                <div class="flex justify-between border-t border-slate-200/60 pt-1 text-[10px] font-medium text-slate-400">
                                                                    <span>Selisih:</span>
                                                                    <span class="font-mono {{ $cat['difference'] < 0 ? 'text-emerald-700' : 'text-slate-600' }}">
                                                                        {{ $cat['difference'] > 0 ? '+' : '' }}{{ number_format($cat['difference'], 2, ',', '.') }}
                                                                    </span>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>

                                                <p class="mt-2 text-[10px] text-slate-400">
                                                    * Catatan: Data penyerapan bernilai negatif untuk mengurangi emisi kotor (net zero offset).
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endif

                            @empty
                                <tr>
                                    <td colspan="8" class="p-12 text-center">
                                        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                        </div>
                                        <h3 class="mt-3 text-sm font-bold text-slate-800">Belum Ada Data Lahan</h3>
                                        <p class="mt-1 text-xs text-slate-500">Data lahan belum tersedia di sistem. Hubungi administrator atau kelola modul lahan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Empty Search / Filter Feedback --}}
                <div id="empty-filter" class="hidden py-12 px-6 text-center">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <h4 class="mt-3 text-sm font-bold text-slate-800">Tidak ada lahan ditemukan</h4>
                    <p class="mt-1 text-xs text-slate-500">Tidak ada data lahan yang sesuai dengan kata kunci atau filter status yang dipilih.</p>
                    <div class="mt-4">
                        <button type="button"
                                onclick="resetFilters()"
                                class="inline-flex items-center gap-1.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-2 text-xs font-bold text-emerald-800 shadow-xs hover:bg-emerald-100 transition active:scale-95">
                            <svg class="h-3.5 w-3.5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            <span>Reset Filter</span>
                        </button>
                    </div>
                </div>
            </section>

            {{-- 5. PEDOMAN PENGGUNAAN & TATA KELOLA BERDIMENSI --}}
            <aside class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-[0_4px_15px_-3px_rgba(15,23,42,0.05)]">
                <div class="flex items-start gap-3.5">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 shadow-2xs">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="text-xs text-slate-600 leading-relaxed space-y-1">
                        <p class="font-bold text-slate-900">Pedoman Perhitungan & Tata Kelola Target Emisi</p>
                        <p>
                            Pengurangan emisi dihitung dengan membandingkan akumulasi emisi total kotor tahun berjalan (<strong class="text-slate-800">Tahun {{ $year }}</strong>) terhadap baseline tahun sebelumnya (<strong class="text-slate-800">Tahun {{ $previousYear }}</strong>) yang dicatat oleh <strong>Data Inputter</strong>. Nilai target pengurangan emisi dapat dikonfigurasi dan disesuaikan oleh <strong>ESG Officer</strong> melalui tombol aksi di setiap lahan.
                        </p>
                    </div>
                </div>
            </aside>

        </div>
    </div>

    {{-- CLIENT JAVASCRIPT: FILTER, SEARCH, & ACCORDION DETAIL ROW LOGIC --}}
    <script>
        // Toggle sub-baris rincian komposisi emisi secara aman
        window.toggleDetail = function (landId) {
            const detailRow = document.getElementById('detail-' + landId);
            const btn = document.getElementById('btn-detail-' + landId);
            if (!detailRow) return;

            const isCurrentlyHidden = detailRow.classList.contains('hidden');

            if (isCurrentlyHidden) {
                detailRow.classList.remove('hidden');
                if (btn) {
                    btn.classList.add('bg-emerald-50', 'text-emerald-700', 'border-emerald-300');
                    const label = btn.querySelector('.detail-label');
                    if (label) label.textContent = 'Tutup';
                    const icon = btn.querySelector('.detail-icon');
                    if (icon) icon.classList.add('rotate-180');
                }
            } else {
                detailRow.classList.add('hidden');
                if (btn) {
                    btn.classList.remove('bg-emerald-50', 'text-emerald-700', 'border-emerald-300');
                    const label = btn.querySelector('.detail-label');
                    if (label) label.textContent = 'Rincian';
                    const icon = btn.querySelector('.detail-icon');
                    if (icon) icon.classList.remove('rotate-180');
                }
            }
        };

        // Tutup sub-baris rincian & reset status tombol
        function closeDetail(landId) {
            const detailRow = document.getElementById('detail-' + landId);
            if (detailRow && !detailRow.classList.contains('hidden')) {
                detailRow.classList.add('hidden');
            }
            const btn = document.getElementById('btn-detail-' + landId);
            if (btn) {
                btn.classList.remove('bg-emerald-50', 'text-emerald-700', 'border-emerald-300');
                const label = btn.querySelector('.detail-label');
                if (label) label.textContent = 'Rincian';
                const icon = btn.querySelector('.detail-icon');
                if (icon) icon.classList.remove('rotate-180');
            }
        }

        // Terapkan filter pencarian nama lahan dan filter status secara simultan
        window.applyFilters = function () {
            const searchInput = document.getElementById('landSearch') || document.getElementById('land-search');
            const statusSelect = document.getElementById('statusFilter') || document.getElementById('status-filter');
            const keyword = (searchInput ? searchInput.value.toLowerCase().trim() : '');
            const selectedStatus = (statusSelect ? statusSelect.value : 'all');

            const landRows = document.querySelectorAll('.land-row');
            const emptyNotice = document.getElementById('empty-filter');

            let visibleCount = 0;

            landRows.forEach(function (row) {
                const landId = row.dataset.landId || '';
                const landName = (row.dataset.name || '').toLowerCase();
                const landStatus = row.dataset.status || '';

                const matchesKeyword = !keyword || landName.includes(keyword);
                const matchesStatus = (selectedStatus === 'all' || landStatus === selectedStatus);

                const isVisible = matchesKeyword && matchesStatus;

                if (isVisible) {
                    row.style.display = '';
                    visibleCount++;
                    // Catatan: sub-baris rincian tetap tertutup sampai pengguna mengeklik tombol Rincian
                } else {
                    row.style.display = 'none';
                    // Paksa sembunyikan sub-baris rincian jika baris utama tidak cocok
                    closeDetail(landId);
                }
            });

            if (emptyNotice) {
                if (visibleCount === 0) {
                    emptyNotice.classList.remove('hidden');
                } else {
                    emptyNotice.classList.add('hidden');
                }
            }
        };

        // Reset filter ke kondisi default (Semua Status, pencarian kosong)
        window.resetFilters = function () {
            const searchInput = document.getElementById('landSearch') || document.getElementById('land-search');
            const statusSelect = document.getElementById('statusFilter') || document.getElementById('status-filter');

            if (searchInput) searchInput.value = '';
            if (statusSelect) statusSelect.value = 'all';

            window.applyFilters();
        };

        document.addEventListener('DOMContentLoaded', function () {
            const searchInput = document.getElementById('landSearch') || document.getElementById('land-search');
            const statusSelect = document.getElementById('statusFilter') || document.getElementById('status-filter');

            // Reset filter pencarian & status client-side saat halaman dimuat ulang
            if (searchInput) {
                searchInput.value = '';
                searchInput.addEventListener('input', window.applyFilters);
            }

            if (statusSelect) {
                statusSelect.value = 'all';
                statusSelect.addEventListener('change', window.applyFilters);
            }

            // Jalankan filter awal
            window.applyFilters();
        });
    </script>
</x-app-layout>
