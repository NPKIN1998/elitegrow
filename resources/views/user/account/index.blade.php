<x-app-layout>
    <div class="mx-auto w-full max-w-3xl px-4 py-6">

        <!-- Action Buttons -->
        <div class="grid grid-cols-2 gap-2 mb-4">
            <a href="{{ route('deposit') }}"
                class="flex items-center justify-center gap-2 rounded-md bg-linear-to-bl from-card to-secondary/50 py-3 text-center font-medium text-white hover:from-card/90 hover:to-secondary/70 transition">
                <i data-lucide="banknote-arrow-down" class="text-lg"></i>
                Recharge
            </a>
            <a href="{{ route('withdrawal') }}"
                class="flex items-center justify-center gap-2 rounded-md bg-linear-to-bl from-card to-secondary/50 py-3 text-center font-medium text-white hover:from-card/90 hover:to-secondary/70 transition">
                <i data-lucide="banknote-arrow-up" class="text-lg"></i>
                Withdraw
            </a>
        </div>

        <!-- Account Balance -->
        <section class="bg-linear-to-bl from-card to-secondary/50 rounded-md p-4 mb-4">
            <div class="flex items-center gap-2 mb-4">
                <i data-lucide="banknote" class="text-primary text-xl"></i>
                <span class="font-medium text-gray-700">Account Balance:</span>
                <x-currency-display :amount="(float) Auth::user()->wallet->balance" class="ml-auto text-xl font-bold text-gray-900" />
            </div>

            <!-- User Actions -->
            <ul class="flex flex-col divide-y divide-gray-200">
                <li>
                    <!-- Gift Redemption Button with Modal Trigger -->
                    <button x-data @click="$dispatch('open-modal', 'gift-redemption')"
                        class="flex w-full items-center justify-between py-3 px-4 hover:bg-gray-50 rounded-md transition-all duration-200 active:scale-95 focus:outline-none focus:ring-2 focus:ring-primary">
                        <div class="flex items-center gap-3">
                            <i data-lucide="gift" class="text-primary"></i>
                            Gift Redemption
                        </div>
                        <i data-lucide="arrow-right" class="text-primary"></i>
                    </button>

                </li>

                <li>
                    <a href="{{ route('usertransaction') }}"
                        class="flex w-full items-center justify-between py-3 hover:bg-gray-50 rounded-md transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="arrow-up-down" class="text-primary"></i>
                            Transactions
                        </div>
                        <i data-lucide="arrow-right" class="text-primary"></i>
                    </a>
                </li>
                {{--
                <li>
                    <a href="{{ route('password.change') }}"
                        class="flex w-full items-center justify-between py-3 hover:bg-gray-50 rounded-md transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="lock" class="text-primary"></i>
                            Change Password
                        </div>
                        <i data-lucide="arrow-right" class="text-primary"></i>
                    </a>
                </li> --}}

                <li>
                    <a href="{{ route('team') }}"
                        class="flex w-full items-center justify-between py-3 hover:bg-gray-50 rounded-md transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="users" class="text-primary"></i>
                            Invite Friends
                        </div>
                        <i data-lucide="arrow-right" class="text-primary"></i>
                    </a>
                </li>

                <li>
                    <a href="{{ route('about') }}"
                        class="flex w-full items-center justify-between py-3 hover:bg-gray-50 rounded-md transition">
                        <div class="flex items-center gap-3">
                            <i data-lucide="info" class="text-primary"></i>
                            About Us
                        </div>
                        <i data-lucide="arrow-right" class="text-primary"></i>
                    </a>
                </li>
            </ul>
        </section>

        <!-- Logout Button -->
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                class="w-full flex items-center justify-center gap-2 rounded-2xl border border-destructive bg-destructive/10 py-3 px-4 text-sm font-medium text-destructive hover:bg-destructive/20 transition-all duration-300 active:scale-95">
                <span>Log Out</span>
            </button>
        </form>


        <!-- Modal Component -->
        <div x-data="{ show: false }" x-on:open-modal.window="if($event.detail === 'gift-redemption') show = true"
            x-show="show" x-transition
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm p-4"
            style="display: none;">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-xl max-w-md w-full p-6 relative"
                @click.away="show = false">
                <!-- Modal Header -->
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Gift Redemption</h2>
                    <button @click="show = false" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
                        <i data-lucide="x"></i>
                    </button>
                </div>

                <!-- Modal Body & Form -->
                <form action="{{ route('gift.redeem') }}" method="POST" class="space-y-4">
                    @csrf
                    <p class="text-gray-700 dark:text-gray-300">
                        Enter your gift code below to redeem rewards.
                    </p>
                    <input type="text" name="gift_code" placeholder="Enter gift code" required
                        class="w-full rounded-md border border-gray-300 dark:border-gray-600 px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary dark:bg-gray-700 dark:text-white" />

                    <!-- Modal Footer -->
                    <div class="mt-6 flex justify-end space-x-2">
                        <button type="button" @click="show = false"
                            class="px-4 py-2 rounded-md border border-gray-300 dark:border-gray-600 text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-4 py-2 rounded-md bg-primary text-white hover:bg-primary/90 transition">
                            Redeem
                        </button>
                    </div>
                </form>
            </div>
        </div>




    </div>
</x-app-layout>
