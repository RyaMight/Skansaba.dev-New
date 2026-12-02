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

    $fasilitas = [
        [
            'judul' => __('Ruang Kelas'),
            'deskripsi' => __('Ruang kelas ber-AC dengan proyektor dan papan tulis untuk pembelajaran teori dan diskusi kelompok.'),
            'icon' => 'home',
        ],
        [
            'judul' => __('Ruang Server'),
            'deskripsi' => __('Ruang berpendingin dengan penataan kabel rapi untuk praktik administrasi server dan jaringan.'),
            'icon' => 'server',
        ],
        [
            'judul' => __('Perpustakaan'),
            'deskripsi' => __('Koleksi buku, referensi, dan ruang baca yang tenang untuk menunjang literasi siswa.'),
            'icon' => 'book',
        ],
        [
            'judul' => __('Area Praktik'),
            'deskripsi' => __('Area terbuka untuk kerja kelompok, presentasi produk, dan pengerjaan proyek nyata.'),
            'icon' => 'users',
        ],
    ];
@endphp

<div class="min-h-screen bg-slate-100 dark:bg-gray-950">
    {{-- Header halaman --}}
    <section class="pt-12 lg:pt-16 pb-6 lg:pb-8">
        <div class="site-container">
            <h1 class="type-page-title text-gray-900 dark:text-gray-50 leading-tight">
                {{ __('Sarana') }} &amp; <span style="color: {{ $globalSettings->primary_color_style }}">{{ __('Fasilitas') }}</span>
            </h1>
            <p class="type-lead text-gray-600 dark:text-gray-300 max-w-2xl mt-3">
                {{ __('Sarana dan fasilitas yang tersedia untuk mendukung pembelajaran dan praktik siswa Jurusan RPL.') }}
            </p>
        </div>
    </section>

    {{-- Section Fasilitas: heading centered + grid 4 kolom ikon (fasilitas fisik) --}}
    <section class="pb-12 lg:pb-16">
        <div class="site-container">
            <h2 class="text-center uppercase tracking-[0.14em] text-xl sm:text-2xl font-semibold text-gray-700 dark:text-gray-200">
                {{ __('Fasilitas') }}
            </h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-6 mt-10 lg:mt-12">
                @foreach($fasilitas as $item)
                    <div class="text-center px-2">
                        <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full border border-slate-300 dark:border-gray-700 text-slate-500 dark:text-gray-300">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" aria-hidden="true">
                                @switch($item['icon'])
                                    @case('home')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5M5 9.75V20a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V9.75"/>
                                        @break
                                    @case('server')
                                        <rect x="3.75" y="4.5" width="16.5" height="6" rx="1.5"/>
                                        <rect x="3.75" y="13.5" width="16.5" height="6" rx="1.5"/>
                                        <path stroke-linecap="round" d="M7.5 7.5h.01M7.5 16.5h.01"/>
                                        @break
                                    @case('book')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.5c-1.7-1.3-4-1.7-6.5-1.5v13c2.5-.2 4.8.2 6.5 1.5 1.7-1.3 4-1.7 6.5-1.5v-13C16 4.8 13.7 5.2 12 6.5Zm0 0v13"/>
                                        @break
                                    @case('users')
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 8.25a3 3 0 1 1-6 0 3 3 0 0 1 6 0ZM2.25 19.5a6 6 0 0 1 12 0M14.25 5.25a3 3 0 0 1 0 6M21.75 19.5a6 6 0 0 0-4.5-5.8"/>
                                        @break
                                @endswitch
                            </svg>
                        </div>
                        <h3 class="type-card-title text-gray-800 dark:text-gray-100 mb-2">{{ $item['judul'] }}</h3>
                        <p class="type-body-sm text-gray-500 dark:text-gray-400">{{ $item['deskripsi'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Section Sarana: Z-pattern 3 kolom (Text | Text | Image, bergantian), selebar header --}}
    <section class="pb-16 lg:pb-24">
        <div class="site-container">
            <h2 class="text-center uppercase tracking-[0.14em] text-xl sm:text-2xl font-semibold text-gray-700 dark:text-gray-200">
                {{ __('Sarana') }}
            </h2>
        </div>

        <div class="bg-slate-50 dark:bg-gray-900">
            <div class="site-container">
                <div class="w-full">
                    @foreach($sarana as $item)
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
                                'p-5 sm:p-6 lg:p-7 flex flex-col items-start pt-0 md:pt-7',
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
</div>