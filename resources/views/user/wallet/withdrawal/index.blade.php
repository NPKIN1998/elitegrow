<x-app-layout>
    @php
        $userCountry = strtoupper(Auth::user()->country ?? config('currency.default_country'));
        $currency = config("currency.rates.$userCountry") ?? config('currency.rates.' . config('currency.default_country'));
        $quickAmounts = [100, 300, 500, 1000, 1500, 2500, 3000, 5000]; // base KES
    @endphp

    <div class="min-h-screen bg-linear-to-br from-background via-background to-primary/5 px-4 py-6 sm:px-6 lg:px-8">
        <div class="max-w-lg mx-auto space-y-8">

            {{-- ===================== HEADER ===================== --}}
            <div class="text-center sm:text-left">
                <h1 class="text-3xl font-extrabold tracking-tight text-primary">Withdraw Funds</h1>
                <p class="text-muted-foreground mt-1">Instant withdrawal to your preferred method</p>
            </div>

            {{-- ===================== WITHDRAWAL FORM ===================== --}}
            <form method="POST" action="{{ route('withdrawal.store') }}" id="withdrawForm"
                x-data="{ amount: '', method: '', isSubmitting: false }" x-bind:aria-busy="isSubmitting"
                @submit="isSubmitting = true" class="space-y-6">

                @csrf

                {{-- Phone Number (read‑only) --}}
                <div class="bg-card/80 backdrop-blur border border-border rounded-2xl p-5 shadow-sm space-y-2">
                    <label for="phone" class="text-sm font-medium text-foreground">Phone Number</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i data-lucide="smartphone" class="h-5 w-5 text-primary"></i>
                        </div>
                        <input id="phone" type="tel" name="phone" value="{{ Auth::user()->phone }}" readonly
                            class="pl-10 w-full bg-background border border-border rounded-xl py-3 text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-primary transition">
                    </div>
                    @error('phone') <p class="text-sm text-destructive">{{ $message }}</p> @enderror
                </div>

                {{-- Amount Input + Quick Amounts --}}
                <div class="bg-card/80 backdrop-blur border border-border rounded-2xl p-5 shadow-sm space-y-4">
                    <div class="flex justify-between items-center">
                        <label for="amount" class="text-sm font-medium text-foreground">Amount</label>
                        <span class="text-xs text-muted-foreground">
                            Min {{ $currency['symbol'] }} {{ number_format($currency['min_amount'], 0) }}
                        </span>
                    </div>

                    {{-- Quick Amount Chips --}}
                    <div class="flex flex-wrap gap-2">
                        @foreach ($quickAmounts as $value)
                            <button type="button" @click="amount = {{ $value * $currency['rate'] }}"
                                class="px-4 py-2 rounded-full text-sm font-medium bg-primary/10 text-primary border border-primary/20 hover:bg-primary/20 active:scale-95 transition-all whitespace-nowrap">
                                <x-currency-display :amount="$value" />
                            </button>
                        @endforeach
                    </div>

                    <div class="relative">
                        <span
                            class="absolute left-3 top-1/2 -translate-y-1/2 text-sm text-muted-foreground font-medium">{{ $currency['symbol'] }}</span>
                        <input id="amount" name="amount" type="number" min="{{ $currency['min_amount'] }}" step="0.01"
                            x-model="amount" placeholder="0.00" required
                            class="w-full pl-12 pr-4 py-3 bg-background border border-border rounded-xl text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-primary transition">
                    </div>
                    @error('amount') <p class="text-sm text-destructive">{{ $message }}</p> @enderror
                </div>

                {{-- Payment Method --}}
                <div class="bg-card/80 backdrop-blur border border-border rounded-2xl p-5 shadow-sm space-y-2">
                    <label for="method" class="text-sm font-medium text-foreground">Payment Method</label>
                    <select id="method" name="method" x-model="method" required
                        class="w-full bg-background border border-border rounded-xl px-4 py-3 text-sm text-foreground focus:outline-none focus:ring-2 focus:ring-primary transition">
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
                    @error('method') <p class="text-sm text-destructive">{{ $message }}</p> @enderror
                </div>

                {{-- Balance Card --}}
                <div
                    class="relative overflow-hidden rounded-2xl bg-card/80 backdrop-blur border border-border p-5 shadow-sm">
                    <div class="absolute top-0 left-0 w-full h-1 bg-linear-to-r from-primary via-accent to-secondary">
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-muted-foreground">Available Balance</span>
                        <span class="text-xl font-bold text-foreground">
                            <x-currency-display :amount="Auth::user()->wallet->balance" />
                        </span>
                    </div>
                </div>

                {{-- Submit Button --}}
                <button type="submit" x-bind:disabled="isSubmitting"
                    class="w-full py-3.5 rounded-xl font-semibold bg-primary text-primary-foreground hover:bg-primary/90 shadow-lg shadow-primary/25 transition-all duration-300 disabled:opacity-60 disabled:cursor-wait active:scale-[0.98]"
                    x-text="isSubmitting ? 'Processing…' : 'Withdraw Now'">
                    Withdraw Now
                </button>
            </form>

            {{-- ===================== WITHDRAWAL HISTORY ===================== --}}
            <div class="space-y-4">
                <h2 class="text-xl font-semibold text-foreground flex items-center gap-2">
                    <i data-lucide="clock" class="w-5 h-5 text-primary"></i>
                    Recent Withdrawals
                </h2>

                @if ($withdrawals->count() > 0)
                    {{-- Mobile Cards --}}
                    <div class="space-y-3 sm:hidden">
                        @foreach ($withdrawals as $withdrawal)
                                    <div class="bg-card/80 backdrop-blur border border-border rounded-2xl p-4 shadow-sm space-y-2">
                                        <div class="flex justify-between">
                                            <span class="text-sm text-muted-foreground">Amount</span>
                                            <span class="font-semibold text-foreground"><x-currency-display
                                                    :amount="$withdrawal->amount" /></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-muted-foreground">Status</span>
                                            <span
                                                class="px-2 py-1 rounded-full text-xs font-semibold
                                                                                                        {{ $withdrawal->status === 'pending' ? 'bg-yellow-400/10 text-yellow-400' :
                            ($withdrawal->status === 'approved' ? 'bg-green-400/10 text-green-400' : 'bg-red-400/10 text-red-400') }}">
                                                {{ ucfirst($withdrawal->status) }}
                                            </span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-sm text-muted-foreground">Date</span>
                                            <span
                                                class="text-sm text-foreground">{{ $withdrawal->created_at->format('d M Y, h:i A') }}</span>
                                        </div>
                                    </div>
                        @endforeach
                    </div>

                    {{-- Desktop Table --}}
                    <div
                        class="hidden sm:block bg-card/80 backdrop-blur border border-border rounded-2xl shadow-sm overflow-hidden">
                        <table class="w-full text-sm text-foreground">
                            <thead class="bg-muted/50 text-muted-foreground">
                                <tr>
                                    <th class="px-4 py-3 text-left font-medium">Amount</th>
                                    <th class="px-4 py-3 text-left font-medium">Status</th>
                                    <th class="px-4 py-3 text-left font-medium">Date</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-border">
                                @foreach ($withdrawals as $withdrawal)
                                                    <tr class="hover:bg-muted/20 transition">
                                                        <td class="px-4 py-3 font-semibold"><x-currency-display :amount="$withdrawal->amount" />
                                                        </td>
                                                        <td class="px-4 py-3">
                                                            <span
                                                                class="px-2 py-1 rounded-full text-xs font-semibold
                                                                                                                                                {{ $withdrawal->status === 'pending' ? 'bg-yellow-400/10 text-yellow-400' :
                                    ($withdrawal->status === 'approved' ? 'bg-green-400/10 text-green-400' : 'bg-red-400/10 text-red-400') }}">
                                                                {{ ucfirst($withdrawal->status) }}
                                                            </span>
                                                        </td>
                                                        <td class="px-4 py-3 text-muted-foreground">
                                                            {{ $withdrawal->created_at->format('d M Y, h:i A') }}
                                                        </td>
                                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $withdrawals->links() }}
                    </div>
                @else
                    <div class="flex flex-col items-center justify-center py-16 text-center">
                        <div class="w-16 h-16 rounded-full bg-muted/40 flex items-center justify-center mb-4">
                            <i data-lucide="inbox" class="w-8 h-8 text-muted-foreground"></i>
                        </div>
                        <p class="text-muted-foreground text-sm">No withdrawals yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>