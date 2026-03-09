<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>


<body class="font-sans antialiased">
    <div x-data="{ showSidebar: false }" class="min-h-screen relative flex screenbg">

        <!-- This allows screen readers to skip the sidebar and go directly to the main content. -->
        <a class="sr-only" href="#main-content">skip to the main content</a>

        <!-- dark overlay for when the sidebar is open on smaller screens  -->
        <div x-cloak x-show="showSidebar" class="fixed inset-0 z-10 bg-background/10 backdrop-blur-xs md:hidden"
            aria-hidden="true" x-on:click="showSidebar = false" x-transition.opacity></div>


        <nav x-cloak x-data="{ showSidebar: true }"
            class="fixed left-0 z-20 flex h-svh w-60 shrink-0 flex-col border-r border-outline bg-background p-4 transition-transform duration-300 md:w-64 md:translate-x-0 md:relative dark:border-outline-dark dark:bg-surface-dark-alt"
            :class="showSidebar ? 'translate-x-0' : '-translate-x-60'" aria-label="Sidebar Navigation">
            <!-- Logo -->
            <a href="{{ route('admin.index') }}"
                class="ml-2 w-fit text-2xl font-bold text-on-surface-strong dark:text-on-surface-dark-strong flex items-center gap-2">
                <i data-lucide="house" class="size-6 mb-1"></i>
                <span class="hidden md:inline">Dashboard</span>
            </a>

            <!-- Search -->
            <div class="relative my-4 flex w-full max-w-xs flex-col gap-1 text-on-surface dark:text-on-surface-dark">
                <i data-lucide="search"
                    class="absolute left-2 top-1/2 -translate-y-1/2 w-5 h-5 text-on-surface/50 dark:text-on-surface-dark/50"></i>
                <input type="search"
                    class="w-full border border-outline rounded-radius bg-surface px-2 py-1.5 pl-9 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark/50 dark:focus-visible:outline-primary-dark"
                    placeholder="Search..." />
            </div>

            <!-- Navigation Links -->
            <div class="flex flex-col gap-2 overflow-y-auto pb-6">

                <!-- Dashboard Link -->
                <a href="{{ route('admin.index') }}"
                    class="flex items-center rounded-radius gap-2 px-2 py-1.5 text-sm font-medium text-on-surface hover:bg-primary/5 hover:text-on-surface-strong focus-visible:underline focus:outline-hidden dark:text-on-surface-dark dark:hover:bg-primary-dark/5 dark:hover:text-on-surface-dark-strong transition">
                    <i data-lucide="layout-dashboard" class="size-5"></i>
                    <span>Dashboard</span>
                </a>

                <!-- Dropdown: User Options -->
                <div x-data="{ open: false }" class="relative">
                    <!-- Dropdown Trigger -->
                    <button @click="open = !open" @click.outside="open = false"
                        class="flex items-center justify-between w-full rounded-md px-2 py-1.5 text-sm font-medium text-on-surface-strong hover:bg-primary/10 dark:text-on-surface-dark-strong dark:hover:bg-primary-dark/10 transition">
                        <div class="flex items-center gap-2">
                            <i data-lucide="users" class="w-5 h-5"></i>
                            <span>User Management</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200"
                            :class="open ? 'rotate-180' : 'rotate-0'"></i>
                    </button>

                    <!-- Dropdown Items -->
                    <div x-show="open" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="mt-1 ml-4 flex flex-col gap-1 border-l border-outline/40 pl-3 dark:border-outline-dark/40">
                        <a href="{{ route('admin.users.index') }}"
                            class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm hover:bg-primary/10 dark:hover:bg-gray-800 transition">
                            <i data-lucide="user-circle" class="w-4 h-4"></i>
                            All Users
                        </a>
                        <a href="{{ route('admin.users.active') }}"
                            class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm hover:bg-primary/10 dark:hover:bg-gray-800 transition">
                            <i data-lucide="user-check" class="w-4 h-4"></i>
                            Active Users
                        </a>
                        <a href="{{ route('admin.users.dormant') }}"
                            class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm hover:bg-primary/10 dark:hover:bg-gray-800 transition">
                            <i data-lucide="user-x" class="w-4 h-4"></i>
                            Inactive Users
                        </a>
                    </div>
                </div>

                <!-- Dropdown: Withdrawal Management -->
                <div x-data="{ open: false }" class="relative">
                    <!-- Dropdown Trigger -->
                    <button @click="open = !open" @click.outside="open = false"
                        class="flex items-center justify-between w-full rounded-md px-2 py-1.5 text-sm font-medium
               text-foreground hover:bg-primary/10 focus-visible:outline-none
                dark:hover:bg-primary/10 transition">
                        <div class="flex items-center gap-2">
                            <i data-lucide="wallet" class="w-5 h-5"></i>
                            <span>Withdrawal Management</span>
                        </div>
                        <i data-lucide="chevron-down" class="w-4 h-4 transition-transform duration-200"
                            :class="open ? 'rotate-180' : 'rotate-0'"></i>
                    </button>

                    <!-- Dropdown Items -->
                    <div x-show="open" x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="mt-1 ml-4 flex flex-col gap-1 border-l border-outline/40 pl-3
               dark:border-outline-dark/40">
                        <!-- All Withdrawals -->
                        <a href="{{ route('admin.withdrawal.index') }}"
                            class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm
                   hover:bg-primary/10 dark:hover:bg-gray-800 transition">
                            <i data-lucide="list" class="w-4 h-4"></i>
                            <span>All Withdrawals</span>
                        </a>

                        <!-- Pending Withdrawals -->
                        <a href="{{ route('admin.withdrawal.pending') }}"
                            class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm
                   hover:bg-primary/10 dark:hover:bg-gray-800 transition">
                            <i data-lucide="clock" class="w-4 h-4"></i>
                            <span>Pending Withdrawals</span>
                        </a>

                        <!-- Approved Withdrawals -->
                        <a href="{{ route('admin.withdrawal.approved') }}"
                            class="flex items-center gap-2 rounded-md px-2 py-1.5 text-sm
                   hover:bg-primary/10 dark:hover:bg-gray-800 transition">
                            <i data-lucide="check-circle" class="w-4 h-4"></i>
                            <span>Approved Withdrawals</span>
                        </a>
                    </div>
                </div>


                <!-- Example: Another Section -->
                <a href="#"
                    class="flex items-center rounded-radius gap-2 px-2 py-1.5 text-sm font-medium text-on-surface hover:bg-primary/5 hover:text-on-surface-strong focus-visible:underline focus:outline-hidden dark:text-on-surface-dark dark:hover:bg-primary-dark/5 dark:hover:text-on-surface-dark-strong transition">
                    <i data-lucide="settings" class="size-5"></i>
                    <span>Settings</span>
                </a>

            </div>
        </nav>

        <!-- main content  -->
        <x-toast-notification />
        <main id="main-content" class="mb-24 min-h-screen ">
            {{ $slot }}
        </main>

        <!-- toggle button for small screen  -->
        <button
            class="fixed right-4 top-4 z-20 rounded-full bg-primary p-4 md:hidden text-on-primary dark:bg-primary-dark dark:text-on-primary-dark"
            x-on:click="showSidebar = ! showSidebar">
            <svg x-show="showSidebar" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor"
                class="size-5" aria-hidden="true">
                <path
                    d="M2.146 2.854a.5.5 0 1 1 .708-.708L8 7.293l5.146-5.147a.5.5 0 0 1 .708.708L8.707 8l5.147 5.146a.5.5 0 0 1-.708.708L8 8.707l-5.146 5.147a.5.5 0 0 1-.708-.708L7.293 8z" />
            </svg>
            <svg x-show="! showSidebar" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="currentColor"
                class="size-5" aria-hidden="true">
                <path
                    d="M0 3a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2zm5-1v12h9a1 1 0 0 0 1-1V3a1 1 0 0 0-1-1zM4 2H2a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h2z" />
            </svg>
            <span class="sr-only">sidebar toggle</span>
        </button>
    </div>
    @if (session('toast'))
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                window.notify(@json(session('toast')));
            });
        </script>
    @endif
</body>

</html>
