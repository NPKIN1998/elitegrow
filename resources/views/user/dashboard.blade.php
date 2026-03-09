<x-app-layout>
    <section class="min-h-screen bg-linear-to-bl from-card to-secondary/50 px-4 py-6 sm:px-8">
        <div class="p-4 sm:p-6 md:p-8">

            {{-- Welcome Modal --}}
            @if ($showModal)
                <div x-data="{ open: true }" x-show="open" x-transition.opacity
                    class="fixed inset-0 flex items-center justify-center bg-black/60 backdrop-blur-md z-50">
                    <div @click.away="open = false" x-show="open" x-transition.scale
                        class="relative glow-border glow-animate rounded-xl shadow-2xl w-11/12 max-w-lg
                        p-8 text-center text-[oklch(0.9043_0.0842_77.4669)]
                        bg-[oklch(0.2393_0_0)/0.85]
                        border border-[oklch(0.6661_0.1687_42.6674)/0.6]
                        backdrop-blur-2xl">

                        <!-- Close Button -->
                        <button @click="open = false"
                            class="absolute top-4 right-4 bg-[oklch(0.6661_0.1687_42.6674)/0.2]
                            hover:bg-[oklch(0.6661_0.1687_42.6674)/0.4]
                            text-[oklch(0.95_0.1687_42.6674)]
                            rounded-full p-2 transition-all duration-200 shadow-lg"
                            aria-label="Close Modal">✕</button>

                        <!-- Header -->
                        <h2
                            class="text-lg uppercase tracking-widest font-semibold text-[oklch(0.95_0.1687_42.6674)] mb-4">
                            WELCOME ANNOUNCEMENT!!
                        </h2>

                        <!-- Content -->
                        <p class="text-sm leading-relaxed mb-4 text-[oklch(0.9043_0.0842_77.4669)/0.9]">
                            <strong>Welcome to {{ config('app.name') }}, the next generation investment
                                network.</strong>
                            Our commitment to <span
                                class="text-[oklch(0.6661_0.1687_42.6674)] font-semibold">transparency and growth</span>
                            ensures stability for all investors.
                        </p>
                        <p><strong><span style="color: rgb(0, 176, 80);">Make money for free and achieve financial
                                    growth.</span></strong></p>
                        <p>Upline Bonus <strong><span style="color: rgb(255, 0, 0);">10% level 1</span></strong> KES
                            bonus</p>
                        <p>Upline Bonus <strong><span style="color: rgb(255, 0, 0);">3% level 1</span></strong> KES
                            bonus</p>
                        <p>Daily <strong><span style="color: rgb(255, 0, 0);">Gift</span></strong> Code Reward</p>

                        <!-- Close Button -->
                        <button @click="open = false"
                            class="mt-6 px-8 py-2.5 uppercase tracking-widest font-semibold text-sm
                            border border-[oklch(0.6661_0.1687_42.6674)/0.7]
                            bg-[oklch(0.2891_0_0)/0.6]
                            hover:bg-[oklch(0.6661_0.1687_42.6674)/0.15]
                            text-[oklch(0.95_0.1687_42.6674)]
                            rounded-full shadow-lg shadow-[oklch(0.6661_0.1687_42.6674)/0.4]
                            backdrop-blur-md transition-all duration-300">
                            Close
                        </button>
                    </div>
                </div>
            @endif

            {{-- Dashboard Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-6">
                <!-- Wallet Balance -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg flex flex-col justify-between hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400 font-medium">Wallet Balance</span>
                            <h3 class="mt-2 text-2xl font-bold text-blue-600 dark:text-blue-400">
                                <x-currency-display :amount="(float) Auth::user()->wallet->balance" />
                            </h3>
                        </div>
                        <div class="bg-blue-100 dark:bg-blue-900 p-3 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600 dark:text-blue-400"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-2" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 13h10" />
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-xs text-gray-400 dark:text-gray-500">
                        Username: <span
                            class="font-semibold text-gray-700 dark:text-gray-300">{{ Auth::user()->username }}</span>
                    </p>
                </div>

                <!-- Today's Earnings -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg flex flex-col justify-between hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400 font-medium">Today's Earnings</span>
                            <h3 class="mt-2 text-2xl font-bold text-green-600 dark:text-green-400">
                                <x-currency-display :amount="$todayIncome" />
                            </h3>
                        </div>
                        <div class="bg-green-100 dark:bg-green-900 p-3 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 dark:text-green-400"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3m0 0c1.657 0 3-1.343 3-3s-1.343-3-3-3m0 0V5m0 10v2m-6 0h12" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Income -->
                <div
                    class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-lg flex flex-col justify-between hover:shadow-xl transition-shadow duration-300">
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-sm text-gray-500 dark:text-gray-400 font-medium">Total Income</span>
                            <h3 class="mt-2 text-2xl font-bold text-yellow-600 dark:text-yellow-400">
                                <x-currency-display :amount="$totalIncome" />
                            </h3>
                        </div>
                        <div class="bg-yellow-100 dark:bg-yellow-900 p-3 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600 dark:text-yellow-400"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8c-1.657 0-3 1.343-3 3s1.343 3 3 3m0 0c1.657 0 3-1.343 3-3s-1.343-3-3-3m0 0V5m0 10v2m-6 0h12" />
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <x-ui.marquee class="mt-10" />

            {{-- Recent Transactions (optional) --}}
            <div class="mt-8">
                <h4 class="text-lg font-semibold text-gray-700 dark:text-gray-300 mb-4">Recent Transactions</h4>
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-4">
                    <ul class="divide-y divide-gray-200 dark:divide-gray-700">
                        @foreach (Auth::user()->transactions()->latest()->take(5)->get() as $transaction)
                            <li class="flex justify-between py-2">
                                <span
                                    class="text-gray-600 dark:text-gray-300">{{ ucfirst($transaction->type->value) }}</span>
                                <span class="font-semibold text-gray-800 dark:text-gray-100">
                                    <x-currency-display :amount="$transaction->amount" />
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

        </div>
    </section>
</x-app-layout>
