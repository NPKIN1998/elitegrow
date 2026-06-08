@props(['message'])

<div class="flex flex-col items-center justify-center py-16 px-4 text-center">
    <i data-lucide="users" class="w-12 h-12 text-muted-foreground opacity-40 mb-4"></i>
    <p class="text-muted-foreground text-sm max-w-xs">{{ $message }}</p>
</div>