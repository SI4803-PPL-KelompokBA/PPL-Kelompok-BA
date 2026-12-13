<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Laporan {{ $report->land?->nama_lahan }} - {{ $report->period?->nama ?? $report->periode_laporan }}
            </h2>
            <a href="{{ route('auditor.reports.index') }}" class="text-sm text-indigo-600 hover:underline">
                &larr; Kembali ke daftar
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <x-flash />

        {{-- Status dan catatan auditor --}}
        <div class="bg-white border border-gray-100 shadow-sm rounded-xl p-5 space-y-2">
            <p class="text-sm">
                <span class="text-gray-500">Status:</span>
                <span class="font-semibold">{{ $statuses[$report->status_audit] ?? $report->status_audit }}</span>
            </p>

            @if ($report->tanggal_audit)
                <p class="text-sm">
                    <span class="text-gray-500">Tanggal audit:</span>
                    {{ $report->tanggal_audit->format('d/m/Y') }}
                </p>
            @endif

            @if ($report->catatan_auditor)
                <div class="rounded-lg bg-yellow-50 border border-yellow-100 p-3 text-sm">
                    <p class="font-medium text-yellow-800">Catatan auditor</p>
                    <p class="text-yellow-900 mt-1">{{ $report->catatan_auditor }}</p>
                </div>
            @endif

            @if (Route::has('auditor.trace.index'))
                <a href="{{ route('auditor.trace.index', [
                        'dari' => $report->period?->tanggal_mulai?->toDateString(),
                        'sampai' => $report->period?->tanggal_selesai?->toDateString(),
                    ]) }}"
                   class="inline-block text-sm text-indigo-600 hover:underline pt-1">
                    Telusuri data sumber &rarr;
                </a>
            @endif
        </div>

        {{-- Isi laporan: partial milik PBI 11, sama persis dengan tampilan ESG Officer --}}
        @include('reports._detail', ['report' => $report, 'detail' => $detail])

        {{-- Form persetujuan: milik PBI 19, aman walau filenya belum ada --}}
        @includeIf('auditor.reports._review-form', ['report' => $report])
    </div>
</x-app-layout>