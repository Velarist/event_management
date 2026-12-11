@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-4xl font-bold text-primary mb-12 text-center">{{ __('site.nav.schedule') }}</h1>
    
    @if(count($sessions) > 0)
        <div x-data="{ activeTab: '{{ array_key_first($sessions->toArray()) }}' }">
            
            <!-- Date Tabs -->
            <div class="flex overflow-x-auto border-b border-gray-200 mb-8 pb-px">
                @foreach($sessions as $date => $daySessions)
                    <button 
                        @click="activeTab = '{{ $date }}'"
                        :class="{ 'border-primary text-primary': activeTab === '{{ $date }}', 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300': activeTab !== '{{ $date }}' }"
                        class="whitespace-nowrap py-4 px-6 border-b-2 font-medium text-lg">
                        {{ \Carbon\Carbon::parse($date)->format('l, j M Y') }}
                    </button>
                @endforeach
            </div>

            <!-- Tab Panels -->
            @foreach($sessions as $date => $daySessions)
                <div x-show="activeTab === '{{ $date }}'" class="space-y-6" x-cloak style="display: none;">
                    @foreach($daySessions as $session)
                        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-100 flex flex-col md:flex-row gap-6">
                            <div class="md:w-48 flex-shrink-0">
                                <div class="text-xl font-bold text-gray-900">{{ \Carbon\Carbon::parse($session->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($session->end_time)->format('H:i') }}</div>
                                <div class="text-sm font-medium text-primary mt-1">{{ $session->event->name }}</div>
                            </div>
                            <div class="flex-grow">
                                <h3 class="text-2xl font-bold text-gray-900 mb-2">{{ $session->title() }}</h3>
                                @if($session->description())
                                    <p class="text-gray-600 mb-4">{{ $session->description() }}</p>
                                @endif
                                
                                @if($session->speakers->count() > 0)
                                    <div class="flex flex-wrap gap-4 mt-4 pt-4 border-t border-gray-100">
                                        @foreach($session->speakers as $speaker)
                                            <div class="flex items-center">
                                                @if($speaker->photo)
                                                    <img src="{{ Storage::url($speaker->photo) }}" alt="" class="w-8 h-8 rounded-full mr-2 object-cover">
                                                @else
                                                    <div class="w-8 h-8 bg-gray-200 rounded-full mr-2 flex items-center justify-center text-xs">👤</div>
                                                @endif
                                                <span class="text-sm font-medium text-gray-700">{{ $speaker->name }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center bg-gray-50 py-16 rounded-2xl border border-gray-200 text-gray-500">
            Schedule will be announced soon.
        </div>
    @endif
</div>
@endsection
