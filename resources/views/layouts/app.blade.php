<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Fashion & F&B Festival 2027')</title>
    @stack('meta')
    <meta property="og:site_name" content="Fashion & F&B Festival 2027">
    <meta property="og:title" content="@yield('og_title', 'Fashion & F&B Festival 2027')">
    <meta property="og:description" content="@yield('og_description', app()->getLocale() === 'id' ? 'Satu panggung untuk fashion, kuliner, kreator, dan brand lokal — Jakarta, 4 Maret 2027.' : 'One stage for fashion, food, creators, and local brands — Jakarta, March 4, 2027.')">
    <meta name="description" content="@yield('meta_description', app()->getLocale() === 'id' ? 'Temukan tren fashion terbaru dan cita rasa F&B terbaik di Fashion & F&B Festival 2027, Jakarta.' : 'Discover fashion trends and standout F&B at the Fashion & F&B Festival 2027 in Jakarta.')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        /* offset anchor targets so they don't hide behind the sticky nav */
        section[id] { scroll-margin-top: 4.5rem; }

        .dark-mode {
            color-scheme: dark;
        }

        .dark-mode body,
        .dark-mode .bg-gray-50 {
            background-color: #111827;
            color: #f3f4f6;
        }

        .dark-mode .bg-white {
            background-color: #1f2937;
        }

        .dark-mode .bg-gray-100,
        .dark-mode .bg-gray-200 {
            background-color: #374151;
        }

        .dark-mode .text-gray-900,
        .dark-mode .text-gray-700,
        .dark-mode .text-gray-600 {
            color: #e5e7eb;
        }

        .dark-mode .text-gray-500,
        .dark-mode .text-gray-400 {
            color: #9ca3af;
        }

        .dark-mode input,
        .dark-mode select,
        .dark-mode textarea {
            background-color: #111827;
            color: #f3f4f6;
            border-color: #4b5563;
        }

        .dark-mode .border-gray-100,
        .dark-mode .border-gray-200,
        .dark-mode .border-gray-300 {
            border-color: #374151;
        }

        .dark-mode .prose {
            color: #d1d5db;
        }
    </style>
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50 flex flex-col min-h-screen" x-data="{ open: false }">

    <nav class="bg-primary text-white shadow-lg sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}#home" class="font-bold text-xl flex items-center gap-2">
                        <span class="flex h-9 w-9 items-center justify-center rounded-full border border-white/50 text-[10px] font-bold tracking-tight">F&amp;F</span>
                        <span class="leading-tight">FASHION &amp; F&amp;B<br>FESTIVAL</span>
                    </a>
                </div>

                <div class="hidden lg:flex items-center space-x-4 text-sm">
                    <a href="{{ route('home') }}#about" class="hover:text-accent transition" data-i18n="nav.about">{{ __('site.nav.about') }}</a>
                    <a href="{{ route('home') }}#exhibitions" class="hover:text-accent transition" data-i18n="nav.expo">{{ __('site.nav.expo') }}</a>
                    <a href="{{ route('home') }}#schedule" class="hover:text-accent transition" data-i18n="nav.schedule">{{ __('site.nav.schedule') }}</a>
                    <a href="{{ route('home') }}#speakers" class="hover:text-accent transition" data-i18n="nav.speakers">{{ __('site.nav.speakers') }}</a>
                    <a href="{{ route('home') }}#gallery" class="hover:text-accent transition" data-i18n="nav.gallery">{{ __('site.nav.gallery') }}</a>
                    <a href="{{ route('home') }}#journal" class="hover:text-accent transition" data-i18n="nav.journal">{{ __('site.nav.journal') }}</a>
                    <a href="{{ route('home') }}#sponsors" class="hover:text-accent transition" data-i18n="nav.sponsors">Sponsors</a>
                    <a href="{{ route('home') }}#venue" class="hover:text-accent transition" data-i18n="nav.venue">Venue</a>
                    <a href="{{ route('home') }}#contact" class="hover:text-accent transition" data-i18n="nav.contact">{{ __('site.nav.contact') }}</a>

                    {{-- ===================== Daftar / Keluar (swap based on login state) ===================== --}}
                    @if(session('participant_registration_id'))
                        <form action="{{ route('participant.logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="bg-highlight hover:bg-highlight/80 text-white font-bold py-2 px-4 rounded-md transition">
                                <span data-i18n="nav.logout">{{ __('site.nav.logout') }}</span>
                            </button>
                        </form>
                    @else
                        <a href="{{ route('home') }}#register" class="bg-highlight hover:bg-highlight/80 text-white font-bold py-2 px-4 rounded-md transition">{{ __('site.nav.register') ?? 'Register' }}</a>
                    @endif

                    {{-- ===================== Participant Login / Menu Exhibitor ===================== --}}
                    @if(session('participant_registration_id'))
                        <a href="{{ route('participant.dashboard') }}" class="flex items-center gap-2 bg-white/10 hover:bg-white/20 font-bold py-2 px-4 rounded-md transition">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 6.75h6m-8.25 3h10.5m-12 3h13.5m-13.5 3h8.25M5.25 3.75h13.5A2.25 2.25 0 0121 6v12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 18V6a2.25 2.25 0 012.25-2.25z" /></svg>
                            <span data-i18n="nav.participantMenu">{{ __('site.nav.participant_menu') }}</span>
                        </a>
                    @else
                        <a href="{{ route('participant.login') }}" class="bg-white text-primary hover:bg-gray-100 font-bold py-2 px-4 rounded-full transition">
                            Login
                        </a>
                    @endif

                    <div class="ml-2 flex items-center space-x-2 border-l border-white/30 pl-4">
                        <button type="button" data-theme-toggle class="text-lg leading-none" aria-label="Toggle dark mode" title="Toggle dark mode"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" /></svg></button>
                        <a href="{{ request()->fullUrlWithQuery(['lang' => 'id']) }}" data-locale="id" class="{{ app()->getLocale() == 'id' ? 'font-bold underline' : '' }}">ID</a>
                        <span>|</span>
                        <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" data-locale="en" class="{{ app()->getLocale() == 'en' ? 'font-bold underline' : '' }}">EN</a>
                    </div>
                </div>

                <div class="flex items-center lg:hidden">
                    <button @click="open = !open" class="text-white hover:text-accent focus:outline-none">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile menu -->
        <div x-show="open" @click="open = false" class="lg:hidden" x-cloak style="display: none;">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-primary">
                <a href="{{ route('home') }}#about" class="block px-3 py-2 rounded-md hover:bg-white/10" data-i18n="nav.about">{{ __('site.nav.about') }}</a>
                <a href="{{ route('home') }}#exhibitions" class="block px-3 py-2 rounded-md hover:bg-white/10" data-i18n="nav.expo">{{ __('site.nav.expo') }}</a>
                <a href="{{ route('home') }}#schedule" class="block px-3 py-2 rounded-md hover:bg-white/10" data-i18n="nav.schedule">{{ __('site.nav.schedule') }}</a>
                <a href="{{ route('home') }}#speakers" class="block px-3 py-2 rounded-md hover:bg-white/10" data-i18n="nav.speakers">{{ __('site.nav.speakers') }}</a>
                <a href="{{ route('home') }}#gallery" class="block px-3 py-2 rounded-md hover:bg-white/10" data-i18n="nav.gallery">{{ __('site.nav.gallery') }}</a>
                <a href="{{ route('home') }}#journal" class="block px-3 py-2 rounded-md hover:bg-white/10" data-i18n="nav.journal">{{ __('site.nav.journal') }}</a>
                <a href="{{ route('home') }}#sponsors" class="block px-3 py-2 rounded-md hover:bg-white/10" data-i18n="nav.sponsors">Sponsors</a>
                <a href="{{ route('home') }}#venue" class="block px-3 py-2 rounded-md hover:bg-white/10" data-i18n="nav.venue">Venue</a>
                <a href="{{ route('home') }}#contact" class="block px-3 py-2 rounded-md hover:bg-white/10" data-i18n="nav.contact">{{ __('site.nav.contact') }}</a>

                {{-- ===================== Daftar / Keluar (mobile, swap based on login state) ===================== --}}
                @if(session('participant_registration_id'))
                    <form action="{{ route('participant.logout') }}" method="POST" class="mt-2">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-md bg-highlight font-bold">
                            <span data-i18n="nav.logout">{{ __('site.nav.logout') }}</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('home') }}#register" class="block px-3 py-2 rounded-md bg-highlight font-bold mt-2">{{ __('site.nav.register') ?? 'Register' }}</a>
                @endif

                {{-- ===================== Participant Login / Menu Exhibitor (mobile) ===================== --}}
                @if(session('participant_registration_id'))
                    <a href="{{ route('participant.dashboard') }}" class="block px-3 py-2 rounded-md bg-white/10 font-bold mt-2"><span data-i18n="nav.participantMenu">{{ __('site.nav.participant_menu') }}</span></a>
                @else
                    <a href="{{ route('participant.login') }}" class="block px-3 py-2 rounded-md bg-white text-primary font-bold mt-2">Login</a>
                @endif

                <div class="px-3 py-2 flex space-x-2">
                    <button type="button" data-theme-toggle class="text-lg leading-none" aria-label="Toggle dark mode" title="Toggle dark mode"><svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" /></svg></button>
                        <a href="{{ request()->fullUrlWithQuery(['lang' => 'id']) }}" data-locale="id" class="{{ app()->getLocale() == 'id' ? 'font-bold underline' : '' }}">ID</a>
                    <span>|</span>
                        <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}" data-locale="en" class="{{ app()->getLocale() == 'en' ? 'font-bold underline' : '' }}">EN</a>
                </div>
            </div>
        </div>
    </nav>

    <main class="grow">
        @yield('content')
    </main>

    <footer class="bg-ink text-white mt-12 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4">FASHION & F&B FESTIVAL 2027</h3>
                    <p class="text-gray-300">{{ app()->getLocale() === 'id' ? 'Ruang temu kreator fashion, chef, brand lokal, dan pencinta kuliner.' : 'A meeting place for fashion creators, chefs, local brands, and food lovers.' }}</p>
                    <p class="text-gray-300">Jakarta, Indonesia</p>
                    <a href="{{ route('home') }}#contact" class="mt-3 inline-block text-accent hover:text-white">{{ __('site.footer.contact') }}</a>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4" data-i18n="footer.quickLinks">Quick Links</h3>
                    <ul class="grid grid-cols-2 gap-x-6 gap-y-2">
                        <li><a href="{{ route('home') }}#about" class="text-gray-300 hover:text-accent" data-i18n="nav.about">{{ __('site.nav.about') }}</a></li>
                        <li><a href="{{ route('home') }}#exhibitions" class="text-gray-300 hover:text-accent" data-i18n="nav.expo">{{ __('site.nav.expo') }}</a></li>
                        <li><a href="{{ route('home') }}#schedule" class="text-gray-300 hover:text-accent" data-i18n="nav.schedule">{{ __('site.nav.schedule') }}</a></li>
                        <li><a href="{{ route('home') }}#speakers" class="text-gray-300 hover:text-accent" data-i18n="nav.speakers">{{ __('site.nav.speakers') }}</a></li>
                        <li><a href="{{ route('home') }}#gallery" class="text-gray-300 hover:text-accent" data-i18n="nav.gallery">{{ __('site.nav.gallery') }}</a></li>
                        <li><a href="{{ route('home') }}#sponsors" class="text-gray-300 hover:text-accent" data-i18n="nav.sponsors">{{ __('site.nav.sponsors') }}</a></li>
                        <li><a href="{{ route('home') }}#journal" class="text-gray-300 hover:text-accent" data-i18n="nav.journal">{{ __('site.nav.journal') }}</a></li>
                        <li><a href="{{ route('home') }}#venue" class="text-gray-300 hover:text-accent" data-i18n="nav.venue">{{ __('site.nav.venue') }}</a></li>
                        <li><a href="{{ route('home') }}#contact" class="text-gray-300 hover:text-accent" data-i18n="nav.contact">{{ __('site.footer.contact') }}</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4" data-i18n="footer.contact">{{ __('site.footer.contact') }}</h3>
                    <p class="text-gray-300">{{ __('site.footer.whatsapp') }}</p>
                    <p class="mt-2 text-gray-300">{{ __('site.footer.contact_note') }}</p>
                </div>
            </div>
            <div class="border-t border-gray-700 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Fashion & F&B Festival. All rights reserved.</p>
                <p class="mt-2 text-sm space-x-4">
                    <a href="{{ route('terms') }}" class="hover:text-accent transition">Terms of Service</a>
                    <span>·</span>
                    <a href="{{ route('privacy') }}" class="hover:text-accent transition">Privacy Policy</a>
                </p>
            </div>
        </div>
    </footer>

</body>
</html>
