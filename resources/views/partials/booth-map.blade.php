@php
    $static = $static ?? false;
    $greenBooths = config('event.booth_green');

    // Koordinat mengikuti gambar denah asli (454 x 901).
    // id => [x, y, lebar, tinggi, x nomor, y nomor]
    $boothLayout = [
        1 => [40, 283, 58, 50, 70, 314],
        2 => [40, 333, 58, 50, 68, 358],
        3 => [40, 383, 58, 53, 70, 413],
        4 => [42, 469, 58, 47, 70, 493],
        5 => [42, 516, 58, 52, 70, 536],
        6 => [42, 596, 58, 46, 70, 623],
        7 => [42, 642, 58, 44, 70, 661],
        8 => [98, 222, 58, 60, 124, 252],
        9 => [98, 282, 58, 47, 128, 300],
        10 => [98, 329, 58, 53, 125, 350],
        11 => [98, 382, 58, 54, 128, 413],
        12 => [100, 469, 56, 47, 125, 490],
        13 => [100, 516, 56, 52, 127, 543],
        14 => [100, 596, 56, 50, 127, 625],
        15 => [100, 646, 58, 52, 127, 679],
        16 => [314, 288, 58, 53, 343, 311],
        17 => [314, 341, 58, 61, 344, 373],
        18 => [314, 442, 58, 56, 343, 475],
        19 => [314, 498, 58, 57, 345, 528],
        20 => [314, 555, 58, 53, 346, 582],
        21 => [314, 675, 58, 66, 345, 713],
        22 => [372, 227, 59, 53, 401, 257],
        23 => [372, 280, 59, 55, 403, 311],
        24 => [372, 335, 59, 53, 406, 365],
        25 => [372, 388, 59, 47, 408, 418],
        26 => [372, 442, 59, 54, 401, 472],
        27 => [372, 496, 59, 62, 404, 526],
        28 => [372, 558, 59, 50, 401, 591],
        29 => [373, 625, 58, 55, 399, 657],
        30 => [373, 680, 58, 61, 399, 715],
    ];
    // [x, y, lebar, tinggi]
    $boothMarkers = [
        [40, 223, 58, 52], [42, 436, 58, 33], [42, 686, 58, 51],
        [314, 227, 58, 61], [314, 402, 58, 40], [314, 626, 58, 49],
    ];
@endphp

<svg @if($static) xmlns="http://www.w3.org/2000/svg" @endif class="booth-map" viewBox="0 0 454 901" role="{{ $static ? 'img' : 'group' }}" aria-label="Denah 30 booth Fashion &amp; F&amp;B">
    <style>
        .booth-map text { font-family: Arial, Helvetica, sans-serif; font-size: 20px; font-weight: 400; fill: #000; stroke: none; text-anchor: middle; dominant-baseline: central; pointer-events: none; }
        .booth-map .map-green { fill: #7ed957; }
        .booth-map .map-pink { fill: #ff66c4; }
        .booth-map .map-brown { fill: #7f665a; }
        .booth-map .booth { cursor: pointer; outline: none; }
        .booth-map .booth-base { stroke: #fff; stroke-opacity: .55; stroke-width: 1; transition: filter .15s; }
        .booth-map .booth-state { fill: transparent; }
        .booth-map .booth-ring { fill: none; stroke: transparent; stroke-width: 4; }
        .booth-map .booth:hover .booth-base { filter: brightness(.9); }
        .booth-map .booth.own .booth-ring { stroke: #1d4ed8; }
        .booth-map .booth.selected .booth-ring,
        .booth-map .booth:hover .booth-ring,
        .booth-map .booth:focus-visible .booth-ring { stroke: #111; }
        .booth-map .booth.pending .booth-state { fill: url(#boothPending); }
        .booth-map .booth.booked .booth-state { fill: #25201d; fill-opacity: .78; }
        .booth-map .booth.booked text { fill: #fff; }
        .booth-map .booth.selected text { font-weight: 700; }
        .booth-map .booth.dim { opacity: .2; }
    </style>
    <defs>
        <pattern id="boothPending" width="10" height="10" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
            <rect width="4" height="10" fill="#25201d" fill-opacity=".35"></rect>
        </pattern>
    </defs>
    <rect width="454" height="901" fill="#fff"></rect>

    <rect x="0" y="7" width="389" height="5" fill="#8c52ff"></rect>
    <rect class="map-green" x="2" y="4" width="174" height="155"></rect>
    <text transform="translate(101 90) rotate(-90)">PODIUM</text>
    <rect class="map-green" x="389" y="0" width="65" height="167"></rect>
    <text transform="translate(414 69) rotate(90)">TRIBUN</text>

    @foreach($boothMarkers as [$x, $y, $w, $h])
        <g aria-hidden="true">
            <rect class="map-brown" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}"></rect>
            <text x="{{ $x + $w / 2 }}" y="{{ $y + $h / 2 }}">P</text>
        </g>
    @endforeach

    @foreach($boothLayout as $id => [$x, $y, $w, $h, $tx, $ty])
        @php
            $category = $id <= 15 ? 'fb' : 'fashion';
            $color = in_array($id, $greenBooths, true) ? 'green' : 'pink';
            $info = $bookedBooths[(string) $id] ?? null;
            $status = $info ? ($info['status'] ?? 'booked') : 'available';
            $owner = $info['name'] ?? '';
            $statusLabel = ['pending' => 'Sedang diproses', 'booked' => 'Sudah dipesan'][$status] ?? 'Tersedia';
            $title = 'Booth ' . $id . ' (' . ($category === 'fb' ? 'F&B' : 'Fashion') . ') — ' . $statusLabel
                . ($owner !== '' ? ' a.n. ' . $owner : '');
        @endphp
        <g
            class="booth {{ $status }}"
            @unless($static)
                data-id="{{ $id }}"
                data-category="{{ $category }}"
                data-status="{{ $status }}"
                data-owner="{{ $owner }}"
                role="button"
                tabindex="0"
                aria-label="{{ $title }}"
            @endunless
        >
            <rect class="booth-base map-{{ $color }}" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}"></rect>
            <rect class="booth-state" x="{{ $x }}" y="{{ $y }}" width="{{ $w }}" height="{{ $h }}"></rect>
            <rect class="booth-ring" x="{{ $x + 2 }}" y="{{ $y + 2 }}" width="{{ $w - 4 }}" height="{{ $h - 4 }}"></rect>
            <text x="{{ $tx }}" y="{{ $ty }}">{{ $id }}</text>
        </g>
    @endforeach

    {{-- Gerbang masuk --}}
    <g aria-hidden="true">
        <rect x="168" y="729" width="125" height="24" rx="8" fill="#a50000"></rect>
        <rect x="137" y="746" width="187" height="11" fill="#ff1f1f"></rect>
        <rect x="134" y="757" width="192" height="10" fill="#e8e8e8"></rect>
        @foreach([0, 161] as $dx)
            <g transform="translate({{ $dx }} 0)">
                <rect x="134" y="760" width="32" height="5" fill="#f4c430"></rect>
                <rect x="137" y="765" width="26" height="4" fill="#111"></rect>
                <rect x="141" y="768" width="18" height="70" fill="#f47b20"></rect>
                <rect x="145" y="772" width="10" height="63" rx="5" fill="#eee"></rect>
                <rect x="132" y="838" width="36" height="40" fill="#000"></rect>
                <rect x="136" y="843" width="28" height="29" rx="4" fill="#fff"></rect>
                <path d="M138 848H162M138 855H162M138 862H162M138 869H162" stroke="#e8332c" stroke-width="5" stroke-dasharray="7 1.5" fill="none"></path>
            </g>
        @endforeach
        @foreach([[120, 853], [329, 853]] as [$x, $y])
            <rect x="{{ $x }}" y="{{ $y }}" width="12" height="25" fill="#000"></rect>
        @endforeach
        @foreach([[122, 798], [127, 782], [331, 782], [336, 798]] as [$x, $y])
            <rect x="{{ $x }}" y="{{ $y }}" width="3" height="{{ 853 - $y }}" fill="#2e8b3d"></rect>
            <rect x="{{ $x - .5 }}" y="{{ $y }}" width="4" height="6" rx="2" fill="#e8d44d"></rect>
        @endforeach
    </g>
</svg>
