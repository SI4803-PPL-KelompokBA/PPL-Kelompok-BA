
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Audit Trail
            </h2>
            <p class="text-sm text-gray-500 mt-1">
                Riwayat aktivitas pengguna dan perubahan data dalam sistem CBAM Tracker.
            </p>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <x-flash />

        <div class="bg-white shadow sm:rounded-lg p-6">
            <div class="mb-4">
                <h3 class="text-lg font-semibold text-gray-800">
                    Filter Aktivitas
                </h3>
                <p class="text-sm text-gray-500">
                    Cari aktivitas berdasarkan pengguna, jenis aktivitas, dan tanggal.
                </p>
            </div>

            <form method="GET" action="{{ route('auditor.activity-logs.index') }}"
                  class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Pengguna
                    </label>
                    <select name="user_id" class="w-full border-gray-300 rounded-md text-sm">
                        <option value="">Semua pengguna</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}"
                                @selected(request('user_id') == $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Jenis Aktivitas
                    </label>
                    <select name="action" class="w-full border-gray-300 rounded-md text-sm">
                        <option value="">Semua aktivitas</option>
                        @foreach ($actions as $action)
                            <option value="{{ $action }}"
                                @selected(request('action') === $action)>
                                {{ $action }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tanggal Mulai
                    </label>
                    <input type="date" name="start_date"
                           value="{{ request('start_date') }}"
                           class="w-full border-gray-300 rounded-md text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Tanggal Akhir
                    </label>
                    <input type="date" name="end_date"
                           value="{{ request('end_date') }}"
                           class="w-full border-gray-300 rounded-md text-sm">
                </div>

                <div class="flex gap-2 lg:col-span-4">
                    <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white rounded-md text-sm hover:bg-indigo-700">
                        Terapkan Filter
                    </button>

                    <a href="{{ route('auditor.activity-logs.index') }}"
                       class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm hover:bg-gray-200">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="bg-white shadow sm:rounded-lg overflow-hidden">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">
                    Riwayat Aktivitas Sistem
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Total {{ $logs->total() }} aktivitas tercatat.
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="p-3">Waktu</th>
                            <th class="p-3">Pengguna</th>
                            <th class="p-3">Aktivitas</th>
                            <th class="p-3">Objek Data</th>
                            <th class="p-3">Deskripsi</th>
                            <th class="p-3">IP Address</th>
                            <th class="p-3">Detail Perubahan</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($logs as $log)
                            <tr class="border-t hover:bg-gray-50">
                                <td class="p-3 whitespace-nowrap">
                                    {{ $log->created_at->timezone('Asia/Jakarta')->format('d/m/Y H:i:s') }}
                                </td>

                                <td class="p-3">
                                    <div class="font-medium text-gray-800">
                                        {{ $log->user_name }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        ID: {{ $log->user_id ?? 'Akun dihapus' }}
                                    </div>
                                </td>

                                <td class="p-3">
                                    @php
                                        $badgeColors = [
                                            'LOGIN' => 'bg-green-100 text-green-700',
                                            'LOGOUT' => 'bg-gray-100 text-gray-700',
                                            'CREATE' => 'bg-blue-100 text-blue-700',
                                            'UPDATE' => 'bg-yellow-100 text-yellow-700',
                                            'DELETE' => 'bg-red-100 text-red-700',
                                        ];
                                    @endphp

                                    <span class="px-2 py-1 rounded text-xs font-semibold
                                        {{ $badgeColors[$log->action] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $log->action }}
                                    </span>
                                </td>

                                <td class="p-3">
                                    @if ($log->subject_type)
                                        <div>{{ class_basename($log->subject_type) }}</div>
                                        <div class="text-xs text-gray-500">
                                            ID: {{ $log->subject_id }}
                                        </div>
                                    @else
                                        -
                                    @endif
                                </td>

                                <td class="p-3">
                                    {{ $log->description ?? '-' }}
                                </td>

                                <td class="p-3">
                                    {{ $log->ip_address ?? '-' }}
                                </td>

                                <td class="p-3">
                                    @if ($log->old_values || $log->new_values)
                                        <details class="cursor-pointer">
                                            <summary class="text-indigo-600 font-medium">
                                                Lihat detail
                                            </summary>

                                            <div class="mt-2 space-y-2 min-w-64">
                                                @if ($log->old_values)
                                                    <div>
                                                        <p class="font-semibold text-red-600">
                                                            Data Sebelum
                                                        </p>
                                                        <pre class="text-xs bg-gray-50 p-2 rounded whitespace-pre-wrap break-all">{{ json_encode($log->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                    </div>
                                                @endif

                                                @if ($log->new_values)
                                                    <div>
                                                        <p class="font-semibold text-green-600">
                                                            Data Sesudah
                                                        </p>
                                                        <pre class="text-xs bg-gray-50 p-2 rounded whitespace-pre-wrap break-all">{{ json_encode($log->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                                                    </div>
                                                @endif
                                            </div>
                                        </details>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-6 text-center text-gray-500">
                                    Belum ada aktivitas yang tercatat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4">
                {{ $logs->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
