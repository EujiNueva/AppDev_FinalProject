@props([
    'trigger' => '',
    'class' => ''
])

@php
    $dropdownId = 'dropdown-' . uniqid();
@endphp

<div class="relative {{ $class }}" x-data="{ open: false }" @click.away="open = false">
    <button
        @click="open = !open"
        class="flex items-center gap-2 px-4 py-2 rounded-2xl hover:bg-green-50 transition-colors duration-180"
    >
        {{ $trigger }}
        <svg class="w-4 h-4 transition-transform duration-180" :class="{'rotate-180': open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
        </svg>
    </button>

    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95"
        x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-lg border border-gray-100 z-50"
    >
        {{ $slot }}
    </div>
</div>

