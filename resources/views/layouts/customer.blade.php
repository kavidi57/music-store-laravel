<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Music Store</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-900 text-gray-100 font-sans antialiased flex flex-col min-h-screen">
    <nav class="bg-gray-800 border-b border-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="{{ route('customer.dashboard') }}" class="text-xl font-bold text-blue-500">Music Store</a>
                    <!-- Desktop Menu -->
                    <div class="hidden md:block">
                        <div class="ml-10 flex items-baseline space-x-4">
                            <form action="{{ route('customer.albums.index') }}" method="GET" class="relative">
                                <input type="text" name="search" placeholder="Search albums..." value="{{ request('search') }}" class="bg-gray-700 text-gray-300 border-none rounded-full py-1 px-4 text-sm focus:ring-2 focus:ring-blue-500 focus:bg-gray-800 w-64 transition duration-300">
                                <button type="submit" class="absolute right-0 top-0 mt-1 mr-2 text-gray-400 hover:text-white">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                </button>
                            </form>
                            <a href="{{ route('customer.dashboard') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('customer.dashboard') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">Home</a>
                            <a href="{{ route('customer.albums.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('customer.albums.*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">Albums</a>
                            <a href="{{ route('customer.artists.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('customer.artists.*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">Artists</a>
                            
                            <!-- Genre Dropdown -->
                            <div class="relative group inline-block text-left">
                                <button class="px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white inline-flex items-center">
                                    Genres
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                </button>
                                <div class="absolute left-0 mt-2 w-56 rounded-md shadow-lg bg-gray-800 ring-1 ring-black ring-opacity-5 focus:outline-none hidden group-hover:block z-50">
                                    <div class="py-1">
                                        <a href="{{ route('customer.genres.index') }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700">All Genres</a>
                                        @php
                                            $navGenres = \App\Models\Genre::orderBy('name')->take(8)->get();
                                        @endphp
                                        @foreach($navGenres as $g)
                                            <a href="{{ route('customer.genres.show', $g->id) }}" class="block px-4 py-2 text-sm text-gray-300 hover:bg-gray-700">{{ $g->name }}</a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            <a href="{{ route('customer.orders.index') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('customer.orders.*') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">My Orders</a>
                            <a href="{{ route('customer.about') }}" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('customer.about') ? 'bg-gray-900 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}">About Us</a>
                        </div>
                    </div>
                </div>

                <!-- Right Side (Cart & User) -->
                <div class="hidden md:flex items-center">
                    <a href="{{ route('customer.cart.index') }}" class="text-gray-500 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium relative mr-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        @auth
                            @if(auth()->user()->cart && auth()->user()->cart->items->count() > 0)
                                <span class="absolute top-0 right-0 inline-flex items-center justify-center px-2 py-1 text-xs font-bold leading-none text-red-100 transform translate-x-1/2 -translate-y-1/2 bg-red-600 rounded-full">{{ auth()->user()->cart->items->sum('quantity') }}</span>
                            @endif
                        @endauth
                    </a>
                    
                    <div class="flex items-center ml-3">
                        @auth
                            <span class="text-gray-300 mr-4 text-sm">{{ Auth::user()->name }}</span>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="text-gray-300 hover:text-white text-sm font-medium border border-gray-600 px-3 py-1 rounded hover:bg-gray-700">Logout</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="text-gray-300 hover:text-white text-sm font-medium mr-4">Login</a>
                            <a href="{{ route('register') }}" class="bg-blue-600 hover:bg-blue-500 text-white text-sm font-medium px-3 py-1 rounded">Register</a>
                        @endauth
                    </div>
                </div>

                <!-- Mobile Menu Button -->
                <div class="-mr-2 flex md:hidden">
                    <button type="button" id="mobile-menu-btn" class="bg-gray-800 p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-700 focus:outline-none">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div class="md:hidden hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <form action="{{ route('customer.albums.index') }}" method="GET" class="px-3 pb-2 pt-2">
                    <input type="text" name="search" placeholder="Search..." value="{{ request('search') }}" class="w-full bg-gray-700 text-gray-300 border-none rounded-md py-2 px-3 text-sm focus:ring-2 focus:ring-blue-500">
                </form>
                <a href="{{ route('customer.dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">Home</a>
                <a href="{{ route('customer.albums.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">Albums</a>
                <a href="{{ route('customer.artists.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">Artists</a>
                <a href="{{ route('customer.genres.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">Genres</a>
                <a href="{{ route('customer.orders.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">My Orders</a>
                <a href="{{ route('customer.about') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">About Us</a>
                <a href="{{ route('customer.cart.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-gray-300 hover:bg-gray-700 hover:text-white">Cart</a>
            </div>
            <div class="pt-4 pb-4 border-t border-gray-700">
                <div class="flex items-center px-5">
                    @auth
                        <div class="ml-3">
                            <div class="text-base font-medium leading-none text-white">{{ Auth::user()->name }}</div>
                            <div class="text-sm font-medium leading-none text-gray-400">{{ Auth::user()->email }}</div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST" class="ml-auto">
                            @csrf
                            <button type="submit" class="text-gray-300 hover:text-white text-sm font-medium">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block text-base font-medium text-gray-300 hover:text-white mr-4">Login</a>
                        <a href="{{ route('register') }}" class="block text-base font-medium text-blue-400 hover:text-blue-300">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-7xl w-full mx-auto py-6 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="bg-green-800 border border-green-600 text-green-100 px-4 py-3 rounded mb-4 shadow-md">
                {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="bg-red-800 border border-red-600 text-red-100 px-4 py-3 rounded mb-4 shadow-md">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-gray-800 border-t border-gray-700 mt-auto">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
            <div class="md:flex md:justify-between">
                <div class="mb-6 md:mb-0">
                    <h3 class="text-xl font-bold text-blue-500 mb-2">Music Store</h3>
                    <p class="text-gray-400 text-sm">Your one-stop shop for the best music albums.</p>
                </div>
                <div class="grid grid-cols-2 gap-8 sm:gap-6 sm:grid-cols-3">
                    <div>
                        <h2 class="mb-6 text-sm font-semibold text-gray-300 uppercase tracking-wider">Quick Links</h2>
                        <ul class="text-gray-400 space-y-2">
                            <li><a href="{{ route('customer.albums.index') }}" class="hover:text-white">Albums</a></li>
                            <li><a href="{{ route('customer.artists.index') }}" class="hover:text-white">Artists</a></li>
                            <li><a href="{{ route('customer.about') }}" class="hover:text-white">About Us</a></li>
                        </ul>
                    </div>
                    <div>
                        <h2 class="mb-6 text-sm font-semibold text-gray-300 uppercase tracking-wider">Contact</h2>
                        <ul class="text-gray-400 space-y-2">
                            <li class="text-sm">123 Music Lane</li>
                            <li class="text-sm">Melody City, 10101</li>
                            <li class="text-sm">support@musicstore.com</li>
                        </ul>
                    </div>
                </div>
            </div>
            <hr class="my-6 border-gray-700" />
            <div class="flex flex-col md:flex-row justify-between items-center text-sm text-gray-500">
                <p>&copy; 2026 Music Store. All rights reserved.</p>
                <div class="flex space-x-6 mt-4 md:mt-0">
                    <a href="#" class="hover:text-white">Privacy Policy</a>
                    <a href="#" class="hover:text-white">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const menu = document.getElementById('mobile-menu');

        btn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
