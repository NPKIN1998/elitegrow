@props([
    'align' => 'right',
    'width' => '48',
    'contentClasses' => 'py-1 bg-linear-to-br from-card/80 to-secondary/40 text-text-primary',
])

@php
    $alignmentClasses = match ($align) {
        'left' => 'ltr:origin-top-left rtl:origin-top-right start-0',
        'top' => 'origin-top',
        default => 'ltr:origin-top-right rtl:origin-top-left end-0',
    };

    $width = match ($width) {
        '48' => 'w-48',
        default => $width,
    };
@endphp

<div class="relative" x-data="{ open: false }" @click.outside="open = false" @close.stop="open = false">
    <!-- Trigger -->
    <div @click="open = ! open"
        class="cursor-pointer select-none flex items-center gap-2 text-primary hover:text-primary-400 transition">
        {{ $trigger }}
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform duration-200"
            :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </div>

    <!-- Dropdown Menu -->
    <div x-show="open" x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="absolute z-50 mt-2 {{ $width }} rounded-lg shadow-xl ring-1 ring-secondary-700 bg-linear-to-br from-card/80 to-secondary/40 {{ $alignmentClasses }}"
        style="display: none;" @click="open = false">
        <div class="rounded-lg border border-surface-700 {{ $contentClasses }}">
            {{ $slot }}
        </div>
    </div>
</div>
