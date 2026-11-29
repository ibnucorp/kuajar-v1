@props([
    'title' => config('app.name', 'Laravel'),
    'theme' => 'light',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $theme }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-dvh bg-base-200">

    {{-- Navbar --}}
    <x-navbar>

    {{-- Page Content --}}
    <main class="container mx-auto px-4 py-6">
        {{ $slot }}
    </main>

</body>
</html>