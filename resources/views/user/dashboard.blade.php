<x-app-layout>

    <div class="space-y-6 lg:space-y-8">

        {{-- ===================================================== --}}
        {{-- WELCOME MODAL --}}
        {{-- ===================================================== --}}

        @if ($showModal)
            <div
                x-data="{ open: true }"
                x-show="open"
                x-transition.opacity
                class="fixed inset-0 z-[100] bg-black/60 backdrop-blur-sm p-4
                       flex items-end sm:items-center justify-center">

                <div
                    x-show="open"
                    x-transition.scale
                    @click.away="open = false"
                    class="w-full max-w-lg bg-card border border-border
                           rounded-t-3xl sm:rounded-3xl
                           shadow-2xl
                           max-h-[90vh]
                           overflow-y-auto">

                    <div class="p-6">

                        <div class="flex items-center justify-between">

                            <h2 class="text-xl font-bold text-primary">
                                🎉 Welcome
                            </h2>

                            <button
                                @click="open = false"
                                class="h-10 w-10 rounded-lg hover:bg-muted flex items-center justify-center">

                                <i data-lucide="x" class="w-5 h-5"></i>

                            </button>

                        </div>

                        <div class="mt-6 space-y-4 text-sm text-muted-foreground">

                            <p>
                                Welcome to
                                <span class="font-semibold text-foreground">
                                    {{ config('app.name') }}
                                </span>
                            </p>

                            <p>
                                Invest, grow and earn through our investment network.
                            </p>

                            <div class="space-y-2">

                                <div class="flex items-center gap-2">
                                    <span class="text-green-500">✓</span>
                                    <span>Daily rewards available</span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <span class="text-green-500">✓</span>
                                    <span>10% Level 1 referral bonus</span>
                                </div>

                                <div class="flex items-center gap-2">
                                    <span class="text-green-500">✓</span>
                                    <span>3% Level 2 referral bonus</span>
                                </div>

                            </div>

                        </div>

                        <button
                            @click="open = false"
                            class="mt-6 w-full h-12 rounded-xl bg-primary
                                   text-primary-foreground font-medium
                                   hover:opacity-90">

                            Continue

                        </button>

                    </div>

                </div>

            </div>
        @endif

        {{-- ===================================================== --}}
        {{-- PAGE HEADER --}}
        {{-- ===================================================== --}}

        <div>

            <h1 class="text-2xl md:text-3xl font-bold">
                Dashboard
            </h1>

            <p class="text-muted-foreground mt-1">
                Welcome back, {{ Auth::user()->name }}
            </p>

        </div>

        {{-- ===================================================== --}}
        {{-- STATS --}}
        {{-- ===================================================== --}}

        <div
            class="grid gap-4
                   grid-cols-1
                   md:grid-cols-2
                   xl:grid-cols-3">

            {{-- Wallet Balance --}}

            <div
                class="rounded-3xl bg-card border border-border
                       shadow-sm hover:shadow-lg transition-all p-6">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-sm text-muted-foreground">
                            Wallet Balance
                        </p>

                        <h2 class="mt-2 text-2xl lg:text-3xl font-bold text-primary">

                            <x-currency-display
                                :amount="(float) Auth::user()->wallet->balance" />

                        </h2>

                    </div>

                    <div
                        class="h-12 w-12 rounded-2xl
                               bg-primary/10
                               flex items-center justify-center">

                        <i data-lucide="wallet"
                           class="w-6 h-6 text-primary"></i>

                    </div>

                </div>

                <div class="mt-5 pt-5 border-t border-border">

                    <p class="text-xs text-muted-foreground">
                        Username
                    </p>

                    <p class="font-medium truncate">
                        {{ Auth::user()->username }}
                    </p>

                </div>

            </div>

            {{-- Today Income --}}

            <div
                class="rounded-3xl bg-card border border-border
                       shadow-sm hover:shadow-lg transition-all p-6">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-sm text-muted-foreground">
                            Today's Earnings
                        </p>

                        <h2 class="mt-2 text-2xl lg:text-3xl font-bold text-green-500">

                            <x-currency-display :amount="$todayIncome" />

                        </h2>

                    </div>

                    <div
                        class="h-12 w-12 rounded-2xl
                               bg-green-500/10
                               flex items-center justify-center">

                        <i data-lucide="trending-up"
                           class="w-6 h-6 text-green-500"></i>

                    </div>

                </div>

            </div>

            {{-- Total Income --}}

            <div
                class="rounded-3xl bg-card border border-border
                       shadow-sm hover:shadow-lg transition-all p-6">

                <div class="flex justify-between items-start">

                    <div>

                        <p class="text-sm text-muted-foreground">
                            Total Income
                        </p>

                        <h2 class="mt-2 text-2xl lg:text-3xl font-bold text-blue-500">

                            <x-currency-display :amount="$totalIncome" />

                        </h2>

                    </div>

                    <div
                        class="h-12 w-12 rounded-2xl
                               bg-blue-500/10
                               flex items-center justify-center">

                        <i data-lucide="landmark"
                           class="w-6 h-6 text-blue-500"></i>

                    </div>

                </div>

            </div>

        </div>

        {{-- ===================================================== --}}
        {{-- MARQUEE --}}
        {{-- ===================================================== --}}

        <x-ui.marquee />

        {{-- ===================================================== --}}
        {{-- QUICK ACTIONS --}}
        {{-- ===================================================== --}}

        <div
            class="grid gap-4
                   grid-cols-2
                   lg:grid-cols-4">

            <a
                href="{{ route('deposit') }}"
                class="rounded-2xl bg-card border border-border
                       p-5 text-center hover:border-primary transition">

                <i data-lucide="plus-circle"
                   class="w-6 h-6 mx-auto text-primary"></i>

                <p class="mt-2 font-medium">
                    Deposit
                </p>

            </a>

            <a
                href="{{ route('withdrawal') }}"
                class="rounded-2xl bg-card border border-border
                       p-5 text-center hover:border-primary transition">

                <i data-lucide="wallet"
                   class="w-6 h-6 mx-auto text-primary"></i>

                <p class="mt-2 font-medium">
                    Withdraw
                </p>

            </a>

            <a
                href="{{ route('usertransaction') }}"
                class="rounded-2xl bg-card border border-border
                       p-5 text-center hover:border-primary transition">

                <i data-lucide="arrow-left-right"
                   class="w-6 h-6 mx-auto text-primary"></i>

                <p class="mt-2 font-medium">
                    Transactions
                </p>

            </a>

            <a
                href="{{ route('team') }}"
                class="rounded-2xl bg-card border border-border
                       p-5 text-center hover:border-primary transition">

                <i data-lucide="users"
                   class="w-6 h-6 mx-auto text-primary"></i>

                <p class="mt-2 font-medium">
                    Team
                </p>

            </a>

        </div>

        {{-- ===================================================== --}}
        {{-- RECENT TRANSACTIONS --}}
        {{-- ===================================================== --}}

        <div
            class="bg-card border border-border
                   rounded-3xl overflow-hidden">

            <div
                class="px-6 py-4 border-b border-border
                       flex items-center justify-between">

                <h2 class="font-semibold text-lg">
                    Recent Transactions
                </h2>

                <a
                    href="{{ route('usertransaction') }}"
                    class="text-primary text-sm">

                    View All

                </a>

            </div>

            @php
                $recentTransactions = Auth::user()
                    ->transactions()
                    ->latest()
                    ->take(5)
                    ->get();
            @endphp

            @if ($recentTransactions->count())

                <div class="overflow-x-auto">

                    <table class="w-full min-w-[650px]">

                        <thead>

                            <tr class="border-b border-border">

                                <th class="text-left p-4 font-medium">
                                    Type
                                </th>

                                <th class="text-left p-4 font-medium">
                                    Amount
                                </th>

                                <th class="text-left p-4 font-medium">
                                    Status
                                </th>

                                <th class="text-left p-4 font-medium">
                                    Date
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($recentTransactions as $transaction)

                                <tr class="border-b border-border">

                                    <td class="p-4">
                                        {{ ucfirst($transaction->type->value) }}
                                    </td>

                                    <td class="p-4 font-semibold">

                                        <x-currency-display
                                            :amount="$transaction->amount" />

                                    </td>

                                    <td class="p-4">

                                        <span
                                            class="px-2 py-1 rounded-full text-xs
                                            bg-primary/10 text-primary">

                                            {{ ucfirst($transaction->status) }}

                                        </span>

                                    </td>

                                    <td class="p-4 text-muted-foreground">

                                        {{ $transaction->created_at->diffForHumans() }}

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="py-16 text-center">

                    <i data-lucide="inbox"
                       class="w-12 h-12 mx-auto text-muted-foreground"></i>

                    <p class="mt-4 text-muted-foreground">
                        No transactions found.
                    </p>

                </div>

            @endif

        </div>

    </div>

</x-app-layout>