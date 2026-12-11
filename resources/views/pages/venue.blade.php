@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-4xl font-bold text-primary mb-12 text-center">Event Venues</h1>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
        <!-- Industry Summit Venue -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
            <div class="h-64 w-full relative">
                <iframe
                    class="w-full h-full border-0"
                    src="https://www.google.com/maps?q=Hotel%20Golden%20Boutique%20Kemayoran%20Jakarta%20Pusat&z=15&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
            </div>
            <div class="p-8">
                <div class="flex items-center mb-4">
                    <span class="bg-primary/10 text-primary px-3 py-1 rounded-full text-sm font-bold uppercase tracking-wider mr-3">Industry Summit</span>
                    <h2 class="text-2xl font-bold text-gray-900">Hotel Golden Boutique</h2>
                </div>
                <p class="text-gray-600 mb-6 flex items-start">
                    <svg class="h-6 w-6 text-gray-400 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Jl. Angkasa No.1, Kemayoran, Jakarta Pusat
                </p>
                <div class="flex space-x-4">
                    <a href="https://www.google.com/maps/search/?api=1&query=Hotel+Golden+Boutique+Kemayoran+Jakarta+Pusat" target="_blank" class="text-primary hover:text-accent font-medium">Get Directions &rarr;</a>
                </div>
            </div>
        </div>

        <!-- Expo Venue -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
            <div class="h-64 w-full relative">
                <iframe
                    class="w-full h-full border-0"
                    src="https://www.google.com/maps?q=Blok%20M%20Hub%20Jakarta%20Selatan&z=15&output=embed"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
            </div>
            <div class="p-8">
                <div class="flex items-center mb-4">
                    <span class="bg-accent/20 text-primary px-3 py-1 rounded-full text-sm font-bold uppercase tracking-wider mr-3">Expo</span>
                    <h2 class="text-2xl font-bold text-gray-900">Blok M Hub</h2>
                </div>
                <p class="text-gray-600 mb-6 flex items-start">
                    <svg class="h-6 w-6 text-gray-400 mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    Kawasan Blok M, Jakarta Selatan
                </p>
                <div class="flex space-x-4">
                    <a href="https://www.google.com/maps/search/?api=1&query=Blok+M+Hub+Jakarta+Selatan" target="_blank" class="text-primary hover:text-accent font-medium">Get Directions &rarr;</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
