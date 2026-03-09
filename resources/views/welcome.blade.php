<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

    {{-- @vite(['resources/css/app.css', 'resources/js/app.js']) --}}
    <link rel="stylesheet" href="build/assets/app-DwY6d1zg.css " />
    <style>
        [x-cloak] {
            display: none !important;
        }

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

        @keyframes float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }
    </style>
</head>

<body x-data="{ loading: true }" x-init="window.addEventListener('load', () => loading = false)"
    class="min-h-screen flex flex-col screenbg text-white font-['Instrument_Sans']">

    <!-- 💸 Loading Screen -->
    <div x-show="loading" x-transition:enter="transition ease-out duration-300"
        x-transition:leave="transition ease-in duration-500"
        class="fixed inset-0 z-50 flex flex-col items-center justify-center bg-linear-to-br from-card/40 to-secondary/40 text-white backdrop-blur-md">

        <div class="relative mb-6 flex flex-col items-center space-y-4">
            <div class="relative">
                <div
                    class="absolute inset-0 size-32 border-4 border-primary/40 border-t-primary rounded-full animate-spin">
                </div>
                <div class="size-32 bg-white/5 rounded-full flex items-center justify-center shadow-inner">
                    <img src="/images/logo.png" alt="{{ config('app.name') }} Logo"
                        class="size-24 rounded-full object-cover">
                </div>
            </div>

            <h1 class="text-2xl font-bold text-primary-400 tracking-wide drop-shadow-sm">
                {{ config('app.name', 'Laravel') }}
            </h1>

            <div class="flex items-center space-x-2 text-sm text-foreground animate-pulse">
                <svg class="w-4 h-4 text-primary animate-bounce" fill="currentColor" viewBox="0 0 20 20">
                    <path
                        d="M10 3a1.5 1.5 0 011.5 1.5v6.793l2.646 2.647a.5.5 0 11-.707.707L10 11.207l-3.439 3.44a.5.5 0 11-.707-.707L8.5 11.293V4.5A1.5 1.5 0 0110 3z" />
                </svg>
                <p>Securing your financial dashboard...</p>
            </div>
        </div>

        <div class="mt-6 w-40 h-1 bg-white/10 rounded-full overflow-hidden">
            <div class="h-full bg-primary/80 animate-[progress_2s_ease-in-out_infinite]"></div>
        </div>
    </div>

    <!-- 💼 Main Content -->
    <main x-show="!loading" x-transition:enter="transition ease-out duration-500"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        class="flex flex-col items-center justify-center grow px-6 lg:px-12 text-center">

        <!-- Hero Section -->
        <section class="max-w-4xl mx-auto space-y-6 pt-20 pb-12">
            <div
                class="inline-block px-3 py-1 mb-4 text-sm font-medium rounded-full bg-primary/10 text-primaryforeground border border-primary/20">
                Smart. Secure. Seamless.
            </div>

            <h1
                class="text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight bg-clip-text text-accent bg-linear-to-br from-card/40 to-secondary/40">
                Manage Your Money, Investments & Growth in One Place
            </h1>

            <p class="max-w-2xl mx-auto text-white text-lg leading-relaxed">
                {{ config('app.name', 'Laravel') }} helps you take control of your financial future — track earnings,
                analyze investments, and grow wealth with confidence.
            </p>

            <div class="flex flex-wrap justify-center gap-4 mt-8">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}"
                            class="px-6 py-3 rounded-lg bg-primary text-primary-foreground font-semibold hover:bg-primary/60 transition-all duration-300 shadow-lg hover:shadow-emerald-500/40">
                            Open Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                            class="px-6 py-3 rounded-lg bg-primary text-primary-foreground font-semibold hover:primary/60 transition-all duration-300 shadow-lg hover:shadow-primary/40">
                            Sign In
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}"
                                class="px-6 py-3 rounded-lg border border-primary/40 text-primary-foreground font-semibold hover:bg-primary/10 transition-all duration-300">
                                Create Account
                            </a>
                        @endif
                    @endauth
                @endif
            </div>
        </section>

        <!-- 🌍 Key Stats / Value Section -->
        <section class="max-w-5xl mx-auto mt-16 grid grid-cols-1 sm:grid-cols-3 gap-6 text-center">
            <div class="p-6 rounded-2xl bg-white/5 backdrop-blur-sm border border-white/10">
                <h3 class="text-2xl font-bold text-accent">+$25M</h3>
                <p class="text-gray-400 text-sm">Transactions Processed</p>
            </div>
            <div class="p-6 rounded-2xl bg-white/5 backdrop-blur-sm border border-white/10">
                <h3 class="text-2xl font-bold text-accent">12K+</h3>
                <p class="text-gray-400 text-sm">Active Investors</p>
            </div>
            <div class="p-6 rounded-2xl bg-white/5 backdrop-blur-sm border border-white/10">
                <h3 class="text-2xl font-bold text-accent">99.9%</h3>
                <p class="text-gray-400 text-sm">Secure Uptime Guarantee</p>
            </div>
        </section>

        <!-- Floating Logo Animation -->
        <div class="mt-20 animate-[float_6s_ease-in-out_infinite]">
            <img src="/images/logo.png" alt="App Logo"
                class="w-24 h-24 mx-auto opacity-90 rounded-full shadow-lg ring-2 ring-primary/40">
        </div>

        <!-- Footer -->
        <footer class="mt-20 text-sm text-gray-400 border-t border-white/10 pt-6">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </footer>
    </main>
    <script src="/build/assets/app-Crj7VIGc.js"></script>
</body>

</html>
