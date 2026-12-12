@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16" x-data="{ regType: '{{ old('registration_type', 'exhibitor') }}' }">
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Register for Expo</h1>
        <p class="text-primary font-medium">{{ $event->name }}</p>
    </div>

    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
        <form action="{{ route('register.expo.store') }}" method="POST" class="registration-form">
            @csrf
            <input type="text" name="_hp" style="display:none;">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">{{ __('site.form.name') }} *</label>
                    <input type="text" name="name" value="{{ old('name') }}" class="w-full border-2 border-gray-400 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                    @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">{{ __('site.form.email') }} *</label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full border-2 border-gray-400 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                    @error('email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">{{ __('site.form.phone') }} *</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border-2 border-gray-400 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                    @error('phone') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">{{ __('site.form.company_name') }} *</label>
                    <input type="text" name="company_name" value="{{ old('company_name') }}" class="w-full border-2 border-gray-400 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                    @error('company_name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">{{ __('site.form.registration_type') }} *</label>
                <select name="registration_type" x-model="regType" class="w-full border-2 border-gray-400 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                    <option value="">-- {{ __('site.form.select_type') }} --</option>
                    @foreach(__('site.form.registration_types') as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
                @error('registration_type') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="mb-8" x-show="regType === 'exhibitor'" x-cloak style="display: none;">
                <label class="block text-gray-700 font-medium mb-2">{{ __('site.form.booth_interest') }}</label>
                <input type="number" name="booth_interest_qty" value="{{ old('booth_interest_qty') }}" min="1" class="w-full border-2 border-gray-400 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                @error('booth_interest_qty') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full bg-primary hover:bg-primary/85 text-white font-bold py-4 px-6 rounded-lg transition shadow-md text-lg">
                {{ __('site.hero.register_expo') }}
            </button>
        </form>
    </div>
</div>
@endsection
