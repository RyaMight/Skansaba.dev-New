<div class="min-h-screen bg-slate-100 dark:bg-gray-950">
    {{-- Header --}}
    <section class="bg-slate-100 dark:bg-gray-950 pt-6 pb-2 lg:pt-8 lg:pb-3">
        <div class="site-container space-y-4">
            @php
                $viewer = auth()->user();
                $isVerifierViewer = $viewer && $viewer->canVerifyKarya() && ! $karya->hasContributor($viewer->id);
                $backHref = '/karya';
                $backLabel = __('Kembali ke Karya Siswa');

                if ($karya->status !== 'published') {
                    if ($isVerifierViewer) {
                        $backHref = $viewer->isModerator() ? route('moderator.verifikasi') : route('karya-siswa.verifikasi');
                        $backLabel = __('Kembali ke Verifikasi Karya');
                    } elseif ($viewer && $karya->hasContributor($viewer->id)) {
                        $backHref = route('karya-siswa.index');
                        $backLabel = __('Kembali ke Karya Saya');
                    }
                }
            @endphp

            {{-- Back Button --}}
            <div class="flex justify-center">
                <a href="{{ $backHref }}" class="btn-morph btn-morph--primary type-button inline-flex">
                    <svg class="btn-morph__icon btn-morph__icon--back w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    {{ $backLabel }}
                </a>
            </div>

            {{-- Private Preview Notice Banner --}}
            @if($karya->status !== 'published')
                <div class="rounded-xl border px-4 py-3 flex items-start gap-3 {{ $karya->status === 'review' ? 'bg-amber-50/90 dark:bg-amber-500/10 border-amber-200 dark:border-amber-500/30 text-amber-900 dark:text-amber-200' : 'bg-sky-50/90 dark:bg-sky-500/10 border-sky-200 dark:border-sky-500/30 text-sky-900 dark:text-sky-200' }}">
                    <svg class="w-5 h-5 shrink-0 mt-0.5 {{ $karya->status === 'review' ? 'text-amber-600 dark:text-amber-400' : 'text-sky-600 dark:text-sky-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <div class="text-xs leading-relaxed">
                        <div class="flex flex-wrap items-center gap-2 mb-0.5">
                            <span class="font-bold uppercase tracking-wider text-[11px]">
                                @if($karya->status === 'review')
                                    {{ __('Mode Preview • Dalam Verifikasi') }}
                                @else
                                    {{ __('Mode Preview • Draft Privat') }}
                                @endif
                            </span>
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $karya->status === 'review' ? 'bg-amber-200/80 dark:bg-amber-500/30 text-amber-950 dark:text-amber-100' : 'bg-sky-200/80 dark:bg-sky-500/30 text-sky-950 dark:text-sky-100' }}">
                                {{ __('Belum Terpublikasi') }}
                            </span>
                        </div>
                        <p class="opacity-90">
                            @if($karya->status === 'review')
                                {{ __('Ini adalah pratinjau tampilan asli ketika karya dipublikasikan. Halaman ini bersifat privat dan hanya dapat diakses oleh pembuat') }}{{ $karya->isTeam() ? __(' beserta anggota tim') : '' }} {{ __('serta peninjau verifikasi.') }}
                            @else
                                {{ __('Ini adalah pratinjau tampilan asli ketika karya dipublikasikan nanti. Halaman ini bersifat privat dan hanya dapat dilihat oleh kamu') }}{{ $karya->isTeam() ? __(' dan anggota tim') : '' }}{{ __(', tidak dapat dibuka oleh orang lain.') }}
                            @endif
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Content --}}
    <section class="pt-4 pb-14 lg:pt-6 lg:pb-20">
        <div class="site-container">
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm overflow-hidden">
                {{-- Featured Image --}}
                @if($karya->gambar_url)
                    <img src="{{ $karya->gambar_url }}" alt="{{ $karya->judul }}" class="w-full aspect-video object-cover">
                @else
                    <div class="w-full aspect-video bg-gradient-to-br from-gray-200 to-gray-300"></div>
                @endif

                <div class="p-4 sm:p-8">
                    {{-- Kategori, Tahun & Badge Team + Like (di luar gambar) --}}
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            @if($karya->kategori || $karya->tahun)
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-sm font-bold" style="background-color: color-mix(in srgb, {{ $globalSettings->primary_color_style }} 14%, transparent); color: {{ $globalSettings->primary_color_style }}">
                                    @if($karya->kategori)
                                        <span>{{ $karya->kategori }}</span>
                                    @endif
                                    @if($karya->kategori && $karya->tahun)
                                        <span class="opacity-50" aria-hidden="true">·</span>
                                    @endif
                                    @if($karya->tahun)
                                        <span class="tabular-nums">{{ $karya->tahun }}</span>
                                    @endif
                                </span>
                            @endif

                            @if($karya->isTeam())
                                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 border border-sky-200/80 dark:border-sky-500/30">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span>{{ __('Team') }}{{ $karya->nama_tim ? ' · ' . $karya->nama_tim : '' }}</span>
                                </span>
                            @endif
                        </div>

                        @if($karya->status === 'published')
                            <livewire:karya-like-button :karya-id="$karya->id" :key="'like-detail-'.$karya->id" />
                        @endif
                    </div>

                    {{-- Tags --}}
                    @if(count($karya->tags ?? []) > 0)
                        <div class="flex flex-wrap items-center gap-3 mb-6">
                            @foreach($karya->tags ?? [] as $tag)
                                <span class="inline-block px-3 py-1 text-sm font-bold bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 border border-sky-100 dark:border-sky-500/30 rounded-full">{{ $tag }}</span>
                            @endforeach
                        </div>
                    @endif

                    {{-- Title --}}
                    <h1 class="type-page-title text-gray-900 dark:text-gray-50 mb-4">{{ $karya->judul }}</h1>

                    {{-- Author Info --}}
                    @if($karya->isTeam())
                        @php
                            $contributorsTop = collect([$karya->user])->filter()->concat($karya->members);
                        @endphp
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-6 pb-6 border-b border-gray-100 dark:border-gray-800">
                            <a href="#kontributor-proyek" class="inline-flex items-center gap-3 text-gray-700 dark:text-gray-200 hover:text-sky-600 transition group">
                                <div class="flex -space-x-2 shrink-0">
                                    @foreach($contributorsTop->take(4) as $cUser)
                                        <div class="w-9 h-9 {{ $cUser->photoFrameClass('rounded-lg') }} overflow-hidden bg-slate-100 dark:bg-gray-800 ring-2 ring-white dark:ring-gray-900 shrink-0">
                                            @if($cUser->photo_url)
                                                <img src="{{ $cUser->photo_url }}" alt="{{ $cUser->name }}" class="w-full h-full object-cover">
                                            @else
                                                <div class="w-full h-full bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 flex items-center justify-center text-xs font-bold">
                                                    {{ $cUser->initials() }}
                                                </div>
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                                <div>
                                    <p class="font-bold text-gray-900 dark:text-gray-50 group-hover:text-sky-600 transition text-sm">
                                        {{ $karya->nama_tim ?: __('Proyek Kolaborasi Tim') }} • {{ $karya->contributorsCount() }} {{ __('Kontributor') }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 truncate max-w-md">
                                        {{ $contributorsTop->pluck('name')->join(', ') }}
                                    </p>
                                </div>
                            </a>
                            <a href="#kontributor-proyek" class="text-xs font-bold text-sky-600 dark:text-sky-400 hover:underline">
                                {{ __('Lihat Kontributor ↓') }}
                            </a>
                        </div>
                    @elseif($karya->user && $karya->user->isSiswa())
                        <div class="flex flex-wrap items-center justify-between gap-3 mb-6 pb-6 border-b border-gray-100 dark:border-gray-800">
                            <a href="{{ $karya->user->profil_url }}" class="inline-flex items-center gap-3 text-gray-700 dark:text-gray-200 hover:text-sky-600 transition group">
                                <div class="w-10 h-10 {{ $karya->user->photoFrameClass('rounded-lg') }} overflow-hidden bg-slate-100 dark:bg-gray-800 ring-2 ring-gray-100 dark:ring-gray-700 shrink-0">
                                    @if($karya->user->photo_url)
                                        <img src="{{ $karya->user->photo_url }}" alt="{{ $karya->user->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 flex items-center justify-center text-sm font-bold">
                                            {{ $karya->user->initials() }}
                                        </div>
                                    @endif
                                </div>
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="font-bold text-gray-900 dark:text-gray-50 group-hover:text-sky-600 transition text-sm">{{ $karya->user->name }}</span>
                                        @if($karya->user->isModerator())
                                            <x-moderator-badge size="xs" />
                                        @endif
                                        @foreach($karya->user->verified_tags_list as $vTag)
                                            <x-verified-tag-badge :tag="$vTag" />
                                        @endforeach
                                    </div>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ __('Penulis & Pembuat Karya') }}</p>
                                </div>
                            </a>
                        </div>
                    @elseif($karya->nama_siswa)
                        <div class="flex items-center gap-2 text-gray-600 dark:text-gray-300 mb-6 pb-6 border-b border-gray-100 dark:border-gray-800">
                            <svg class="w-5 h-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/>
                            </svg>
                            <span class="font-medium text-gray-900 dark:text-gray-50">{{ $karya->nama_siswa }}</span>
                            <span class="text-gray-400">•</span>
                            <span class="text-gray-500 dark:text-gray-400">RPL</span>
                        </div>
                    @endif

                    {{-- Share --}}
                    @if($karya->status === 'published')
                        <div class="flex justify-end mb-6">
                            <x-share-buttons :url="route('karya.detail', $karya->id)" :title="$karya->judul" />
                        </div>
                    @endif

                    {{-- Description --}}
                    @if($karya->deskripsi)
                        <div class="prose prose-lg max-w-none mb-8">
                            {!! $karya->deskripsi_html !!}
                        </div>
                    @endif

                    {{-- Teknologi --}}
                    @if($karya->teknologi && is_array($karya->teknologi) && count($karya->teknologi) > 0)
                        <div class="mb-8">
                            <h3 class="type-subsection-title text-gray-900 dark:text-gray-50 mb-3">{{ __('Teknologi yang Digunakan') }}</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach($karya->teknologi as $tech)
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-bold bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-gray-100">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Tangkapan Layar (Screenshots) Aplikasi --}}
                    @if(count($karya->screenshots ?? []) > 0)
                        <div class="mb-8">
                            <div class="flex items-center gap-2 mb-3">
                                <h3 class="type-subsection-title text-gray-900 dark:text-gray-50">{{ __('Tangkapan Layar Aplikasi') }}</h3>
                                <span class="text-xs px-2 py-0.5 rounded-full font-bold bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 border border-sky-100 dark:border-sky-500/30">
                                    {{ count($karya->screenshots) }} {{ __('Foto') }}
                                </span>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3">
                                @foreach($karya->screenshots as $index => $shot)
                                    <a href="{{ \Illuminate\Support\Facades\Storage::url($shot) }}" target="_blank" class="group relative aspect-video rounded-xl overflow-hidden border border-slate-200 dark:border-gray-800 bg-slate-100 dark:bg-gray-800 hover:border-sky-500/70 transition shadow-2xs block">
                                        <img src="{{ \Illuminate\Support\Facades\Storage::url($shot) }}" alt="{{ $karya->judul }} Screenshot {{ $index + 1 }}" class="w-full h-full object-cover group-hover:scale-102 transition duration-300">
                                        <div class="absolute inset-0 bg-slate-900/40 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                                            <span class="text-xs font-bold text-white bg-slate-900/80 px-2.5 py-1 rounded-lg backdrop-blur-xs flex items-center gap-1.5">
                                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                {{ __('Buka Gambar') }}
                                            </span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Video Demo Karya --}}
                    @if($karya->video_url)
                        <div class="mb-8">
                            <div class="flex items-center gap-2 mb-3">
                                <h3 class="type-subsection-title text-gray-900 dark:text-gray-50">{{ __('Video Demo Karya') }}</h3>
                            </div>
                            <div class="rounded-xl overflow-hidden border border-slate-200 dark:border-gray-800 bg-slate-900">
                                <video
                                    src="{{ $karya->video_url }}"
                                    class="w-full aspect-video object-contain bg-black"
                                    controls
                                    preload="metadata"
                                    playsinline
                                ></video>
                            </div>
                        </div>
                    @endif

                    {{-- Action Buttons --}}
                    <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 pt-6 border-t border-gray-100 dark:border-gray-800">
                        @if($karya->url_demo)
                            <a href="{{ $karya->url_demo }}" target="_blank" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 sm:px-6 sm:py-3 rounded-lg font-medium text-white hover:opacity-90 transition" style="background-color: {{ $globalSettings->primary_color_style }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                {{ __('Lihat Demo') }}
                            </a>
                        @endif

                        @if($karya->url_repo)
                            <a href="{{ $karya->url_repo }}" target="_blank" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 sm:px-6 sm:py-3 rounded-lg font-bold border-2 hover:bg-gray-50 dark:hover:bg-gray-800 transition" style="border-color: {{ $globalSettings->primary_color_style }}; color: {{ $globalSettings->primary_color_style }}">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M12.316 3.051a1 1 0 01.633 1.265l-4 12a1 1 0 11-1.898-.632l4-12a1 1 0 011.265-.633zM5.707 6.293a1 1 0 010 1.414L3.414 10l2.293 2.293a1 1 0 11-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 0zm8.586 0a1 1 0 011.414 0l3 3a1 1 0 010 1.414l-3 3a1 1 0 11-1.414-1.414L16.586 10l-2.293-2.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                                {{ __('Source Code') }}
                            </a>
                        @endif
                    </div>

                    {{-- Kontributor Proyek (Team ala GitHub) atau Tentang Pembuat Karya (Personal) --}}
                    @if($karya->isTeam())
                        @php
                            $allContributors = collect();
                            if ($karya->user) {
                                $allContributors->push([
                                    'user' => $karya->user,
                                    'is_lead' => true,
                                    'peran' => $karya->peran_pembuat ?: __('Pembuat Utama'),
                                ]);
                            }
                            foreach ($karya->members as $member) {
                                $allContributors->push([
                                    'user' => $member,
                                    'is_lead' => false,
                                    'peran' => $member->pivot?->peran ?: __('Anggota Tim'),
                                ]);
                            }
                        @endphp
                        <div id="kontributor-proyek" class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-800">
                            <div class="p-5 sm:p-6 bg-slate-50 dark:bg-gray-800/60 border border-slate-200/80 dark:border-gray-700 rounded-2xl space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <div class="flex items-center gap-2">
                                        <h3 class="type-card-title-sm text-gray-900 dark:text-gray-50">{{ __('Kontributor Proyek') }}</h3>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold bg-white dark:bg-gray-900 text-slate-700 dark:text-gray-200 border border-slate-200 dark:border-gray-700">
                                            {{ $allContributors->count() }}
                                        </span>
                                    </div>
                                    <span class="text-xs text-slate-500 dark:text-gray-400">{{ __('Klik kontributor untuk membuka profil siswa') }}</span>
                                </div>

                                <div class="space-y-2.5">
                                    @foreach($allContributors as $entry)
                                        @php($cUser = $entry['user'])
                                        <a
                                            href="{{ $cUser->profil_url }}"
                                            class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3.5 rounded-xl bg-white dark:bg-gray-900 border {{ $entry['is_lead'] ? 'border-sky-200 dark:border-sky-500/30' : 'border-slate-200/80 dark:border-gray-700' }} hover:border-sky-500 dark:hover:border-sky-400 transition group"
                                        >
                                            <div class="flex items-center gap-3.5 min-w-0">
                                                <div class="w-11 h-11 {{ $cUser->photoFrameClass('rounded-xl') }} overflow-hidden bg-slate-200 dark:bg-gray-700 ring-2 ring-white dark:ring-gray-800 shrink-0">
                                                    @if($cUser->photo_url)
                                                        <img src="{{ $cUser->photo_url }}" alt="{{ $cUser->name }}" class="w-full h-full object-cover">
                                                    @else
                                                        <div class="w-full h-full bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 flex items-center justify-center text-sm font-bold">
                                                            {{ $cUser->initials() }}
                                                        </div>
                                                    @endif
                                                </div>
                                                <div class="min-w-0">
                                                    <div class="flex flex-wrap items-center gap-1.5">
                                                        <h4 class="font-bold text-sm text-gray-900 dark:text-gray-50 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition truncate">{{ $cUser->name }}</h4>
                                                        @if($entry['is_lead'])
                                                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-sky-50 dark:bg-sky-500/20 text-sky-700 dark:text-sky-300 border border-sky-200/70 dark:border-sky-500/30">
                                                                {{ __('Pembuat Utama') }}
                                                            </span>
                                                        @endif
                                                        @if($cUser->isModerator())
                                                            <x-moderator-badge size="xs" />
                                                        @endif
                                                        @foreach($cUser->verified_tags_list as $vTag)
                                                            <x-verified-tag-badge :tag="$vTag" />
                                                        @endforeach
                                                    </div>
                                                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 truncate">
                                                        {{ '@' . ($cUser->username ?: $cUser->id) }} • RPL
                                                    </p>
                                                </div>
                                            </div>

                                            <div class="flex items-center justify-between sm:justify-end gap-2 shrink-0">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 dark:bg-gray-800 text-slate-700 dark:text-gray-200 border border-slate-200/70 dark:border-gray-700">
                                                    {{ $entry['peran'] }}
                                                </span>
                                                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-lg text-xs font-bold text-slate-700 dark:text-gray-200 bg-slate-50 dark:bg-gray-800 border border-slate-200 dark:border-gray-700 group-hover:border-sky-500 group-hover:text-sky-600 dark:group-hover:text-sky-400 transition">
                                                    <span>{{ __('Lihat Profil') }}</span>
                                                    <span aria-hidden="true">&nearr;</span>
                                                </span>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @elseif($karya->user && $karya->user->isSiswa())
                        <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-800">
                            <div class="p-5 bg-slate-50 dark:bg-gray-800/80 border border-slate-200/80 dark:border-gray-700 rounded-2xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                <div class="flex items-start sm:items-center gap-4 min-w-0">
                                    <div class="w-14 h-14 {{ $karya->user->photoFrameClass() }} overflow-hidden bg-slate-200 dark:bg-gray-700 ring-2 ring-white dark:ring-gray-800 shadow-xs shrink-0">
                                        @if($karya->user->photo_url)
                                            <img src="{{ $karya->user->photo_url }}" alt="{{ $karya->user->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 flex items-center justify-center text-base font-bold">
                                                {{ $karya->user->initials() }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h4 class="type-card-title-sm text-gray-900 dark:text-gray-50 truncate">{{ $karya->user->name }}</h4>
                                            @if($karya->user->isModerator())
                                                <x-moderator-badge size="xs" />
                                            @endif
                                            @foreach($karya->user->verified_tags_list as $vTag)
                                                <x-verified-tag-badge :tag="$vTag" />
                                            @endforeach
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                            {{ '@' . ($karya->user->username ?: $karya->user->id) }}
                                            @if($karya->user->bio)
                                                • {{ Str::limit($karya->user->bio, 80) }}
                                            @endif
                                        </p>

                                        {{-- Keahlian / Tech Stack Siswa --}}
                                        @if(count($karya->user->keahlian_list) > 0)
                                            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                                                <span class="text-[10px] font-semibold uppercase tracking-wider text-gray-400 mr-0.5 flex items-center gap-1">
                                                    <svg class="w-3 h-3 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                                    </svg>
                                                    <span>Tech Stack:</span>
                                                </span>
                                                @foreach($karya->user->keahlian_list as $skill)
                                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 border border-sky-200/70 dark:border-sky-500/30 rounded-md text-[11px] font-bold">
                                                        <svg class="w-3 h-3 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                        </svg>
                                                        <span>{{ $skill }}</span>
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <a
                                    href="{{ $karya->user->profil_url }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white dark:bg-gray-900 border border-slate-300 dark:border-gray-600 hover:border-sky-500 text-slate-700 dark:text-gray-200 hover:text-sky-600 rounded-lg text-xs font-bold shadow-2xs transition shrink-0"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    <span>{{ __('Lihat Profil Siswa') }}</span>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Related Karya --}}
            @if($relatedKaryas->count() > 0)
                <div class="mt-12">
                    <h2 class="type-section-title text-gray-900 dark:text-gray-50 mb-6">{{ __('Karya Lainnya') }}</h2>
                    <div class="grid md:grid-cols-3 gap-6">
                        @foreach($relatedKaryas as $related)
                            <a href="/karya/{{ $related->id }}" class="bg-white dark:bg-gray-900 rounded-lg overflow-hidden shadow-sm hover:shadow-lg transition group">
                                @if($related->gambar_url)
                                    <img src="{{ $related->gambar_url }}" alt="{{ $related->judul }}" class="w-full aspect-video object-cover group-hover:scale-105 transition duration-300">
                                @else
                                    <div class="w-full aspect-video bg-gradient-to-br from-gray-200 to-gray-300"></div>
                                @endif
                                <div class="p-4">
                                    <div class="flex items-start justify-between gap-2 mb-1">
                                        <h3 class="type-card-title-sm text-gray-900 dark:text-gray-50 line-clamp-2">{{ $related->judul }}</h3>
                                        @if($related->isTeam())
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-50 dark:bg-sky-500/15 text-sky-700 dark:text-sky-300 border border-sky-200/70 dark:border-sky-500/30 shrink-0">{{ __('Team') }}</span>
                                        @endif
                                    </div>
                                    <p class="type-body-sm text-gray-600 dark:text-gray-300">
                                        {{ $related->isTeam() ? ($related->nama_tim ?: $related->nama_siswa . ' · ' . $related->contributorsCount() . ' ' . __('kontributor')) : $related->nama_siswa }}
                                    </p>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
</div>
