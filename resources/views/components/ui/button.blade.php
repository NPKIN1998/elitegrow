@props(['variant' => 'primary', 'size' => 'md'])

@php
    $base = 'inline-flex items-center justify-center font-semibold rounded-lg shadow-sm
              transition-all focus-visible:outline-none focus-visible:ring-2
              focus-visible:ring-offset-2 active:scale-[0.98]';

    $sizes = [
        'sm' => 'px-3 py-1.5 text-sm',
        'md' => 'px-4 py-2 text-base',
        'lg' => 'px-6 py-3 text-lg',
    ];

    $variants = [
        'primary' => 'bg-primary text-primary-foreground hover:bg-primary/90 focus-visible:ring-primary',
        'secondary' => 'bg-secondary text-secondary-foreground hover:bg-secondary/90 focus-visible:ring-secondary',
        'destructive' =>
            'bg-destructive text-destructive-foreground hover:bg-destructive/90 focus-visible:ring-destructive',
        'outline' => 'border border-primary text-primary hover:bg-primary/10 focus-visible:ring-primary',
    ];
@endphp

<button {{ $attributes->merge(['class' => "{$base} {$sizes[$size]} {$variants[$variant]}"]) }}>
    {{ $slot }}
</button>
