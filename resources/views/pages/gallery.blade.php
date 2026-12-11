@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16" x-data="{ open: false, imgSrc: '', caption: '' }">
    <h1 class="text-4xl font-bold text-primary mb-12 text-center">{{ __('site.nav.gallery') }}</h1>
    
    @if($items->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            @foreach($items as $item)
                <div 
                    class="group relative aspect-w-1 aspect-h-1 rounded-xl overflow-hidden cursor-pointer bg-gray-200"
                    @click="open = true; imgSrc = '{{ Storage::url($item->image_path) }}'; caption = '{{ $item->title }}'"
                >
                    <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-110">
                    <div class="absolute inset-0 bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                        <h3 class="text-white font-bold">{{ $item->title }}</h3>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Lightbox -->
        <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-95" @click.self="open = false" x-cloak style="display: none;">
            <button @click="open = false" class="absolute top-4 right-4 text-white hover:text-gray-300">
                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <div class="p-4 max-w-5xl w-full flex flex-col items-center">
                <img :src="imgSrc" class="max-h-[80vh] max-w-full object-contain mb-4 rounded shadow-2xl">
                <p x-text="caption" class="text-white text-xl font-medium"></p>
            </div>
        </div>
    @else
        <div class="text-center bg-gray-50 py-16 rounded-2xl border border-gray-200 text-gray-500">
            Gallery is empty.
        </div>
    @endif
</div>
@endsection
