@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-foreground transition-colors duration-200']) }}>
    {{ $value ?? $slot }}
</label>