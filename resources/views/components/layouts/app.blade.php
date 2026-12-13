@props([
    'title' => config('app.name', 'Laravel'),
    'theme' => 'light',
])

<!DOCTYPE html>
<html lang="en" data-theme="{{ $theme }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title . " - MyClass" : "MyClass"}}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-dvh flex flex-col bg-base-200 text-base-content">
    {{-- Page Content --}}
    <main class="">
        {{ $slot }}
    </main>
</body>

</html>
