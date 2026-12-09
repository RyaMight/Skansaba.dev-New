<div 
    x-data="{ 
        collapsed: false,
        mobileOpen: false,
        confirmLogout: false,
        init() {
            try {
                this.collapsed = localStorage.getItem('sidebar-collapsed') === 'true';
            } catch (e) {}
        },
        toggleCollapse() {
            this.collapsed = !this.collapsed;
            try {
                localStorage.setItem('sidebar-collapsed', this.collapsed ? 'true' : 'false');
            } catch (e) {}
        }
    }" 
    @toggle-mobile-sidebar.window="mobileOpen = !mobileOpen"
    @open-mobile-sidebar.window="mobileOpen = true"
    @close-mobile-sidebar.window="mobileOpen = false"
    x-on:livewire:navigated.window="mobileOpen = false"
    @keydown.escape.window="mobileOpen = false; confirmLogout = false"
    class="relative h-full flex"
>
    {{-- Desktop Sidebar --}}
    <aside 
        class="hidden md:flex md:flex-shrink-0 transition-all duration-300 h-full"
        :class="collapsed ? 'md:w-20' : 'md:w-64'"
    >
        <div class="flex flex-col h-full w-full bg-white dark:bg-gray-900 border-r border-gray-200 dark:border-gray-800 transition-colors duration-300">
            {{-- Logo & Branding --}}
            <div
                class="flex items-center h-16 border-b border-gray-200 dark:border-gray-800 transition-all duration-300"
                :class="collapsed ? 'justify-center px-0' : 'justify-between px-4'"
            >
                <div
                    class="flex items-center space-x-3 overflow-hidden cursor-pointer select-none"
                    @click="toggleCollapse()"
                    title="{{ $globalSettings->site_name ?? 'Skansaba.dev' }}"
                    role="button"
                    tabindex="0"
                    @keydown.enter.prevent="toggleCollapse()"
                    @keydown.space.prevent="toggleCollapse()"
                >
                    @if($globalSettings->logo_primary_url)
                        <img
                            src="{{ $globalSettings->logo_primary_url }}"
                            alt="{{ $globalSettings->site_name }}"
                            class="h-10 w-auto flex-shrink-0 object-contain transition-all duration-300"
                        >
                    @else
                        <svg class="w-8 h-8 flex-shrink-0 object-contain transition-all duration-300" style="color: {{ $globalSettings->primary_color_style }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25-9 5.25m18 0l-9 5.25m9-5.25v9l-9 5.25m-9-14.25l9 5.25m-9-5.25v9l9 5.25" />
                        </svg>
                    @endif
                    <div x-show="!collapsed" x-transition class="min-w-0">
                        <div class="text-sm font-bold text-gray-900 dark:text-gray-50 truncate uppercase" style="color: {{ $globalSettings->primary_color_style }}">{{ $globalSettings->site_name ?? 'Skansaba.dev' }}</div>
                        <div class="text-xs text-gray-500 dark:text-gray-400 truncate">Dashboard</div>
                    </div>
                </div>
                <button
                    @click="toggleCollapse()"
                    x-show="!collapsed"
                    class="p-1.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition flex-shrink-0"
                    title="Toggle Sidebar"
                    aria-label="Toggle Sidebar"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 19l-7-7 7-7m8 14l-7-7 7-7" x-show="!collapsed" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7M5 5l7 7-7 7" x-show="collapsed" />
                    </svg>
                </button>
            </div>

            {{-- Navigation Menu --}}
            <nav class="flex-1 px-3 py-4 overflow-y-auto">
                @foreach($menuGroups as $groupName => $groupItems)
                    <div class="mb-5 last:mb-0">
                        {{-- Label grup (disembunyikan saat sidebar collapsed) --}}
                        <div x-show="!collapsed" class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">
                            {{ __($groupName) }}
                        </div>
                        {{-- Garis pemisah saat collapsed --}}
                        @if(!$loop->first)
                            <div x-show="collapsed" class="mx-2 mb-2 border-t border-gray-200 dark:border-gray-800"></div>
                        @endif
                        <div class="space-y-0.5">
                @foreach($groupItems as $item)
                    @if($item['external'] ?? false)
                        {{-- External Link with Confirmation --}}
                        <a 
                            href="{{ $item['url'] }}"
                            target="_blank"
                            @click.prevent="if(confirm('{{ __('Anda akan membuka link eksternal. Lanjutkan?') }}')) window.open('{{ $item['url'] }}', '_blank')"
                            class="flex items-center px-3 py-2 text-sm font-bold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg group transition"
                            x-bind:class="collapsed ? 'justify-center' : ''"
                            x-bind:title="collapsed ? '{{ __($item['label']) }}' : ''"
                        >
                            <x-dynamic-component :component="'icon-' . $item['icon']" class="w-5 h-5 flex-shrink-0" x-bind:class="collapsed ? '' : 'mr-3'" />
                            <span x-show="!collapsed" x-transition class="truncate">{{ __($item['label']) }}</span>
                            <svg x-show="!collapsed" class="w-4 h-4 ml-auto flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                            </svg>
                        </a>
                    @else
                        {{-- Internal Link --}}
                        <a 
                            href="{{ route($item['route']) }}"
                            wire:navigate
                            class="flex items-center px-3 py-2 text-sm font-medium rounded-lg transition"
                            x-bind:class="collapsed ? 'justify-center' : ''"
                            x-bind:title="collapsed ? '{{ __($item['label']) }}{{ !empty($item['has_badge']) ? ' (' . ($item['badge_title'] ?? $item['badge_count'] . ' perlu verifikasi') . ')' : '' }}' : ''"
                            @class([
                                'bg-blue-50 dark:bg-blue-500/15' => request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.index'),
                                'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800' => !(request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.index')),
                            ])
                            @if(request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.index'))
                                style="color: {{ $globalSettings->primary_color_style }}"
                            @endif
                        >
                            <div class="relative flex-shrink-0 flex items-center justify-center">
                                <x-dynamic-component :component="'icon-' . $item['icon']" class="w-5 h-5 flex-shrink-0" x-bind:class="collapsed ? '' : 'mr-3'" />
                                @if(!empty($item['has_badge']))
                                    <span 
                                        x-show="collapsed" 
                                        class="absolute -top-1 -right-1 flex items-center justify-center w-4 h-4 text-[10px] font-bold text-white bg-amber-500 rounded-full shadow-xs" 
                                        title="{{ $item['badge_title'] ?? ($item['badge_count'] . ' karya perlu verifikasi') }}"
                                    >
                                        !
                                    </span>
                                @endif
                            </div>
                            <span x-show="!collapsed" x-transition class="truncate">{{ __($item['label']) }}</span>
                            @if(!empty($item['has_badge']))
                                <span 
                                    x-show="!collapsed" 
                                    x-transition 
                                    class="ml-auto inline-flex items-center gap-1 px-1.5 py-0.5 text-xs font-bold text-amber-800 dark:text-amber-300 bg-amber-50 dark:bg-amber-500/20 border border-amber-200/80 dark:border-amber-500/30 rounded-full flex-shrink-0" 
                                    title="{{ $item['badge_title'] ?? ($item['badge_count'] . ' karya perlu verifikasi') }}"
                                >
                                    <svg class="w-3.5 h-3.5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                                    </svg>
                                    @if(($item['badge_count'] ?? '') !== '!')
                                        <span>{{ $item['badge_count'] }}</span>
                                    @endif
                                </span>
                            @endif
                        </a>
                    @endif
                @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            {{-- Kembali ke Landing Page + Language Switcher + Theme Toggle --}}
            <div class="flex-shrink-0 px-3 pt-3 pb-1 border-t border-gray-200 dark:border-gray-800">
                <div class="flex items-center" :class="collapsed ? 'flex-col gap-2' : 'justify-between'">
                    <a
                        href="{{ route('beranda') }}"
                        wire:navigate
                        class="flex items-center px-3 py-2 text-sm font-bold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-[#0284c7] rounded-lg group transition"
                        x-bind:class="collapsed ? 'justify-center px-2 w-full' : ''"
                        x-bind:title="collapsed ? '{{ __('Kembali ke Beranda') }}' : ''"
                    >
                        <svg class="w-5 h-5 flex-shrink-0 text-gray-400 group-hover:text-[#0284c7] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24" x-bind:class="collapsed ? '' : 'mr-3'">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h4a1 1 0 001-1V10" />
                        </svg>
                        <span x-show="!collapsed" x-transition class="truncate">{{ __('Kembali ke Beranda') }}</span>
                    </a>

                    <div class="flex items-center gap-1.5" :class="collapsed ? 'flex-col' : ''">
                        <x-theme-toggle />
                    </div>
                </div>
            </div>

            {{-- User Profile --}}
            <div class="flex-shrink-0 px-3 py-4 border-t border-gray-200 dark:border-gray-800">
                <div class="flex items-center" :class="collapsed ? 'justify-center' : ''">
                    <div class="flex-shrink-0">
                        <div class="h-10 w-10 {{ ($currentUser ?? auth()->user())?->photoFrameClass('rounded-lg') ?? 'rounded-full' }} overflow-hidden flex items-center justify-center text-white font-semibold ring-2 ring-gray-200 dark:ring-gray-700 bg-slate-100 dark:bg-gray-800" @if(!($currentUser?->photo_url ?? auth()->user()?->photo_url)) style="background-color: {{ $globalSettings->primary_color_style }}" @endif>
                            @auth
                                @php($sidebarUser = $currentUser ?? auth()->user())
                                @if($sidebarUser->photo_url)
                                    <img src="{{ $sidebarUser->photo_url }}" alt="{{ $sidebarUser->name }}" class="w-full h-full object-cover">
                                @else
                                    {{ $sidebarUser->initials() }}
                                @endif
                            @else
                                ?
                            @endauth
                        </div>
                    </div>
                    <div x-show="!collapsed" x-transition class="ml-3 flex-1 min-w-0">
                        @auth
                            @php($sidebarUser = $currentUser ?? auth()->user())
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-50 truncate notranslate" translate="no">{{ $sidebarUser->name }}</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate capitalize">{{ $sidebarUser->display_role_label }}</p>
                        @else
                            <p class="text-sm font-medium text-gray-900 dark:text-gray-50 truncate">Guest</p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 truncate">Not logged in</p>
                        @endauth
                    </div>
                    @auth
                        <button
                            type="button"
                            x-show="!collapsed"
                            x-transition
                            @click="confirmLogout = true"
                            class="text-gray-400 dark:text-gray-400 hover:text-rose-600 dark:hover:text-rose-400 transition cursor-pointer"
                            title="{{ __('Logout') }}"
                            aria-label="{{ __('Logout') }}"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                        </button>
                    @endauth
                </div>
            </div>
        </div>
    </aside>

    {{-- Mobile Sidebar Overlay --}}
    <div 
        x-cloak
        x-show="mobileOpen" 
        x-transition:enter="transition-opacity ease-linear duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition-opacity ease-linear duration-300"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="mobileOpen = false"
        class="fixed inset-0 bg-slate-900/60 backdrop-blur-2xs z-40 md:hidden"
    ></div>

    {{-- Mobile Sidebar --}}
    <div 
        x-cloak
        x-show="mobileOpen"
        x-transition:enter="transition ease-in-out duration-300 transform"
        x-transition:enter-start="-translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in-out duration-300 transform"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="-translate-x-full"
        class="fixed inset-y-0 left-0 flex flex-col w-64 bg-white dark:bg-gray-900 z-50 md:hidden shadow-2xl"
    >
        {{-- Mobile Header --}}
        <div class="flex items-center justify-between h-16 px-4 border-b border-gray-200 dark:border-gray-700">
            <div class="flex items-center space-x-3">
                @if($globalSettings->logo_primary_url)
                    <img src="{{ $globalSettings->logo_primary_url }}" alt="{{ $globalSettings->site_name }}" class="h-9 w-auto">
                @else
                    <svg class="w-8 h-8" style="color: {{ $globalSettings->primary_color_style }}" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25-9 5.25m18 0l-9 5.25m9-5.25v9l-9 5.25m-9-14.25l9 5.25m-9-5.25v9l9 5.25" />
                    </svg>
                @endif
                <div>
                    <div class="text-sm font-bold text-gray-900 dark:text-gray-50 uppercase" style="color: {{ $globalSettings->primary_color_style }}">{{ $globalSettings->site_name ?? 'Skansaba.dev' }}</div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">Dashboard</div>
                </div>
            </div>
            <button @click="mobileOpen = false" class="text-gray-400 dark:text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Mobile Navigation --}}
        <nav class="flex-1 px-3 py-4 overflow-y-auto">
            @foreach($menuGroups as $groupName => $groupItems)
                <div class="mb-5 last:mb-0">
                    <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-gray-400 dark:text-gray-500">
                        {{ __($groupName) }}
                    </div>
                    <div class="space-y-0.5">
            @foreach($groupItems as $item)
                @if($item['external'] ?? false)
                    <a 
                        href="{{ $item['url'] }}"
                        target="_blank"
                        @click.prevent="if(confirm('{{ __('Anda akan membuka link eksternal. Lanjutkan?') }}')) { window.open('{{ $item['url'] }}', '_blank'); mobileOpen = false; }"
                        class="flex items-center px-3 py-2 text-sm font-bold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg"
                    >
                        <x-dynamic-component :component="'icon-' . $item['icon']" class="w-5 h-5 mr-3" />
                        <span>{{ __($item['label']) }}</span>
                        <svg class="w-4 h-4 ml-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                        </svg>
                    </a>
                @else
                    <a 
                        href="{{ route($item['route']) }}"
                        wire:navigate
                        @click="mobileOpen = false"
                        class="flex items-center px-3 py-2 text-sm font-medium rounded-lg"
                        @class([
                            'bg-blue-50 dark:bg-blue-500/15' => request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.index'),
                            'text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800' => !(request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.index')),
                        ])
                        @if(request()->routeIs($item['route']) || request()->routeIs($item['route'] . '.index'))
                            style="color: {{ $globalSettings->primary_color_style }}"
                        @endif
                    >
                        <x-dynamic-component :component="'icon-' . $item['icon']" class="w-5 h-5 mr-3 flex-shrink-0" />
                        <span class="truncate">{{ __($item['label']) }}</span>
                        @if(!empty($item['has_badge']))
                            <span 
                                class="ml-auto inline-flex items-center gap-1 px-1.5 py-0.5 text-xs font-bold text-amber-800 dark:text-amber-300 bg-amber-50 dark:bg-amber-500/20 border border-amber-200/80 dark:border-amber-500/30 rounded-full flex-shrink-0"
                                title="{{ $item['badge_title'] ?? ($item['badge_count'] . ' karya perlu verifikasi') }}"
                            >
                                <svg class="w-3.5 h-3.5 text-amber-600 dark:text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M12 2a10 10 0 100 20 10 10 0 000-20z" />
                                </svg>
                                @if(($item['badge_count'] ?? '') !== '!')
                                    <span>{{ $item['badge_count'] }}</span>
                                @endif
                            </span>
                        @endif
                    </a>
                @endif
            @endforeach
                    </div>
                </div>
            @endforeach
        </nav>

        {{-- Kembali ke Landing Page / Beranda + Language Switcher + Theme Toggle --}}
        <div class="flex-shrink-0 px-3 pt-3 pb-1 border-t border-gray-200 dark:border-gray-700">
            <div class="flex items-center justify-between gap-2">
                <a
                    href="{{ route('beranda') }}"
                    wire:navigate
                    @click="mobileOpen = false"
                    class="flex items-center px-3 py-2 text-sm font-bold text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 hover:text-[#0284c7] rounded-lg group transition flex-1 min-w-0"
                >
                    <svg class="w-5 h-5 mr-3 flex-shrink-0 text-gray-400 dark:text-gray-400 group-hover:text-[#0284c7] transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1h4a1 1 0 001-1V10" />
                    </svg>
                    <span>{{ __('Kembali ke Beranda') }}</span>
                </a>
                <div class="flex items-center gap-1.5 shrink-0">
                    <x-theme-toggle />
                </div>
            </div>
        </div>

        {{-- Mobile User Profile --}}
        <div class="flex-shrink-0 px-3 py-4 border-t border-gray-200 dark:border-gray-800">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="h-10 w-10 {{ ($currentUser ?? auth()->user())?->photoFrameClass('rounded-lg') ?? 'rounded-full' }} overflow-hidden flex items-center justify-center text-white font-semibold ring-2 ring-gray-200 dark:ring-gray-700 bg-slate-100 dark:bg-gray-800" @if(!($currentUser?->photo_url ?? auth()->user()?->photo_url)) style="background-color: {{ $globalSettings->primary_color_style }}" @endif>
                        @auth
                            @php($sidebarUser = $currentUser ?? auth()->user())
                            @if($sidebarUser->photo_url)
                                <img src="{{ $sidebarUser->photo_url }}" alt="{{ $sidebarUser->name }}" class="w-full h-full object-cover">
                            @else
                                {{ $sidebarUser->initials() }}
                            @endif
                        @else
                            ?
                        @endauth
                    </div>
                </div>
                <div class="ml-3 flex-1 min-w-0">
                    @auth
                        @php($sidebarUser = $currentUser ?? auth()->user())
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-50 truncate notranslate" translate="no">{{ $sidebarUser->name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate capitalize">{{ $sidebarUser->display_role_label }}</p>
                    @else
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-50 truncate">Guest</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 truncate">Not logged in</p>
                    @endauth
                </div>
                @auth
                    <button
                        type="button"
                        @click="mobileOpen = false; confirmLogout = true"
                        class="text-gray-400 dark:text-gray-400 hover:text-rose-600 dark:hover:text-rose-400 transition cursor-pointer"
                        title="{{ __('Logout') }}"
                        aria-label="{{ __('Logout') }}"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                @endauth
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi Logout --}}
    @auth
        <div
            x-cloak
            x-show="confirmLogout"
            x-transition:enter="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition duration-150 ease-[cubic-bezier(0.25,0.46,0.45,0.94)]"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @click.self="confirmLogout = false"
            class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
            role="dialog"
            aria-modal="true"
            aria-labelledby="sidebar-logout-title"
        >
            <div
                x-show="confirmLogout"
                x-transition:enter="transition duration-200 ease-[cubic-bezier(0.16,1,0.3,1)]"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100"
                x-transition:leave="transition duration-150 ease-[cubic-bezier(0.25,0.46,0.45,0.94)]"
                x-transition:leave-start="opacity-100 scale-100"
                x-transition:leave-end="opacity-0 scale-95"
                class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-xl max-w-sm w-full p-6 shadow-sm text-center space-y-4"
            >
                <div class="mx-auto w-12 h-12 rounded-full bg-rose-50 dark:bg-rose-500/15 border border-rose-200/80 dark:border-rose-500/20 flex items-center justify-center">
                    <svg class="w-6 h-6 text-rose-600 dark:text-rose-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                </div>
                <div>
                    <h3 id="sidebar-logout-title" class="text-base font-semibold text-slate-900 dark:text-gray-100">{{ __('Yakin mau logout?') }}</h3>
                    <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">{{ __('Sesi Anda akan diakhiri. Anda bisa masuk lagi kapan saja.') }}</p>
                </div>
                <div class="flex items-center justify-center gap-2.5 pt-2">
                    <button
                        type="button"
                        @click="confirmLogout = false"
                        class="px-4 py-2 text-sm font-medium border border-slate-300 dark:border-gray-700 text-slate-700 dark:text-gray-200 rounded-lg hover:bg-slate-50 dark:hover:bg-gray-800 transition cursor-pointer"
                    >
                        {{ __('Batal') }}
                    </button>
                    <form action="{{ route('logout') }}" method="POST" class="contents">
                        @csrf
                        <button
                            type="submit"
                            class="px-4 py-2 text-sm font-semibold bg-rose-600 hover:bg-rose-700 text-white rounded-lg transition cursor-pointer"
                        >
                            {{ __('Ya, Logout') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endauth
</div>
