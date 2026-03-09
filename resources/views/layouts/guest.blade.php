<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" x-data="{ loading: true }" x-init="window.addEventListener('load', () => setTimeout(() => loading = false, 600))" x-cloak>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    <!-- Styles / Scripts -->
    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <link rel="stylesheet" href="build/assets/app-DwY6d1zg.css " />
</head>

<body x-data="{ loading: true, showSidebar: false }" x-init="window.addEventListener('load', () => loading = false)"
    class="font-sans text-gray-900 antialiased screenbg transition-colors duration-500">

    <!-- 🌀 Enhanced Loading Screen -->
    <div x-show="loading" x-transition:enter="transition ease-out duration-300"
        x-transition:leave="transition ease-in duration-500"
        class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-linear-to-br from-card/80 to-secondary/40 text-white backdrop-blur-md"
        style="font-family: 'Inter', sans-serif;">
        <!-- Spinner & Logo -->
        <div class="relative mb-6 flex flex-col items-center space-y-4">
            <!-- Spinner -->
            <div class="relative">
                <div
                    class="absolute inset-0 size-32 border-4 border-primary/40 border-t-primary rounded-full animate-spin">
                </div>
                <div class="size-32 bg-white/5 rounded-full flex items-center justify-center shadow-inner">
                    <img src="/images/logo.png" alt="{{ config('app.name') }} Logo"
                        class="size-28 rounded-full object-cover">
                </div>
            </div>

            <!-- App Name -->
            <h1 class="text-xl font-bold text-primary tracking-wide drop-shadow-sm">
                {{ config('app.name', 'Laravel') }}
            </h1>

            <!-- Loading Text -->
            <div class="flex items-center space-x-2 text-sm text-gray-300 animate-pulse">
                <svg class="w-4 h-4 text-primary animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10 3a1.5 1.5 0 011.5 1.5v6.793l2.646 2.647a.5.5 0 11-.707.707L10 11.207l-3.439 3.44a.5.5 0 11-.707-.707L8.5 11.293V4.5A1.5 1.5 0 0110 3z" />
                </svg>
                <p>Loading your experience...</p>
            </div>
        </div>

        <!-- Progress Indicator -->
        <div class="mt-6 w-40 h-1 bg-white/10 rounded-full overflow-hidden">
            <div class="h-full bg-primary/80 animate-[progress_2s_ease-in-out_infinite]"></div>
        </div>
    </div>

    <!-- 🌤️ Main Content -->
    <main x-show="!loading" x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        class="min-h-screen flex flex-col items-center justify-center px-4 py-8">

        <!-- 🌟 Logo Section -->
        <a href="/"
            class="group mb-8 flex flex-col items-center justify-center gap-3 transition-all duration-300 hover:scale-[1.02] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary/40 rounded-xl">

            <!-- Logo Icon -->
            <div class="relative flex items-center justify-center">
                <div
                    class="absolute inset-0 bg-linear-to-br from-primary/20 to-accent/30 rounded-full blur-xl opacity-50 group-hover:opacity-80 transition-all duration-500">
                </div>
                <x-application-logo class="relative text-primary dark:text-accent transition-all duration-300" />
            </div>

            <!-- Company Name -->
            <span
                class="text-lg font-semibold text-white  tracking-wide group-hover:text-primary transition-colors duration-300">
                {{ __('Your Financial Company') }}
            </span>

            <!-- Tagline (optional) -->
            <p class="text-xs text-white mt-1 italic tracking-wide">
                {{ __('Empowering Your Financial Future') }}
            </p>
        </a>


        <!-- Card Container -->
        <section
            class="w-full sm:max-w-md bg-linear-to-br from-card/40 to-secondary/40 shadow-lg sm:rounded-2xl px-6 py-6 ring-1 ring-primary/50  transition-all duration-300 hover:shadow-blue-200">
            {{ $slot }}
        </section>

        <!-- Optional Footer -->
        <footer class="mt-8 text-xs text-gray-500 dark:text-gray-400">
            &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
        </footer>

        <script src="/build/assets/app-Crj7VIGc.js"></script>
    </main>
    <script src="/build/assets/app-Crj7VIGc.js"></script>
</body>

</html>
