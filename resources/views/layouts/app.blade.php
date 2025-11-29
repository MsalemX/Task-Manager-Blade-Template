<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title') - {{ config('app.name', 'Laravel') }}</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet" />
</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 min-h-screen flex flex-col">
    <nav class="bg-white dark:bg-gray-800 border-b shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <a href="{{ url('/') }}" class="flex items-center space-x-2">
                        <span
                            class="inline-block bg-indigo-600 text-white rounded-full px-3 py-1 font-bold">{{ strtoupper(substr(config('app.name', 'Laravel'), 0, 1)) }}</span>
                        <span class="font-semibold text-lg text-indigo-600">{{ config('app.name', 'Laravel') }}</span>
                    </a>
                    <form method="GET" action="{{ route('dashboard') }}" class="hidden md:block">
                        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search..."
                            class="ml-4 w-64 border border-gray-200 dark:border-gray-700 rounded px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 bg-white dark:bg-gray-700 text-sm" />
                    </form>
                </div>

                <div class="flex items-center space-x-4">
                    {{-- Theme toggle button --}}
                    <button id="theme-toggle" type="button"
                        class="hidden md:inline-flex items-center px-3 py-1 rounded bg-gray-100 dark:bg-gray-800 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-700 focus:outline-none">
                        <span id="theme-toggle-label">Dark</span>
                    </button>

                    @auth
                        <a href="{{ route('dashboard') }}"
                            class="text-gray-700 dark:text-gray-100 hover:text-indigo-600">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                class="ml-4 inline-flex items-center px-3 py-1 rounded bg-indigo-600 text-white text-sm hover:bg-indigo-500">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                            class="text-gray-700 dark:text-gray-100 hover:text-indigo-600">Login</a>
                        <a href="{{ route('register') }}"
                            class="ml-3 inline-flex items-center px-3 py-1 rounded bg-indigo-600 text-white text-sm hover:bg-indigo-500">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>
    <main class="flex-grow container mx-auto px-4 py-6">
        @yield('content')
    </main>
    <footer class="bg-white shadow py-4 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
    </footer>

    <script>
        // Initialize theme from localStorage
        (function() {
            const root = document.documentElement;
            const toggle = document.getElementById('theme-toggle');
            const label = document.getElementById('theme-toggle-label');
            const stored = localStorage.getItem('theme');
            const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            let dark = stored ? (stored === 'dark') : prefersDark;
            if (dark) root.classList.add('dark');

            function updateLabel() {
                if (root.classList.contains('dark')) {
                    label.textContent = 'Light';
                } else {
                    label.textContent = 'Dark';
                }
            }
            updateLabel();
            if (toggle) {
                toggle.addEventListener('click', function() {
                    root.classList.toggle('dark');
                    const isDark = root.classList.contains('dark');
                    localStorage.setItem('theme', isDark ? 'dark' : 'light');
                    updateLabel();
                });
            }
        })();
    </script>
</body>

</html>
