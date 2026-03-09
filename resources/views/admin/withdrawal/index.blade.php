<x-admin-layout>
    <section class="p-4 sm:p-6">
        <h3 class="text-2xl font-semibold text-foreground mb-6 flex items-center gap-2">
            <i data-lucide="wallet" class="w-5 h-5"></i> All Withdrawals
        </h3>

        <div class="max-w-7xl mx-auto overflow-x-auto border border-border rounded-lg bg-card shadow-sm">
            <table class="min-w-full text-sm border-collapse">
                <thead class="bg-muted/10">
                    <tr class="text-left font-semibold text-muted-foreground">
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3 flex items-center gap-2">
                            <i data-lucide="user" class="w-4 h-4"></i> Username
                        </th>
                        <th class="px-4 py-3 flex items-center gap-2">
                            <i data-lucide="phone" class="w-4 h-4"></i> Phone
                        </th>
                        <th class="px-4 py-3 flex items-center gap-2">
                            <i data-lucide="credit-card" class="w-4 h-4"></i> Method
                        </th>
                        <th class="px-4 py-3">Amount</th>
                        <th class="px-4 py-3">Charge</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Date</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-border text-text-primary">
                    @forelse ($allWithdrawal as $withdrawal)
                        <tr class="hover:bg-muted/5 transition">
                            <td class="px-4 py-3">{{ $withdrawal->id }}</td>
                            <td class="px-4 py-3 font-medium">{{ $withdrawal->username }}</td>
                            <td class="px-4 py-3">{{ $withdrawal->phone }}</td>
                            <td class="px-4 py-3 capitalize">{{ $withdrawal->method }}</td>
                            <td class="px-4 py-3 font-semibold text-primary">{{ number_format($withdrawal->amount, 2) }}
                            </td>
                            <td class="px-4 py-3">{{ number_format($withdrawal->charge, 2) }}</td>
                            <td class="px-4 py-3">
                                <span
                                    class="px-2 py-1 rounded-full text-xs font-semibold
                                    @if ($withdrawal->status === 'pending') bg-yellow-500/20 text-yellow-600
                                    @elseif ($withdrawal->status === 'approved') bg-green-500/20 text-green-600
                                    @elseif ($withdrawal->status === 'rejected') bg-red-500/20 text-red-600 @endif">
                                    {{ ucfirst($withdrawal->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                {{ \Carbon\Carbon::parse($withdrawal->created_at)->format('d M Y, h:i A') }}</td>
                            <td class="px-4 py-3 flex gap-2">
                                @if ($withdrawal->status === 'pending')
                                    <form method="POST"
                                        action="{{ route('admin.withdrawal.approve', $withdrawal->id) }}">
                                        @csrf
                                        <button type="submit"
                                            class="px-3 py-1.5 bg-primary text-primary-foreground rounded-md text-xs font-medium hover:bg-primary/90 transition">
                                            Approve
                                        </button>
                                    </form>

                                    <form method="POST"
                                        action="{{ route('admin.withdrawal.reject', $withdrawal->id) }}">
                                        @csrf
                                        <button type="submit"
                                            class="px-3 py-1.5 bg-red-500 text-white rounded-md text-xs font-medium hover:bg-red-600 transition">
                                            Reject
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-6 text-center text-muted-foreground">No withdrawals found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-6 max-w-7xl mx-auto">
            {{ $allWithdrawal->links() }}
        </div>
    </section>

    <script>
        lucide.createIcons();
    </script>
</x-admin-layout>
