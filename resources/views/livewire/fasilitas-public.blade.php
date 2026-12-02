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
            'items' => $sarana,
        ],
        [
            'kicker' => __('Prasarana'),
            'judul' => __('Prasarana Pendukung'),
            'items' => $prasarana,
        ],
    ];

    $features = [
        [
            'judul' => __('Praktik Langsung'),
            'deskripsi' => __('Siswa belajar melalui praktik langsung dengan perangkat dan proyek nyata, bukan sekadar teori.'),
            'icon' => 'home',
        ],
        [
            'judul' => __('Guru Pendamping'),
            'deskripsi' => __('Setiap praktik didampingi guru berpengalaman yang siap membimbing dan memberi umpan balik.'),
            'icon' => 'user',
        ],
        [
            'judul' => __('Akses Fleksibel'),
            'deskripsi' => __('Laboratorium dapat digunakan untuk mengerjakan tugas, proyek, dan eksplorasi di luar jam pelajaran.'),
            'icon' => 'clock',
        ],
        [
            'judul' => __('Lingkungan Nyaman'),
            'deskripsi' => __('Ruang ber-AC, bersih, dan tertata agar siswa fokus dan nyaman saat belajar.'),
            'icon' => 'users',
        ],
    ];
@endphp

<div class="min-h-screen bg-slate-100 dark:bg-gray-950">
    {{-- Header halaman (rata kiri, bukan centered) --}}
    <section class="pt-12 lg:pt-16 pb-6 lg:pb-8">
        <div class="site-container">
            <p class="type-eyebrow uppercase mb-2" style="color: {{ $globalSettings->primary_color_style }}">{{ __('Fasilitas') }}</p>
            <h1 class="type-page-title text-gray-900 dark:text-gray-50 leading-tight">
                {{ __('Fasilitas') }} &amp; <span style="color: {{ $globalSettings->primary_color_style }}">{{ __('Sarana Prasarana') }}</span>
            </h1>
            <p class="type-lead text-gray-600 dark:text-gray-300 max-w-2xl mt-3">
                {{ __('Sarana dan prasarana yang tersedia untuk mendukung pembelajaran dan praktik siswa Jurusan RPL.') }}
            </p>
        </div>
    </section>

    @foreach($sections as $section)
        <section class="pb-12 lg:pb-16">
            {{-- Judul section --}}
            <div class="site-container">
                <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-3 sm:gap-8 mb-5 lg:mb-6">
                    <div>
                        <p class="type-eyebrow uppercase mb-2" style="color: {{ $globalSettings->primary_color_style }}">{{ $section['kicker'] }}</p>
                        <h2 class="type-section-title text-gray-900 dark:text-gray-50">{{ $section['judul'] }}</h2>
                    </div>
                </div>
            </div>

            {{-- Z-pattern: 3 kolom berselang-seling (Text | Text | Image / Image | Text | Text) --}}
            <div class="border-y border-slate-200 dark:border-gray-800 bg-slate-50 dark:bg-gray-900/60">
                <div class="site-container">
                    <div class="max-w-4xl mx-auto">
                        @foreach($section['items'] as $item)
                            @php $imageLeft = $loop->even; @endphp
                            <div class="grid grid-cols-1 md:grid-cols-3 items-stretch border-b border-slate-200 dark:border-gray-800 last:border-b-0">
                                {{-- Kolom judul --}}
                                <div @class([
                                    'p-5 sm:p-6 lg:p-7 flex items-start',
                                    'md:order-2' => $imageLeft,
                                    'md:order-1' => ! $imageLeft,
                                ])>
                                    <h3 class="type-subsection-title text-gray-900 dark:text-gray-50">{{ $item['judul'] }}</h3>
                                </div>

                                {{-- Kolom deskripsi --}}
                                <div @class([
                                    'p-5 sm:p-6 lg:p-7 flex flex-col items-start pt-0 sm:pt-0 md:pt-7',
                                    'md:order-3' => $imageLeft,
                                    'md:order-2' => ! $imageLeft,
                                ])>
                                    <p class="type-body text-gray-500 dark:text-gray-300">{{ $item['deskripsi'] }}</p>
                                    <span class="mt-3 inline-flex items-center gap-1.5 type-button-sm font-semibold" style="color: {{ $globalSettings->primary_color_style }}">
                                        {{ __('Selengkapnya') }}
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6"/>
                                        </svg>
                                    </span>
                                </div>

                                {{-- Kolom gambar (placeholder, mengisi penuh tinggi baris) --}}
                                <div @class([
                                    'relative min-h-[180px] md:min-h-0',
                                    'md:order-1' => $imageLeft,
                                    'md:order-3' => ! $imageLeft,
                                ])>
                                    <div
                                        class="absolute inset-0 flex items-center justify-center"
                                        style="background-color: #141c2b; background-image: radial-gradient(rgba(148,163,184,0.28) 1px, transparent 1px); background-size: 22px 22px;"
                                    >
                                        <span class="type-body-xs text-slate-400/80">{{ __('Gambar belum tersedia') }}</span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    {{-- Core features: heading centered + 4 kolom ikon --}}
    <section class="pb-16 lg:pb-24">
        <div class="site-container">
            <h2 class="text-center uppercase tracking-[0.14em] text-xl sm:text-2xl font-semibold text-gray-700 dark:text-gray-200">
                {{ __('Lingkungan Belajar yang Mendukung') }}
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6 mt-10 lg:mt-12">
                @foreach($features as $feature)
                    <div class="text-center px-2">
                        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full border border-slate-300 dark:border-gray-700 text-slate-500 dark:text-gray-300">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                @switch($feature['icon'])
                                    @case('home')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5 9.75V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.75"/>
                                        @break
                                    @case('user')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6.75a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.25a7.5 7.5 0 0 1 15 0"/>
                                        @break
                                    @case('clock')
                                        <circle cx="12" cy="12" r="9"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5V12l3 2.25"/>
                                        @break
                                    @case('users')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 8.25a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM2.25 19.5a6 6 0 0 1 12 0M14.25 5.25a3 3 0 0 1 0 6M21.75 19.5a6 6 0 0 0-4.5-5.8"/>
                                        @break
                                @endswitch
                            </svg>
                        </div>
                        <h3 class="type-card-title text-gray-800 dark:text-gray-100 mb-2">{{ $feature['judul'] }}</h3>
                        <p class="type-body-sm text-gray-500 dark:text-gray-400">{{ $feature['deskripsi'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
</div>