<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <style>
        @page { margin: 28px; }
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; text-align: center; }
        .certificate { height: 690px; border: 10px double #241815; padding: 42px; position: relative; }
        .inner { border: 1px solid #d65b48; height: 100%; padding: 28px; }
        .eyebrow { color: #241815; font-size: 13px; letter-spacing: 3px; text-transform: uppercase; }
        h1 { color: #241815; font-size: 32px; margin: 24px 0 8px; }
        .subtitle { font-size: 16px; color: #6b7280; }
        .name { font-size: 30px; font-weight: bold; margin: 34px 0 14px; color: #111827; }
        .body { font-size: 15px; line-height: 1.7; }
        .number { margin-top: 30px; font-size: 12px; color: #6b7280; }
        .signature { position: absolute; right: 75px; bottom: 65px; width: 210px; font-size: 12px; }
        .line { border-top: 1px solid #374151; margin-bottom: 8px; }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="inner">
            <div class="eyebrow">FASHION &amp; F&amp;B FESTIVAL · 2027</div>
            <h1>Sertifikat Kehadiran</h1>
            <div class="subtitle">Fashion &amp; F&amp;B Festival · Fashion and F&amp;B Exhibitions</div>
            <div class="name">{{ $registration->name }}</div>
            <div class="body">diberikan sebagai penghargaan atas kehadiran dan partisipasi<br>pada Fashion &amp; F&amp;B Festival<br>{{ $event->start_date?->format('d F Y') }} di {{ $event->location }}</div>
            <div class="number">Nomor Sertifikat: <strong>{{ $registration->certificate_number }}</strong></div>
            <div class="signature"><div class="line"></div><strong>Fashion &amp; F&amp;B Festival</strong><br>Festival Team</div>
        </div>
    </div>
</body>
</html>
