<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} - Admin Login</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gradient-to-br from-slate-50 via-blue-50 to-indigo-100 min-h-screen">
        <!-- Background Pattern -->
        <div class="absolute inset-0 bg-gradient-to-br from-blue-600/5 via-indigo-600/5 to-purple-600/5"></div>
        <div class="absolute inset-0" style="background-image: radial-gradient(circle at 25% 25%, rgba(59, 130, 246, 0.1) 0%, transparent 50%), radial-gradient(circle at 75% 75%, rgba(99, 102, 241, 0.1) 0%, transparent 50%);"></div>
        
        <div class="relative min-h-screen flex items-center justify-center py-6 sm:py-12 px-4 sm:px-6 lg:px-8">
            <div class="max-w-sm sm:max-w-md w-full space-y-6 sm:space-y-8">
                <!-- Logo Section -->
                <div class="text-center">
                    <div class="mx-auto h-16 w-16 sm:h-20 sm:w-20 bg-gradient-to-br from-blue-600 to-indigo-700 rounded-xl sm:rounded-2xl shadow-xl flex items-center justify-center mb-4 sm:mb-6 transform hover:scale-105 transition-all duration-300">
                        <img src="{{ asset('icons/graduation-cap-icon.svg') }}" class="w-8 h-8 sm:w-10 sm:h-10 text-white filter invert brightness-0" alt="Graduation Cap Icon">
                    </div>
                    <h2 class="text-2xl sm:text-3xl font-bold bg-gradient-to-r from-slate-800 to-slate-600 bg-clip-text text-transparent">
                        Welcome Back
                    </h2>
                    <p class="mt-2 text-xs sm:text-sm text-slate-600 leading-relaxed px-2 sm:px-0">
                        Sign in to your admin account to manage the attendance system
                    </p>
                </div>

                <!-- Login Form Card -->
                <div class="bg-white/80 backdrop-blur-sm rounded-xl sm:rounded-2xl shadow-2xl border border-white/20 p-6 sm:p-8 space-y-4 sm:space-y-6">
                    {{ $slot }}
                </div>

                <!-- Footer -->
                <div class="text-center">
                    <p class="text-xs text-slate-500">
                        © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </body>
</html>