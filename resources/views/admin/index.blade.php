<x-admin-layout>
    <section class="px-4 py-6 font-sans">
        <div class="">
            <h1 class="text-3xl font-bold text-blue-600 mb-8 text-center">Admin Dashboard Overview</h1>

            <div class="mb-4">
                <form method="POST" action="{{ route('admin.generate.giftcode') }}">
                    @csrf
                    <x-ui.button type="submit">
                        Generate Gift Code
                    </x-ui.button>
                </form>
            </div>

            <!-- Gift Code Modal -->
            <div x-data="{
                show: {{ session()->has('gift_code') ? 'true' : 'false' }},
                code: '{{ session('gift_code', '') }}'
            }" x-init="if (show) $nextTick(() => { $el.style.display = 'flex' })" x-show="show" x-transition
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
                style="display: none;">
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full p-6 relative"
                    @click.away="show = false">
                    <!-- Modal Header -->
                    <div class="flex justify-between items-center mb-4">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Gift Code Generated</h2>
                        <button @click="show = false"
                            class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                            <i data-lucide="x"></i>
                        </button>
                    </div>

                    <!-- Modal Body -->
                    <div class="space-y-4">
                        <p class="text-gray-700 dark:text-gray-300">
                            Copy the gift code below and share or use it:
                        </p>
                        <div class="flex items-center gap-2">
                            <input type="text" x-model="code" readonly
                                class="flex-1 rounded-md border border-gray-300 dark:border-gray-600 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:text-white" />
                            <button
                                @click="
                                    navigator.clipboard.writeText(code);
                                    window.notify({
                                        type: 'success',
                                        title: 'Copied!',
                                        message: `Gift code copied: ${code}`,
                                        duration: 4000
                                    });
                                "
                                class="px-3 py-2 bg-primary text-white rounded-md hover:bg-primary/90 transition">
                                Copy
                            </button>

                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="mt-6 flex justify-end">
                        <button @click="show = false"
                            class="px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                            Close
                        </button>
                    </div>
                </div>
            </div>
            <!-- Today's Stats -->
            <div class="bg-linear-to-bl from-card to-secondary/50 shadow-lg rounded-2xl p-8">
                <h2 class="text-xl font-semibold text-center mb-4 text-blue-500">Today’s Financial Summary</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
                    <div>
                        <p class="text-foreground">Today's Income</p>
                        <h3 class="text-2xl font-bold text-green-500">KES {{ number_format($todaysDeposit) }}</h3>
                    </div>
                    <div>
                        <p class="text-foreground">Today's Outcome</p>
                        <h3 class="text-2xl font-bold text-red-500">KES {{ number_format($todaysWithdrawals) }}</h3>
                    </div>
                    <div>
                        <p class="text-foreground">Today's Revenue</p>
                        <h3 class="text-2xl font-bold text-blue-600">
                            KES {{ number_format($todaysDeposit - $todaysWithdrawals) }}
                        </h3>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="mt-10 grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
                <!-- Active Users -->
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-2xl p-6 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Active Users</p>
                    <h3 class="text-3xl font-bold text-green-600">{{ $activeUser }}</h3>
                </div>

                <!-- Inactive Users -->
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-2xl p-6 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Inactive Users</p>
                    <h3 class="text-3xl font-bold text-red-500">{{ $inactiveUser }}</h3>
                </div>

                <!-- Total Deposits -->
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-2xl p-6 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Total Deposits</p>
                    <h3 class="text-3xl font-bold text-blue-600">KES {{ number_format($totalDeposit) }}</h3>
                </div>

                <!-- Total Cashouts -->
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-2xl p-6 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Total Cashouts</p>
                    <h3 class="text-3xl font-bold text-yellow-500">KES {{ number_format($totalCashout) }}</h3>
                </div>

                <!-- Wallet Balance -->
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-2xl p-6 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Total Wallet Balance</p>
                    <h3 class="text-3xl font-bold text-purple-500">KES {{ number_format($totalBalance) }}</h3>
                </div>

                <!-- Proxmox Plans -->
                <div class="bg-white dark:bg-gray-800 shadow-md rounded-2xl p-6 text-center">
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-1">Proxmox Investment</p>
                    <h3 class="text-3xl font-bold text-teal-500">KES {{ number_format($allProxmoxPlan) }}</h3>
                </div>
            </div>

            <div class="bg-linear-to-bl from-card to-secondary/50 shadow-md rounded-2xl mt-5 p-6 text-center">
                <!-- 🧾 User Summary -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                    <div class="p-6 bg-white dark:bg-gray-900 rounded-2xl shadow text-center">
                        <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">All Users</h3>
                        <p class="text-3xl font-bold text-blue-600">{{ $allUsers }}</p>
                    </div>

                    <div class="p-6 bg-white dark:bg-gray-900 rounded-2xl shadow text-center">
                        <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Active Users</h3>
                        <p class="text-3xl font-bold text-green-600">{{ $activeUser }}</p>
                    </div>

                    <div class="p-6 bg-white dark:bg-gray-900 rounded-2xl shadow text-center">
                        <h3 class="text-lg font-semibold text-gray-700 dark:text-gray-200">Inactive Users</h3>
                        <p class="text-3xl font-bold text-red-600">{{ $inactiveUser }}</p>
                    </div>
                </div>

                <!-- 🍩 Donut Chart -->
                <div x-data="userStatsChart({
                    active: {{ $activeUser }},
                    inactive: {{ $inactiveUser }}
                })"
                    class="w-full max-w-2xl mx-auto mt-5 bg-white dark:bg-gray-900 rounded-2xl shadow p-6">
                    <div x-ref="userChart"></div>
                </div>

                <!-- 📈 User Growth Chart -->
                <div x-data='userGrowthChart(@json($userChart))'
                    class="w-full bg-white dark:bg-gray-900 mt-5 rounded-2xl shadow p-6">
                    <div x-ref="userGrowth"></div>
                </div>
            </div>
        </div>
    </section>
</x-admin-layout>
