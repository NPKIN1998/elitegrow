<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-background via-background to-primary/5 px-4 py-6 sm:px-6 lg:px-8">
        <div class="max-w-6xl mx-auto space-y-10">

            {{-- Header --}}
            <div class="text-center sm:text-left">
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-primary">Wealth Fund</h1>
                <p class="text-muted-foreground mt-2 text-base sm:text-lg max-w-2xl">
                    Choose a plan that matches your ambitions. Earn daily, withdraw anytime – your growth, guaranteed.
                </p>
            </div>

            {{-- Packages Grid --}}
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($packages as $package)
                    <div x-data="{ isHovering: false, purchasing: false }" @mouseenter="isHovering = true"
                        @mouseleave="isHovering = false"
                        class="group relative flex flex-col bg-card/70 backdrop-blur-md border border-border rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden"
                        :class="{ 'scale-[1.02] shadow-xl': isHovering }">

                        {{-- Animated gradient border on hover --}}
                        <div
                            class="absolute inset-0 rounded-2xl bg-gradient-to-br from-primary/30 via-accent/30 to-secondary/30 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none">
                        </div>

                        {{-- Inner card content --}}
                        <div class="relative flex flex-col h-full p-5 sm:p-6 bg-card/80 rounded-2xl m-[2px] z-10">
                            {{-- Icon --}}
                            <div class="flex justify-center mb-5">
                                <span
                                    class="flex items-center justify-center w-16 h-16 rounded-full bg-primary/10 text-primary ring-4 ring-primary/20 group-hover:ring-primary/40 transition-all duration-300">
                                    <i data-lucide="gem" class="w-8 h-8"></i>
                                </span>
                            </div>

                            {{-- Plan Name --}}
                            <h2
                                class="text-xl font-bold text-foreground text-center mb-4 group-hover:text-primary transition-colors duration-300">
                                {{ $package['name'] }}
                            </h2>

                            {{-- Capital --}}
                            <div class="text-center mb-5">
                                <p class="text-xs uppercase tracking-widest text-muted-foreground mb-1">Capital</p>
                                <p class="text-3xl font-extrabold text-foreground">
                                    <x-currency-display :amount="(float) $package['capital']" />
                                </p>
                            </div>

                            {{-- Key Details --}}
                            <div class="grid grid-cols-2 gap-3 mb-5">
                                <div class="bg-muted/30 rounded-xl p-3 text-center border border-border/50">
                                    <p class="text-[10px] uppercase tracking-widest text-muted-foreground mb-1">Daily</p>
                                    <p class="text-base font-bold text-primary">
                                        <x-currency-display :amount="(float) $package['daily_income']" />
                                    </p>
                                </div>
                                <div class="bg-accent/10 rounded-xl p-3 text-center border border-accent/30">
                                    <p class="text-[10px] uppercase tracking-widest text-muted-foreground mb-1">Total Return
                                    </p>
                                    <p class="text-base font-bold text-accent">
                                        <x-currency-display :amount="(float) $package['total_returns']" />
                                    </p>
                                </div>
                            </div>

                            {{-- Duration with progress bar --}}
                            <div class="mb-5">
                                <div class="flex items-center justify-between text-sm mb-2">
                                    <span class="text-muted-foreground">Duration</span>
                                    <span class="font-semibold text-foreground">{{ $package['days'] }} days</span>
                                </div>
                                <div class="w-full h-1.5 bg-muted rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-primary to-accent rounded-full"
                                        style="width: {{ min(($package['days'] / 365) * 100, 100) }}%"></div>
                                </div>
                            </div>

                            {{-- Upline Bonus --}}
                            @if (!empty($package['upline_bonus']))
                                <div class="text-center mb-5 text-sm">
                                    <span class="text-muted-foreground">Upline Bonus: </span>
                                    <span class="font-semibold text-foreground">
                                        <x-currency-display :amount="(float) $package['upline_bonus']" />
                                    </span>
                                </div>
                            @endif

                            {{-- Purchase Button --}}
                            <form method="POST" action="{{ route('wealthfund.store') }}" class="mt-auto">
                                @csrf
                                <input type="hidden" name="package_id" value="{{ $package->id }}" />
                                <button type="submit" @click="purchasing = true" :disabled="purchasing"
                                    class="w-full py-3 rounded-xl font-semibold tracking-wide bg-primary text-primary-foreground
                                                   hover:bg-primary/90 hover:shadow-[0_0_20px_var(--color-primary)/40]
                                                   active:scale-[0.98] transition-all duration-300 disabled:opacity-70 disabled:cursor-wait" x-text="purchasing ? 'Processing…' : 'Purchase'">
                                    Purchase
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>