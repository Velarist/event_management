@extends('layouts.app')

@section('title', 'Lupa Password | Fashion & F&B Festival 2027')

@section('content')
<div class="max-w-md mx-auto px-4 py-24">
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
        <h1 class="text-2xl font-bold text-gray-900 mb-2 text-center">Lupa Password</h1>
        <p class="text-gray-500 text-sm text-center mb-8">Masukkan email registrasi Anda untuk menerima link reset password.</p>

        @if(session('status'))
            <div class="bg-green-50 text-green-800 text-sm p-3 rounded-lg mb-6">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('participant.password.email') }}">
            @csrf
            <label class="block text-gray-700 font-medium mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full border-gray-300 rounded-lg shadow-sm" required autofocus>
            @error('email') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            <button type="submit" class="w-full mt-6 bg-primary hover:bg-primary/85 text-white font-bold py-3 px-6 rounded-lg">Kirim Link Reset</button>
        </form>
    </div>
</div>
@endsection