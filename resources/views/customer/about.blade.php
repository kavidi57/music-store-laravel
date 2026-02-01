@extends('layouts.customer')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-gray-800 rounded-lg shadow-xl overflow-hidden border border-gray-700 mb-8">
        <div class="relative h-64">
            <img src="https://images.unsplash.com/photo-1514320291840-2e0a9bf2a9ae?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80" alt="About Us" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gray-900 opacity-60 flex items-center justify-center">
                <h1 class="text-4xl font-extrabold text-white tracking-widest uppercase">About Us</h1>
            </div>
        </div>
        
        <div class="p-8">
            <div class="mb-10">
                <h2 class="text-2xl font-bold text-blue-500 mb-4">Our Story</h2>
                <p class="text-gray-300 leading-relaxed mb-4">
                    Founded in 2026, Music Store started as a small project driven by a passion for high-quality audio and a love for vinyl records. What began as a humble collection has grown into a premier online destination for music lovers worldwide.
                </p>
                <p class="text-gray-300 leading-relaxed">
                    We believe that music is more than just sound; it's an experience. That's why we curate our collection with care, ensuring that every album we sell meets our high standards for quality and artistry. Whether you're a fan of classic rock, modern jazz, or indie pop, you'll find something to love at Music Store.
                </p>
            </div>

            <div class="grid md:grid-cols-2 gap-8">
                <div>
                    <h2 class="text-2xl font-bold text-blue-500 mb-4">Contact Us</h2>
                    <ul class="space-y-4 text-gray-300">
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-blue-400 mr-3 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            <span>
                                123 Music Lane,<br>
                                Melody City, MC 10101
                            </span>
                        </li>
                        <li class="flex items-center">
                            <svg class="h-6 w-6 text-blue-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            <span>support@musicstore.com</span>
                        </li>
                        <li class="flex items-center">
                             <svg class="h-6 w-6 text-blue-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            <span>+1 (555) 123-4567</span>
                        </li>
                    </ul>
                </div>
                <div>
                     <h2 class="text-2xl font-bold text-blue-500 mb-4">Our Values</h2>
                     <ul class="space-y-3 text-gray-300">
                        <li class="flex items-center">
                            <svg class="h-5 w-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Quality First
                        </li>
                        <li class="flex items-center">
                            <svg class="h-5 w-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Customer Satisfaction
                        </li>
                        <li class="flex items-center">
                            <svg class="h-5 w-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Supporting Artists
                        </li>
                        <li class="flex items-center">
                            <svg class="h-5 w-5 text-green-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            Music for Everyone
                        </li>
                     </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
