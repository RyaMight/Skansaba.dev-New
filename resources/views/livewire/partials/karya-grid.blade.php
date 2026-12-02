{{-- Grid Karya Siswa: kartu showcase minimalis (cover, kategori, judul, deskripsi). --}}
<div class="space-y-6">
    {{-- Filter Tipe Karya & Kategori: urutan (sort) ada di header. --}}
    <div class="space-y-3">
        {{-- Segmented Filter Tipe Karya (Semua / Personal / Team) --}}
        <div class="flex flex-wrap items-center justify-between gap-2">
            <div class="inline-flex items-center p-1 rounded-xl bg-white dark:bg-gray-900 border border-slate-200 dark:border-gray-800 shadow-2xs" role="group" aria-label="{{ __('Filter tipe karya') }}">
                <button
                    type="button"
                    wire:click="$set('filterTipe', '')"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors cursor-pointer {{ $filterTipe === '' ? 'bg-sky-600 text-white shadow-xs' : 'text-slate-600 dark:text-gray-300 hover:text-slate-900 dark:hover:text-white' }}"
                >
                    {{ __('Semua') }} ({{ $publishedTipeCounts['all'] ?? $totalKaryaCount }})
                </button>
                <button
                    type="button"
                    wire:click="$set('filterTipe', 'personal')"
                    class="px-3 py-1.5 rounded-lg text-xs font-bold transition-colors cursor-pointer {{ $filterTipe === 'personal' ? 'bg-sky-600 text-white shadow-xs' : 'text-slate-600 dark:text-gray-300 hover:text-slate-900 dark:hover:text-white' }}"
                >
                    {{ __('Personal') }} ({{ $publishedTipeCounts['personal'] ?? 0 }})
                </button>
                <button
                    type="button"
                    wire:click="$set('filterTipe', 'team')"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold transition-colors cursor-pointer {{ $filterTipe === 'team' ? 'bg-sky-600 text-white shadow-xs' : 'text-slate-600 dark:text-gray-300 hover:text-slate-900 dark:hover:text-white' }}"
                >
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <span>{{ __('Team') }} ({{ $publishedTipeCounts['team'] ?? 0 }})</span>
                </button>
            </div>

            @if($categories->isEmpty() && ($search !== '' || $filterTipe !== ''))
                <button
                    type="button"
                    wire:click="resetFilters"
                    class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-rose-600 dark:text-rose-400 hover:underline cursor-pointer"
                >
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    <span>{{ __('Reset Filter') }}</span>
                </button>
            @endif
        </div>

        {{-- Filter Kategori --}}
        @if($categories->isNotEmpty())
            <div class="flex flex-wrap items-center justify-start gap-2">
                <button
                    type="button"
                    wire:click="$set('filterKategori', '')"
                    class="px-3.5 py-1.5 rounded-lg text-sm font-bold border transition-colors cursor-pointer {{ $filterKategori === '' ? 'bg-sky-600 text-white border-sky-600 shadow-xs dark:bg-sky-600 dark:border-sky-600 dark:text-white' : 'morph-sweep morph-chip bg-white dark:bg-gray-900 text-slate-600 dark:text-gray-300 border-slate-200 dark:border-gray-800' }}"
                >
                    {{ __('Semua Kategori') }}
                </button>
                @foreach($categories as $cat)
                    <button
                        type="button"
                        wire:click="$set('filterKategori', '{{ $cat }}')"
                        class="px-3.5 py-1.5 rounded-lg text-sm font-bold border transition-colors cursor-pointer {{ $filterKategori === $cat ? 'bg-sky-600 text-white border-sky-600 shadow-xs dark:bg-sky-600 dark:border-sky-600 dark:text-white' : 'morph-sweep morph-chip bg-white dark:bg-gray-900 text-slate-600 dark:text-gray-300 border-slate-200 dark:border-gray-800' }}"
                    >
                        {{ __(ucfirst($cat)) }}
                    </button>
                @endforeach

                @if($search !== '' || $filterKategori !== '' || $filterTipe !== '')
                    <button
                        type="button"
                        wire:click="resetFilters"
                        class="ml-auto inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-rose-600 dark:text-rose-400 hover:underline cursor-pointer sm:ml-0"
                    >
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span>{{ __('Reset Filter') }}</span>
                    </button>
                @endif
            </div>
        @endif
    </div>

    @if($karyas->isEmpty())
        <div class="bg-white dark:bg-gray-900 rounded-xl border border-slate-200 dark:border-gray-800 p-12 text-center">
            <div class="w-11 h-11 rounded-lg bg-slate-100 dark:bg-gray-800 text-slate-500 dark:text-gray-400 flex items-center justify-center mx-auto mb-3">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                </svg>
            </div>
            <h3 class="type-card-title-xs text-slate-900 dark:text-gray-100">{{ __('Tidak ada karya siswa yang cocok') }}</h3>
            <p class="text-xs text-slate-500 dark:text-gray-400 mt-1">{{ __('Coba gunakan kata kunci pencarian atau pilih kategori lain.') }}</p>
            <button
                type="button"
                wire:click="resetFilters"
                class="mt-4 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg text-xs font-bold bg-slate-900 dark:bg-sky-600 text-white hover:opacity-90 transition cursor-pointer"
            >
                {{ __('Tampilkan Semua Karya') }}
            </button>
        </div>
    @else
        <div class="columns-1 sm:columns-2 lg:columns-3 gap-5">
            @foreach($karyas as $item)
                <x-karya-card :item="$item" :index="$loop->index" class="mb-5" />
            @endforeach
        </div>
    @endif
</div>
