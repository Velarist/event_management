@extends('layouts.app')

@section('title', 'Login Exhibitor | Fashion & F&B Festival 2027')

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-24">
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
        <h1 class="text-2xl font-bold text-gray-900 mb-2 text-center">Login Exhibitor</h1>
        <p class="text-gray-500 text-sm text-center mb-8">
            Gunakan email dan password yang Anda buat saat mendaftar.
        </p>

        @if(session('login_notice'))
            <div class="bg-yellow-50 text-yellow-800 text-sm p-3 rounded-lg mb-6">
                {{ session('login_notice') }}
            </div>
        @endif

        <form method="POST" action="{{ route('participant.login.submit') }}">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50"
                    required
                    autofocus
                >
                @error('email')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                @enderror
            </div>

            <div class="mb-6" x-data="{ show: false }">
                <label class="block text-gray-700 font-medium mb-2">Password</label>
                <div class="relative">
                    <input
                        :type="show ? 'text' : 'password'"
                        name="password"
                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 pr-10"
                        required
                    >
                    <button type="button" @click="show = !show"
                        class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 focus:outline-none"
                        :aria-label="show ? 'Sembunyikan password' : 'Tampilkan password'">
                        <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display:none">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 012.068-3.368M9.88 9.88a3 3 0 104.24 4.24M3 3l18 18"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                @enderror
                <p class="text-xs text-gray-400 mt-2">
                    Ini adalah password yang Anda buat saat mengisi formulir pendaftaran, bukan kode e-tiket.
                </p>
                <a href="{{ route('participant.password.request') }}" class="inline-block text-primary text-sm font-medium mt-3 hover:underline">Lupa password?</a>
            </div>

            <button
                type="submit"
                class="w-full bg-primary hover:bg-primary/85 text-white font-bold py-3 px-6 rounded-lg transition shadow-md"
            >
                Login
            </button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-6">
            Belum daftar?
            <a href="{{ route('home') }}#register" class="text-primary font-medium hover:underline">Daftar di sini</a>
        </p>
    </div>
</div>
@endsection
