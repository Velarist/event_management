<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>QR Check-in | Fashion &amp; F&amp;B Festival 2027</title>
</head>
<body style="margin:0; padding:24px; background:#f7f4f2; color:#25201d; font-family:Arial,sans-serif; text-align:center;">
    <main style="max-width:360px; margin:0 auto; padding:24px; background:#fff; border:1px solid #e2dad4; border-radius:16px;">
        <h1 style="font-size:1.2rem; margin:0 0 4px;">Fashion &amp; F&amp;B Festival 2027</h1>
        <p style="margin:0 0 16px;">{{ $registration->name }}</p>
        <img src="data:image/png;base64,{{ base64_encode($registration->qrPng()) }}" alt="QR check-in" style="width:100%; max-width:280px;">
        <p style="font-weight:700; letter-spacing:.05em;">{{ $registration->registration_code }}</p>
        @if($registration->boothList())<p>Booth {{ implode(', ', $registration->boothList()) }}</p>@endif
        <p style="font-size:.85rem; color:#6f6660;">
            {{ $registration->status === 'confirmed' ? 'Tunjukkan QR ini saat check-in.' : 'QR ini bisa dipakai check-in setelah pembayaran booth dikonfirmasi.' }}
        </p>
    </main>
</body>
</html>
