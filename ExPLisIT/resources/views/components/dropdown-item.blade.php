@props([
    'href' => null,
    'onClick' => null
])

@if($href)
    <a href="{{ $href }}" class="block px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors duration-180 first:rounded-t-2xl last:rounded-b-2xl">
        {{ $slot }}
    </a>
@else
    <button {{ $onClick ? 'onclick="' . $onClick . '"' : '' }} class="w-full text-left px-4 py-3 text-gray-700 hover:bg-green-50 hover:text-green-600 transition-colors duration-180 first:rounded-t-2xl last:rounded-b-2xl">
        {{ $slot }}
    </button>
@endif

