<x-admin-layout>
    <section x-data="{ showAddModal: false }" class="w-full px-4 py-6 font-sans text-foreground">
        <!-- Header -->
        <div class="flex items-center justify-between max-w-7xl mx-auto mb-6">
            <h1 class="text-2xl text-white font-bold flex items-center gap-2">
                <i data-lucide="user" class="w-6 h-6"></i>
                User Profile: {{ $user->username }}
            </h1>

            <a href="{{ route('admin.users.index') }}"
                class="text-sm bg-primary text-primary-foreground py-1 px-3 rounded-lg hover:bg-primary/80 transition">
                ← Back to Users
            </a>
        </div>

        <!-- Profile Info -->
        <div class="max-w-7xl mx-auto bg-card text-card-foreground shadow rounded-lg p-6 space-y-6">
            <!-- Basic Info -->
            <div>
                <h2 class="text-lg font-semibold mb-3 flex items-center gap-2">
                    <i data-lucide="id-card" class="w-5 h-5"></i> Profile Information
                </h2>

                <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                    <div><strong>Email:</strong> {{ $user->email }}</div>
                    <div><strong>Phone:</strong> {{ $user->phone }}</div>
                    <div><strong>Country:</strong> {{ $user->country }}</div>
                    <div><strong>Status:</strong>
                        <span
                            class="px-2 py-1 rounded-full text-xs {{ $user->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                            {{ ucfirst($user->status) }}
                        </span>
                    </div>
                    <div><strong>Referral Link:</strong>
                        <a href="{{ $user->referralLink }}" class="text-blue-600 underline">
                            {{ $user->referralLink }}
                        </a>
                    </div>
                </div>
            </div>

            <!-- Wallet Info -->
            @if ($user->wallet)
                <div>
                    <h2 class="text-lg font-semibold mb-3 flex items-center gap-2">
                        <i data-lucide="wallet" class="w-5 h-5"></i> Wallet Information
                    </h2>

                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4 text-sm">
                        <div><strong>Balance:</strong> KES {{ number_format($user->wallet->balance, 2) }}</div>
                        <div><strong>Deposits:</strong> KES {{ number_format($user->wallet->deposits, 2) }}</div>
                        <div><strong>Cashouts:</strong> KES {{ number_format($user->wallet->cashouts, 2) }}</div>
                        <div><strong>Referral Earnings:</strong> KES
                            {{ number_format($user->wallet->referal_earnings, 2) }}</div>
                        <div><strong>Investments:</strong> KES {{ number_format($user->wallet->investments, 2) }}</div>
                        <div><strong>Wealth Fund:</strong> KES {{ number_format($user->wallet->wealthfund, 2) }}</div>
                    </div>

                    <div class="mt-4">
                        <button @click="showAddModal = true"
                            class="bg-accent text-accent-foreground px-4 py-2 rounded-lg hover:bg-accent/90 transition flex items-center gap-2">
                            <i data-lucide="plus-circle" class="w-5 h-5"></i> Add Balance
                        </button>
                    </div>
                </div>
            @endif

            <!-- Downlines -->
            @if ($user->downlines->isNotEmpty())
                <div>
                    <h2 class="text-lg font-semibold mb-3 flex items-center gap-2">
                        <i data-lucide="users" class="w-5 h-5"></i>
                        Downlines ({{ $user->downlines->count() }})
                    </h2>
                    <ul class="text-sm list-disc pl-5 space-y-1">
                        @foreach ($user->downlines as $downline)
                            <li>{{ $downline->username }} —
                                <span class="text-gray-500">{{ ucfirst($downline->status) }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Add Balance Modal -->
        <div x-show="showAddModal" x-transition x-cloak
            class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
            <div @click.away="showAddModal = false"
                class="bg-card text-card-foreground rounded-lg shadow-xl w-full max-w-md p-6 relative">
                <h2 class="text-lg font-semibold mb-4 flex items-center gap-2">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                    Add Balance for {{ $user->username }}
                </h2>

                <form method="POST" action="{{ route('admin.wallet.addBalance', $user->id) }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="amount" class="block text-sm font-medium text-foreground">Amount (KES)</label>
                        <input type="number" name="amount" id="amount" required min="1"
                            class="mt-1 block w-full rounded-md border border-border bg-background px-3 py-2 focus:ring-2 focus:ring-primary focus:outline-none">
                    </div>

                    <div class="flex justify-end gap-3">
                        <button type="button" @click="showAddModal = false"
                            class="px-4 py-2 rounded-md bg-muted text-muted-foreground hover:bg-muted/70 transition">
                            Cancel
                        </button>
                        <button type="submit"
                            class="px-4 py-2 rounded-md bg-primary text-primary-foreground hover:bg-primary/80 transition">
                            Add Balance
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-admin-layout>
