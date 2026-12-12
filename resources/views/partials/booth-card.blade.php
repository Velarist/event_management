{{-- Kartu detail booth: hover = pratinjau, klik = disematkan + aksi booking. --}}
<style>
    .bc { position: absolute; z-index: 60; width: 268px; padding: 14px 16px; border: 1px solid #e2dad4; border-radius: 12px; background: #fff; color: #25201d; box-shadow: 0 12px 32px rgba(37,32,29,.18); font: 14px/1.45 Inter, "Segoe UI", Arial, sans-serif; text-align: left; }
    .bc[hidden] { display: none; }
    .bc:not(.pinned) { pointer-events: none; }
    .bc h3 { margin: 0; font-size: 1.15rem; font-weight: 700; }
    .bc dl { display: grid; grid-template-columns: auto 1fr; gap: 3px 12px; margin: 10px 0 0; }
    .bc dt { color: #6f6660; }
    .bc dd { margin: 0; text-align: right; font-weight: 600; overflow-wrap: anywhere; }
    .bc p { margin: 10px 0 0; color: #6f6660; font-size: .82rem; }
    .bc p.error { color: #b3261e; }
    .bc-pill { display: inline-block; margin-bottom: 6px; padding: 1px 10px; border-radius: 99px; font-size: .72rem; font-weight: 700; }
    .bc-pill.available { background: #dff3e4; color: #16452a; }
    .bc-pill.pending { background: #fff1c9; color: #5a4300; }
    .bc-pill.booked { background: #4a3f3a; color: #fff; }
    .bc-pill.own { background: #dbe6ff; color: #16307a; }
    .bc-close { position: absolute; top: 8px; right: 10px; border: 0; padding: 2px 6px; background: none; color: #6f6660; font-size: 20px; line-height: 1; cursor: pointer; }
    .bc:not(.pinned) .bc-close { display: none; }
    .bc-action { display: block; width: 100%; margin-top: 10px; padding: 9px 12px; border: 1px solid #25201d; border-radius: 8px; background: #25201d; color: #fff; font: 600 .88rem Inter, "Segoe UI", Arial, sans-serif; text-align: center; text-decoration: none; cursor: pointer; }
    .bc-action.alt { background: #fff; color: #25201d; }
    .bc-action.whatsapp { border-color: #1b8c50; background: #1b8c50; }
    .bc-action:disabled { opacity: .55; cursor: default; }
</style>
<div class="bc" id="boothCard" role="dialog" aria-live="polite" aria-labelledby="boothCardTitle" hidden></div>
<script>
(function () {
    var data = @json((object) $bookedBooths);
    var canBook = @json($canBook);
    var registration = @json($bookingRegistrationData);
    var readonly = @json($readonly ?? false);
    var card = document.getElementById("boothCard");
    var pinned = null;
    var message = "";
    var price = "Rp " + Number(@json(config('event.booth_price'))).toLocaleString("id-ID");
    var labels = { available: "Tersedia", pending: "Sedang diproses", booked: "Sudah dipesan", own: "Pilihan Anda" };

    function svgBooth(id) { return document.querySelector('.booth-map .booth[data-id="' + id + '"]'); }
    function owned() { return ((registration && registration.booth_numbers) || []).map(Number); }
    function info(id) { return data[String(id)] || null; }
    function status(id) {
        if (owned().indexOf(Number(id)) !== -1) return "own";
        return info(id) ? (info(id).status || "booked") : "available";
    }
    function category(id) { return Number(id) <= 15 ? "F&B" : "Fashion"; }

    function escapeHtml(value) {
        return String(value || "").replace(/[&<>"']/g, function (c) {
            return { "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c];
        });
    }

    function paint() {
        document.querySelectorAll(".booth-map .booth").forEach(function (booth) {
            var id = booth.dataset.id;
            var state = info(id) ? (info(id).status || "booked") : "available";
            booth.classList.toggle("pending", state === "pending");
            booth.classList.toggle("booked", state === "booked");
            booth.classList.toggle("own", status(id) === "own");
            booth.classList.toggle("selected", id === pinned);
            booth.dataset.status = state;
            booth.setAttribute("aria-label", "Booth " + id + " (" + category(id) + ") — " + labels[status(id)]);
        });
    }

    function actions(id, state) {
        var numbers = owned();
        if (state === "own") {
            var text = "Halo, saya ingin melakukan pembayaran booth Expo.\nNama: " + registration.name +
                "\nKode registrasi: " + registration.registration_code + "\nNomor booth: " + numbers.join(", ");
            return '<p>Booth Anda: ' + numbers.join(", ") + '. QR booth dikirim ke email Anda. Lanjutkan pembayaran untuk konfirmasi.</p>' +
                '<a class="bc-action whatsapp" target="_blank" rel="noopener" href="https://wa.me/{{ config('event.booth_whatsapp') }}?text=' +
                encodeURIComponent(text) + '">Bayar via WhatsApp</a>';
        }
        if (state !== "available") return "<p>Silakan pilih booth lain.</p>";
        if (readonly) {
            return '<a class="bc-action" target="_top" href="{{ route('expo.booking') }}?booth=' + id + '">Booking booth ini</a>';
        }
        if (canBook) {
            if (numbers.length >= 3) return "<p>Maksimal 3 booth sudah tercapai.</p>";
            return '<button type="button" class="bc-action" data-reserve="' + id + '">Booking booth ini</button>' +
                "<p>Booth terpilih " + numbers.length + "/3. Pilihan tidak bisa dibatalkan sendiri.</p>";
        }
        if (registration) return "<p>Akun Anda belum bisa memilih booth (khusus exhibitor terverifikasi yang belum dikonfirmasi).</p>";
        return "<p>Booking khusus exhibitor terverifikasi.</p>" +
            '<a class="bc-action" target="_top" href="{{ route('home') }}#register">Daftar sebagai exhibitor</a>' +
            '<a class="bc-action alt" target="_top" href="{{ route('participant.login') }}">Masuk</a>';
    }

    function render(id) {
        var state = status(id);
        var owner = state === "booked" && info(id) ? info(id).name : "";
        card.innerHTML =
            '<button type="button" class="bc-close" aria-label="Tutup">&times;</button>' +
            '<span class="bc-pill ' + state + '">' + labels[state] + "</span>" +
            '<h3 id="boothCardTitle">Booth ' + id + "</h3>" +
            "<dl><dt>Kategori</dt><dd>" + escapeHtml(category(id)) + "</dd>" +
            "<dt>Sisi denah</dt><dd>" + (Number(id) <= 15 ? "Kiri" : "Kanan") + "</dd>" +
            "<dt>Harga</dt><dd>" + price + "</dd>" +
            (owner ? "<dt>Pemesan</dt><dd>" + escapeHtml(owner) + "</dd>" : "") + "</dl>" +
            (message ? '<p class="error">' + escapeHtml(message) + "</p>" : "") +
            (pinned ? actions(id, state) : "<p>" + (state === "available" ? "Klik untuk booking." : "Klik untuk detail.") + "</p>");
    }

    // Kartu ditaruh di samping booth (koordinat halaman, aman juga di dalam iframe).
    function place(id) {
        var booth = svgBooth(id);
        if (!booth) return;
        var box = booth.getBoundingClientRect();
        var width = document.documentElement.clientWidth;
        var left = box.right + 10;
        var top = box.top;
        if (left + card.offsetWidth > width - 8) left = box.left - card.offsetWidth - 10;
        if (left < 8) {
            left = Math.max(8, Math.min(box.left + box.width / 2 - card.offsetWidth / 2, width - card.offsetWidth - 8));
            top = box.bottom + 10;
        }
        top = Math.min(top + window.scrollY, Math.max(8, document.documentElement.scrollHeight - card.offsetHeight - 8));
        card.style.left = left + window.scrollX + "px";
        card.style.top = top + "px";
    }

    function show(id) {
        card.hidden = false;
        card.classList.toggle("pinned", pinned !== null);
        render(id);
        place(id);
    }

    function open(id) {
        pinned = String(id);
        message = "";
        paint();
        var booth = svgBooth(id);
        if (booth) booth.scrollIntoView({ block: "nearest" });
        show(pinned);
        card.scrollIntoView({ block: "nearest" });
    }

    function close() {
        pinned = null;
        message = "";
        card.hidden = true;
        paint();
    }

    function reserve(id, button) {
        button.disabled = true;
        button.textContent = "Memproses...";
        fetch("{{ route('expo.booking.reserve', ['boothNumber' => '__BOOTH__']) }}".replace("__BOOTH__", id), {
            method: "POST",
            headers: { "X-CSRF-TOKEN": "{{ csrf_token() }}", "Accept": "application/json" }
        }).then(function (response) {
            if (response.redirected) throw new Error("Sesi berakhir. Silakan masuk kembali.");
            return response.json().then(function (payload) {
                if (!response.ok) {
                    if (response.status === 409) data[id] = { status: "pending", name: "" };
                    throw new Error(payload.message || "Booking gagal.");
                }
            });
        }).then(function () {
            data[id] = { status: "pending", name: "Anda" };
            registration.booth_numbers = owned().concat(Number(id));
            message = "";
        }).catch(function (error) {
            message = error.message || "Booking gagal. Silakan coba lagi.";
        }).then(function () {
            paint();
            if (pinned === String(id)) show(pinned);
            document.dispatchEvent(new CustomEvent("booth:change"));
        });
    }

    document.querySelectorAll(".booth-map .booth").forEach(function (booth) {
        ["mouseenter", "focus"].forEach(function (type) {
            booth.addEventListener(type, function () { if (!pinned) show(booth.dataset.id); });
        });
        ["mouseleave", "blur"].forEach(function (type) {
            booth.addEventListener(type, function () { if (!pinned) card.hidden = true; });
        });
        booth.addEventListener("keydown", function (event) {
            if (event.key !== "Enter" && event.key !== " ") return;
            event.preventDefault();
            open(booth.dataset.id);
            var action = card.querySelector(".bc-action");
            if (action) action.focus();
        });
    });

    card.addEventListener("click", function (event) {
        event.stopPropagation();
        if (event.target.closest(".bc-close")) return close();
        var button = event.target.closest("[data-reserve]");
        if (button) reserve(button.dataset.reserve, button);
    });

    document.addEventListener("click", function (event) {
        var trigger = event.target.closest(".booth-map .booth, [data-booth-open]");
        if (trigger) return open(trigger.dataset.id || trigger.dataset.boothOpen);
        close();
    });
    document.addEventListener("keydown", function (event) { if (event.key === "Escape") close(); });
    window.addEventListener("resize", function () { if (pinned) place(pinned); });

    document.body.appendChild(card);
    window.BoothCard = { open: open, status: status };
    paint();

    var requested = new URLSearchParams(window.location.search).get("booth");
    if (/^([1-9]|[12][0-9]|30)$/.test(requested || "")) {
        window.addEventListener("load", function () { open(requested); });
    }
})();
</script>
