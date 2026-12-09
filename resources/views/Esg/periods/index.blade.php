<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-600">
                    ESG MANAGEMENT SYSTEM
                </p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-gray-900">
                    Periode Pelaporan
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Kelola periode pencatatan dan pelaporan emisi perusahaan.
                </p>
            </div>

            <a href="{{ route('esg.periods.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:-translate-y-0.5 hover:bg-emerald-700">
                <span class="text-lg">+</span>
                Tambah Periode
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-800">
                    <span class="text-lg">✓</span>
                    <p class="text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 p-4 text-red-700">
                    <p class="font-semibold">Terjadi kesalahan</p>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Hero Section --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-700 p-7 shadow-xl sm:p-9">
                <div class="relative z-10 max-w-2xl">
                    <div class="mb-4 inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-medium text-emerald-50">
                        <span class="h-2 w-2 rounded-full bg-emerald-300"></span>
                        Reporting Period Management
                    </div>

                    <h3 class="text-2xl font-bold tracking-tight text-white sm:text-3xl">
                        Kelola Periode Pelaporan Emisi
                    </h3>

                    <p class="mt-3 text-sm leading-relaxed text-emerald-100 sm:text-base">
                        Atur rentang waktu pelaporan, pantau data emisi,
                        dan kelola status periode untuk memastikan pencatatan
                        ESG lebih terorganisir.
                    </p>
                </div>

                <div class="absolute -right-12 -top-20 h-72 w-72 rounded-full border-[35px] border-white/5"></div>
                <div class="absolute -bottom-28 right-28 h-64 w-64 rounded-full bg-emerald-400/10 blur-2xl"></div>
            </div>

            {{-- Statistik --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Total Periode</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-900">
                        {{ $periods->total() }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">Periode terdaftar</p>
                </div>

                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Periode Terbuka</p>
                    <h3 class="mt-2 text-3xl font-bold text-emerald-600">
                        {{ $periods->where('status', 'terbuka')->count() }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">Siap menerima pencatatan</p>
                </div>

                <div class="rounded-2xl border border-gray-100 bg-white p-5 shadow-sm">
                    <p class="text-sm font-medium text-gray-500">Periode Ditutup</p>
                    <h3 class="mt-2 text-3xl font-bold text-gray-700">
                        {{ $periods->where('status', 'ditutup')->count() }}
                    </h3>
                    <p class="mt-1 text-xs text-gray-400">Pencatatan periode ditutup</p>
                </div>
            </div>

            {{-- Tabel Periode --}}
            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <div class="flex flex-col gap-2 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">
                            Daftar Periode Pelaporan
                        </h3>
                        <p class="mt-1 text-sm text-gray-500">
                            Ringkasan data emisi dan laporan berdasarkan periode.
                        </p>
                    </div>

                    <span class="inline-flex w-fit items-center rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                        {{ $periods->total() }} Periode Terdaftar
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-slate-50">
                            <tr>
                                @foreach (['No', 'Nama Periode', 'Rentang Tanggal', 'Status', 'Entri Emisi', 'Total Emisi', 'Penyerapan', 'Emisi Bersih', 'Laporan', 'Aksi'] as $heading)
                                    <th class="whitespace-nowrap px-5 py-4 text-left text-xs font-bold uppercase tracking-wider text-gray-500">
                                        {{ $heading }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($periods as $index => $period)
                                <tr class="transition hover:bg-emerald-50/40">
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-500">
                                        {{ $periods->firstItem() + $index }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="font-semibold text-gray-900">
                                            {{ $period->nama }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-gray-600">
                                        {{ $period->tanggal_mulai->format('d/m/Y') }}
                                        <span class="text-gray-400">s.d.</span>
                                        {{ $period->tanggal_selesai->format('d/m/Y') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($period->status === 'terbuka')
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Terbuka
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-3 py-1.5 text-xs font-semibold text-gray-600">
                                                <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                                Ditutup
                                            </span>
                                        @endif
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-gray-700">
                                        {{ number_format($period->jumlah_entri) }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-gray-700">
                                        {{ number_format($period->total_emisi, 2, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold text-emerald-700">
                                        {{ number_format($period->penyerapan, 2, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4 text-sm font-bold text-gray-900">
                                        {{ number_format($period->net_emisi, 2, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        <span class="inline-flex h-8 min-w-8 items-center justify-center rounded-lg bg-blue-50 px-2 text-sm font-bold text-blue-700">
                                            {{ $period->reports_count }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('esg.periods.edit', $period) }}"
                                                title="Edit Periode"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-600 transition hover:bg-blue-100">
                                                <span>✎</span>
                                            </a>

                                            <form action="{{ route('esg.periods.toggle', $period) }}" method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                    title="{{ $period->status === 'terbuka' ? 'Tutup Periode' : 'Buka Periode' }}"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-xl {{ $period->status === 'terbuka' ? 'bg-amber-50 text-amber-600 hover:bg-amber-100' : 'bg-emerald-50 text-emerald-600 hover:bg-emerald-100' }} transition">
                                                    {{ $period->status === 'terbuka' ? 'Ⅱ' : '▶' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('esg.periods.destroy', $period) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus periode ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    title="Hapus Periode"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-red-50 text-red-600 transition hover:bg-red-100">
                                                    ×
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-6 py-16 text-center">
                                        <h4 class="font-semibold text-gray-900">
                                            Belum Ada Periode Pelaporan
                                        </h4>
                                        <p class="mt-1 text-sm text-gray-500">
                                            Tambahkan periode untuk mulai mengelola pelaporan emisi.
                                        </p>
                                        <a href="{{ route('esg.periods.create') }}"
                                            class="mt-5 inline-flex items-center rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-700">
                                            Tambah Periode
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="border-t border-gray-100 px-6 py-4">
                    {{ $periods->links() }}
                </div>
            </div>

            <p class="pb-3 text-center text-xs text-gray-400">
                ESG Management System · Reporting Period Management
            </p>
        </div>
    </div>
</x-app-layout>
