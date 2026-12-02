<div class="min-h-screen bg-slate-100 dark:bg-gray-950">
    {{-- Hero Section --}}
    <section class="bg-slate-100 dark:bg-gray-950 py-12">
        <div class="max-w-4xl mx-auto px-6">
            <div class="flex justify-center mb-6">
                <a href="/prestasi" class="btn-morph btn-morph--primary type-button inline-flex">
                    <svg class="btn-morph__icon btn-morph__icon--back w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    {{ __('Kembali ke Daftar Prestasi') }}
                </a>
            </div>

            <div class="flex items-center gap-3 mb-4">
                <span class="inline-flex items-center gap-1 px-3 py-1 bg-amber-50 dark:bg-amber-500/15 border border-amber-200/80 dark:border-amber-500/30 text-amber-800 dark:text-amber-300 text-sm font-bold rounded-full">
                    <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                    <span>{{ __(ucfirst($prestasi->jenis)) }}</span>
                </span>
                <span class="inline-block px-3 py-1 bg-blue-100 dark:bg-blue-500/20 text-blue-800 dark:text-blue-300 text-sm font-bold rounded-full">
                    {{ __(ucfirst($prestasi->tingkat)) }}
                </span>
            </div>

            <h1 class="type-page-title text-gray-900 dark:text-gray-50 mb-4">{{ $prestasi->judul }}</h1>

            <div class="type-body-sm flex flex-wrap items-center gap-x-8 gap-y-3 text-gray-600 dark:text-gray-300">
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span>{{ $prestasi->nama_siswa }}</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <span>{{ $prestasi->kelas }}</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span>{{ $prestasi->penyelenggara }}</span>
                </div>
                @if($prestasi->tanggal_prestasi)
                    <div class="flex items-center gap-2.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3.75 8.25h16.5M4.5 5.25h15a.75.75 0 01.75.75v13.5a.75.75 0 01-.75.75h-15a.75.75 0 01-.75-.75V6a.75.75 0 01.75-.75z"/>
                        </svg>
                        <span>{{ $prestasi->tanggal_prestasi->translatedFormat('d F Y') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- Content --}}
    <section class="py-14 lg:py-20">
        <div class="max-w-4xl mx-auto px-6">
            <div class="bg-white dark:bg-gray-900 rounded-lg shadow-sm overflow-hidden">
                {{-- Featured Image --}}
                @if($prestasi->gambar)
                    <img src="{{ asset('storage/' . $prestasi->gambar) }}" alt="{{ $prestasi->judul }}" class="w-full aspect-video object-cover">
                @else
                    <div class="w-full aspect-video bg-gradient-to-br" style="background-image: linear-gradient(to bottom right, {{ $globalSettings->primary_color_style }}, {{ $globalSettings->primary_color_style }}dd)"></div>
                @endif

                {{-- Description --}}
                <div class="p-8">
                    <div class="prose max-w-none">
                        {!! $prestasi->deskripsi_html !!}
                    </div>

                    {{-- Certificate --}}
                    @if($prestasi->sertifikat)
                        <div class="mt-8 pt-8 border-t">
                            <h3 class="type-subsection-title text-gray-900 dark:text-gray-50 mb-4">{{ __('Sertifikat') }}</h3>
                            <a href="{{ asset('storage/' . $prestasi->sertifikat) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-white hover:opacity-90 transition" style="background-color: {{ $globalSettings->primary_color_style }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                {{ __('Lihat Sertifikat') }}
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Related Prestasi --}}
    @if($relatedPrestasis->count() > 0)
        <section class="py-14 lg:py-20 bg-slate-100 dark:bg-gray-950">
            <div class="max-w-7xl mx-auto px-6">
                <h2 class="type-section-title text-gray-900 dark:text-gray-50 mb-8">{{ __('Prestasi Terkait') }}</h2>
                <div class="grid md:grid-cols-3 gap-6">
                    @foreach($relatedPrestasis as $related)
                        <a href="/prestasi/{{ $related->id }}" class="bg-white dark:bg-gray-900 rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition group">
                            @if($related->gambar)
                                <img src="{{ asset('storage/' . $related->gambar) }}" alt="{{ $related->judul }}" class="w-full aspect-video object-cover group-hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full aspect-video bg-gradient-to-br" style="background-image: linear-gradient(to bottom right, {{ $globalSettings->primary_color_style }}, {{ $globalSettings->primary_color_style }}dd)"></div>
                            @endif
                            <div class="p-4">
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-amber-50 dark:bg-amber-500/15 border border-amber-200/80 dark:border-amber-500/30 text-amber-800 dark:text-amber-300 text-xs font-bold rounded-full mb-3">
                                    <svg class="w-3.5 h-3.5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>
                                    <span>{{ __(ucfirst($related->jenis)) }}</span>
                                </span>
                                <h3 class="type-card-title-sm text-gray-900 dark:text-gray-50 mb-2 line-clamp-2">{{ $related->judul }}</h3>
                                <p class="type-body-sm text-gray-600 dark:text-gray-300">{{ $related->nama_siswa }}</p>
                                <p class="type-meta text-gray-500 dark:text-gray-400 mt-1">{{ $related->tanggal_prestasi->translatedFormat('d M Y') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</div>
