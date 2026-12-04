@props(['profile' => null])

@php
    $isHome = request()->routeIs('home');
    $isServices = request()->routeIs('services.*');
    $isOutlets = request()->routeIs('outlets.*');
@endphp

<header id="main-navbar" class="fixed top-0 left-0 right-0 z-[45] w-full">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative flex items-center justify-between h-20">
            <!-- Brand Logo -->
            <a href="{{ $isHome ? '#beranda' : route('home') }}" class="flex items-center gap-3 rounded-lg" title="NW Express Laundry">
                <x-logo theme="light" height="h-10" />
            </a>

            <!-- Desktop Navigation Links (Centered) -->
            <nav class="hidden md:flex md:absolute md:left-1/2 md:-translate-x-1/2 items-center gap-7 text-sm font-semibold" aria-label="Navigasi Utama">
                <a href="{{ $isHome ? '#beranda' : route('home') }}"
                   aria-current="{{ $isHome ? 'page' : 'false' }}"
                   class="py-2 transition-colors {{ $isHome ? 'text-[#0B1F3A]' : 'text-slate-600 hover:text-[#0B1F3A]' }}">
                    Beranda
                </a>
                <a href="{{ $isHome ? '#layanan' : route('services.index') }}"
                   aria-current="{{ $isServices ? 'page' : 'false' }}"
                   class="py-2 transition-colors {{ $isServices ? 'text-[#0B1F3A]' : 'text-slate-600 hover:text-[#0B1F3A]' }}">
                    Layanan
                </a>
                <a href="{{ $isHome ? '#harga' : route('home') . '#harga' }}"
                   class="py-2 text-slate-600 hover:text-[#0B1F3A] transition-colors">
                    Harga
                </a>
                <a href="{{ $isHome ? '#outlet' : route('outlets.index') }}"
                   aria-current="{{ $isOutlets ? 'page' : 'false' }}"
                   class="py-2 transition-colors {{ $isOutlets ? 'text-[#0B1F3A]' : 'text-slate-600 hover:text-[#0B1F3A]' }}">
                    Outlet
                </a>
            </nav>

            <!-- Right Action (Desktop CTA + Mobile Menu Button) -->
            <div class="flex items-center gap-2">
                <button type="button"
                        onclick="openOrderModal()"
                        class="hidden md:inline-flex items-center justify-center px-4 min-h-[42px] rounded-xl bg-[#0B1F3A] hover:bg-[#132E54] text-white text-xs sm:text-sm font-semibold transition-colors">
                    Pesan Sekarang
                </button>

                <button type="button"
                        id="mobileMenuBtn"
                        onclick="toggleMobileMenu()"
                        aria-expanded="false"
                        aria-controls="mobileDrawer"
                        class="md:hidden inline-flex items-center gap-2 px-3 min-h-[44px] rounded-xl border border-slate-200 text-slate-800 hover:bg-slate-50 text-sm font-medium transition-colors">
                    <svg id="hamburgerIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="closeIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <span>Menu</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Navigation -->
    <div id="mobileDrawer" class="hidden md:hidden bg-white border-t border-slate-200 px-4 py-4 space-y-3">
        <nav class="flex flex-col space-y-1" aria-label="Navigasi Mobile">
            <a href="{{ $isHome ? '#beranda' : route('home') }}" onclick="closeMobileMenu()" class="flex items-center px-3 min-h-[44px] rounded-xl text-sm font-semibold text-[#0B1F3A] hover:bg-slate-50">
                Beranda
            </a>
            <a href="{{ $isHome ? '#layanan' : route('services.index') }}" onclick="closeMobileMenu()" class="flex items-center px-3 min-h-[44px] rounded-xl text-sm font-semibold text-[#0B1F3A] hover:bg-slate-50">
                Layanan
            </a>
            <a href="{{ $isHome ? '#harga' : route('home') . '#harga' }}" onclick="closeMobileMenu()" class="flex items-center px-3 min-h-[44px] rounded-xl text-sm font-semibold text-[#0B1F3A] hover:bg-slate-50">
                Harga
            </a>
            <a href="{{ $isHome ? '#outlet' : route('outlets.index') }}" onclick="closeMobileMenu()" class="flex items-center px-3 min-h-[44px] rounded-xl text-sm font-semibold text-[#0B1F3A] hover:bg-slate-50">
                Outlet
            </a>
        </nav>

        <div class="pt-2 border-t border-slate-200">
            <button type="button"
                    onclick="closeMobileMenu(); openOrderModal();"
                    class="w-full min-h-[44px] rounded-xl bg-[#0B1F3A] hover:bg-[#132E54] text-white text-sm font-semibold transition-colors">
                Pesan Antar Jemput
            </button>
        </div>
    </div>
</header>

<script>
    (function () {
        const navbar = document.getElementById('main-navbar');
        if (!navbar) return;

        function updateNavbarOnScroll() {
            if (window.scrollY > 10) {
                navbar.classList.add('is-scrolled');
            } else {
                navbar.classList.remove('is-scrolled');
            }
        }

        window.addEventListener('scroll', updateNavbarOnScroll, { passive: true });
        updateNavbarOnScroll();
    })();

    function toggleMobileMenu() {
        const drawer = document.getElementById('mobileDrawer');
        const btn = document.getElementById('mobileMenuBtn');
        const hamburger = document.getElementById('hamburgerIcon');
        const closeIcon = document.getElementById('closeIcon');
        if (!drawer) return;
        const willOpen = drawer.classList.contains('hidden');
        drawer.classList.toggle('hidden', !willOpen);
        if (hamburger) hamburger.classList.toggle('hidden', willOpen);
        if (closeIcon) closeIcon.classList.toggle('hidden', !willOpen);
        if (btn) btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
    }

    function closeMobileMenu() {
        const drawer = document.getElementById('mobileDrawer');
        const btn = document.getElementById('mobileMenuBtn');
        const hamburger = document.getElementById('hamburgerIcon');
        const closeIcon = document.getElementById('closeIcon');
        if (drawer) drawer.classList.add('hidden');
        if (hamburger) hamburger.classList.remove('hidden');
        if (closeIcon) closeIcon.classList.add('hidden');
        if (btn) btn.setAttribute('aria-expanded', 'false');
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeMobileMenu();
        }
    });
</script>
