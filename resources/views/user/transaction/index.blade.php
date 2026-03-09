<x-app-layout>
    <section class="w-full min-h-screen px-4 py-10 text-foreground font-sans mb-24">
        <!-- Header Section -->
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-4">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white">
                Transaction History
            </h1>
            <div class="flex flex-wrap items-center gap-3">
                <!-- Filter Dropdown -->
                <x-dropdown>
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-border bg-linear-to-br from-card/80 to-secondary/40 backdrop-blur-sm text-sm font-semibold text-white/90 hover:bg-card/60 hover:border-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/40 transition-all duration-300">
                            @if (request('filter'))
                                @switch(request('filter'))
                                    @case('deposits')
                                        Deposits
                                    @break

                                    @case('withdrawals')
                                        Withdrawals
                                    @break

                                    @case('referral')
                                        Referral
                                    @break

                                    @case('task')
                                        Task
                                    @break

                                    @case('proxmox_plan')
                                        Proxmox Plans
                                    @break
                                @endswitch
                            @else
                                Filter
                            @endif
                            <svg class="w-5 h-5 opacity-80" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-dropdown-item href="{{ request()->fullUrlWithQuery(['filter' => null, 'page' => null]) }}"
                        :active="!request('filter')">All Transactions</x-dropdown-item>
                    <x-dropdown-item href="{{ request()->fullUrlWithQuery(['filter' => 'deposits', 'page' => null]) }}"
                        :active="request('filter') === 'deposits'">Deposits</x-dropdown-item>
                    <x-dropdown-item
                        href="{{ request()->fullUrlWithQuery(['filter' => 'withdrawals', 'page' => null]) }}"
                        :active="request('filter') === 'withdrawals'">Withdrawals</x-dropdown-item>
                    <x-dropdown-item href="{{ request()->fullUrlWithQuery(['filter' => 'referral', 'page' => null]) }}"
                        :active="request('filter') === 'referral'">Referral</x-dropdown-item>
                    <x-dropdown-item href="{{ request()->fullUrlWithQuery(['filter' => 'task', 'page' => null]) }}"
                        :active="request('filter') === 'task'">Reward</x-dropdown-item>
                    <x-dropdown-item
                        href="{{ request()->fullUrlWithQuery(['filter' => 'proxmox_plan', 'page' => null]) }}"
                        :active="request('filter') === 'proxmox_plan'">Proxmox Plans</x-dropdown-item>
                </x-dropdown>

                <!-- Sort Dropdown -->
                <x-dropdown>
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center gap-2 px-4 py-2 rounded-xl border border-border bg-linear-to-br from-card/80 to-secondary/40 backdrop-blur-sm text-sm font-semibold text-white/90 hover:bg-card/60 hover:border-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/40 transition-all duration-300">
                            @if (request('sort'))
                                @switch(request('sort'))
                                    @case('oldest')
                                        Oldest First
                                    @break

                                    @case('amount_high')
                                        Amount (High → Low)
                                    @break

                                    @case('amount_low')
                                        Amount (Low → High)
                                    @break

                                    @default
                                        Newest First
                                @endswitch
                            @else
                                Sort
                            @endif
                            <svg class="w-5 h-5 opacity-80" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.23 7.21a.75.75 0 011.06.02L10 11.17l3.71-3.94a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-dropdown-item href="{{ request()->fullUrlWithQuery(['sort' => null, 'page' => null]) }}"
                        :active="!request('sort')">Newest First</x-dropdown-item>
                    <x-dropdown-item href="{{ request()->fullUrlWithQuery(['sort' => 'oldest', 'page' => null]) }}"
                        :active="request('sort') === 'oldest'">Oldest First</x-dropdown-item>
                    <x-dropdown-item href="{{ request()->fullUrlWithQuery(['sort' => 'amount_high', 'page' => null]) }}"
                        :active="request('sort') === 'amount_high'">Amount (High → Low)</x-dropdown-item>
                    <x-dropdown-item href="{{ request()->fullUrlWithQuery(['sort' => 'amount_low', 'page' => null]) }}"
                        :active="request('sort') === 'amount_low'">Amount (Low → High)</x-dropdown-item>
                </x-dropdown>
            </div>
        </div>

        <!-- Transaction Content -->
        <div class="max-w-7xl mx-auto">
            @if ($transactions->isEmpty())
                <div class="text-center py-20">
                    <div
                        class="mx-auto w-14 h-14 flex items-center justify-center bg-linear-to-br from-card/80 to-secondary/40 backdrop-blur-sm rounded-full border border-border/50">
                        <svg class="h-8 w-8 text-muted-foreground" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-lg font-semibold text-white">No transactions found</h3>
                    <p class="mt-2 text-sm text-muted-foreground">Try adjusting your filters or make a new transaction.
                    </p>
                    <div class="mt-6">
                        <a href="#"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-primary text-white font-semibold shadow hover:bg-primary/90 focus:ring-2 focus:ring-primary/50 transition-all duration-300">
                            Make a Deposit
                        </a>
                    </div>
                </div>
            @else
                <!-- Transaction List -->
                <div
                    class="overflow-hidden rounded-2xl bg-linear-to-br from-card/80 to-secondary/40 backdrop-blur-sm shadow-lg border border-border/60">
                    <ul class="divide-y divide-border/50">
                        @foreach ($transactions as $transaction)
                            @php
                                $typeConfig = [
                                    'deposit' => [
                                        'bg' => 'bg-green-100',
                                        'text' => 'text-green-600',
                                        'label' => 'Deposit',
                                    ],
                                    'withdrawal' => [
                                        'bg' => 'bg-blue-100',
                                        'text' => 'text-blue-600',
                                        'label' => 'Withdrawal',
                                    ],
                                    'proxmox_plan' => [
                                        'bg' => 'bg-purple-100',
                                        'text' => 'text-purple-600',
                                        'label' => 'Proxmox',
                                    ],
                                    'upline_bonus' => [
                                        'bg' => 'bg-indigo-100',
                                        'text' => 'text-indigo-600',
                                        'label' => 'Upline Bonus',
                                    ],
                                    'wealth_fund' => [
                                        'bg' => 'bg-amber-100',
                                        'text' => 'text-amber-600',
                                        'label' => 'Wealth Fund',
                                    ],
                                    'task_reward' => [
                                        'bg' => 'bg-yellow-100',
                                        'text' => 'text-yellow-600',
                                        'label' => 'Task Reward',
                                    ],
                                ];

                                $statusConfig = [
                                    'completed' => [
                                        'bg' => 'bg-green-400',
                                        'text' => 'text-green-500',
                                        'label' => 'Completed',
                                    ],
                                    'pending' => [
                                        'bg' => 'bg-yellow-400',
                                        'text' => 'text-yellow-500',
                                        'label' => 'Pending',
                                    ],
                                    'failed' => ['bg' => 'bg-red-400', 'text' => 'text-red-500', 'label' => 'Failed'],
                                    'active' => ['bg' => 'bg-blue-400', 'text' => 'text-blue-500', 'label' => 'Active'],
                                ];

                                $type = $typeConfig[$transaction->type->value] ?? $typeConfig['deposit'];
                                $status = $statusConfig[$transaction->status] ?? $statusConfig['pending'];
                                $amount = number_format(
                                    $transaction->amount * (is_array($currency) ? $currency['rate'] : $currency->rate),
                                    2,
                                );
                                $symbol = is_array($currency) ? $currency['symbol'] : $currency->symbol;
                                $isPositive = in_array($transaction->type->value, [
                                    'deposit',
                                    'upline_bonus',
                                    'task_reward',
                                ]);
                            @endphp

                            <li class="px-4 sm:px-6 py-5 hover:bg-white/5 transition-all duration-200">
                                <!-- Single-row Transaction Item -->
                                <div class="flex items-center justify-between gap-4 flex-nowrap overflow-hidden">

                                    <!-- Left Section: Icon + Details -->
                                    <div class="flex items-center gap-4 min-w-0 shrink">
                                        <div class="relative shrink-0">
                                            <div
                                                class="w-11 h-11 flex items-center justify-center rounded-full {{ $type['bg'] }}">
                                                <span class="text-lg {{ $type['text'] }}">💸</span>
                                            </div>
                                            <span
                                                class="absolute -bottom-1 -right-1 w-3 h-3 rounded-full border border-slate-900 {{ $status['bg'] }}"
                                                title="{{ $status['label'] }}"></span>
                                        </div>

                                        <div class="min-w-0">
                                            <p class="text-sm font-semibold text-white truncate">
                                                {{ $type['label'] }}
                                            </p>
                                            <p class="text-xs text-black truncate">
                                                {{ \Carbon\Carbon::parse($transaction->created_at)->format('M j, Y \a\t g:i A') }}
                                            </p>
                                        </div>
                                    </div>

                                    <!-- Right Section: Amount + Status -->
                                    <div class="text-right flex flex-col items-end shrink-0">
                                        <p
                                            class="text-sm font-semibold {{ $isPositive ? 'text-green-400' : 'text-red-400' }}">
                                            {{ $isPositive ? '+' : '-' }} {{ $symbol }} {{ $amount }}
                                        </p>
                                        <p class="text-xs {{ $status['text'] }}">
                                            {{ ucfirst($transaction->status) }}
                                        </p>
                                    </div>
                                </div>

                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="mt-8">
                    <div class="flex justify-center">
                        {{ $transactions->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
