<x-guest-layout>
    <div class="w-full">

        <div class="mb-8 text-center">
            <h1 class="text-2xl font-bold tracking-tight text-gray-800">
                Selamat Datang
            </h1>

            <p class="mt-2 text-sm leading-relaxed text-gray-500">
                Masuk ke akun Anda untuk mengelola data emisi karbon
                dan memantau kepatuhan lingkungan.
            </p>
        </div>

        <x-auth-session-status class="mb-5" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="email" value="Email Address" class="mb-2 font-semibold text-gray-700" />

                <x-text-input
                    id="email"
                    class="block w-full rounded-xl border-gray-300 px-4 py-3 text-sm shadow-sm transition focus:border-[#064e49] focus:ring-[#55dfc5]"
                    type="email"
                    name="email"
                    :value="old('email')"
                    placeholder="Masukkan email Anda"
                    required
                    autofocus
                    autocomplete="username"
                />

                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" value="Password" class="mb-2 font-semibold text-gray-700" />

                <div class="relative">
                    <x-text-input
                        id="password"
                        class="block w-full rounded-xl border-gray-300 px-4 py-3 pr-12 text-sm shadow-sm transition focus:border-[#064e49] focus:ring-[#55dfc5]"
                        type="password"
                        name="password"
                        placeholder="Masukkan password Anda"
                        required
                        autocomplete="current-password"
                    />

                    <button
                        type="button"
                        id="togglePassword"
                        class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-400 transition hover:text-[#064e49]"
                        aria-label="Tampilkan password"
                        aria-pressed="false"
                    >
                        <svg id="eyeIcon" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12s3.5-7 9.75-7 9.75 7 9.75 7-3.5 7-9.75 7-9.75-7-9.75-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                        <svg id="eyeOffIcon" class="hidden h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A10.7 10.7 0 0112 5c6.25 0 9.75 7 9.75 7a16 16 0 01-3.1 3.9M6.2 6.2C3.7 8 2.25 12 2.25 12s3.5 7 9.75 7c1.1 0 2.1-.2 3-.5"/>
                        </svg>
                    </button>
                </div>

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <label for="remember_me" class="inline-flex cursor-pointer items-center">
                    <input
                        id="remember_me"
                        type="checkbox"
                        class="rounded border-gray-300 text-[#064e49] shadow-sm focus:ring-[#55dfc5]"
                        name="remember"
                    >

                    <span class="ms-2 text-sm text-gray-600">
                        Remember me
                    </span>
                </label>

                @if (Route::has('password.request'))
                    <a
                        class="text-sm font-medium text-[#064e49] transition hover:text-[#087f73] hover:underline"
                        href="{{ route('password.request') }}"
                    >
                        Forgot password?
                    </a>
                @endif
            </div>

            <button
                type="submit"
                class="flex w-full items-center justify-center rounded-xl bg-[#064e49] px-5 py-3.5 text-sm font-bold text-white shadow-md transition duration-200 hover:-translate-y-0.5 hover:bg-[#087f73] hover:shadow-lg focus:outline-none focus:ring-2 focus:ring-[#55dfc5] focus:ring-offset-2"
            >
                Sign In

                <svg class="ms-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                </svg>
            </button>
        </form>

        <div class="mt-8 border-t border-gray-100 pt-5 text-center">
            <p class="text-xs leading-relaxed text-gray-400">
                CBAM Tracker
                <span class="mx-1">•</span>
                Carbon Emission Monitoring System
            </p>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const passwordInput = document.getElementById('password');
            const toggleButton = document.getElementById('togglePassword');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeOffIcon = document.getElementById('eyeOffIcon');

            if (!passwordInput || !toggleButton) {
                return;
            }

            toggleButton.addEventListener('click', function () {
                const isPassword = passwordInput.type === 'password';

                passwordInput.type = isPassword ? 'text' : 'password';

                eyeIcon.classList.toggle('hidden', isPassword);
                eyeOffIcon.classList.toggle('hidden', !isPassword);

                toggleButton.setAttribute('aria-pressed', String(isPassword));
                toggleButton.setAttribute(
                    'aria-label',
                    isPassword ? 'Sembunyikan password' : 'Tampilkan password'
                );
            });
        });
    </script>
</x-guest-layout>
