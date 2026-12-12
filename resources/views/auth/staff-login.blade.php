@extends('layouts.app')

@section('title', 'Login Staff | Check-in Exhibitor')

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
        <h1 class="text-2xl font-bold text-gray-900 text-center">Login Staff Check-in</h1>
        <p class="text-gray-500 text-sm text-center mt-2 mb-8">Gunakan akun staff untuk melakukan scan QR exhibitor.</p>

        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('staff.login.submit') }}" class="space-y-5">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email staff</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input id="password" name="password" type="password" required
                       class="w-full rounded-lg border-gray-300 shadow-sm focus:border-primary focus:ring-primary">
            </div>
            <button type="submit" class="w-full rounded-lg bg-primary px-5 py-3 font-bold text-white transition hover:bg-primary/85">
                Masuk ke Scanner
            </button>
        </form>
    </div>
</div>
@endsection
