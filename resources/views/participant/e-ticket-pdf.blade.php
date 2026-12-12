<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 32px; }
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; }
        .ticket { border: 2px solid #241815; border-radius: 20px; overflow: hidden; }
        .header { background: #241815; color: white; padding: 24px 28px; }
        .header h1 { margin: 0; font-size: 22px; }
        .header p { margin: 6px 0 0; font-size: 11px; }
        .content { padding: 28px; }
        .details { width: 65%; display: inline-block; vertical-align: top; }
        .qr { width: 30%; display: inline-block; text-align: center; vertical-align: top; }
        .qr img { width: 150px; height: 150px; }
        .label { color: #6b7280; font-size: 10px; text-transform: uppercase; letter-spacing: 1px; margin-top: 16px; }
        .value { font-size: 17px; font-weight: bold; margin-top: 4px; }
        .divider { border-top: 2px dashed #d1d5db; margin: 22px 0; }
        .footer { background: #fbf1eb; padding: 16px 28px; font-size: 11px; color: #8e4935; }
    </style>
</head>
<body>
    <div class="ticket">
        <div class="header">
            <h1>Fashion &amp; F&amp;B Festival 2027</h1>
            <p>Fashion &amp; F&amp;B Festival 2027 · {{ $event->location }}</p>
        </div>
        <div class="content">
            <div class="details">
                <div class="label">Nama Exhibitor</div>
                <div class="value">{{ $registration->name }}</div>
                <div class="label">Kode Registrasi</div>
                <div class="value">{{ $registration->registration_code }}</div>
                <div class="label">Tanggal Acara</div>
                <div class="value">
                    @if($event->start_date?->isSameDay($event->end_date))
                        {{ $event->start_date?->format('d F Y') }}
                    @else
                        {{ $event->start_date?->format('d F') }}–{{ $event->end_date?->format('d F Y') }}
                    @endif
                </div>
            </div>
            <div class="qr"><img src="data:image/svg+xml;base64,{{ $qrCode }}" alt="QR code e-ticket"><div style="font-size: 10px; margin-top: 8px;">Scan saat check-in</div></div>
            <div style="clear: both"></div>
            <div class="divider"></div>
            @if($registration->boothList())<div style="font-size: 16px; font-weight: bold; margin-bottom: 8px;">Booth {{ implode(', ', $registration->boothList()) }}</div>@endif
            <div style="font-size: 11px; color: #4b5563;">E-ticket ini merupakan bukti registrasi exhibitor. Simpan dan tunjukkan QR code saat kedatangan.</div>
        </div>
        <div class="footer">{{ $event->location_address ?: $event->location }} · Fashion &amp; F&amp;B Festival</div>
    </div>
</body>
</html>
