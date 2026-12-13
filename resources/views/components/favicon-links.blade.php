@props(['settings'])

@if($settings && $settings->hasCustomFavicon())
    @php
        $customPath = public_path('storage/' . $settings->favicon);
        $customVersion = is_file($customPath) ? filemtime($customPath) : '3';
    @endphp
    <link rel="icon" type="image/webp" href="{{ $settings->favicon_url }}?v={{ $customVersion }}">
    <link rel="apple-touch-icon" href="{{ $settings->favicon_url }}?v={{ $customVersion }}">
@else
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=3">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon.png') }}?v=3">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=3">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}?v=3">
@endif
