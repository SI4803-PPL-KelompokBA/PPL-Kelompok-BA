<section class="grid grid-cols-1 gap-5 xl:grid-cols-2">
    <article class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="font-bold text-slate-800">Tren Emisi per Periode</h2>
        <p class="mt-1 text-sm text-slate-500">Emisi positif, penyerapan, dan emisi net (kg CO₂e).</p>
        <div class="mt-5 h-72">
            <canvas id="periodEmissionChart" aria-label="Grafik tren emisi per periode"></canvas>
        </div>
    </article>

    <article class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm sm:p-6">
        <h2 class="font-bold text-slate-800">Perbandingan Emisi Antar Lahan</h2>
        <p class="mt-1 text-sm text-slate-500">
            Emisi net aktual dan batas emisi sesuai target pengurangan (kg CO₂e).
        </p>
        <div class="mt-5 h-72">
            <canvas id="landEmissionChart" aria-label="Grafik perbandingan emisi antar lahan"></canvas>
        </div>
        @if ($selectedPeriod)
            <p class="mt-3 text-xs text-slate-500">
                Batas target tahunan tidak ditampilkan pada grafik periode tunggal agar satuan waktu tetap sebanding.
            </p>
        @endif
    </article>

    <article class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm sm:p-6 xl:col-span-2">
        <h2 class="font-bold text-slate-800">Perubahan Emisi Antar Periode</h2>
        <p class="mt-1 text-sm text-slate-500">
            Persentase reduksi net dibanding periode sebelumnya; nilai negatif menunjukkan kenaikan.
        </p>
        <div class="mt-5 h-72">
            <canvas id="periodChangeChart" aria-label="Grafik perubahan emisi antar periode"></canvas>
        </div>
    </article>
</section>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const periods = @js($periodChart);
        const lands = @js($comparisonChart);
        const labels = periods.map((item) => item.label);
        const landLabels = lands.map((item) => item.label);
        const sharedOptions = {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            scales: { y: { title: { display: true, text: 'kg CO₂e' } } }
        };

        new Chart(document.getElementById('periodEmissionChart'), {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Emisi positif',
                        data: periods.map((item) => item.emissions),
                        borderColor: '#dc2626',
                        backgroundColor: 'rgba(220, 38, 38, .10)',
                        tension: .25
                    },
                    {
                        label: 'Penyerapan',
                        data: periods.map((item) => item.removal),
                        borderColor: '#059669',
                        backgroundColor: 'rgba(5, 150, 105, .10)',
                        tension: .25
                    },
                    {
                        label: 'Emisi net',
                        data: periods.map((item) => item.net),
                        borderColor: '#0f766e',
                        backgroundColor: 'rgba(15, 118, 110, .10)',
                        borderWidth: 3,
                        tension: .25
                    }
                ]
            },
            options: sharedOptions
        });

        new Chart(document.getElementById('landEmissionChart'), {
            type: 'bar',
            data: {
                labels: landLabels,
                datasets: [
                    {
                        label: 'Emisi net aktual',
                        data: lands.map((item) => item.emissions),
                        backgroundColor: 'rgba(13, 148, 136, .78)',
                        borderRadius: 5
                    },
                    {
                        label: 'Batas target tahunan',
                        data: lands.map((item) => item.target_cap),
                        backgroundColor: 'rgba(245, 158, 11, .75)',
                        borderRadius: 5
                    }
                ]
            },
            options: {
                ...sharedOptions,
                scales: {
                    ...sharedOptions.scales,
                    x: { ticks: { autoSkip: false, maxRotation: 45, minRotation: 0 } }
                }
            }
        });

        new Chart(document.getElementById('periodChangeChart'), {
            type: 'bar',
            data: {
                labels,
                datasets: [{
                    label: 'Reduksi net (%)',
                    data: periods.map((item) => item.reduction),
                    backgroundColor: periods.map((item) =>
                        item.reduction === null
                            ? 'rgba(148, 163, 184, .55)'
                            : (item.reduction >= 0 ? 'rgba(5, 150, 105, .78)' : 'rgba(220, 38, 38, .78)')
                    ),
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        title: { display: true, text: 'Reduksi net (%)' },
                        ticks: { callback: (value) => `${value}%` }
                    }
                }
            }
        });
    });
</script>
