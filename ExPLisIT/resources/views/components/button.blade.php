@props([
    'variant' => 'primary',
    'loading' => false,
    'disabled' => false,
    'type' => 'button',
    'href' => null
])

@php
    $baseStyles = "px-6 py-3 rounded-2xl transition-all duration-200 ease-out flex items-center justify-center gap-2 relative overflow-hidden";

    $variantStyles = [
        'primary' => 'bg-green-500 text-white hover:bg-green-600 hover:scale-[1.03] hover:shadow-lg active:scale-[0.98] active:shadow-inner disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 shadow-md',
        'secondary' => 'bg-green-100 text-green-700 hover:bg-green-200 hover:scale-[1.02] hover:shadow-md active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100 shadow-sm',
        'ghost' => 'bg-transparent text-green-600 hover:bg-green-50 hover:scale-[1.02] active:scale-[0.98] disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100'
    ];

    $classes = $baseStyles . ' ' . ($variantStyles[$variant] ?? $variantStyles['primary']);

    $isDisabled = $disabled || $loading;
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($loading)
            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes, 'disabled' => $isDisabled]) }}>
        @if($loading)
            <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
        @endif
        {{ $slot }}
    </button>
@endif

