<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Saludo | Welcome</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        <div class="relative flex justify-center items-center min-h-screen bg-emerald-100">
            
            @if (Route::has('login'))
                <div class="fixed top-0 right-0 p-6 text-right z-10">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="font-semibold text-emerald-900 hover:text-emerald-800 focus:outline focus:outline-2 focus:rounded-sm focus:outline-emerald-500">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-emerald-900 hover:text-emerald-800 focus:outline focus:outline-2 focus:rounded-sm focus:outline-emerald-500">Log in</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="ml-4 font-semibold text-emerald-900 hover:text-emerald-800 focus:outline focus:outline-2 focus:rounded-sm focus:outline-emerald-500">Register</a>
                        @endif
                    @endauth
                </div>
            @endif

            <div class="max-w-4xl mx-auto p-12 bg-white shadow-2xl rounded-3xl text-center border border-emerald-200">
                


                <div class="flex justify-center mb-8">
                    <a href="/">
                        <img src="{{ asset('images/logo.png') }}" 
                            alt="My Unique Logo" 
                            class="w-24 h-24 object-contain drop-shadow-md" />
                    </a>
                </div>



                <h1 class="text-5xl font-extrabold text-emerald-900 mb-4 tracking-tight">
                    Welcome to <span class="text-emerald-600">My System</span>
                </h1>
                
                <p class="text-lg text-emerald-900/80 mb-8 leading-relaxed max-w-lg mx-auto">
                    A unique project built with Laravel and Tailwind CSS. 
                    Manage your assignments and explore the new emerald theme.
                </p>

                <div class="flex justify-center gap-4">
                    <a href="{{ route('login') }}" class="px-8 py-3 bg-emerald-600 text-white font-bold rounded-xl shadow-lg hover:bg-emerald-800 transition duration-200 focus:ring-4 focus:ring-emerald-500/50">
                        Get Started
                    </a>
                    <a href="{{ route('register') }}" class="px-8 py-3 bg-white text-emerald-600 font-bold rounded-xl shadow-md border border-emerald-100 hover:bg-emerald-50 transition duration-200">
                        Register Now
                    </a>
                </div>

                <div class="mt-12 text-emerald-800/50 text-xs">
                    Laravel v{{ Illuminate\Foundation\Application::VERSION }} (PHP v{{ PHP_VERSION }})
                </div>
            </div>
        </div>
    </body>
</html>