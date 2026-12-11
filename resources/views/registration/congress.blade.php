@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-10">
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Register for the Industry Summit</h1>
        <p class="text-primary font-medium">{{ $event->name }}</p>
    </div>

    <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
        <form action="{{ route('register.congress.store') }}" method="POST" class="registration-form">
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
                    <label class="block text-gray-700 font-medium mb-2">{{ __('site.form.city') }} *</label>
                    <input type="text" name="city" value="{{ old('city') }}" class="w-full border-2 border-gray-400 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                    @error('city') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">{{ __('site.form.institution') }} *</label>
                <input type="text" name="institution" value="{{ old('institution') }}" class="w-full border-2 border-gray-400 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                @error('institution') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="block text-gray-700 font-medium mb-2">{{ __('site.form.position') }} *</label>
                    <input type="text" name="position" value="{{ old('position') }}" class="w-full border-2 border-gray-400 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                    @error('position') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">{{ __('site.form.category') }} *</label>
                    <select name="category" class="w-full border-2 border-gray-400 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        <option value="">-- {{ __('site.form.select_category') }} --</option>
                        @foreach(__('site.form.categories') as $key => $label)
                            <option value="{{ $key }}" {{ old('category') == $key ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">{{ __('site.form.notes') }}</label>
                <textarea name="notes" rows="3" class="w-full border-2 border-gray-400 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">{{ old('notes') }}</textarea>
            </div>

            <div class="mb-6">
                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="consent" value="1" required class="mt-1 h-4 w-4 text-primary border-2 border-gray-400 rounded" {{ old('consent') ? 'checked' : '' }}>
                    <span class="text-gray-600 text-sm">{{ __('site.form.consent') }}</span>
                </label>
                @error('consent') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full bg-highlight hover:bg-orange-500 text-white font-bold py-4 px-6 rounded-lg transition shadow-md text-lg">
                {{ __('site.hero.register_congress') }}
            </button>
        </form>
    </div>
</div>
@endsection
