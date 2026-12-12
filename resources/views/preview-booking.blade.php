<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Booth | Fashion &amp; F&amp;B Festival 2027</title>
    <style>
        :root {
            color-scheme: light;
            --bg: #f7f4f2;
            --panel: #fff;
            --ink: #25201d;
            --muted: #6f6660;
            --line: #e2dad4;
            --warn: #fff1c9;
            --warn-ink: #5a4300;
            --ok: #dff3e4;
            --ok-ink: #16452a;
            font-family: Inter, "Segoe UI", Arial, sans-serif;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 20px;
            background: var(--bg);
            color: var(--ink);
            font: 15px/1.5 Inter, "Segoe UI", Arial, sans-serif;
        }
        .wrap { max-width: 1440px; margin: 0 auto; display: grid; gap: 16px; }
        header { display: flex; flex-wrap: wrap; align-items: end; justify-content: space-between; gap: 12px; }
        h1 { margin: 0; font: 700 1.65rem/1.1 "Space Grotesk", "Segoe UI", sans-serif; }
        .sub { margin: 4px 0 0; color: var(--muted); }
        .header-right { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
        .stats { display: flex; flex-wrap: wrap; gap: 8px; }
        .stat { min-width: 100px; padding: 6px 12px; border: 1px solid var(--line); border-top: 4px solid var(--ink); border-radius: 8px; background: var(--panel); }
        .stat b { display: block; font-size: 1.15rem; font-variant-numeric: tabular-nums; }
        .stat span { color: var(--muted); font-size: .72rem; letter-spacing: .04em; text-transform: uppercase; }
        .filters { display: flex; flex-wrap: wrap; gap: 8px; padding: 7px 10px; border: 1px solid var(--line); border-radius: 8px; background: var(--panel); }
        .filters label { display: inline-flex; align-items: center; gap: 6px; font-size: .8rem; }
        .booth-layout {
            display: grid;
            grid-template-columns: minmax(0, .8fr) minmax(340px, 1.3fr) minmax(0, .8fr);
            grid-template-areas: "fb map fashion";
            gap: 16px;
            align-items: start;
        }
        .category-fb { grid-area: fb; }
        .category-fashion { grid-area: fashion; }
        .map-column { grid-area: map; min-width: 0; }
        .card { min-width: 0; padding: 16px; border: 1px solid var(--line); border-radius: 12px; background: var(--panel); }
        .card h2 { margin: 0; font-size: 1rem; font-weight: 700; }
        .category-heading { display: flex; align-items: center; gap: 9px; }
        .category-count { margin-left: auto; color: var(--muted); font-size: .8rem; white-space: nowrap; }
        .category-card p { margin: 4px 0 10px; color: var(--muted); font-size: .85rem; }
        .booth-list { max-height: 700px; overflow: auto; margin: 0; padding: 0; list-style: none; }
        .booth-list li { display: flex; align-items: center; gap: 9px; padding: 8px 4px; border-top: 1px solid #eee9e5; border-radius: 6px; font-size: .8rem; }
        .booth-list li:first-child { border-top: 0; }
        .booth-list b { flex: none; min-width: 2rem; padding: 2px 4px; border-radius: 4px; text-align: center; font-variant-numeric: tabular-nums; }
        .booth-list b.green, .legend i.green { background: #7ed957; }
        .booth-list b.pink, .legend i.pink { background: #ff66c4; }
        .status-pill { flex: none; margin-left: auto; padding: 1px 9px; border: 1px solid var(--line); border-radius: 99px; color: var(--muted); font-size: .72rem; }
        .status-pill.filled { border-color: var(--ink); background: var(--ink); color: #fff; }
        .map-card { padding: 10px; }
        .legend { display: flex; flex-wrap: wrap; gap: 6px 12px; margin-top: 10px; color: var(--muted); font-size: .75rem; }
        .legend span { display: inline-flex; align-items: center; gap: 6px; }
        .legend i { width: 12px; height: 12px; border-radius: 3px; }
        .search-row { margin-top: 12px; }
        .hint { margin: 8px 0 0; color: var(--muted); font-size: .85rem; text-align: center; }
        .booth-list li { cursor: pointer; }
        .booth-list li:hover { background: var(--bg); }
        .search-row input { width: 100%; padding: 9px 11px; border: 1px solid var(--line); border-radius: 8px; background: var(--bg); color: var(--ink); font: inherit; }
        .legend-box { display: flex; flex-wrap: wrap; gap: 8px 14px; padding: 7px 10px; border: 1px solid var(--line); border-radius: 8px; background: var(--panel); }
        body.readonly { padding: 10px; overflow: visible; }
        body.readonly .wrap { max-width: none; }
        body.readonly .booth-layout { grid-template-columns: minmax(0, 1fr); grid-template-areas: "map"; }
        body.readonly .category-fb, body.readonly .category-fashion { display: none; }
        body.readonly .map-column { max-width: 440px; width: 100%; margin: 0 auto; }
        @media (max-width: 980px) {
            body { padding: 14px; }
            .booth-layout { grid-template-columns: minmax(0, 1fr); grid-template-areas: "map" "fb" "fashion"; }
            .map-column { width: min(100%, 560px); margin: 0 auto; }
            .booth-list {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 0 12px;
                max-height: none;
                overflow: visible;
            }
            .booth-list li {
                display: grid;
                grid-template-columns: 2rem minmax(0, 1fr);
                align-items: start;
            }
            .booth-list .status-pill {
                grid-column: 2;
                justify-self: start;
                margin-left: 0;
            }
        }
        @media (max-width: 520px) {
            h1 { font-size: 1.4rem; }
            .stats { width: 100%; }
            .stat { flex: 1; min-width: 0; }
        }
    </style>
</head>
<body class="{{ $readonly ? 'readonly' : '' }}">
<div class="wrap">
    <header>
        <div>
            <h1>Booking Booth Exhibitor</h1>
            <p class="sub">Fashion &amp; F&amp;B Festival 2027 · Blok M Hub, Jakarta Selatan</p>
        </div>
        <div class="header-right">
            <div class="stats" aria-live="polite">
                <div class="stat fb"><b id="sFb">0/15</b><span>F&amp;B dipesan</span></div>
                <div class="stat fashion"><b id="sFashion">0/15</b><span>Fashion dipesan</span></div>
                <div class="stat"><b id="sFree">30</b><span>Tersedia</span></div>
            </div>
            @if($readonly)
                <div class="filters">
                    <label><input type="checkbox" id="chkAvail" checked> Tersedia</label>
                    <label><input type="checkbox" id="chkBooked" checked> Dipesan</label>
                </div>
            @endif
        </div>
    </header>

    <main class="booth-layout">
        <aside class="category-fb">
            <section class="card category-card" aria-labelledby="headingFb">
                <div class="category-heading">
                    <h2 id="headingFb">Booth F&amp;B</h2>
                    <span class="category-count" id="cFb"></span>
                </div>
                <p>Makanan dan minuman, sisi kiri denah.</p>
                <ul class="booth-list" id="listFb"></ul>
            </section>
        </aside>

        <section class="map-column" aria-label="Denah booth">
            <div class="card map-card">
                @include('partials.booth-map', ['bookedBooths' => $bookedBooths])
                <div class="legend" aria-label="Keterangan denah">
                    <span><i class="pink"></i><i class="green"></i>Tersedia</span>
                    <span><i style="background:repeating-linear-gradient(45deg,#ff66c4 0 3px,#8a3b6b 3px 5px)"></i>Diproses</span>
                    <span><i style="background:#4a3f3a"></i>Dipesan</span>
                    <span><i style="background:#7f665a"></i>P (penanda)</span>
                </div>
            </div>

            @unless($readonly)
                <div class="search-row">
                    <input type="search" id="searchBox" inputmode="numeric" placeholder="Cari nomor booth, misalnya 27" aria-label="Cari nomor booth">
                </div>
                <p class="hint">Arahkan kursor untuk detail, klik booth untuk booking.</p>
            @endunless
        </section>

        <aside class="category-fashion">
            <section class="card category-card" aria-labelledby="headingFashion">
                <div class="category-heading">
                    <h2 id="headingFashion">Booth Fashion</h2>
                    <span class="category-count" id="cFashion"></span>
                </div>
                <p>Busana dan aksesori, sisi kanan denah.</p>
                <ul class="booth-list" id="listFashion"></ul>
            </section>
        </aside>
    </main>
</div>

@include('partials.booth-card')
<script>
(function () {
    var greenBooths = @json(config('event.booth_green'));
    var booths = Array.from(document.querySelectorAll(".booth"));
    var labels = { available: "Tersedia", pending: "Diproses", booked: "Dipesan", own: "Milik Anda" };

    function update() {
        var reserved = { fb: 0, fashion: 0 };
        var lists = { fb: document.getElementById("listFb"), fashion: document.getElementById("listFashion") };
        lists.fb.textContent = lists.fashion.textContent = "";

        for (var id = 1; id <= 30; id++) {
            var category = id <= 15 ? "fb" : "fashion";
            var state = window.BoothCard.status(id);
            if (state !== "available") reserved[category]++;

            var item = document.createElement("li");
            var number = document.createElement("b");
            var label = document.createElement("span");
            var status = document.createElement("span");
            number.textContent = id;
            number.className = greenBooths.indexOf(id) !== -1 ? "green" : "pink";
            label.textContent = "Booth " + id;
            status.className = "status-pill" + (state !== "available" ? " filled" : "");
            status.textContent = labels[state];
            item.dataset.boothOpen = id;
            item.tabIndex = 0;
            item.addEventListener("keydown", function (event) {
                if (event.key === "Enter") window.BoothCard.open(event.currentTarget.dataset.boothOpen);
            });
            item.append(number, label, status);
            lists[category].appendChild(item);
        }

        document.getElementById("sFb").textContent = reserved.fb + "/15";
        document.getElementById("sFashion").textContent = reserved.fashion + "/15";
        document.getElementById("sFree").textContent = 30 - reserved.fb - reserved.fashion;
        document.getElementById("cFb").textContent = reserved.fb + " dari 15 dipesan";
        document.getElementById("cFashion").textContent = reserved.fashion + " dari 15 dipesan";
    }

    function filter() {
        var showAvailable = document.getElementById("chkAvail").checked;
        var showBooked = document.getElementById("chkBooked").checked;
        booths.forEach(function (booth) {
            booth.classList.toggle("dim", booth.dataset.status === "available" ? !showAvailable : !showBooked);
        });
    }

    document.addEventListener("booth:change", update);
    update();

    if (@json($readonly)) {
        document.getElementById("chkAvail").addEventListener("change", filter);
        document.getElementById("chkBooked").addEventListener("change", filter);
        return;
    }

    document.getElementById("searchBox").addEventListener("input", function (event) {
        var value = event.target.value.trim();
        if (/^(?:[1-9]|[12][0-9]|30)$/.test(value)) window.BoothCard.open(value);
    });
})();
</script>
</body>
</html>
