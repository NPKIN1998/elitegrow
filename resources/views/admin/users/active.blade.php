<x-admin-layout>
    <section class="w-full px-4 py-6 font-sans text-foreground">
        <!-- Header -->
        <div class="max-w-7xl mx-auto mb-8">
            <h1 class="text-3xl font-bold text-white mb-2">Active Users Overview</h1>
            <p class="text-white">Monitor user engagement and activity trends</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <!-- Active Today -->
            <div class="bg-card border border-border rounded-2xl shadow-sm p-6 flex items-center gap-4">
                <i data-lucide="activity" class="w-10 h-10 text-green-500"></i>

                <div>
                    <p class="text-sm text-muted-foreground">Active Today</p>
                    <h3 class="text-2xl font-bold">{{ $activeToday }}</h3>
                </div>
            </div>

            <!-- Active Yesterday -->
            <div class="bg-card border border-border rounded-2xl shadow-sm p-6 flex items-center gap-4">
                <i data-lucide="clock" class="w-10 h-10 text-blue-500"></i>
                <div>
                    <p class="text-sm text-muted-foreground">Active Yesterday</p>
                    <h3 class="text-2xl font-bold">{{ $activeYesterday }}</h3>
                </div>
            </div>

            <!-- Active This Week -->
            <div class="bg-card border border-border rounded-2xl shadow-sm p-6 flex items-center gap-4">
                <i data-lucide="calendar-days" class="w-10 h-10 text-yellow-500"></i>
                <div>
                    <p class="text-sm text-muted-foreground">Active This Week</p>
                    <h3 class="text-2xl font-bold">{{ $activeThisWeek }}</h3>
                </div>
            </div>

            <!-- Total Active -->
            <div class="bg-card border border-border rounded-2xl shadow-sm p-6 flex items-center gap-4">
                <i data-lucide="users" class="w-10 h-10 text-purple-500"></i>
                <div>
                    <p class="text-sm text-muted-foreground">Total Active Users</p>
                    <h3 class="text-2xl font-bold">{{ $totalActive }}</h3>
                </div>
            </div>
        </div>

        <!-- User Table -->
        <div class="bg-card border border-border rounded-2xl shadow-sm overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-muted text-muted-foreground uppercase text-xs font-semibold">
                    <tr>
                        <th class="px-6 py-3">Username</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Phone</th>
                        <th class="px-6 py-3">Country</th>
                        <th class="px-6 py-3">Referred By</th>
                        <th class="px-6 py-3">Joined</th>
                        <th class="px-6 py-3 text-right">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activeUsers as $user)
                        <tr class="border-t border-border hover:bg-muted/30 transition">
                            <td class="px-6 py-4 font-medium text-foreground">{{ $user->username }}</td>
                            <td class="px-6 py-4">{{ $user->email }}</td>
                            <td class="px-6 py-4">{{ $user->phone }}</td>
                            <td class="px-6 py-4">{{ $user->country }}</td>
                            <td class="px-6 py-4">{{ $user->referredBy }}</td>
                            <td class="px-6 py-4">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <span class="inline-flex items-center gap-1 text-green-600 font-semibold">
                                    <i data-lucide="check-circle" class="w-4 h-4"></i> Active
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-muted-foreground">
                                No active users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="px-6 py-4">
                {{ $activeUsers->links() }}
            </div>
        </div>
    </section>
</x-admin-layout>
