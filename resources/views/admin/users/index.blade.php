<x-admin-layout>
    <section class="w-full px-4 py-6 font-sans text-foreground">
        <!-- Header -->
        <div class="max-w-7xl mx-auto mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-white flex items-center gap-2">
                <i data-lucide="users" class="w-6 h-6"></i>
                User Management
            </h1>
            <p class="text-white text-sm">Overview of all registered users</p>
        </div>

        <!-- Table Container -->
        <div
            class="max-w-7xl mx-auto rounded-lg border border-border shadow-sm overflow-hidden bg-card text-card-foreground">
            <table class="min-w-full text-sm border-collapse">
                <thead class="bg-muted/10">
                    <tr class="text-left font-semibold text-muted-foreground">
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3 flex items-center gap-2"><i data-lucide="user" class="w-4 h-4"></i>
                            Username</th>
                        <th class="px-4 py-3">User Code</th>
                        <th class="px-4 py-3 flex items-center gap-2"><i data-lucide="phone" class="w-4 h-4"></i> Phone
                        </th>
                        <th class="px-4 py-3 flex items-center gap-2"><i data-lucide="mail" class="w-4 h-4"></i> Email
                        </th>
                        <th class="px-4 py-3">Country</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($allUser as $user)
                        <tr class="border-t border-border hover:bg-muted/5 transition">
                            <td class="px-4 py-3">{{ $user->id }}</td>
                            <td class="px-4 py-3 font-medium text-foreground">{{ $user->username }}</td>
                            <td class="px-4 py-3 text-muted-foreground">{{ $user->usercode }}</td>
                            <td class="px-4 py-3">{{ $user->phone }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">{{ $user->country }}</td>
                            <td class="px-4 py-3 capitalize">
                                <a href="{{ route('admin.users.show', $user->id) }}"
                                    class="inline-flex items-center gap-1 px-3 py-1.5 rounded-md text-xs font-medium
          bg-primary text-primary-foreground hover:bg-primary/90 transition">
                                    <i data-lucide="eye" class="w-4 h-4"></i> View
                                </a>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="max-w-7xl mx-auto mt-6">
            {{ $allUser->links() }}
        </div>
    </section>


</x-admin-layout>
