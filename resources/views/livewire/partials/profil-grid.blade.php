{{-- Grid Profil Siswa Asli (35 Akun Siswa RPL dari Database) - Format 3 Kolom Sesuai Screenshot --}}
@php
    $avatarPalettes = [
        'bg-emerald-500/10 text-emerald-400 border-emerald-500/20 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30',
        'bg-sky-500/10 text-sky-400 border-sky-500/20 dark:bg-sky-500/15 dark:text-sky-300 dark:border-sky-500/30',
        'bg-amber-500/10 text-amber-400 border-amber-500/20 dark:bg-amber-500/15 dark:text-amber-300 dark:border-amber-500/30',
        'bg-indigo-500/10 text-indigo-400 border-indigo-500/20 dark:bg-indigo-500/15 dark:text-indigo-300 dark:border-indigo-500/30',
        'bg-teal-500/10 text-teal-400 border-teal-500/20 dark:bg-teal-500/15 dark:text-teal-300 dark:border-teal-500/30',
        'bg-rose-500/10 text-rose-400 border-rose-500/20 dark:bg-rose-500/15 dark:text-rose-300 dark:border-rose-500/30',
    ];
@endphp

<div class="space-y-6">
    {{-- Filter Bar Profil Siswa --}}
    <div class="flex flex-wrap items-center justify-start gap-2">
        <button
            type="button"
            wire:click="$set('filterProfil', '')"
            class="px-3.5 py-1.5 rounded-lg text-xs font-bold border transition-colors cursor-pointer {{ $filterProfil === '' ? 'bg-sky-600 text-white border-sky-600 shadow-xs dark:bg-sky-600 dark:border-sky-600 dark:text-white' : 'morph-sweep morph-chip bg-white dark:bg-gray-900 text-slate-600 dark:text-gray-300 border-slate-200 dark:border-gray-800' }}"
        >
            {{ __('Semua Siswa') }} ({{ $totalSiswasCount }})
        </button>

        @if($siswaWithKaryaCount > 0)
            <button
                type="button"
                wire:click="$set('filterProfil', 'with_karya')"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs font-bold border transition-colors cursor-pointer {{ $filterProfil === 'with_karya' ? 'bg-sky-600 text-white border-sky-600 shadow-xs dark:bg-sky-600 dark:border-sky-600 dark:text-white' : 'morph-sweep morph-chip bg-white dark:bg-gray-900 text-slate-600 dark:text-gray-300 border-slate-200 dark:border-gray-800' }}"
            >
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                <span>{{ __('Memiliki Karya') }} ({{ $siswaWithKaryaCount }})</span>
            </button>
        @endif

        @foreach($availableSkills as $skill)
            <button
                type="button"
                wire:click="$set('filterProfil', '{{ $skill }}')"
                class="px-3.5 py-1.5 rounded-lg text-xs font-bold border transition-colors cursor-pointer {{ $filterProfil === $skill ? 'bg-sky-600 text-white border-sky-600 shadow-xs dark:bg-sky-600 dark:border-sky-600 dark:text-white' : 'morph-sweep morph-chip bg-white dark:bg-gray-900 text-slate-600 dark:text-gray-300 border-slate-200 dark:border-gray-800' }}"
            >
                {{ $skill }}
            </button>
        @endforeach

        @if($search !== '' || $filterProfil !== '')
            <button
                type="button"
                wire:click="resetFilters"
                class="ml-auto inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-rose-600 dark:text-rose-400 hover:underline cursor-pointer sm:ml-0"
            >
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span>{{ __('Reset Filter') }}</span>
            </button>
        @endif
    </div>

    @if($siswas->isEmpty())
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-slate-200 dark:border-gray-800 p-12 text-center">
            <div class="w-11 h-11 rounded-lg bg-slate-100 dark:bg-gray-800 text-slate-500 dark:text-gray-400 flex items-center justify-center mx-auto mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <h3 class="type-card-title-xs text-slate-900 dark:text-gray-100">{{ __('Tidak ada profil siswa yang cocok') }}</h3>
            <p class="text-xs text-slate-500 dark:text-gray-400 mt-1">{{ __('Coba cari dengan nama siswa, keahlian, atau kata kunci lain.') }}</p>
            <button
                type="button"
                wire:click="resetFilters"
                class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold bg-slate-900 dark:bg-sky-600 text-white hover:opacity-90 transition cursor-pointer"
            >
                {{ __('Tampilkan Semua Siswa') }}
            </button>
        </div>
    @else
        @php
            $profilPerFrame = 6;
            $profilFrames = $siswas->chunk($profilPerFrame);
            $profilTotal = $siswas->count();
        @endphp

        <div
            x-data="{ frame: 0, totalFrames: {{ $profilFrames->count() }} }"
            wire:key="profil-frames-{{ md5($search.'|'.$filterProfil.'|'.$profilTotal) }}"
            class="space-y-5"
        >
            @foreach($profilFrames as $frameIndex => $frameSiswas)
                <div
                    x-show="frame === {{ $frameIndex }}"
                    @if(!$loop->first) style="display: none" @endif
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 translate-x-2"
                    x-transition:enter-end="opacity-100 translate-x-0"
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 text-left"
                >
                    @foreach($frameSiswas as $siswa)
                @php
                    $palette = $avatarPalettes[$siswa->id % count($avatarPalettes)];

                    // Kreator proyek: judul karya (milik sendiri + tim), maks 6 baris.
                    $projects = $siswa->karyaSiswas
                        ->pluck('judul')
                        ->filter()
                        ->unique()
                        ->take(6)
                        ->values();

                    // Skill saat hover: pakai tech stack, fallback ke teknologi karya.
                    $skills = array_slice($siswa->keahlian_list, 0, 5);
                    if (count($skills) === 0) {
                        $skills = $siswa->karyaSiswas
                            ->flatMap(fn ($k) => is_array($k->teknologi) ? $k->teknologi : [])
                            ->unique()
                            ->take(5)
                            ->values()
                            ->all();
                    }
                @endphp

                <a
                    href="{{ $siswa->profil_url }}"
                    class="card-profile group relative flex h-[320px] w-full flex-col items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-white px-5 py-6 text-center transition-colors duration-200 hover:border-sky-500/70 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-sky-500 focus-visible:ring-offset-2 dark:border-gray-800 dark:bg-gray-900 dark:hover:border-sky-500/60 dark:focus-visible:ring-offset-gray-950"
                    aria-label="{{ __('Lihat profil') }} {{ $siswa->name }}"
                >
                    @if($siswa->isModerator())
                        <x-moderator-badge size="xs" class="absolute right-3 top-3 z-20" />
                    @endif

                    {{-- Foto Profil --}}
                    <div class="card-photo mb-3 h-20 w-20 shrink-0 overflow-hidden border transition-transform duration-300 group-hover:scale-105 {{ $siswa->photo_url ? 'border-slate-200 bg-slate-100 dark:border-gray-700 dark:bg-gray-800' : $palette }} {{ $siswa->photoFrameClass() }} flex items-center justify-center text-lg font-bold">
                        @if($siswa->photo_url)
                            <img
                                src="{{ $siswa->photo_url }}"
                                alt="{{ $siswa->name }}"
                                width="80"
                                height="80"
                                class="h-full w-full object-cover"
                                loading="lazy"
                            >
                        @else
                            {{ $siswa->initials() }}
                        @endif
                    </div>

                    {{-- Nama akun (bukan username) --}}
                    <h3 class="card-title line-clamp-2 text-sm font-semibold text-slate-900 dark:text-gray-50" title="{{ $siswa->name }}">
                        {{ $siswa->name }}
                    </h3>

                    {{-- Kreator proyek (maks 6 baris); fallback: Siswa RPL --}}
                    <div class="card-projects mt-2 w-full space-y-0.5">
                        @forelse($projects as $judul)
                            <p class="line-clamp-1 text-[11px] leading-snug text-slate-500 dark:text-gray-400" title="{{ $judul }}">{{ $judul }}</p>
                        @empty
                            <p class="text-[11px] leading-snug text-slate-500 dark:text-gray-400">{{ __('Siswa RPL') }}</p>
                        @endforelse
                    </div>

                    {{-- Reveal saat hover: Skill (tech stack) + Lihat Profil --}}
                    <div class="pointer-events-none absolute inset-x-0 bottom-0 z-10 flex translate-y-3 flex-col items-center gap-2 bg-gradient-to-t from-white via-white to-transparent px-5 pb-5 pt-10 opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100 dark:from-gray-900 dark:via-gray-900">
                        @if(count($skills) > 0)
                            <div class="flex flex-wrap justify-center gap-1.5">
                                @foreach($skills as $skill)
                                    <span class="rounded-md border border-slate-200 bg-white/80 px-2 py-0.5 text-[10px] font-medium text-slate-600 dark:border-gray-700 dark:bg-gray-900/80 dark:text-gray-300">
                                        {{ $skill }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                        <span class="inline-flex items-center gap-1 text-xs font-semibold text-sky-600 dark:text-sky-400">
                            {{ __('Lihat Profil') }}
                            <svg class="h-3.5 w-3.5 transition-transform duration-200 group-hover:translate-x-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    </div>
                </a>
                    @endforeach
                </div>
            @endforeach

            @if($profilFrames->count() > 1)
                <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-1">
                    <p class="text-[11px] text-slate-500 dark:text-gray-400">
                        {{ __('Menampilkan') }}
                        <span x-text="(frame * {{ $profilPerFrame }}) + 1"></span>–<span x-text="Math.min((frame + 1) * {{ $profilPerFrame }}, {{ $profilTotal }})"></span>
                        {{ __('dari') }} {{ $profilTotal }} {{ __('siswa') }}
                    </p>
                    <div class="flex items-center gap-2">
                        <button
                            type="button"
                            @click="frame = Math.max(0, frame - 1)"
                            :disabled="frame === 0"
                            :class="frame === 0 ? 'opacity-40 cursor-not-allowed' : 'hover:border-sky-400 hover:text-sky-700 dark:hover:text-sky-300'"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-white dark:bg-gray-900 text-slate-600 dark:text-gray-300 border border-slate-200 dark:border-gray-800 transition cursor-pointer"
                            aria-label="{{ __('Geser ke kiri') }}"
                        >
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                            <span>{{ __('Sebelumnya') }}</span>
                        </button>

                        <span class="min-w-14 text-center text-xs font-semibold text-slate-600 dark:text-gray-300 tabular-nums" x-text="`${frame + 1} / ${totalFrames}`"></span>

                        <button
                            type="button"
                            @click="frame = Math.min(totalFrames - 1, frame + 1)"
                            :disabled="frame === totalFrames - 1"
                            :class="frame === totalFrames - 1 ? 'opacity-40 cursor-not-allowed' : 'hover:border-sky-400 hover:text-sky-700 dark:hover:text-sky-300'"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold bg-white dark:bg-gray-900 text-slate-600 dark:text-gray-300 border border-slate-200 dark:border-gray-800 transition cursor-pointer"
                            aria-label="{{ __('Geser ke kanan') }}"
                        >
                            <span>{{ __('Berikutnya') }}</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    @endif
</div>
