@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge([
    'class' => 'border border-border bg-background text-foreground rounded-xl py-3 px-4 text-sm
                focus:border-primary focus:ring-2 focus:ring-primary/30
                transition-all duration-200
                disabled:opacity-50 disabled:cursor-not-allowed'
]) }}>