@props([
    'variant' => 'day',
    'title' => config('app.name', 'Weather App'),
    'mainClass' => 'flex-1',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }}</title>

    <link rel="dns-prefetch" href="//fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=Nunito:400,500,600,700,800" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/landing.css', 'resources/js/landing.js'])
</head>
<body class="page-body antialiased">
    @include('partials.sky', ['variant' => $variant])

    <div class="page-content flex min-h-screen flex-col">
        @isset($header)
            {{ $header }}
        @endisset

        <main class="{{ $mainClass }}">
            {{ $slot }}
        </main>

        @isset($footer)
            {{ $footer }}
        @endisset
    </div>
</body>
</html>
