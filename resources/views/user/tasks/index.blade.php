<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-background via-background to-primary/5 px-4 py-6 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto space-y-8">

            {{-- Page Header --}}
            <div class="text-center sm:text-left">
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-primary">Task Center</h1>
                <p class="text-muted-foreground mt-2 text-base sm:text-lg">
                    Manage your <span class="font-semibold text-primary">Proxmox Plans</span> and complete daily tasks.
                </p>
            </div>

            {{-- Investments Grid --}}
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($investments as $investment)
                    <div x-data="{
                                rating: 0,
                                hoverRating: 0,
                                submitting: false,
                                // Convert PHP date to JS timestamp (milliseconds)
                                nextPayment: {{ $investment->next_payment ? 'new Date(\'' . $investment->next_payment->toIso8601String() . '\').getTime()' : 'null' }},
                                now: new Date().getTime(),
                                get countdown() {
                                    if (!this.nextPayment) return null;
                                    const diff = this.nextPayment - this.now;
                                    if (diff <= 0) return 'Available now';
                                    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                                    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                                    const seconds = Math.floor((diff % (1000 * 60)) / 1000);
                                    return `${days}d ${hours}h ${minutes}m ${seconds}s`;
                                },
                                init() {
                                    if (this.nextPayment) {
                                        setInterval(() => { this.now = new Date().getTime(); }, 1000);
                                    }
                                }
                             }" x-init="init()"
                        class="group relative bg-card/80 backdrop-blur border border-border rounded-2xl shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-1 overflow-hidden">

                        {{-- Top accent gradient --}}
                        <div
                            class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-primary via-accent to-secondary opacity-70 group-hover:opacity-100 transition">
                        </div>

                        <div class="p-5 sm:p-6 flex flex-col h-full">
                            {{-- Header: Name & Status --}}
                            <div class="flex items-start justify-between mb-4">
                                <h2 class="text-lg font-bold text-foreground truncate pr-2">
                                    {{ $investment->name ?? 'Proxmox ' . $investment->id }}
                                </h2>
                                <span
                                    class="px-3 py-1 text-xs font-semibold rounded-full shrink-0
                                        {{ $investment->status === 'active' ? 'bg-green-400/10 text-green-400' : 'bg-yellow-400/10 text-yellow-400' }}">
                                    {{ ucfirst($investment->status) }}
                                </span>
                            </div>

                            {{-- Details --}}
                            <div class="space-y-2 mb-5 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-muted-foreground">Amount</span>
                                    <span class="font-medium text-foreground">
                                        <x-currency-display :amount="(float) ($investment->amount ?? 0)" />
                                    </span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-muted-foreground">Start Date</span>
                                    <span class="text-foreground">{{ $investment->created_at->format('M d, Y') }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-muted-foreground">Earnings</span>
                                    <span class="font-medium text-primary">
                                        <x-currency-display :amount="(float) ($investment->earnings ?? 0)" />
                                    </span>
                                </div>
                            </div>

                            {{-- Next Payment Countdown --}}
                            <div class="mb-5" x-show="nextPayment">
                                <p class="text-xs font-medium text-muted-foreground mb-1">Next Payment</p>
                                <div class="flex items-center gap-2 text-sm">
                                    <i data-lucide="clock" class="w-4 h-4 text-primary shrink-0"></i>
                                    <span class="font-semibold text-foreground" x-text="countdown"></span>
                                </div>
                            </div>

                            {{-- Star Rating (if required) --}}
                            <div class="mb-5">
                                <p class="text-xs font-medium text-muted-foreground mb-2">Your Rating</p>
                                <div class="flex items-center gap-1">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <button type="button" @click="rating = {{ $i }}" @mouseenter="hoverRating = {{ $i }}"
                                            @mouseleave="hoverRating = 0" class="text-2xl transition-colors duration-150"
                                            :class="(hoverRating || rating) >= {{ $i }} ? 'text-yellow-400' : 'text-muted'">
                                            ★
                                        </button>
                                    @endfor
                                    <span class="ml-2 text-xs text-muted-foreground"
                                        x-text="rating ? rating + '/5' : 'Tap to rate'"></span>
                                </div>
                            </div>

                            {{-- Submit --}}
                            <form method="POST" action="{{ route('task.store') }}" @submit="submitting = true"
                                class="mt-auto">
                                @csrf
                                <input type="hidden" name="investment_id" value="{{ $investment->id }}">
                                <input type="hidden" name="rating" x-model="rating">

                                <button type="submit" :disabled="submitting || rating === 0"
                                    class="w-full py-3 rounded-xl font-semibold bg-primary text-primary-foreground
                                                   hover:bg-primary/90 hover:shadow-[0_0_20px_var(--color-primary)/30]
                                                   active:scale-[0.98] transition-all duration-300 disabled:opacity-60 disabled:cursor-not-allowed"
                                    x-text="submitting ? 'Claiming…' : 'Claim Now'">
                                    Claim Now
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full flex flex-col items-center justify-center py-20 text-center">
                        <div class="w-20 h-20 rounded-full bg-muted/40 flex items-center justify-center mb-5">
                            <i data-lucide="inbox" class="w-10 h-10 text-muted-foreground"></i>
                        </div>
                        <p class="text-muted-foreground text-lg">No active investments yet.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-app-layout>