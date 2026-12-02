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
                        <div class="card doc-card">
                            <div class="relative aspect-[16/9] overflow-hidden rounded-lg bg-slate-100 dark:bg-[#0f1626]">
                                {{-- Cover default: pola titik + ikon dokumen + nama file, sama seperti karya siswa. --}}
                                <svg class="absolute inset-0 h-full w-full text-slate-300 dark:text-gray-700/60" aria-hidden="true">
                                    <defs>
                                        <pattern id="dokumen-dots-{{ $dokumen->id }}" width="18" height="18" patternUnits="userSpaceOnUse">
                                            <circle cx="1" cy="1" r="1" fill="currentColor"/>
                                        </pattern>
                                    </defs>
                                    <rect width="100%" height="100%" fill="url(#dokumen-dots-{{ $dokumen->id }})"/>
                                </svg>
                                <div class="relative flex h-full flex-col items-center justify-center gap-2.5 px-4 text-center">
                                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-white/70 text-sky-600 dark:bg-white/5 dark:text-sky-400">
                                        <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                    </span>
                                    <span class="max-w-full truncate font-mono text-[11px] text-slate-400 dark:text-gray-500">
                                        {{ \Illuminate\Support\Str::slug($dokumen->judul) }}.{{ strtolower($dokumen->file_extension ?: 'pdf') }}
                                    </span>
                                </div>
                            </div>
                            <div class="title">
                                <span>{{ $dokumen->judul }}</span>
                            </div>
                            <div class="size">
                                <span>{{ __('Tahun') }} {{ $dokumen->tahun_berlaku }}</span>
                                <ul class="list-size">
                                    <li class="item-list"><span class="item-list-button">{{ $dokumen->file_extension ?: 'FILE' }}</span></li>
                                    <li class="item-list"><span class="item-list-button">{{ $dokumen->formatted_file_size }}</span></li>
                                    <li class="item-list"><span class="item-list-button">{{ __(ucfirst($dokumen->jenis)) }}</span></li>
                                </ul>
                            </div>
                            <div class="action">
                                @if($dokumen->file_url)
                                    <a href="{{ $dokumen->file_url }}" download class="button" aria-label="{{ __('Download') }} {{ $dokumen->judul }}">
                                        <span class="button__text">{{ __('Download') }}</span>
                                        <span class="button__icon">
                                            <svg class="svg" viewBox="0 0 35 35" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                <path d="M17.5,22.131a1.249,1.249,0,0,1-1.25-1.25V2.187a1.25,1.25,0,0,1,2.5,0V20.881A1.25,1.25,0,0,1,17.5,22.131Z"/>
                                                <path d="M17.5,22.693a3.189,3.189,0,0,1-2.262-.936L8.487,15.006a1.249,1.249,0,0,1,1.767-1.767l6.751,6.751a.7.7,0,0,0,.99,0l6.751-6.751a1.25,1.25,0,0,1,1.768,1.767l-6.752,6.751A3.191,3.191,0,0,1,17.5,22.693Z"/>
                                                <path d="M31.436,34.063H3.564A3.318,3.318,0,0,1,.25,30.749V22.011a1.25,1.25,0,0,1,2.5,0v8.738a.815.815,0,0,0,.814.814H31.436a.815.815,0,0,0,.814-.814V22.011a1.25,1.25,0,1,1,2.5,0v8.738A3.318,3.318,0,0,1,31.436,34.063Z"/>
                                            </svg>
                                        </span>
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
