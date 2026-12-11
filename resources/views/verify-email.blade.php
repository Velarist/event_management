@extends('layouts.app')

@section('title', 'Verifikasi Email | Fashion & F&B Festival 2027')

@section('content')
<section class="bg-gray-50 min-h-[70vh] flex items-center">
    <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-16 w-full">

        <div class="text-center mb-8">
            <div class="w-16 h-16 bg-primary/10 text-primary rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16.5 12a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM12 20.25c-4.556 0-8.25-3.694-8.25-8.25S7.444 3.75 12 3.75s8.25 3.694 8.25 8.25a2.25 2.25 0 01-4.5 0v-1.5" />
                </svg>
            </div>
            <h2 class="text-3xl font-bold text-primary mb-2">Verifikasi Email Anda</h2>
            <p class="text-gray-600">
                Kami telah mengirimkan kode verifikasi 4 digit ke email Anda.
                Masukkan kode tersebut di bawah ini.
            </p>
        </div>

        @if(session('verification_notice'))
            <div class="bg-blue-50 border border-blue-200 text-blue-800 rounded-lg p-4 mb-6 text-sm text-center">
                {{ session('verification_notice') }}
            </div>
        @endif

        @if(session('resend_success'))
            <div class="bg-green-50 border border-green-200 text-green-800 rounded-lg p-4 mb-6 text-sm text-center">
                {{ session('resend_success') }}
            </div>
        @endif

        {{-- Pesan rate limit (429) --}}
        @if($errors->has('too_many_attempts') || $errors->has('error'))
            <div class="bg-red-50 border border-red-200 text-red-800 rounded-lg p-4 mb-6 text-sm text-center">
                {{ $errors->first('too_many_attempts') ?: $errors->first('error') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
            <form action="{{ route('verify-email.verify') }}" method="POST">
                @csrf

                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email', $prefillEmail) }}"
                           class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                    @error('email') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="mb-8">
                    <label class="block text-gray-700 font-medium mb-2">Kode Verifikasi (4 digit)</label>
                    <input type="text" name="code" inputmode="numeric" pattern="[0-9]*" maxlength="4" autocomplete="one-time-code"
                           class="w-full text-center text-2xl tracking-[0.5em] font-bold border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50"
                           placeholder="0000" required>
                    @error('code') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full bg-highlight hover:bg-orange-500 text-white font-bold py-4 px-6 rounded-lg transition shadow-md text-lg">
                    Verifikasi
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-gray-100 text-center">
                <p class="text-gray-500 text-sm mb-3">Tidak menerima kode?</p>
                <form action="{{ route('verify-email.resend') }}" method="POST">
                    @csrf
                    <input type="hidden" name="email" value="{{ old('email', $prefillEmail) }}">
                    <button type="submit" class="text-primary font-medium hover:text-accent text-sm">
                        Kirim ulang kode verifikasi
                    </button>
                </form>
                <p class="text-gray-400 text-xs mt-2">Maksimal 3 kali kirim ulang per 10 menit.</p>
            </div>
        </div>

        <p class="text-center text-gray-500 text-sm mt-6">
            Sudah pernah verifikasi email Anda sebelumnya?
            <a href="{{ route('participant.login') }}" class="text-primary font-medium hover:text-accent">Masuk ke dashboard</a>
        </p>
    </div>
</section>
@endsection
