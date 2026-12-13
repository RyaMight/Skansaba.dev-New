<div class="min-h-screen bg-slate-100 dark:bg-gray-950">
    <div class="max-w-5xl mx-auto px-4 py-8 md:py-12">
        {{-- Tombol kembali ke editor (hanya untuk pemilik profil yang datang dari editor) --}}
        @if(auth()->check() && auth()->id() === $profileUser->id && request()->query('from') === 'editor')
            <div class="mb-4 flex justify-end">
                <button
                    type="button"
                    onclick="window.close(); if(!window.closed) window.location.href = '{{ route('siswa.profil-publik') }}';"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-800 rounded-lg text-xs font-bold shadow-xs transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>{{ __('Kembali ke Edit Profil') }}</span>
                </button>
            </div>
        @endif
        <div class="grid grid-cols-1 md:grid-cols-[280px_1fr] gap-8">

            {{-- Sidebar: Avatar & Info --}}
            <div class="space-y-5">
                <x-profile-card
                    :name="$profileUser->name"
                    :username="$profileUser->username ?: $profileUser->id"
                    :initials="$profileUser->initials()"
                    :avatar-url="$profileUser->photo_url"
                    :photo-frame="$profileUser->photo_frame"
                    :bio="$profileUser->bio"
                    :verified="$profileUser->isModerator() || count($profileUser->verified_tags_list) > 0"
                    :verified-label="$profileUser->isModerator() ? __('Moderator') : __('Terverifikasi')"
                    :karya-count="$karyaTotal"
                    :prestasi-count="$prestasiTotal"
                    :sertifikat-count="$sertifikatTotal"
                    :action-url="auth()->check() && auth()->id() === $profileUser->id && $profileUser->isActive() ? route('siswa.profil-publik') : null"
                    action-label="{{ __('Edit Profil') }}"
                />

                {{-- Info pelengkap: email, sekolah, tech stack, saluran kontak --}}
                <div class="bg-white dark:bg-gray-900 rounded-2xl p-6">
                    {{-- Info sekolah --}}
                    <div class="space-y-2 text-xs text-gray-600 dark:text-gray-300">
                        @if($showEmail)
                            <p class="flex items-center gap-2">
                                <svg class="w-3.5 h-3.5 text-gray-400 dark:text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                <a href="mailto:{{ $profileUser->email }}" class="truncate hover:text-sky-600 transition">{{ $profileUser->email }}</a>
                            </p>
                        @endif
                        <p class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 text-gray-400 dark:text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <span>{{ __('SMKN 1 Bantul') }} — <span class="notranslate" translate="no">{{ $profileUser->jurusan_code ?: 'RPL' }}</span></span>
                        </p>
                    </div>

                    {{-- Role Terverifikasi (tag dari Admin/Guru) --}}
                    @if(count($profileUser->verified_tags_list) > 0)
                        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-800">
                            <p class="text-[10px] font-semibold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider mb-2">{{ __('Role Terverifikasi') }}</p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($profileUser->verified_tags_list as $vTag)
                                    <x-verified-tag-badge :tag="$vTag" size="sm" />
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Keahlian & Tech Stack (dikelola Admin/Guru, tag biru) --}}
                    <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-800">
                        <div class="flex items-center justify-between mb-2">
                            <p class="text-[10px] font-semibold text-gray-400 uppercase tracking-wider">{{ __('Keahlian & Tech Stack') }}</p>
                            <span class="text-[10px] text-gray-400 dark:text-gray-500">{{ __('Dikelola Admin/Guru') }}</span>
                        </div>
                        @if(count($profileUser->keahlian_list) > 0)
                            <div class="flex flex-wrap gap-1.5">
                                @foreach($profileUser->keahlian_list as $skill)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 border border-sky-200/70 dark:border-sky-500/30 rounded-md text-[11px] font-bold">
                                        <svg class="w-3 h-3 text-sky-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>{{ $skill }}</span>
                                    </span>
                                @endforeach
                            </div>
                        @else
                            <p class="text-xs text-gray-400 italic">{{ __('Belum ada tech stack ditambahkan.') }}</p>
                        @endif
                    </div>

                    {{-- Saluran Kontak --}}
                    @php
                        $channels = [
                            'instagram' => ['label' => 'Instagram', 'bg' => 'bg-gradient-to-tr from-amber-500 via-rose-500 to-purple-600', 'path' => 'M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z'],
                            'linkedin' => ['label' => 'LinkedIn', 'bg' => 'bg-[#0077b5]', 'path' => 'M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z'],
                            'github' => ['label' => 'GitHub', 'bg' => 'bg-[#24292e]', 'path' => 'M12 0C5.37 0 0 5.37 0 12c0 5.31 3.435 9.795 8.205 11.385.6.105.825-.255.825-.57 0-.285-.015-1.23-.015-2.235-3.015.555-3.795-.735-4.035-1.41-.135-.345-.72-1.41-1.23-1.695-.42-.225-1.02-.78-.015-.795.945-.015 1.62.87 1.845 1.23 1.08 1.815 2.805 1.305 3.495.99.105-.78.42-1.305.765-1.605-2.67-.3-5.46-1.335-5.46-5.925 0-1.305.465-2.385 1.23-3.225-.12-.3-.54-1.53.12-3.18 0 0 1.005-.315 3.3 1.23.96-.27 1.98-.405 3-.405s2.04.135 3 .405c2.295-1.56 3.3-1.23 3.3-1.23.66 1.65.24 2.88.12 3.18.765.84 1.23 1.905 1.23 3.225 0 4.605-2.805 5.625-5.475 5.925.435.375.81 1.095.81 2.22 0 1.605-.015 2.895-.015 3.3 0 .315.225.69.825.57A12.02 12.02 0 0024 12c0-6.63-5.37-12-12-12z'],
                            'website' => ['label' => 'Website', 'bg' => 'bg-sky-600', 'path' => 'M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z'],
                            'youtube' => ['label' => 'YouTube', 'bg' => 'bg-red-600', 'path' => 'M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z'],
                            'tiktok' => ['label' => 'TikTok', 'bg' => 'bg-black', 'path' => 'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.24 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z'],
                            'twitter' => ['label' => 'Twitter/X', 'bg' => 'bg-slate-900', 'path' => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z'],
                        ];
                        $activeChannels = collect($channels)->filter(fn ($c, $k) => !empty($saluran[$k]['active']) && !empty($saluran[$k]['url']));
                    @endphp
                    @if($activeChannels->isNotEmpty())
                        <div class="mt-4 pt-4 border-t border-gray-100 dark:border-gray-800">
                            <p class="text-[10px] font-semibold text-gray-400 dark:text-gray-400 uppercase tracking-wider mb-2">{{ __('Terhubung') }}</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach($activeChannels as $key => $ch)
                                    <a
                                        href="{{ $saluran[$key]['url'] }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        title="{{ $ch['label'] }}"
                                        class="w-8 h-8 rounded-lg {{ $ch['bg'] }} text-white flex items-center justify-center hover:opacity-80 transition"
                                    >
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="{{ $ch['path'] }}"/></svg>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Kontak tampil di profil (WhatsApp dkk) --}}
                @if(!empty($saluran['whatsapp']['active']) && !empty($saluran['whatsapp']['url']))
                    <a
                        href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $saluran['whatsapp']['url']) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-center justify-center gap-2 px-4 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-sm font-bold shadow-xs transition"
                    >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.174.198-.298.297-.497.1-.198.05-.371-.025-.52-.074-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        <span>{{ __('Hubungi via WhatsApp') }}</span>
                    </a>
                @endif
            </div>

            {{-- Main Content --}}
            <div class="space-y-6 min-w-0">
                {{-- README Profil (ala GitHub profile README) --}}
                <div class="bg-white dark:bg-gray-900 rounded-2xl shadow-xs border border-gray-100 dark:border-gray-800 overflow-hidden">
                    <div class="flex items-center gap-2 px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                        <svg class="w-4 h-4 text-gray-400 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span class="text-sm font-semibold text-gray-700 dark:text-gray-200">{{ ($profileUser->username ?: $profileUser->id) }} / README</span>
                    </div>
                    <div class="p-6">
                        @if($readmeHtml)
                            <div class="prose prose-sm prose-slate max-w-none">{!! $readmeHtml !!}</div>
                        @else
                            <p class="type-body-sm text-gray-400 dark:text-gray-400 italic">{{ __('Siswa ini belum menambahkan README.') }}</p>
                        @endif
                    </div>
                </div>

                {{-- Karya Published --}}
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="type-card-title-sm text-gray-900 dark:text-gray-50">{{ __('Karya & Proyek') }}</h2>
                        <span class="text-xs text-gray-400 dark:text-gray-400">{{ $karya->count() }} {{ __('karya') }}</span>
                    </div>

                    @if($karya->isEmpty())
                        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 p-8 text-center">
                            <p class="type-body-sm text-gray-400 dark:text-gray-400">{{ __('Belum ada karya yang dipublikasikan.') }}</p>
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($karya as $item)
                                @php
                                    $roleInTeam = $item->isTeam()
                                        ? ($item->user_id === $profileUser->id
                                            ? ($item->peran_pembuat ?: __('Uploader'))
                                            : ($item->members->firstWhere('id', $profileUser->id)?->pivot?->peran ?: __('Anggota Tim')))
                                        : null;
                                @endphp
                                <x-karya-card :item="$item" :index="$loop->index" :role="$roleInTeam" />
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Sertifikat Terverifikasi --}}
                @if($sertifikat->isNotEmpty())
                    <div x-data="{ activeCert: null }" @keydown.escape.window="activeCert = null">
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="type-card-title-sm text-gray-900 dark:text-gray-50">{{ __('Sertifikat & Lisensi') }}</h2>
                            <span class="text-xs text-gray-400 dark:text-gray-400">{{ $sertifikatTotal }} {{ __('sertifikat') }}</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @foreach($sertifikat as $cert)
                                @php
                                    $certPayload = [
                                        'judul' => $cert->judul,
                                        'penerbit' => $cert->penerbit,
                                        'tanggal' => $cert->tanggal_terbit?->translatedFormat('d M Y'),
                                        'kedaluwarsa' => $cert->tanggal_kedaluwarsa?->translatedFormat('d M Y'),
                                        'nomor' => $cert->nomor_kredensial,
                                        'url_kredensial' => $cert->url_kredensial,
                                        'deskripsi' => $cert->deskripsi,
                                        'file_url' => $cert->file_url,
                                    ];
                                @endphp
                                <article
                                    wire:key="public-cert-{{ $cert->id }}"
                                    class="group flex flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-white transition-colors duration-150 hover:border-sky-500/60 dark:border-gray-800 dark:bg-gray-900 dark:hover:border-sky-500/50"
                                >
                                    <div class="relative aspect-[16/10] overflow-hidden bg-slate-100 dark:bg-gray-950 border-b border-slate-100 dark:border-gray-800">
                                        @if($cert->isImage() && $cert->file_url)
                                            <button
                                                type="button"
                                                @click="activeCert = {{ \Illuminate\Support\Js::from($certPayload) }}"
                                                class="block w-full h-full cursor-pointer"
                                                aria-label="{{ __('Lihat sertifikat') }}: {{ $cert->judul }}"
                                            >
                                                <img
                                                    src="{{ $cert->file_url }}"
                                                    alt="{{ $cert->judul }}"
                                                    loading="lazy"
                                                    class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                                >
                                            </button>
                                        @else
                                            <a
                                                href="{{ $cert->file_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="flex h-full w-full flex-col items-center justify-center gap-2 px-4 text-center hover:bg-slate-50 dark:hover:bg-gray-800/50 transition"
                                            >
                                                <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-rose-200/80 bg-rose-50 text-rose-600 dark:border-rose-500/30 dark:bg-rose-500/15 dark:text-rose-400">
                                                    <x-icon-document-text class="w-6 h-6" />
                                                </span>
                                                <span class="text-xs font-semibold text-slate-700 dark:text-gray-200">{{ __('Dokumen PDF Sertifikat') }}</span>
                                            </a>
                                        @endif

                                        <span class="absolute top-2.5 right-2.5 inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-bold text-emerald-800 border border-emerald-200 dark:bg-emerald-500/20 dark:text-emerald-300 dark:border-emerald-500/30">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            {{ __('Terverifikasi') }}
                                        </span>
                                    </div>

                                    <div class="flex flex-1 flex-col p-4">
                                        <h3 class="text-sm font-semibold text-slate-900 dark:text-gray-50 line-clamp-2 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition-colors">
                                            {{ $cert->judul }}
                                        </h3>
                                        <p class="mt-0.5 text-xs font-medium text-slate-600 dark:text-gray-300 truncate">{{ $cert->penerbit }}</p>
                                        <p class="mt-1 text-[11px] text-slate-500 dark:text-gray-400">
                                            {{ $cert->tanggal_terbit?->translatedFormat('M Y') }}
                                            @if($cert->tanggal_kedaluwarsa)
                                                • {{ $cert->isExpired() ? __('Kedaluwarsa') : __('s.d.') }} {{ $cert->tanggal_kedaluwarsa->translatedFormat('M Y') }}
                                            @endif
                                        </p>

                                        @if($cert->nomor_kredensial)
                                            <p class="mt-1 font-mono text-[11px] text-slate-400 dark:text-gray-500 truncate">ID: {{ $cert->nomor_kredensial }}</p>
                                        @endif

                                        @if($cert->deskripsi)
                                            <p class="mt-1.5 text-xs text-slate-500 dark:text-gray-400 line-clamp-2">{{ $cert->deskripsi }}</p>
                                        @endif

                                        <div class="mt-auto pt-3 flex flex-wrap items-center gap-3 text-xs font-semibold">
                                            @if($cert->isImage() && $cert->file_url)
                                                <button
                                                    type="button"
                                                    @click="activeCert = {{ \Illuminate\Support\Js::from($certPayload) }}"
                                                    class="text-sky-600 dark:text-sky-400 hover:underline cursor-pointer"
                                                >
                                                    {{ __('Lihat Sertifikat') }}
                                                </button>
                                            @elseif($cert->file_url)
                                                <a
                                                    href="{{ $cert->file_url }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="text-sky-600 dark:text-sky-400 hover:underline"
                                                >
                                                    {{ __('Buka PDF') }} &rarr;
                                                </a>
                                            @endif

                                            @if($cert->url_kredensial)
                                                <a
                                                    href="{{ $cert->url_kredensial }}"
                                                    target="_blank"
                                                    rel="noopener noreferrer"
                                                    class="inline-flex items-center gap-1 text-slate-600 dark:text-gray-300 hover:text-sky-600 dark:hover:text-sky-400"
                                                >
                                                    <span>{{ __('Kredensial') }}</span>
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                    </svg>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        {{-- Lightbox Modal Sertifikat Gambar --}}
                        <div
                            x-cloak
                            x-show="activeCert"
                            @click.self="activeCert = null"
                            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/75 backdrop-blur-2xs"
                            role="dialog"
                            aria-modal="true"
                        >
                            <div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-2xl max-w-4xl w-full overflow-hidden">
                                <div class="flex items-start justify-between gap-4 px-5 py-3.5 border-b border-slate-100 dark:border-gray-800">
                                    <div class="min-w-0">
                                        <h3 class="text-sm font-bold text-slate-900 dark:text-gray-50 truncate" x-text="activeCert?.judul"></h3>
                                        <p class="text-xs text-slate-500 dark:text-gray-400 truncate">
                                            <span x-text="activeCert?.penerbit"></span>
                                            <template x-if="activeCert?.tanggal">
                                                <span> • <span x-text="activeCert.tanggal"></span></span>
                                            </template>
                                            <template x-if="activeCert?.nomor">
                                                <span class="font-mono"> • ID: <span x-text="activeCert.nomor"></span></span>
                                            </template>
                                        </p>
                                    </div>
                                    <button
                                        type="button"
                                        @click="activeCert = null"
                                        class="text-slate-400 hover:text-slate-600 dark:hover:text-gray-200 cursor-pointer shrink-0"
                                        aria-label="{{ __('Tutup') }}"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </div>
                                <div class="p-4 bg-slate-50 dark:bg-gray-950 flex items-center justify-center max-h-[70vh] overflow-auto">
                                    <img :src="activeCert?.file_url" :alt="activeCert?.judul" class="max-h-[65vh] w-auto rounded-lg object-contain">
                                </div>
                                <div x-show="activeCert?.deskripsi || activeCert?.url_kredensial" class="px-5 py-3.5 border-t border-slate-100 dark:border-gray-800 flex flex-wrap items-center justify-between gap-3">
                                    <p x-show="activeCert?.deskripsi" x-text="activeCert?.deskripsi" class="text-xs text-slate-600 dark:text-gray-300 flex-1 min-w-0"></p>
                                    <a
                                        x-show="activeCert?.url_kredensial"
                                        :href="activeCert?.url_kredensial"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold transition shrink-0"
                                    >
                                        <span>{{ __('Verifikasi Kredensial') }}</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- Prestasi --}}
                @if($prestasi->isNotEmpty())
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="type-card-title-sm text-gray-900 dark:text-gray-50">{{ __('Prestasi') }}</h2>
                            <span class="text-xs text-gray-400 dark:text-gray-400">{{ $prestasi->count() }} {{ __('prestasi') }}</span>
                        </div>
                        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-100 dark:border-gray-800 divide-y divide-gray-50">
                            @foreach($prestasi as $item)
                                <div class="flex items-start gap-4 p-4">
                                    <div class="w-10 h-10 rounded-xl bg-amber-50 dark:bg-amber-500/10 flex items-center justify-center text-amber-500 shrink-0">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
                                        </svg>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="type-card-title-xs text-gray-900 dark:text-gray-50">{{ $item->judul }}</p>
                                        <p class="type-body-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                            {{ $item->tingkat ?? '-' }}
                                            @if($item->penyelenggara) • {{ $item->penyelenggara }} @endif
                                            @if($item->tanggal_prestasi) • {{ $item->tanggal_prestasi->translatedFormat('M Y') }} @endif
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
