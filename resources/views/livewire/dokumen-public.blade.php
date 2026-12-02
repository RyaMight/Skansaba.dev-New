<div class="min-h-screen bg-slate-100 dark:bg-gray-950">
    {{-- Header ringkas: judul, subjudul, dan pencarian dalam satu blok --}}
    <section class="bg-slate-100 dark:bg-gray-950">
        <div class="site-container py-8 lg:py-11">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <h1 class="type-page-title text-gray-900 dark:text-gray-50 leading-tight mb-2">
                        {{ __('Dokumen') }} <span style="color: {{ $globalSettings->primary_color_style }}">{{ __('Kurikulum') }}</span>
                    </h1>
                    <p class="type-lead text-gray-600 dark:text-gray-300">
                        {{ __('Unduh dokumen kurikulum dan silabus Jurusan RPL') }}
                    </p>
                </div>

                <div class="w-full lg:w-80 shrink-0">
                    <label for="dokumen-search" class="sr-only">{{ __('Cari dokumen') }}</label>
                    <div class="relative">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4.5 h-4.5 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                        <input
                            id="dokumen-search"
                            type="search"
                            wire:model.live.debounce.300ms="search"
                            placeholder="{{ __('Cari dokumen...') }}"
                            class="w-full pl-10 pr-4 py-2.5 text-sm bg-gray-50 dark:bg-gray-900 border border-gray-200 dark:border-gray-700 rounded-xl text-gray-800 dark:text-gray-100 placeholder:text-gray-400 dark:placeholder:text-gray-500 focus:bg-white dark:focus:bg-gray-900 focus:ring-2 focus:border-transparent transition-colors"
                            style="--tw-ring-color: {{ $globalSettings->primary_color_style }}33"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Documents Grid --}}
    <section class="py-10 lg:py-14">
        <div class="site-container">
            @if($dokumens->count() > 0)
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5 lg:gap-6">
                    @foreach($dokumens as $dokumen)
                        <div class="card-live group flex flex-col bg-white dark:bg-gray-900 rounded-xl overflow-hidden border border-gray-200/80 dark:border-gray-800 hover:border-gray-300 dark:hover:border-gray-700 transition-colors">
                            {{-- Document Icon/Header --}}
                            <div class="relative aspect-video flex items-center justify-center overflow-hidden" style="background-color: {{ $globalSettings->primary_color_style }}">
                                <div class="pointer-events-none absolute inset-0 bg-gradient-to-br from-white/15 via-transparent to-black/20"></div>
                                <svg class="relative w-16 h-16 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                </svg>

                                {{-- Badge Jenis --}}
                                <span class="absolute left-3 top-3 inline-flex items-center rounded-md bg-slate-900/75 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wider text-white backdrop-blur-sm dark:bg-black/60">
                                    {{ $dokumen->jenis }}
                                </span>
                            </div>

                            {{-- Document Info --}}
                            <div class="flex flex-1 flex-col p-5">
                                <h3 class="type-card-title text-gray-900 dark:text-gray-50 mb-2 line-clamp-2">
                                    {{ $dokumen->judul }}
                                </h3>

                                <div class="type-meta space-y-1.5 text-gray-500 dark:text-gray-400">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span>{{ $dokumen->tahun_berlaku }}</span>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <span>{{ $dokumen->formatted_file_size }}</span>
                                    </div>
                                </div>

                                {{-- Download Button --}}
                                @if($dokumen->file_url)
                                    <a href="{{ $dokumen->file_url }}" download class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 text-sm font-medium text-white rounded-lg transition hover:opacity-90" style="background-color: {{ $globalSettings->primary_color_style }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                        </svg>
                                        {{ __('Unduh Dokumen') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-16 border border-dashed border-gray-200 dark:border-gray-800 rounded-xl bg-white/50 dark:bg-gray-900/40">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full mb-4" style="background-color: {{ $globalSettings->primary_color_style }}22">
                        <svg class="w-7 h-7" style="color: {{ $globalSettings->primary_color_style }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <h3 class="type-subsection-title text-gray-600 dark:text-gray-300 mb-1">{{ __('Belum Ada Dokumen') }}</h3>
                    <p class="type-body-sm text-gray-500 dark:text-gray-400">
                        @if($search || $filterJenis)
                            {{ __('Tidak ada dokumen yang sesuai dengan pencarian Anda') }}
                        @else
                            {{ __('Dokumen kurikulum belum tersedia saat ini') }}
                        @endif
                    </p>
                </div>
            @endif
        </div>
    </section>
</div>
