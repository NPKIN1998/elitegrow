<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ loading: true }"
    x-init="window.addEventListener('load', () => setTimeout(() => loading = false, 600))" x-cloak>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}

    <link rel="stylesheet" href="/build/assets/app-DBQqHj3q.css" />
</head>

<body x-data="{ loading: true, showSidebar: false }" x-init="window.addEventListener('load', () => loading = false)"
    class="font-sans text-foreground antialiased bg-background">

    <!-- ⏳ Loading Screen -->
    <div x-show="loading" x-transition:enter="transition ease-out duration-300"
        x-transition:leave="transition ease-in duration-500"
        class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-linear-to-br from-primary/80 to-secondary/90 backdrop-blur-lg">
        <div class="relative mb-6 flex flex-col items-center space-y-4">
            <div class="relative">
                <div class="absolute inset-0 size-32 border-4 border-white/30 border-t-white rounded-full animate-spin">
                </div>
                <div class="size-32 bg-white/10 rounded-full flex items-center justify-center shadow-2xl">
                    <img src="/images/logo.png" alt="Logo" class="size-28 rounded-full object-cover">
                </div>
            </div>
            <h1 class="text-xl font-bold text-white tracking-wide drop-shadow-md">
                {{ config('app.name', 'Laravel') }}
            </h1>
            <div class="flex items-center space-x-2 text-sm text-white/80 animate-pulse">
                <svg class="w-4 h-4 animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10 3a1.5 1.5 0 011.5 1.5v6.793l2.646 2.647a.5.5 0 11-.707.707L10 11.207l-3.439 3.44a.5.5 0 11-.707-.707L8.5 11.293V4.5A1.5 1.5 0 0110 3z" />
                </svg>
                <p>Loading your experience...</p>
            </div>
        </div>
        <div class="mt-6 w-40 h-1 bg-white/20 rounded-full overflow-hidden">
            <div class="h-full bg-white/80 animate-[progress_2s_ease-in-out_infinite]"></div>
        </div>
    </div>

    <!-- Main Content -->
    <main x-show="!loading" x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        class="min-h-screen flex flex-col items-center justify-center px-4 py-8">

        <!-- Logo Section -->
        <a href="/"
            class="group mb-8 flex flex-col items-center justify-center gap-3 transition-all duration-300 hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary/40 rounded-xl">
            <div class="relative flex items-center justify-center">
                <div
                    class="absolute inset-0 bg-linear-to-br from-primary/20 to-accent/30 rounded-full blur-xl opacity-50 group-hover:opacity-80 transition-all duration-500">
                </div>
                <x-application-logo class="relative text-primary dark:text-accent transition-all duration-300" />
            </div>
            <span
                class="text-lg font-semibold text-foreground tracking-wide group-hover:text-primary transition-colors duration-300">
                {{ config('app.name', 'Laravel') }}
            </span>
            <p class="text-xs text-muted-foreground mt-1 italic tracking-wide">
                Empowering Your Financial Future
            </p>
        </a>

        <!-- Glass Card Container -->
        <section
            class="w-full sm:max-w-md bg-card/80 backdrop-blur border border-border rounded-2xl shadow-lg px-6 py-6 ring-1 ring-primary/10 transition-all duration-300">
            {{ $slot }}
        </section>

        <!-- Footer -->
        <footer class="mt-8 text-xs text-muted-foreground">
            &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
        </footer>
    </main>

    <script src="/build/assets/app-BLQ9QiQC.js"></script>
    {{-- If using Vite, use @vite as above --}}
</body>

</html>