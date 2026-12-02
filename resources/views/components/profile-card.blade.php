{{--
    Kartu profil publik (referensi: kartu profil sosial dengan cover + avatar).

    Semua prop punya nilai default supaya <x-profile-card /> bisa dirender
    langsung. Slot opsional dipakai untuk aksi pemilik profil (mis. tombol
    "Edit Profil"); bila slot kosong, tombol "Ikuti" yang tampil.
--}}
@props([
    'coverUrl' => null,
    'avatarUrl' => null,
    'name' => 'Nama Pengguna',
    'username' => 'username',
    'initials' => null,
    'frameClass' => 'rounded-full',
    'verified' => false,
    'verifiedLabel' => 'Terverifikasi',
    'verifiedTags' => [],
    'moderator' => false,
    'bio' => null,
    'karyaCount' => 0,
    'prestasiCount' => 0,
    'followable' => true,
    'isFollowing' => false,
    'actionUrl' => null,
    'actionLabel' => 'Edit Profil',
])

@php
    $initials = $initials ?: collect(preg_split('/\s+/', trim($name)))
        ->filter()
        ->take(2)
        ->map(fn ($word) => mb_substr($word, 0, 1))
        ->implode('');

    // Id unik supaya beberapa kartu dalam satu halaman tidak berbagi pattern.
    $patternId = 'profile-cover-' . uniqid();
@endphp

<div {{ $attributes->merge(['class' => 'w-full max-w-sm overflow-hidden rounded-3xl bg-white dark:bg-gray-900']) }}>
    {{-- Cover: foto bila ada, selain itu warna primer + pola titik. --}}
    <div class="relative h-32">
        @if ($coverUrl)
            <img src="{{ $coverUrl }}" alt="" class="h-full w-full object-cover" loading="lazy">
        @else
            <div class="h-full w-full" style="background-color: var(--primary-color, #12b4e0)"></div>
            <svg class="absolute inset-0 h-full w-full text-white/25" aria-hidden="true">
                <defs>
                    <pattern id="{{ $patternId }}" width="18" height="18" patternUnits="userSpaceOnUse">
                        <circle cx="1.5" cy="1.5" r="1.5" fill="currentColor"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#{{ $patternId }})"/>
            </svg>
        @endif
    </div>

    {{-- Avatar menumpuk ke cover + aksi kanan (Edit Profil / Ikuti). --}}
    <div class="relative z-10 flex items-end justify-between gap-3 px-5">
        <div class="-mt-12 h-24 w-24 shrink-0 overflow-hidden {{ $frameClass }} bg-slate-200 ring-4 ring-white dark:bg-gray-800 dark:ring-gray-900">
            @if ($avatarUrl)
                <img src="{{ $avatarUrl }}" alt="{{ $name }}" class="h-full w-full object-cover">
            @else
                <div class="flex h-full w-full items-center justify-center text-2xl font-bold text-slate-500 dark:text-gray-300">
                    {{ $initials }}
                </div>
            @endif
        </div>

        <div class="pb-1">
            @if ($actionUrl)
                <a
                    href="{{ $actionUrl }}"
                    class="inline-flex items-center gap-1.5 rounded-md bg-sky-600 px-4 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-white transition-colors hover:bg-sky-700"
                >
                    {{ $actionLabel }}
                </a>
            @elseif ($followable)
                <button
                    type="button"
                    class="profile-card__follow rounded-md px-4 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-white transition-colors"
                >
                    {{ $isFollowing ? __('Mengikuti') : __('Ikuti') }}
                </button>
            @endif
        </div>
    </div>

    {{-- Identitas --}}
    <div class="px-5 pt-3">
        <div class="flex min-w-0 items-center gap-1.5">
            <h1 class="truncate text-lg font-bold leading-tight text-gray-900 dark:text-gray-50">{{ $name }}</h1>

            @if ($verified)
                <span
                    class="group relative inline-flex shrink-0"
                    tabindex="0"
                    aria-label="{{ $verifiedLabel }}"
                >
                    <svg class="h-[18px] w-[18px] text-sky-500" viewBox="0 0 24 24" aria-hidden="true">
                        <path fill="currentColor" d="M12 1.5l2.09 2.26 3.06-.62.62 3.06 2.73 2.3-1.72 2.62 1.72 2.62-2.73 2.3-.62 3.06-3.06-.62L12 20.5l-2.09-2.24-3.06.62-.62-3.06L3.5 13.74l1.72-2.62L3.5 8.5l2.73-2.3.62-3.06 3.06.62L12 1.5z"/>
                        <path fill="#fff" d="M10.4 15.2l-2.6-2.6 1.3-1.3 1.3 1.3 4-4 1.3 1.3-5.3 5.3z"/>
                    </svg>
                    <span
                        role="tooltip"
                        class="pointer-events-none absolute left-1/2 top-full z-10 mt-1.5 -translate-x-1/2 whitespace-nowrap rounded-md bg-gray-900 px-2 py-1 text-[10px] font-medium text-white opacity-0 transition-opacity duration-150 group-hover:opacity-100 group-focus-within:opacity-100 dark:bg-gray-100 dark:text-gray-900"
                    >
                        {{ $verifiedLabel }}
                    </span>
                </span>
            @endif

            @if ($moderator)
                <x-moderator-badge size="sm" class="shrink-0" />
            @endif
        </div>

        <p class="mt-0.5 truncate text-xs text-gray-500 dark:text-gray-400">&#64;{{ ltrim($username, '@') }}</p>

        @if (filled($bio))
            <p class="mt-3 text-xs leading-relaxed text-gray-600 dark:text-gray-300">{{ $bio }}</p>
        @endif

        @if (count($verifiedTags) > 0)
            <div class="mt-3">
                <p class="text-[10px] font-semibold uppercase tracking-wider text-emerald-600 dark:text-emerald-400">{{ __('Role Terverifikasi') }}</p>
                <div class="mt-1.5 flex flex-wrap gap-x-3 gap-y-1">
                    @foreach ($verifiedTags as $tag)
                        <x-verified-tag-badge :tag="$tag" size="sm" />
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    {{-- Statistik --}}
    <div class="mt-5 flex items-center gap-6 border-t border-slate-100 px-5 py-4 text-xs dark:border-gray-800">
        <p class="flex items-center gap-1">
            <span class="font-semibold text-gray-900 dark:text-gray-50">{{ $karyaCount }}</span>
            <span class="text-gray-500 dark:text-gray-400">{{ __('Karya') }}</span>
        </p>
        <p class="flex items-center gap-1">
            <span class="font-semibold text-gray-900 dark:text-gray-50">{{ $prestasiCount }}</span>
            <span class="text-gray-500 dark:text-gray-400">{{ __('Prestasi') }}</span>
        </p>
    </div>
</div>