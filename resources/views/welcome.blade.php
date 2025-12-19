<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Laravel</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        <!-- Styles -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased bg-gradient-to-br from-purple-600 via-pink-500 to-red-500 min-h-screen">
        <div class="min-h-screen flex items-center justify-center p-4">
            <div class="text-center">
                <div class="bg-white rounded-2xl shadow-2xl p-12 max-w-2xl">
                    <h1 class="text-7xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600 mb-6">
                        Laravel
                    </h1>
                    <p class="text-2xl text-gray-700 mb-8">
                        Welcome to your fresh Laravel installation!
                    </p>
                    <p class="text-gray-600 mb-8">
                        Your application is ready. Start building something amazing.
                    </p>

                    <div class="flex flex-wrap justify-center gap-4">
                        <a href="https://laravel.com/docs" target="_blank"
                           class="bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200">
                            Documentation
                        </a>
                        <a href="https://laracasts.com" target="_blank"
                           class="bg-pink-600 hover:bg-pink-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200">
                            Laracasts
                        </a>
                        <a href="https://github.com/laravel/laravel" target="_blank"
                           class="bg-gray-800 hover:bg-gray-900 text-white font-semibold py-3 px-6 rounded-lg transition duration-200">
                            GitHub
                        </a>
                    </div>

                    <div class="mt-8 text-sm text-gray-500">
                        Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
