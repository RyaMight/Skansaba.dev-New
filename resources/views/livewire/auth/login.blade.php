<div class="min-h-screen flex items-center justify-center bg-slate-50 dark:bg-gray-950 py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-4">
        {{-- Top utility bar: kembali ke beranda + akses cepat Help --}}
        <div class="flex items-center justify-between text-xs">
            <a
                href="{{ route('beranda') }}"
                wire:navigate
                class="inline-flex items-center gap-1.5 font-medium text-slate-500 hover:text-slate-900 dark:text-gray-400 dark:hover:text-gray-100 transition-colors"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>{{ __('Kembali ke Beranda') }}</span>
            </a>

            <button
                type="button"
                wire:click="openHelp('activation')"
                class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-lg font-semibold text-slate-700 dark:text-gray-200 bg-white dark:bg-gray-900 border border-slate-200/90 dark:border-gray-800 hover:border-sky-500/60 dark:hover:border-sky-500/50 transition-colors cursor-pointer"
            >
                <svg class="w-4 h-4 text-sky-600 dark:text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ __('Help / Bantuan') }}</span>
            </button>
        </div>

        {{-- Login Card --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-slate-200/90 dark:border-gray-800 shadow-sm p-7 sm:p-8">
            {{-- Logo & Branding --}}
            <div class="text-center mb-7">
                @if($globalSettings->logo_primary_url)
                    <img src="{{ $globalSettings->logo_primary_url }}" alt="{{ $globalSettings->site_name }}" class="mx-auto h-14 w-auto mb-4">
                @else
                    <div class="mx-auto h-14 w-14 rounded-xl flex items-center justify-center mb-4" style="background-color: {{ $globalSettings->primary_color_style }}">
                        <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                @endif
                <h1 class="type-section-title text-slate-900 dark:text-gray-50">{{ $globalSettings->site_name ?? 'Skansaba.dev' }}</h1>
                <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">{{ __('Masuk menggunakan NIS akun SMKN 1 Bantul') }}</p>
            </div>

            {{-- Pemberitahuan khusus jika NIS terdaftar tetapi akun belum diaktifkan --}}
            @if($showActivationNotice)
                <div class="mb-6 rounded-xl border border-amber-200 dark:border-amber-500/30 bg-amber-50/90 dark:bg-amber-500/10 p-4" role="alert">
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-100 dark:bg-amber-500/20 text-amber-700 dark:text-amber-300">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <h2 class="text-sm font-semibold text-amber-900 dark:text-amber-200">
                                {{ __('Akun Belum Diaktifkan') }}
                            </h2>
                            <p class="mt-1 text-xs leading-relaxed text-amber-800 dark:text-amber-300/90">
                                {{ __('NIS Anda sudah terdaftar di sistem, namun akun belum diaktifkan. Silakan lakukan aktivasi akun terlebih dahulu melalui Admin sebelum login.') }}
                            </p>
                            <button
                                type="button"
                                wire:click="openHelp('activation')"
                                class="mt-3 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-amber-600 hover:bg-amber-700 text-white transition-colors cursor-pointer"
                            >
                                <span>{{ __('Buka Panduan Aktivasi (Help)') }}</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Login Form --}}
            <form wire:submit.prevent="login" class="space-y-5">
                {{-- NIS Field --}}
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 dark:text-gray-200 mb-1.5">
                        {{ __('NIS') }}
                    </label>
                    <input
                        type="text"
                        id="email"
                        wire:model="email"
                        @disabled($isLoading)
                        class="appearance-none block w-full px-3.5 py-2.5 text-sm border border-slate-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-slate-900 dark:text-gray-100 placeholder-slate-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:border-transparent transition disabled:bg-slate-50 dark:disabled:bg-gray-800 disabled:text-slate-500"
                        style="--tw-ring-color: {{ $globalSettings->primary_color_style }}"
                        placeholder="{{ __('Masukkan NIS Anda (contoh: 18346)') }}"
                        autocomplete="username"
                        inputmode="text"
                        autofocus
                    >
                    <p class="mt-1.5 text-[11px] text-slate-500 dark:text-gray-400">
                        {{ __('Siswa wajib masuk menggunakan NIS. Email hanya untuk akun Admin/Guru.') }}
                    </p>
                    @error('email')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password Field --}}
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-medium text-slate-700 dark:text-gray-200">
                            {{ __('Password') }}
                        </label>
                        <button
                            type="button"
                            wire:click="openHelp('support', 'forgot_password')"
                            class="text-xs font-semibold hover:underline transition cursor-pointer"
                            style="color: {{ $globalSettings->primary_color_style }}"
                        >
                            {{ __('Lupa password?') }}
                        </button>
                    </div>
                    <div class="relative">
                        <input
                            type="{{ $showPassword ? 'text' : 'password' }}"
                            id="password"
                            wire:model="password"
                            @disabled($isLoading)
                            class="appearance-none block w-full px-3.5 py-2.5 pr-10 text-sm border border-slate-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-slate-900 dark:text-gray-100 placeholder-slate-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:border-transparent transition disabled:bg-slate-50 dark:disabled:bg-gray-800 disabled:text-slate-500"
                            style="--tw-ring-color: {{ $globalSettings->primary_color_style }}"
                            placeholder="{{ __('Masukkan password') }}"
                            autocomplete="current-password"
                        >
                        <button
                            type="button"
                            wire:click="togglePassword"
                            @disabled($isLoading)
                            aria-label="{{ $showPassword ? __('Sembunyikan password') : __('Tampilkan password') }}"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-slate-400 hover:text-slate-600 dark:text-gray-400 dark:hover:text-gray-200 transition cursor-pointer disabled:hover:text-slate-400"
                            tabindex="-1"
                        >
                            @if($showPassword)
                                {{-- Eye Icon --}}
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            @else
                                {{-- Eye Slash Icon --}}
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            @endif
                        </button>
                    </div>
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600 dark:text-rose-400">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Submit Button --}}
                <button
                    type="submit"
                    wire:loading.attr="disabled"
                    @disabled($isLoading)
                    class="w-full flex justify-center items-center py-2.5 px-4 border border-transparent rounded-lg shadow-xs text-sm font-semibold text-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-offset-2 transition disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer"
                    style="background-color: {{ $globalSettings->primary_color_style }}; --tw-ring-color: {{ $globalSettings->primary_color_style }}"
                >
                    <span wire:loading.remove wire:target="login">{{ __('Masuk') }}</span>
                    <span wire:loading wire:target="login" class="inline-flex items-center">
                        <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        {{ __('Memproses...') }}
                    </span>
                </button>
            </form>

            {{-- Help Strip di bawah form --}}
            <div class="mt-6 pt-5 border-t border-slate-100 dark:border-gray-800 space-y-2.5">
                <p class="text-xs font-semibold text-slate-600 dark:text-gray-300 text-center">
                    {{ __('Baru pertama kali masuk atau mengalami kendala?') }}
                </p>
                <div class="grid grid-cols-2 gap-2.5">
                    <button
                        type="button"
                        wire:click="openHelp('activation')"
                        class="flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold border border-slate-200 dark:border-gray-700 bg-slate-50/70 dark:bg-gray-800/70 text-slate-700 dark:text-gray-200 hover:border-sky-500/60 hover:bg-sky-50/60 dark:hover:bg-sky-500/10 hover:text-sky-700 dark:hover:text-sky-300 transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0 text-sky-600 dark:text-sky-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ __('Aktivasi Akun') }}</span>
                    </button>

                    <button
                        type="button"
                        wire:click="openHelp('support', 'general')"
                        class="flex items-center justify-center gap-1.5 px-3 py-2 rounded-lg text-xs font-semibold border border-slate-200 dark:border-gray-700 bg-slate-50/70 dark:bg-gray-800/70 text-slate-700 dark:text-gray-200 hover:border-sky-500/60 hover:bg-sky-50/60 dark:hover:bg-sky-500/10 hover:text-sky-700 dark:hover:text-sky-300 transition-colors cursor-pointer"
                    >
                        <svg class="w-4 h-4 shrink-0 text-slate-500 dark:text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                        <span>{{ __('Contact Service') }}</span>
                    </button>
                </div>
            </div>

            {{-- Footer --}}
            <div class="mt-6 text-center">
                <p class="text-[11px] text-slate-400 dark:text-gray-500">
                    © {{ date('Y') }} {{ __('SKANSABA.DEV · SMKN 1 Bantul') }}
                </p>
            </div>
        </div>
    </div>

    {{-- MODAL HELP: 2 Tipe Utama (Aktivasi Akun & Contact Service / Pemulihan Password) --}}
    @if($showHelpModal)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4"
            role="dialog"
            aria-modal="true"
            aria-labelledby="login-help-title"
            x-data
            x-on:keydown.escape.window="$wire.closeHelp()"
        >
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-2xs transition-opacity" wire:click="closeHelp"></div>

            <div class="relative z-10 w-full max-w-xl max-h-[90vh] flex flex-col bg-white dark:bg-gray-900 rounded-2xl border border-slate-200 dark:border-gray-800 shadow-lg overflow-hidden">
                {{-- Header Modal --}}
                <div class="px-6 py-4 border-b border-slate-200 dark:border-gray-800 flex items-center justify-between gap-4 bg-slate-50/70 dark:bg-gray-800/50">
                    <div>
                        <h2 id="login-help-title" class="text-base font-semibold text-slate-900 dark:text-gray-50">
                            {{ __('Pusat Bantuan Login (Help)') }}
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-gray-400 mt-0.5">
                            {{ __('Aktivasi akun siswa, pemulihan password, dan layanan bantuan SMKN 1 Bantul.') }}
                        </p>
                    </div>
                    <button
                        type="button"
                        wire:click="closeHelp"
                        aria-label="{{ __('Tutup bantuan') }}"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 dark:hover:text-gray-200 hover:bg-slate-200/60 dark:hover:bg-gray-700 transition-colors cursor-pointer"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                {{-- 2 Tipe Tab Bantuan --}}
                <div class="px-6 pt-4 pb-3 border-b border-slate-100 dark:border-gray-800">
                    <div class="grid grid-cols-2 gap-1.5 p-1 rounded-xl bg-slate-100 dark:bg-gray-800">
                        <button
                            type="button"
                            wire:click="setHelpTab('activation')"
                            @class([
                                'flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg text-xs font-semibold transition-colors cursor-pointer',
                                'bg-white dark:bg-gray-900 text-slate-900 dark:text-gray-50 shadow-xs' => $helpTab === 'activation',
                                'text-slate-600 dark:text-gray-400 hover:text-slate-900 dark:hover:text-gray-200' => $helpTab !== 'activation',
                            ])
                        >
                            <svg class="w-4 h-4 text-sky-600 dark:text-sky-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span>{{ __('Aktivasi Akun') }}</span>
                        </button>

                        <button
                            type="button"
                            wire:click="setHelpTab('support')"
                            @class([
                                'flex items-center justify-center gap-1.5 py-2 px-3 rounded-lg text-xs font-semibold transition-colors cursor-pointer',
                                'bg-white dark:bg-gray-900 text-slate-900 dark:text-gray-50 shadow-xs' => $helpTab === 'support',
                                'text-slate-600 dark:text-gray-400 hover:text-slate-900 dark:hover:text-gray-200' => $helpTab !== 'support',
                            ])
                        >
                            <svg class="w-4 h-4 text-slate-600 dark:text-gray-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span>{{ __('Contact Service') }}</span>
                        </button>
                    </div>
                </div>

                {{-- Body Modal --}}
                <div class="p-6 overflow-y-auto space-y-5">
                    @if($helpTab === 'activation')
                        {{-- TIPE 1: TATA CARA AKTIVASI AKUN --}}
                        <div class="rounded-xl border border-sky-200/80 dark:border-sky-500/30 bg-sky-50/70 dark:bg-sky-500/10 p-3.5">
                            <p class="text-xs leading-relaxed text-sky-900 dark:text-sky-200">
                                {{ __('Demi keamanan akun seluruh siswa SMKN 1 Bantul, setiap akun yang baru dibuat berstatus nonaktif sampai pemilik asli terverifikasi oleh Admin.') }}
                            </p>
                        </div>

                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-gray-400 mb-3">
                                {{ __('Tata Cara Aktivasi Akun') }}
                            </h3>
                            <ol class="space-y-3">
                                @php
                                    $activationSteps = [
                                        [
                                            'title' => 'Hubungi salah satu nomor WhatsApp Admin',
                                            'desc' => 'Pilih salah satu kontak Admin resmi pada daftar di bawah ini untuk memulai proses aktivasi.',
                                        ],
                                        [
                                            'title' => 'Kirim foto Kartu Pelajar SMKN 1 Bantul',
                                            'desc' => 'Foto Kartu Pelajar SMKN 1 Bantul Anda dengan jelas, lalu sampaikan bahwa Anda ingin melakukan aktivasi akun (sertakan Nama Lengkap, Kelas/Jurusan, dan NIS).',
                                        ],
                                        [
                                            'title' => 'Hubungi Admin lain jika belum mendapat balasan',
                                            'desc' => 'Apabila admin yang pertama dihubungi belum menjawab dalam waktu cukup lama, silakan hubungi nomor admin yang lain.',
                                        ],
                                        [
                                            'title' => 'Tunggu konfirmasi dari Admin',
                                            'desc' => 'Admin akan mencocokkan Kartu Pelajar dengan data siswa dan mengaktifkan akun Anda.',
                                        ],
                                        [
                                            'title' => 'Login & hiasi akun sesukamu',
                                            'desc' => 'Setelah dikonfirmasi aktif, silakan login memakai NIS dan password awal, segera ganti password di Pengaturan, lalu hiasi profil serta unggah karyamu.',
                                        ],
                                    ];
                                @endphp
                                @foreach($activationSteps as $index => $step)
                                    <li class="flex items-start gap-3">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-slate-900 dark:bg-sky-600 text-white text-[11px] font-bold">
                                            {{ $index + 1 }}
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-xs font-semibold text-slate-900 dark:text-gray-100">{{ __($step['title']) }}</p>
                                            <p class="text-xs text-slate-500 dark:text-gray-400 mt-0.5 leading-relaxed">{{ __($step['desc']) }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        </div>
                    @else
                        {{-- TIPE 2: CONTACT SERVICE & LUPA PASSWORD --}}
                        <div class="flex items-center gap-2">
                            <button
                                type="button"
                                wire:click="setSupportMode('general')"
                                @class([
                                    'px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors cursor-pointer',
                                    'bg-slate-900 dark:bg-sky-600 text-white border-slate-900 dark:border-sky-600' => $supportMode === 'general',
                                    'bg-white dark:bg-gray-800 text-slate-600 dark:text-gray-300 border-slate-200 dark:border-gray-700 hover:border-slate-300' => $supportMode !== 'general',
                                ])
                            >
                                {{ __('Kendala Umum / Laporan') }}
                            </button>
                            <button
                                type="button"
                                wire:click="setSupportMode('forgot_password')"
                                @class([
                                    'px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors cursor-pointer',
                                    'bg-slate-900 dark:bg-sky-600 text-white border-slate-900 dark:border-sky-600' => $supportMode === 'forgot_password',
                                    'bg-white dark:bg-gray-800 text-slate-600 dark:text-gray-300 border-slate-200 dark:border-gray-700 hover:border-slate-300' => $supportMode !== 'forgot_password',
                                ])
                            >
                                {{ __('Lupa / Ganti Password') }}
                            </button>
                        </div>

                        @if($supportMode === 'forgot_password')
                            <div class="rounded-xl border border-amber-200 dark:border-amber-500/30 bg-amber-50/80 dark:bg-amber-500/10 p-4 space-y-2">
                                <h3 class="text-xs font-semibold text-amber-900 dark:text-amber-200">
                                    {{ __('Pemulihan & Reset Password') }}
                                </h3>
                                <p class="text-xs leading-relaxed text-amber-800 dark:text-amber-300/90">
                                    {{ __('Untuk mencegah penyalahgunaan akun, pemulihan atau penggantian password dilakukan secara langsung oleh Admin setelah verifikasi identitas.') }}
                                </p>
                                <ol class="list-decimal list-inside space-y-1 text-xs text-amber-900 dark:text-amber-200 pt-1">
                                    <li>{{ __('Hubungi salah satu nomor WhatsApp Admin di bawah ini.') }}</li>
                                    <li>{{ __('Kirim foto Kartu Pelajar SMKN 1 Bantul beserta Nama, Kelas/Jurusan, dan NIS Anda.') }}</li>
                                    <li>{{ __('Sampaikan bahwa Anda lupa password dan meminta pemulihan/reset password.') }}</li>
                                    <li>{{ __('Setelah mendapatkan password baru dari Admin, segera login dan ganti password Anda di menu Pengaturan.') }}</li>
                                </ol>
                            </div>
                        @else
                            <div class="rounded-xl border border-slate-200 dark:border-gray-800 bg-slate-50/80 dark:bg-gray-800/60 p-4 space-y-2">
                                <h3 class="text-xs font-semibold text-slate-900 dark:text-gray-100">
                                    {{ __('Layanan Bantuan (Contact Service)') }}
                                </h3>
                                <p class="text-xs leading-relaxed text-slate-600 dark:text-gray-300">
                                    {{ __('Mengalami kendala saat login, akun terkunci sementara, kesalahan penulisan nama/NIS/kelas, atau masalah teknis lainnya? Hubungi salah satu Admin resmi di bawah ini dan jelaskan kendala yang Anda alami.') }}
                                </p>
                                <ul class="list-disc list-inside space-y-1 text-xs text-slate-500 dark:text-gray-400 pt-1">
                                    <li>{{ __('Sertakan Nama Lengkap, Kelas/Jurusan, dan NIS agar penanganan lebih cepat.') }}</li>
                                    <li>{{ __('Lampirkan tangkapan layar (screenshot) kendala jika memungkinkan.') }}</li>
                                    <li>{{ __('Jika belum dibalas cukup lama, silakan hubungi nomor admin lainnya.') }}</li>
                                </ul>
                            </div>
                        @endif
                    @endif

                    {{-- Daftar 4 Kontak WhatsApp Admin Resmi --}}
                    <div>
                        <div class="flex items-center justify-between mb-2.5">
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-gray-400">
                                {{ __('Kontak WhatsApp Admin') }}
                            </h3>
                            <span class="text-[11px] text-slate-400 dark:text-gray-500">
                                {{ __('Klik untuk langsung chat') }}
                            </span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                            @foreach($supportAdmins as $admin)
                                <a
                                    href="{{ $admin['wa_url'] }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="group flex items-center justify-between gap-3 p-3 rounded-xl border border-slate-200/90 dark:border-gray-800 bg-white dark:bg-gray-800/60 hover:border-emerald-500/70 dark:hover:border-emerald-500/50 hover:bg-emerald-50/40 dark:hover:bg-emerald-500/10 transition-colors"
                                >
                                    <div class="min-w-0">
                                        <p class="text-xs font-semibold text-slate-900 dark:text-gray-100 truncate">
                                            Admin {{ $admin['name'] }}
                                        </p>
                                        <p class="text-xs font-mono text-slate-500 dark:text-gray-400 mt-0.5 truncate">
                                            {{ $admin['display_phone'] }}
                                        </p>
                                    </div>
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-500/30 shrink-0 group-hover:bg-emerald-600 group-hover:text-white group-hover:border-emerald-600 transition-colors">
                                        <span>WA</span>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Footer Modal --}}
                <div class="px-6 py-3.5 border-t border-slate-200 dark:border-gray-800 bg-slate-50/70 dark:bg-gray-800/50 flex items-center justify-end">
                    <button
                        type="button"
                        wire:click="closeHelp"
                        class="px-4 py-2 rounded-lg text-xs font-semibold border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-slate-700 dark:text-gray-200 hover:bg-slate-50 dark:hover:bg-gray-800 transition-colors cursor-pointer"
                    >
                        {{ __('Tutup') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
