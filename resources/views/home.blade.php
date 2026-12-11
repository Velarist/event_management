@extends('layouts.app')

@section('title', 'Fashion & F&B Festival 2027 | Jakarta')
@section('meta_description', 'Fashion & F&B Festival 2027 — runway, culinary showcase, dan peluang kolaborasi brand lokal di Jakarta.')
@section('og_title', 'Fashion & F&B Festival 2027 | Jakarta')
@section('og_description', 'Satu panggung untuk fashion, kuliner, kreator, dan brand lokal — Jakarta, 4 Maret 2027.')

@section('content')

{{-- ============================== HERO ============================== --}}
<section id="home" class="relative overflow-hidden bg-primary text-white">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_80%_30%,rgba(214,91,72,0.3),transparent_40%),linear-gradient(135deg,#241815_0%,#171110_70%)]"></div>
    <div class="absolute -right-32 -top-32 h-96 w-96 rounded-full border border-white/10"></div>
    <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full border border-white/10"></div>
    <div class="relative mx-auto grid max-w-7xl items-center gap-12 px-4 py-16 sm:px-6 md:grid-cols-[1.05fr_0.95fr] md:py-24 lg:px-8">
      <div>
        <p class="mb-5 text-xs font-semibold uppercase tracking-[0.35em] text-accent">Jakarta · {{ app()->getLocale() === 'id' ? '4 Maret 2027' : 'March 4, 2027' }}</p>
        <h1 class="font-serif text-4xl md:text-6xl font-bold tracking-tight mb-6" data-i18n="hero.title" data-i18n-html="true">{!! nl2br(e(__('site.hero.title'))) !!}</h1>
        <p class="max-w-2xl text-lg leading-relaxed text-white/75 md:text-xl" data-i18n="hero.tagline">{{ __('site.hero.tagline') }}</p>
        <p class="mt-4 max-w-xl text-sm leading-relaxed text-white/60" data-i18n="hero.organizer">{{ __('site.hero.organizer') }}</p>

        <div class="mt-8 mb-10 flex flex-col gap-3 sm:flex-row">
            <a href="#register" class="rounded-full bg-accent px-7 py-3 font-bold text-white shadow-md transition hover:bg-accent/85" data-i18n="hero.registerCongress">{{ __('site.hero.register_congress') }}</a>
            <a href="#register" class="rounded-full border border-white/50 px-7 py-3 font-bold text-white transition hover:bg-white hover:text-primary" data-i18n="hero.registerExpo">{{ __('site.hero.register_expo') }}</a>
        </div>
        <div x-data="countdown()" x-init="init()" class="flex gap-3 text-center">
            <div class="w-20 rounded-xl border border-white/15 bg-white/5 p-3">
                <div class="text-3xl font-bold" x-text="days">00</div>
                <div class="text-xs uppercase tracking-wider text-white/70" data-i18n="hero.days">{{ __('site.hero.days') }}</div>
            </div>
            <div class="w-20 rounded-xl border border-white/15 bg-white/5 p-3">
                <div class="text-3xl font-bold" x-text="hours">00</div>
                <div class="text-xs uppercase tracking-wider text-white/70" data-i18n="hero.hours">{{ __('site.hero.hours') }}</div>
            </div>
            <div class="w-20 rounded-xl border border-white/15 bg-white/5 p-3">
                <div class="text-3xl font-bold" x-text="minutes">00</div>
                <div class="text-xs uppercase tracking-wider text-white/70" data-i18n="hero.minutes">{{ __('site.hero.minutes') }}</div>
            </div>
        </div>
      </div>
      <div class="relative">
        <img src="https://images.unsplash.com/photo-1539109136881-3be0616acf4b?auto=format&amp;fit=crop&amp;w=1100&amp;q=85" alt="Fashion runway and contemporary style" class="h-[360px] w-full rounded-[2rem] object-cover shadow-2xl md:h-[520px]">
        <div class="absolute -bottom-5 -left-3 max-w-[230px] rounded-2xl bg-[#fbf8f3] p-5 text-primary shadow-xl sm:-left-8">
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-accent">Style meets taste</p>
            <p class="mt-2 font-serif text-2xl font-bold">Fashion.<br>Food. Future.</p>
        </div>
        <div class="absolute right-4 top-4 rounded-full border border-white/40 bg-black/30 px-4 py-2 text-xs font-bold uppercase tracking-widest text-white backdrop-blur">Runway · Tasting · Market</div>
      </div>
    </div>
</section>

<section aria-label="{{ __('site.trust.title') }}" class="border-b border-gray-200 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <p class="mb-6 text-center text-xs font-semibold uppercase tracking-[0.3em] text-gray-500" data-i18n="trust.title">{{ __('site.trust.title') }}</p>
        <div class="grid grid-cols-2 gap-4 text-center sm:grid-cols-3 lg:grid-cols-5">
            <div class="border-y border-gray-200 py-4 font-serif text-lg font-bold text-primary">FASHION DESIGN</div>
            <div class="border-y border-gray-200 py-4 font-serif text-lg font-bold text-primary">CULINARY ARTS</div>
            <div class="border-y border-gray-200 py-4 font-serif text-lg font-bold text-primary">LOCAL BRANDS</div>
            <div class="border-y border-gray-200 py-4 font-serif text-lg font-bold text-primary">STYLE CULTURE</div>
            <div class="col-span-2 border-y border-gray-200 py-4 font-serif text-lg font-bold text-primary sm:col-span-1">FOOD INNOVATION</div>
        </div>
    </div>
</section>

{{-- One festival with two exhibition agendas --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <article class="event-card bg-white border border-gray-200 shadow-md">
        <div class="grid grid-cols-2 event-image-header overflow-hidden">
            <img src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Fashion exhibition" class="block h-full w-full object-cover">
            <img src="https://images.unsplash.com/photo-1555939594-58d7cb561ad1?auto=format&amp;fit=crop&amp;w=1000&amp;q=85" alt="Food and beverage exhibition" class="block h-full w-full object-cover">
        </div>
        <div class="event-copy">
            <h2 class="text-2xl font-bold text-gray-900">{{ $expoEvent->title() }}</h2>
            <p class="event-meta text-primary font-medium">{{ $expoEvent->location }} · {{ $expoEvent->start_date->format('d M') }}–{{ $expoEvent->end_date->format('d M Y') }}</p>
            <div class="mt-5 grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl border border-primary/15 bg-primary/5 p-4">
                    <h3 class="font-bold text-gray-900">{{ app()->getLocale() === 'id' ? 'Pameran Fashion' : 'Fashion Exhibition' }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ app()->getLocale() === 'id' ? 'Runway, koleksi desainer, dan brand fashion lokal.' : 'Runway, designer collections, and local fashion brands.' }}</p>
                </div>
                <div class="rounded-xl border border-accent/40 bg-accent/10 p-4">
                    <h3 class="font-bold text-gray-900">{{ app()->getLocale() === 'id' ? 'Pameran F&B' : 'F&B Exhibition' }}</h3>
                    <p class="mt-1 text-sm text-gray-600">{{ app()->getLocale() === 'id' ? 'Kuliner lokal, tasting, dan produk makanan-minuman.' : 'Local cuisine, tastings, and food and beverage products.' }}</p>
                </div>
            </div>
            <a href="#exhibitions" class="mt-5 inline-flex items-center justify-center rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary/85">{{ app()->getLocale() === 'id' ? 'Lihat dua pameran' : 'Explore both exhibitions' }}</a>
        </div>
    </article>
</section>

{{-- ============================== ABOUT ============================== --}}
<section id="about" class="border-t border-gray-100 bg-white">
    <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mb-10 text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.3em] text-primary">MODE &amp; TABLE · JAKARTA 2027</p>
            <h2 class="mt-4 text-4xl font-bold text-gray-900 md:text-5xl" data-i18n="about.title">{{ __('site.about.title') }}</h2>
        </div>

        <div class="grid gap-8 lg:grid-cols-[1.4fr_0.9fr]">
            <div class="rounded-lg border border-gray-200 bg-gray-50 p-8 shadow-sm">
                <p class="text-xl leading-relaxed text-gray-700" data-i18n="about.mission">{{ __('site.about.mission') }}</p>
                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-lg bg-white p-4 shadow-sm border border-gray-200">
                        <p class="text-sm font-semibold uppercase tracking-wide text-primary">Fashion</p>
                        <p class="mt-2 text-sm text-gray-700">{{ app()->getLocale() === 'id' ? 'Runway, tren desain, dan percakapan bersama desainer serta pelaku industri kreatif.' : 'Runway, design trends, and conversations with designers and creative industry leaders.' }}</p>
                    </div>
                    <div class="rounded-lg bg-white p-4 shadow-sm border border-gray-200">
                        <p class="text-sm font-semibold uppercase tracking-wide text-primary">Food &amp; Beverage</p>
                        <p class="mt-2 text-sm text-gray-700">{{ app()->getLocale() === 'id' ? 'Cita rasa lokal, demo chef, dan produk F&amp;B pilihan dalam satu pengalaman.' : 'Local flavors, chef demos, and curated F&amp;B products in one experience.' }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-gray-50 p-8 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-primary" data-i18n="home.highlights">{{ __('site.home.highlights') }}</p>
                <div class="mt-6 space-y-4 text-sm text-gray-700">
                    <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                        <span class="font-medium text-gray-500">Fashion &amp; F&amp;B Festival</span>
                        <span class="font-bold text-primary">{{ app()->getLocale() === 'id' ? '4 Maret 2027' : 'March 4, 2027' }}</span>
                    </div>
                    <div class="flex items-center justify-between border-b border-gray-200 pb-3">
                        <span class="font-medium text-gray-500">Pameran</span>
                        <span class="font-bold text-primary">Fashion &amp; F&amp;B</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-medium text-gray-500">Lokasi</span>
                        <span class="text-right font-bold text-gray-900">Blok M Hub<br>Jakarta Selatan</span>
                    </div>
                </div>
                <a href="{{ route('sponsors.index') }}" class="mt-8 inline-flex items-center rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-white transition hover:bg-primary/85" data-i18n="home.sponsorship">
                    {{ __('site.home.sponsorship') }}
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ============================== EXHIBITIONS ============================== --}}
<section id="exhibitions" class="border-t border-gray-100 bg-white">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mb-10 text-center">
            <p class="text-sm font-semibold uppercase tracking-[0.25em] text-primary">Fashion &amp; F&amp;B Festival 2027</p>
            <h2 class="mt-3 text-4xl font-bold text-gray-900">{{ app()->getLocale() === 'id' ? 'Dua Pameran, Satu Festival' : 'Two Exhibitions, One Festival' }}</h2>
            <p class="mx-auto mt-3 max-w-2xl text-gray-600">{{ app()->getLocale() === 'id' ? 'Jelajahi pameran Fashion dan F&B dalam satu acara dan satu lokasi.' : 'Explore the Fashion and F&B exhibitions as part of one event at one venue.' }}</p>
        </div>

        <div class="grid gap-6 md:grid-cols-2">
            <article id="fashion-exhibition" class="rounded-2xl border border-primary/20 bg-primary/[0.04] p-8 shadow-sm">
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-primary">Agenda 1</p>
                <h3 class="mt-3 text-2xl font-bold text-gray-900">{{ app()->getLocale() === 'id' ? 'Pameran Fashion' : 'Fashion Exhibition' }}</h3>
                <p class="mt-3 leading-relaxed text-gray-600">{{ app()->getLocale() === 'id' ? 'Temukan runway, koleksi desainer, aksesori, dan brand fashion lokal dalam satu area pameran.' : 'Discover runway showcases, designer collections, accessories, and local fashion brands in one exhibition area.' }}</p>
                <p class="mt-5 border-t border-primary/15 pt-4 text-sm font-semibold text-primary">{{ $expoEvent->location }}</p>
            </article>

            <article id="fnb-exhibition" class="rounded-2xl border border-accent/50 bg-accent/[0.1] p-8 shadow-sm">
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-primary">Agenda 2</p>
                <h3 class="mt-3 text-2xl font-bold text-gray-900">{{ app()->getLocale() === 'id' ? 'Pameran F&B' : 'F&B Exhibition' }}</h3>
                <p class="mt-3 leading-relaxed text-gray-600">{{ app()->getLocale() === 'id' ? 'Jelajahi produk kuliner lokal, minuman, tasting, dan kreasi para pelaku F&B.' : 'Explore local culinary products, beverages, tastings, and creations from F&B makers.' }}</p>
                <p class="mt-5 border-t border-accent/40 pt-4 text-sm font-semibold text-primary">{{ $expoEvent->location }}</p>
            </article>
        </div>
    </div>
</section>

{{-- ============================== EXPO ============================== --}}
<section id="expo" class="border-t border-gray-100">
    <div class="bg-accent text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl md:text-5xl font-bold mb-4 text-primary" data-i18n="expo.name">{{ __('site.expo.name') }}</h2>
            <p class="flex items-center gap-2 text-xl text-primary font-medium"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 21s7-5.2 7-11a7 7 0 10-14 0c0 5.8 7 11 7 11z"/><circle cx="12" cy="10" r="2.25"/></svg> {{ $expoEvent->location }} <span>|</span> <span>{{ $expoEvent->start_date->format('d M') }}–{{ $expoEvent->end_date->format('d M Y') }}</span></p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <div class="lg:col-span-2">
                <h3 class="text-3xl font-bold mb-6 text-gray-900" data-i18n="expo.about">{{ __('site.expo.about') }}</h3>
                <div class="prose prose-lg text-gray-700">
                    <p>{{ app()->getLocale() === 'id' ? 'Jelajahi koleksi fashion terbaru, temui brand independen, nikmati tasting, dan saksikan demo kuliner dari kreator pilihan.' : 'Discover new fashion collections, meet independent brands, enjoy tastings, and catch culinary demos from featured creators.' }}</p>
                </div>

                <h3 class="text-2xl font-bold mt-12 mb-6 text-gray-900" data-i18n="expo.boothInformation">{{ __('site.expo.booth_information') }}</h3>
                <div class="bg-white p-6 rounded-xl border border-gray-200 shadow-sm">
                    <ul class="space-y-4 text-gray-700">
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-primary mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span><strong>{{ app()->getLocale() === 'id' ? 'Ruang showcase:' : 'Showcase space:' }}</strong> {{ app()->getLocale() === 'id' ? 'Area untuk koleksi fashion, produk kuliner, dan cerita brand.' : 'A space for fashion collections, culinary products, and your brand story.' }}</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-primary mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span><strong>{{ app()->getLocale() === 'id' ? 'Identitas brand:' : 'Brand identity:' }}</strong> {{ app()->getLocale() === 'id' ? 'Tampilkan nama dan materi promosi brand Anda.' : 'Feature your brand name and promotional materials.' }}</span>
                        </li>
                        <li class="flex items-start">
                            <svg class="h-6 w-6 text-primary mr-2 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span><strong>{{ app()->getLocale() === 'id' ? 'Fleksibel:' : 'Flexible:' }}</strong> {{ app()->getLocale() === 'id' ? 'Cocok untuk produk, tasting counter, dan kebutuhan showcase.' : 'Adaptable for product display, tasting counters, and showcases.' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="space-y-6">
                <div class="bg-gray-50 p-8 rounded-2xl border border-gray-200">
                    <h3 class="text-2xl font-bold mb-4 text-gray-900" data-i18n="expo.visit">{{ __('site.expo.visit') }}</h3>
                    <p class="text-gray-600 mb-6" data-i18n="expo.registerNow">{{ __('site.expo.register_now') }}</p>
                    <a href="#register" onclick="document.getElementById('regTypeExpo').click()" class="block w-full text-center bg-primary hover:bg-primary/85 text-white font-bold py-4 px-6 rounded-lg transition text-lg shadow-md" data-i18n="hero.registerExpo">{{ __('site.hero.register_expo') }}</a>
                </div>

                <div class="bg-primary/5 p-8 rounded-2xl border border-primary/20">
                    <h3 class="text-2xl font-bold mb-4 text-primary" data-i18n="expo.bookBooth">{{ __('site.expo.book_booth') }}</h3>
                    <div class="mb-4 flex items-center justify-between rounded-xl border border-primary/15 bg-white px-4 py-3 shadow-sm">
                        <span class="text-sm font-medium text-gray-600" data-i18n="expo.booth_price">{{ __('site.expo.booth_price') }}</span>
                        <span class="text-lg font-black text-primary">Rp 15.800.000</span>
                    </div>
                    <p class="text-gray-700 mb-6" data-i18n="expo.exhibiting">{{ __('site.expo.exhibiting') }}</p>
                    <a href="https://wa.me/{{ config('event.booth_whatsapp') }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center w-full bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-6 rounded-lg transition text-lg shadow-md">
                        <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.89-4.443 9.893-9.892.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.738-.974zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.347-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.173-1.414z"/></svg>
                        <span data-i18n="expo.whatsapp">{{ __('site.expo.whatsapp') }}</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Floor Plan: full-width box, di luar grid 3 kolom di atas --}}
        <div class="mt-16">
            <h3 class="text-2xl font-bold mb-3 text-gray-900" data-i18n="expo.floor_plan">{{ __('site.expo.floor_plan') }}</h3>
            <div class="mb-4 flex flex-wrap gap-3 text-sm">
                <div class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-1.5 shadow-sm">
                    <span class="h-3.5 w-3.5 rounded-sm border border-gray-400 bg-white"></span>
                    <span class="text-gray-700">{{ app()->getLocale() === 'id' ? 'Booth tersedia' : 'Available booth' }}</span>
                </div>
                <div class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-1.5 shadow-sm">
                    <span class="h-3.5 w-3.5 rounded-sm border border-gray-400 bg-[#dce7dd]"></span>
                    <span class="text-gray-700">{{ app()->getLocale() === 'id' ? 'Booth sudah dipesan' : 'Booked booth' }}</span>
                </div>
                <div class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-3 py-1.5 shadow-sm">
                    <span class="text-lg font-bold text-primary">Rp 15.800.000</span>
                    <span class="text-gray-700">/ booth</span>
                </div>
            </div>
            <div class="rounded-xl overflow-hidden border border-gray-200 bg-white shadow-sm">
                <iframe src="{{ route('expo.booking', ['readonly' => 1]) }}" title="Expo floor plan availability" class="w-full border-0" style="height: max(900px, min(1200px, 150vw));"></iframe>
            </div>
        </div>

            {{-- ===== SPONSORS (marquee berjalan otomatis) ===== --}}
            <div id="sponsors" class="mt-20 scroll-mt-24">
                <h3 class="text-3xl font-bold mb-10 text-gray-900 text-center" data-i18n="sponsors.title">{{ __('site.sponsors.title') }}</h3>
                @if($sponsors->isNotEmpty())
                    <x-sponsor-marquee :sponsors="$sponsors" :speed="25" />
                @else
                    <div class="rounded-2xl border border-dashed border-gray-300 bg-gray-50 px-6 py-12 text-center text-gray-500">
                        <span data-i18n="sponsors.empty">{{ __('site.sponsors.empty') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ============================== JOURNAL ============================== --}}
<section id="journal" class="border-t border-gray-200 bg-gray-50">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mb-10 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.25em] text-primary">MODE &amp; TABLE · JOURNAL</p>
                <h2 class="mt-3 text-4xl font-bold text-gray-900" data-i18n="journal.title">{{ __('site.journal.title') }}</h2>
                <p class="mt-3 max-w-2xl text-gray-600" data-i18n="journal.subtitle">{{ __('site.journal.subtitle') }}</p>
            </div>
            <a href="{{ route('journal.index') }}" class="inline-flex w-fit items-center rounded-lg border border-primary px-4 py-2 text-sm font-semibold text-primary transition hover:bg-primary hover:text-white" data-i18n="journal.all">
                {{ __('site.journal.all') }}
            </a>
        </div>

        @if($journals->isNotEmpty())
            <div class="grid gap-6 md:grid-cols-3">
                @foreach($journals as $journal)
                    <article class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                        <div class="aspect-video bg-primary/5">
                            @if($journal->cover_image)
                                <img src="{{ asset('storage/' . $journal->cover_image) }}" alt="{{ $journal->title }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full items-center justify-center text-center">
                                    <div>
                                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-primary">{{ __('site.journal.edition') }}</p>
                                        <p class="mt-2 text-2xl font-bold text-gray-900">{{ $journal->edition ?? 'Vol. 1' }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                        <div class="p-6">
                            <div class="flex items-center justify-between gap-3 text-xs font-medium uppercase tracking-widest text-gray-500">
                                <span>{{ __('site.journal.edition') }} {{ $journal->edition ?? '-' }}</span>
                                <span>{{ $journal->published_at?->format('d M Y') ?? '-' }}</span>
                            </div>
                            <h3 class="mt-3 text-xl font-bold text-gray-900">{{ $journal->title }}</h3>
                            @if($journal->summary)
                                <p class="mt-3 text-sm leading-6 text-gray-600">{{ Str::limit(strip_tags($journal->summary), 130) }}</p>
                            @endif
                            <div class="mt-5 flex flex-wrap gap-3">
                                <a href="{{ route('journal.show', $journal->slug) }}" class="font-semibold text-primary hover:text-primary/80">{{ __('site.journal.read') }}</a>
                                @if($journal->pdf_file)
                                    <a href="{{ asset('storage/' . $journal->pdf_file) }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-semibold text-gray-700 hover:border-primary hover:text-primary">{{ __('site.journal.download') }}</a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="rounded-lg border border-dashed border-gray-300 bg-white px-6 py-12 text-center text-gray-500">{{ __('site.journal.empty') }}</div>
        @endif
    </div>
</section>

{{-- ============================== EXHIBITION AGENDA ============================== --}}
<section id="schedule" class="border-t border-gray-100 bg-gray-50">
    <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="mb-10 text-center">
            <h2 class="text-4xl font-bold text-primary">{{ app()->getLocale() === 'id' ? 'Agenda Pameran' : 'Exhibition Agenda' }}</h2>
            <p class="mt-3 text-gray-600">{{ $expoEvent->start_date->format('d M') }}–{{ $expoEvent->end_date->format('d M Y') }} · {{ $expoEvent->location }}</p>
        </div>
        <div class="grid gap-6 md:grid-cols-2">
            <article class="rounded-2xl border border-primary/20 bg-white p-8 shadow-sm">
                <h3 class="text-2xl font-bold text-gray-900">{{ app()->getLocale() === 'id' ? 'Pameran Fashion' : 'Fashion Exhibition' }}</h3>
                <p class="mt-3 text-gray-600">{{ app()->getLocale() === 'id' ? 'Runway, desain, dan brand fashion lokal.' : 'Runway, design, and local fashion brands.' }}</p>
                <p class="mt-5 text-sm font-semibold text-primary">{{ $expoEvent->location }}</p>
            </article>
            <article class="rounded-2xl border border-accent/50 bg-white p-8 shadow-sm">
                <h3 class="text-2xl font-bold text-gray-900">{{ app()->getLocale() === 'id' ? 'Pameran F&B' : 'F&B Exhibition' }}</h3>
                <p class="mt-3 text-gray-600">{{ app()->getLocale() === 'id' ? 'Produk kuliner, minuman, dan kreasi pelaku F&B.' : 'Culinary products, beverages, and creations from F&B makers.' }}</p>
                <p class="mt-5 text-sm font-semibold text-primary">{{ $expoEvent->location }}</p>
            </article>
        </div>
    </div>
</section>

{{-- ============================== SPEAKERS ============================== --}}
<section id="speakers" class="border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-4xl font-bold text-primary mb-12 text-center" data-i18n="nav.speakers">{{ __('site.nav.speakers') }}</h2>

        @if($speakers->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($speakers as $speaker)
                    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100 transition-transform hover:-translate-y-1">
                        <div class="p-8 text-center">
                            @if($speaker->photo)
                                <img src="{{ Storage::url($speaker->photo) }}" alt="{{ $speaker->name }}" class="w-32 h-32 rounded-full mx-auto object-cover mb-6 border-4 border-gray-50">
                            @else
                                <div class="w-32 h-32 bg-gray-100 rounded-full mx-auto mb-6 flex items-center justify-center text-gray-400 text-4xl border-4 border-gray-50"><svg class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.25" d="M15.75 7.5a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 0115 0"/></svg></div>
                            @endif
                            <h3 class="text-xl font-bold text-gray-900 mb-1">{{ $speaker->name }}</h3>
                            <p class="text-primary font-medium text-sm mb-2">{{ $speaker->title }}</p>
                            <p class="text-gray-500 text-sm">{{ $speaker->company }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center bg-gray-50 py-16 rounded-2xl border border-gray-200 text-gray-500">
                {{ __('site.home.speakers_empty') }}
            </div>
        @endif
    </div>
</section>

{{-- ============================== GALLERY ============================== --}}
<section id="gallery" class="bg-white border-t border-gray-100" x-data="{ open: false, imgSrc: '', caption: '' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-4xl font-bold text-primary mb-12 text-center" data-i18n="nav.gallery">{{ __('site.nav.gallery') }}</h2>

        @if($items->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                @foreach($items as $item)
                    <div
                        class="group relative aspect-w-1 aspect-h-1 rounded-xl overflow-hidden cursor-pointer bg-gray-200"
                        @click="open = true; imgSrc = '{{ Storage::url($item->image_path) }}'; caption = '{{ $item->title }}'"
                    >
                        <img src="{{ Storage::url($item->image_path) }}" alt="{{ $item->title }}" class="object-cover w-full h-full transition-transform duration-300 group-hover:scale-110">
                        <div class="absolute inset-0 bg-black bg-opacity-40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-4">
                            <h3 class="text-white font-bold">{{ $item->title }}</h3>
                        </div>
                    </div>
                @endforeach
            </div>

            <div x-show="open" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-95" @click.self="open = false" x-cloak style="display: none;">
                <button @click="open = false" class="absolute top-4 right-4 text-white hover:text-gray-300">
                    <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
                <div class="p-4 max-w-5xl w-full flex flex-col items-center">
                    <img :src="imgSrc" class="max-h-[80vh] max-w-full object-contain mb-4 rounded shadow-2xl">
                    <p x-text="caption" class="text-white text-xl font-medium"></p>
                </div>
            </div>
        @else
            <div class="text-center bg-gray-50 py-16 rounded-2xl border border-gray-200 text-gray-500">
                {{ __('site.home.gallery_empty') }}
            </div>
        @endif
    </div>
</section>

{{-- ============================== VENUE ============================== --}}
<section id="venue" class="border-t border-gray-100 bg-white">
    <div class="mx-auto max-w-5xl px-4 py-16 sm:px-6 lg:px-8">
        <h2 class="mb-10 text-center text-4xl font-bold text-primary">{{ app()->getLocale() === 'id' ? 'Satu Lokasi Festival' : 'One Festival Venue' }}</h2>
        <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-lg">
            <div class="h-72 w-full">
                <iframe class="h-full w-full border-0" src="https://www.google.com/maps?q=Blok%20M%20Hub%20Jakarta%20Selatan&amp;z=15&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            </div>
            <div class="p-8">
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-primary">Fashion &amp; F&amp;B Festival 2027</p>
                <h3 class="mt-2 text-2xl font-bold text-gray-900">{{ $expoEvent->location }}</h3>
                <p class="mt-2 text-gray-600">{{ app()->getLocale() === 'id' ? 'Pameran Fashion dan F&B diselenggarakan bersama di lokasi ini.' : 'The Fashion and F&B exhibitions take place together at this venue.' }}</p>
                <a href="https://www.google.com/maps/search/?api=1&amp;query=Blok+M+Hub+Jakarta+Selatan" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex font-semibold text-primary hover:underline">{{ __('site.home.directions') }} &rarr;</a>
            </div>
        </div>
    </div>
</section>

{{-- ============================== REGISTER ============================== --}}
<section id="register" class="bg-white border-t border-gray-100">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16"
         x-data="{ regTab: '{{ old('registration_type') ? 'expo' : (session('expo_success') ? 'expo' : 'congress') }}', expoType: 'exhibitor' }">

        <div class="text-center mb-10">
            <h2 class="text-4xl font-bold text-primary mb-2" data-i18n="register.title">{{ __('site.register.title') }}</h2>
            <p class="text-gray-600" data-i18n="register.description">{{ __('site.register.description') }}</p>
        </div>

        <!-- Tabs -->
        <div class="flex rounded-xl overflow-hidden border border-gray-200 mb-8">
            <button type="button" id="regTypeCongress" @click="regTab = 'congress'"
                :class="regTab === 'congress' ? 'bg-primary text-white' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                class="flex-1 py-4 font-bold transition" data-i18n="hero.registerCongress">{{ __('site.hero.register_congress') }}</button>
            <button type="button" id="regTypeExpo" @click="regTab = 'expo'"
                :class="regTab === 'expo' ? 'bg-primary text-white' : 'bg-gray-50 text-gray-600 hover:bg-gray-100'"
                class="flex-1 py-4 font-bold transition" data-i18n="hero.registerExpo">{{ __('site.hero.register_expo') }}</button>
        </div>

        {{-- ---- Congress success message ---- --}}
        @if(session('congress_success'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center mb-8" x-show="regTab === 'congress'">
                <p class="text-lg text-gray-700 mb-2">{{ session('congress_success') }}</p>
                @if(session('congress_code'))
                    <p class="text-gray-500 text-sm mb-1">{{ __('site.messages.registration_code') }}</p>
                    <p class="text-3xl font-bold text-primary tracking-widest">{{ session('congress_code') }}</p>
                @endif
            </div>
        @endif

        {{-- ---- Expo success message ---- --}}
        @if(session('expo_success'))
            <div class="bg-green-50 border border-green-200 rounded-xl p-6 text-center mb-8" x-show="regTab === 'expo'">
                <p class="text-lg text-gray-700 mb-2">{{ session('expo_success') }}</p>
                @if(session('expo_code'))
                    <p class="text-gray-500 text-sm mb-1">{{ __('site.messages.registration_code') }}</p>
                    <p class="text-3xl font-bold text-primary tracking-widest">{{ session('expo_code') }}</p>
                @endif
            </div>
        @endif

        <!-- Congress form -->
        <div x-show="regTab === 'congress'" x-cloak style="display: none;" class="bg-white rounded-lg shadow-md p-8 border border-gray-200">
                    <p class="text-primary font-medium mb-6" data-i18n="congress.name">{{ __('site.congress.name') }}</p>
            <form action="{{ route('register.visitor.store') }}" method="POST" class="registration-form">
                @csrf
                <input type="text" name="_hp" style="display:none;">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.name">{{ __('site.form.name') }}</span> *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        @error('name', 'congress') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.email">{{ __('site.form.email') }}</span> *</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        @error('email', 'congress') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        <p class="text-xs text-gray-400 mt-1">Gunakan Gmail, Yahoo, Outlook, Hotmail, iCloud, Live, atau email institusi (.ac.id / .go.id).</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div x-data="{ show: false }">
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.password">Password</span> *</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 pr-10" required minlength="8">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 012.068-3.368M9.88 9.88a3 3 0 104.24 4.24M3 3l18 18"/></svg>
                            </button>
                        </div>
                        @error('password', 'congress') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        <p class="text-xs text-gray-400 mt-1" data-i18n="form.passwordHint">{{ app()->getLocale() === 'id' ? 'Minimal 8 karakter. Dipakai untuk login ke dashboard peserta.' : 'Minimum 8 characters. Used to log in to the participant dashboard.' }}</p>
                    </div>
                    <div x-data="{ show: false }">
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.passwordConfirmation">{{ app()->getLocale() === 'id' ? 'Konfirmasi Password' : 'Confirm Password' }}</span> *</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password_confirmation" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 pr-10" required minlength="8">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 012.068-3.368M9.88 9.88a3 3 0 104.24 4.24M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.phone">{{ __('site.form.phone') }}</span> *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        @error('phone', 'congress') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.city">{{ __('site.form.city') }}</span> *</label>
                        <input type="text" name="city" value="{{ old('city') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        @error('city', 'congress') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.institution">{{ __('site.form.institution') }}</span> *</label>
                    <input type="text" name="institution" value="{{ old('institution') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                    @error('institution', 'congress') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.position">{{ __('site.form.position') }}</span> *</label>
                        <input type="text" name="position" value="{{ old('position') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        @error('position', 'congress') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.category">{{ __('site.form.category') }}</span> *</label>
                        <select name="category" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                            <option value="" data-i18n="form.selectCategory">-- {{ __('site.form.select_category') }} --</option>
                            @foreach(__('site.form.categories') as $key => $label)
                                <option value="{{ $key }}" data-i18n="form.categories.{{ $key }}" {{ old('category') == $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category', 'congress') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="consent" value="1" required class="mt-1 h-4 w-4 text-primary border-gray-300 rounded" {{ old('consent') ? 'checked' : '' }}>
                        <span class="text-gray-600 text-sm" data-i18n="form.consent">{{ __('site.form.consent') }}</span>
                    </label>
                    @error('consent', 'congress') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="mb-6">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="terms" value="1" required class="mt-1 h-4 w-4 text-primary border-gray-300 rounded" {{ old('terms') ? 'checked' : '' }}>
                        <span class="text-gray-600 text-sm" data-i18n="form.terms">{{ app()->getLocale() === 'id' ? 'Saya menyetujui Syarat dan Ketentuan Layanan serta peraturan keikutsertaan acara.' : 'I agree to the Terms of Service and event participation rules.' }}</span>
                    </label>
                    @error('terms', 'congress') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="mb-6">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="privacy" value="1" required class="mt-1 h-4 w-4 text-primary border-gray-300 rounded" {{ old('privacy') ? 'checked' : '' }}>
                        <span class="text-gray-600 text-sm" data-i18n="form.privacy">{{ app()->getLocale() === 'id' ? 'Saya menyetujui Kebijakan Privasi dan pemrosesan data pribadi saya.' : 'I agree to the Privacy Policy and the processing of my personal data.' }}</span>
                    </label>
                    @error('privacy', 'congress') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full bg-highlight hover:bg-highlight/80 text-white font-bold py-4 px-6 rounded-lg transition shadow-md text-lg">
                    <span data-i18n="hero.registerCongress">{{ __('site.hero.register_congress') }}</span>
                </button>
            </form>
        </div>

        <!-- Expo form -->
        <div x-show="regTab === 'expo'" x-cloak style="display: none;" class="bg-white rounded-lg shadow-md p-8 border border-gray-200">
                    <p class="text-primary font-medium mb-6" data-i18n="expo.name">{{ __('site.expo.name') }}</p>
            <form action="{{ route('register.expo.store') }}" method="POST" class="registration-form">
                @csrf
                <input type="text" name="_hp" style="display:none;">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.name">{{ __('site.form.name') }}</span> *</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        @error('name', 'expo') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.email">{{ __('site.form.email') }}</span> *</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        @error('email', 'expo') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        <p class="text-xs text-gray-400 mt-1">Gunakan Gmail, Yahoo, Outlook, Hotmail, iCloud, Live, atau email institusi (.ac.id / .go.id).</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div x-data="{ show: false }">
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.password">{{ app()->getLocale() === 'id' ? 'Password' : 'Password' }}</span> *</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 pr-10" required minlength="8">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 012.068-3.368M9.88 9.88a3 3 0 104.24 4.24M3 3l18 18"/></svg>
                            </button>
                        </div>
                        @error('password', 'expo') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                        <p class="text-xs text-gray-400 mt-1" data-i18n="form.passwordHint">{{ app()->getLocale() === 'id' ? 'Minimal 8 karakter. Dipakai untuk login ke dashboard peserta.' : 'Minimum 8 characters. Used to log in to the participant dashboard.' }}</p>
                    </div>
                    <div x-data="{ show: false }">
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.passwordConfirmation">{{ app()->getLocale() === 'id' ? 'Konfirmasi Password' : 'Confirm Password' }}</span> *</label>
                        <div class="relative">
                            <input :type="show ? 'text' : 'password'" name="password_confirmation" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50 pr-10" required minlength="8">
                            <button type="button" @click="show = !show" class="absolute inset-y-0 right-0 flex items-center px-3 text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg x-show="!show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="display:none"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.97 9.97 0 012.068-3.368M9.88 9.88a3 3 0 104.24 4.24M3 3l18 18"/></svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.phone">{{ __('site.form.phone') }}</span> *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        @error('phone', 'expo') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.companyName">{{ __('site.form.company_name') }}</span> *</label>
                        <input type="text" name="company_name" value="{{ old('company_name') }}" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        @error('company_name', 'expo') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mb-6">
                    <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.registrationType">{{ __('site.form.registration_type') }}</span> *</label>
                    <select name="registration_type" x-model="expoType" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        <option value="" data-i18n="form.selectType">-- {{ __('site.form.select_type') }} --</option>
                        <option value="exhibitor" data-i18n="form.registrationTypes.exhibitor">{{ __('site.form.registration_types.exhibitor') }}</option>
                    </select>
                    @error('registration_type', 'expo') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <p class="mb-8 text-sm text-gray-500" data-i18n="form.boothAfterRegistration">
                    {{ app()->getLocale() === 'id' ? 'Setelah registrasi dan verifikasi email, pilih booth melalui Floor Plan di halaman ini.' : 'After registration and email verification, choose your booth through the Floor Plan on this page.' }}
                </p>

                <div class="mb-6">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="terms" value="1" required class="mt-1 h-4 w-4 text-primary border-gray-300 rounded" {{ old('terms') ? 'checked' : '' }}>
                        <span class="text-gray-600 text-sm" data-i18n="form.terms">{{ app()->getLocale() === 'id' ? 'Saya menyetujui Syarat dan Ketentuan Layanan serta peraturan keikutsertaan acara.' : 'I agree to the Terms of Service and event participation rules.' }}</span>
                    </label>
                    @error('terms', 'expo') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <div class="mb-6">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="privacy" value="1" required class="mt-1 h-4 w-4 text-primary border-gray-300 rounded" {{ old('privacy') ? 'checked' : '' }}>
                        <span class="text-gray-600 text-sm" data-i18n="form.privacy">{{ app()->getLocale() === 'id' ? 'Saya menyetujui Kebijakan Privasi dan pemrosesan data pribadi saya.' : 'I agree to the Privacy Policy and the processing of my personal data.' }}</span>
                    </label>
                    @error('privacy', 'expo') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
                </div>

                <button type="submit" class="w-full bg-primary hover:bg-primary/85 text-white font-bold py-4 px-6 rounded-lg transition shadow-md text-lg">
                    <span data-i18n="hero.registerExpo">{{ __('site.hero.register_expo') }}</span>
                </button>
            </form>
        </div>
    </div>
</section>

{{-- ============================== CONTACT ============================== --}}
<section id="contact" class="bg-gray-50 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-16">
            <div>
                <h2 class="text-4xl font-bold text-primary mb-6" data-i18n="nav.contact">{{ __('site.nav.contact') }}</h2>
                <p class="text-lg text-gray-600 mb-10" data-i18n="contact.description">{{ app()->getLocale() === 'id' ? 'Punya pertanyaan tentang acara? Hubungi tim kami.' : 'Have questions about the events? Get in touch with our team.' }}</p>

                <div class="space-y-6">
                    <div class="flex items-start">
                        <div class="shrink-0 mt-1">
                            <svg class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900" data-i18n="contact.address">{{ app()->getLocale() === 'id' ? 'Alamat' : 'Address' }}</h3>
                            <p class="mt-1 text-gray-600">Jakarta, Indonesia</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="shrink-0 mt-1">
                            <svg class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900" data-i18n="contact.email">Email</h3>
                            <p class="mt-1 text-gray-600">{{ __('site.footer.contact_note') }}</p>
                        </div>
                    </div>

                    <div class="flex items-start">
                        <div class="shrink-0 mt-1">
                            <svg class="h-6 w-6 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-lg font-medium text-gray-900" data-i18n="contact.phone">{{ app()->getLocale() === 'id' ? 'Telepon / WhatsApp' : 'Phone / WhatsApp' }}</h3>
                            <p class="mt-1 text-gray-600">{{ config('event.booth_whatsapp_display') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md p-8 border border-gray-200">
                <h3 class="text-2xl font-bold mb-6 text-gray-900" data-i18n="contact.sendMessage">{{ app()->getLocale() === 'id' ? 'Kirim pesan' : 'Send us a message' }}</h3>

                @if(session('contact_success'))
                    <div class="bg-green-50 text-green-800 p-4 rounded-lg mb-6 flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                        {{ session('contact_success') }}
                    </div>
                @endif

                <form action="{{ route('contact.store') }}" method="POST" class="contact-form">
                    @csrf
                    <input type="text" name="_hp" style="display:none;">

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.name">{{ __('site.form.name') }}</span></label>
                        <input type="text" name="name" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        @error('name', 'contact') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.email">{{ __('site.form.email') }}</span></label>
                        <input type="email" name="email" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        @error('email', 'contact') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.subject">{{ __('site.form.subject') }}</span></label>
                        <input type="text" name="subject" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required>
                        @error('subject', 'contact') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-700 font-medium mb-2"><span data-i18n="form.message">{{ __('site.form.message') }}</span></label>
                        <textarea name="message" rows="5" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50" required></textarea>
                        @error('message', 'contact') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" class="w-full bg-primary hover:bg-primary/85 text-white font-bold py-3 px-4 rounded-lg transition shadow-md">
                        <span data-i18n="form.submit">{{ __('site.form.submit') }}</span>
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
function countdown() {
    return {
        days: '00',
        hours: '00',
        minutes: '00',
        targetDate: new Date('Mar 4, 2027 00:00:00').getTime(),
        init() {
            setInterval(() => {
                const now = new Date().getTime();
                const distance = this.targetDate - now;

                if (distance > 0) {
                    this.days = String(Math.floor(distance / (1000 * 60 * 60 * 24))).padStart(2, '0');
                    this.hours = String(Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60))).padStart(2, '0');
                    this.minutes = String(Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60))).padStart(2, '0');
                }
            }, 1000);
        }
    }
}
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectedBooth = localStorage.getItem('selectedExpoBooth');
        const boothSelect = document.querySelector('select[name="booth_number"]');
        const expoTab = document.getElementById('regTypeExpo');

        if (!selectedBooth || !boothSelect) {
            return;
        }

        boothSelect.value = selectedBooth;
        localStorage.removeItem('selectedExpoBooth');
        expoTab?.click();
    });
</script>

{{-- Auto-scroll to #register and open the right tab after a validation error redirect --}}
@if($errors->getBag('congress')->any() || $errors->getBag('expo')->any() || $errors->getBag('contact')->any())
<script>
    document.addEventListener('DOMContentLoaded', function () {
        @if($errors->getBag('congress')->any())
            document.getElementById('regTypeCongress')?.click();
            document.getElementById('register')?.scrollIntoView();
        @elseif($errors->getBag('expo')->any())
            document.getElementById('regTypeExpo')?.click();
            document.getElementById('register')?.scrollIntoView();
        @elseif($errors->getBag('contact')->any())
            document.getElementById('contact')?.scrollIntoView();
        @endif
    });
</script>
@endif

@endsection
