@extends('layouts.app')

@section('title', 'Floor Plan | Fashion & F&B Festival 2027')

@section('content')
<style>
    .expo-floorplan {
        --fb: #f08a24;
        --fb-soft: #fde4c8;
        --fashion: #8b5cf6;
        --fashion-soft: #e7defd;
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
    .floorplan-card.fb { grid-area: fb; border-top: 5px solid var(--fb); }
    .floorplan-card.fashion { grid-area: fashion; border-top: 5px solid var(--fashion); }
    .floorplan-card.fb h2, .floorplan-card.fb .booth-number { color: #b85b08; }
    .floorplan-card.fashion h2, .floorplan-card.fashion .booth-number { color: #7041d5; }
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
    .floorplan-list .booth-number {
        min-width: 2rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }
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
    .booth-map { display: block; width: 100%; height: auto; overflow: visible; }
    .booth-map text { font-family: "DM Sans", sans-serif; text-anchor: middle; }
    .map-outline { stroke: #8c5cf0; stroke-width: 3; }
    .map-center-line { stroke: #9c8e86; stroke-opacity: .45; stroke-dasharray: 4 6; }
    .map-stage rect { fill: #8fd36a; stroke: #fff; stroke-width: 2; }
    .map-stage text { fill: #17350a; font-size: 13px; font-weight: 700; letter-spacing: .12em; }
    .map-section-label { font-size: 12px; font-weight: 700; text-anchor: start !important; }
    .map-fb-label { fill: #b85b08; }
    .map-fashion-label { fill: #7041d5; }
    .booth-marker rect { fill: #7d6459; stroke: #fff; stroke-width: 2; }
    .booth-marker text { fill: #fff; font-size: 13px; font-weight: 700; }
    .booth { cursor: pointer; outline: none; }
    .booth rect { stroke: #fff; stroke-width: 2; transition: filter .15s, stroke-width .15s; }
    .booth:hover rect, .booth:focus-visible rect { filter: brightness(.94); stroke: #25201d; stroke-width: 4; }
    .booth text { fill: #25201d; font-size: 13px; font-weight: 700; pointer-events: none; }
    .booth-fb rect { fill: var(--fb-soft); stroke: var(--fb); }
    .booth-fashion rect { fill: var(--fashion-soft); stroke: var(--fashion); }
    .booth.booked.booth-fb rect { fill: var(--fb); }
    .booth.booked.booth-fashion rect { fill: var(--fashion); }
    .booth.booked.booth-fashion text { fill: #fff; }
    .map-gate rect:first-child { fill: #a40f0f; }
    .map-gate .gate-red { fill: #ee1c1c; }
    .map-gate .gate-light { fill: #f4e9df; }
    .map-gate .gate-post { fill: #f2cfa0; stroke: #e5791c; stroke-width: 3; }
    .map-gate .gate-base { fill: #201818; }
    .map-gate .gate-mark { fill: #d6453a; }
    .map-gate text { fill: var(--muted); font-size: 10px; font-weight: 700; }
    .floorplan-legend { display: flex; flex-wrap: wrap; gap: 8px 14px; padding: 12px 4px 2px; color: var(--muted); font-size: .8rem; }
    .floorplan-legend span { display: inline-flex; align-items: center; gap: 6px; }
    .floorplan-legend i { width: 13px; height: 13px; border-radius: 3px; }
    .booth-info { min-height: 104px; margin-top: 12px; padding: 14px 16px; border: 1px solid var(--line); border-left: 4px solid #8b5cf6; border-radius: 10px; background: #fff; }
    .booth-info .eyebrow { margin: 0 0 3px; color: var(--muted); font-size: .72rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
    .booth-info h2 { margin: 0; font-size: 1.05rem; font-weight: 700; }
    .booth-info p { margin: 4px 0 0; color: var(--muted); font-size: .88rem; }
    @media (max-width: 1100px) {
        .booth text { font-size: 17px; }
        .booth-marker text { font-size: 15px; }
        .map-section-label { font-size: 14px; }
        .map-stage text { font-size: 14px; }
        .map-gate text { font-size: 12px; }
    }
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
                    <li>
                        <span class="booth-number">#{{ $boothId }}</span>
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
                <span><i style="background:#fde4c8;border:1px solid #f08a24"></i>F&amp;B tersedia</span>
                <span><i style="background:#f08a24"></i>F&amp;B dipesan</span>
                <span><i style="background:#e7defd;border:1px solid #8b5cf6"></i>Fashion tersedia</span>
                <span><i style="background:#8b5cf6"></i>Fashion dipesan</span>
                <span><i style="background:#7d6459"></i>Penanda P1–P6</span>
            </div>
            <section class="booth-info" id="boothInfo" aria-live="polite" aria-atomic="true">
                <p class="eyebrow" id="boothInfoEyebrow">Informasi booth</p>
                <h2 id="boothInfoTitle">Arahkan kursor ke booth</h2>
                <p id="boothInfoDescription">Pilih atau fokuskan booth untuk melihat zona dan status pemesanannya.</p>
            </section>
        </div>

        <aside class="floorplan-card fashion" aria-labelledby="floorplan-fashion">
            <h2 id="floorplan-fashion">Booth Fashion <span class="text-sm font-normal text-gray-500">(16–30)</span></h2>
            <p>Busana dan aksesori, sisi kanan denah.</p>
            <ul class="floorplan-list">
                @foreach(range(16, 30) as $boothId)
                    @php($booth = $bookedBooths[(string) $boothId] ?? null)
                    <li>
                        <span class="booth-number">#{{ $boothId }}</span>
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
<script>
(() => {
    const infoEyebrow = document.getElementById('boothInfoEyebrow');
    const infoTitle = document.getElementById('boothInfoTitle');
    const infoDescription = document.getElementById('boothInfoDescription');
    const booths = document.querySelectorAll('.booth-map .booth');

    function showBoothInfo(booth) {
        const category = booth.dataset.category === 'fb' ? 'F&B' : 'Fashion';
        const status = booth.dataset.status;
        infoEyebrow.textContent = category + ' · ' + (status === 'available' ? 'Tersedia' : status === 'pending' ? 'Sedang diproses' : 'Sudah dipesan');
        infoTitle.textContent = 'Booth ' + booth.dataset.id;
        infoDescription.textContent = booth.dataset.owner
            ? 'Dipesan atas nama ' + booth.dataset.owner + '.'
            : status === 'available' ? 'Booth ini belum dipesan.' : 'Pemesanan booth sedang diproses.';
        document.getElementById('boothInfo').style.borderLeftColor = category === 'F&B' ? '#f08a24' : '#8b5cf6';
    }

    booths.forEach((booth) => {
        booth.addEventListener('mouseenter', () => showBoothInfo(booth));
        booth.addEventListener('focus', () => showBoothInfo(booth));
        booth.addEventListener('click', () => showBoothInfo(booth));
    });
})();
</script>
@endsection
