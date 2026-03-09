<x-admin-layout>
    <section class="w-full px-4 py-6 font-sans text-foreground">
        <!-- Header -->
        <div class="max-w-7xl mx-auto mb-8">
            <h1 class="text-3xl font-bold text-primary mb-2">Dormant Users Overview</h1>
            <p class="text-muted-foreground">Track users who have joined but remain inactive.</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <!-- Joined Today -->
            <div class="bg-card border border-border rounded-2xl shadow-sm p-6 flex items-center gap-4">
                <i data-lucide="sun" class="w-10 h-10 text-yellow-500"></i>
                <div>
                    <p class="text-sm text-muted-foreground">Joined Today</p>
                    <h3 class="text-2xl font-bold">{{ $joinedToday }}</h3>
                </div>
            </div>

            <!-- Joined Yesterday -->
            <div class="bg-card border border-border rounded-2xl shadow-sm p-6 flex items-center gap-4">
                <i data-lucide="clock" class="w-10 h-10 text-blue-500"></i>
                <div>
                    <p class="text-sm text-muted-foreground">Joined Yesterday</p>
                    <h3 class="text-2xl font-bold">{{ $joinedYesterday }}</h3>
                </div>
            </div>

            <!-- Joined This Week -->
            <div class="bg-card border border-border rounded-2xl shadow-sm p-6 flex items-center gap-4">
                <i data-lucide="calendar-range" class="w-10 h-10 text-green-500"></i>
                <div>
                    <p class="text-sm text-muted-foreground">Joined This Week</p>
                    <h3 class="text-2xl font-bold">{{ $joinedThisWeek }}</h3>
                </div>
            </div>

            <!-- Total Dormant -->
            <div class="bg-card border border-border rounded-2xl shadow-sm p-6 flex items-center gap-4">
                <i data-lucide="user-x" class="size-10 text-red-500"></i>
                <div>
                    <p class="text-sm text-muted-foreground">Total Dormant Users</p>
                    <h3 class="text-2xl font-bold">{{ $totalDormant }}</h3>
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
                    @forelse ($dormantUsers as $user)
                        <tr class="border-t border-border hover:bg-muted/30 transition">
                            <td class="px-6 py-4 font-medium text-foreground">{{ $user->username }}</td>
                            <td class="px-6 py-4">{{ $user->email }}</td>
                            <td class="px-6 py-4">{{ $user->phone }}</td>
                            <td class="px-6 py-4">{{ $user->country }}</td>
                            <td class="px-6 py-4">{{ $user->referredBy }}</td>
                            <td class="px-6 py-4">{{ $user->created_at->format('M d, Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <span class="inline-flex items-center gap-1 text-red-600 font-semibold">
                                    <i data-lucide="alert-triangle" class="w-4 h-4"></i> Inactive
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-4 text-center text-muted-foreground">
                                No dormant users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="px-6 py-4">
                {{ $dormantUsers->links() }}
            </div>
        </div>
    </section>
</x-admin-layout>
