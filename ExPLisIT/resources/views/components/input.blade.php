@props([
    'label' => '',
    'type' => 'text',
    'name' => '',
    'value' => '',
    'placeholder' => '',
    'error' => '',
    'success' => false,
    'required' => false
])

@php
    $inputClasses = 'w-full px-4 py-3 rounded-2xl border transition-all duration-180 ease-out focus:outline-none focus:ring-2 focus:ring-green-500/20';

    if ($error) {
        $inputClasses .= ' border-red-300 focus:border-red-500';
    } elseif ($success) {
        $inputClasses .= ' border-green-300 focus:border-green-500';
    } else {
        $inputClasses .= ' border-gray-200 focus:border-green-500';
    }
@endphp

<div class="space-y-2">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-medium text-gray-700">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <input
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $name }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        class="{{ $inputClasses }}"
        {{ $required ? 'required' : '' }}
        {{ $attributes }}
    />

    @if($error)
        <p class="text-sm text-red-600">{{ $error }}</p>
    @endif
</div>

