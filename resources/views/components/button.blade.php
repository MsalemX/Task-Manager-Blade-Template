@props(['type' => 'button', 'variant' => 'primary'])

@php
    $classes =
        'inline-flex items-center px-4 py-2 rounded-md text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2';
    if ($variant === 'primary') {
        $classes .= ' bg-indigo-600 text-white hover:bg-indigo-500 focus:ring-indigo-500';
    } else {
        $classes .= ' bg-gray-100 text-gray-800 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-100';
    }
@endphp

<button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</button>
