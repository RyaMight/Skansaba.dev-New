@php
    $isBerandaActive = request()->routeIs('beranda') || request()->is('/');

    $isStrukturActive = request()->routeIs('struktur-organisasi.*') || request()->is('struktur-organisasi*');
    $isFasilitasActive = request()->routeIs('fasilitas.*') || request()->is('fasilitas*');
    $isProfilActive = $isStrukturActive || $isFasilitasActive || request()->routeIs('profil.*') || request()->is('profil*');

    $isPrestasiActive = request()->routeIs('prestasi.*') || request()->is('prestasi*');
    $isKaryaActive = (request()->routeIs('karya.*') || request()->is('karya*')) && request()->query('tab') !== 'profil';
    $isProfilSiswaActive = (request()->routeIs('karya.*') || request()->is('karya*')) && request()->query('tab') === 'profil';
    $isAlumniActive = request()->routeIs('alumni.*') || request()->is('alumni*');
    $isSiswaActive = $isPrestasiActive || $isKaryaActive || $isProfilSiswaActive || $isAlumniActive;

    $isUnitProduksiActive = request()->routeIs('unit-produksi*') || request()->is('unit-produksi*');

    $isBeritaActive = request()->routeIs('berita.*') || request()->is('berita*');
    $isDokumenActive = request()->routeIs('dokumen.*') || request()->is('dokumen*');
    $isGalleryActive = request()->routeIs('gallery.*') || request()->is('gallery*');
    $isInformasiActive = $isBeritaActive || $isDokumenActive || $isGalleryActive;
@endphp
<header class="sticky top-0 z-50 pt-4 px-4 sm:px-6 notranslate">
    <nav class="max-w-6xl mx-auto bg-white dark:bg-gray-900 dark:border-gray-800 rounded-2xl shadow-[0_2px_16px_rgba(15,23,42,0.08)] border border-gray-100 dark:border-gray-800">
        <div class="flex items-center justify-between h-16 px-5 sm:px-7">
            {{-- Logo & Brand --}}
            <a href="/" class="flex min-w-0 items-center gap-2.5">
                @if($globalSettings->logo_primary_url)
                    <img src="{{ $globalSettings->logo_primary_url }}" alt="{{ $globalSettings->site_name }}" class="h-9 w-auto shrink-0">
                @else
                    <svg class="w-8 h-8 shrink-0" style="color: {{ $globalSettings->primary_color_style }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25-9 5.25m18 0l-9 5.25m9-5.25v9l-9 5.25m-9-14.25l9 5.25m-9-5.25v9l9 5.25" />
                    </svg>
                @endif
                <span class="type-card-title uppercase truncate" style="color: {{ $globalSettings->primary_color_style }}">{{ $globalSettings->site_name ?? 'Skansaba.dev' }}</span>
            </a>

            {{-- Desktop Menu --}}
            <div class="hidden lg:flex items-center gap-3 xl:gap-6">
                <a href="/" @class([
                    'link-underline type-nav transition hover-primary nav-link',
                    'nav-link-active font-semibold' => $isBerandaActive,
                    'font-semibold text-gray-500 dark:text-gray-400' => !$isBerandaActive,
                ]) @if($isBerandaActive) aria-current="page" @endif>{{ __('Beranda') }}</a>

                {{-- Profil Dropdown --}}
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open" @class([
                        'link-underline flex items-center gap-1.5 type-nav transition hover-primary cursor-pointer nav-link',
                        'nav-link-active font-semibold' => $isProfilActive,
                        'font-semibold text-gray-500 dark:text-gray-400' => !$isProfilActive,
                    ])>
                        {{ __('Profil') }}
                        <svg class="chevron-swap w-3.5 h-3.5" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-cloak x-show="open" x-transition:enter="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]" x-transition:enter-start="opacity-0 -translate-y-1 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition duration-150 ease-[cubic-bezier(0.25,0.46,0.45,0.94)]" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 -translate-y-1 scale-95" class="nav-dropdown absolute top-full mt-3 w-48 origin-top bg-white dark:bg-gray-900 rounded-xl shadow-lg border border-gray-100 dark:border-gray-800 py-2">
                        <a href="/struktur-organisasi" @class([
                            'nav-dd-item morph-fill block px-4 py-2 type-nav hover-primary',
                            'font-semibold text-gray-900 dark:text-gray-100 nav-item-active' => $isStrukturActive,
                            'text-gray-600 dark:text-gray-300' => !$isStrukturActive,
                        ])>{{ __('Struktur Organisasi') }}</a>
                        <a href="/fasilitas" @class([
                            'nav-dd-item morph-fill block px-4 py-2 type-nav hover-primary',
                            'font-semibold text-gray-900 dark:text-gray-100 nav-item-active' => $isFasilitasActive,
                            'text-gray-600 dark:text-gray-300' => !$isFasilitasActive,
                        ])>{{ __('Fasilitas') }}</a>
                    </div>
                </div>

                {{-- Siswa Dropdown --}}
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open" @class([
                        'link-underline flex items-center gap-1.5 type-nav transition hover-primary cursor-pointer nav-link',
                        'nav-link-active font-semibold' => $isSiswaActive,
                        'font-semibold text-gray-500 dark:text-gray-400' => !$isSiswaActive,
                    ])>
                        {{ __('Siswa') }}
                        <svg class="chevron-swap w-3.5 h-3.5" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-cloak x-show="open" x-transition:enter="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]" x-transition:enter-start="opacity-0 -translate-y-1 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition duration-150 ease-[cubic-bezier(0.25,0.46,0.45,0.94)]" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 -translate-y-1 scale-95" class="nav-dropdown absolute top-full mt-3 w-48 origin-top bg-white dark:bg-gray-900 rounded-xl shadow-lg border border-gray-100 dark:border-gray-800 py-2">
                        <a href="/prestasi" @class([
                            'nav-dd-item morph-fill block px-4 py-2 type-nav hover-primary',
                            'font-semibold text-gray-900 dark:text-gray-100 nav-item-active' => $isPrestasiActive,
                            'text-gray-600 dark:text-gray-300' => !$isPrestasiActive,
                        ])>{{ __('Prestasi') }}</a>
                        <a href="/karya" @class([
                            'nav-dd-item morph-fill block px-4 py-2 type-nav hover-primary',
                            'font-semibold text-gray-900 dark:text-gray-100 nav-item-active' => $isKaryaActive,
                            'text-gray-600 dark:text-gray-300' => !$isKaryaActive,
                        ])>{{ __('Karya Siswa') }}</a>
                        <a href="/karya?tab=profil" @class([
                            'nav-dd-item morph-fill block px-4 py-2 type-nav hover-primary',
                            'font-semibold text-gray-900 dark:text-gray-100 nav-item-active' => $isProfilSiswaActive,
                            'text-gray-600 dark:text-gray-300' => !$isProfilSiswaActive,
                        ])>{{ __('Profil Siswa') }}</a>
                        <a href="/alumni" @class([
                            'nav-dd-item morph-fill block px-4 py-2 type-nav hover-primary',
                            'font-semibold text-gray-900 dark:text-gray-100 nav-item-active' => $isAlumniActive,
                            'text-gray-600 dark:text-gray-300' => !$isAlumniActive,
                        ])>{{ __('Alumni') }}</a>
                    </div>
                </div>

                <a href="/unit-produksi" @class([
                    'link-underline type-nav transition hover-primary nav-link',
                    'nav-link-active font-semibold' => $isUnitProduksiActive,
                    'font-semibold text-gray-500 dark:text-gray-400' => !$isUnitProduksiActive,
                ]) @if($isUnitProduksiActive) aria-current="page" @endif>{{ __('Unit Produksi') }}</a>

                {{-- Informasi Dropdown --}}
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open" @class([
                        'link-underline flex items-center gap-1.5 type-nav transition hover-primary cursor-pointer nav-link',
                        'nav-link-active font-semibold' => $isInformasiActive,
                        'font-semibold text-gray-500 dark:text-gray-400' => !$isInformasiActive,
                    ])>
                        {{ __('Informasi') }}
                        <svg class="chevron-swap w-3.5 h-3.5" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-cloak x-show="open" x-transition:enter="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]" x-transition:enter-start="opacity-0 -translate-y-1 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition duration-150 ease-[cubic-bezier(0.25,0.46,0.45,0.94)]" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 -translate-y-1 scale-95" class="nav-dropdown absolute top-full mt-3 w-48 origin-top bg-white dark:bg-gray-900 rounded-xl shadow-lg border border-gray-100 dark:border-gray-800 py-2">
                        <a href="/berita" @class([
                            'nav-dd-item morph-fill block px-4 py-2 type-nav hover-primary',
                            'font-semibold text-gray-900 dark:text-gray-100 nav-item-active' => $isBeritaActive,
                            'text-gray-600 dark:text-gray-300' => !$isBeritaActive,
                        ])>{{ __('Berita') }}</a>
                        <a href="/dokumen" @class([
                            'nav-dd-item morph-fill block px-4 py-2 type-nav hover-primary',
                            'font-semibold text-gray-900 dark:text-gray-100 nav-item-active' => $isDokumenActive,
                            'text-gray-600 dark:text-gray-300' => !$isDokumenActive,
                        ])>{{ __('Dokumen') }}</a>
                        <a href="/gallery" @class([
                            'nav-dd-item morph-fill block px-4 py-2 type-nav hover-primary',
                            'font-semibold text-gray-900 dark:text-gray-100 nav-item-active' => $isGalleryActive,
                            'text-gray-600 dark:text-gray-300' => !$isGalleryActive,
                        ])>{{ __('Gallery') }}</a>
                    </div>
                </div>
            </div>

            {{-- Blok kanan: Language Switcher + Theme Toggle + Akun --}}
            <div class="hidden lg:flex items-center gap-3">
                <x-language-switcher />
                <div class="mr-[20px]">
                    <x-theme-toggle />
                </div>

                @guest
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-gray-400 dark:text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <a href="/login" class="link-underline font-semibold text-gray-700 dark:text-gray-200 hover-primary transition">{{ __('Masuk') }}</a>
                    </div>
                @else
                    <div x-data="{ open: false }" @click.away="open = false" class="relative">
                        {{-- Avatar (foto profil) --}}
                        <button @click="open = !open" class="flex items-center gap-2 group cursor-pointer" title="{{ __('Akun Saya') }}">
                            @if(auth()->user()->photo_url)
                                <img 
                                    src="{{ auth()->user()->photo_url }}" 
                                    alt="{{ auth()->user()->name }}" 
                                    class="w-9 h-9 {{ auth()->user()->photoFrameClass('rounded-lg') }} object-cover border-2 border-gray-200 dark:border-gray-700 group-hover:border-[var(--primary-color)] transition"
                                >
                            @else
                                <div class="w-9 h-9 {{ auth()->user()->photoFrameClass('rounded-lg') }} flex items-center justify-center text-white text-sm font-semibold border-2 border-gray-200 dark:border-gray-700 group-hover:border-[var(--primary-color)] transition" style="background-color: {{ $globalSettings->primary_color_style }}">
                                    {{ auth()->user()->initials() }}
                                </div>
                            @endif
                            <svg class="chevron-swap w-4 h-4 text-gray-400 dark:text-gray-400" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        {{-- Dropdown Akun --}}
                        <div x-cloak x-show="open" x-transition:enter="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]" x-transition:enter-start="opacity-0 -translate-y-1 scale-95" x-transition:enter-end="opacity-100 translate-y-0 scale-100" x-transition:leave="transition duration-150 ease-[cubic-bezier(0.25,0.46,0.45,0.94)]" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 -translate-y-1 scale-95" class="nav-dropdown absolute right-0 top-full mt-2 w-60 origin-top-right bg-white dark:bg-gray-900 rounded-xl shadow-lg border border-gray-100 dark:border-gray-800 py-2 z-50">
                            <div class="nav-dd-item px-4 py-2 border-b border-gray-100 dark:border-gray-800">
                                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a 
                                href="{{ auth()->user()->role === 'siswa' ? route('siswa.profil') : route('dashboard') }}" 
                                class="nav-dd-item morph-fill flex items-center gap-2 px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover-primary transition"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ auth()->user()->role === 'siswa' ? __('Profil Saya') : __('Dashboard') }}
                            </a>
                            @if(auth()->user()->role === 'siswa')
                                <a 
                                    href="{{ auth()->user()->profil_url }}" 
                                    target="_blank"
                                    class="nav-dd-item morph-fill flex items-center gap-2 px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover-primary transition"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    {{ __('Profil Publik Saya') }}
                                </a>
                            @endif
                            <button 
                                @click="open = false; $dispatch('confirm-logout')" 
                                class="nav-dd-item w-full flex items-center gap-2 px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 dark:bg-rose-500/10 transition cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                {{ __('Logout') }}
                            </button>
                        </div>
                    </div>
                @endguest
            </div>

            {{-- Mobile Actions: Language + Small Theme Toggle + Profil (nav halaman pindah ke dock bawah) --}}
            <div class="lg:hidden flex items-center gap-1.5 sm:gap-2">
                <x-language-switcher />
                <x-theme-toggle compact />

                @guest
                    <a
                        href="/login"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-gray-200 text-gray-500 transition-colors hover:border-sky-400 hover:text-sky-500 dark:border-gray-700 dark:text-gray-300"
                        aria-label="{{ __('Masuk') }}"
                        title="{{ __('Masuk') }}"
                    >
                        <svg class="h-4.5 w-4.5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                @else
                    <div x-data="{ open: false }" @click.away="open = false" class="relative">
                        <button
                            @click="open = !open"
                            class="flex h-9 w-9 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-gray-200 transition hover:border-sky-400 dark:border-gray-700 cursor-pointer"
                            title="{{ __('Akun Saya') }}"
                            aria-label="{{ __('Akun Saya') }}"
                        >
                            @if(auth()->user()->photo_url)
                                <img
                                    src="{{ auth()->user()->photo_url }}"
                                    alt="{{ auth()->user()->name }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <span class="flex h-full w-full items-center justify-center text-[11px] font-semibold text-white" style="background-color: {{ $globalSettings->primary_color_style }}">
                                    {{ auth()->user()->initials() }}
                                </span>
                            @endif
                        </button>

                        {{-- Dropdown Akun (mobile) --}}
                        <div
                            x-cloak
                            x-show="open"
                            x-transition:enter="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]"
                            x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                            x-transition:leave="transition duration-150 ease-[cubic-bezier(0.25,0.46,0.45,0.94)]"
                            x-transition:leave-start="opacity-100 scale-100"
                            x-transition:leave-end="opacity-0 -translate-y-1 scale-95"
                            class="nav-dropdown absolute right-0 top-full mt-2 w-56 origin-top-right bg-white dark:bg-gray-900 rounded-xl shadow-lg border border-gray-100 dark:border-gray-800 py-2 z-50"
                        >
                            <div class="nav-dd-item px-4 py-2 border-b border-gray-100 dark:border-gray-800">
                                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate">{{ auth()->user()->name }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">{{ auth()->user()->email }}</p>
                            </div>
                            <a
                                href="{{ auth()->user()->role === 'siswa' ? route('siswa.profil') : route('dashboard') }}"
                                class="nav-dd-item morph-fill flex items-center gap-2 px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover-primary transition"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                {{ auth()->user()->role === 'siswa' ? __('Profil Saya') : __('Dashboard') }}
                            </a>
                            <button
                                @click="open = false; $dispatch('confirm-logout')"
                                class="nav-dd-item w-full flex items-center gap-2 px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 dark:bg-rose-500/10 transition cursor-pointer"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                {{ __('Logout') }}
                            </button>
                        </div>
                    </div>
                @endguest
            </div>
        </div>
    </nav>

    <style>
        /* Hover warna primer untuk item navigasi. */
        .hover-primary:hover {
            color: {{ $globalSettings->primary_color_style }} !important;
        }
    </style>

    {{-- Modal Konfirmasi Logout --}}
    @auth
        <div 
            x-data="{ show: false }"
            @confirm-logout.window="show = true"
            x-cloak
            x-show="show"
            x-transition:enter="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition duration-150 ease-[cubic-bezier(0.25,0.46,0.45,0.94)]"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs"
        >
            <div 
                x-show="show"
                x-transition:enter="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition duration-150 ease-[cubic-bezier(0.25,0.46,0.45,0.94)]"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="bg-white dark:bg-gray-900 rounded-2xl max-w-sm w-full p-6 shadow-xl text-center space-y-4"
            >
                <div class="mx-auto w-14 h-14 rounded-full bg-rose-100 flex items-center justify-center">
                    <svg class="w-7 h-7 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                    </svg>
                </div>
                <div>
                    <h3 class="type-card-title text-gray-900 dark:text-gray-100">{{ __('Yakin mau logout?') }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ __('Sesi Anda akan diakhiri. Anda bisa masuk lagi kapan saja.') }}</p>
                </div>
                <div class="flex items-center justify-center gap-3 pt-2">
                    <button 
                        @click="show = false" 
                        class="px-4 py-2 border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-800 transition cursor-pointer"
                    >
                        {{ __('Batal') }}
                    </button>
                    <form action="{{ route('logout') }}" method="POST" class="contents">
                        @csrf
                        <button 
                            type="submit" 
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white rounded-lg font-bold transition cursor-pointer"
                        >
                            {{ __('Ya, Logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endauth

    {{-- ============ Bottom Magnetic Dock (mobile) ============
         Nav halaman utama pindah ke bawah. Pointer melintas → ikon ter-magnify
         (transform disetel JS). Item dengan submenu membuka popover ke atas. --}}
    <div
        x-data="{
            open: null,
            move(e) {
                const dock = this.$refs.dock;
                if (!dock || !window.matchMedia('(hover: hover)').matches) return;
                const mx = e.clientX;
                dock.querySelectorAll('[data-dock-item]').forEach((el) => {
                    const icon = el.querySelector('[data-dock-icon]');
                    if (!icon) return;
                    const r = el.getBoundingClientRect();
                    const c = r.left + r.width / 2;
                    const t = Math.max(0, 1 - Math.abs(mx - c) / 92);
                    const s = 1 + t * 0.5;
                    icon.style.transform = 'translateY(' + (-t * 12).toFixed(1) + 'px) scale(' + s.toFixed(3) + ')';
                    icon.style.zIndex = s > 1.08 ? '3' : '1';
                });
            },
            reset() {
                const dock = this.$refs.dock;
                if (!dock) return;
                dock.querySelectorAll('[data-dock-icon]').forEach((icon) => {
                    icon.style.transform = '';
                    icon.style.zIndex = '';
                });
            },
            toggle(name) {
                this.open = this.open === name ? null : name;
            },
        }"
        @pointermove="move($event)"
        @pointerleave="reset()"
        @click.outside="open = null"
        class="lg:hidden fixed inset-x-0 bottom-0 z-50 flex justify-center px-3 pb-[max(0.35rem,env(safe-area-inset-bottom))] pointer-events-none"
    >
        <div class="pointer-events-auto relative w-[min(100%,22rem)] md:w-[25rem]">
            {{-- Popover: Profil --}}
            <div
                x-cloak
                x-show="open === 'profil'"
                x-transition:enter="transition duration-200 ease-[cubic-bezier(0.22,1,0.36,1)]"
                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition duration-150 ease-in"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                class="absolute bottom-full left-1/2 mb-3 w-52 -translate-x-1/2 origin-bottom rounded-2xl border border-gray-100 bg-white py-2 shadow-lg dark:border-gray-800 dark:bg-gray-900"
            >
                <a href="/struktur-organisasi" @class([
                    'nav-dd-item morph-fill flex items-center gap-2 px-3.5 py-2.5 text-sm transition hover-primary',
                    'nav-item-active' => $isStrukturActive,
                    'text-gray-600 dark:text-gray-300' => !$isStrukturActive,
                ])>{{ __('Struktur Organisasi') }}</a>
                <a href="/fasilitas" @class([
                    'nav-dd-item morph-fill flex items-center gap-2 px-3.5 py-2.5 text-sm transition hover-primary',
                    'nav-item-active' => $isFasilitasActive,
                    'text-gray-600 dark:text-gray-300' => !$isFasilitasActive,
                ])>{{ __('Fasilitas') }}</a>
            </div>

            {{-- Popover: Siswa --}}
            <div
                x-cloak
                x-show="open === 'siswa'"
                x-transition:enter="transition duration-200 ease-[cubic-bezier(0.22,1,0.36,1)]"
                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition duration-150 ease-in"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                class="absolute bottom-full left-1/2 mb-3 w-52 -translate-x-1/2 origin-bottom rounded-2xl border border-gray-100 bg-white py-2 shadow-lg dark:border-gray-800 dark:bg-gray-900"
            >
                <a href="/prestasi" @class([
                    'nav-dd-item morph-fill flex items-center gap-2 px-3.5 py-2.5 text-sm transition hover-primary',
                    'nav-item-active' => $isPrestasiActive,
                    'text-gray-600 dark:text-gray-300' => !$isPrestasiActive,
                ])>{{ __('Prestasi') }}</a>
                <a href="/karya" @class([
                    'nav-dd-item morph-fill flex items-center gap-2 px-3.5 py-2.5 text-sm transition hover-primary',
                    'nav-item-active' => $isKaryaActive,
                    'text-gray-600 dark:text-gray-300' => !$isKaryaActive,
                ])>{{ __('Karya Siswa') }}</a>
                <a href="/karya?tab=profil" @class([
                    'nav-dd-item morph-fill flex items-center gap-2 px-3.5 py-2.5 text-sm transition hover-primary',
                    'nav-item-active' => $isProfilSiswaActive,
                    'text-gray-600 dark:text-gray-300' => !$isProfilSiswaActive,
                ])>{{ __('Profil Siswa') }}</a>
                <a href="/alumni" @class([
                    'nav-dd-item morph-fill flex items-center gap-2 px-3.5 py-2.5 text-sm transition hover-primary',
                    'nav-item-active' => $isAlumniActive,
                    'text-gray-600 dark:text-gray-300' => !$isAlumniActive,
                ])>{{ __('Alumni') }}</a>
            </div>

            {{-- Popover: Informasi --}}
            <div
                x-cloak
                x-show="open === 'informasi'"
                x-transition:enter="transition duration-200 ease-[cubic-bezier(0.22,1,0.36,1)]"
                x-transition:enter-start="opacity-0 translate-y-2 scale-95"
                x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                x-transition:leave="transition duration-150 ease-in"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 translate-y-2 scale-95"
                class="absolute bottom-full left-1/2 mb-3 w-52 -translate-x-1/2 origin-bottom rounded-2xl border border-gray-100 bg-white py-2 shadow-lg dark:border-gray-800 dark:bg-gray-900"
            >
                <a href="/berita" @class([
                    'nav-dd-item morph-fill flex items-center gap-2 px-3.5 py-2.5 text-sm transition hover-primary',
                    'nav-item-active' => $isBeritaActive,
                    'text-gray-600 dark:text-gray-300' => !$isBeritaActive,
                ])>{{ __('Berita') }}</a>
                <a href="/dokumen" @class([
                    'nav-dd-item morph-fill flex items-center gap-2 px-3.5 py-2.5 text-sm transition hover-primary',
                    'nav-item-active' => $isDokumenActive,
                    'text-gray-600 dark:text-gray-300' => !$isDokumenActive,
                ])>{{ __('Dokumen') }}</a>
                <a href="/gallery" @class([
                    'nav-dd-item morph-fill flex items-center gap-2 px-3.5 py-2.5 text-sm transition hover-primary',
                    'nav-item-active' => $isGalleryActive,
                    'text-gray-600 dark:text-gray-300' => !$isGalleryActive,
                ])>{{ __('Gallery') }}</a>
            </div>

            <nav
                x-ref="dock"
                class="flex w-full items-end gap-0.5 rounded-3xl border border-gray-100 bg-white px-1.5 py-1.5 shadow-[0_8px_30px_rgba(15,23,42,0.14)] dark:border-gray-800 dark:bg-gray-900"
            >
                {{-- Beranda --}}
                <a
                    href="/"
                    data-dock-item
                    @if($isBerandaActive) aria-current="page" @endif
                    class="group relative flex flex-1 min-w-0 flex-col items-center gap-0.5 rounded-2xl py-1 focus-visible:outline-none"
                >
                    <span data-dock-icon @class([
                        'dock-icon flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 transition-colors group-hover:text-slate-900 dark:text-gray-400 dark:group-hover:text-gray-100',
                        'dock-icon-active' => $isBerandaActive,
                    ])>
                        <x-icon-home class="h-6 w-6" />
                    </span>
                    <span @class([
                        'whitespace-nowrap text-[10px] font-semibold leading-none',
                        'dock-label-active' => $isBerandaActive,
                        'text-slate-500 dark:text-gray-400' => !$isBerandaActive,
                    ])>{{ __('Beranda') }}</span>
                </a>

                {{-- Profil --}}
                <button
                    type="button"
                    data-dock-item
                    @click="toggle('profil')"
                    :aria-expanded="open === 'profil' ? 'true' : 'false'"
                    class="group relative flex flex-1 min-w-0 flex-col items-center gap-0.5 rounded-2xl py-1 focus-visible:outline-none cursor-pointer"
                >
                    <span data-dock-icon @class([
                        'dock-icon relative flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 transition-colors group-hover:text-slate-900 dark:text-gray-400 dark:group-hover:text-gray-100',
                        'dock-icon-active' => $isProfilActive,
                    ])>
                        <x-icon-building class="h-6 w-6" />
                        <svg class="dock-caret pointer-events-none absolute -right-1 -top-1 h-3 w-3" :class="{ 'rotate-180 dock-caret-open': open === 'profil' }" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </span>
                    <span @class([
                        'whitespace-nowrap text-[10px] font-semibold leading-none',
                        'dock-label-active' => $isProfilActive,
                        'text-slate-500 dark:text-gray-400' => !$isProfilActive,
                    ])>{{ __('Profil') }}</span>
                </button>

                {{-- Siswa --}}
                <button
                    type="button"
                    data-dock-item
                    @click="toggle('siswa')"
                    :aria-expanded="open === 'siswa' ? 'true' : 'false'"
                    class="group relative flex flex-1 min-w-0 flex-col items-center gap-0.5 rounded-2xl py-1 focus-visible:outline-none cursor-pointer"
                >
                    <span data-dock-icon @class([
                        'dock-icon relative flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 transition-colors group-hover:text-slate-900 dark:text-gray-400 dark:group-hover:text-gray-100',
                        'dock-icon-active' => $isSiswaActive,
                    ])>
                        <x-icon-users class="h-6 w-6" />
                        <svg class="dock-caret pointer-events-none absolute -right-1 -top-1 h-3 w-3" :class="{ 'rotate-180 dock-caret-open': open === 'siswa' }" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </span>
                    <span @class([
                        'whitespace-nowrap text-[10px] font-semibold leading-none',
                        'dock-label-active' => $isSiswaActive,
                        'text-slate-500 dark:text-gray-400' => !$isSiswaActive,
                    ])>{{ __('Siswa') }}</span>
                </button>

                {{-- Unit Produksi --}}
                <a
                    href="/unit-produksi"
                    data-dock-item
                    @if($isUnitProduksiActive) aria-current="page" @endif
                    class="group relative flex flex-1 min-w-0 flex-col items-center gap-0.5 rounded-2xl py-1 focus-visible:outline-none"
                >
                    <span data-dock-icon @class([
                        'dock-icon flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 transition-colors group-hover:text-slate-900 dark:text-gray-400 dark:group-hover:text-gray-100',
                        'dock-icon-active' => $isUnitProduksiActive,
                    ])>
                        <x-icon-shopping-bag class="h-6 w-6" />
                    </span>
                    <span @class([
                        'whitespace-nowrap text-[10px] font-semibold leading-none',
                        'dock-label-active' => $isUnitProduksiActive,
                        'text-slate-500 dark:text-gray-400' => !$isUnitProduksiActive,
                    ])><span class="md:hidden">{{ __('Unit') }}</span><span class="hidden md:inline">{{ __('Unit Produksi') }}</span></span>
                </a>

                {{-- Informasi --}}
                <button
                    type="button"
                    data-dock-item
                    @click="toggle('informasi')"
                    :aria-expanded="open === 'informasi' ? 'true' : 'false'"
                    class="group relative flex flex-1 min-w-0 flex-col items-center gap-0.5 rounded-2xl py-1 focus-visible:outline-none cursor-pointer"
                >
                    <span data-dock-icon @class([
                        'dock-icon relative flex h-9 w-9 items-center justify-center rounded-xl text-slate-500 transition-colors group-hover:text-slate-900 dark:text-gray-400 dark:group-hover:text-gray-100',
                        'dock-icon-active' => $isInformasiActive,
                    ])>
                        <x-icon-document-text class="h-6 w-6" />
                        <svg class="dock-caret pointer-events-none absolute -right-1 -top-1 h-3 w-3" :class="{ 'rotate-180 dock-caret-open': open === 'informasi' }" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </span>
                    <span @class([
                        'whitespace-nowrap text-[10px] font-semibold leading-none',
                        'dock-label-active' => $isInformasiActive,
                        'text-slate-500 dark:text-gray-400' => !$isInformasiActive,
                    ])>{{ __('Informasi') }}</span>
                </button>
            </nav>
        </div>
    </div>
</header>

