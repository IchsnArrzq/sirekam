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
<body class="min-h-screen bg-base-200 font-sans text-base-content antialiased">
    <div class="drawer lg:drawer-open">
        <input id="app-drawer" type="checkbox" class="drawer-toggle" aria-label="Menu navigasi">

        <div class="drawer-content flex min-h-screen min-w-0 flex-col">
            <x-layouts.navbar />

            <main class="mx-auto w-full max-w-7xl flex-1 space-y-6 p-4 lg:p-6">
                {{ $slot }}
            </main>
        </div>

        <div class="drawer-side z-40">
            <label for="app-drawer" class="drawer-overlay" aria-label="Tutup menu"></label>
            <x-layouts.sidebar />
        </div>
    </div>

    <x-ui.toaster />
</body>
</html>
