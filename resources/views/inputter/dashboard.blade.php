
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Dashboard Inputter</h2>
                <p class="mt-1 text-sm text-gray-500">Monitoring aktivitas dan pengelolaan data karbon lahan.</p>
            </div>
            <span class="rounded-full bg-green-100 px-4 py-2 text-xs font-semibold text-green-700">
                Data Inputter
            </span>
        </div>
    </x-slot>

    <div class="min-h-screen bg-[#f4f8f5] py-8">
        <div class="mx-auto max-w-7xl space-y-7 px-4 sm:px-6 lg:px-8">

            {{-- Welcome --}}
            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-[#123d2c] to-[#23734c] p-7 text-white shadow-lg sm:p-9">
                <div class="relative z-10 max-w-2xl">
                    <p class="text-sm font-medium text-green-200">CBAM TRACKER</p>
                    <h1 class="mt-3 text-2xl font-bold sm:text-3xl">
                        Selamat Datang, {{ auth()->user()->name }}!
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-green-100 sm:text-base">
                        Kelola data aktivitas emisi dan penyerapan karbon lahan
                        untuk mendukung pemantauan keberlanjutan lingkungan.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('inputter.emissions.index') }}"
                           class="rounded-lg bg-white px-5 py-3 text-sm font-semibold text-green-800 transition hover:bg-green-50">
                            Lihat Data Emisi
                        </a>
                        <a href="{{ route('inputter.land-carbon-data.create') }}"
                           class="rounded-lg border border-green-200 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            + Input Penyerapan
                        </a>
                    </div>
                </div>
                <div class="absolute -right-16 -top-20 h-72 w-72 rounded-full border-[35px] border-white/5"></div>
                <div class="absolute -bottom-32 right-36 h-72 w-72 rounded-full border-[35px] border-white/5"></div>
            </div>

            {{-- Statistics --}}
            <div>
                <div class="mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Ringkasan Aktivitas</h3>
                    <p class="text-sm text-gray-500">Informasi keseluruhan data yang tercatat dalam sistem.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                    <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-red-50 p-3 text-red-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3v9m0 0l4-4m-4 4L8 8M5 16v3h14v-3"/>
                                </svg>
                            </div>
                            <span class="text-xs font-medium text-gray-400">Total Emisi</span>
                        </div>
                        <p class="mt-5 text-2xl font-bold text-gray-800">
                            {{ number_format((float) $totalEmisi, 2, ',', '.') }}
                        </p>
                        <p class="mt-1 text-sm text-gray-500">kg CO₂e</p>
                        <div class="mt-4 h-1 rounded-full bg-red-100">
                            <div class="h-1 w-3/4 rounded-full bg-red-500"></div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-green-50 p-3 text-green-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 21s8-4 8-11V5l-8-3-8 3v5c0 7 8 11 8 11z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4"/>
                                </svg>
                            </div>
                            <span class="text-xs font-medium text-gray-400">Aktivitas Penyerapan</span>
                        </div>
                        <p class="mt-5 text-2xl font-bold text-gray-800">
                            {{ number_format($totalPenyerapan) }}
                        </p>
                        <p class="mt-1 text-sm text-gray-500">Data aktivitas tercatat</p>
                        <div class="mt-4 h-1 rounded-full bg-green-100">
                            <div class="h-1 w-3/4 rounded-full bg-green-500"></div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-blue-50 p-3 text-blue-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/>
                                </svg>
                            </div>
                            <span class="text-xs font-medium text-gray-400">Total Lahan</span>
                        </div>
                        <p class="mt-5 text-2xl font-bold text-gray-800">
                            {{ number_format($totalLahan) }}
                        </p>
                        <p class="mt-1 text-sm text-gray-500">Lahan terdaftar</p>
                        <div class="mt-4 h-1 rounded-full bg-blue-100">
                            <div class="h-1 w-3/4 rounded-full bg-blue-500"></div>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <div class="rounded-xl bg-amber-50 p-3 text-amber-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 17l6-6 4 4 8-9M15 6h6v6"/>
                                </svg>
                            </div>
                            <span class="text-xs font-medium text-gray-400">Luas Area</span>
                        </div>
                        <p class="mt-5 text-2xl font-bold text-gray-800">
                            {{ number_format((float) $totalLuas, 2, ',', '.') }}
                        </p>
                        <p class="mt-1 text-sm text-gray-500">Hektare (ha)</p>
                        <div class="mt-4 h-1 rounded-full bg-amber-100">
                            <div class="h-1 w-3/4 rounded-full bg-amber-500"></div>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Land Cards --}}
            <div>
                <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Daftar Lahan</h3>
                        <p class="mt-1 text-sm text-gray-500">Informasi lahan dan aktivitas karbon masing-masing area.</p>
                    </div>
                    <a href="{{ route('inputter.emissions.index') }}"
                       class="text-sm font-semibold text-green-700 hover:text-green-900">
                        Lihat Riwayat Emisi →
                    </a>
                </div>

                <div class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-2">

                    @forelse ($lands as $land)
                        @php
                            $landEmisi = $land->emissions->sum('total_emisi_kotor');
                            $landActivities = $land->emissions->count();
                            $landAbsorptionActivities = $land->landCarbonData->count();
                            $target = (float) $land->target_pengurangan_emisi;
                        @endphp

                        <div class="overflow-hidden rounded-xl border border-gray-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-lg">

                            <div class="flex items-start justify-between border-b border-gray-100 p-5">
                                <div class="flex items-start gap-3">
                                    <div class="rounded-xl bg-green-50 p-3 text-green-700">
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M12 22V12m0 0C12 5 5 3 3 3c0 7 2 11 9 9zm0 0c0-7 5-9 9-9 0 7-2 11-9 9z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-800">{{ $land->nama_lahan }}</h4>
                                        <p class="mt-1 text-sm text-gray-500">{{ $land->lokasi ?: 'Lokasi belum tersedia' }}</p>
                                    </div>
                                </div>

                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    {{ $land->status_operasional === 'aktif' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($land->status_operasional ?? 'Belum diatur') }}
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-4 p-5">
                                <div class="rounded-lg bg-gray-50 p-4">
                                    <p class="text-xs text-gray-500">Luas Lahan</p>
                                    <p class="mt-2 text-lg font-bold text-gray-800">
                                        {{ number_format((float) $land->luas_area, 2, ',', '.') }}
                                    </p>
                                    <p class="text-xs text-gray-500">Hektare</p>
                                </div>

                                <div class="rounded-lg bg-red-50 p-4">
                                    <p class="text-xs text-gray-500">Total Emisi</p>
                                    <p class="mt-2 text-lg font-bold text-red-700">
                                        {{ number_format((float) $landEmisi, 2, ',', '.') }}
                                    </p>
                                    <p class="text-xs text-gray-500">kg CO₂e</p>
                                </div>

                                <div class="rounded-lg bg-blue-50 p-4">
                                    <p class="text-xs text-gray-500">Aktivitas Emisi</p>
                                    <p class="mt-2 text-lg font-bold text-blue-700">{{ $landActivities }}</p>
                                    <p class="text-xs text-gray-500">Data tercatat</p>
                                </div>

                                <div class="rounded-lg bg-green-50 p-4">
                                    <p class="text-xs text-gray-500">Aktivitas Penyerapan</p>
                                    <p class="mt-2 text-lg font-bold text-green-700">{{ $landAbsorptionActivities }}</p>
                                    <p class="text-xs text-gray-500">Data tercatat</p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 px-5 py-4">
                                <div>
                                    <p class="text-xs text-gray-500">Target Pengurangan Emisi</p>
                                    <p class="mt-1 font-semibold text-gray-800">
                                        {{ $land->target_pengurangan_emisi !== null
                                            ? number_format($target, 2, ',', '.')
                                            : 'Belum ditentukan' }}
                                    </p>
                                </div>

                                <a href="{{ route('inputter.emissions.index') }}"
                                   class="rounded-lg bg-green-700 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-800">
                                    Pilih Lahan →
                                </a>
                            </div>

                        </div>
                    @empty
                        <div class="col-span-full rounded-xl border border-dashed border-gray-300 bg-white p-10 text-center">
                            <div class="mx-auto mb-3 flex h-14 w-14 items-center justify-center rounded-full bg-green-50 text-green-600">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 4v16m8-8H4"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-800">Belum Ada Data Lahan</h4>
                            <p class="mt-2 text-sm text-gray-500">Data lahan belum tersedia di dalam sistem.</p>
                        </div>
                    @endforelse

                </div>
            </div>


            {{-- Charts --}}
            <div class="grid grid-cols-1 gap-5 xl:grid-cols-2">
                <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="mb-5">
                        <h3 class="text-lg font-bold text-gray-800">Total Emisi per Kategori</h3>
                        <p class="text-sm text-gray-500">Perbandingan emisi berdasarkan kategori aktivitas.</p>
                    </div>
                    <div class="relative h-72">
                        <canvas id="emissionCategoryChart"></canvas>
                    </div>
                </div>

                <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                    <div class="mb-5">
                        <h3 class="text-lg font-bold text-gray-800">Jumlah Aktivitas per Kategori</h3>
                        <p class="text-sm text-gray-500">Distribusi jumlah aktivitas yang telah dicatat.</p>
                    </div>
                    <div class="relative h-72">
                        <canvas id="activityCategoryChart"></canvas>
                    </div>
                </div>
            </div>

            @php
                $chartLabels = [];
                $chartEmissions = [];
                $chartActivities = [];

                foreach (config('cbam.kategori', []) as $slug => $category) {
                    $chartLabels[] = $category['label'];
                    $chartEmissions[] = (float) ($perKategori[$slug]->total ?? 0);
                    $chartActivities[] = (int) ($perKategori[$slug]->jumlah ?? 0);
                }
            @endphp

            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

            <script>
            document.addEventListener('DOMContentLoaded', function () {
                const labels = @json($chartLabels);
                const emissions = @json($chartEmissions);
                const activities = @json($chartActivities);

                const emissionCanvas = document.getElementById('emissionCategoryChart');
                const activityCanvas = document.getElementById('activityCategoryChart');

                if (emissionCanvas) {
                    new Chart(emissionCanvas, {
                        type: 'bar',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Total Emisi (kg CO₂e)',
                                data: emissions,
                                backgroundColor: 'rgba(239, 68, 68, 0.75)',
                                borderColor: '#dc2626',
                                borderWidth: 1,
                                borderRadius: 7
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    display: false
                                }
                            },
                            scales: {
                                y: {
                                    beginAtZero: true,
                                    title: {
                                        display: true,
                                        text: 'Emisi (kg CO₂e)'
                                    }
                                }
                            }
                        }
                    });
                }

                if (activityCanvas) {
                    new Chart(activityCanvas, {
                        type: 'doughnut',
                        data: {
                            labels: labels,
                            datasets: [{
                                label: 'Jumlah Aktivitas',
                                data: activities,
                                backgroundColor: [
                                    '#16a34a',
                                    '#2563eb',
                                    '#f59e0b',
                                    '#ef4444',
                                    '#8b5cf6',
                                    '#06b6d4'
                                ],
                                borderWidth: 2,
                                borderColor: '#ffffff'
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom'
                                }
                            }
                        }
                    });
                }
            });
            </script>


            {{-- Categories --}}
            <div class="rounded-xl border border-gray-100 bg-white p-6 shadow-sm">
                <div class="mb-5">
                    <h3 class="text-lg font-bold text-gray-800">Ringkasan Kategori Emisi</h3>
                    <p class="text-sm text-gray-500">Jumlah aktivitas berdasarkan kategori pencatatan.</p>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach (config('cbam.kategori', []) as $slug => $category)
                        <div class="flex items-center justify-between rounded-lg border border-gray-100 p-4">
                            <div>
                                <p class="text-sm font-medium text-gray-700">{{ $category['label'] }}</p>
                                <p class="mt-1 text-xs text-gray-400">
                                    {{ number_format($perKategori[$slug]->jumlah ?? 0) }} aktivitas
                                </p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold text-gray-800">
                                    {{ number_format((float) ($perKategori[$slug]->total ?? 0), 2, ',', '.') }}
                                </p>
                                <p class="text-xs text-gray-400">kg CO₂e</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Quick Access --}}
            <div class="rounded-xl border border-green-100 bg-green-50/70 p-6">
                <h3 class="font-bold text-gray-800">Akses Cepat</h3>
                <p class="mt-1 text-sm text-gray-500">Pilih aktivitas yang ingin kamu kelola.</p>

                <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <a href="{{ route('inputter.emissions.index') }}"
                       class="flex items-center justify-between rounded-xl border border-gray-100 bg-white p-4 transition hover:border-green-300 hover:shadow-sm">
                        <div>
                            <p class="font-semibold text-gray-800">Data Emisi</p>
                            <p class="mt-1 text-xs text-gray-500">Input dan kelola aktivitas emisi.</p>
                        </div>
                        <span class="text-xl text-green-700">→</span>
                    </a>

                    <a href="{{ route('inputter.land-carbon-data.index') }}"
                       class="flex items-center justify-between rounded-xl border border-gray-100 bg-white p-4 transition hover:border-green-300 hover:shadow-sm">
                        <div>
                            <p class="font-semibold text-gray-800">Data Penyerapan Karbon</p>
                            <p class="mt-1 text-xs text-gray-500">Kelola aktivitas penyerapan karbon alam.</p>
                        </div>
                        <span class="text-xl text-green-700">→</span>
                    </a>
                </div>
            </div>

            <div class="pb-4 text-center text-xs text-gray-400">
                CBAM Tracker · Dashboard Data Inputter
            </div>

        </div>
    </div>
</x-app-layout>
