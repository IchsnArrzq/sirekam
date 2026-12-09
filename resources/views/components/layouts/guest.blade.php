@props([
    'title' => null,
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? "{$title} · " : '' }}{{ config('app.name') }}</title>

    <x-layouts.theme-script />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="grid min-h-screen place-items-center bg-base-200 p-4 font-sans text-base-content antialiased">
    <main class="w-full max-w-sm space-y-6">
        <div class="flex flex-col items-center gap-3 text-center">
            <span class="grid size-12 place-items-center rounded-box bg-primary text-primary-content">
                <x-ui.icon name="heart" class="size-7" />
            </span>
            <div>
                <h1 class="text-xl font-semibold">{{ config('app.name') }}</h1>
                <p class="text-sm text-base-content/60">Sistem Informasi Rekam Medis</p>
            </div>
        </div>

        {{ $slot }}
    </main>

    <x-ui.toaster />
</body>
</html>
