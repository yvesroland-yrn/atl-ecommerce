@php($icon = ($admin ?? false) ? 'admin-' : '')
<link rel="icon" href="{{ asset($icon.'favicon.ico') }}" sizes="any">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('icons/'.$icon.'favicon-32.png') }}">
<link rel="icon" type="image/png" sizes="16x16" href="{{ asset('icons/'.$icon.'favicon-16.png') }}">
@unless($admin ?? false)<link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">@endunless
<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('icons/'.$icon.'apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset(($admin ?? false) ? 'admin.webmanifest' : 'site.webmanifest') }}">
<meta name="theme-color" content="{{ ($admin ?? false) ? '#0b0542' : '#1800a6' }}">
@vite(['resources/css/app.css', 'resources/js/app.js'])
