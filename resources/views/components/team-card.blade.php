@props(['downline'])

<div
    class="group relative bg-card/80 backdrop-blur border border-border rounded-2xl p-5 shadow-sm hover:shadow-lg transition-all duration-300 hover:-translate-y-0.5 overflow-hidden">
    {{-- Status indicator strip --}}
    <div class="absolute top-0 left-0 w-1 h-full rounded-l-2xl
        {{ $downline->status === 'active' ? 'bg-green-400' : 'bg-red-400' }}"></div>

    <div class="flex items-start gap-4">
        {{-- Avatar placeholder --}}
        <div
            class="relative flex items-center justify-center w-12 h-12 rounded-full bg-primary/10 text-primary text-lg font-bold shrink-0">
            {{ strtoupper(substr($downline->username, 0, 1)) }}
            <span class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 rounded-full ring-2 ring-card
                {{ $downline->status === 'active' ? 'bg-green-400' : 'bg-red-400' }}"></span>
        </div>

        <div class="flex-1 min-w-0">
            <h3 class="text-base font-semibold text-foreground truncate">{{ $downline->username }}</h3>
            <div class="flex flex-col gap-1 mt-1 text-sm text-muted-foreground">
                <span class="flex items-center gap-1.5">
                    <i data-lucide="phone" class="w-3.5 h-3.5"></i>
                    <span class="truncate">{{ $downline->phone ?: '—' }}</span>
                </span>
                <span class="flex items-center gap-1.5">
                    <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                    <span>{{ $downline->created_at->format('M d, Y') }}</span>
                </span>
                <span class="flex items-center gap-1.5">
                    @if ($downline->status === 'active')
                        <i data-lucide="check-circle" class="w-3.5 h-3.5 text-green-400"></i>
                        <span class="text-green-400">Active</span>
                    @else
                        <i data-lucide="x-circle" class="w-3.5 h-3.5 text-red-400"></i>
                        <span class="text-red-400">Inactive</span>
                    @endif
                </span>
            </div>
        </div>
    </div>
</div>