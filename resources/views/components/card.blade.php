<div {{ $attributes->merge(['class' => 'bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-md rounded-xl p-6 ring-1 ring-black ring-opacity-5 overflow-hidden']) }}
    role="region" aria-live="polite">
    {{ $slot }}
</div>
