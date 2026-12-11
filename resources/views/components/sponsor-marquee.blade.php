{{--
    Komponen Sponsor Marquee
    ------------------------
    Pakai di halaman: <x-sponsor-marquee :sponsors="$sponsors" />
    (kirim koleksi $sponsors yang sudah di-load dari controller, biar tidak query ulang)

    Atau biarkan komponen ini query sendiri:
        <x-sponsor-marquee />
        <x-sponsor-marquee :event-id="$congressEvent->id" />
        <x-sponsor-marquee :speed="20" />
        <x-sponsor-marquee :levels="['platinum', 'gold']" />

    Self-contained: CSS & JS ada di file ini, tidak perlu didaftarkan di
    vite.config.js — cocok dengan layout yang load Tailwind/Alpine lewat CDN.
--}}
@props([
    'sponsors' => null,   // kalau dikirim dari luar, tidak query ulang
    'speed' => 30,
    'eventId' => null,
    'levels' => null,     // null = tampilkan semua level
])

@php
    if (is_null($sponsors)) {
        $query = \App\Models\Sponsor::query()->ordered();

        if ($eventId) {
            $query->forEvent($eventId);
        }

        if (is_array($levels) && count($levels)) {
            $query->whereIn('level', $levels);
        }

        $sponsors = $query->get();
    }

    $levelLabels = [
        'platinum' => 'Platinum',
        'gold' => 'Gold',
        'silver' => 'Silver',
        'bronze' => 'Bronze',
        'partner' => 'Partner',
    ];
@endphp

@if($sponsors->count() > 0)
    <div
        class="sponsor-marquee-wrapper"
        data-marquee
        style="--marquee-speed: {{ $speed }}s;"
    >
        <div class="sponsor-marquee-track">
            @foreach ($sponsors as $sponsor)
                <div class="sponsor-marquee-item" data-level="{{ $sponsor->level }}">
                    @if($sponsor->website)
                        <a href="{{ $sponsor->website }}" target="_blank" rel="noopener noreferrer" title="{{ $sponsor->name }} ({{ $levelLabels[$sponsor->level] ?? $sponsor->level }})">
                    @endif

                    @if($sponsor->logo)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($sponsor->logo) }}" alt="{{ $sponsor->name }}" loading="lazy">
                    @else
                        <span class="sponsor-marquee-fallback">{{ $sponsor->name }}</span>
                    @endif

                    @if($sponsor->website)
                        </a>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    @once
        <style>
            .sponsor-marquee-wrapper {
                overflow: hidden;
                width: 100%;
                position: relative;
                padding: 1.5rem 0;
                -webkit-mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
                mask-image: linear-gradient(to right, transparent, black 10%, black 90%, transparent);
            }

            .sponsor-marquee-track {
                display: flex;
                align-items: center;
                width: max-content;
                animation: sponsor-scroll var(--marquee-speed, 30s) linear infinite;
                will-change: transform;
            }

            .sponsor-marquee-wrapper:hover .sponsor-marquee-track {
                animation-play-state: paused;
            }

            .sponsor-marquee-item {
                flex: 0 0 auto;
                padding: 0 2.5rem;
                display: flex;
                align-items: center;
                justify-content: center;
                min-height: 60px;
            }

            .sponsor-marquee-item img {
                max-height: 60px;
                width: auto;
                filter: grayscale(100%);
                opacity: 0.7;
                transition: filter 0.3s ease, opacity 0.3s ease, transform 0.3s ease;
            }

            .sponsor-marquee-item img:hover {
                filter: grayscale(0%);
                opacity: 1;
                transform: scale(1.05);
            }

            .sponsor-marquee-item[data-level="platinum"] img,
            .sponsor-marquee-item[data-level="gold"] img {
                max-height: 72px;
            }

            .sponsor-marquee-fallback {
                font-weight: 600;
                color: #6b7280;
                white-space: nowrap;
                font-size: 0.95rem;
            }

            @keyframes sponsor-scroll {
                from { transform: translateX(0); }
                to   { transform: translateX(-50%); }
            }

            @media (max-width: 640px) {
                .sponsor-marquee-item { padding: 0 1.5rem; }
                .sponsor-marquee-item img { max-height: 40px; }
                .sponsor-marquee-item[data-level="platinum"] img,
                .sponsor-marquee-item[data-level="gold"] img { max-height: 48px; }
            }
        </style>

        <script>
            function initSponsorMarquees() {
                document.querySelectorAll('[data-marquee]').forEach((wrapper) => {
                    const track = wrapper.querySelector('.sponsor-marquee-track');
                    if (!track || track.dataset.initialized === 'true') return;

                    const originalHTML = track.innerHTML;
                    if (!originalHTML.trim()) return;

                    const fillTrack = () => {
                        track.innerHTML = originalHTML;
                        let safety = 0;
                        while (track.scrollWidth < wrapper.clientWidth * 2 && safety < 15) {
                            track.innerHTML += originalHTML;
                            safety++;
                        }
                        track.innerHTML += originalHTML;
                    };

                    fillTrack();
                    track.dataset.initialized = 'true';

                    let resizeTimer;
                    window.addEventListener('resize', () => {
                        clearTimeout(resizeTimer);
                        resizeTimer = setTimeout(fillTrack, 200);
                    });
                });
            }

            if (document.readyState === 'loading') {
                document.addEventListener('DOMContentLoaded', initSponsorMarquees);
            } else {
                initSponsorMarquees();
            }

            document.addEventListener('livewire:navigated', initSponsorMarquees);
        </script>
    @endonce
@endif
