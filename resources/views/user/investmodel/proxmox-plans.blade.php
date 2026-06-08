<x-app-layout>
    <section class="w-full px-4 py-8 sm:py-12 lg:py-16 text-foreground font-sans relative overflow-hidden">
        {{-- Subtle background decoration --}}
        <div class="absolute inset-0 -z-10">
            <div class="absolute top-10 left-10 w-72 h-72 bg-primary/10 rounded-full blur-3xl opacity-50"></div>
            <div class="absolute bottom-10 right-10 w-96 h-96 bg-accent/10 rounded-full blur-3xl opacity-40"></div>
        </div>

        <div class="max-w-6xl mx-auto text-center mb-10">
            <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight mb-3 text-primary">
                Proxmox Plans
            </h1>
            <p class="text-muted-foreground text-base sm:text-lg max-w-2xl mx-auto">
                Select a plan that suits your goals and enjoy stable, daily earnings with guaranteed returns.
            </p>
        </div>

        {{-- Cards Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 max-w-7xl mx-auto">
            @foreach ($packages as $package)
                <div x-data="{ isHovering: false, purchasing: false }"
                    class="group relative flex flex-col bg-card/70 backdrop-blur-md border border-border rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden"
                    @mouseenter="isHovering = true" @mouseleave="isHovering = false">

                    {{-- Animated gradient border on hover --}}
                    <div class="absolute inset-0 rounded-2xl bg-linear-to-br from-primary/40 via-accent/40 to-secondary/40 opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"
                        :class="{ 'opacity-0': !isHovering, 'opacity-100': isHovering }">
                    </div>

                    {{-- Inner card content with glass effect --}}
                    <div class="relative flex flex-col h-full p-5 sm:p-6 bg-card/80 rounded-2xl m-[2px] z-10">
                        {{-- Plan Icon --}}
                        <div class="flex justify-center mb-4">
                            <span
                                class="flex items-center justify-center w-16 h-16 rounded-full bg-primary/10 text-primary ring-4 ring-primary/20 group-hover:ring-primary/50 transition-all duration-300">
                                <i data-lucide="hexagon" class="w-8 h-8"></i>
                            </span>
                        </div>

                        {{-- Plan Name --}}
                        <h2
                            class="text-xl font-bold text-foreground text-center mb-4 group-hover:text-primary transition-colors duration-300">
                            {{ $package['promox_package_name'] }}
                        </h2>

                        {{-- Capital Amount --}}
                        <div class="text-center mb-4">
                            <p class="text-xs uppercase tracking-widest text-muted-foreground mb-1">Capital</p>
                            <p class="text-3xl font-extrabold text-foreground">
                                <x-currency-display :amount="(float) $package['promox_package_capital']" />
                            </p>
                        </div>

                        {{-- Daily Income & Total Returns in a cleaner layout --}}
                        <div class="grid grid-cols-2 gap-3 mb-5">
                            <div class="bg-muted/30 rounded-xl p-3 text-center border border-border/50">
                                <p class="text-[10px] uppercase tracking-widest text-muted-foreground mb-1">Daily</p>
                                <p class="text-base font-bold text-primary">
                                    <x-currency-display :amount="(float) $package['promox_daily_income']" />
                                </p>
                            </div>
                            <div class="bg-accent/10 rounded-xl p-3 text-center border border-accent/30">
                                <p class="text-[10px] uppercase tracking-widest text-muted-foreground mb-1">Total Returns
                                </p>
                                <p class="text-base font-bold text-accent">
                                    <x-currency-display :amount="(float) $package['promox_total_returns']" />
                                </p>
                            </div>
                        </div>

                        {{-- Duration with a mini progress bar --}}
                        <div class="flex items-center justify-between text-sm mb-5">
                            <span class="text-muted-foreground">Duration</span>
                            <span class="font-semibold text-foreground">{{ $package['days'] }} days</span>
                        </div>
                        <div class="w-full h-1.5 bg-muted rounded-full overflow-hidden mb-5">
                            <div class="h-full bg-linear-to-r from-primary to-accent rounded-full"
                                style="width: {{ min(($package['days'] / 365) * 100, 100) }}%"></div>
                        </div>

                        {{-- Purchase Button --}}
                        <form method="POST" action="{{ route('proxmox.purchase') }}" class="mt-auto"
                            @submit="purchasing = true">
                            @csrf
                            <input type="hidden" name="package_id" value="{{ $package['id'] }}" />
                            <button type="submit" :disabled="purchasing" class="w-full py-3 rounded-xl font-semibold tracking-wide bg-primary text-primary-foreground
                       hover:bg-primary/90 hover:shadow-[0_0_20px_var(--color-primary)/40]
                       active:scale-[0.98] transition-all duration-300 disabled:opacity-70 disabled:cursor-wait"
                                x-text="purchasing ? 'Processing…' : 'Purchase'">
                                Purchase
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</x-app-layout>