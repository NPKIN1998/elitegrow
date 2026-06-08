<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet">

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <link rel="stylesheet" href="/build/assets/app-DBQqHj3q.css  " />
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body x-data="{
        sidebarOpen: false,
        profileOpen: false,
        loading: true
    }" x-init="
        window.addEventListener('load', () => {
            setTimeout(() => loading = false, 500)
        })
    " class="bg-background text-foreground antialiased font-sans">

    <!-- ===================================================== -->
    <!-- LOADER -->
    <!-- ===================================================== -->

    <div x-show="loading" x-transition.opacity x-cloak
        class="fixed inset-0 z-9999 flex flex-col items-center justify-center bg-background">

        <div class="relative">
            <div class="h-24 w-24 rounded-full border-4 border-primary/20"></div>

            <div
                class="absolute inset-0 h-24 w-24 rounded-full border-4 border-primary border-t-transparent animate-spin">
            </div>

            <div class="absolute inset-0 flex items-center justify-center">
                <x-application-logo class="w-10 h-10 text-primary" />
            </div>
        </div>

        <h2 class="mt-6 font-semibold text-lg">
            {{ config('app.name') }}
        </h2>

        <p class="text-muted-foreground text-sm mt-1">
            Loading dashboard...
        </p>
    </div>

    <!-- ===================================================== -->
    <!-- MAIN APP -->
    <!-- ===================================================== -->

    <div x-show="!loading" x-transition.opacity x-cloak class="min-h-screen bg-background">

        <!-- ================================================= -->
        <!-- MOBILE OVERLAY -->
        <!-- ================================================= -->

        <div x-show="sidebarOpen" @click="sidebarOpen = false" x-transition.opacity x-cloak
            class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 lg:hidden">
        </div>

        <!-- ================================================= -->
        <!-- SIDEBAR -->
        <!-- ================================================= -->

        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed top-0 left-0 z-50 h-screen w-70
                   bg-card border-r border-border
                   transition-transform duration-300 ease-in-out
                   lg:translate-x-0">

            <!-- Logo -->

            <div class="h-16 border-b border-border flex items-center px-6">

                <a href="/" class="flex items-center gap-3">

                    <x-application-logo class="w-9 h-9" />

                    <div>
                        <h2 class="font-bold">
                            {{ config('app.name') }}
                        </h2>

                        <p class="text-xs text-muted-foreground">
                            Investment Platform
                        </p>
                    </div>
                </a>

            </div>

            <!-- User -->

            <div class="p-5 border-b border-border">

                <div class="flex items-center gap-3">

                    <div class="h-12 w-12 rounded-full bg-primary/10
                               flex items-center justify-center">

                        <i data-lucide="user" class="w-5 h-5 text-primary"></i>

                    </div>

                    <div class="min-w-0">

                        <p class="font-medium truncate">
                            {{ auth()->user()->name }}
                        </p>

                        <p class="text-xs text-muted-foreground truncate">
                            {{ auth()->user()->email }}
                        </p>

                    </div>

                </div>

            </div>

            <!-- Navigation -->

            @php
                $links = [
                    ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'dashboard'],
                    ['label' => 'Top Up', 'icon' => 'arrow-big-up', 'route' => 'deposit'],
                    ['label' => 'Withdraw', 'icon' => 'wallet', 'route' => 'withdrawal'],
                    ['label' => 'Proxmox', 'icon' => 'server', 'route' => 'proxmox'],
                    ['label' => 'Wealth Fund', 'icon' => 'gem', 'route' => 'wealthfund'],
                    ['label' => 'Transactions', 'icon' => 'arrow-left-right', 'route' => 'usertransaction'],
                    ['label' => 'Team', 'icon' => 'users', 'route' => 'team'],
                    ['label' => 'Tasks', 'icon' => 'list-todo', 'route' => 'task'],
                ];
            @endphp

            <nav class="p-4 space-y-1 overflow-y-auto h-[calc(100vh-250px)]">

                @foreach ($links as $link)
                            <a href="{{ route($link['route']) }}" @click="sidebarOpen = false" class="flex items-center gap-3 px-4 py-3 rounded-xl transition-all
                                                                                                                                    {{ request()->routeIs($link['route'])
                    ? 'bg-primary text-primary-foreground shadow-sm'
                    : 'hover:bg-muted text-muted-foreground hover:text-foreground' }}">

                                <i data-lucide="{{ $link['icon'] }}" class="w-5 h-5"></i>

                                <span>
                                    {{ $link['label'] }}
                                </span>

                            </a>
                @endforeach

            </nav>

            <div class="absolute bottom-0 left-0 right-0 border-t border-border p-4">

                <p class="text-xs text-muted-foreground text-center">
                    © {{ date('Y') }} {{ config('app.name') }}
                </p>

            </div>

        </aside>

        <!-- ================================================= -->
        <!-- CONTENT -->
        <!-- ================================================= -->

        <div class="lg:pl-70 min-h-screen">

            <!-- ============================================= -->
            <!-- HEADER -->
            <!-- ============================================= -->

            <header class="sticky top-0 z-30
                       bg-background/80 backdrop-blur-xl
                       border-b border-border">

                <div class="h-16 px-4 sm:px-6 lg:px-8
                           flex items-center justify-between">

                    <div class="flex items-center gap-3">

                        <button @click="sidebarOpen = true" class="lg:hidden h-10 w-10 rounded-lg
                                   border border-border
                                   flex items-center justify-center">

                            <i data-lucide="menu" class="w-5 h-5"></i>

                        </button>

                        <div>

                            <h1 class="font-semibold text-lg">
                                Dashboard
                            </h1>

                            <p class="text-xs text-muted-foreground">
                                Welcome back
                            </p>

                        </div>

                    </div>

                    <!-- Profile -->

                    @php
                        $isActive = auth()->user()->status === 'active';
                    @endphp

                    <div x-data="{ open: false }" @click.away="open = false" class="relative">

                        <button @click="open = !open" class="relative h-11 w-11 rounded-full
                                   border-2
                                   {{ $isActive ? 'border-green-500' : 'border-red-500' }}
                                   flex items-center justify-center">

                            <i data-lucide="user" class="w-5 h-5"></i>

                            <span class="absolute bottom-0 right-0 h-3 w-3 rounded-full
                                {{ $isActive ? 'bg-green-500' : 'bg-red-500' }}">
                            </span>

                        </button>

                        <div x-show="open" x-transition x-cloak class="absolute right-0 mt-2 w-64 rounded-2xl
                                   bg-card border border-border shadow-xl">

                            <div class="p-4 border-b border-border">

                                <p class="font-medium">
                                    {{ auth()->user()->name }}
                                </p>

                                <p class="text-xs text-muted-foreground">
                                    {{ auth()->user()->email }}
                                </p>

                            </div>

                            <a href="{{ route('mine') }}" class="block px-4 py-3 hover:bg-muted">

                                Profile

                            </a>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <button class="w-full text-left px-4 py-3
                                           text-destructive
                                           hover:bg-destructive/10">

                                    Sign Out

                                </button>

                            </form>

                        </div>

                    </div>

                </div>

            </header>

            <!-- ============================================= -->
            <!-- PAGE CONTENT -->
            <!-- ============================================= -->
            <x-toast-notification />
            <main>

                <div class="w-full max-w-screen-2xl mx-auto
                           px-4 sm:px-6 lg:px-8
                           py-6 pb-24 lg:pb-6">

                    {{ $slot }}

                </div>

            </main>

        </div>

        <!-- ============================================= -->
        <!-- MOBILE NAVIGATION -->
        <!-- ============================================= -->

        @php
            $mobileLinks = [
                ['label' => 'Home', 'icon' => 'house', 'route' => 'dashboard'],
                ['label' => 'Proxmox', 'icon' => 'server', 'route' => 'proxmox'],
                ['label' => 'Team', 'icon' => 'users', 'route' => 'team'],
                ['label' => 'Profile', 'icon' => 'user', 'route' => 'mine'],
            ];
        @endphp

        <nav class="fixed bottom-0 left-0 right-0 z-50
                   lg:hidden
                   bg-card border-t border-border">

            <ul class="grid grid-cols-4 h-16">

                @foreach ($mobileLinks as $link)
                            <li>

                                <a href="{{ route($link['route']) }}" class="h-full flex flex-col items-center justify-center gap-1
                                                                                                                                        {{ request()->routeIs($link['route'])
                    ? 'text-primary'
                    : 'text-muted-foreground' }}">

                                    <i data-lucide="{{ $link['icon'] }}" class="w-5 h-5"></i>

                                    <span class="text-[11px]">
                                        {{ $link['label'] }}
                                    </span>

                                </a>

                            </li>
                @endforeach

            </ul>

        </nav>

    </div>



    <!-- Show toast from session using Alpine -->
    @if (session('toast'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (typeof window.notify === 'function') {
                    window.notify(@json(session('toast')));
                }
            });
        </script>
    @endif
    <script src="/build/assets/app-BLQ9QiQC.js"></script>
</body>

</html>