@php
    $sarana = [
        [
            'judul' => __('Laboratorium Komputer'),
            'deskripsi' => __('Tiga ruang laboratorium dengan komputer berspesifikasi terkini untuk praktik pemrograman, desain antarmuka, dan pengujian aplikasi. Setiap meja dilengkapi daya dan jaringan yang memadai.'),
        ],
        [
            'judul' => __('Perangkat Jaringan'),
            'deskripsi' => __('Router, switch manageable, dan access point yang digunakan siswa untuk belajar topologi, konfigurasi, serta troubleshooting jaringan skala kecil hingga menengah.'),
        ],
        [
            'judul' => __('Perangkat Multimedia'),
            'deskripsi' => __('Kamera, tripod, mikrofon, dan lighting untuk produksi konten digital, dokumentasi kegiatan, serta praktik pengembangan media pembelajaran interaktif.'),
        ],
    ];

    $prasarana = [
        [
            'judul' => __('Ruang Kelas'),
            'deskripsi' => __('Ruang kelas ber-AC dengan proyektor dan papan tulis yang mendukung pembelajaran teori maupun diskusi kelompok dalam suasana yang nyaman.'),
        ],
        [
            'judul' => __('Ruang Server & Jaringan'),
            'deskripsi' => __('Ruang server berpendingin dengan penataan kabel yang rapi, menjadi tempat praktik administrasi server, virtualisasi, dan pengelolaan layanan berbasis web.'),
        ],
        [
            'judul' => __('Area Kolaborasi & Praktik'),
            'deskripsi' => __('Area terbuka untuk kerja kelompok, presentasi produk, dan pengerjaan proyek nyata, meniru suasana studio pengembangan perangkat lunak profesional.'),
        ],
    ];

    $sections = [
        [
            'kicker' => __('Sarana'),
            'judul' => __('Sarana Pembelajaran'),
            'deskripsi' => __('Perangkat dan alat yang digunakan siswa untuk menunjang kegiatan belajar serta praktik kejuruan Rekayasa Perangkat Lunak.'),
            'items' => $sarana,
        ],
        [
            'kicker' => __('Prasarana'),
            'judul' => __('Prasarana Pendukung'),
            'deskripsi' => __('Fasilitas fisik dan ruang yang menjadi penunjang utama kegiatan pembelajaran, praktik, dan pengembangan proyek siswa.'),
            'items' => $prasarana,
        ],
    ];
@endphp

<div class="min-h-screen bg-slate-100 dark:bg-gray-950">
    {{-- Header halaman --}}
    <section class="pt-12 lg:pt-16 pb-8 lg:pb-10">
        <div class="site-container text-center">
            <p class="type-eyebrow uppercase mb-3" style="color: {{ $globalSettings->primary_color_style }}">{{ __('Fasilitas') }}</p>
            <h1 class="type-page-title text-gray-900 dark:text-gray-50 leading-tight mb-3">
                {{ __('Fasilitas') }} &amp; <span style="color: {{ $globalSettings->primary_color_style }}">{{ __('Sarana Prasarana') }}</span>
            </h1>
            <p class="type-lead text-gray-600 dark:text-gray-300 max-w-3xl mx-auto">
                {{ __('Sarana dan prasarana yang tersedia untuk mendukung pembelajaran dan praktik siswa Jurusan RPL.') }}
            </p>
        </div>
    </section>

    @foreach($sections as $section)
        {{-- Section: {{ $section['judul'] }} --}}
        <section class="{{ $loop->last ? 'pb-16 lg:pb-24' : 'pb-10 lg:pb-14' }}">
            <div class="site-container">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 sm:gap-8 mb-6 lg:mb-8">
                    <div>
                        <p class="type-eyebrow uppercase mb-2" style="color: {{ $globalSettings->primary_color_style }}">{{ $section['kicker'] }}</p>
                        <h2 class="type-section-title text-gray-900 dark:text-gray-50">{{ $section['judul'] }}</h2>
                    </div>
                    <p class="type-body text-gray-600 dark:text-gray-300 max-w-xl sm:text-right">{{ $section['deskripsi'] }}</p>
                </div>
            </div>

            {{-- Daftar baris teks-gambar bergantian --}}
            <div class="border-y border-slate-200 dark:border-gray-800">
                @foreach($section['items'] as $item)
                    @php $imageFirst = $loop->odd; @endphp
                    <div @class([
                        'border-b border-slate-200 dark:border-gray-800 last:border-b-0',
                        'bg-white dark:bg-gray-900' => $loop->odd,
                        'bg-slate-50 dark:bg-gray-900/60' => $loop->even,
                    ])>
                        <div class="site-container">
                            <div class="grid grid-cols-1 md:grid-cols-12 items-stretch">

                                {{-- Blok teks: judul + deskripsi --}}
                                <div @class([
                                    'md:col-span-8 py-8 sm:py-10 grid grid-cols-1 sm:grid-cols-2 gap-5 sm:gap-8 items-start',
                                    'md:order-2 md:pl-10' => $imageFirst,
                                    'md:pr-10' => ! $imageFirst,
                                ])>
                                    <h3 class="type-subsection-title text-gray-900 dark:text-gray-50">{{ $item['judul'] }}</h3>
                                    <div>
                                        <p class="type-body text-gray-600 dark:text-gray-300">{{ $item['deskripsi'] }}</p>
                                        <span class="mt-4 inline-flex items-center gap-1.5 type-button-sm font-semibold" style="color: {{ $globalSettings->primary_color_style }}">
                                            {{ __('Selengkapnya') }}
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/>
                                            </svg>
                                        </span>
                                    </div>
                                </div>

                                {{-- Placeholder gambar --}}
                                <div @class([
                                    'md:col-span-4 py-8 sm:py-10',
                                    'md:order-1 md:pr-10' => $imageFirst,
                                    'md:pl-10' => ! $imageFirst,
                                ])>
                                    <div
                                        class="relative h-full min-h-[200px] w-full overflow-hidden flex items-center justify-center"
                                        style="background-color: #141c2b; background-image: radial-gradient(rgba(148,163,184,0.28) 1px, transparent 1px); background-size: 22px 22px;"
                                    >
                                        <span class="type-body-xs text-slate-400/80">{{ __('Gambar belum tersedia') }}</span>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endforeach
</div>