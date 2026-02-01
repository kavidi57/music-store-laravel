<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Music Store') }}</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-900 text-gray-100">
    <div class="relative min-h-screen flex flex-col items-center justify-center selection:bg-red-500 selection:text-white">
        
        <!-- Navigation -->
        @if (Route::has('login'))
            <div class="fixed top-0 right-0 p-6 z-10 w-full flex justify-between items-center bg-gray-900/80 backdrop-blur-sm border-b border-gray-800">
                <div class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-blue-400 to-purple-600 ml-4">
                    Music Store
                </div>
                <div class="flex space-x-4">
                    @auth
                        <a href="{{ url('/customer/home') }}" class="font-semibold text-gray-400 hover:text-white transition duration-300">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="font-semibold text-gray-400 hover:text-white transition duration-300 ml-4">
                                Log Out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="font-semibold text-gray-400 hover:text-white transition duration-300">Log in</a>

                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="font-semibold text-white bg-blue-600 hover:bg-blue-500 px-4 py-2 rounded-md transition duration-300 shadow-lg shadow-blue-500/30">Register</a>
                        @endif
                    @endauth
                </div>
            </div>
        @endif

        <!-- Hero Section -->
        <div class="max-w-7xl mx-auto px-6 lg:px-8 flex flex-col items-center text-center mt-20">
            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight text-white mb-6">
                Discover Your <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-purple-600">Perfect Sound</span>
            </h1>
            <p class="mt-4 text-xl text-gray-400 max-w-2xl mb-10">
                Explore a vast collection of albums from top artists. From classic rock to modern pop, find the music that moves you.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center w-full">
                @auth
                     <a href="{{ route('customer.albums.index') }}" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-full text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 md:text-lg transition transform hover:scale-105 shadow-xl">
                        Browse Collection
                    </a>
                @else
                    <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-3 border border-transparent text-base font-medium rounded-full text-white bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 md:text-lg transition transform hover:scale-105 shadow-xl">
                        Get Started
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-3 border border-gray-600 text-base font-medium rounded-full text-gray-300 hover:text-white hover:bg-gray-800 md:text-lg transition">
                        Sign In
                    </a>
                @endauth
            </div>

            <!-- Features Grid (Visual Decoration) -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-20 w-full text-left">
                <div class="bg-gray-800/50 p-6 rounded-2xl border border-gray-700 hover:border-blue-500/50 transition duration-300">
                    <div class="w-12 h-12 bg-blue-900/30 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Massive Library</h3>
                    <p class="text-gray-400">Access thousands of albums from legendary and underground artists alike.</p>
                </div>
                <div class="bg-gray-800/50 p-6 rounded-2xl border border-gray-700 hover:border-purple-500/50 transition duration-300">
                    <div class="w-12 h-12 bg-purple-900/30 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Digital & Physical</h3>
                    <p class="text-gray-400">Purchase digital downloads or order physical vinyls and CDs directly to your door.</p>
                </div>
                <div class="bg-gray-800/50 p-6 rounded-2xl border border-gray-700 hover:border-pink-500/50 transition duration-300">
                    <div class="w-12 h-12 bg-pink-900/30 rounded-lg flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-white mb-2">Curated for You</h3>
                    <p class="text-gray-400">Enjoy personalized recommendations based on your listening taste.</p>
                </div>
            </div>
        </div>

        <div class="mt-20 text-center text-gray-500 text-sm pb-8">
            &copy; {{ date('Y') }} Music Store. All rights reserved.
        </div>
    </div>
</body>
</html>
