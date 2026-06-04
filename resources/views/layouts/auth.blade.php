<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>{{ config('app.name', 'Laravel') }}</title>

        @if(file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
    </head>
    <body class="bg-gray-50 dark:bg-gray-900 transition-colors duration-300">
        <div class="absolute top-4 right-4 z-50">
        <button onclick="toggleDarkMode()" class="px-4 py-2 text-sm font-semibold text-gray-800 bg-gray-200 rounded-lg shadow-md dark:bg-gray-800 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-700 transition-colors">
            Toggle Dark Mode
        </button>
    </div>

    <script>
        function toggleDarkMode() {
            let htmlClasses = document.documentElement.classList;
            if(localStorage.theme === 'dark') {
                htmlClasses.remove('dark');
                localStorage.theme = 'light';
            } else {
                htmlClasses.add('dark');
                localStorage.theme = 'dark';
            }
        }
    </script>
        @yield('content')
    </body>
</html>
