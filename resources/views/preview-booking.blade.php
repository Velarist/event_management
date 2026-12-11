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
            --fb: #f08a24;
            --fb-soft: #fde4c8;
            --fb-select: #d9301f;
            --fashion: #8b5cf6;
            --fashion-soft: #e7defd;
            --fashion-select: #e0218a;
            --stage: #8fd36a;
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
        .stat.fb { border-top-color: var(--fb); }
        .stat.fashion { border-top-color: var(--fashion); }
        .stat b { display: block; font-size: 1.15rem; font-variant-numeric: tabular-nums; }
        .stat span { color: var(--muted); font-size: .72rem; letter-spacing: .04em; text-transform: uppercase; }
        .filters { display: flex; flex-wrap: wrap; gap: 8px; padding: 7px 10px; border: 1px solid var(--line); border-radius: 8px; background: var(--panel); }
        .filters label { display: inline-flex; align-items: center; gap: 6px; font-size: .8rem; }
        .booth-layout {
            display: grid;
            grid-template-columns: minmax(0, .8fr) minmax(340px, 1.3fr) minmax(0, .8fr);
            grid-template-areas: "fb map fashion" "fb panel fashion";
            gap: 16px;
            align-items: start;
        }
        .category-fb { grid-area: fb; }
        .category-fashion { grid-area: fashion; }
        .map-column { grid-area: map; min-width: 0; }
        .booking-panel { grid-area: panel; }
        .card { min-width: 0; padding: 16px; border: 1px solid var(--line); border-radius: 12px; background: var(--panel); }
        .category-card { border-top: 5px solid var(--category); }
        .category-fb .category-card { --category: var(--fb); }
        .category-fashion .category-card { --category: var(--fashion); }
        .card h2 { margin: 0; font-size: 1rem; font-weight: 700; }
        .category-heading { display: flex; align-items: center; gap: 9px; }
        .category-dot { width: 14px; height: 14px; border-radius: 4px; background: var(--category); }
        .category-count { margin-left: auto; color: var(--muted); font-size: .8rem; white-space: nowrap; }
        .category-card p { margin: 4px 0 10px; color: var(--muted); font-size: .85rem; }
        .booth-list { max-height: 700px; overflow: auto; margin: 0; padding: 0; list-style: none; }
        .booth-list li { display: flex; align-items: center; gap: 9px; padding: 8px 4px; border-top: 1px solid #eee9e5; border-radius: 6px; font-size: .8rem; }
        .booth-list li:first-child { border-top: 0; }
        .booth-list li.go { cursor: pointer; }
        .booth-list li.go:hover { background: var(--bg); }
        .booth-list b { min-width: 2rem; color: var(--category); font-variant-numeric: tabular-nums; }
        .status-pill { flex: none; margin-left: auto; padding: 1px 9px; border: 1px solid var(--line); border-radius: 99px; color: var(--muted); font-size: .72rem; }
        .status-pill.filled { border-color: var(--category); background: var(--category); color: #fff; }
        .map-card { padding: 10px; }
        .booth-map { display: block; width: 100%; height: auto; }
        .booth-map text { font-family: Inter, "Segoe UI", Arial, sans-serif; text-anchor: middle; }
        .map-outline { stroke: #8c5cf0; stroke-width: 3; }
        .map-center-line { stroke: #9c8e86; stroke-opacity: .45; stroke-dasharray: 4 6; }
        .map-stage rect { fill: var(--stage); stroke: var(--panel); stroke-width: 2; }
        .map-stage text { fill: #17350a; font-size: 13px; font-weight: 700; letter-spacing: .12em; }
        .map-section-label { font-size: 12px; font-weight: 700; text-anchor: start !important; }
        .map-fb-label { fill: #b85b08; }
        .map-fashion-label { fill: #7041d5; }
        .booth-marker rect { fill: #7d6459; stroke: var(--panel); stroke-width: 2; }
        .booth-marker text { fill: #fff; font-size: 13px; font-weight: 700; }
        .booth { cursor: pointer; outline: none; }
        .booth rect { stroke: var(--panel); stroke-width: 2; transition: filter .15s, stroke-width .15s; }
        .booth text { fill: var(--ink); font-size: 13px; font-weight: 700; pointer-events: none; }
        .booth-fb rect { fill: var(--fb-soft); }
        .booth-fashion rect { fill: var(--fashion-soft); }
        .booth-fb:not(.booked):not(.pending) rect { stroke: var(--fb); }
        .booth-fashion:not(.booked):not(.pending) rect { stroke: var(--fashion); }
        .booth-fb.booked rect { fill: var(--fb); }
        .booth-fashion.booked rect { fill: var(--fashion); }
        .booth-fashion.booked text { fill: #fff; }
        .booth.pending rect { fill: #f2c65a; }
        .booth.selected.booth-fb rect { fill: var(--fb-select); stroke: var(--ink); stroke-width: 3; }
        .booth.selected.booth-fashion rect { fill: var(--fashion-select); stroke: var(--ink); stroke-width: 3; }
        .booth.selected text { fill: #fff; }
        .booth.own rect { stroke: var(--ink); stroke-width: 3; }
        .booth:focus-visible rect { stroke: var(--ink); stroke-width: 4; }
        .booth.hi-avail { opacity: .46; }
        .booth.hi-booked { opacity: 1; }
        .map-gate rect:first-child { fill: #a40f0f; }
        .map-gate .gate-red { fill: #ee1c1c; }
        .map-gate .gate-light { fill: #f4e9df; }
        .map-gate .gate-post { fill: #f2cfa0; stroke: #e5791c; stroke-width: 3; }
        .map-gate .gate-base { fill: #201818; }
        .map-gate .gate-mark { fill: #d6453a; }
        .map-gate text { fill: var(--muted); font-size: 10px; font-weight: 700; }
        .legend { display: flex; flex-wrap: wrap; gap: 6px 12px; margin-top: 10px; color: var(--muted); font-size: .75rem; }
        .legend span { display: inline-flex; align-items: center; gap: 6px; }
        .legend i { width: 12px; height: 12px; border-radius: 3px; }
        .search-row { margin-bottom: 12px; }
        .search-row input { width: 100%; padding: 9px 11px; border: 1px solid var(--line); border-radius: 8px; background: var(--bg); color: var(--ink); font: inherit; }
        .empty-state, .booth-card p { color: var(--muted); font-size: .88rem; }
        .booth-card .booth-no { margin-bottom: 2px; color: var(--muted); font-size: .78rem; letter-spacing: .06em; text-transform: uppercase; }
        .booth-card h2 { margin: 0 0 10px; font-size: 1.25rem; }
        .booth-card p { margin: 8px 0 14px; }
        button, .button-link { display: inline-block; border: 1px solid var(--ink); border-radius: 8px; padding: 8px 14px; background: var(--ink); color: #fff; font: 500 .9rem Inter, "Segoe UI", Arial, sans-serif; text-align: center; text-decoration: none; cursor: pointer; }
        button:disabled { opacity: .55; cursor: default; }
        .button-link.whatsapp { width: 100%; border-color: #1b8c50; background: #1b8c50; }
        .legend-box { display: flex; flex-wrap: wrap; gap: 8px 14px; padding: 7px 10px; border: 1px solid var(--line); border-radius: 8px; background: var(--panel); }
        body.readonly { padding: 10px; overflow: visible; }
        body.readonly .wrap { max-width: none; }
        body.readonly .booth-layout { grid-template-columns: minmax(0, 1fr); grid-template-areas: "map"; }
        body.readonly .category-fb, body.readonly .category-fashion, body.readonly .booking-panel { display: none; }
        body.readonly .map-column { max-width: 440px; width: 100%; margin: 0 auto; }
        .map-booth-info { margin-top: 10px; padding: 10px 12px; border: 1px solid var(--line); border-left: 4px solid var(--ink); border-radius: 8px; background: var(--panel); }
        .map-booth-info strong { display: block; }
        .map-booth-info span { color: var(--muted); font-size: .85rem; }
        @media (max-width: 1100px) {
            .booth text { font-size: 17px; }
            .booth-marker text { font-size: 15px; }
            .map-section-label { font-size: 14px; }
            .map-stage text { font-size: 14px; }
            .map-gate text { font-size: 12px; }
        }
        @media (max-width: 980px) {
            body { padding: 14px; }
            .booth-layout { grid-template-columns: minmax(0, 1fr); grid-template-areas: "map" "panel" "fb" "fashion"; }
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
                    <span class="category-dot" aria-hidden="true"></span>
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
                <div class="map-booth-info" id="mapBoothInfo" aria-live="polite" aria-atomic="true">
                    <strong id="mapBoothTitle">Arahkan kursor ke booth</strong>
                    <span id="mapBoothDescription">Status dan kategori booth akan tampil di sini.</span>
                </div>
                <div class="legend" aria-label="Keterangan denah">
                    <span><i style="background:#fde4c8;border:1px solid #f08a24"></i>F&amp;B tersedia</span>
                    <span><i style="background:#f08a24"></i>F&amp;B dipesan</span>
                    <span><i style="background:#e7defd;border:1px solid #8b5cf6"></i>Fashion tersedia</span>
                    <span><i style="background:#8b5cf6"></i>Fashion dipesan</span>
                    <span><i style="background:#7d6459"></i>Penanda P1–P6</span>
                </div>
            </div>

            @unless($readonly)
                <section class="card booking-panel" aria-label="Detail dan pemesanan booth">
                    <div class="search-row">
                        <input type="search" id="searchBox" inputmode="numeric" placeholder="Cari nomor booth, misalnya 27" aria-label="Cari nomor booth">
                    </div>
                    <div id="panelContent" class="empty-state">
                        Pilih booth pada denah atau daftar untuk melihat ketersediaan dan memulai booking.
                    </div>
                </section>
            @endunless
        </section>

        <aside class="category-fashion">
            <section class="card category-card" aria-labelledby="headingFashion">
                <div class="category-heading">
                    <span class="category-dot" aria-hidden="true"></span>
                    <h2 id="headingFashion">Booth Fashion</h2>
                    <span class="category-count" id="cFashion"></span>
                </div>
                <p>Busana dan aksesori, sisi kanan denah.</p>
                <ul class="booth-list" id="listFashion"></ul>
            </section>
        </aside>
    </main>
</div>

<script>
(function () {
    var data = @json($bookedBooths);
    var canBook = @json($canBook);
    var bookingRegistration = @json($bookingRegistrationData);
    var readonly = @json($readonly);
    var csrfToken = "{{ csrf_token() }}";
    var booths = Array.from(document.querySelectorAll(".booth"));
    var selectedId = null;
    var boothIds = Array.from({ length: 30 }, function (_, index) { return index + 1; });

    function categoryFor(id) {
        return Number(id) <= 15 ? "fb" : "fashion";
    }

    function isOwn(id) {
        var owned = bookingRegistration && bookingRegistration.booth_numbers;
        return Array.isArray(owned) && owned.map(Number).includes(Number(id));
    }

    function isReserved(info) {
        return !!info && (info.status === "pending" || info.status === "booked");
    }

    function statusText(info) {
        if (!info) return "Tersedia";
        return info.status === "pending" ? "Diproses" : "Dipesan";
    }

    function updateReadonlyHighlights() {
        var showAvailable = document.getElementById("chkAvail").checked;
        var showBooked = document.getElementById("chkBooked").checked;

        booths.forEach(function (booth) {
            var info = data[booth.dataset.id];
            booth.classList.toggle("hi-avail", showAvailable && !isReserved(info));
            booth.classList.toggle("hi-booked", showBooked && isReserved(info));
        });
    }

    function showBoothInfo(booth) {
        var info = data[booth.dataset.id];
        var category = categoryFor(booth.dataset.id) === "fb" ? "F&B" : "Fashion";
        var status = statusText(info);
        document.getElementById("mapBoothTitle").textContent = "Booth " + booth.dataset.id + " · " + category;
        document.getElementById("mapBoothDescription").textContent = status + (info && info.name ? " · " + info.name : "");
        document.getElementById("mapBoothInfo").style.borderLeftColor = category === "F&B" ? "var(--fb)" : "var(--fashion)";
    }

    booths.forEach(function (booth) {
        booth.addEventListener("mouseenter", function () { showBoothInfo(booth); });
        booth.addEventListener("focus", function () { showBoothInfo(booth); });
        booth.addEventListener("click", function () { showBoothInfo(booth); });
    });

    function updateListsAndStats() {
        var totals = { fb: 0, fashion: 0 };
        var reserved = { fb: 0, fashion: 0 };

        boothIds.forEach(function (id) {
            var category = categoryFor(id);
            totals[category]++;
            if (isReserved(data[String(id)])) reserved[category]++;
        });

        document.getElementById("sFb").textContent = reserved.fb + "/" + totals.fb;
        document.getElementById("sFashion").textContent = reserved.fashion + "/" + totals.fashion;
        document.getElementById("sFree").textContent = (30 - reserved.fb - reserved.fashion);
        document.getElementById("cFb").textContent = reserved.fb + " dari 15 dipesan";
        document.getElementById("cFashion").textContent = reserved.fashion + " dari 15 dipesan";

        [
            { category: "fb", listId: "listFb", first: 1, last: 15 },
            { category: "fashion", listId: "listFashion", first: 16, last: 30 }
        ].forEach(function (group) {
            var list = document.getElementById(group.listId);
            list.textContent = "";

            for (var id = group.first; id <= group.last; id++) {
                var info = data[String(id)];
                var item = document.createElement("li");
                var number = document.createElement("b");
                var label = document.createElement("span");
                var status = document.createElement("span");

                number.textContent = "#" + id;
                label.textContent = "Booth " + id;
                status.className = "status-pill" + (isReserved(info) ? " filled" : "");
                status.textContent = isOwn(id) ? "Milik Anda" : statusText(info);
                item.append(number, label, status);
                item.classList.add("go");
                item.addEventListener("click", function (selected) {
                    return function () { selectBooth(String(selected)); };
                }(id));
                list.appendChild(item);
            }
        });
    }

    function refreshFillStates() {
        booths.forEach(function (booth) {
            var info = data[booth.dataset.id];
            booth.classList.toggle("pending", !!info && info.status === "pending");
            booth.classList.toggle("booked", !!info && info.status === "booked");
            booth.classList.toggle("own", isOwn(booth.dataset.id));
            booth.classList.toggle("selected", booth.dataset.id === selectedId);
        });
        updateListsAndStats();
    }

    function paymentUrl(boothNumbers) {
        var message = "Halo, saya ingin melakukan pembayaran booth Expo." +
            "\nNama: " + (bookingRegistration ? bookingRegistration.name : "") +
            "\nKode registrasi: " + (bookingRegistration ? bookingRegistration.registration_code : "") +
            "\nNomor booth: " + boothNumbers.join(", ");
        return "https://wa.me/{{ config('event.booth_whatsapp') }}?text=" + encodeURIComponent(message);
    }

    function renderPanel(id) {
        var panel = document.getElementById("panelContent");
        if (!panel) return;

        var info = data[id] || { status: "available", name: null };
        var category = categoryFor(id) === "fb" ? "F&amp;B" : "Fashion";
        var selectedCount = bookingRegistration
            ? (bookingRegistration.booth_numbers || []).length
            : 0;

        if (isOwn(id)) {
            var boothNumbers = bookingRegistration.booth_numbers || [];
            panel.innerHTML =
                '<div class="booth-card">' +
                    '<div class="booth-no">' + category + ' · Pilihan Anda tersimpan</div>' +
                    '<h2>Booth ' + boothNumbers.join(", ") + '</h2>' +
                    '<p>Pilihan booth Anda sudah tersimpan. Lanjutkan pembayaran untuk konfirmasi.</p>' +
                    '<a class="button-link whatsapp" href="' + paymentUrl(boothNumbers) + '" target="_blank" rel="noopener">Bayar via WhatsApp</a>' +
                '</div>';
            return;
        }

        if (info.status === "pending") {
            panel.innerHTML =
                '<div class="booth-card"><div class="booth-no">' + category + ' · Booth</div>' +
                '<h2>No. ' + id + '</h2><p>Booth ini sedang dalam proses booking. Silakan pilih booth lain atau cek kembali nanti.</p></div>';
            return;
        }

        if (info.status === "booked") {
            panel.innerHTML =
                '<div class="booth-card"><div class="booth-no">' + category + ' · Booth</div>' +
                '<h2>No. ' + id + '</h2><p>' +
                (info.name ? 'Ditempati oleh <strong>' + escapeHtml(info.name) + '</strong>.' : "Sudah dipesan.") +
                '</p></div>';
            return;
        }

        var content =
            '<div class="booth-card">' +
                '<div class="booth-no">' + category + ' · Booth</div>' +
                '<h2>No. ' + id + '</h2>' +
                '<p>' + (canBook
                    ? "Booth ini masih tersedia dan dapat dipesan."
                    : "Denah informasi saja. Selesaikan registrasi dan verifikasi sebagai exhibitor untuk melakukan booking.") +
                '</p>';

        if (canBook) {
            content += '<p>Booth terpilih: ' + selectedCount + '/3</p>';
            content += selectedCount < 3
                ? '<button id="bookBtn" type="button">Booking booth ini</button>'
                : '<p>Maksimal 3 booth sudah tercapai.</p>';
        } else {
            content += '<a class="button-link" href="{{ route('home') }}#register">Daftar sebagai exhibitor</a>';
        }

        panel.innerHTML = content + '</div>';
        var bookButton = document.getElementById("bookBtn");
        if (bookButton) {
            bookButton.addEventListener("click", function () { reserveBooth(id); });
        }
    }

    function escapeHtml(value) {
        return String(value || "").replace(/[&<>"']/g, function (character) {
            return {
                "&": "&amp;",
                "<": "&lt;",
                ">": "&gt;",
                '"': "&quot;",
                "'": "&#39;"
            }[character];
        });
    }

    function selectBooth(id) {
        selectedId = id;
        refreshFillStates();
        renderPanel(id);
    }

    function reserveBooth(id) {
        var button = document.getElementById("bookBtn");
        if (!canBook || !button) return;

        button.disabled = true;
        fetch("{{ route('expo.booking.reserve', ['boothNumber' => '__BOOTH__']) }}".replace("__BOOTH__", id), {
            method: "POST",
            headers: {
                "X-CSRF-TOKEN": csrfToken,
                "Accept": "application/json"
            }
        }).then(function (response) {
            return response.json().then(function (payload) {
                if (!response.ok) {
                    throw new Error(payload.message || "Booking gagal.");
                }
                return payload;
            });
        }).then(function () {
            data[id] = { status: "pending", name: "Anda" };
            if (!bookingRegistration.booth_numbers) bookingRegistration.booth_numbers = [];
            bookingRegistration.booth_numbers.push(Number(id));
            refreshFillStates();
            renderPanel(id);
        }).catch(function (error) {
            window.alert(error.message || "Booking gagal. Silakan coba lagi.");
            button.disabled = false;
        });
    }

    if (readonly) {
        document.getElementById("chkAvail").addEventListener("change", updateReadonlyHighlights);
        document.getElementById("chkBooked").addEventListener("change", updateReadonlyHighlights);
        updateReadonlyHighlights();
        updateListsAndStats();
        return;
    }

    booths.forEach(function (booth) {
        booth.addEventListener("click", function () { selectBooth(booth.dataset.id); });
        booth.addEventListener("keydown", function (event) {
            if (event.key === "Enter" || event.key === " ") {
                event.preventDefault();
                selectBooth(booth.dataset.id);
            }
        });
    });

    document.getElementById("searchBox").addEventListener("input", function (event) {
        var value = event.target.value.trim();
        if (!/^(?:[1-9]|[12][0-9]|30)$/.test(value)) return;
        var booth = document.querySelector('.booth[data-id="' + value + '"]');
        if (booth) {
            selectBooth(value);
            booth.scrollIntoView({ behavior: "smooth", block: "center" });
        }
    });

    refreshFillStates();
})();
</script>
</body>
</html>
