@props([
    'type' => 'info', // info | success | warning | danger
    'title' => 'Alert Message Headline',
    'message' => 'This is the subtext for your alert message.',
    'dismissible' => true,
])

@php
    $variants = [
        'info' => [
            'icon' => 'info',
            'classes' => 'border-blue-300 bg-blue-50 text-blue-900',
        ],
        'success' => [
            'icon' => 'check-circle',
            'classes' => 'border-green-300 bg-green-50 text-green-900',
        ],
        'warning' => [
            'icon' => 'alert-triangle',
            'classes' => 'border-yellow-300 bg-yellow-50 text-yellow-900',
        ],
        'danger' => [
            'icon' => 'x-circle',
            'classes' => 'border-red-300 bg-red-50 text-red-900',
        ],
    ];
    $variant = $variants[$type] ?? $variants['info'];
@endphp

<div x-data="{ show: true }" x-show="show" x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2"
    class="relative w-full rounded-lg border p-4 text-sm shadow-sm
    [&>i]:absolute [&>i]:left-4 [&>i]:top-4 [&>i]:text-foreground
    [&>i+div]:translate-y-[-3px] [&:has(i)]:pl-11
    {{ $variant['classes'] }}">
    {{-- Lucide Icon --}}
    <i data-lucide="{{ $variant['icon'] }}" class="w-4 h-4"></i>

    <div>
        <h5 class="mb-1 font-medium leading-none tracking-tight">{{ $title }}</h5>
        <div class="opacity-70">{{ $message }}</div>
    </div>

    {{-- Dismiss Button --}}
    @if ($dismissible)
        <button @click="show = false" type="button"
            class="absolute right-3 top-3 text-gray-500 hover:text-gray-700 transition">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>
    @endif
</div>
