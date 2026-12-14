<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ filled($title ?? null) ? $title.' · '.config('app.name') : config('app.name').' · Ücretsiz hizmet bulma platformu' }}</title>
    <meta name="description" content="{{ $description ?? 'Usta, öğretmen, danışman ve daha fazlası: hizmet verenlere ücretsiz ulaşın. Teklif ücreti yok, komisyon yok.' }}">
    <meta name="theme-color" content="#047860">
    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('logo.png') }}">

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-stone-50 font-sans text-stone-900 antialiased">
    <x-site.header />

    <main class="flex-1">
        {{ $slot }}
    </main>

    <x-site.footer />
</body>
</html>
