<div class="min-h-screen bg-slate-50 dark:bg-gray-950 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="type-section-title text-slate-900 dark:text-gray-50">Unit Produksi</h1>
                <p class="text-sm text-slate-500 dark:text-gray-400 mt-1">
                    Kelola paket harga jasa pembuatan website yang tampil di halaman publik Unit Produksi.
                </p>
            </div>
            <div class="flex items-center gap-2.5">
                <a
                    href="{{ route('unit-produksi') }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-sky-700 dark:text-sky-300 bg-sky-50 dark:bg-sky-500/20 border border-sky-200 dark:border-sky-500/30 rounded-lg hover:bg-sky-100 dark:hover:bg-sky-500/30 transition"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    Lihat Halaman Publik
                </a>
                <button
                    type="button"
                    wire:click="openCreateModal"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 text-xs font-bold text-white bg-slate-900 dark:bg-sky-600 rounded-lg hover:bg-slate-800 dark:hover:bg-sky-500 transition cursor-pointer"
                >
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Paket
                </button>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if (session()->has('message'))
            <div class="mb-6 bg-emerald-50 dark:bg-emerald-500/15 border border-emerald-200 dark:border-emerald-500/30 text-emerald-800 dark:text-emerald-200 px-4 py-3 rounded-xl flex items-center justify-between text-sm">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>{{ session('message') }}</span>
                </div>
                <button type="button" @click="$el.parentElement.remove()" class="text-emerald-600 dark:text-emerald-400 hover:text-emerald-800">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        @endif

        {{-- Toolbar --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-slate-200/90 dark:border-gray-800 p-4 mb-6">
            <div class="relative max-w-md">
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="Cari nama paket..."
                    class="w-full pl-9 pr-3 py-2 text-xs bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none"
                >
                <svg class="w-4 h-4 text-slate-400 dark:text-gray-500 absolute left-3 top-2.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>

        {{-- List --}}
        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-slate-200/90 dark:border-gray-800 overflow-hidden">
            @if (count($pakets) > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 dark:divide-gray-800">
                        <thead class="bg-slate-50 dark:bg-gray-800/60">
                            <tr>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-gray-400 w-14">Urutan</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-gray-400">Paket</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-gray-400">Harga / Tahun</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-gray-400">Spesifikasi</th>
                                <th class="px-4 py-3 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-gray-400">Status</th>
                                <th class="px-4 py-3 text-right text-[11px] font-semibold uppercase tracking-wider text-slate-500 dark:text-gray-400">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 dark:divide-gray-800">
                            @foreach ($pakets as $paket)
                                <tr wire:key="paket-{{ $paket['id'] }}" class="hover:bg-slate-50/70 dark:hover:bg-gray-800/50 transition-colors">
                                    <td class="px-4 py-3.5 text-sm font-semibold text-slate-500 dark:text-gray-400 tabular-nums">
                                        {{ $paket['order'] }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-2">
                                            <span class="text-sm font-semibold text-slate-900 dark:text-gray-50">{{ $paket['nama'] }}</span>
                                            @if ($paket['highlight'])
                                                <span class="inline-flex items-center px-1.5 py-0.5 text-[10px] font-semibold rounded-md bg-sky-50 text-sky-700 dark:bg-sky-500/20 dark:text-sky-300 border border-sky-200/80 dark:border-sky-500/30">
                                                    Unggulan
                                                </span>
                                            @endif
                                        </div>
                                        <p class="text-xs text-slate-500 dark:text-gray-400 mt-0.5">
                                            Biaya setup Rp{{ number_format($paket['setup'], 0, ',', '.') }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-3.5 text-sm font-semibold text-slate-900 dark:text-gray-50 tabular-nums whitespace-nowrap">
                                        Rp{{ number_format($paket['harga'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-slate-600 dark:text-gray-300">
                                        <span class="block">{{ $paket['halaman'] }} halaman &middot; {{ $paket['waktu'] }} hari kerja</span>
                                        <span class="block text-slate-500 dark:text-gray-400">{{ $paket['disk'] }} disk &middot; {{ $paket['email'] }} email</span>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <button
                                            type="button"
                                            wire:click="toggleActive({{ $paket['id'] }})"
                                            title="Klik untuk mengubah status"
                                            class="inline-flex items-center gap-1.5 px-2 py-1 text-[11px] font-semibold rounded-md border transition cursor-pointer
                                                {{ $paket['is_active']
                                                    ? 'bg-emerald-50 text-emerald-700 border-emerald-200/80 dark:bg-emerald-500/15 dark:text-emerald-300 dark:border-emerald-500/30'
                                                    : 'bg-slate-50 text-slate-500 border-slate-200 dark:bg-gray-800 dark:text-gray-400 dark:border-gray-700' }}"
                                        >
                                            <span class="w-1.5 h-1.5 rounded-full {{ $paket['is_active'] ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                            {{ $paket['is_active'] ? 'Aktif' : 'Nonaktif' }}
                                        </button>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap text-right">
                                        <button
                                            type="button"
                                            wire:click="openEditModal({{ $paket['id'] }})"
                                            class="text-sky-600 dark:text-sky-400 hover:text-sky-800 dark:hover:text-sky-300 mr-3 transition cursor-pointer"
                                            title="Edit"
                                        >
                                            <svg class="w-4.5 h-4.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                        <button
                                            type="button"
                                            wire:click="delete({{ $paket['id'] }})"
                                            wire:confirm="Yakin ingin menghapus paket ini?"
                                            class="text-rose-600 dark:text-rose-400 hover:text-rose-800 dark:hover:text-rose-300 transition cursor-pointer"
                                            title="Hapus"
                                        >
                                            <svg class="w-4.5 h-4.5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-16 text-center">
                    <div class="w-14 h-14 bg-slate-100 dark:bg-gray-800 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="h-7 w-7 text-slate-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-slate-900 dark:text-gray-50">Belum ada paket</h3>
                    <p class="mt-1 text-sm text-slate-500 dark:text-gray-400 max-w-xs mx-auto">
                        Tambahkan paket pertama untuk ditampilkan di halaman publik Unit Produksi.
                    </p>
                </div>
            @endif
        </div>
    </div>

    {{-- Modal Form --}}
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/60" wire:click="closeModal">
            <div class="bg-white dark:bg-gray-900 rounded-2xl border border-slate-200 dark:border-gray-800 w-full max-w-2xl max-h-[90vh] overflow-y-auto" wire:click.stop>
                <form wire:submit="save">
                    <div class="sticky top-0 bg-white dark:bg-gray-900 border-b border-slate-200 dark:border-gray-800 px-6 py-4 flex items-center justify-between z-10">
                        <div>
                            <h3 class="text-base font-semibold text-slate-900 dark:text-gray-50">
                                {{ $paketId ? 'Edit Paket' : 'Tambah Paket' }}
                            </h3>
                            <p class="text-xs text-slate-500 dark:text-gray-400 mt-0.5">Harga dalam rupiah, tanpa titik atau simbol.</p>
                        </div>
                        <button type="button" wire:click="closeModal" class="text-slate-400 hover:text-slate-600 dark:hover:text-gray-200 p-1.5 rounded-lg hover:bg-slate-100 dark:hover:bg-gray-800 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="p-6 space-y-5">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1.5">Nama Paket <span class="text-rose-500">*</span></label>
                                <input type="text" wire:model="nama" placeholder="Contoh: Pro" class="w-full px-3 py-2 text-sm bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                @error('nama') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1.5">Harga per Tahun (Rp) <span class="text-rose-500">*</span></label>
                                <input type="number" min="0" wire:model="harga" class="w-full px-3 py-2 text-sm bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                @error('harga') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1.5">Biaya Setup (Rp) <span class="text-rose-500">*</span></label>
                                <input type="number" min="0" wire:model="setup" class="w-full px-3 py-2 text-sm bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                @error('setup') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1.5">Jumlah Halaman <span class="text-rose-500">*</span></label>
                                <input type="number" min="0" wire:model="halaman" class="w-full px-3 py-2 text-sm bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                @error('halaman') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1.5">Waktu Pengerjaan (hari) <span class="text-rose-500">*</span></label>
                                <input type="number" min="0" wire:model="waktu" class="w-full px-3 py-2 text-sm bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                @error('waktu') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1.5">Kapasitas Disk <span class="text-rose-500">*</span></label>
                                <input type="text" wire:model="disk" placeholder="Contoh: 1 GB" class="w-full px-3 py-2 text-sm bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                @error('disk') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1.5">Jumlah Email <span class="text-rose-500">*</span></label>
                                <input type="number" min="0" wire:model="email" class="w-full px-3 py-2 text-sm bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                @error('email') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1.5">Jumlah Subdomain <span class="text-rose-500">*</span></label>
                                <input type="number" min="0" wire:model="subdomain" class="w-full px-3 py-2 text-sm bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                @error('subdomain') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1.5">Jumlah Database <span class="text-rose-500">*</span></label>
                                <input type="number" min="0" wire:model="database" class="w-full px-3 py-2 text-sm bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                @error('database') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-slate-700 dark:text-gray-200 mb-1.5">Urutan Tampil <span class="text-rose-500">*</span></label>
                                <input type="number" min="0" wire:model="order" class="w-full px-3 py-2 text-sm bg-white dark:bg-gray-800 text-slate-800 dark:text-gray-100 border border-slate-300 dark:border-gray-700 rounded-lg focus:ring-2 focus:ring-sky-500 focus:outline-none">
                                @error('order') <p class="mt-1 text-xs text-rose-600 dark:text-rose-400">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <label class="flex items-center gap-3 px-3 py-2.5 rounded-lg border border-slate-200 dark:border-gray-800 bg-slate-50/70 dark:bg-gray-800/50 cursor-pointer">
                                <input type="checkbox" wire:model="highlight" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                                <span class="text-xs font-medium text-slate-700 dark:text-gray-200">Tandai sebagai paket unggulan</span>
                            </label>
                            <label class="flex items-center gap-3 px-3 py-2.5 rounded-lg border border-slate-200 dark:border-gray-800 bg-slate-50/70 dark:bg-gray-800/50 cursor-pointer">
                                <input type="checkbox" wire:model="is_active" class="rounded border-slate-300 text-sky-600 focus:ring-sky-500">
                                <span class="text-xs font-medium text-slate-700 dark:text-gray-200">Tampilkan di halaman publik</span>
                            </label>
                        </div>
                    </div>

                    <div class="sticky bottom-0 bg-slate-50 dark:bg-gray-800 border-t border-slate-200 dark:border-gray-800 px-6 py-4 flex justify-end gap-2.5">
                        <button type="button" wire:click="closeModal" class="px-4 py-2 text-sm font-medium border border-slate-300 dark:border-gray-700 text-slate-700 dark:text-gray-200 rounded-lg hover:bg-white dark:hover:bg-gray-700 transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="inline-flex items-center gap-2 px-5 py-2 text-sm font-semibold text-white bg-slate-900 dark:bg-sky-600 rounded-lg hover:bg-slate-800 dark:hover:bg-sky-500 transition cursor-pointer">
                            <span wire:loading.remove wire:target="save">{{ $paketId ? 'Simpan Perubahan' : 'Simpan Paket' }}</span>
                            <span wire:loading wire:target="save">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
