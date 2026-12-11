@php
    $boothLayout = [
        ['id' => 1, 'x' => 40, 'y' => 285, 'w' => 58, 'h' => 50],
        ['id' => 2, 'x' => 40, 'y' => 335, 'w' => 58, 'h' => 48],
        ['id' => 3, 'x' => 40, 'y' => 383, 'w' => 58, 'h' => 52],
        ['id' => 4, 'x' => 40, 'y' => 468, 'w' => 58, 'h' => 50],
        ['id' => 5, 'x' => 40, 'y' => 518, 'w' => 58, 'h' => 49],
        ['id' => 6, 'x' => 40, 'y' => 596, 'w' => 58, 'h' => 44],
        ['id' => 7, 'x' => 40, 'y' => 640, 'w' => 58, 'h' => 45],
        ['id' => 8, 'x' => 98, 'y' => 223, 'w' => 58, 'h' => 58],
        ['id' => 9, 'x' => 98, 'y' => 281, 'w' => 58, 'h' => 49],
        ['id' => 10, 'x' => 98, 'y' => 330, 'w' => 58, 'h' => 53],
        ['id' => 11, 'x' => 98, 'y' => 383, 'w' => 58, 'h' => 52],
        ['id' => 12, 'x' => 98, 'y' => 468, 'w' => 58, 'h' => 50],
        ['id' => 13, 'x' => 98, 'y' => 518, 'w' => 58, 'h' => 49],
        ['id' => 14, 'x' => 98, 'y' => 596, 'w' => 58, 'h' => 50],
        ['id' => 15, 'x' => 98, 'y' => 646, 'w' => 58, 'h' => 52],
        ['id' => 16, 'x' => 315, 'y' => 282, 'w' => 58, 'h' => 58],
        ['id' => 17, 'x' => 315, 'y' => 340, 'w' => 58, 'h' => 62],
        ['id' => 18, 'x' => 315, 'y' => 440, 'w' => 58, 'h' => 57],
        ['id' => 19, 'x' => 315, 'y' => 497, 'w' => 58, 'h' => 58],
        ['id' => 20, 'x' => 315, 'y' => 555, 'w' => 58, 'h' => 52],
        ['id' => 21, 'x' => 315, 'y' => 675, 'w' => 58, 'h' => 65],
        ['id' => 22, 'x' => 373, 'y' => 227, 'w' => 57, 'h' => 53],
        ['id' => 23, 'x' => 373, 'y' => 280, 'w' => 57, 'h' => 55],
        ['id' => 24, 'x' => 373, 'y' => 335, 'w' => 57, 'h' => 55],
        ['id' => 25, 'x' => 373, 'y' => 390, 'w' => 57, 'h' => 45],
        ['id' => 26, 'x' => 373, 'y' => 442, 'w' => 57, 'h' => 55],
        ['id' => 27, 'x' => 373, 'y' => 497, 'w' => 57, 'h' => 56],
        ['id' => 28, 'x' => 373, 'y' => 553, 'w' => 57, 'h' => 54],
        ['id' => 29, 'x' => 373, 'y' => 625, 'w' => 57, 'h' => 55],
        ['id' => 30, 'x' => 373, 'y' => 680, 'w' => 57, 'h' => 60],
    ];
    $boothMarkers = [
        ['id' => 'P1', 'x' => 40, 'y' => 223, 'w' => 58, 'h' => 52],
        ['id' => 'P2', 'x' => 40, 'y' => 438, 'w' => 58, 'h' => 30],
        ['id' => 'P3', 'x' => 40, 'y' => 685, 'w' => 58, 'h' => 52],
        ['id' => 'P4', 'x' => 315, 'y' => 227, 'w' => 58, 'h' => 55],
        ['id' => 'P5', 'x' => 315, 'y' => 402, 'w' => 58, 'h' => 38],
        ['id' => 'P6', 'x' => 315, 'y' => 627, 'w' => 58, 'h' => 48],
    ];
@endphp

<svg class="booth-map" viewBox="0 0 454 900" role="group" aria-label="Denah 30 booth Fashion dan F&B">
    <line x1="0" y1="5" x2="389" y2="5" class="map-outline"></line>
    <g class="map-stage">
        <rect x="2" y="4" width="173" height="154"></rect>
        <text transform="translate(103 81) rotate(-90)" text-anchor="middle">PODIUM</text>
        <rect x="389" y="0" width="65" height="165"></rect>
        <text transform="translate(414 82) rotate(90)" text-anchor="middle">TRIBUN</text>
    </g>
    <text class="map-section-label map-fb-label" x="40" y="210">F&amp;B</text>
    <text class="map-section-label map-fashion-label" x="315" y="210">FASHION</text>
    <line x1="235" y1="200" x2="235" y2="720" class="map-center-line"></line>

    @foreach($boothMarkers as $marker)
        <g class="booth-marker" aria-hidden="true">
            <rect x="{{ $marker['x'] }}" y="{{ $marker['y'] }}" width="{{ $marker['w'] }}" height="{{ $marker['h'] }}"></rect>
            <text x="{{ $marker['x'] + ($marker['w'] / 2) }}" y="{{ $marker['y'] + ($marker['h'] / 2) + 4 }}">{{ $marker['id'] }}</text>
        </g>
    @endforeach

    @foreach($boothLayout as $booth)
        @php
            $id = (string) $booth['id'];
            $category = $booth['id'] <= 15 ? 'fb' : 'fashion';
            $status = $bookedBooths[$id]['status'] ?? (isset($bookedBooths[$id]) ? 'booked' : 'available');
            $owner = $bookedBooths[$id]['name'] ?? '';
            $statusLabel = $status === 'pending'
                ? 'Sedang diproses'
                : ($status === 'booked' ? 'Sudah dipesan' : 'Tersedia');
            $title = 'Booth ' . $id . ' (' . ($category === 'fb' ? 'F&B' : 'Fashion') . ') — ' . $statusLabel;
            if ($owner !== '') {
                $title .= ' a.n. ' . $owner;
            }
        @endphp
        <g
            class="booth booth-{{ $category }} {{ $status }}"
            data-id="{{ $id }}"
            data-category="{{ $category }}"
            data-status="{{ $status }}"
            data-owner="{{ $owner }}"
            role="button"
            tabindex="0"
            aria-label="{{ $title }}"
            title="{{ $title }}"
        >
            <rect x="{{ $booth['x'] }}" y="{{ $booth['y'] }}" width="{{ $booth['w'] }}" height="{{ $booth['h'] }}"></rect>
            <text x="{{ $booth['x'] + ($booth['w'] / 2) }}" y="{{ $booth['y'] + ($booth['h'] / 2) + 4 }}">{{ $id }}</text>
        </g>
    @endforeach

    <g class="map-gate" aria-hidden="true">
        <rect x="167" y="729" width="127" height="22" rx="10"></rect>
        <rect x="137" y="745" width="187" height="12" class="gate-red"></rect>
        <rect x="137" y="757" width="187" height="10" class="gate-light"></rect>
        @foreach([143, 297] as $x)
            <rect x="{{ $x }}" y="765" width="20" height="70" class="gate-post"></rect>
            <rect x="{{ $x - 14 }}" y="838" width="40" height="38" class="gate-base"></rect>
            <rect x="{{ $x - 8 }}" y="844" width="28" height="26" class="gate-mark"></rect>
        @endforeach
        <text x="230" y="890" text-anchor="middle">ENTRANCE</text>
    </g>
</svg>
