<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Notifikasi Emisi
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">
                        Riwayat Notifikasi
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $unreadCount }} notifikasi belum dibaca
                    </p>
                </div>

                @if ($unreadCount > 0)
                    <form action="{{ route('esg.notifications.read-all') }}" method="POST">
                        @csrf
                        <button
                            type="submit"
                            class="px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700"
                        >
                            Tandai Semua Dibaca
                        </button>
                    </form>
                @endif
            </div>

            <div class="space-y-3">
                @forelse ($notifications as $notification)
                    @php
                        $data = $notification->data;
                        $isUnread = $notification->read_at === null;
                        $isExceeded = ($data['level'] ?? '') === 'terlampaui';
                    @endphp

                    <div class="bg-white p-5 rounded-lg shadow-sm border-l-4
                        {{ $isExceeded ? 'border-red-500' : 'border-yellow-500' }}
                        {{ $isUnread ? 'font-semibold' : '' }}">

                        <div class="flex justify-between items-start gap-4">
                            <div>
                                <h4 class="text-gray-900">
                                    {{ $data['message'] ?? 'Peringatan ambang batas emisi' }}
                                </h4>

                                <p class="text-sm text-gray-600 mt-2">
                                    Lahan: {{ $data['land_name'] ?? '-' }}
                                </p>

                                <p class="text-sm text-gray-600">
                                    Total emisi:
                                    {{ number_format((float) ($data['total'] ?? 0), 2, ',', '.') }}
                                    kg CO₂e
                                </p>

                                <p class="text-sm text-gray-600">
                                    Penggunaan ambang batas:
                                    {{ isset($data['percentage'])
                                        ? number_format((float) $data['percentage'], 2, ',', '.') . '%'
                                        : 'Tidak dapat dihitung' }}
                                </p>

                                <p class="text-xs text-gray-400 mt-2">
                                    {{ $notification->created_at->format('d/m/Y H:i') }}
                                </p>
                            </div>

                            <div class="text-right shrink-0">
                                @if ($isUnread)
                                    <span class="text-xs text-blue-600">Belum dibaca</span>
                                @else
                                    <span class="text-xs text-gray-400">Sudah dibaca</span>
                                @endif

                                @if ($isUnread)
                                    <form
                                        action="{{ route('esg.notifications.read', $notification->id) }}"
                                        method="POST"
                                        class="mt-3"
                                    >
                                        @csrf
                                        <button
                                            type="submit"
                                            class="text-sm text-blue-600 hover:underline"
                                        >
                                            Tandai dibaca
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="bg-white p-8 rounded-lg shadow-sm text-center text-gray-500">
                        Belum ada notifikasi emisi.
                    </div>
                @endforelse
            </div>

            <div>
                {{ $notifications->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
