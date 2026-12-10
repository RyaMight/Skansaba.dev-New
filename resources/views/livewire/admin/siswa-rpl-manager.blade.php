<div class="min-h-screen bg-slate-50 dark:bg-gray-950 py-8">
    @php
        $verifikasiRouteName = auth()->user()?->isModerator() ? 'moderator.verifikasi' : 'karya-siswa.verifikasi';
    @endphp
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="type-section-title text-slate-900 dark:text-gray-50">Akun Siswa SMKN 1 Bantul</h1>
                <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">
                    Kelola status aktivasi akun siswa lintas jurusan, pemulihan password, verifikasi keahlian, dan kurasi karya.
                </p>
            </div>
            <div class="flex items-center gap-2.5">
                @if($canManageAccounts)
                    <button
                        type="button"
                        wire:click="openCreateModal"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-white bg-slate-900 dark:bg-sky-600 rounded-lg hover:bg-slate-800 dark:hover:bg-sky-500 transition shadow-xs cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Akun Siswa
                    </button>
                @endif
                <a
                    href="{{ route($verifikasiRouteName) }}"
                    wire:navigate
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-sky-700 dark:text-sky-300 bg-sky-50 dark:bg-sky-500/20 border border-sky-200 dark:border-sky-500/30 rounded-lg hover:bg-sky-100 dark:hover:bg-sky-500/30 transition shadow-xs"
                >
                    <svg class="w-4 h-4 text-sky-600 dark:text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Verifikasi Karya
                </a>
            </div>
        </div>

        {{-- Ringkasan Status Aktivasi --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-6">
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-slate-200/90 dark:border-gray-800 px-4 py-3.5 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-gray-400">Total Akun Siswa</p>
                    <p class="text-xl font-bold text-slate-900 dark:text-gray-50 mt-0.5 tabular-nums">{{ number_format($activationStats['total']) }}</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 dark:bg-gray-800 text-slate-600 dark:text-gray-300">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
            </div>
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-slate-200/90 dark:border-gray-800 px-4 py-3.5 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-emerald-700 dark:text-emerald-400">Sudah Aktif</p>
                    <p class="text-xl font-bold text-emerald-700 dark:text-emerald-300 mt-0.5 tabular-nums">{{ number_format($activationStats['active']) }}</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 dark:bg-emerald-500/15 text-emerald-600 dark:text-emerald-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </span>
            </div>
            <div class="bg-white dark:bg-gray-900 rounded-xl border border-slate-200/90 dark:border-gray-800 px-4 py-3.5 flex items-center justify-between">
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-amber-700 dark:text-amber-400">Belum Aktif / Nonaktif</p>
                    <p class="text-xl font-bold text-amber-700 dark:text-amber-300 mt-0.5 tabular-nums">{{ number_format($activationStats['inactive']) }}</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-amber-50 dark:bg-amber-500/15 text-amber-600 dark:text-amber-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </span>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if(session()->has('message'))
            <div class="mb-6 bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-200 px-4 py-3 rounded-xl flex items-center justify-between text-sm">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('message') }}</span>
                </div>
                <button type="button" @click="$el.parentElement.remove()" class="text-emerald-600 dark:text-emerald-400 hover:text-emerald-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif
        @if(session()->has('error'))
            <div class="mb-6 bg-rose-50 dark:bg-rose-500/15 border border-rose-200 dark:border-rose-500/30 text-rose-800 dark:text-rose-200 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        {{-- Toolbar: Pencarian & Filter --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-slate-200/90 dark:border-gray-800 p-4 mb-6 shadow-xs">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                {{-- Search --}}
                <div class="relative lg:col-span-2">
                    <input
                        type="text"
                        wire:model.live.debounce.300ms="search"
                        placeholder="Cari nama, NIS, kelas, username..."
                        class="w-full pl-9 pr-3 py-2 text-xs bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none"
                    >
                    <svg class="w-4 h-4 text-slate-400 dark:text-gray-500 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>

                {{-- Filter Jurusan --}}
                <div>
                    <select wire:model.live="filterJurusan" class="w-full px-3 py-2 text-xs border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100">
                        <option value="">Semua Jurusan</option>
                        @foreach($jurusanMap as $code => $label)
                            <option value="{{ $code }}">{{ $code }} — {{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Kelas --}}
                <div>
                    <select wire:model.live="filterKelas" class="w-full px-3 py-2 text-xs border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100">
                        <option value="">Semua Kelas</option>
                        @foreach($availableKelas as $kelasItem)
                            <option value="{{ $kelasItem }}">{{ $kelasItem }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Filter Status Aktivasi --}}
                <div>
                    <select wire:model.live="filterStatus" class="w-full px-3 py-2 text-xs border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100">
                        <option value="">Semua Aktivasi</option>
                        <option value="active">Aktif</option>
                        <option value="inactive">Nonaktif / Belum Aktif</option>
                    </select>
                </div>

                {{-- Filter Peran / Keahlian --}}
                <div>
                    <select wire:model.live="filterModerator" class="w-full px-3 py-2 text-xs border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100">
                        <option value="">Semua Peran</option>
                        <option value="yes">Moderator</option>
                        <option value="no">Siswa Biasa</option>
                    </select>
                </div>
            </div>

            <div class="mt-3 pt-3 border-t border-slate-100 dark:border-gray-800 flex flex-wrap items-center justify-between gap-2 text-[11px] text-slate-500 dark:text-gray-400">
                <span>
                    Status hanya menandakan aktivasi login. Akun <strong class="text-slate-700 dark:text-gray-200">Nonaktif</strong> tetap tampil di halaman publik (read-only), namun tidak bisa login maupun diedit.
                </span>
                <div class="flex items-center gap-2">
                    <select wire:model.live="filterKeahlian" class="px-2.5 py-1 text-[11px] border border-slate-200 dark:border-gray-700 rounded-md focus:ring-2 focus:ring-sky-500 focus:outline-none bg-slate-50 dark:bg-gray-800 text-slate-700 dark:text-gray-200">
                        <option value="">Filter Tag Role</option>
                        @foreach($tagPresets as $tag)
                            <option value="{{ $tag }}">{{ $tag }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        {{-- Bulk Action Bar (muncul saat ada akun siswa dicentang) --}}
        @if($canManageAccounts && count($selectedStudentIds) > 0)
            <div class="mb-4 px-4 py-3 rounded-xl bg-sky-50 dark:bg-sky-500/15 border border-sky-200 dark:border-sky-500/30 flex flex-wrap items-center justify-between gap-3 text-xs">
                <div class="font-semibold text-sky-900 dark:text-sky-200">
                    {{ count($selectedStudentIds) }} akun siswa dipilih
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        type="button"
                        wire:click="bulkSetStatus('active')"
                        wire:confirm="Aktifkan {{ count($selectedStudentIds) }} akun siswa yang dipilih?"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition cursor-pointer"
                    >
                        Aktifkan Terpilih
                    </button>
                    <button
                        type="button"
                        wire:click="bulkSetStatus('inactive')"
                        wire:confirm="Nonaktifkan {{ count($selectedStudentIds) }} akun siswa yang dipilih? Sesi aktif mereka akan diputus."
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg font-bold bg-amber-600 hover:bg-amber-700 text-white transition cursor-pointer"
                    >
                        Nonaktifkan Terpilih
                    </button>
                    <button
                        type="button"
                        wire:click="clearSelection"
                        class="px-3 py-1.5 rounded-lg font-semibold border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-900 text-slate-700 dark:text-gray-200 hover:bg-slate-50 dark:hover:bg-gray-800 transition cursor-pointer"
                    >
                        Batal
                    </button>
                </div>
            </div>
        @endif

        {{-- Table Akun Siswa --}}
        @php
            $selectablePageIds = $students
                ->getCollection()
                ->filter(fn ($s) => ! $s->isModerator() || $canManageModerator)
                ->pluck('id')
                ->values()
                ->all();
        @endphp
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-slate-200/90 dark:border-gray-800 overflow-hidden shadow-xs">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50 dark:bg-gray-800/70 border-b border-slate-200 dark:border-gray-800 text-slate-500 dark:text-gray-400 font-semibold uppercase tracking-wider">
                        <tr>
                            @if($canManageAccounts)
                                <th class="py-3 pl-4 pr-2 w-8">
                                    <input
                                        type="checkbox"
                                        wire:model="selectPage"
                                        wire:change="toggleSelectPage(@js($selectablePageIds))"
                                        aria-label="Pilih semua siswa di halaman ini"
                                        class="rounded border-slate-300 dark:border-gray-600 text-sky-600 focus:ring-sky-500 cursor-pointer"
                                    >
                                </th>
                            @endif
                            <th class="py-3 px-4">Siswa</th>
                            <th class="py-3 px-4">Jurusan / Kelas / NIS</th>
                            <th class="py-3 px-4">Tag Verified (Role)</th>
                            <th class="py-3 px-4">Tech Stack</th>
                            <th class="py-3 px-4">Portofolio Karya</th>
                            <th class="py-3 px-4">Aktivasi</th>
                            <th class="py-3 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-gray-800">
                        @forelse($students as $student)
                            <tr wire:key="student-row-{{ $student->id }}" class="hover:bg-slate-50/70 dark:hover:bg-gray-800/50 transition">
                                @if($canManageAccounts)
                                    <td class="py-3.5 pl-4 pr-2">
                                        @if(! $student->isModerator() || $canManageModerator)
                                            <input
                                                type="checkbox"
                                                value="{{ $student->id }}"
                                                wire:model.live="selectedStudentIds"
                                                aria-label="Pilih {{ $student->name }}"
                                                class="rounded border-slate-300 dark:border-gray-600 text-sky-600 focus:ring-sky-500 cursor-pointer"
                                            >
                                        @endif
                                    </td>
                                @endif
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-3">
                                        @if($student->photo_url)
                                            <img src="{{ $student->photo_url }}" alt="{{ $student->name }}" class="w-9 h-9 {{ $student->photoFrameClass('rounded-lg') }} object-cover border border-slate-200 dark:border-gray-700 flex-shrink-0">
                                        @else
                                            <div class="w-9 h-9 {{ $student->photoFrameClass('rounded-lg') }} bg-slate-200 dark:bg-gray-800 text-slate-600 dark:text-gray-300 font-bold flex items-center justify-center text-xs flex-shrink-0 notranslate" translate="no">
                                                {{ $student->initials() }}
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <div class="flex items-center gap-1.5">
                                                <p class="font-semibold text-slate-900 dark:text-gray-100 truncate notranslate" translate="no">{{ $student->name }}</p>
                                                @if($student->isModerator())
                                                    <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-amber-50 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30 shrink-0">
                                                        Moderator
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="text-[11px] text-slate-500 dark:text-gray-400 truncate notranslate" translate="no">
                                                {{ '@' . ($student->username ?: 'siswa-' . $student->id) }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="flex items-center gap-1.5">
                                        <span class="inline-flex items-center px-1.5 py-0.5 rounded text-[10px] font-bold bg-slate-100 dark:bg-gray-800 text-slate-700 dark:text-gray-200 border border-slate-200 dark:border-gray-700 notranslate" translate="no">
                                            {{ $student->jurusan_code ?: 'RPL' }}
                                        </span>
                                        <span class="font-semibold text-slate-800 dark:text-gray-200 notranslate" translate="no">{{ $student->kelas ?: '-' }}</span>
                                    </div>
                                    <p class="text-[11px] font-mono text-slate-500 dark:text-gray-400 mt-0.5">NIS: {{ $student->nisn ?: '-' }}</p>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex flex-wrap items-center gap-1 max-w-[260px]">
                                        @forelse($student->verified_tags_list as $tag)
                                            <span class="inline-flex items-center gap-1 pl-2 pr-1 py-0.5 rounded-md text-[11px] font-bold bg-emerald-50 dark:bg-emerald-500/20 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30">
                                                <span>✓ {{ $tag }}</span>
                                                @if($canManageAccounts)
                                                    <button
                                                        type="button"
                                                        wire:click="revokeTag({{ $student->id }}, '{{ $tag }}')"
                                                        wire:confirm="Cabut tag '{{ $tag }}' dari {{ $student->name }}?"
                                                        class="p-0.5 text-emerald-600 dark:text-emerald-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-500/20 rounded transition cursor-pointer"
                                                        title="Cabut tag {{ $tag }}"
                                                    >
                                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                    </button>
                                                @endif
                                            </span>
                                        @empty
                                            <span class="text-slate-400 dark:text-gray-500 italic text-[11px]">Belum ada tag</span>
                                        @endforelse

                                        @if($canManageAccounts)
                                            <button
                                                type="button"
                                                wire:click="openTagModal({{ $student->id }})"
                                                class="inline-flex items-center gap-0.5 px-1.5 py-0.5 text-[10px] font-bold text-sky-700 dark:text-sky-300 bg-sky-50 dark:bg-sky-500/20 border border-sky-200 dark:border-sky-500/30 rounded hover:bg-sky-100 dark:hover:bg-sky-500/30 transition cursor-pointer"
                                                title="Beri / Cabut Tag"
                                            >
                                                + Tag
                                            </button>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex flex-wrap items-center gap-1 max-w-[240px]">
                                        @forelse($student->keahlian_list as $tech)
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-md text-[11px] font-bold bg-sky-50 dark:bg-sky-500/20 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-500/30">
                                                {{ $tech }}
                                            </span>
                                        @empty
                                            <span class="text-slate-400 dark:text-gray-500 italic text-[11px]">Belum ada</span>
                                        @endforelse

                                        <button
                                            type="button"
                                            wire:click="openTechStackModal({{ $student->id }})"
                                            class="inline-flex items-center gap-0.5 px-1.5 py-0.5 text-[10px] font-bold text-sky-700 dark:text-sky-300 bg-sky-50 dark:bg-sky-500/20 border border-sky-200 dark:border-sky-500/30 rounded hover:bg-sky-100 dark:hover:bg-sky-500/30 transition cursor-pointer"
                                            title="Atur Tech Stack"
                                        >
                                            Atur
                                        </button>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-bold bg-slate-100 dark:bg-gray-800 text-slate-700 dark:text-gray-300">
                                            {{ $student->published_karya }} Publik
                                        </span>
                                        @if($student->pending_karya > 0)
                                            <a
                                                href="{{ route($verifikasiRouteName, ['userId' => $student->id]) }}"
                                                wire:navigate
                                                class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 border border-amber-300 dark:border-amber-500/30 hover:bg-amber-100 transition shadow-2xs"
                                                title="Siswa ini punya karya menunggu verifikasi"
                                            >
                                                <span>!</span>
                                                <span>{{ $student->pending_karya }} review</span>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if(!$canToggleStatus)
                                        <span
                                            @class([
                                                'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border cursor-not-allowed',
                                                'bg-emerald-50 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-500/30' => $student->status === 'active',
                                                'bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-500/30' => $student->status !== 'active',
                                            ])
                                            title="Hanya admin, guru, atau moderator yang dapat mengubah status aktivasi akun"
                                        >
                                            <span @class(['w-1.5 h-1.5 rounded-full', 'bg-emerald-500' => $student->status === 'active', 'bg-amber-500' => $student->status !== 'active'])></span>
                                            <span>{{ $student->status === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
                                        </span>
                                    @elseif($student->id === auth()->id())
                                        <span
                                            @class([
                                                'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border cursor-not-allowed',
                                                'bg-emerald-50 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-500/30' => $student->status === 'active',
                                                'bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-500/30' => $student->status !== 'active',
                                            ])
                                            title="Anda tidak dapat mengubah status aktivasi akun sendiri"
                                        >
                                            <span @class(['w-1.5 h-1.5 rounded-full', 'bg-emerald-500' => $student->status === 'active', 'bg-amber-500' => $student->status !== 'active'])></span>
                                            <span>{{ $student->status === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
                                        </span>
                                    @elseif($student->isModerator() && !$canManageModerator)
                                        <span
                                            @class([
                                                'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border cursor-not-allowed',
                                                'bg-emerald-50 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-500/30' => $student->status === 'active',
                                                'bg-amber-50 dark:bg-amber-500/15 text-amber-700 dark:text-amber-300 border-amber-200 dark:border-amber-500/30' => $student->status !== 'active',
                                            ])
                                            title="Hanya administrator yang dapat mengubah status aktivasi akun moderator"
                                        >
                                            <span @class(['w-1.5 h-1.5 rounded-full', 'bg-emerald-500' => $student->status === 'active', 'bg-amber-500' => $student->status !== 'active'])></span>
                                            <span>{{ $student->status === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
                                        </span>
                                    @else
                                        <button
                                            type="button"
                                            wire:click="toggleStatus({{ $student->id }})"
                                            @if($student->status === 'active')
                                                wire:confirm="Nonaktifkan akun {{ $student->name }}? Sesi login akan diputus dan siswa tidak bisa login/edit, tetapi profil tetap terlihat di publik."
                                            @endif
                                            @class([
                                                'inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border transition cursor-pointer',
                                                'bg-emerald-50 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-500/30 hover:bg-emerald-100 dark:hover:bg-emerald-500/30' => $student->status === 'active',
                                                'bg-amber-50 dark:bg-amber-500/15 text-amber-800 dark:text-amber-300 border-amber-200 dark:border-amber-500/30 hover:bg-amber-100 dark:hover:bg-amber-500/25' => $student->status !== 'active',
                                            ])
                                            title="{{ $student->status === 'active' ? 'Klik untuk menonaktifkan akun' : 'Klik untuk mengaktifkan akun agar siswa bisa login' }}"
                                        >
                                            <span @class(['w-1.5 h-1.5 rounded-full', 'bg-emerald-500' => $student->status === 'active', 'bg-amber-500' => $student->status !== 'active'])></span>
                                            <span>{{ $student->status === 'active' ? 'Aktif' : 'Nonaktif' }}</span>
                                        </button>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1">
                                        @if($canManageAccounts && (!$student->isModerator() || $canManageModerator))
                                            <button
                                                type="button"
                                                wire:click="openResetPasswordModal({{ $student->id }})"
                                                class="p-1.5 text-slate-500 dark:text-gray-400 hover:text-amber-600 dark:hover:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-500/15 rounded-lg transition cursor-pointer"
                                                title="Reset / Ganti Password Siswa"
                                            >
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                                </svg>
                                            </button>
                                        @endif
                                        @if($canManageModerator)
                                            @if($student->isModerator())
                                                <button
                                                    type="button"
                                                    wire:click="revokeModerator({{ $student->id }})"
                                                    wire:confirm="Cabut status moderator dari {{ $student->name }}?"
                                                    class="p-1.5 text-amber-600 dark:text-amber-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/15 rounded-lg transition cursor-pointer"
                                                    title="Cabut Status Moderator"
                                                >
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                    </svg>
                                                </button>
                                            @else
                                                <button
                                                    type="button"
                                                    wire:click="grantModerator({{ $student->id }})"
                                                    wire:confirm="Jadikan {{ $student->name }} sebagai moderator siswa?"
                                                    class="p-1.5 text-slate-500 dark:text-gray-400 hover:text-amber-600 dark:hover:text-amber-400 hover:bg-amber-50 dark:hover:bg-amber-500/15 rounded-lg transition cursor-pointer"
                                                    title="Jadikan Moderator"
                                                >
                                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                    </svg>
                                                </button>
                                            @endif
                                        @endif
                                        @if($canManageAccounts)
                                            <button
                                                type="button"
                                                wire:click="openTagModal({{ $student->id }})"
                                                class="p-1.5 text-slate-500 dark:text-gray-400 hover:text-emerald-600 dark:hover:text-emerald-400 hover:bg-emerald-50 dark:hover:bg-emerald-500/15 rounded-lg transition cursor-pointer"
                                                title="Atur Tag Role Verified"
                                            >
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                                                </svg>
                                            </button>
                                        @endif
                                        <button
                                            type="button"
                                            wire:click="openTechStackModal({{ $student->id }})"
                                            class="p-1.5 text-slate-500 dark:text-gray-400 hover:text-sky-600 dark:hover:text-sky-400 hover:bg-sky-50 dark:hover:bg-sky-500/15 rounded-lg transition cursor-pointer"
                                            title="Atur Tech Stack"
                                        >
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                            </svg>
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="openViewModal({{ $student->id }})"
                                            class="p-1.5 text-slate-500 dark:text-gray-400 hover:text-slate-800 dark:hover:text-gray-200 hover:bg-slate-100 dark:hover:bg-gray-800 rounded-lg transition cursor-pointer"
                                            title="Lihat Detail & Portofolio"
                                        >
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $canManageAccounts ? 8 : 7 }}" class="py-12 text-center text-slate-400 dark:text-gray-500">
                                    Tidak ada data siswa yang cocok dengan pencarian / filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->hasPages())
                <div class="p-4 border-t border-slate-100 dark:border-gray-800">
                    {{ $students->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL TAMBAH AKUN SISWA (SEMUA JURUSAN SMKN 1 BANTUL) --}}
    @if($showCreateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-2xs transition-opacity" wire:click="closeCreateModal"></div>

            <div class="relative bg-white dark:bg-gray-900 rounded-2xl shadow-xl max-w-xl w-full p-6 border border-slate-200 dark:border-gray-700 z-10 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-gray-800">
                    <div>
                        <h3 class="type-card-title-sm text-slate-900 dark:text-gray-50">Tambah Akun Siswa</h3>
                        <p class="text-xs text-slate-500 dark:text-gray-400">Daftarkan akun siswa SMKN 1 Bantul (semua jurusan). Login siswa menggunakan NIS.</p>
                    </div>
                    <button type="button" wire:click="closeCreateModal" class="text-slate-400 hover:text-slate-600 dark:hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="createStudent" class="space-y-4 text-xs">
                    <div>
                        <label class="block font-semibold text-slate-700 dark:text-gray-200 mb-1">Nama Lengkap Siswa <span class="text-rose-500">*</span></label>
                        <input type="text" wire:model="name" placeholder="Contoh: Muhammad Rizky Pratama" class="w-full px-3 py-2 bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        @error('name') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block font-semibold text-slate-700 dark:text-gray-200 mb-1">NIS (Nomor Induk Siswa) <span class="text-rose-500">*</span></label>
                        <input type="text" wire:model="nisn" inputmode="numeric" placeholder="Contoh: 18910" class="w-full px-3 py-2 font-mono bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                        <p class="text-[11px] text-slate-400 dark:text-gray-500 mt-1">Wajib berupa angka. NIS ini digunakan sebagai identitas login siswa.</p>
                        @error('nisn') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    {{-- Pemilih Tingkat, Jurusan & Rombel SMKN 1 Bantul --}}
                    <div class="p-3.5 rounded-xl border border-slate-200/80 dark:border-gray-800 bg-slate-50/70 dark:bg-gray-800/50 space-y-3">
                        <div class="grid grid-cols-3 gap-2.5">
                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-gray-200 mb-1">Tingkat</label>
                                <select wire:model.live="tingkat" class="w-full px-2.5 py-2 border border-slate-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                    @foreach($tingkatOptions as $t)
                                        <option value="{{ $t }}">{{ $t }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-gray-200 mb-1">Jurusan</label>
                                <select wire:model.live="jurusan" class="w-full px-2.5 py-2 border border-slate-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                    @foreach($jurusanMap as $code => $label)
                                        <option value="{{ $code }}">{{ $code }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block font-semibold text-slate-700 dark:text-gray-200 mb-1">Rombel</label>
                                <select wire:model.live="rombel" class="w-full px-2.5 py-2 border border-slate-300 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                    <option value="">(Tunggal)</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                    <option value="3">3</option>
                                    <option value="4">4</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-gray-200 mb-1">Label Kelas / Jurusan <span class="text-rose-500">*</span></label>
                            <input type="text" wire:model="kelas" placeholder="Contoh: XI RPL 1 atau X TKJ 2" class="w-full px-3 py-2 bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            @error('kelas') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <div class="flex items-center justify-between mb-1">
                                <label class="block font-semibold text-slate-700 dark:text-gray-200">Password Awal <span class="text-rose-500">*</span></label>
                                <button type="button" wire:click="generateCreatePassword" class="text-[11px] font-semibold text-sky-600 dark:text-sky-400 hover:underline cursor-pointer">
                                    Buat Acak
                                </button>
                            </div>
                            <input type="{{ $showCreatePasswordPlain ? 'text' : 'password' }}" wire:model="password" placeholder="Minimal 8 karakter" class="w-full px-3 py-2 font-mono bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            @error('password') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-gray-200 mb-1">Email (Opsional)</label>
                            <input type="email" wire:model="email" placeholder="Kosongkan jika belum ada" class="w-full px-3 py-2 bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                            @error('email') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-gray-200 mb-1">Status Aktivasi <span class="text-rose-500">*</span></label>
                            <select wire:model="status" class="w-full px-3 py-2 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100">
                                <option value="inactive">Nonaktif (Menunggu Aktivasi)</option>
                                <option value="active">Aktif (Langsung Bisa Login)</option>
                            </select>
                            @error('status') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block font-semibold text-slate-700 dark:text-gray-200 mb-1">Tag Role Verified Awal (Opsional)</label>
                            <select wire:model="verified_tag" class="w-full px-3 py-2 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100">
                                <option value="">-- Belum ada tag --</option>
                                @foreach($tagPresets as $tag)
                                    <option value="{{ $tag }}">{{ $tag }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100 dark:border-gray-800">
                        <button type="button" wire:click="closeCreateModal" class="px-4 py-2 border border-slate-300 dark:border-gray-700 rounded-lg font-bold text-slate-700 dark:text-gray-200 hover:bg-slate-50 dark:hover:bg-gray-800 cursor-pointer">
                            Batal
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="px-5 py-2 bg-slate-900 dark:bg-sky-600 text-white rounded-lg font-bold hover:bg-slate-800 dark:hover:bg-sky-500 transition shadow-xs disabled:opacity-60 cursor-pointer"
                        >
                            <span wire:loading.remove wire:target="createStudent">Simpan Akun Siswa</span>
                            <span wire:loading wire:target="createStudent">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL RESET PASSWORD SISWA (PEMULIHAN LUPA PASSWORD) --}}
    @if($resetPasswordStudentId && $resetPasswordStudent)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-2xs transition-opacity" wire:click="closeResetPasswordModal"></div>

            <div class="relative bg-white dark:bg-gray-900 rounded-2xl shadow-xl max-w-md w-full p-6 border border-slate-200 dark:border-gray-700 z-10">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-gray-800">
                    <div>
                        <h3 class="type-card-title-sm text-slate-900 dark:text-gray-50">Reset Password Siswa</h3>
                        <p class="text-xs text-slate-500 dark:text-gray-400 notranslate" translate="no">
                            {{ $resetPasswordStudent->name }} · {{ $resetPasswordStudent->kelas ?: '-' }} (NIS: {{ $resetPasswordStudent->nisn ?: '-' }})
                        </p>
                    </div>
                    <button type="button" wire:click="closeResetPasswordModal" class="text-slate-400 hover:text-slate-600 dark:hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="mb-4 p-3 rounded-xl border border-amber-200 dark:border-amber-500/30 bg-amber-50/80 dark:bg-amber-500/10 text-xs text-amber-900 dark:text-amber-200 leading-relaxed">
                    Pastikan Anda sudah memverifikasi Kartu Pelajar SMKN 1 Bantul pemilik akun. Setelah direset, sesi login lama langsung diputus, blokir login dibuka, dan siswa diminta mengganti password setelah masuk.
                </div>

                <form wire:submit="resetStudentPassword" class="space-y-4 text-xs">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block font-semibold text-slate-700 dark:text-gray-200">Password Baru Sementara <span class="text-rose-500">*</span></label>
                            <button type="button" wire:click="generateResetPassword" class="text-[11px] font-semibold text-sky-600 dark:text-sky-400 hover:underline cursor-pointer">
                                Buat Acak
                            </button>
                        </div>
                        <div class="flex items-center gap-2" x-data="{ copied: false }">
                            <input
                                type="{{ $showResetPasswordPlain ? 'text' : 'password' }}"
                                wire:model="resetPassword"
                                placeholder="Minimal 8 karakter"
                                class="flex-1 px-3 py-2 font-mono bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none"
                            >
                            <button
                                type="button"
                                @click="if ($wire.resetPassword) { navigator.clipboard.writeText($wire.resetPassword); copied = true; setTimeout(() => copied = false, 2000); }"
                                class="px-3 py-2 rounded-lg border border-slate-300 dark:border-gray-700 bg-slate-50 dark:bg-gray-800 text-slate-700 dark:text-gray-200 font-semibold hover:bg-slate-100 dark:hover:bg-gray-700 transition cursor-pointer shrink-0"
                            >
                                <span x-show="!copied">Salin</span>
                                <span x-show="copied" style="display: none;">Tersalin</span>
                            </button>
                        </div>
                        @error('resetPassword') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100 dark:border-gray-800">
                        <button type="button" wire:click="closeResetPasswordModal" class="px-4 py-2 border border-slate-300 dark:border-gray-700 rounded-lg font-bold text-slate-700 dark:text-gray-200 hover:bg-slate-50 dark:hover:bg-gray-800 cursor-pointer">
                            Batal
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="px-5 py-2 bg-amber-600 hover:bg-amber-700 text-white rounded-lg font-bold transition shadow-xs disabled:opacity-60 cursor-pointer"
                        >
                            <span wire:loading.remove wire:target="resetStudentPassword">Simpan Password Baru</span>
                            <span wire:loading wire:target="resetStudentPassword">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL KELOLA TAG ROLE VERIFIED SISWA (BERI & CABUT TAG) --}}
    @if($editingTagStudentId)
        @php
            $targetStudent = \App\Models\User::find($editingTagStudentId);
            $currentTags = $targetStudent?->verified_tags_list ?? [];
        @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-2xs transition-opacity" wire:click="closeTagModal"></div>

            <div class="relative bg-white dark:bg-gray-900 rounded-2xl shadow-xl max-w-lg w-full p-6 border border-slate-200 dark:border-gray-700 z-10">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-gray-800">
                    <div>
                        <h3 class="type-card-title-sm text-slate-900 dark:text-gray-50">Kelola Tag Role Verified Siswa</h3>
                        <p class="text-xs text-slate-500 dark:text-gray-400">Siswa: <strong class="text-slate-800 dark:text-gray-100 notranslate" translate="no">{{ $targetStudent?->name }}</strong> ({{ $targetStudent?->kelas ?: '-' }})</p>
                    </div>
                    <button type="button" wire:click="closeTagModal" class="text-slate-400 hover:text-slate-600 dark:hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                {{-- Tag Terverifikasi Saat Ini --}}
                <div class="mb-5">
                    <div class="flex items-center justify-between mb-2">
                        <label class="text-xs font-bold text-slate-800 dark:text-gray-100 uppercase tracking-wider">
                            Tag Terverifikasi Saat Ini ({{ count($currentTags) }})
                        </label>
                        <span class="text-[11px] text-slate-400 dark:text-gray-500">Klik "Cabut" untuk menghapus tag</span>
                    </div>

                    @if(count($currentTags) > 0)
                        <div class="flex flex-wrap gap-2 p-3 bg-slate-50 dark:bg-gray-800 border border-slate-200/80 dark:border-gray-700 rounded-xl">
                            @foreach($currentTags as $tag)
                                <span class="inline-flex items-center gap-1.5 pl-3 pr-2 py-1 rounded-lg text-xs font-bold bg-emerald-100 dark:bg-emerald-500/20 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30">
                                    <span class="inline-flex items-center gap-1"><svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> {{ $tag }}</span>
                                    <button
                                        type="button"
                                        wire:click="revokeTag({{ $targetStudent->id }}, '{{ $tag }}')"
                                        class="inline-flex items-center gap-0.5 px-1.5 py-0.5 text-[10px] font-bold text-rose-700 dark:text-rose-300 bg-white dark:bg-gray-900 hover:bg-rose-50 dark:hover:bg-rose-500/20 border border-rose-200 dark:border-rose-500/30 rounded transition cursor-pointer"
                                        title="Cabut tag {{ $tag }}"
                                    >
                                        Cabut &times;
                                    </button>
                                </span>
                            @endforeach
                        </div>
                    @else
                        <div class="p-4 bg-slate-50 dark:bg-gray-800 border border-slate-200/80 dark:border-gray-700 rounded-xl text-center text-xs text-slate-400 dark:text-gray-500">
                            Siswa ini belum memiliki tag keahlian terverifikasi.
                        </div>
                    @endif
                </div>

                {{-- Berikan Tag Tambahan --}}
                <div>
                    <label class="text-xs font-bold text-slate-800 dark:text-gray-100 uppercase tracking-wider block mb-1">
                        Berikan Tag Keahlian Baru
                    </label>
                    <p class="text-xs text-slate-500 dark:text-gray-400 mb-3">
                        Klik tag di bawah ini untuk memberikannya ke akun siswa. Satu akun dapat memiliki lebih dari satu tag:
                    </p>

                    <div class="flex flex-wrap gap-1.5 max-h-48 overflow-y-auto p-1 mb-2">
                        @foreach($tagPresets as $tag)
                            @php
                                $alreadyHas = in_array($tag, $currentTags, true);
                            @endphp
                            @if(!$alreadyHas)
                                <button
                                    type="button"
                                    wire:click="giveTag({{ $targetStudent->id }}, '{{ $tag }}')"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg text-xs font-bold bg-white dark:bg-gray-800 border border-slate-200 dark:border-gray-700 text-slate-700 dark:text-gray-200 hover:border-sky-400 hover:bg-sky-50 dark:hover:bg-sky-500/20 hover:text-sky-700 dark:hover:text-sky-300 transition cursor-pointer"
                                >
                                    <span class="text-sky-600 dark:text-sky-400 font-bold">+</span>
                                    <span>{{ $tag }}</span>
                                </button>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-bold bg-slate-100 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 text-slate-400 dark:text-gray-500 opacity-60 cursor-not-allowed">
                                    <span class="inline-flex items-center gap-1"><svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> {{ $tag }}</span>
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center justify-end pt-4 border-t border-slate-100 dark:border-gray-800 mt-5">
                    <button
                        type="button"
                        wire:click="closeTagModal"
                        class="px-5 py-2 bg-slate-900 dark:bg-sky-600 text-white rounded-lg text-xs font-bold hover:bg-slate-800 dark:hover:bg-sky-500 transition shadow-xs cursor-pointer"
                    >
                        Selesai
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- MODAL ATUR TECH STACK SISWA (ADMIN, GURU, MODERATOR) --}}
    @if($editingTechStudentId)
        @php
            $targetTechStudent = \App\Models\User::find($editingTechStudentId);
            $currentTechs = \App\Models\User::parseCommaList($techStack);
            $techPresets = ['PHP', 'Laravel', 'Tailwind CSS', 'JavaScript', 'Vue.js', 'MySQL', 'Flutter', 'Figma', 'Python', 'Git', 'Docker'];
        @endphp
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-2xs transition-opacity" wire:click="closeTechStackModal"></div>

            <div class="relative bg-white dark:bg-gray-900 rounded-2xl shadow-xl max-w-lg w-full p-6 border border-slate-200 dark:border-gray-700 z-10 max-h-[90vh] overflow-y-auto">
                <div class="flex items-center justify-between mb-4 pb-3 border-b border-slate-100 dark:border-gray-800">
                    <div>
                        <h3 class="type-card-title-sm text-slate-900 dark:text-gray-50">Atur Tech Stack Siswa</h3>
                        <p class="text-xs text-slate-500 dark:text-gray-400">Siswa: <strong class="text-slate-800 dark:text-gray-100 notranslate" translate="no">{{ $targetTechStudent?->name }}</strong> ({{ $targetTechStudent?->kelas ?? '-' }})</p>
                    </div>
                    <button type="button" wire:click="closeTechStackModal" class="text-slate-400 hover:text-slate-600 dark:hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="saveTechStack" class="space-y-4 text-xs">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block font-semibold text-slate-700 dark:text-gray-200">Keahlian / Tech Stack</label>
                            <span class="text-[10px] text-slate-400">{{ count($currentTechs) }}/{{ \App\Models\User::MAX_TECH_STACK }} item</span>
                        </div>
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="techStack"
                            maxlength="255"
                            placeholder="Contoh: Laravel, Tailwind CSS, Vue.js, Figma, Git"
                            class="w-full px-3 py-2 bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none"
                        >
                        <p class="text-[11px] text-slate-400 dark:text-gray-500 mt-1">Pisahkan dengan koma. Maksimal 5 item, bebas dari nama role/prospek karir.</p>
                        @error('techStack') <p class="text-rose-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="p-3 bg-slate-50 dark:bg-gray-800 border border-slate-200/80 dark:border-gray-700 rounded-xl">
                        <p class="text-[10px] font-semibold text-slate-500 dark:text-gray-400 uppercase tracking-wider mb-2">Pratinjau Badge</p>
                        @if(count($currentTechs) > 0)
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($currentTechs as $tech)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-sky-50 dark:bg-sky-500/20 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-500/30">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-[11px] text-slate-400 italic">Belum ada tech stack.</p>
                        @endif
                    </div>

                    <div>
                        <p class="text-[10px] font-semibold text-slate-500 dark:text-gray-400 uppercase tracking-wider mb-2">Pilihan Cepat</p>
                        <div class="flex flex-wrap gap-1">
                            @foreach($techPresets as $preset)
                                <button
                                    type="button"
                                    wire:click="addTechStackPreset('{{ $preset }}')"
                                    class="px-2 py-0.5 rounded text-[10px] bg-white dark:bg-gray-800 hover:bg-sky-50 dark:hover:bg-sky-500/20 hover:text-sky-700 dark:hover:text-sky-300 text-slate-600 dark:text-gray-300 border border-slate-200 dark:border-gray-700 transition cursor-pointer"
                                >
                                    + {{ $preset }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-slate-100 dark:border-gray-800">
                        <button type="button" wire:click="closeTechStackModal" class="px-4 py-2 border border-slate-300 dark:border-gray-700 rounded-lg font-bold text-slate-700 dark:text-gray-200 hover:bg-slate-50 dark:hover:bg-gray-800 cursor-pointer">
                            Batal
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="px-5 py-2 bg-slate-900 dark:bg-sky-600 text-white rounded-lg font-bold hover:bg-slate-800 dark:hover:bg-sky-500 transition shadow-xs disabled:opacity-60 cursor-pointer"
                        >
                            <span wire:loading.remove wire:target="saveTechStack">Simpan Tech Stack</span>
                            <span wire:loading wire:target="saveTechStack">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    {{-- MODAL DETAIL SISWA & PORTOFOLIO (PRIVACY-SAFE) --}}
    @if($viewingStudentId && $viewingStudent)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-2xs transition-opacity" wire:click="closeViewModal"></div>

            <div class="relative bg-white dark:bg-gray-900 rounded-2xl shadow-xl max-w-2xl w-full max-h-[85vh] flex flex-col border border-slate-200 dark:border-gray-700 z-10 overflow-hidden">
                <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200 dark:border-gray-800 bg-slate-50 dark:bg-gray-800/50">
                    <div>
                        <h3 class="type-card-title-sm text-slate-900 dark:text-gray-50">Profil & Portofolio Siswa</h3>
                        <p class="text-xs text-slate-500 dark:text-gray-400">Informasi akademik & kurasi karya</p>
                    </div>
                    <button type="button" wire:click="closeViewModal" class="text-slate-400 hover:text-slate-600 dark:hover:text-gray-200">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="p-6 overflow-y-auto space-y-6">
                    {{-- Student Header Info --}}
                    <div class="flex items-start gap-4">
                        @if($viewingStudent->photo_url)
                            <img src="{{ $viewingStudent->photo_url }}" class="w-14 h-14 {{ $viewingStudent->photoFrameClass() }} object-cover border border-slate-200 dark:border-gray-700 flex-shrink-0">
                        @else
                            <div class="w-14 h-14 {{ $viewingStudent->photoFrameClass() }} bg-slate-200 dark:bg-gray-800 text-slate-600 dark:text-gray-300 font-bold text-lg flex items-center justify-center flex-shrink-0">
                                {{ $viewingStudent->initials() }}
                            </div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h4 class="type-card-title text-slate-900 dark:text-gray-50 notranslate" translate="no">{{ $viewingStudent->name }}</h4>
                                <span @class([
                                    'inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold border',
                                    'bg-emerald-50 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border-emerald-200 dark:border-emerald-500/30' => $viewingStudent->status === 'active',
                                    'bg-amber-50 dark:bg-amber-500/15 text-amber-800 dark:text-amber-300 border-amber-200 dark:border-amber-500/30' => $viewingStudent->status !== 'active',
                                ])>
                                    {{ $viewingStudent->status === 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                                @if($viewingStudent->isModerator())
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30">
                                        Moderator
                                    </span>
                                @endif
                            </div>
                            <p class="text-xs text-slate-500 dark:text-gray-400 mt-0.5">
                                {{ $viewingStudent->kelas ?: '-' }} • NIS: {{ $viewingStudent->nisn ?: '-' }}
                            </p>
                            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                                @forelse($viewingStudent->verified_tags_list as $tag)
                                    <x-verified-tag-badge :tag="$tag" size="xs" />
                                @empty
                                    <span class="text-xs text-slate-400 dark:text-gray-500 italic">Belum ada role terverifikasi</span>
                                @endforelse
                                <a
                                    href="{{ $viewingStudent->profil_url }}"
                                    target="_blank"
                                    class="inline-flex items-center gap-1 text-xs font-semibold text-sky-600 dark:text-sky-400 hover:underline ml-2"
                                >
                                    Buka Profil Publik ↗
                                </a>
                            </div>
                            @if(count($viewingStudent->keahlian_list) > 0)
                                <div class="flex flex-wrap items-center gap-1 mt-2">
                                    <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 mr-1">Tech Stack:</span>
                                    @foreach($viewingStudent->keahlian_list as $tech)
                                        <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 border border-sky-200 dark:border-sky-500/30">
                                            {{ $tech }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Bio --}}
                    @if($viewingStudent->bio)
                        <div class="p-3.5 bg-slate-50 dark:bg-gray-800 rounded-xl border border-slate-200/80 dark:border-gray-700 text-xs">
                            <p class="text-slate-600 dark:text-gray-300 leading-relaxed">{{ $viewingStudent->bio }}</p>
                        </div>
                    @endif

                    {{-- Daftar Karya --}}
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h5 class="text-xs font-bold text-slate-900 dark:text-gray-50 uppercase tracking-wider">
                                Daftar Karya ({{ $viewingStudent->karyaSiswas->count() }})
                            </h5>
                            @php
                                $hasReview = $viewingStudent->karyaSiswas->where('status', 'review')->count() > 0;
                            @endphp
                            @if($hasReview)
                                <a
                                    href="{{ route('karya-siswa.verifikasi', ['userId' => $viewingStudent->id]) }}"
                                    wire:navigate
                                    class="text-xs font-bold text-amber-700 dark:text-amber-400 hover:text-amber-900 underline flex items-center gap-1"
                                >
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/></svg>
                                    <span>Verifikasi Karya Menunggu Review</span>
                                </a>
                            @endif
                        </div>

                        <div class="space-y-2">
                            @forelse($viewingStudent->karyaSiswas as $karya)
                                <div class="p-3 border border-slate-200 dark:border-gray-700 rounded-xl flex items-center justify-between gap-3 text-xs bg-white dark:bg-gray-800/70">
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-900 dark:text-gray-100 truncate">{{ $karya->judul }}</p>
                                        <p class="text-[11px] text-slate-500 dark:text-gray-400">{{ ucfirst($karya->kategori ?? 'Umum') }} • {{ $karya->tahun ?? '-' }}</p>
                                    </div>
                                    <div class="flex items-center gap-2 flex-shrink-0">
                                        @if($karya->status === 'published')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-50 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30">
                                                Published
                                            </span>
                                        @elseif($karya->status === 'review')
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-50 dark:bg-amber-500/20 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30">
                                                Review
                                            </span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-slate-100 dark:bg-gray-700 text-slate-600 dark:text-gray-300">
                                                Draft
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-slate-400 dark:text-gray-500 italic py-2">Siswa belum memiliki karya.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="px-6 py-3 border-t border-slate-200 dark:border-gray-800 bg-slate-50 dark:bg-gray-800/50 flex items-center justify-end">
                    <button type="button" wire:click="closeViewModal" class="px-4 py-2 border border-slate-300 dark:border-gray-700 rounded-lg text-xs font-bold text-slate-700 dark:text-gray-200 hover:bg-slate-100 dark:hover:bg-gray-800 cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
