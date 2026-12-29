<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-slate-50">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="Cache-Control" content="no-store, no-cache, must-revalidate, max-age=0">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">

    <title>@yield('title', 'Admin Dashboard - NW Express Laundry')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Leaflet.js CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="h-full flex overflow-hidden font-sans text-slate-800 bg-[#F8FAFC]">

    @php
        $adminUser = Auth::guard('admin')->user();
        $isOutletAdmin = $adminUser?->isOutletAdmin();
        $ordersCountQuery = \App\Models\Order::where('status', 'Menunggu Konfirmasi');
        if ($isOutletAdmin) {
            $ordersCountQuery->where('outlet_id', $adminUser->outlet_id);
        }
        $newOrdersCount = $ordersCountQuery->count();
        $profile = \App\Models\BusinessProfile::first();
    @endphp

    <!-- Mobile Sidebar Backdrop -->
    <div id="sidebarBackdrop" onclick="toggleSidebar()" class="fixed inset-0 z-40 bg-black/60 lg:hidden hidden transition-opacity"></div>

    <!-- Deep Navy Sidebar (#0B1F3A) -->
    <aside id="adminSidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-[#0B1F3A] text-slate-300 flex flex-col justify-between transition-transform duration-300 ease-in-out -translate-x-full lg:translate-x-0 lg:static lg:inset-auto">
        <div>
            <!-- Sidebar Header -->
            <div class="h-20 flex items-center justify-between px-6 border-b border-slate-800/80">
                <a href="{{ $isOutletAdmin ? route('admin.orders.index') : route('admin.dashboard') }}" class="flex items-center">
                    <x-logo theme="dark" height="h-10" />
                </a>
                <button type="button" onclick="toggleSidebar()" class="lg:hidden p-1.5 text-slate-400 hover:text-white rounded-lg hover:bg-slate-800">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="p-4 space-y-1.5 text-sm font-medium">
                @if(!$isOutletAdmin)
                <!-- 1. Dashboard -->
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.dashboard') ? 'bg-[#EAB308] text-[#0B1F3A] font-black shadow-xs' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                    <span>Dashboard</span>
                </a>
                @endif

                <!-- 2. Pesanan -->
                <a href="{{ route('admin.orders.index') }}" class="flex items-center justify-between px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.orders.*') ? 'bg-[#EAB308] text-[#0B1F3A] font-black shadow-xs' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                        </svg>
                        <span>Pesanan</span>
                    </div>
                    @if ($newOrdersCount > 0)
                        <span class="px-2 py-0.5 text-xs font-bold rounded-full {{ request()->routeIs('admin.orders.*') ? 'bg-[#0B1F3A] text-white' : 'bg-[#EAB308] text-[#0B1F3A]' }}">
                            {{ $newOrdersCount }}
                        </span>
                    @endif
                </a>

                @if(!$isOutletAdmin)
                <!-- 3. Layanan & Harga -->
                <a href="{{ route('admin.services.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.services.*') ? 'bg-[#EAB308] text-[#0B1F3A] font-black shadow-xs' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                    </svg>
                    <span>Layanan & Harga</span>
                </a>

                <!-- 4. Cabang Outlet -->
                <a href="{{ route('admin.outlets.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.outlets.*') ? 'bg-[#EAB308] text-[#0B1F3A] font-black shadow-xs' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>Cabang Outlet</span>
                </a>

                <!-- 5. Promo NW Express -->
                <a href="{{ route('admin.promos.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.promos.*') ? 'bg-[#EAB308] text-[#0B1F3A] font-black shadow-xs' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                    </svg>
                    <span>Promo NW Express</span>
                </a>

                <!-- 6. Profil Usaha -->
                <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.profile.*') ? 'bg-[#EAB308] text-[#0B1F3A] font-black shadow-xs' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Profil Usaha</span>
                </a>

                <!-- 7. Pengaturan Akun -->
                <a href="{{ route('admin.account.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all duration-200 {{ request()->routeIs('admin.account.*') ? 'bg-[#EAB308] text-[#0B1F3A] font-black shadow-xs' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>Akun Admin</span>
                </a>
                @endif
            </nav>
        </div>

        <!-- Sidebar Footer & Admin User -->
        <div class="p-4 border-t border-slate-800 space-y-3">
            <div class="flex items-center gap-3 px-3 py-2 bg-slate-900/60 rounded-xl">
                <div class="w-9 h-9 rounded-full bg-[#EAB308] text-[#0B1F3A] flex items-center justify-center font-black text-sm shrink-0">
                    {{ strtoupper(substr($adminUser?->name ?? 'A', 0, 1)) }}
                </div>
                <div class="truncate">
                    <p class="text-xs font-bold text-white truncate">{{ $adminUser?->name ?? 'Admin NW Express' }}</p>
                    @if($isOutletAdmin && $adminUser->outlet)
                        <p class="text-[10px] text-[#EAB308] font-bold truncate">{{ $adminUser->outlet->name }}</p>
                    @else
                        <p class="text-[11px] text-slate-400 font-mono">@<span>{{ $adminUser?->username ?? 'admin' }}</span></p>
                    @endif
                </div>
            </div>

            <!-- View Public Site Link -->
            <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 w-full py-2 px-3 rounded-xl text-xs font-semibold text-slate-300 hover:text-white hover:bg-slate-800 transition-colors">
                <svg class="w-4 h-4 text-[#0284C7]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <span>Lihat Website Pelanggan</span>
            </a>

            <!-- Logout Form -->
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="flex items-center justify-center gap-2 w-full py-2.5 px-3 rounded-xl text-xs font-bold bg-rose-950/30 text-rose-300 hover:bg-rose-600 hover:text-white border border-rose-800/40 transition-all shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                    <span>Keluar (Logout)</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
        <!-- Top App Bar -->
        <header class="h-20 bg-white border-b border-slate-200 flex items-center justify-between px-6 lg:px-8 shrink-0">
            <div class="flex items-center gap-4">
                <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 text-slate-600 hover:text-slate-900 rounded-xl hover:bg-slate-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <h1 class="text-xl font-black text-[#0B1F3A] tracking-tight">
                    @yield('header_title', 'Dashboard')
                </h1>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden sm:flex items-center gap-2 text-xs text-slate-500 font-medium">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#16A34A] animate-pulse"></span>
                    <span>Sistem Aktif &bull; Pekanbaru</span>
                </div>

                <!-- Top Header Logout Button -->
                <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-rose-50 text-slate-700 hover:text-rose-600 font-bold text-xs border border-slate-200 transition-colors shadow-2xs" title="Keluar dari Panel Admin">
                        <svg class="w-4 h-4 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        <span class="hidden sm:inline">Logout</span>
                    </button>
                </form>
            </div>
        </header>

        <!-- Main Body Area -->
        <main class="flex-1 overflow-y-auto p-6 lg:p-8 bg-[#F8FAFC]">
            <!-- Toast Flash Messages -->
            @if (session('success'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-[#16A34A] text-xs font-bold flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-[#16A34A]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 hover:text-emerald-900">✕</button>
                </div>
            @endif

            @if (session('wa_action'))
                @php($waAction = session('wa_action'))
                <div class="mb-6 p-4 rounded-2xl bg-emerald-600 text-white text-xs shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="space-y-0.5">
                        <div class="font-extrabold text-sm">{{ $waAction['title'] ?? 'Pesan WhatsApp Siap Dikirim' }}</div>
                        <p class="text-emerald-100 leading-relaxed">{{ $waAction['description'] ?? 'Klik tombol di samping jika tab WhatsApp tidak terbuka otomatis.' }}</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ $waAction['url'] }}" target="_blank" rel="noopener" class="px-4 py-2.5 rounded-xl bg-white text-emerald-700 hover:bg-emerald-50 font-extrabold text-xs transition-colors inline-flex items-center gap-1.5">
                            <span>{{ $waAction['button'] ?? 'Buka WhatsApp Pelanggan' }}</span>
                        </a>
                        <button type="button" onclick="this.closest('.mb-6').remove()" class="p-2 rounded-lg text-emerald-100 hover:bg-white/10">✕</button>
                    </div>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        window.open(@json($waAction['url']), '_blank', 'noopener');
                    });
                </script>
            @endif

            @if (session('error'))
                <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs font-bold flex items-center justify-between shadow-2xs">
                    <div class="flex items-center gap-2">
                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                        <span>{{ session('error') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-red-700 hover:text-red-900">✕</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1 shadow-2xs">
                    <div class="font-bold">Terjadi kesalahan input:</div>
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Toggle Mobile Sidebar & Direct WA Submit Helper -->
    <script>
        async function submitFormAndOpenWa(form, extraFields = {}) {
            if (typeof form.reportValidity === 'function' && !form.reportValidity()) {
                return;
            }

            // Buka tab langsung dalam event klik agar tidak diblokir popup blocker browser
            const waTab = window.open('about:blank', '_blank');

            try {
                const formData = new FormData(form);
                Object.entries(extraFields).forEach(function ([key, value]) {
                    formData.set(key, value);
                });

                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const data = await response.json();

                if (response.ok && data.success) {
                    if (data.wa_url) {
                        if (waTab && !waTab.closed) {
                            waTab.location.href = data.wa_url;
                        } else {
                            window.open(data.wa_url, '_blank', 'noopener');
                        }
                    } else if (waTab && !waTab.closed) {
                        waTab.close();
                    }
                    window.location.reload();
                    return;
                }

                if (waTab && !waTab.closed) {
                    waTab.close();
                }
                alert(data.message || 'Gagal menyimpan data. Periksa kembali isian Anda.');
            } catch (err) {
                if (waTab && !waTab.closed) {
                    waTab.close();
                }
                form.submit();
            }
        }

        function toggleSidebar() {
            const sidebar = document.getElementById('adminSidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        window.addEventListener('pageshow', function (event) {
            const navEntries = window.performance && window.performance.getEntriesByType
                ? window.performance.getEntriesByType('navigation')
                : [];
            const isBackForward = event.persisted || (navEntries.length > 0 && navEntries[0].type === 'back_forward');
            if (isBackForward) {
                document.documentElement.style.visibility = 'hidden';
                window.location.reload();
            }
        });
    </script>

    @stack('scripts')
</body>
</html>
