{{-- Grid Profil Siswa Asli (35 Akun Siswa RPL dari Database) - Format 3 Kolom Sesuai Screenshot --}}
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
            $profilPerFrame = 8;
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
                    class="grid grid-cols-1 gap-6 text-left sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4"
                >
                    @foreach($frameSiswas as $siswa)
                @php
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
                    style="--card-accent: {{ $globalSettings->primary_color_style }};"
                    class="card-profile group relative flex h-[300px] w-full max-w-[250px] flex-col items-center justify-center justify-self-center overflow-hidden rounded-[5px] border-2 border-[color:var(--card-accent)] bg-[#0f172a] px-4 text-center shadow-[4px_4px_0_0_var(--card-accent)] transition-transform duration-200 hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[color:var(--card-accent)] focus-visible:ring-offset-2 focus-visible:ring-offset-slate-100 dark:bg-[#0b1220] dark:focus-visible:ring-offset-gray-950"
                    aria-label="{{ __('Lihat profil') }} {{ $siswa->name }}"
                >
                    @if($siswa->isModerator())
                        <x-moderator-badge size="xs" class="absolute right-2 top-2 z-20" />
                    @endif

                    {{-- Foto Profil --}}
                    <div class="card-photo mb-2.5 flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-full border-2 border-[color:var(--card-accent)] bg-slate-800 text-xl font-bold text-white transition-transform duration-300 ease-out hover:scale-110 hover:-translate-y-1">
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
                    <h3 class="card-title line-clamp-1 text-[19px] font-normal leading-tight text-[#fefefe]" title="{{ $siswa->name }}">
                        {{ $siswa->name }}
                    </h3>

                    {{-- Kreator proyek (maks 6 baris); fallback: Siswa RPL --}}
                    <div class="card-projects mt-1 w-full space-y-px">
                        @forelse($projects as $judul)
                            <p class="line-clamp-1 text-[12px] leading-snug text-[#9aa4b2]" title="{{ $judul }}">{{ $judul }}</p>
                        @empty
                            <p class="text-[12px] leading-snug text-[#9aa4b2]">{{ __('Siswa RPL') }}</p>
                        @endforelse
                    </div>

                    {{-- Reveal saat hover: Skill (tech stack) + Lihat Profil --}}
                    <div class="pointer-events-none mt-0 flex max-h-0 w-full flex-col items-center overflow-hidden opacity-0 transition-all duration-500 group-hover:mt-3 group-hover:max-h-40 group-hover:opacity-100">
                        @if(count($skills) > 0)
                            <div class="flex flex-wrap justify-center gap-1">
                                @foreach($skills as $skill)
                                    <span class="rounded border border-white/15 bg-white/5 px-2 py-0.5 text-[11px] font-medium text-[#cbd5e1]">
                                        {{ $skill }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                        <span class="mt-1.5 inline-flex items-center gap-1 text-[12px] font-semibold text-[color:var(--card-accent)]">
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
