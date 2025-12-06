@props([
    'variant' => 'info',
    'hover' => false,
    'class' => ''
])

@php
    $baseStyles = 'rounded-3xl p-8 bg-white transition-all duration-200 ease-out';

    $variantStyles = [
        'info' => 'shadow-md',
        'form' => 'shadow-lg',
        'metric' => 'shadow-md border border-gray-100',
        'interactive' => 'shadow-md hover:shadow-xl cursor-pointer'
    ];

    $hoverStyles = $hover ? 'hover:shadow-xl hover:-translate-y-0.5' : '';

    $classes = $baseStyles . ' ' . ($variantStyles[$variant] ?? $variantStyles['info']) . ' ' . $hoverStyles . ' ' . $class;
@endphp

<div {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</div>

