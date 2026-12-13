<div class="p-6 max-w-7xl mx-auto space-y-6">
    {{-- Toast Notifikasi --}}
    @if (session()->has('message'))
        <div
            x-data="{ show: true }"
            x-init="setTimeout(() => show = false, 4000)"
            x-show="show"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 translate-y-4"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0 translate-y-4"
            class="fixed bottom-6 right-6 z-[60] w-auto max-w-sm"
            role="status"
            aria-live="polite"
        >
            <div class="flex items-center gap-3 bg-emerald-600 text-white rounded-xl shadow-lg px-4 py-3">
                <span class="flex items-center justify-center w-7 h-7 rounded-full bg-white/20 shrink-0">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                    </svg>
                </span>
                <span class="text-sm font-medium">{{ session('message') }}</span>
                <button type="button" @click="show = false" class="ml-1 text-white/70 hover:text-white shrink-0" aria-label="{{ __('Tutup notifikasi') }}">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
    @endif

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="type-section-title text-gray-900 dark:text-gray-50">{{ __('Sertifikat Saya') }}</h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ __('Unggah dan pajang sertifikat kursus, pelatihan, atau kompetensi di profil publikmu setelah diverifikasi.') }}</p>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            <a
                href="{{ auth()->user()->profil_url }}"
                target="_blank"
                class="inline-flex items-center gap-1.5 px-3 py-2 border border-slate-200 dark:border-gray-700 text-slate-700 dark:text-gray-200 bg-white dark:bg-gray-900 hover:bg-slate-50 dark:hover:bg-gray-800 rounded-lg text-xs font-bold transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                <span>{{ __('Lihat Profil') }}</span>
            </a>
            <button
                type="button"
                wire:click="openCreateModal"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-lg text-xs font-bold transition cursor-pointer"
            >
                <span class="text-sm leading-none">+</span>
                <span>{{ __('Tambah Sertifikat') }}</span>
            </button>
        </div>
    </div>

    {{-- Filter Status Tabs --}}
    <div class="flex flex-wrap items-center gap-2">
        @php
            $tabs = [
                'all' => __('Semua') . ' (' . $counts['all'] . ')',
                'published' => __('Terverifikasi') . ' (' . $counts['published'] . ')',
                'review' => __('Menunggu Verifikasi') . ' (' . $counts['review'] . ')',
                'draft' => __('Draft / Revisi') . ' (' . $counts['draft'] . ')',
            ];
        @endphp
        @foreach($tabs as $key => $label)
            <button
                type="button"
                wire:click="$set('filterStatus', '{{ $key }}')"
                class="px-3.5 py-1.5 rounded-lg text-xs font-bold border transition-colors cursor-pointer {{ $filterStatus === $key ? 'bg-sky-600 text-white border-sky-600' : 'bg-white dark:bg-gray-900 text-slate-600 dark:text-gray-300 border-slate-200 dark:border-gray-800 hover:border-sky-500/60' }}"
            >
                {{ $label }}
            </button>
        @endforeach
    </div>

    {{-- Certificate Grid --}}
    @if($items->isEmpty())
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-slate-200/90 dark:border-gray-800 p-12 text-center">
            <div class="mx-auto w-12 h-12 rounded-xl bg-sky-50 dark:bg-sky-500/15 text-sky-600 dark:text-sky-400 flex items-center justify-center mb-3">
                <x-icon-academic-cap class="w-6 h-6" />
            </div>
            <h2 class="type-card-title-xs text-slate-900 dark:text-gray-50">
                {{ $filterStatus === 'all' ? __('Belum ada sertifikat') : __('Tidak ada sertifikat di kategori ini') }}
            </h2>
            <p class="text-xs text-slate-500 dark:text-gray-400 mt-1 max-w-md mx-auto">
                {{ $filterStatus === 'all' ? __('Tambahkan sertifikat pelatihan, kompetensi, atau kursus online agar pengunjung bisa melihat pencapaianmu di profil publik.') : __('Coba pilih tab status lain atau tambahkan sertifikat baru.') }}
            </p>
            @if($filterStatus === 'all')
                <button
                    type="button"
                    wire:click="openCreateModal"
                    class="mt-4 inline-flex items-center gap-1.5 px-4 py-2 bg-sky-600 hover:bg-sky-700 text-white rounded-lg text-xs font-bold transition cursor-pointer"
                >
                    <span>+</span>
                    <span>{{ __('Tambah Sertifikat Pertama') }}</span>
                </button>
            @endif
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach($items as $item)
                <article
                    wire:key="sertifikat-{{ $item->id }}"
                    class="flex flex-col overflow-hidden rounded-2xl border border-slate-200/90 bg-white transition-colors duration-150 hover:border-sky-500/60 dark:border-gray-800 dark:bg-gray-900 dark:hover:border-sky-500/50"
                >
                    {{-- Preview Thumbnail --}}
                    <div class="relative aspect-[16/10] overflow-hidden bg-slate-100 dark:bg-gray-950 border-b border-slate-100 dark:border-gray-800">
                        @if($item->isImage() && $item->file_url)
                            <button
                                type="button"
                                wire:click="openPreviewModal({{ $item->id }})"
                                class="block w-full h-full cursor-pointer group"
                                aria-label="{{ __('Pratinjau sertifikat') }}: {{ $item->judul }}"
                            >
                                <img
                                    src="{{ $item->file_url }}"
                                    alt="{{ $item->judul }}"
                                    loading="lazy"
                                    class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-[1.03]"
                                >
                            </button>
                        @else
                            <a
                                href="{{ $item->file_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="flex h-full w-full flex-col items-center justify-center gap-2 px-4 text-center hover:bg-slate-50 dark:hover:bg-gray-800/50 transition"
                            >
                                <span class="flex h-12 w-12 items-center justify-center rounded-xl border border-rose-200/80 bg-rose-50 text-rose-600 dark:border-rose-500/30 dark:bg-rose-500/15 dark:text-rose-400">
                                    <x-icon-document-text class="w-6 h-6" />
                                </span>
                                <span class="text-xs font-semibold text-slate-700 dark:text-gray-200">{{ __('Dokumen PDF Sertifikat') }}</span>
                                <span class="text-[11px] text-sky-600 dark:text-sky-400 font-medium">{{ __('Buka di tab baru') }} &rarr;</span>
                            </a>
                        @endif

                        {{-- Status Badge --}}
                        <div class="absolute top-3 left-3">
                            @if($item->status === 'published')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 dark:bg-emerald-500/20 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    {{ __('Terverifikasi') }}
                                </span>
                            @elseif($item->status === 'review')
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 dark:bg-amber-500/20 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30">
                                    {{ __('Menunggu Verifikasi') }}
                                </span>
                            @elseif($item->catatan_admin)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-800 dark:bg-rose-500/20 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30">
                                    {{ __('Perlu Perbaikan') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 dark:bg-gray-800 dark:text-gray-300 border border-slate-200 dark:border-gray-700">
                                    {{ __('Draft') }}
                                </span>
                            @endif
                        </div>

                        <span class="absolute top-3 right-3 px-2 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wide bg-slate-900/75 text-white">
                            {{ $item->isPdf() ? 'PDF' : __('Gambar') }}
                        </span>
                    </div>

                    {{-- Body --}}
                    <div class="flex flex-1 flex-col p-4 space-y-2.5">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-gray-50 line-clamp-2">{{ $item->judul }}</h3>
                            <p class="text-xs font-medium text-slate-600 dark:text-gray-300 mt-0.5 truncate">{{ $item->penerbit }}</p>
                        </div>

                        <div class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] text-slate-500 dark:text-gray-400">
                            <span>{{ __('Terbit') }} {{ $item->tanggal_terbit?->translatedFormat('M Y') }}</span>
                            @if($item->tanggal_kedaluwarsa)
                                <span>•</span>
                                <span class="{{ $item->isExpired() ? 'text-rose-600 dark:text-rose-400 font-medium' : '' }}">
                                    {{ $item->isExpired() ? __('Kedaluwarsa') : __('Berlaku s.d.') }} {{ $item->tanggal_kedaluwarsa->translatedFormat('M Y') }}
                                </span>
                            @endif
                        </div>

                        @if($item->nomor_kredensial)
                            <p class="text-[11px] font-mono text-slate-500 dark:text-gray-400 truncate">
                                ID: {{ $item->nomor_kredensial }}
                            </p>
                        @endif

                        @if($item->deskripsi)
                            <p class="text-xs text-slate-500 dark:text-gray-400 line-clamp-2">{{ $item->deskripsi }}</p>
                        @endif

                        {{-- Catatan Penolakan --}}
                        @if($item->status === 'draft' && $item->catatan_admin)
                            <div class="p-3 rounded-xl bg-rose-50 dark:bg-rose-500/10 border border-rose-200 dark:border-rose-500/25 text-xs text-rose-800 dark:text-rose-200 space-y-0.5">
                                <p class="font-bold text-[11px] uppercase tracking-wider text-rose-700 dark:text-rose-300">{{ __('Catatan Verifikator') }}</p>
                                <p class="leading-relaxed">{{ $item->catatan_admin }}</p>
                            </div>
                        @endif

                        {{-- Footer Actions --}}
                        <div class="mt-auto pt-3 border-t border-slate-100 dark:border-gray-800 flex flex-wrap items-center justify-between gap-2">
                            <div class="flex items-center gap-2">
                                @if($item->url_kredensial)
                                    <a
                                        href="{{ $item->url_kredensial }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 text-xs font-semibold text-sky-600 dark:text-sky-400 hover:underline"
                                    >
                                        <span>{{ __('Kredensial') }}</span>
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                    </a>
                                @endif
                            </div>

                            <div class="flex items-center gap-1.5">
                                @if($item->status === 'draft')
                                    <button
                                        type="button"
                                        wire:click="submitForReview({{ $item->id }})"
                                        class="px-2.5 py-1.5 rounded-lg text-xs font-bold bg-sky-600 hover:bg-sky-700 text-white transition cursor-pointer"
                                    >
                                        {{ __('Ajukan') }}
                                    </button>
                                @endif
                                <button
                                    type="button"
                                    wire:click="openEditModal({{ $item->id }})"
                                    class="px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-slate-200 dark:border-gray-700 text-slate-700 dark:text-gray-200 hover:bg-slate-50 dark:hover:bg-gray-800 transition cursor-pointer"
                                >
                                    {{ __('Edit') }}
                                </button>
                                <button
                                    type="button"
                                    wire:click="openDeleteModal({{ $item->id }})"
                                    class="px-2.5 py-1.5 rounded-lg text-xs font-semibold border border-rose-200 dark:border-rose-500/30 text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-500/10 transition cursor-pointer"
                                >
                                    {{ __('Hapus') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    {{-- Modal Tambah / Edit Sertifikat --}}
    @if($showFormModal)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-2xs overflow-y-auto"
            role="dialog"
            aria-modal="true"
            aria-labelledby="sertifikat-form-title"
        >
            <div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-2xl max-w-xl w-full p-6 space-y-5 my-8 max-h-[90vh] overflow-y-auto">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 id="sertifikat-form-title" class="type-card-title-sm text-slate-900 dark:text-gray-50">
                            {{ $editingId ? __('Edit Sertifikat') : __('Tambah Sertifikat Baru') }}
                        </h2>
                        <p class="text-xs text-slate-500 dark:text-gray-400 mt-0.5">
                            {{ __('Sertifikat akan tampil di profil publik setelah disetujui Admin, Guru, atau Moderator.') }}
                        </p>
                    </div>
                    <button
                        type="button"
                        wire:click="closeFormModal"
                        class="text-slate-400 hover:text-slate-600 dark:hover:text-gray-200 cursor-pointer"
                        aria-label="{{ __('Tutup') }}"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                @if($editingId && $editingStatus === 'published')
                    <div class="p-3 rounded-xl bg-amber-50 dark:bg-amber-500/15 border border-amber-200 dark:border-amber-500/30 text-xs text-amber-800 dark:text-amber-200">
                        {{ __('Perhatian: Sertifikat ini sudah terverifikasi. Menyimpan perubahan akan memasukkannya kembali ke antrean verifikasi.') }}
                    </div>
                @endif

                <form wire:submit.prevent="save(true)" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1">
                            {{ __('Nama Sertifikat') }} <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            wire:model="judul"
                            maxlength="160"
                            placeholder="Contoh: Belajar Dasar Pemrograman Web"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-950 rounded-lg text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none"
                        >
                        @error('judul') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1">
                            {{ __('Lembaga Penerbit') }} <span class="text-rose-500">*</span>
                        </label>
                        <input
                            type="text"
                            wire:model="penerbit"
                            maxlength="120"
                            placeholder="Contoh: Dicoding Indonesia, BNSP, Cisco Networking Academy"
                            class="w-full px-3 py-2 border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-950 rounded-lg text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none"
                        >
                        @error('penerbit') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1">
                                {{ __('Tanggal Terbit') }} <span class="text-rose-500">*</span>
                            </label>
                            <input
                                type="date"
                                wire:model="tanggal_terbit"
                                max="{{ now()->format('Y-m-d') }}"
                                class="w-full px-3 py-2 border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-950 rounded-lg text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none"
                            >
                            @error('tanggal_terbit') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1">
                                {{ __('Tanggal Kedaluwarsa') }} <span class="text-slate-400 font-normal">({{ __('opsional') }})</span>
                            </label>
                            <input
                                type="date"
                                wire:model="tanggal_kedaluwarsa"
                                class="w-full px-3 py-2 border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-950 rounded-lg text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none"
                            >
                            @error('tanggal_kedaluwarsa') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1">
                                {{ __('Nomor / ID Kredensial') }} <span class="text-slate-400 font-normal">({{ __('opsional') }})</span>
                            </label>
                            <input
                                type="text"
                                wire:model="nomor_kredensial"
                                maxlength="100"
                                placeholder="Contoh: NVP7K1234PR0"
                                class="w-full px-3 py-2 border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-950 rounded-lg text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none"
                            >
                            @error('nomor_kredensial') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1">
                                {{ __('Tautan Kredensial') }} <span class="text-slate-400 font-normal">({{ __('opsional') }})</span>
                            </label>
                            <input
                                type="text"
                                wire:model="url_kredensial"
                                maxlength="500"
                                placeholder="https://dicoding.com/certificates/..."
                                class="w-full px-3 py-2 border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-950 rounded-lg text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none"
                            >
                            @error('url_kredensial') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1">
                            {{ __('Keterangan Singkat') }} <span class="text-slate-400 font-normal">({{ __('opsional') }})</span>
                        </label>
                        <textarea
                            wire:model="deskripsi"
                            rows="2"
                            maxlength="500"
                            placeholder="Ringkasan kompetensi atau materi yang dicapai..."
                            class="w-full px-3 py-2 border border-slate-300 dark:border-gray-700 bg-white dark:bg-gray-950 rounded-lg text-sm focus:ring-2 focus:ring-sky-500 focus:outline-none"
                        ></textarea>
                        @error('deskripsi') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1">
                            {{ __('File Sertifikat (JPG, PNG, WebP, atau PDF — maks. 5 MB)') }}
                            @unless($editingId)
                                <span class="text-rose-500">*</span>
                            @endunless
                        </label>
                        <input
                            type="file"
                            wire:model="file"
                            accept=".jpg,.jpeg,.png,.webp,.pdf,image/jpeg,image/png,image/webp,application/pdf"
                            data-max-size="5242880"
                            data-max-size-label="5 MB"
                            class="w-full text-xs text-slate-600 dark:text-gray-300 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 dark:file:bg-sky-500/15 dark:file:text-sky-300 border border-slate-300 dark:border-gray-700 rounded-lg p-1.5"
                        >
                        <div wire:loading wire:target="file" class="text-xs text-sky-600 dark:text-sky-400 mt-1">
                            {{ __('Mengunggah file...') }}
                        </div>
                        @if($editingId && $existingFileUrl && ! $file)
                            <p class="text-[11px] text-slate-500 dark:text-gray-400 mt-1">
                                {{ __('File saat ini tersimpan') }} ({{ $existingFileType === 'pdf' ? 'PDF' : __('Gambar') }}).
                                <a href="{{ $existingFileUrl }}" target="_blank" rel="noopener noreferrer" class="text-sky-600 dark:text-sky-400 hover:underline">{{ __('Lihat file') }}</a>.
                                {{ __('Biarkan kosong jika tidak ingin mengganti.') }}
                            </p>
                        @endif
                        @error('file') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex flex-wrap items-center justify-end gap-2 pt-3 border-t border-slate-100 dark:border-gray-800">
                        <button
                            type="button"
                            wire:click="closeFormModal"
                            class="px-4 py-2 text-xs font-semibold border border-slate-300 dark:border-gray-700 text-slate-700 dark:text-gray-200 rounded-lg hover:bg-slate-50 dark:hover:bg-gray-800 transition cursor-pointer"
                        >
                            {{ __('Batal') }}
                        </button>
                        <button
                            type="button"
                            wire:click="save(false)"
                            wire:loading.attr="disabled"
                            class="px-4 py-2 text-xs font-bold border border-slate-300 dark:border-gray-700 text-slate-700 dark:text-gray-200 rounded-lg hover:bg-slate-50 dark:hover:bg-gray-800 transition cursor-pointer disabled:opacity-50"
                        >
                            {{ __('Simpan Draft') }}
                        </button>
                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="px-4 py-2 text-xs font-bold bg-sky-600 hover:bg-sky-700 text-white rounded-lg transition cursor-pointer disabled:opacity-50"
                        >
                            {{ __('Simpan & Ajukan Verifikasi') }}
                        </button>
                    </div>
                </form>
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
                        <p class="text-xs text-slate-500 dark:text-gray-400 truncate">{{ $previewItem->penerbit }} • {{ $previewItem->tanggal_terbit?->translatedFormat('d M Y') }}</p>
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

    {{-- Modal Konfirmasi Hapus --}}
    @if($deletingItem)
        <div
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-2xs"
            role="dialog"
            aria-modal="true"
            wire:click.self="closeDeleteModal"
        >
            <div class="bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 rounded-2xl max-w-sm w-full p-6 text-center space-y-4">
                <h3 class="text-base font-bold text-slate-900 dark:text-gray-50">{{ __('Hapus Sertifikat?') }}</h3>
                <p class="text-xs text-slate-500 dark:text-gray-400">
                    {{ __('Sertifikat') }} <strong class="text-slate-800 dark:text-gray-200">"{{ $deletingItem->judul }}"</strong> {{ __('akan dihapus permanen dan tidak lagi tampil di profil publik.') }}
                </p>
                <div class="flex items-center justify-center gap-2.5 pt-2">
                    <button
                        type="button"
                        wire:click="closeDeleteModal"
                        class="px-4 py-2 text-xs font-semibold border border-slate-300 dark:border-gray-700 text-slate-700 dark:text-gray-200 rounded-lg hover:bg-slate-50 dark:hover:bg-gray-800 transition cursor-pointer"
                    >
                        {{ __('Batal') }}
                    </button>
                    <button
                        type="button"
                        wire:click="confirmDelete"
                        class="px-4 py-2 text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white rounded-lg transition cursor-pointer"
                    >
                        {{ __('Ya, Hapus') }}
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
