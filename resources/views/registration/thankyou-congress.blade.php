@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-24 text-center">
    <div class="bg-white rounded-2xl shadow-xl p-12 border border-gray-100">
        <div class="w-20 h-20 bg-green-100 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-4">Registration Successful!</h1>
        <p class="text-lg text-gray-600 mb-8">Thank you for registering for the Fashion &amp; F&amp;B Industry Summit. We have sent a confirmation email with your registration details.</p>
        
        @if(isset($code) && $code)
        <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center mb-6">
            <p class="text-gray-500 text-sm mb-1">{{ __('site.messages.registration_code') }}</p>
            <p class="text-3xl font-bold text-primary tracking-widest">{{ $code }}</p>
            <p class="text-xs text-gray-400 mt-2">Please keep this code for your records.</p>
        </div>
        @endif

        <a href="{{ route('home') }}" class="inline-block bg-primary hover:bg-primary/85 text-white font-bold py-3 px-8 rounded-lg transition">Back to Home</a>
    </div>
</div>
@endsection
