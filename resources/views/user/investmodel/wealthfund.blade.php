<x-app-layout>
    <section class="w-full min-h-screen px-4 py-10 text-foreground font-sans mb-24">
        <!-- Header -->
        <div class="max-w-6xl mx-auto text-center mb-12">
            <h1 class="text-4xl sm:text-5xl font-extrabold tracking-tight text-primary mb-3 leading-tight">
                Wealth Fund
            </h1>
            <p class="text-muted text-lg sm:text-xl max-w-2xl mx-auto">
                Select a plan that suits your goals and enjoy stable, daily earnings with guaranteed returns.
            </p>
        </div>

        <!-- Packages Grid -->
        <div class="max-w-6xl mx-auto grid gap-8 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 px-2">
            @foreach ($packages as $index => $package)
                <article
                    class="group relative flex flex-col justify-between overflow-hidden rounded-2xl border border-border
                           bg-linear-to-br from-card/80 to-secondary/40 shadow-md hover:shadow-xl hover:-translate-y-2
                           transition-all duration-500 ease-out hover:border-primary/60 backdrop-blur-sm">

                    <!-- Card Header -->
                    <div class="p-6 space-y-3 text-center">
                        <h2
                            class="text-xl font-bold text-primary group-hover:text-primary transition-colors duration-300">
                            {{ $package['name'] }}
                        </h2>

                        <div class="space-y-1 text-sm text-foreground/80">
                            <p><span class="font-semibold text-white/90">Capital:</span> Ksh
                                {{ number_format($package['capital'], 2) }}</p>
                            <p><span class="font-semibold text-white/90">Daily Income:</span>
                                <x-currency-display :amount="(float) $package['daily_income']" />
                            </p>
                            <p><span class="font-semibold text-white/90">Total Returns:</span> Ksh
                                {{ number_format($package['total_returns'], 2) }}</p>
                            <p><span class="font-semibold text-white/90">Days:</span> {{ $package['days'] }}</p>
                            <p><span class="font-semibold text-white/90">Upline Bonus:</span> Ksh
                                {{ number_format($package['upline_bonus'], 2) }}</p>
                        </div>
                    </div>

                    <!-- Purchase Button -->
                    <div class="px-6 pb-6">
                        <form method="POST" action="{{ route('wealthfund.store') }}" class="w-full">
                            @csrf
                            <input type="hidden" name="package_id" value="{{ $package->id }}" />
                            <x-ui.button type="submit"
                                class="w-full py-3 rounded-xl text-white font-semibold tracking-wide bg-primary hover:bg-primary/90 transition-all duration-300">
                                Purchase
                            </x-ui.button>
                        </form>
                    </div>

                    <!-- Decorative Gradient Overlay -->
                    <div
                        class="absolute inset-0 opacity-0 group-hover:opacity-10 bg-primary/20 transition-opacity duration-500 rounded-2xl">
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-app-layout>
