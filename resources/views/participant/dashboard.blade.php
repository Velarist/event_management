@extends('layouts.app')

@section('title', __('site.participant.title'))

@section('content')
<section class="bg-gray-50 min-h-[70vh]">
    <div class="{{ $registration->event?->slug === 'expo' ? 'max-w-7xl' : 'max-w-6xl' }} mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-16">

        @if(session('verification_success'))
            <div class="bg-green-50 border border-green-200 rounded-2xl p-6 mb-8 flex items-start">
                <svg class="w-6 h-6 text-green-600 mr-3 shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <p class="font-bold text-green-800">{{ __('site.participant.verification_success') }}</p>
                    <p class="text-green-700 text-sm mt-1">{{ session('verification_success') }}</p>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-xl p-8 border border-gray-100">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary" data-i18n="participant.dashboardLabel">{{ __('site.participant.dashboard_label') }}</p>
                    <h2 class="mt-2 text-2xl font-bold text-gray-900" data-i18n="participant.greeting" data-i18n-name="{{ $registration->name }}">{{ __('site.participant.greeting', ['name' => $registration->name]) }}</h2>
                    <p class="text-gray-500" data-i18n="participant.eventName" data-i18n-en="{{ $registration->event->name_en ?? '' }}" data-i18n-id="{{ $registration->event->name_id ?? '' }}">{{ $registration->event->name ?? '' }}</p>
                </div>
                @php
                    $statusKey = $registration->isCheckedIn() ? 'checked_in' : ($registration->status === 'verified' ? 'verified' : 'registered');
                    $statusClasses = ['checked_in' => 'bg-green-100 text-green-800', 'verified' => 'bg-blue-100 text-blue-800', 'registered' => 'bg-gray-100 text-gray-700'];
                @endphp
                <span class="{{ $statusClasses[$statusKey] }} px-4 py-2 rounded-full text-sm font-bold uppercase tracking-wider">
                    <span data-i18n="participant.{{ $statusKey }}">{{ __('site.participant.status.' . $statusKey) }}</span>
                </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div class="bg-gray-50 rounded-xl p-5">
                    <p class="text-gray-500 text-sm mb-1" data-i18n="participant.registrationCode">{{ __('site.participant.registration_code') }}</p>
                    <p class="text-xl font-bold text-primary tracking-wide">{{ $registration->registration_code }}</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-5">
                    <p class="text-gray-500 text-sm mb-1" data-i18n="participant.email">{{ __('site.participant.email') }}</p>
                    <p class="text-xl font-bold text-gray-900">{{ $registration->email }}</p>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('participant.e-ticket') }}" class="inline-flex items-center rounded-lg bg-primary px-5 py-3 font-bold text-white shadow-sm transition hover:bg-primary/85">
                    <span data-i18n="participant.downloadTicket">{{ __('site.participant.download_ticket') }}</span>
                </a>
                @if($registration->isCheckedIn())
                    <a href="{{ route('participant.certificate') }}" class="inline-flex items-center rounded-lg border border-primary px-5 py-3 font-bold text-primary transition hover:bg-primary/5">
                        <span data-i18n="participant.downloadCertificate">{{ __('site.participant.download_certificate') }}</span>
                    </a>
                @endif
            </div>

            @if($registration->registration_type === 'participant')
                @if($event->start_date && now()->startOfDay()->lt($event->start_date))
                    <div x-data="eventCountdown('{{ $event->start_date->format('Y-m-d') }}T08:00:00')" x-init="start()" class="mt-8 rounded-2xl bg-primary p-6 text-white shadow-lg">
                        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-white/75" data-i18n="participant.countdownLabel">{{ __('site.participant.countdown_label') }}</p>
                        <div class="mt-4 grid grid-cols-3 gap-3 text-center sm:grid-cols-4">
                            <div><strong class="block text-3xl" x-text="days">0</strong><span class="text-xs text-white/75" data-i18n="participant.days">{{ __('site.participant.days') }}</span></div>
                            <div><strong class="block text-3xl" x-text="hours">0</strong><span class="text-xs text-white/75" data-i18n="participant.hours">{{ __('site.participant.hours') }}</span></div>
                            <div><strong class="block text-3xl" x-text="minutes">0</strong><span class="text-xs text-white/75" data-i18n="participant.minutes">{{ __('site.participant.minutes') }}</span></div>
                            <div class="hidden sm:block"><strong class="block text-3xl" x-text="seconds">0</strong><span class="text-xs text-white/75" data-i18n="participant.seconds">{{ __('site.participant.seconds') }}</span></div>
                        </div>
                    </div>
                @endif

                <div class="mt-8 grid gap-6 lg:grid-cols-2">
                    <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6">
                        <h3 class="text-xl font-bold text-gray-900" data-i18n="participant.venue">{{ __('site.participant.venue') }}</h3>
                        <p class="mt-3 font-semibold text-primary">{{ $event->location }}</p>
                        @if($event->location_address)<p class="mt-2 text-sm text-gray-600">{{ $event->location_address }}</p>@endif
                        @if($event->location_map_url)
                            <a href="{{ $event->location_map_url }}" target="_blank" rel="noopener" class="mt-4 inline-flex font-semibold text-primary hover:underline" data-i18n="participant.openMap">{{ __('site.participant.open_map') }}</a>
                        @endif
                    </div>
                    <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6">
                        <h3 class="text-xl font-bold text-gray-900" data-i18n="participant.materials">{{ __('site.participant.materials') }}</h3>
                        @if($event->guidebook_file)
                            <a href="{{ Storage::url($event->guidebook_file) }}" target="_blank" class="mt-4 inline-flex font-semibold text-primary hover:underline" data-i18n="participant.downloadGuidebook">{{ __('site.participant.download_guidebook') }}</a>
                        @else
                            <p class="mt-3 text-sm text-gray-500" data-i18n="participant.noGuidebook">{{ __('site.participant.no_guidebook') }}</p>
                        @endif
                        <a href="{{ route('journal.index') }}" class="mt-3 block font-semibold text-primary hover:underline" data-i18n="participant.openJournal">{{ __('site.participant.open_journal') }}</a>
                    </div>
                </div>

                @if($announcements->isNotEmpty())
                    <div class="mt-8 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                        <h3 class="text-xl font-bold text-gray-900" data-i18n="participant.announcements">{{ __('site.participant.announcements') }}</h3>
                        <div class="mt-4 space-y-4">
                            @foreach($announcements as $announcement)
                                <article class="rounded-xl border {{ $announcement->is_pinned ? 'border-highlight bg-orange-50' : 'border-gray-100 bg-gray-50' }} p-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <h4 class="font-bold text-gray-900">{{ $announcement->title }}</h4>
                                        <time class="text-xs text-gray-500">{{ optional($announcement->published_at)->format('d M Y H:i') }}</time>
                                    </div>
                                    <div class="prose prose-sm mt-2 max-w-none text-gray-600">{!! $announcement->body !!}</div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="mt-8 rounded-2xl border border-dashed border-gray-300 bg-gray-50 p-6 text-center text-gray-500" data-i18n="participant.noAnnouncements">{{ __('site.participant.no_announcements') }}</div>
                @endif

                @if(session('track_success'))
                    <div class="mt-8 rounded-xl border border-green-200 bg-green-50 p-4 text-green-800">{{ session('track_success') }}</div>
                @endif

                <div class="mt-8 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-2xl font-bold text-gray-900" data-i18n="participant.schedule">{{ __('site.participant.schedule') }}</h3>
                    @php $parallelSessionIds = $parallelGroups->flatten()->pluck('id')->all(); @endphp
                    <div class="mt-6 space-y-4">
                        @forelse($sessions->whereNotIn('id', $parallelSessionIds) as $session)
                            <div class="flex flex-col gap-3 rounded-xl border border-gray-100 bg-gray-50 p-4 sm:flex-row sm:gap-6">
                                <div class="shrink-0 sm:w-40"><p class="font-bold text-primary">{{ \Carbon\Carbon::parse($session->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($session->end_time)->format('H:i') }}</p><p class="text-xs text-gray-500">{{ $session->session_date->format('d M Y') }}</p></div>
                                <div class="grow"><h4 class="font-bold text-gray-900" data-i18n="participant.sessionTitle" data-i18n-en="{{ $session->title_en }}" data-i18n-id="{{ $session->title_id }}">{{ $session->title() }}</h4><p class="mt-1 text-sm text-gray-500">{{ $session->location }}</p>@if($session->speakers->isNotEmpty())<p class="mt-2 text-sm text-gray-600">{{ $session->speakers->pluck('name')->join(', ') }}</p>@endif@if($session->material_file)<a href="{{ Storage::url($session->material_file) }}" target="_blank" class="mt-2 inline-block text-sm font-semibold text-primary hover:underline" data-i18n="participant.downloadMaterial">{{ __('site.participant.download_material') }}</a>@endif</div>
                            </div>
                        @empty
                            <p class="text-gray-500" data-i18n="participant.noSchedule">{{ __('site.participant.no_schedule') }}</p>
                        @endforelse
                    </div>

                    @foreach($parallelGroups as $group)
                        <div class="mt-8 rounded-xl border border-primary/20 bg-primary/5 p-5">
                            <h4 class="font-bold text-gray-900" data-i18n="participant.chooseTrack">{{ __('site.participant.choose_track') }}</h4>
                            <p class="mt-1 text-sm text-gray-600">{{ $group->first()->session_date->format('d M Y') }} · {{ \Carbon\Carbon::parse($group->first()->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($group->first()->end_time)->format('H:i') }}</p>
                            @if($trackSelectionOpen)
                                <form method="POST" action="{{ route('participant.track.select') }}" class="mt-4 space-y-3">@csrf
                                    @foreach($group as $track)
                                        <label class="flex cursor-pointer items-start gap-3 rounded-lg border border-gray-200 bg-white p-4 hover:border-primary"><input type="radio" name="track_id" value="{{ $track->id }}" class="mt-1 text-primary" @checked($registration->selected_track_id === $track->id) required><span><strong class="block text-gray-900">{{ $track->title() }}</strong><span class="text-sm text-gray-600">{{ $track->speakers->pluck('name')->join(', ') ?: $track->location }}</span></span></label>
                                    @endforeach
                                    <button class="rounded-lg bg-primary px-4 py-2 font-bold text-white hover:bg-primary/85" data-i18n="participant.saveTrack">{{ __('site.participant.save_track') }}</button>
                                </form>
                            @else
                                <p class="mt-4 text-sm text-gray-700">{{ __('site.participant.track_locked') }}: <strong>{{ $registration->selectedTrack?->title() ?? __('site.participant.no_track') }}</strong></p>
                            @endif
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="text-xl font-bold text-gray-900" data-i18n="participant.contactHelp">{{ __('site.participant.support') }}</h3>
                    <p class="mt-3 text-gray-600">{{ __('site.participant.secretariat') }}: <a href="https://wa.me/6282232953180" target="_blank" class="font-semibold text-primary">{{ __('site.participant.contacts.miftah') }}</a> · <a href="https://wa.me/6281110017138" target="_blank" class="font-semibold text-primary">{{ __('site.participant.contacts.zulfi') }}</a></p>
                    <div x-data="{ open: null }" class="mt-5 divide-y divide-gray-200 rounded-xl border border-gray-200">
                        @foreach(['parking', 'dress_code', 'venue_access'] as $key)
                            @php
                                $faqTranslationKey = match ($key) {
                                    'parking' => ['question' => 'parkingQuestion', 'answer' => 'parkingAnswer'],
                                    'dress_code' => ['question' => 'dressCodeQuestion', 'answer' => 'dressCodeAnswer'],
                                    'venue_access' => ['question' => 'venueAccessQuestion', 'answer' => 'venueAccessAnswer'],
                                };
                            @endphp
                            <div><button type="button" @click="open = open === '{{ $key }}' ? null : '{{ $key }}'" class="flex w-full items-center justify-between p-4 text-left font-semibold text-gray-900"><span data-i18n="participant.faq.{{ $faqTranslationKey['question'] }}">{{ __('site.participant.faq.' . $key . '.q') }}</span><span x-text="open === '{{ $key }}' ? '−' : '+'"></span></button><p x-show="open === '{{ $key }}'" x-cloak class="px-4 pb-4 text-sm text-gray-600" data-i18n="participant.faq.{{ $faqTranslationKey['answer'] }}">{{ __('site.participant.faq.' . $key . '.a') }}</p></div>
                        @endforeach
                    </div>
                </div>
            @endif

            @if($registration->event?->slug === 'expo')
                <div class="mb-8 rounded-2xl border border-primary/20 bg-primary/5 p-6">
                    <div class="mb-5">
                        <p class="text-sm font-bold uppercase tracking-wider text-primary">Fashion &amp; F&amp;B Festival 2027</p>
                        <h3 class="mt-1 text-2xl font-bold text-gray-900">{{ __('site.participant.booth_title') }}</h3>
                        <p class="mt-2 text-gray-600">{{ __('site.participant.booth_description') }}</p>
                    </div>
                    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white">
                        <iframe src="{{ route('expo.booking') }}" title="Pemilihan booth Expo" class="h-[1100px] w-full border-0"></iframe>
                    </div>
                </div>
            @endif

            <div class="mt-8 border-t border-gray-100 pt-8 text-center">
                <p class="text-gray-500 text-sm mb-3" data-i18n="participant.qrHint">{{ __('site.participant.qr_hint') }}</p>
                <img src="{{ route('participant.qrcode') }}" alt="QR Code" class="mx-auto w-48 h-48 border border-gray-200 rounded-xl p-2">
            </div>

            <div class="mt-8 pt-8 border-t border-gray-100">
                <h3 class="text-gray-900 font-bold mb-4" data-i18n="participant.registrationDetails">{{ __('site.participant.registration_details') }}</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                    <div>
                        <dt class="text-gray-500" data-i18n="participant.phoneNumber">{{ __('site.participant.phone_number') }}</dt>
                        <dd class="text-gray-900 font-medium">{{ $registration->phone }}</dd>
                    </div>

                    @if($registration->institution)
                        <div>
                            <dt class="text-gray-500" data-i18n="participant.institution">{{ __('site.participant.institution') }}</dt>
                            <dd class="text-gray-900 font-medium">{{ $registration->institution }}</dd>
                        </div>
                    @endif

                    @if($registration->category)
                        <div>
                            <dt class="text-gray-500" data-i18n="participant.category">{{ __('site.participant.category') }}</dt>
                            <dd class="text-gray-900 font-medium" data-i18n="form.categories.{{ $registration->category }}">{{ __('site.form.categories.' . $registration->category) }}</dd>
                        </div>
                    @endif

                    @if($registration->position)
                        <div>
                            <dt class="text-gray-500" data-i18n="participant.position">{{ __('site.participant.position') }}</dt>
                            <dd class="text-gray-900 font-medium">{{ $registration->position }}</dd>
                        </div>
                    @endif

                    @if($registration->city)
                        <div>
                            <dt class="text-gray-500" data-i18n="participant.city">{{ __('site.participant.city') }}</dt>
                            <dd class="text-gray-900 font-medium">{{ $registration->city }}</dd>
                        </div>
                    @endif

                    @if($registration->company_name)
                        <div>
                            <dt class="text-gray-500" data-i18n="participant.companyName">{{ __('site.participant.company_name') }}</dt>
                            <dd class="text-gray-900 font-medium">{{ $registration->company_name }}</dd>
                        </div>
                    @endif

                    @if($registration->registration_type)
                        <div>
                            <dt class="text-gray-500" data-i18n="participant.registrationType">{{ __('site.participant.registration_type') }}</dt>
                            <dd class="text-gray-900 font-medium" data-i18n="form.registrationTypes.{{ $registration->registration_type }}">{{ __('site.form.registration_types.' . $registration->registration_type) }}</dd>
                        </div>
                    @endif

                    @if($registration->booth_interest_qty)
                        <div>
                            <dt class="text-gray-500" data-i18n="participant.boothInterestQty">{{ __('site.participant.booth_interest_qty') }}</dt>
                            <dd class="text-gray-900 font-medium">{{ $registration->booth_interest_qty }}</dd>
                        </div>
                    @endif

                    @if($registration->notes)
                        <div class="sm:col-span-2">
                            <dt class="text-gray-500" data-i18n="participant.notes">{{ __('site.participant.notes') }}</dt>
                            <dd class="text-gray-900 font-medium">{{ $registration->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
        </div>
    </div>
</section>
<script>
    function eventCountdown(target) {
        return {
            days: 0,
            hours: 0,
            minutes: 0,
            seconds: 0,
            start() {
                const update = () => {
                    const distance = Math.max(0, new Date(target).getTime() - Date.now());
                    this.days = Math.floor(distance / 86400000);
                    this.hours = Math.floor((distance % 86400000) / 3600000);
                    this.minutes = Math.floor((distance % 3600000) / 60000);
                    this.seconds = Math.floor((distance % 60000) / 1000);
                };
                update();
                setInterval(update, 1000);
            },
        };
    }
</script>
@endsection
