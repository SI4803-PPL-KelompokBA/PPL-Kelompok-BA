@auth
    @if (auth()->user()->role === \App\Models\User::ROLE_ESG)
        @php
            $unreadCount = auth()->user()->unreadNotifications()->count();
        @endphp

        <a
            href="{{ route('esg.notifications.index') }}"
            class="relative inline-flex items-center justify-center p-2 text-gray-600 hover:text-gray-900"
            aria-label="Notifikasi"
        >
            <svg
                xmlns="http://www.w3.org/2000/svg"
                class="w-6 h-6"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="1.8"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 0 0-4.5-5.8V4a1.5 1.5 0 0 0-3 0v1.2A6 6 0 0 0 6 11v3.2a2 2 0 0 1-.6 1.4L4 17h5m6 0a3 3 0 0 1-6 0"
                />
            </svg>

            @if ($unreadCount > 0)
                <span class="absolute top-0 right-0 min-w-5 h-5 px-1 flex items-center justify-center rounded-full bg-red-600 text-white text-xs font-bold">
                    {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                </span>
            @endif
        </a>
    @endif
@endauth
