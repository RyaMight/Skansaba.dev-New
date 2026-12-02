{{-- Grid Karya Siswa: kartu showcase minimalis (cover, kategori, judul, deskripsi). --}}
<div class="space-y-6">
    {{-- Filter Tipe Karya & Kategori: urutan (sort) ada di header. --}}
    <div class="space-y-3">
        {{-- Segmented Filter Tipe Karya (Semua / Personal / Team) --}}
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="inline-flex items-center p-1 rounded-xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 shadow-2xs" role="group" aria-label="{{ __('Filter tipe karya') }}">
                <button
                    type="button"
                    wire:click="$set('filterTipe', '')"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors cursor-pointer {{ $filterTipe === '' ? 'bg-sky-600 text-white shadow-xs' : 'text-slate-600 dark:text-gray-300 hover:text-slate-900 dark:hover:text-white' }}"
                >
                    {{ __('Semua') }} ({{ $publishedTipeCounts['all'] ?? $totalKaryaCount }})
                </button>
                <button
                    type="button"
                    wire:click="$set('filterTipe', 'personal')"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors cursor-pointer {{ $filterTipe === 'personal' ? 'bg-sky-600 text-white shadow-xs' : 'text-slate-600 dark:text-gray-300 hover:text-slate-900 dark:hover:text-white' }}"
                >
                    {{ __('Personal') }} ({{ $publishedTipeCounts['personal'] ?? 0 }})
                </button>
                <button
                    type="button"
                    wire:click="$set('filterTipe', 'team')"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors cursor-pointer {{ $filterTipe === 'team' ? 'bg-sky-600 text-white shadow-xs' : 'text-slate-600 dark:text-gray-300 hover:text-slate-900 dark:hover:text-white' }}"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>{{ __('Team') }} ({{ $publishedTipeCounts['team'] ?? 0 }})</span>
                </button>
            </div>

            @if($categories->isEmpty() && ($search !== '' || $filterTipe !== ''))
                <button
                    type="button"
                    wire:click="resetFilters"
                    class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-rose-600 dark:text-rose-400 hover:underline cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <span>{{ __('Reset Filter') }}</span>
                </button>
            @endif
        </div>

        {{-- Filter Kategori --}}
        @if($categories->isNotEmpty())
            <div class="flex flex-wrap items-center justify-start gap-2">
                <button
                    type="button"
                    wire:click="$set('filterKategori', '')"
                    class="px-3.5 py-1.5 rounded-lg text-sm font-bold border transition-colors cursor-pointer {{ $filterKategori === '' ? 'bg-sky-600 text-white border-sky-600 shadow-xs dark:bg-sky-600 dark:border-sky-600 dark:text-white' : 'morph-sweep morph-chip bg-white dark:bg-gray-900 text-slate-600 dark:text-gray-300 border-slate-200 dark:border-gray-800' }}"
                >
                    {{ __('Semua Kategori') }}
                </button>
                @foreach($categories as $cat)
                    <button
                        type="button"
                        wire:click="$set('filterKategori', '{{ $cat }}')"
                        class="px-3.5 py-1.5 rounded-lg text-sm font-bold border transition-colors cursor-pointer {{ $filterKategori === $cat ? 'bg-sky-600 text-white border-sky-600 shadow-xs dark:bg-sky-600 dark:border-sky-600 dark:text-white' : 'morph-sweep morph-chip bg-white dark:bg-gray-900 text-slate-600 dark:text-gray-300 border-slate-200 dark:border-gray-800' }}"
                    >
                        {{ __(ucfirst($cat)) }}
                    </button>
                @endforeach

                @if($search !== '' || $filterKategori !== '' || $filterTipe !== '')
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
        @endif
    </div>

    @if($karyas->isEmpty())
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-slate-200 dark:border-gray-800 p-12 text-center">
            <div class="w-11 h-11 rounded-lg bg-slate-100 dark:bg-gray-800 text-slate-500 dark:text-gray-400 flex items-center justify-center mx-auto mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                </svg>
            </div>
            <h3 class="type-card-title-xs text-slate-900 dark:text-gray-100">{{ __('Tidak ada karya siswa yang cocok') }}</h3>
            <p class="text-xs text-slate-500 dark:text-gray-400 mt-1">{{ __('Coba gunakan kata kunci pencarian atau pilih kategori lain.') }}</p>
            <button
                type="button"
                wire:click="resetFilters"
                class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold bg-slate-900 dark:bg-sky-600 text-white hover:opacity-90 transition cursor-pointer"
            >
                {{ __('Tampilkan Semua Karya') }}
            </button>
        </div>
    @else
        <div class="columns-1 sm:columns-2 lg:columns-3 gap-5">
            @foreach($karyas as $item)
                @php
                    $kategori = $item->kategori ?: 'Rekayasa Perangkat Lunak';
                    $kategoriLower = strtolower((string) $item->kategori);
                    $deskripsi = $item->deskripsi_singkat ?: $item->deskripsi_excerpt;
                    $coverAspect = $loop->index % 3 === 1 ? 'aspect-[4/3]' : 'aspect-[16/9]';
                    $iconPaths = match (true) {
                        str_contains($kategoriLower, 'mobile') => '<rect x="6" y="2" width="12" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/>',
                        str_contains($kategoriLower, 'game') => '<path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
                        str_contains($kategoriLower, 'ai') => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
                        str_contains($kategoriLower, 'iot') => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/>',
                        default => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>',
                    };
                @endphp

                <article class="group relative mb-5 break-inside-avoid overflow-hidden rounded-2xl border border-slate-200/90 bg-white transition-colors duration-150 hover:border-sky-500/60 dark:border-gray-800 dark:bg-gray-900 dark:hover:border-sky-500/50">
                    {{-- Seluruh kartu bisa diklik tanpa link bersarang. --}}
                    <a
                        href="{{ route('karya.detail', $item->id) }}"
                        class="absolute inset-0 z-10 rounded-2xl focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-sky-500"
                        aria-label="{{ __('Detail') }}: {{ $item->judul }}"
                    ></a>

                    <div class="relative {{ $coverAspect }} overflow-hidden bg-slate-100 dark:bg-[#0f1626]">
                        @if($item->gambar_url)
                            <img
                                src="{{ $item->gambar_url }}"
                                alt=""
                                width="800"
                                height="500"
                                loading="lazy"
                                class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 motion-reduce:transition-none group-hover:scale-[1.03] motion-reduce:group-hover:scale-100"
                            >
                            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent"></div>
                        @else
                            {{-- Cover fallback: pola titik + ikon kategori + slug aplikasi. --}}
                            <svg class="absolute inset-0 h-full w-full text-slate-300 dark:text-gray-700/60" aria-hidden="true">
                                <defs>
                                    <pattern id="karya-dots-{{ $item->id }}" width="18" height="18" patternUnits="userSpaceOnUse">
                                        <circle cx="1" cy="1" r="1" fill="currentColor"/>
                                    </pattern>
                                </defs>
                                <rect width="100%" height="100%" fill="url(#karya-dots-{{ $item->id }})"/>
                            </svg>
                            <div class="relative flex h-full flex-col items-center justify-center gap-2.5 px-4 text-center">
                                <span class="flex h-14 w-14 items-center justify-center rounded-2xl border border-slate-200/90 bg-white text-sky-600 shadow-xs dark:border-gray-700 dark:bg-gray-900 dark:text-sky-400">
                                    <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                        {!! $iconPaths !!}
                                    </svg>
                                </span>
                                <span class="max-w-full truncate font-mono text-[11px] text-slate-400 dark:text-gray-500">
                                    {{ \Illuminate\Support\Str::slug($item->judul) }}.app
                                </span>
                            </div>
                        @endif
                    </div>

                    <div class="border-t border-slate-100 p-4 dark:border-gray-800">
                        <div class="flex items-center justify-between gap-2 text-xs text-slate-500 dark:text-gray-400">
                            <div class="flex items-center gap-2 min-w-0">
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                    {!! $iconPaths !!}
                                </svg>
                                <span class="truncate">{{ __($kategori) }}</span>
                            </div>

                            {{-- Badge khusus hanya untuk Karya Team --}}
                            @if($item->isTeam())
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 border border-sky-200/70 dark:border-sky-500/30 shrink-0">
                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>{{ __('Team') }}</span>
                                </span>
                            @endif
                        </div>

                        <h3 class="mt-2 line-clamp-2 text-base font-semibold tracking-tight text-balance text-slate-900 transition-colors group-hover:text-sky-600 dark:text-gray-50 dark:group-hover:text-sky-400">
                            {{ $item->judul }}
                        </h3>

                        @if($deskripsi)
                            <p class="mt-1 line-clamp-3 text-sm text-pretty text-slate-500 dark:text-gray-400">
                                {{ $deskripsi }}
                            </p>
                        @endif

                        @if($item->isTeam())
                            @php
                                $cardContributors = collect([$item->user])->filter()->concat($item->members);
                            @endphp
                            <div class="mt-3 pt-2.5 border-t border-slate-100 dark:border-gray-800 flex items-center justify-between gap-2 text-[11px] text-slate-500 dark:text-gray-400">
                                <div class="flex items-center gap-2 min-w-0">
                                    <div class="flex -space-x-1.5 shrink-0">
                                        @foreach($cardContributors->take(4) as $cUser)
                                            <span class="w-5 h-5 rounded-full ring-2 ring-white dark:ring-gray-900 bg-sky-100 dark:bg-sky-500/20 text-sky-700 dark:text-sky-300 text-[9px] font-bold flex items-center justify-center overflow-hidden">
                                                @if($cUser->photo_url)
                                                    <img src="{{ $cUser->photo_url }}" alt="{{ $cUser->name }}" class="w-full h-full object-cover">
                                                @else
                                                    {{ $cUser->initials() }}
                                                @endif
                                            </span>
                                        @endforeach
                                    </div>
                                    <span class="truncate">{{ $item->contributorsCount() }} {{ __('kontributor') }}</span>
                                </div>
                                @if($item->nama_tim)
                                    <span class="truncate font-medium text-slate-600 dark:text-gray-300">{{ $item->nama_tim }}</span>
                                @endif
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>