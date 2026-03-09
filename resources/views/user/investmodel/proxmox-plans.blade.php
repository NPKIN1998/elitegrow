<x-app-layout>
    <section class="w-full px-4 mb-20 py-6 text-foreground font-sans">
        <!-- Header -->
        <div class="max-w-6xl mx-auto text-center mb-4">
            <h1 class="text-4xl font-extrabold tracking-tight mb-1 text-primary leading-tight">
                Proxmox Plans
            </h1>
            <p class="text-white text-lg max-w-2xl mx-auto">
                Select a plan that suits your goals and enjoy stable, daily earnings with guaranteed returns.
            </p>
        </div>

        <!-- Plans Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 max-w-7xl mx-auto">
            @foreach ($packages as $package)
                <article
                    class="relative flex flex-col justify-between overflow-hidden rounded-xl border border-border
                           bg-linear-to-bl from-card to-secondary/50 shadow-sm hover:shadow-lg transition-all duration-500 hover:-translate-y-2
                           hover:border-primary/50 group">

                    <!-- Accent Line -->
                    <div class="absolute top-0 left-0 w-full h-1 bg-linear-to-r from-primary/80 to-accent/70"></div>

                    <!-- Content -->
                    <div class="p-8 flex flex-col items-center text-center gap-4">
                        <h2
                            class="text-2xl font-bold text-primary group-hover:text-primary transition-colors duration-300">
                            {{ $package['promox_package_name'] }}
                        </h2>

                        <!-- Capital -->
                        <div class="mt-2">
                            <span class="block text-xs uppercase tracking-wide text-foreground mb-1">Capital</span>
                            <span class="text-2xl font-semibold text-foreground">
                                <x-currency-display :amount="(float) $package['promox_package_capital']" />
                            </span>
                        </div>

                        <!-- Earnings Grid -->
                        <div class="grid grid-cols-2 gap-4 mt-2 w-full">
                            <div
                                class="p-4 rounded-lg bg-muted/20 border border-border/40 hover:bg-muted/30 transition-colors duration-300">
                                <p class="text-xs uppercase text-foreground mb-1">Daily Income</p>
                                <p class="text-lg font-semibold text-foreground">
                                    <x-currency-display :amount="(float) $package['promox_daily_income']" />
                                </p>
                            </div>

                            <div
                                class="p-4 rounded-lg bg-accent border border-border/40 hover:bg-accent/30 transition-colors duration-300">
                                <p class="text-xs uppercase text-white mb-1">Total Returns</p>
                                <p class="text-lg font-semibold text-foreground/80">
                                    <x-currency-display :amount="(float) $package['promox_total_returns']" />
                                </p>
                            </div>
                        </div>

                        <!-- Duration -->
                        <div class="mt-2 text-sm text-foreground">
                            Duration:
                            <span class="font-medium text-foreground">{{ $package['days'] }} days</span>
                        </div>

                    </div>

                    <!-- Purchase Button -->
                    <form method="POST" action="{{ route('proxmox.purchase') }}" class="w-full px-8 pb-8">
                        @csrf
                        <input type="hidden" name="package_id" value="{{ $package['id'] }}" />
                        <button type="submit"
                            class="w-full py-3 rounded-lg font-semibold tracking-wide
                                   bg-primary text-primary-foreground
                                   hover:scale-[1.02] hover:shadow-[0_4px_16px_var(--color-primary)/30]
                                   focus:ring-4 focus:ring-ring transition-all duration-300">
                            Purchase
                        </button>
                    </form>
                </article>
            @endforeach
        </div>
    </section>
</x-app-layout>
