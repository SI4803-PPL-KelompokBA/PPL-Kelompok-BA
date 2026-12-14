<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-emerald-600">
                    ESG MANAGEMENT SYSTEM
                </p>
                <h2 class="mt-1 text-2xl font-bold tracking-tight text-gray-900">
                    Edit Periode Pelaporan
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Perbarui informasi periode pelaporan emisi.
                </p>
            </div>

            <a href="{{ route('esg.periods.index') }}"
                class="inline-flex items-center justify-center rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-semibold text-gray-600 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-700">
                Kembali ke Daftar
            </a>
        </div>
    </x-slot>

    <div class="min-h-screen bg-slate-50 py-8">
        <div class="mx-auto max-w-5xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- Hero Section --}}
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-700 p-7 shadow-lg sm:p-8">
                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-medium text-emerald-50">
                        Reporting Period Update
                    </span>

                    <h3 class="mt-4 text-2xl font-bold text-white sm:text-3xl">
                        Perbarui Periode Pelaporan
                    </h3>

                    <p class="mt-3 text-sm leading-relaxed text-emerald-100 sm:text-base">
                        Ubah informasi periode pelaporan untuk memastikan
                        pengelompokan data emisi tetap akurat.
                    </p>
                </div>

                <div class="absolute -right-10 -top-20 h-64 w-64 rounded-full border-[30px] border-white/5"></div>
                <div class="absolute -bottom-24 right-20 h-52 w-52 rounded-full bg-emerald-400/10 blur-2xl"></div>
            </div>

            {{-- Informasi Periode --}}
            <div class="rounded-2xl border border-emerald-100 bg-emerald-50 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">
                    Periode yang sedang diedit
                </p>
                <h3 class="mt-1 text-xl font-bold text-emerald-900">
                    {{ $period->nama }}
                </h3>
                <p class="mt-1 text-sm text-emerald-700">
                    {{ $period->tanggal_mulai->format('d F Y') }}
                    sampai
                    {{ $period->tanggal_selesai->format('d F Y') }}
                </p>
            </div>

            {{-- Error Validation --}}
            @if ($errors->any())
                <div class="rounded-2xl border border-red-200 bg-red-50 p-5">
                    <h3 class="font-semibold text-red-800">
                        Terdapat kesalahan pengisian data
                    </h3>
                    <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form Card --}}
            <div class="overflow-hidden rounded-3xl border border-gray-100 bg-white shadow-sm">
                <div class="border-b border-gray-100 px-6 py-5 sm:px-8">
                    <h3 class="text-lg font-bold text-gray-900">
                        Informasi Periode
                    </h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Periksa dan perbarui informasi periode di bawah ini.
                    </p>
                </div>

                <form action="{{ route('esg.periods.update', $period) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @include('esg.periods._form')
                </form>
            </div>

            <p class="pb-3 text-center text-xs text-gray-400">
                ESG Management System · Reporting Period Update
            </p>
        </div>
    </div>
</x-app-layout>
