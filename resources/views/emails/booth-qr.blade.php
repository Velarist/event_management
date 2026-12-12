<!DOCTYPE html>
<html>
<body style="font-family: Arial, sans-serif; color: #25201d;">
    <h2>Fashion &amp; F&amp;B Festival 2027</h2>
    <p>Halo {{ $registration->name }},</p>
    <p>Booth Anda: <strong>{{ implode(', ', $registration->boothList()) }}</strong></p>
    @if($registration->status === 'confirmed')
        <p>Pembayaran sudah dikonfirmasi. Tunjukkan QR di bawah saat check-in di lokasi.</p>
    @else
        <p>Booth Anda sedang diproses dan menunggu konfirmasi pembayaran. QR ini baru bisa dipakai check-in setelah pembayaran dikonfirmasi.</p>
    @endif
    <p><img src="{{ $message->embedData($registration->qrPng(), 'qr-checkin.png', 'image/png') }}" alt="QR check-in {{ $registration->registration_code }}" width="240" height="240" style="display:block; border:0;"></p>
    <p style="font-size:18px; font-weight:bold; letter-spacing:1px;">{{ $registration->registration_code }}</p>
    <p style="font-size:13px; color:#6f6660;">{{ $registration->status === 'confirmed' ? 'Tunjukkan QR ini saat check-in.' : 'QR ini bisa dipakai check-in setelah pembayaran booth dikonfirmasi.' }} Jika QR tidak terbaca, sebutkan kode di atas kepada petugas.</p>
    <p><a href="{{ $registration->qrUrl() }}" style="display:inline-block; padding:12px 20px; background:#25201d; color:#fff; border-radius:8px; text-decoration:none; font-weight:bold;">Lihat QR check-in</a></p>
    <p>Kode registrasi: <strong>{{ $registration->registration_code }}</strong></p>
    <p><a href="{{ route('participant.login') }}">Masuk ke dashboard exhibitor</a></p>
</body>
</html>
