<x-app-layout>
    @php
        $userCountry = strtoupper(Auth::user()->country ?? config('currency.default_country'));
        $currency =
            config("currency.rates.$userCountry") ?? config('currency.rates.' . config('currency.default_country'));
        $quickAmounts = [100, 300, 500, 1000, 1500, 2500, 3000, 5000]; // base KES
    @endphp

    <section class="min-h-screen bg-linear-to-bl from-card to-secondary/50 px-4 py-6 sm:px-8">
        <form method="POST" action="{{ route('withdrawal.store') }}" id="withdrawForm" x-data="{ amount: '', method: '', isSubmitting: false }"
            x-bind:aria-busy="isSubmitting" @submit="isSubmitting = true"
            class="max-w-lg mx-auto bg-surface rounded-2xl shadow-lg border border-surface-400 p-6 sm:p-8 space-y-6">

            @csrf

            <!-- Header -->
            <div class="text-center space-y-1">
                <h1 class="text-2xl font-bold text-text-primary">Withdraw Funds</h1>
                <p class="text-sm text-text-secondary">Instant withdrawal to your preferred method</p>
            </div>

            <!-- Phone Input -->
            <div class="space-y-2">
                <x-input-label for="phone" :value="__('Phone Number')" />
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="smartphone" class="h-5 w-5 text-secondary"></i>
                    </div>
                    <x-text-input id="phone" type="tel" name="phone" :value="old('phone', Auth::user()->phone)" readonly
                        aria-readonly="true"
                        class="pl-10 w-full border border-surface-600 rounded-lg bg-surface-700/70
                        text-text-primary focus:border-primary focus:ring focus:ring-primary/30" />
                </div>
                <x-input-error :messages="$errors->get('phone')" class="mt-1 text-error" />
            </div>

            <!-- Amount Input -->
            <div class="space-y-2">
                <x-input-label for="amount" :value="__('Amount')" />

                <!-- Scrollable quick amounts -->
                <div class="flex flex-wrap gap-2 mb-2 pb-2">
                    @foreach ($quickAmounts as $value)
                        <button type="button"
                            class="shrink-0 px-4 py-2 bg-primary text-surface rounded-full text-sm
                            hover:bg-primary-600 active:scale-95 transition-all whitespace-nowrap"
                            @click="amount = {{ $value * $currency['rate'] }}">
                            <x-currency-display :amount="$value" />
                        </button>
                    @endforeach
                </div>

                <x-text-input id="amount" name="amount" type="number" min="{{ $currency['min_amount'] }}"
                    step="0.01" x-model="amount" placeholder="0.00"
                    class="w-full border border-surface-600 rounded-lg bg-surface-700/70 text-text-primary focus:border-primary focus:ring focus:ring-primary/30" />
                <p class="text-xs text-text-secondary mt-1">
                    Minimum: {{ $currency['symbol'] }} {{ number_format($currency['min_amount'], 0) }}
                </p>
            </div>

            <!-- Payment Method -->
            <div class="space-y-2">
                <label for="method" class="block text-sm font-medium text-text-secondary">Payment Method</label>
                <select id="method" name="method" x-model="method" required
                    class="w-full border border-surface-600 bg-surface-700/70 text-text-primary
                    rounded-lg px-4 py-3 text-sm focus:border-primary focus:ring focus:ring-primary/30">
                    <option value="" hidden>Select method</option>
                    @if (in_array($userCountry, ['KE', 'TZ', 'UG']))
                        <option value="mpesa">M-PESA</option>
                        <option value="airtel">Airtel Money</option>
                    @elseif($userCountry === 'ZM')
                        <option value="mtn_momo">MTN MoMo</option>
                        <option value="airtel">AIRTEL</option>
                    @elseif($userCountry === 'NG')
                        <option value="paystack">Paystack / Mobile Money</option>
                    @else
                        <option value="bank">Bank Transfer</option>
                    @endif
                </select>
                <x-input-error :messages="$errors->get('method')" class="mt-1 text-error" />
            </div>

            <!-- Wallet Balance -->
            <div class="bg-surface-800 p-4 rounded-lg border border-surface-600 flex justify-between items-center">
                <p class="text-sm text-text-secondary">Available Balance</p>
                <x-currency-display :amount="Auth::user()->wallet->balance" class="text-lg font-semibold text-text-primary" />
            </div>

            <!-- Submit -->
            <x-primary-button type="submit"
                class="w-full py-3 text-base font-semibold hover:bg-primary/90 text-center justify-center items-center transition-colors focus:ring focus:ring-primary/40"
                x-bind:disabled="isSubmitting">
                <span x-text="isSubmitting ? 'Processing...' : 'Withdraw Now'"></span>
            </x-primary-button>
        </form>

        <!-- Withdrawal History -->
        <div class="max-w-lg mx-auto mt-10 space-y-6">
            <h2 class="text-lg font-semibold text-text-primary">Recent Withdrawals</h2>

            @if ($withdrawals->count() > 0)
                <!-- Mobile Cards -->
                <div class="space-y-4 sm:hidden">
                    @foreach ($withdrawals as $withdrawal)
                        <div class="bg-surface-800 border border-surface-600 rounded-xl p-4 space-y-2 shadow-sm">
                            <div class="flex justify-between">
                                <span class="text-sm text-text-secondary">Amount</span>
                                <x-currency-display :amount="$withdrawal->amount" class="font-semibold" />
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-text-secondary">Status</span>
                                <span
                                    class="px-2 py-1 rounded-full text-xs font-semibold
                                    @if ($withdrawal->status === 'pending') bg-yellow-500/20 text-yellow-600
                                    @elseif($withdrawal->status === 'approved') bg-green-500/20 text-green-600
                                    @elseif($withdrawal->status === 'rejected') bg-red-500/20 text-red-600 @endif">
                                    {{ ucfirst($withdrawal->status) }}
                                </span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-text-secondary">Date</span>
                                <span class="text-sm text-text-primary">
                                    {{ \Carbon\Carbon::parse($withdrawal->created_at)->format('d M Y, h:i A') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Desktop Table -->
                <div class="hidden sm:block bg-surface border border-surface-600 rounded-xl overflow-x-auto">
                    <table class="min-w-full text-sm text-text-primary">
                        <thead class="bg-surface-700 text-text-secondary uppercase text-xs">
                            <tr>
                                <th class="px-4 py-3">Amount</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-600">
                            @foreach ($withdrawals as $withdrawal)
                                <tr>
                                    <td class="px-4 py-3 font-semibold">
                                        <x-currency-display :amount="$withdrawal->amount" />
                                    </td>
                                    <td class="px-4 py-3">
                                        <span
                                            class="px-2 py-1 rounded-full text-xs font-semibold
                                            @if ($withdrawal->status === 'pending') bg-yellow-500/20 text-yellow-600
                                            @elseif($withdrawal->status === 'approved') bg-green-500/20 text-green-600
                                            @elseif($withdrawal->status === 'rejected') bg-red-500/20 text-red-600 @endif">
                                            {{ ucfirst($withdrawal->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3">
                                        {{ \Carbon\Carbon::parse($withdrawal->created_at)->format('d M Y, h:i A') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $withdrawals->links() }}</div>
            @else
                <p class="text-center text-text-secondary">No withdrawals yet.</p>
            @endif
        </div>
    </section>
</x-app-layout>
