@props(['profile' => null])

@php
    $brandName = $profile?->brand_name ?? 'NW Express Laundry';
    $logoUrl = $profile?->logo_url;
@endphp

<header id="main-navbar" class="fixed top-0 left-0 right-0 z-40 transition-all duration-300 bg-white/95 backdrop-blur-md border-b border-slate-200/80 shadow-2xs">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}#beranda" class="flex items-center gap-3 group focus:outline-hidden" title="NW Express Laundry">
                <x-logo theme="light" height="h-10" />
            </a>

            <!-- Desktop Navigation Links (All anchor links to sections) -->
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-[#0B1F3A]">
                <a href="#beranda" class="transition-colors hover:text-[#0284C7] py-2 relative text-[#0B1F3A]" data-lang-id="Beranda" data-lang-en="Home">
                    Beranda
                </a>
                <a href="#layanan" class="transition-colors hover:text-[#0284C7] py-2 text-slate-600" data-lang-id="Layanan" data-lang-en="Services">
                    Layanan
                </a>
                <a href="#harga" class="transition-colors hover:text-[#0284C7] py-2 text-slate-600" data-lang-id="Harga" data-lang-en="Pricing">
                    Harga
                </a>
                <a href="#outlet" class="transition-colors hover:text-[#0284C7] py-2 text-slate-600" data-lang-id="Outlet" data-lang-en="Outlets">
                    Outlet
                </a>
            </nav>

            <!-- Actions (Language Toggle Only, NO admin link) -->
            <div class="hidden lg:flex items-center gap-4">
                <button type="button" id="langToggleBtn" onclick="toggleLanguage()" class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-full border border-slate-300 text-xs font-semibold text-slate-600 hover:text-[#0B1F3A] hover:bg-slate-100 transition-colors" title="Ubah Bahasa / Switch Language">
                    <span id="currentLangBadge" class="bg-[#0B1F3A] text-white px-1.5 py-0.5 rounded text-[10px]">ID</span>
                    <span class="text-slate-400">/</span>
                    <span class="text-[10px] text-slate-500">EN</span>
                </button>
            </div>

            <!-- Mobile Hamburger Button -->
            <div class="flex items-center gap-2 lg:hidden">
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
    <div id="mobileDrawer" class="hidden lg:hidden bg-white/98 backdrop-blur-xl border-b border-slate-200 px-5 pt-3 pb-6 space-y-4 shadow-xl transition-all">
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

        <div class="pt-3 border-t border-slate-200 flex items-center justify-between">
            <span class="text-xs text-slate-500 font-medium">Bahasa / Language:</span>
            <button type="button" onclick="toggleLanguage()" class="flex items-center gap-1.5 px-3 py-1 rounded-full border border-slate-200 text-xs font-semibold text-slate-700">
                <span id="mobileLangBadge" class="font-bold text-[#0B1F3A]">ID (Indonesia)</span>
            </button>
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

    let currentAppLang = 'ID';
    function toggleLanguage() {
        currentAppLang = currentAppLang === 'ID' ? 'EN' : 'ID';
        const badge = document.getElementById('currentLangBadge');
        const mobileBadge = document.getElementById('mobileLangBadge');
        if (badge) badge.innerText = currentAppLang;
        if (mobileBadge) mobileBadge.innerText = currentAppLang === 'ID' ? 'ID (Indonesia)' : 'EN (English)';

        document.querySelectorAll('[data-lang-id]').forEach(el => {
            if (currentAppLang === 'EN' && el.getAttribute('data-lang-en')) {
                el.innerText = el.getAttribute('data-lang-en');
            } else if (currentAppLang === 'ID' && el.getAttribute('data-lang-id')) {
                el.innerText = el.getAttribute('data-lang-id');
            }
        });
    }
</script>
