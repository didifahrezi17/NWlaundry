@props(['profile' => null])

@php
    $brandName = $profile?->brand_name ?? 'NW Express Laundry';
    $logoUrl = $profile?->logo_url;
@endphp

<header id="main-navbar" class="fixed top-0 left-0 right-0 z-40 transition-all duration-300 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-2xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative flex items-center justify-between h-20">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}#beranda" class="flex items-center gap-3 group focus:outline-hidden" title="NW Express Laundry">
                <x-logo theme="light" height="h-10" />
            </a>

            <!-- Desktop Navigation Links (Centered) -->
            <nav class="hidden md:flex md:absolute md:left-1/2 md:-translate-x-1/2 items-center gap-8 text-sm font-semibold text-[#0B1F3A]">
                <a href="#beranda" class="transition-colors hover:text-[#0284C7] py-2 relative text-[#0B1F3A]">
                    Beranda
                </a>
                <a href="#layanan" class="transition-colors hover:text-[#0284C7] py-2 text-slate-600">
                    Layanan
                </a>
                <a href="#harga" class="transition-colors hover:text-[#0284C7] py-2 text-slate-600">
                    Harga
                </a>
                <a href="#outlet" class="transition-colors hover:text-[#0284C7] py-2 text-slate-600">
                    Outlet
                </a>
            </nav>

            <!-- Mobile Hamburger Button -->
            <div class="flex items-center gap-2 md:hidden">
                <button type="button" id="mobileMenuBtn" onclick="toggleMobileMenu()" class="p-2.5 rounded-xl text-slate-700 hover:text-slate-900 hover:bg-slate-100 focus:outline-hidden transition-colors" aria-label="Menu">
                    <svg id="hamburgerIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="closeIcon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Drawer Navigation -->
    <div id="mobileDrawer" class="hidden md:hidden bg-white/98 backdrop-blur-xl border-b border-slate-200 px-5 pt-3 pb-6 space-y-4 shadow-xl transition-all">
        <div class="flex flex-col space-y-2">
            <a href="#beranda" onclick="closeMobileMenu()" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-[#0B1F3A] hover:bg-slate-100">
                Beranda
            </a>
            <a href="#layanan" onclick="closeMobileMenu()" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-[#0B1F3A] hover:bg-slate-100">
                Layanan
            </a>
            <a href="#harga" onclick="closeMobileMenu()" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-[#0B1F3A] hover:bg-slate-100">
                Harga
            </a>
            <a href="#outlet" onclick="closeMobileMenu()" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-[#0B1F3A] hover:bg-slate-100">
                Outlet
            </a>
        </div>
    </div>
</header>

<script>
    // === Scroll behavior: add solid white bg when user scrolls down ===
    (function () {
        const navbar = document.getElementById('main-navbar');
        function updateNavbar() {
            if (window.scrollY > 15) {
                navbar.classList.add('bg-white/95', 'backdrop-blur-md', 'border-b', 'border-slate-200/80', 'shadow-xs');
                navbar.classList.remove('bg-transparent', 'border-transparent');
            } else {
                navbar.classList.remove('bg-white/95', 'backdrop-blur-md', 'border-b', 'border-slate-200/80', 'shadow-xs');
                navbar.classList.add('bg-transparent', 'border-transparent');
            }
        }
        window.addEventListener('scroll', updateNavbar, { passive: true });
        updateNavbar();
    })();

    function toggleMobileMenu() {
        const drawer = document.getElementById('mobileDrawer');
        const hamburger = document.getElementById('hamburgerIcon');
        const closeIcon = document.getElementById('closeIcon');
        if (drawer.classList.contains('hidden')) {
            drawer.classList.remove('hidden');
            hamburger.classList.add('hidden');
            closeIcon.classList.remove('hidden');
        } else {
            drawer.classList.add('hidden');
            hamburger.classList.remove('hidden');
            closeIcon.classList.add('hidden');
        }
    }

    function closeMobileMenu() {
        const drawer = document.getElementById('mobileDrawer');
        const hamburger = document.getElementById('hamburgerIcon');
        const closeIcon = document.getElementById('closeIcon');
        if (drawer) drawer.classList.add('hidden');
        if (hamburger) hamburger.classList.remove('hidden');
        if (closeIcon) closeIcon.classList.add('hidden');
    }
</script>
