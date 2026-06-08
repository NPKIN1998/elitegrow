<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-background via-background to-primary/5 px-4 py-6 sm:px-6 lg:px-8">
        <div class="max-w-7xl mx-auto space-y-8">

            {{-- Header Section --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-primary">
                    Transaction History
                </h1>
                <div class="flex flex-wrap items-center gap-3">
                    {{-- Filter Dropdown --}}
                    <x-dropdown>
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-border bg-card/80 backdrop-blur text-sm font-semibold text-foreground hover:bg-card/60 hover:border-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/40 transition-all duration-300">
                                @if (request('filter'))
                                    @switch(request('filter'))
                                        @case('deposits') Deposits @break
                                        @case('withdrawals') Withdrawals @break
                                        @case('referral') Referral @break
                                        @case('task') Reward @break
                                        @case('proxmox_plan') Proxmox Plans @break
                                        @default Filter
                                    @endswitch
                                @else
                                    Filter
                                @endif
                                <i data-lucide="chevron-down" class="w-4 h-4 text-muted-foreground"></i>
                            </button>
                        </x-slot>
                        <x-dropdown-item href="{{ request()->fullUrlWithQuery(['filter' => null, 'page' => null]) }}" :active="!request('filter')">All Transactions</x-dropdown-item>
                        <x-dropdown-item href="{{ request()->fullUrlWithQuery(['filter' => 'deposits', 'page' => null]) }}" :active="request('filter') === 'deposits'">Deposits</x-dropdown-item>
                        <x-dropdown-item href="{{ request()->fullUrlWithQuery(['filter' => 'withdrawals', 'page' => null]) }}" :active="request('filter') === 'withdrawals'">Withdrawals</x-dropdown-item>
                        <x-dropdown-item href="{{ request()->fullUrlWithQuery(['filter' => 'referral', 'page' => null]) }}" :active="request('filter') === 'referral'">Referral</x-dropdown-item>
                        <x-dropdown-item href="{{ request()->fullUrlWithQuery(['filter' => 'task', 'page' => null]) }}" :active="request('filter') === 'task'">Reward</x-dropdown-item>
                        <x-dropdown-item href="{{ request()->fullUrlWithQuery(['filter' => 'proxmox_plan', 'page' => null]) }}" :active="request('filter') === 'proxmox_plan'">Proxmox Plans</x-dropdown-item>
                    </x-dropdown>

                    {{-- Sort Dropdown --}}
                    <x-dropdown>
                        <x-slot name="trigger">
                            <button
                                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl border border-border bg-card/80 backdrop-blur text-sm font-semibold text-foreground hover:bg-card/60 hover:border-primary/40 focus:outline-none focus:ring-2 focus:ring-primary/40 transition-all duration-300">
                                @if (request('sort'))
                                    @switch(request('sort'))
                                        @case('oldest') Oldest First @break
                                        @case('amount_high') Amount (High → Low) @break
                                        @case('amount_low') Amount (Low → High) @break
                                        @default Newest First
                                    @endswitch
                                @else
                                    Sort
                                @endif
                                <i data-lucide="chevron-down" class="w-4 h-4 text-muted-foreground"></i>
                            </button>
                        </x-slot>
                        <x-dropdown-item href="{{ request()->fullUrlWithQuery(['sort' => null, 'page' => null]) }}" :active="!request('sort')">Newest First</x-dropdown-item>
                        <x-dropdown-item href="{{ request()->fullUrlWithQuery(['sort' => 'oldest', 'page' => null]) }}" :active="request('sort') === 'oldest'">Oldest First</x-dropdown-item>
                        <x-dropdown-item href="{{ request()->fullUrlWithQuery(['sort' => 'amount_high', 'page' => null]) }}" :active="request('sort') === 'amount_high'">Amount (High → Low)</x-dropdown-item>
                        <x-dropdown-item href="{{ request()->fullUrlWithQuery(['sort' => 'amount_low', 'page' => null]) }}" :active="request('sort') === 'amount_low'">Amount (Low → High)</x-dropdown-item>
                    </x-dropdown>
                </div>
            </div>

            {{-- Transactions Content --}}
            <div>
                @if ($transactions->isEmpty())
                    <div class="flex flex-col items-center justify-center py-20 text-center">
                        <div class="w-20 h-20 rounded-full bg-muted/40 flex items-center justify-center mb-5">
                            <i data-lucide="receipt" class="w-10 h-10 text-muted-foreground"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-foreground">No transactions found</h3>
                        <p class="mt-2 text-sm text-muted-foreground">Try adjusting your filters or make a new transaction.</p>
                        <a href="{{ route('deposit') }}"
                           class="mt-6 inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-primary text-primary-foreground font-semibold hover:bg-primary/90 transition shadow-lg shadow-primary/25">
                            Make a Deposit
                        </a>
                    </div>
                @else
                    {{-- Transaction List --}}
                    <div class="overflow-hidden rounded-2xl bg-card/80 backdrop-blur border border-border shadow-lg">
                        <ul class="divide-y divide-border">
                            @foreach ($transactions as $transaction)
                                @php
                                    // Type configuration
                                    $typeMap = [
                                        'deposit' => ['icon' => 'arrow-down-to-line', 'bg' => 'bg-green-400/10', 'text' => 'text-green-400', 'label' => 'Deposit'],
                                        'withdrawal' => ['icon' => 'arrow-up-from-line', 'bg' => 'bg-blue-400/10', 'text' => 'text-blue-400', 'label' => 'Withdrawal'],
                                        'proxmox_plan' => ['icon' => 'hexagon', 'bg' => 'bg-primary/10', 'text' => 'text-primary', 'label' => 'Proxmox'],
                                        'upline_bonus' => ['icon' => 'users', 'bg' => 'bg-accent/10', 'text' => 'text-accent', 'label' => 'Upline Bonus'],
                                        'wealth_fund' => ['icon' => 'gem', 'bg' => 'bg-amber-400/10', 'text' => 'text-amber-400', 'label' => 'Wealth Fund'],
                                        'task_reward' => ['icon' => 'check-circle', 'bg' => 'bg-yellow-400/10', 'text' => 'text-yellow-400', 'label' => 'Task Reward'],
                                    ];
                                    $typeConfig = $typeMap[$transaction->type->value] ?? $typeMap['deposit'];

                                    // Status configuration
                                    $statusMap = [
                                        'completed' => ['bg' => 'bg-green-400', 'text' => 'text-green-400'],
                                        'pending' => ['bg' => 'bg-yellow-400', 'text' => 'text-yellow-400'],
                                        'failed' => ['bg' => 'bg-red-400', 'text' => 'text-red-400'],
                                        'active' => ['bg' => 'bg-blue-400', 'text' => 'text-blue-400'],
                                    ];
                                    $statusConfig = $statusMap[$transaction->status] ?? $statusMap['pending'];

                                    // Amount calculations
                                    $rate = is_array($currency) ? $currency['rate'] : $currency->rate;
                                    $symbol = is_array($currency) ? $currency['symbol'] : $currency->symbol;
                                    $amount = number_format($transaction->amount * $rate, 2);

                                    $isPositive = in_array($transaction->type->value, ['deposit', 'upline_bonus', 'task_reward']);
                                @endphp

                                <li class="px-4 sm:px-6 py-4 hover:bg-muted/30 transition-colors duration-200">
                                    <div class="flex items-center justify-between gap-4">
                                        {{-- Left: Icon & Details --}}
                                        <div class="flex items-center gap-3 sm:gap-4 min-w-0 flex-1">
                                            <div class="relative shrink-0">
                                                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full {{ $typeConfig['bg'] }} flex items-center justify-center">
                                                    <i data-lucide="{{ $typeConfig['icon'] }}" class="w-5 h-5 {{ $typeConfig['text'] }}"></i>
                                                </div>
                                                <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 rounded-full ring-2 ring-card {{ $statusConfig['bg'] }}"></span>
                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-semibold text-foreground truncate">
                                                    {{ $typeConfig['label'] }}
                                                </p>
                                                <p class="text-xs text-muted-foreground truncate">
                                                    {{ $transaction->created_at->format('M j, Y \a\t g:i A') }}
                                                </p>
                                            </div>
                                        </div>

                                        {{-- Right: Amount & Status --}}
                                        <div class="text-right shrink-0">
                                            <p class="text-sm font-semibold {{ $isPositive ? 'text-green-400' : 'text-red-400' }}">
                                                {{ $isPositive ? '+' : '-' }}{{ $symbol }}{{ $amount }}
                                            </p>
                                            <p class="text-xs {{ $statusConfig['text'] }}">
                                                {{ ucfirst($transaction->status) }}
                                            </p>
                                        </div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="mt-8 flex justify-center">
                        {{ $transactions->appends(request()->query())->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>