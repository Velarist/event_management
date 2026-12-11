<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Kode Verifikasi Email</title>
</head>
<body style="margin:0;background:#f3f4f6;font-family:Arial,sans-serif;color:#1f2937;">
	<div style="max-width:560px;margin:32px auto;padding:24px;">
		<div style="background:#ffffff;border-radius:8px;padding:32px;">
			<h2 style="margin-top:0;color:#d65b48;">Verifikasi Email</h2>
			<p>Halo, {{ $registration->name }}.</p>
			<p>Gunakan kode berikut untuk memverifikasi email Anda pada Fashion &amp; F&amp;B Festival 2027.</p>
			<p style="margin:28px 0;text-align:center;font-size:32px;font-weight:bold;letter-spacing:8px;color:#d65b48;">
				{{ $registration->email_verification_code }}
			</p>
			<p>Kode ini berlaku selama 15 menit.</p>
			<p>Jika Anda tidak melakukan pendaftaran ini, abaikan email ini.</p>
			<p>Salam,<br>Panitia Fashion &amp; F&amp;B Festival</p>
		</div>
	</div>
</body>
</html>
