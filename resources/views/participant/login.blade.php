@extends('layouts.app')

@section('title', 'Login Exhibitor | Fashion & F&B Festival 2027')

@section('content')
<section class="bg-gray-50 min-h-[70vh] flex items-center">
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-16 w-full">

        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold text-primary mb-2">Login Exhibitor</h2>
            <p class="text-gray-600">Masuk ke dashboard menggunakan email dan kode registrasi Anda.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
            <form action="{{ route('participant.login') }}" method="POST">
                @csrf

                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                    @error('email') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="mb-8">
                    <label class="block text-gray-700 font-medium mb-2">Kode Registrasi</label>
                    <input type="text" name="registration_code" value="{{ old('registration_code') }}"
                           class="w-full uppercase border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50"
                           placeholder="FNF2027-00001" required>
                    <p class="text-gray-400 text-xs mt-1">Kode ini dikirim ke email Anda setelah verifikasi berhasil.</p>
                    @error('registration_code') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-primary/85 text-white font-bold py-4 px-6 rounded-lg transition shadow-md text-lg">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>

        <p class="text-center text-gray-500 text-sm mt-6">
            Belum verifikasi email pendaftaran Anda?
            <a href="{{ route('verify-email.show') }}" class="text-primary font-medium hover:text-green-700">Verifikasi di sini</a>
        </p>
    </div>
</section>
@endsection
