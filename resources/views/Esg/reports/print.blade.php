<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan {{ $report->land->nama_lahan ?? '' }} - {{ $report->periode_laporan }}</title>
    @vite(['resources/css/app.css'])
    <style>
        @page { margin: 15mm; }
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            tr { page-break-inside: avoid; }
            thead { display: table-header-group; }
            section { page-break-inside: avoid; }
        }
    </style>
</head>
<body class="mx-auto max-w-4xl bg-white p-8 text-slate-900">
    <div class="no-print mb-6 flex items-center gap-3">
        <button onclick="window.print()"
                class="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-bold text-white hover:bg-emerald-700">Cetak / Simpan PDF</button>
        <a href="{{ route('esg.reports.show', $report) }}" class="text-sm font-semibold text-slate-600 underline">Kembali</a>
    </div>

    @include('reports._detail', ['report' => $report, 'data' => $data])

    <p class="mt-8 border-t border-slate-200 pt-3 text-center text-[11px] text-slate-400">
        ESG Management System · Dicetak {{ now()->format('d/m/Y H:i') }}
    </p>
</body>
</html>