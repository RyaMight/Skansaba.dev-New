<div class="min-h-screen bg-slate-100 dark:bg-gray-950">
    {{-- Header ringkas: judul, subjudul, dan pencarian dalam satu blok --}}
    <section class="bg-slate-100 dark:bg-gray-950">
        <div class="site-container py-8 lg:py-11">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <h1 class="type-page-title text-gray-900 dark:text-gray-50 leading-tight mb-2">
                        {{ __('Prestasi') }} <span style="color: {{ $globalSettings->primary_color_style }}">{{ __('Siswa RPL') }}</span>
                    </h1>
                    <p class="type-lead text-gray-600 dark:text-gray-300">
                        {{ __('Pencapaian dan prestasi terbaik siswa Rekayasa Perangkat Lunak') }}
                    </p>
                </div>

                <div class="w-full lg:w-80 shrink-0">
                    <label for="prestasi-search" class="sr-only">{{ __('Cari prestasi') }}</label>
                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4.5 h-4.5 text-gray-400 dark:text-gray-500 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            id="prestasi-search"
                            type="search"
                            name="q"
                            autocomplete="off"
                            spellcheck="false"
                            wire:model.live.debounce.300ms="search"
                            placeholder="{{ __('Cari judul, siswa, atau penyelenggara...') }}"
                            class="w-full pl-10 pr-4 py-2.5 text-sm bg-white dark:bg-gray-800 rounded-xl text-gray-800 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:bg-white dark:focus:bg-gray-900 focus:ring-2 transition-colors"
                            style="--tw-ring-color: {{ $globalSettings->primary_color_style }}33"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Prestasi Grid: pola kartu sama dengan Karya Siswa --}}
    <section class="pb-12 lg:pb-16">
        <div class="site-container">
            @if($prestasis->count() > 0)
                <div
                    class="prestasi-grid prestasi-deck-loading grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3"
                    data-prestasi-deck
                    wire:key="prestasi-grid-{{ $prestasis->currentPage() }}"
                >
                    @foreach($prestasis as $prestasi)
                        <article
                            data-prestasi-card
                            class="shine-sweep group relative flex h-full flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-white p-3 transition-colors duration-200 hover:border-sky-500/60 dark:border-gray-800 dark:bg-gray-900 dark:hover:border-sky-500/50"
                        >
                            {{-- Seluruh kartu bisa diklik tanpa link bersarang. --}}
                            <a
                                href="{{ route('prestasi.detail', $prestasi->id) }}"
                                class="absolute inset-0 z-10 rounded-2xl focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-sky-500"
                                aria-label="{{ __('Detail') }}: {{ $prestasi->judul }}"
                            ></a>

                            <div class="relative aspect-video overflow-hidden rounded-2xl bg-slate-100 dark:bg-gray-800">
                                @if($prestasi->gambar_url)
                                    <img
                                        src="{{ $prestasi->gambar_url }}"
                                        alt="{{ $prestasi->judul }}"
                                        width="800"
                                        height="500"
                                        loading="lazy"
                                        decoding="async"
                                        class="h-full w-full object-cover transition-transform duration-500 ease-[cubic-bezier(0.22,1,0.36,1)] group-hover:scale-105 motion-reduce:transition-none motion-reduce:group-hover:scale-100"
                                    >
                                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-black/20 via-transparent to-transparent"></div>
                                @else
                                    {{-- Cover fallback: pola titik + ikon prestasi + tingkat/tahun. --}}
                                    <svg class="absolute inset-0 h-full w-full text-slate-300 dark:text-gray-700/60" aria-hidden="true">
                                        <defs>
                                            <pattern id="prestasi-dots-{{ $prestasi->id }}" width="18" height="18" patternUnits="userSpaceOnUse">
                                                <circle cx="1" cy="1" r="1" fill="currentColor"/>
                                            </pattern>
                                        </defs>
                                        <rect width="100%" height="100%" fill="url(#prestasi-dots-{{ $prestasi->id }})"/>
                                    </svg>
                                    <div class="relative flex h-full flex-col items-center justify-center gap-2.5 px-4 text-center">
                                        <span class="flex h-14 w-14 items-center justify-center rounded-2xl border border-slate-200/90 bg-white text-sky-600 shadow-xs dark:border-gray-700 dark:bg-gray-900 dark:text-sky-400">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                            </svg>
                                        </span>
                                        <span class="max-w-full truncate font-mono text-[11px] text-slate-400 dark:text-gray-500">
                                            {{ __(ucfirst($prestasi->tingkat)) }} · {{ $prestasi->tahun ?? $prestasi->tanggal_prestasi->format('Y') }}
                                        </span>
                                    </div>
                                @endif

                                @if($prestasi->tingkat)
                                    <span class="absolute left-3 top-3 z-[2] inline-flex items-center rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-semibold text-gray-900 shadow-sm backdrop-blur dark:bg-gray-900/90 dark:text-gray-50">
                                        {{ __(ucfirst($prestasi->tingkat)) }}
                                    </span>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col px-2 pb-1 pt-4 lg:px-3 lg:pb-2 lg:pt-5">
                                <h3 class="type-card-title-sm line-clamp-2 text-gray-900 transition-colors duration-200 group-hover:text-gray-600 dark:text-gray-50 dark:group-hover:text-gray-300">
                                    {{ $prestasi->judul }}
                                </h3>

                                <p class="mt-1 text-xs text-slate-500 dark:text-gray-400 notranslate" translate="no">{{ $prestasi->nama_siswa }}</p>

                                @if($prestasi->deskripsi_excerpt)
                                    <p class="type-body-sm mt-2 line-clamp-2 text-gray-600 dark:text-gray-300">
                                        {{ html_entity_decode($prestasi->deskripsi_excerpt, ENT_QUOTES | ENT_HTML5, 'UTF-8') }}
                                    </p>
                                @endif

                                <div class="mt-auto flex flex-wrap items-center gap-x-3 gap-y-1 pt-3 text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-gray-400">
                                    <span>{{ __(ucfirst($prestasi->jenis)) }}</span>
                                    <span>{{ $prestasi->tanggal_prestasi->translatedFormat('d M Y') }}</span>
                                </div>

                                <div class="mt-2 flex h-9 items-center justify-end">
                                    <span class="inline-flex opacity-100 transition-all duration-300 ease-[cubic-bezier(0.22,1,0.36,1)] lg:-translate-y-1 lg:opacity-0 lg:group-hover:translate-y-0 lg:group-hover:opacity-100 motion-reduce:translate-y-0 motion-reduce:opacity-100 motion-reduce:transition-none">
                                        <span class="btn-morph btn-morph--primary inline-flex items-center gap-1.5 text-xs font-bold cursor-pointer">
                                            {{ __('Lihat Detail') }}
                                            <svg class="btn-morph__icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M21 12H3"/>
                                            </svg>
                                        </span>
                                    </span>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-8">
                    {{ $prestasis->links() }}
                </div>
            @else
                <div class="bg-white dark:bg-gray-900 rounded-xl border border-slate-200 dark:border-gray-800 p-12 text-center">
                    <div class="w-11 h-11 rounded-lg bg-slate-100 dark:bg-gray-800 text-slate-500 dark:text-gray-400 flex items-center justify-center mx-auto mb-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                        </svg>
                    </div>
                    <h3 class="type-card-title-xs text-slate-900 dark:text-gray-100">{{ __('Tidak ada prestasi ditemukan') }}</h3>
                    <p class="text-xs text-slate-500 dark:text-gray-400 mt-1">{{ __('Coba gunakan kata kunci pencarian lain.') }}</p>
                    @if($search !== '')
                        <button
                            type="button"
                            wire:click="$set('search', '')"
                            class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold bg-slate-900 dark:bg-sky-600 text-white hover:opacity-90 transition cursor-pointer"
                        >
                            {{ __('Tampilkan Semua Prestasi') }}
                        </button>
                    @endif
                </div>
            @endif
        </div>
    </section>
</div>
