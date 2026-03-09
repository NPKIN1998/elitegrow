<x-app-layout>
    <section class="min-h-screen mb-20 px-4 py-10 sm:px-8">
        <!-- Page Header -->
        <header class="text-center mb-10">
            <h1 class="text-4xl font-extrabold text-white mb-2">Task Center</h1>
            <p class="text-accent text-base">
                Manage your <span class="font-semibold text-white">Proxmox Plan</span> & complete your <span
                    class="font-semibold text-white">tasks</span> efficiently.
            </p>
        </header>

        <!-- Investment Cards -->
        <div class="mx-auto grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($investments as $investment)
                <article
                    class="bg-card text-card-foreground rounded-2xl shadow-sm border border-border hover:shadow-lg transition duration-200 ease-in-out overflow-hidden">
                    <!-- Card Content -->
                    <div class="p-6 flex flex-col h-full justify-between">
                        <!-- Top: Title & Status -->
                        <div class="flex items-start justify-between mb-4">
                            <h2 class="text-lg font-semibold truncate">
                                {{ $investment->name ?? 'Proxmox ' . $investment->id }}
                            </h2>

                            <span
                                class="px-3 py-1 text-xs font-semibold rounded-full
                                {{ $investment->status === 'active' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($investment->status) }}
                            </span>
                        </div>

                        <!-- Investment Details -->
                        <div class="space-y-2 mb-6 text-sm text-muted-foreground">
                            <p><span class="font-semibold text-foreground">Amount:</span> KES
                                {{ number_format($investment->amount, 2) }}</p>
                            <p><span class="font-semibold text-foreground">Start Date:</span>
                                {{ $investment->created_at->format('M d, Y') }}</p>
                            <p><span class="font-semibold text-foreground">Earnings:</span> KES
                                {{ number_format($investment->earnings ?? 0, 2) }}</p>
                        </div>

                        <!-- Action -->
                        <form method="POST" action="{{ route('task.store') }}" class="mt-auto">
                            @csrf
                            <input type="hidden" name="investment_id" value="{{ $investment->id }}">
                            <input type="hidden" name="rating" x-model="ratings[{{ $investment->id }}]">

                            <button type="submit"
                                class="w-full bg-primary text-primary-foreground py-2.5 px-4 rounded-lg font-medium
                                       shadow hover:shadow-md focus:outline-none focus:ring-2 focus:ring-primary/50 transition">
                                Claim Now
                            </button>
                        </form>
                    </div>
                </article>
            @empty
                <div class="col-span-full text-center py-20">
                    <p class="text-muted-foreground text-lg">No active investments available at the moment.</p>
                </div>
            @endforelse
        </div>
    </section>
</x-app-layout>
