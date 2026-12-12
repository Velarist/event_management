<!DOCTYPE html>
<html>
<head>
    <title>Expo Registration Confirmation</title>
</head>
<body>
    <h2>Registration Confirmed</h2>
    <p>Dear {{ $registration->name }},</p>
    <p>Thank you for registering for the <strong>Fashion &amp; F&amp;B Festival 2027</strong>, featuring Fashion and F&amp;B exhibitions at one venue.</p>
    <p>Your registration details:</p>
    <ul>
        <li><strong>Registration Code:</strong> {{ $registration->registration_code }}</li>
        <li><strong>Brand Name:</strong> {{ $registration->company_name }}</li>
        <li><strong>Type:</strong> {{ ucfirst($registration->registration_type) }}</li>
        @if($registration->registration_type === 'exhibitor')
            <li><strong>Booths Interested:</strong> {{ $registration->booth_interest_qty }}</li>
        @endif
    </ul>
    <p>Please keep this email and your registration code for your records.</p>

    <hr>
    <p><strong>Access your E-Ticket &amp; QR Check-in</strong></p>
    <p>
        Your registration code above also works as your login code. Visit the link below and
        log in using your <strong>email</strong> and <strong>registration code</strong> to access
        the exhibitor menu, booth information, and your QR code e-ticket — which you'll need to
        show at check-in on-site.
    </p>
    <p><img src="{{ $message->embedData($registration->qrPng(), 'qr-checkin.png', 'image/png') }}" alt="QR check-in {{ $registration->registration_code }}" width="240" height="240" style="display:block; border:0;"></p>
    <p style="font-size:18px; font-weight:bold; letter-spacing:1px;">{{ $registration->registration_code }}</p>
    <p style="font-size:13px; color:#6f6660;">{{ $registration->status === 'confirmed' ? 'Tunjukkan QR ini saat check-in.' : 'QR ini bisa dipakai check-in setelah pembayaran booth dikonfirmasi.' }} Jika QR tidak terbaca, sebutkan kode di atas kepada petugas.</p>
    <p><a href="{{ $registration->qrUrl() }}" style="display:inline-block; padding:12px 20px; background:#25201d; color:#fff; border-radius:8px; text-decoration:none; font-weight:bold;">Lihat QR check-in</a></p>
    <p>
        <a href="{{ $loginUrl }}">{{ $loginUrl }}</a>
    </p>
    <hr>

    <p>Best regards,<br>Fashion &amp; F&amp;B Festival Team</p>
</body>
</html>
