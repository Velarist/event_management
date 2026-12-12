@extends('layouts.app')

@section('title', 'Floor Plan | Fashion & F&B Festival 2027')

@section('content')
<style>
    .expo-floorplan {
        --ink: #25201d;
        --muted: #6f6660;
        --line: #e2dad4;
        color: var(--ink);
    }
    .floorplan-grid {
        display: grid;
        grid-template-columns: minmax(180px, .75fr) minmax(320px, 1fr) minmax(180px, .75fr);
        grid-template-areas: "fb map fashion";
        gap: 20px;
        align-items: start;
    }
    .floorplan-card {
        min-width: 0;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: #fff;
        padding: 16px;
    }
    .floorplan-card h2 {
        margin: 0;
        font-size: 1rem;
        font-weight: 700;
    }
    .floorplan-card p {
        margin: 4px 0 10px;
        color: var(--muted);
        font-size: .85rem;
    }
    .floorplan-card.fb { grid-area: fb; }
    .floorplan-card.fashion { grid-area: fashion; }
    .floorplan-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    .floorplan-list li {
        display: flex;
        gap: 9px;
        align-items: flex-start;
        padding: 8px 0;
        border-top: 1px solid #eee9e5;
        font-size: .8rem;
    }
    .floorplan-list li:first-child { border-top: 0; }
    .floorplan-list li { cursor: pointer; border-radius: 6px; }
    .floorplan-list li:hover { background: #f7f4f2; }
    .floorplan-list .booth-number {
        flex: none;
        min-width: 2rem;
        border-radius: 4px;
        padding: 2px 4px;
        text-align: center;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }
    .booth-number.green, .floorplan-legend i.green { background: #7ed957; }
    .booth-number.pink, .floorplan-legend i.pink { background: #ff66c4; }
    .floorplan-list small {
        display: block;
        color: var(--muted);
        overflow-wrap: anywhere;
    }
    .floorplan-map {
        min-width: 0;
        overflow: visible;
        border: 1px solid var(--line);
        border-radius: 12px;
        background: #fff;
        padding: 10px;
    }
    .floorplan-map-column { grid-area: map; min-width: 0; }
    .floorplan-legend { display: flex; flex-wrap: wrap; gap: 8px 14px; padding: 12px 4px 2px; color: var(--muted); font-size: .8rem; }
    .floorplan-legend span { display: inline-flex; align-items: center; gap: 6px; }
    .floorplan-legend i { width: 13px; height: 13px; border-radius: 3px; }
    @media (max-width: 980px) {
        .floorplan-grid {
            grid-template-columns: minmax(0, 1fr);
            grid-template-areas: "map" "fb" "fashion";
        }
        .floorplan-list {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0 16px;
        }
        .floorplan-list li {
            display: grid;
            grid-template-columns: 2rem minmax(0, 1fr);
            align-items: start;
        }
        .floorplan-list li > span:last-child { min-width: 0; }
    }
</style>

<section class="expo-floorplan mx-auto max-w-[1440px] px-4 py-10 sm:px-6 lg:px-8">
    <div class="mb-6">
        <p class="text-sm font-semibold uppercase tracking-[0.2em] text-primary">Fashion &amp; F&amp;B Festival 2027</p>
        <h1 class="mt-2 text-3xl font-bold text-gray-900">Floor Plan</h1>
        <p class="mt-2 text-sm text-gray-600">30 booth dibagi ke zona F&amp;B di sisi kiri dan Fashion di sisi kanan.</p>
    </div>

    <div class="floorplan-grid">
        <aside class="floorplan-card fb" aria-labelledby="floorplan-fb">
            <h2 id="floorplan-fb">Booth F&amp;B <span class="text-sm font-normal text-gray-500">(1–15)</span></h2>
            <p>Makanan dan minuman, sisi kiri denah.</p>
            <ul class="floorplan-list">
                @foreach(range(1, 15) as $boothId)
                    @php($booth = $bookedBooths[(string) $boothId] ?? null)
                    <li data-booth-open="{{ $boothId }}" tabindex="0" role="button">
                        <span class="booth-number {{ in_array($boothId, config('event.booth_green'), true) ? 'green' : 'pink' }}">{{ $boothId }}</span>
                        <span>
                            Booth {{ $boothId }}
                            <small>{{ $booth['label'] ?? 'Tersedia' }}</small>
                        </span>
                    </li>
                @endforeach
            </ul>
        </aside>

        <div class="floorplan-map-column">
            <div class="floorplan-map">
                @include('partials.booth-map', ['bookedBooths' => $bookedBooths])
            </div>
            <div class="floorplan-legend" aria-label="Keterangan denah">
                <span><i class="pink"></i><i class="green"></i>Tersedia</span>
                <span><i style="background:repeating-linear-gradient(45deg,#ff66c4 0 3px,#8a3b6b 3px 5px)"></i>Diproses</span>
                <span><i style="background:#4a3f3a"></i>Dipesan</span>
                <span><i style="background:#7f665a"></i>P (penanda)</span>
            </div>
        </div>

        <aside class="floorplan-card fashion" aria-labelledby="floorplan-fashion">
            <h2 id="floorplan-fashion">Booth Fashion <span class="text-sm font-normal text-gray-500">(16–30)</span></h2>
            <p>Busana dan aksesori, sisi kanan denah.</p>
            <ul class="floorplan-list">
                @foreach(range(16, 30) as $boothId)
                    @php($booth = $bookedBooths[(string) $boothId] ?? null)
                    <li data-booth-open="{{ $boothId }}" tabindex="0" role="button">
                        <span class="booth-number {{ in_array($boothId, config('event.booth_green'), true) ? 'green' : 'pink' }}">{{ $boothId }}</span>
                        <span>
                            Booth {{ $boothId }}
                            <small>{{ $booth['label'] ?? 'Tersedia' }}</small>
                        </span>
                    </li>
                @endforeach
            </ul>
        </aside>
    </div>
</section>
@include('partials.booth-card')
<script>
(() => {
    const rows = document.querySelectorAll('[data-booth-open]');
    rows.forEach((row) => row.addEventListener('keydown', (event) => {
        if (event.key === 'Enter') window.BoothCard.open(row.dataset.boothOpen);
    }));
    document.addEventListener('booth:change', () => rows.forEach((row) => {
        if (window.BoothCard.status(row.dataset.boothOpen) === 'own') row.querySelector('small').textContent = 'Pilihan Anda';
    }));
})();
</script>
@endsection
