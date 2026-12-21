@php
    $role = auth()->user()->role;

    $menus = [
        'data_inputter' => [
            [
                'label' => 'Dashboard',
                'route' => 'dashboard',
                'active' => 'dashboard',
                'icon' => 'dashboard',
            ],
            [
                'label' => 'Input & Riwayat',
                'route' => 'inputter.emissions.index',
                'active' => 'inputter.emissions.*',
                'icon' => 'plus',
            ],
            [
                'label' => 'Data Karbon Lahan',
                'route' => 'inputter.land-carbon-data.index',
                'active' => 'inputter.land-carbon-data.*',
                'icon' => 'leaf',
            ],
        ],

        'esg_officer' => [
            [
                'label' => 'Dashboard',
                'route' => 'dashboard',
                'active' => 'dashboard',
                'icon' => 'dashboard',
            ],
            [
                'label' => 'Lahan',
                'route' => 'esg.lands.index',
                'active' => 'esg.lands.*',
                'icon' => 'land',
            ],
            [
                'label' => 'Faktor Emisi',
                'route' => 'esg.emission-factors.index',
                'active' => 'esg.emission-factors.*',
                'icon' => 'chart',
            ],
            [
                'label' => 'Target Emisi',
                'route' => 'esg.targets.index',
                'active' => 'esg.targets.*',
                'icon' => 'target',
            ],
            [
                'label' => 'Perhitungan Emisi',
                'route' => 'esg.calculations.index',
                'active' => 'esg.calculations.*',
                'icon' => 'calculator',
            ],
            [
                'label' => 'Periode',
                'route' => 'esg.periods.index',
                'active' => 'esg.periods.*',
                'icon' => 'calendar',
            ],
            [
                'label' => 'Laporan',
                'route' => 'esg.reports.index',
                'active' => 'esg.reports.*',
                'icon' => 'file',
            ],
            [
                'label' => 'Ambang Batas',
                'route' => 'esg.thresholds.index',
                'active' => 'esg.thresholds.*',
                'icon' => 'sliders',
            ],
            [
                'label' => 'CBAM Compliance',
                'route' => 'esg.compliance.index',
                'active' => 'esg.compliance.*',
                'icon' => 'shield',
            ],
            [
                'label' => 'Notifikasi',
                'route' => 'esg.notifications.index',
                'active' => 'esg.notifications.*',
                'icon' => 'bell',
            ],
        ],

        'auditor' => [
            [
                'label' => 'Dashboard',
                'route' => 'dashboard',
                'active' => 'dashboard',
                'icon' => 'dashboard',
            ],
            [
                'label' => 'Laporan',
                'route' => 'auditor.reports.index',
                'active' => 'auditor.reports.*',
                'icon' => 'file',
            ],
            [
                'label' => 'Tren Efisiensi',
                'route' => 'auditor.trends.index',
                'active' => 'auditor.trends.*',
                'icon' => 'chart',
            ],
            [
                'label' => 'Penelusuran Data',
                'route' => 'auditor.trace.index',
                'active' => 'auditor.trace.*',
                'icon' => 'search',
            ],
            [
                'label' => 'Audit Trail',
                'route' => 'auditor.activity-logs.index',
                'active' => 'auditor.activity-logs.*',
                'icon' => 'history',
            ],
        ],
    ];

    $roleMenus = $menus[$role] ?? [];

    $roleLabel = [
        'data_inputter' => 'Data Inputter',
        'esg_officer' => 'ESG Officer',
        'auditor' => 'Auditor',
    ][$role] ?? 'User';
@endphp

<aside x-data="{ mobileOpen: false }" class="relative z-50">
    <button
        type="button"
        @click="mobileOpen = true"
        class="fixed left-4 top-4 z-[60] rounded-lg bg-[#087f73] p-3 text-white shadow-lg lg:hidden"
        aria-label="Buka menu"
    >
        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
    </button>

    <div
        x-show="mobileOpen"
        x-transition.opacity
        @click="mobileOpen = false"
        class="fixed inset-0 z-40 bg-black/40 backdrop-blur-sm lg:hidden"
        style="display: none"
    ></div>

    <div
        :class="mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="sidebar-glass fixed inset-y-0 left-0 z-50 flex h-screen w-[240px] flex-col overflow-y-auto text-white transition-transform duration-300 lg:translate-x-0"
    >
        <div class="sidebar-header flex shrink-0 items-center gap-2 px-4 py-4">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-[#55dfc5] text-[#064e49] shadow-lg shadow-emerald-950/20">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18m0-18c-4 2-6 5-6 9 0 3 2 5 6 6m0-15c4 2 6 5 6 9 0 3-2 5-6 6"/>
                </svg>
            </div>

            <div class="min-w-0">
                <div class="text-xs font-bold tracking-wide">CBAM Tracker</div>
                <div class="mt-0.5 text-[9px] text-emerald-200">{{ $roleLabel }}</div>
            </div>

            <button
                type="button"
                @click="mobileOpen = false"
                class="ml-auto text-emerald-100 lg:hidden"
                aria-label="Tutup menu"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>

        <div class="px-3 pt-6">
            <p class="mb-3 px-2 text-[8px] font-bold uppercase tracking-[0.16em] text-emerald-200">
                Menu Utama
            </p>

            @foreach ($roleMenus as $item)
                @php
                    $hasRoute = !empty($item['route']) && Route::has($item['route']);
                    $isActive = !empty($item['active']) && request()->routeIs($item['active']);
                @endphp

                @if ($hasRoute)
                    <a
                        href="{{ route($item['route']) }}"
                        @click="mobileOpen = false"
                        class="sidebar-menu mb-2 flex min-h-[40px] items-center gap-3 rounded-xl px-3 py-2 text-[10px] font-semibold transition-all duration-300 {{ $isActive ? 'sidebar-menu-active' : 'sidebar-menu-idle' }}"
                    >
                @else
                    <div class="sidebar-menu sidebar-menu-idle mb-2 flex min-h-[40px] items-center gap-3 rounded-xl px-3 py-2 text-[10px] font-semibold">
                @endif

                    @if ($item['icon'] === 'dashboard')
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" stroke-width="2"/>
                            <rect x="14" y="3" width="7" height="7" rx="1.5" stroke-width="2"/>
                            <rect x="3" y="14" width="7" height="7" rx="1.5" stroke-width="2"/>
                            <rect x="14" y="14" width="7" height="7" rx="1.5" stroke-width="2"/>
                        </svg>
                    @elseif ($item['icon'] === 'plus')
                        <span class="flex h-4 w-4 shrink-0 items-center justify-center rounded bg-white/10 text-sm">+</span>
                    @elseif ($item['icon'] === 'leaf')
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 4c-9 0-15 4-15 11a5 5 0 0 0 5 5c7 0 11-7 10-16Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 20c3-5 6-8 11-11"/>
                        </svg>
                    @elseif ($item['icon'] === 'land')
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m3 18 6-12 6 12 6-12"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 18h18"/>
                        </svg>
                    @elseif ($item['icon'] === 'chart')
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 19V5m0 14h16M8 15l3-4 3 2 5-7"/>
                        </svg>
                    @elseif ($item['icon'] === 'target')
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9" stroke-width="2"/>
                            <circle cx="12" cy="12" r="4" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2" d="m12 12 7-7"/>
                        </svg>
                    @elseif ($item['icon'] === 'calculator')
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="5" y="2" width="14" height="20" rx="2" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2" d="M8 6h8M8 11h2m4 0h2m-8 4h2m4 0h2m-8 4h2m4 0h2"/>
                        </svg>
                    @elseif ($item['icon'] === 'calendar')
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2" d="M16 3v4M8 3v4M3 10h18"/>
                        </svg>
                    @elseif ($item['icon'] === 'file')
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/>
                            <path stroke-linecap="round" stroke-width="2" d="M14 2v6h6M8 13h8m-8 4h8"/>
                        </svg>
                    @elseif ($item['icon'] === 'sliders')
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                            <circle cx="9" cy="6" r="2" fill="#064e49" stroke-width="2"/>
                            <circle cx="15" cy="12" r="2" fill="#064e49" stroke-width="2"/>
                            <circle cx="7" cy="18" r="2" fill="#064e49" stroke-width="2"/>
                        </svg>
                    @elseif ($item['icon'] === 'shield')
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m9 12 2 2 4-4"/>
                        </svg>
                    @elseif ($item['icon'] === 'bell')
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9m-8 12a2 2 0 0 0 4 0"/>
                        </svg>
                    @elseif ($item['icon'] === 'search')
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="10.5" cy="10.5" r="6.5" stroke-width="2"/>
                            <path stroke-linecap="round" stroke-width="2" d="m16 16 5 5"/>
                        </svg>
                    @elseif ($item['icon'] === 'history')
                        <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12a9 9 0 1 0 3-6.7L3 8m0-5v5h5"/>
                            <path stroke-linecap="round" stroke-width="2" d="M12 7v5l3 2"/>
                        </svg>
                    @endif

                    <span class="leading-tight">{{ $item['label'] }}</span>

                @if ($hasRoute)
                    </a>
                @else
                    </div>
                @endif
            @endforeach
        </div>

        <div class="mt-6 px-3">
            <p class="mb-3 px-2 text-[8px] font-bold uppercase tracking-[0.16em] text-emerald-200">
                Akun
            </p>

            <a
                href="{{ route('profile.edit') }}"
                @click="mobileOpen = false"
                class="sidebar-menu sidebar-menu-idle mb-2 flex min-h-[40px] items-center gap-3 rounded-xl px-3 py-2 text-[10px] font-semibold transition-all duration-300"
            >
                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="8" r="4" stroke-width="2"/>
                    <path stroke-linecap="round" stroke-width="2" d="M4 21c0-4 3-7 8-7s8 3 8 7"/>
                </svg>
                Pengaturan Profil
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="sidebar-menu sidebar-menu-idle flex min-h-[40px] w-full items-center gap-3 rounded-xl px-3 py-2 text-left text-[10px] font-semibold transition-all duration-300"
                >
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 17l5-5-5-5m5 5H3m10-9h5a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-5"/>
                    </svg>
                    Keluar
                </button>
            </form>
        </div>

        <div class="mt-auto border-t border-white/10 bg-white/[0.025] px-4 py-4">
            <p class="truncate text-[10px] font-semibold text-white">
                {{ Auth::user()->name }}
            </p>
            <p class="mt-1 break-all text-[9px] text-emerald-200">
                {{ Auth::user()->email }}
            </p>
        </div>
    </div>
</aside>

<style>
    .sidebar-glass {
        position: fixed;
        background:
            radial-gradient(
                circle at 10% 5%,
                rgba(92, 226, 201, 0.20),
                transparent 38%
            ),
            radial-gradient(
                circle at 90% 80%,
                rgba(85, 223, 197, 0.09),
                transparent 35%
            ),
            linear-gradient(
                145deg,
                rgba(6, 78, 73, 0.96),
                rgba(3, 55, 53, 0.98)
            );
        border-right: 1px solid rgba(255, 255, 255, 0.16);
        backdrop-filter: blur(28px) saturate(160%);
        -webkit-backdrop-filter: blur(28px) saturate(160%);
        box-shadow:
            10px 0 40px rgba(0, 0, 0, 0.16),
            inset -1px 0 0 rgba(255, 255, 255, 0.06);
        isolation: isolate;
    }

    .sidebar-header {
        border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        background: rgba(255, 255, 255, 0.035);
        box-shadow: inset 0 -1px 0 rgba(255, 255, 255, 0.025);
    }

    .sidebar-menu {
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(255, 255, 255, 0.10);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        isolation: isolate;
    }

    .sidebar-menu::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        background: linear-gradient(
            115deg,
            transparent 15%,
            rgba(255, 255, 255, 0.16) 45%,
            transparent 75%
        );
        opacity: 0;
        transform: translateX(-100%);
        transition: opacity 0.4s ease, transform 0.6s ease;
        pointer-events: none;
    }

    .sidebar-menu:hover::before {
        opacity: 1;
        transform: translateX(100%);
    }

    .sidebar-menu-idle {
        color: rgba(236, 253, 248, 0.95);
        background: rgba(255, 255, 255, 0.055);
        border-color: rgba(255, 255, 255, 0.10);
        box-shadow:
            inset 0 1px 0 rgba(255, 255, 255, 0.045),
            0 2px 8px rgba(0, 0, 0, 0.04);
    }

    .sidebar-menu-idle:hover {
        color: #ffffff;
        background: rgba(255, 255, 255, 0.14);
        border-color: rgba(255, 255, 255, 0.24);
        transform: translateX(3px);
        box-shadow:
            0 5px 18px rgba(0, 0, 0, 0.10),
            inset 0 1px 0 rgba(255, 255, 255, 0.12);
    }

    .sidebar-menu-active {
        color: #064e49;
        background: linear-gradient(
            135deg,
            rgba(116, 255, 225, 0.98),
            rgba(85, 223, 197, 0.86)
        );
        border-color: rgba(255, 255, 255, 0.55);
        box-shadow:
            0 5px 20px rgba(85, 223, 197, 0.22),
            inset 0 1px 0 rgba(255, 255, 255, 0.78),
            inset 0 -1px 0 rgba(0, 100, 85, 0.10);
    }

    .sidebar-menu-active:hover {
        box-shadow:
            0 7px 24px rgba(85, 223, 197, 0.30),
            inset 0 1px 0 rgba(255, 255, 255, 0.85);
    }

    .sidebar-glass::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar-glass::-webkit-scrollbar-track {
        background: transparent;
    }

    .sidebar-glass::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.20);
        border-radius: 20px;
    }

    @media (prefers-reduced-motion: reduce) {
        .sidebar-menu,
        .sidebar-menu::before {
            transition: none;
        }
    }
</style>
