<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="build/assets/app-DwY6d1zg.css " />
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body x-data="{ loading: true, showSidebar: false }" x-init="window.addEventListener('load', () => loading = false)"
    class="font-inter antialiased screenbg text-foreground selection:bg-primary/20 selection:text-primary-dark">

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

    <!-- 🧩 Progress Bar Animation -->
    <style>
        @keyframes progress {
            0% {
                width: 0%;
                opacity: 0.6;
            }

            50% {
                width: 80%;
                opacity: 1;
            }

            100% {
                width: 0%;
                opacity: 0.6;
            }
        }
    </style>


    <!-- ============ ⚙️ Main Layout ============ -->
    <div x-show="!loading" x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        class="flex flex-col md:flex-row min-h-screen relative">

        <!-- Overlay (Mobile Sidebar) -->
        <div x-show="showSidebar" x-transition.opacity x-cloak
            class="fixed inset-0 z-20 bg-black/40 backdrop-blur-sm md:hidden" @click="showSidebar = false"></div>

        <!-- Toast Notifications -->
        <x-toast-notification />

        <!-- ============ 📚 Sidebar ============ -->
        <aside x-cloak
            class="fixed md:static z-30 flex flex-col w-64 h-screen md:h-auto p-5 bg-background border-r border-outline dark:border-outline-dark
            transform md:translate-x-0 transition-transform duration-300 ease-in-out shadow-md md:shadow-none"
            :class="showSidebar ? 'translate-x-0' : '-translate-x-full'">

            <!-- Logo -->
            <div class="flex items-center justify-between mb-8">
                <a href="/" class="flex items-center gap-2 text-2xl font-bold text-primary">
                    <x-application-logo class="w-8 h-8" />
                    <span>{{ config('app.name', 'Laravel') }}</span>
                </a>

                <!-- Close (Mobile) -->
                <button @click="showSidebar = false"
                    class="md:hidden p-2 rounded-md hover:bg-primary/10 focus:outline-none transition">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>

            <!-- Nav Links -->
            <nav class="flex flex-col gap-1 overflow-y-auto text-sm font-medium">
                @php
                    $links = [
                        ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'route' => 'dashboard'],
                        ['label' => 'Top Up', 'icon' => 'arrow-big-up', 'route' => 'deposit'],
                        ['label' => 'Withdraw', 'icon' => 'wallet', 'route' => 'withdrawal'],
                        ['label' => 'Proxmox', 'icon' => 'hexagon', 'route' => 'proxmox'],
                        ['label' => 'Wealth Fund', 'icon' => 'gem', 'route' => 'wealthfund'],
                        ['label' => 'Transactions', 'icon' => 'arrow-up-down', 'route' => 'usertransaction'],
                        ['label' => 'Team', 'icon' => 'users', 'route' => 'team'],
                        ['label' => 'Tasks', 'icon' => 'list-todo', 'route' => 'task'],
                    ];
                @endphp

                @foreach ($links as $link)
                    <a href="{{ route($link['route']) }}"
                        class="flex items-center gap-3 px-3 py-2 rounded-lg transition-all duration-200 group
                        {{ request()->routeIs($link['route'])
                            ? 'bg-primary/10 text-primary font-semibold shadow-sm'
                            : 'text-on-surface hover:bg-primary/5 hover:text-primary' }}">
                        <i data-lucide="{{ $link['icon'] }}"
                            class="w-5 h-5 transition-transform group-hover:scale-110"></i>
                        <span>{{ $link['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <!-- Footer / Version -->
            <div class="mt-auto pt-5 border-t border-outline text-xs text-muted-foreground">
                <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            </div>
        </aside>

        <!-- ============ 📄 Page Content ============ -->
        <main class="flex-1 min-h-screen relative">

            <!-- ====== Top Navbar ====== -->
            <header
                class="fixed top-0 left-0 right-0 flex items-center justify-between px-5 py-3 bg-background/80 backdrop-blur-md border-b border-outline z-40 md:left-64 dark:bg-surface-dark/70 dark:border-outline-dark">
                <!-- Sidebar Toggle -->
                <button @click="showSidebar = !showSidebar"
                    class="md:hidden p-2 rounded-md hover:bg-primary/10 focus:outline-none transition">
                    <i data-lucide="menu" class="w-6 h-6"></i>
                </button>

                <h1 class="text-lg font-semibold tracking-tight text-on-surface-strong">Dashboard</h1>

                <!-- Profile -->
                @php $isActive = auth()->user()->status === 'active'; @endphp
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open"
                        class="relative flex items-center justify-center w-10 h-10 rounded-full ring-2
                        {{ $isActive ? 'ring-green-400' : 'ring-red-400' }}
                        bg-card text-foreground hover:ring-primary transition">
                        <i data-lucide="user" class="size-5"></i>
                        <span
                            class="absolute right-0 bottom-0 w-2 h-2 rounded-full
                            {{ $isActive ? 'bg-green-400' : 'bg-red-400' }}
                            ring-2 ring-card"></span>
                    </button>

                    <ul x-show="open" x-transition
                        class="absolute right-0 mt-3 w-48 bg-popover text-popover-foreground rounded-lg shadow-lg ring-1 ring-border z-50 overflow-hidden">
                        <li>
                            <a href="{{ route('profile') }}"
                                class="block px-4 py-2 text-sm hover:bg-primary/10 transition">Profile</a>
                        </li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full text-left px-4 py-2 text-sm bg-destructive/10 hover:bg-destructive/20 text-destructive-foreground transition">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </header>

            <!-- ====== Page Slot ====== -->
            <div class="pt-16 px-4 sm:px-8">
                {{ $slot }}
            </div>
        </main>

        <!-- ============ 📱 Bottom Navigation (Mobile) ============ -->
        <nav class="fixed bottom-0 left-0 w-full bg-background border-t border-outline shadow-inner md:hidden z-50">
            <ul class="flex justify-around items-center py-2">
                @php
                    $bottomLinks = [
                        ['label' => 'Home', 'icon' => 'house', 'route' => 'dashboard'],
                        ['label' => 'Proxmox', 'icon' => 'hexagon', 'route' => 'proxmox'],
                        ['label' => 'Team', 'icon' => 'users', 'route' => 'team'],
                        ['label' => 'Mine', 'icon' => 'user', 'route' => 'mine'],
                    ];
                @endphp

                @foreach ($bottomLinks as $link)
                    <li class="relative {{ request()->routeIs($link['route']) ? 'text-primary' : 'text-on-surface' }}">
                        <a href="{{ route($link['route']) }}"
                            class="flex flex-col items-center justify-center p-2 text-sm transition hover:text-primary">
                            <i data-lucide="{{ $link['icon'] }}" class="size-5 mb-1"></i>
                            <span>{{ $link['label'] }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

    </div>

    <!-- ============ Notifications ============ -->
    @if (session('toast'))
        <script>
            document.addEventListener('DOMContentLoaded', () => window.notify(@json(session('toast'))));
        </script>
    @endif
    <script src="/build/assets/app-Crj7VIGc.js"></script>
</body>

</html>
