<div class="min-h-screen bg-slate-50 dark:bg-gray-950 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="type-section-title text-slate-900 dark:text-gray-50">{{ __('Verifikasi Sertifikat Siswa') }}</h1>
                <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">{{ __('Periksa keaslian dokumen dan data sertifikat sebelum ditampilkan di profil publik siswa.') }}</p>
            </div>
        </div>

        @if(auth()->user()->isModerator())
            <div class="p-4 bg-amber-50 dark:bg-amber-500/15 border border-amber-200 dark:border-amber-500/30 rounded-xl flex items-start gap-3 text-sm text-amber-800 dark:text-amber-200">
                <svg class="w-5 h-5 text-amber-600 dark:text-amber-400 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                </svg>
                <div>
                    <p class="font-bold">{{ __('Mode Moderator') }}</p>
                    <p class="text-xs mt-0.5">{{ __('Anda dapat memverifikasi sertifikat siswa lain. Sertifikat milik sendiri tidak ditampilkan dan tidak dapat diverifikasi.') }}</p>
                </div>
            </div>
        @endif

        {{-- Flash Messages --}}
        @if(session()->has('message'))
            <div class="bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-200 px-4 py-3 rounded-xl flex items-center justify-between text-sm">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>{{ session('message') }}</span>
                </div>
                <button type="button" @click="$el.parentElement.remove()" class="text-emerald-600 dark:text-emerald-400 hover:text-emerald-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif
        @if(session()->has('error'))
            <div class="bg-rose-50 dark:bg-rose-500/15 border border-rose-200 dark:border-rose-500/30 text-rose-800 dark:text-rose-200 px-4 py-3 rounded-xl text-sm flex items-center gap-2">
                <svg class="w-5 h-5 text-rose-600 dark:text-rose-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if($sertifikatList->isEmpty())
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-slate-200/90 dark:border-gray-800 p-16 text-center">
                <div class="mx-auto flex items-center justify-center h-14 w-14 rounded-full bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200 dark:border-emerald-500/30 mb-4">
                    <svg class="h-7 w-7 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h2 class="type-card-title-sm text-slate-900 dark:text-gray-50">{{ __('Tidak ada sertifikat yang menunggu verifikasi') }}</h2>
                <p class="text-sm text-slate-500 dark:text-gray-400 mt-1 max-w-md mx-auto">{{ __('Semua pengajuan sertifikat siswa saat ini telah selesai ditinjau.') }}</p>
            </div>
        @else
            <div class="space-y-5">
                @foreach($sertifikatList as $item)
                    <article
                        wire:key="verif-sertifikat-{{ $item->id }}"
                        class="bg-white dark:bg-gray-900 rounded-2xl border border-slate-200/90 dark:border-gray-800 overflow-hidden"
                    >
                        <div class="grid grid-cols-1 lg:grid-cols-[280px_1fr] gap-0">
                            {{-- Preview Area --}}
                            <div class="bg-slate-100 dark:bg-gray-950 border-b lg:border-b-0 lg:border-r border-slate-100 dark:border-gray-800 flex items-center justify-center min-h-[200px] relative">
                                @if($item->isImage() && $item->file_url)
                                    <button
                                        type="button"
                                        wire:click="openPreviewModal({{ $item->id }})"
                                        class="block w-full h-full cursor-pointer group"
                                        aria-label="{{ __('Perbesar pratinjau') }}: {{ $item->judul }}"
                                    >
                                        <img
                                            src="{{ $item->file_url }}"
                                            alt="{{ $item->judul }}"
                                            class="w-full h-full max-h-64 object-cover transition-transform duration-300 group-hover:scale-[1.02]"
                                        >
                                    </button>
                                @else
                                    <a
                                        href="{{ $item->file_url }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="flex flex-col items-center justify-center gap-2 p-6 text-center hover:bg-slate-50 dark:hover:bg-gray-800/50 w-full h-full transition"
                                    >
                                        <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-rose-200 bg-rose-50 text-rose-600 dark:border-rose-500/30 dark:bg-rose-500/15 dark:text-rose-400">
                                            <x-icon-document-text class="w-6 h-6" />
                                        </span>
                                        <span class="text-xs font-bold text-slate-700 dark:text-gray-200">{{ __('Dokumen PDF') }}</span>
                                        <span class="text-xs text-sky-600 dark:text-sky-400 font-semibold">{{ __('Buka & Periksa PDF') }} &rarr;</span>
                                    </a>
                                @endif
                            </div>

                            {{-- Details & Actions --}}
                            <div class="p-5 flex flex-col justify-between gap-4">
                                <div class="space-y-3">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div class="flex items-center gap-2.5 min-w-0">
                                            <div class="w-9 h-9 rounded-full bg-sky-100 dark:bg-sky-500/20 text-sky-700 dark:text-sky-300 font-bold text-xs flex items-center justify-center shrink-0 overflow-hidden">
                                                @if($item->user?->photo_url)
                                                    <img src="{{ $item->user->photo_url }}" alt="{{ $item->user->name }}" class="w-full h-full object-cover">
                                                @else
                                                    {{ $item->user?->initials() ?? '?' }}
                                                @endif
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-xs font-bold text-slate-900 dark:text-gray-50 truncate notranslate" translate="no">{{ $item->user?->name ?? 'Siswa' }}</p>
                                                <p class="text-[11px] text-slate-500 dark:text-gray-400 truncate">
                                                    {{ $item->user?->kelas ?: ($item->user?->jurusan_code ?: 'RPL') }}
                                                    @if($item->user?->nisn) • NIS {{ $item->user->nisn }} @endif
                                                </p>
                                            </div>
                                        </div>
                                        <span class="text-[11px] text-slate-400 dark:text-gray-500">
                                            {{ __('Diajukan') }} {{ $item->updated_at?->diffForHumans() }}
                                        </span>
                                    </div>

                                    <div>
                                        <h2 class="text-base font-bold text-slate-900 dark:text-gray-50">{{ $item->judul }}</h2>
                                        <p class="text-xs font-semibold text-slate-600 dark:text-gray-300 mt-0.5">{{ $item->penerbit }}</p>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 dark:text-gray-400">
                                        <span>{{ __('Terbit') }}: <strong class="text-slate-700 dark:text-gray-200">{{ $item->tanggal_terbit?->translatedFormat('d M Y') }}</strong></span>
                                        @if($item->tanggal_kedaluwarsa)
                                            <span>{{ __('Kedaluwarsa') }}: <strong class="text-slate-700 dark:text-gray-200">{{ $item->tanggal_kedaluwarsa->translatedFormat('d M Y') }}</strong></span>
                                        @endif
                                        @if($item->nomor_kredensial)
                                            <span class="font-mono">ID: {{ $item->nomor_kredensial }}</span>
                                        @endif
                                    </div>

                                    @if($item->deskripsi)
                                        <p class="text-xs text-slate-600 dark:text-gray-300 leading-relaxed">{{ $item->deskripsi }}</p>
                                    @endif

                                    <div class="flex flex-wrap items-center gap-3 pt-1">
                                        @if($item->isImage())
                                            <button
                                                type="button"
                                                wire:click="openPreviewModal({{ $item->id }})"
                                                class="inline-flex items-center gap-1 text-xs font-semibold text-sky-600 dark:text-sky-400 hover:underline cursor-pointer"
                                            >
                                                {{ __('Perbesar Gambar') }}
                                            </button>
                                        @elseif($item->file_url)
                                            <a
                                                href="{{ $item->file_url }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 text-xs font-semibold text-sky-600 dark:text-sky-400 hover:underline"
                                            >
                                                {{ __('Buka File PDF') }} &rarr;
                                            </a>
                                        @endif

                                        @if($item->url_kredensial)
                                            <a
                                                href="{{ $item->url_kredensial }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="inline-flex items-center gap-1 text-xs font-semibold text-emerald-600 dark:text-emerald-400 hover:underline"
                                            >
                                                <span>{{ __('Cek Link Kredensial') }}</span>
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                </svg>
                                            </a>
                                        @endif
                                    </div>
                                </div>

                                <div class="pt-4 border-t border-slate-100 dark:border-gray-800 flex flex-wrap items-center justify-end gap-2">
                                    <button
                                        type="button"
                                        wire:click="openRejectModal({{ $item->id }})"
                                        class="px-3.5 py-2 rounded-lg text-xs font-bold border border-rose-200 dark:border-rose-500/30 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 transition cursor-pointer"
                                    >
                                        {{ __('Tolak & Minta Perbaikan') }}
                                    </button>
                                    <button
                                        type="button"
                                        wire:click="openApproveModal({{ $item->id }})"
                                        class="px-4 py-2 rounded-lg text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition cursor-pointer"
                                    >
                                        {{ __('Setujui & Publikasikan') }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Modal Konfirmasi Setujui --}}
    @if($approvingItem)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-2xs"
            role="dialog"
            aria-modal="true"
            wire:click.self="closeApproveModal"
        >
            <div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-2xl max-w-md w-full p-6 space-y-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-gray-50">{{ __('Setujui Sertifikat?') }}</h3>
                <p class="text-xs text-slate-600 dark:text-gray-300 leading-relaxed">
                    {{ __('Sertifikat') }} <strong class="text-slate-900 dark:text-white">"{{ $approvingItem->judul }}"</strong> {{ __('dari') }} <strong class="text-slate-900 dark:text-white notranslate" translate="no">{{ $approvingItem->user?->name }}</strong> {{ __('akan langsung ditampilkan di profil publik siswa.') }}
                </p>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button
                        type="button"
                        wire:click="closeApproveModal"
                        class="px-4 py-2 text-xs font-semibold border border-slate-300 dark:border-gray-700 text-slate-700 dark:text-gray-200 rounded-lg hover:bg-slate-50 dark:hover:bg-gray-800 transition cursor-pointer"
                    >
                        {{ __('Batal') }}
                    </button>
                    <button
                        type="button"
                        wire:click="confirmApprove"
                        class="px-4 py-2 text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg transition cursor-pointer"
                    >
                        {{ __('Ya, Setujui & Publikasikan') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Penolakan --}}
    @if($rejectingItem)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-2xs"
            role="dialog"
            aria-modal="true"
            wire:click.self="closeRejectModal"
        >
            <div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-2xl max-w-md w-full p-6 space-y-4">
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-gray-50">{{ __('Tolak Sertifikat') }}</h3>
                    <p class="text-xs text-slate-500 dark:text-gray-400 mt-0.5">{{ $rejectingItem->judul }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1">
                        {{ __('Alasan Penolakan / Catatan Perbaikan') }} <span class="text-rose-500">*</span>
                    </label>
                    <textarea
                        wire:model="rejectNotes.{{ $rejectingItem->id }}"
                        rows="3"
                        placeholder="Jelaskan bagian yang perlu diperbaiki siswa (minimal 10 karakter)..."
                        class="w-full px-3 py-2 border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-950 rounded-lg text-sm focus:ring-2 focus:ring-rose-500 focus:outline-none"
                    ></textarea>
                    @error('rejectNotes.' . $rejectingItem->id)
                        <p class="text-rose-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="flex items-center justify-end gap-2 pt-2">
                    <button
                        type="button"
                        wire:click="closeRejectModal"
                        class="px-4 py-2 text-xs font-semibold border border-slate-300 dark:border-gray-700 text-slate-700 dark:text-gray-200 rounded-lg hover:bg-slate-50 dark:hover:bg-gray-800 transition cursor-pointer"
                    >
                        {{ __('Batal') }}
                    </button>
                    <button
                        type="button"
                        wire:click="confirmReject"
                        class="px-4 py-2 text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white rounded-lg transition cursor-pointer"
                    >
                        {{ __('Kirim Penolakan') }}
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Modal Pratinjau Gambar --}}
    @if($previewItem)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/75 backdrop-blur-2xs"
            role="dialog"
            aria-modal="true"
            wire:click.self="closePreviewModal"
        >
            <div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-2xl max-w-4xl w-full overflow-hidden">
                <div class="flex items-center justify-between gap-4 px-5 py-3.5 border-b border-slate-100 dark:border-gray-800">
                    <div class="min-w-0">
                        <h3 class="text-sm font-bold text-slate-900 dark:text-gray-50 truncate">{{ $previewItem->judul }}</h3>
                        <p class="text-xs text-slate-500 dark:text-gray-400 truncate">{{ $previewItem->penerbit }} • {{ $previewItem->user?->name }}</p>
                    </div>
                    <button
                        type="button"
                        wire:click="closePreviewModal"
                        class="text-slate-400 hover:text-slate-600 dark:hover:text-gray-200 cursor-pointer shrink-0"
                        aria-label="{{ __('Tutup pratinjau') }}"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <div class="p-4 bg-slate-50 dark:bg-gray-950 flex items-center justify-center max-h-[75vh] overflow-auto">
                    @if($previewItem->isImage() && $previewItem->file_url)
                        <img src="{{ $previewItem->file_url }}" alt="{{ $previewItem->judul }}" class="max-h-[70vh] w-auto rounded-lg object-contain">
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
