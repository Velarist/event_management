<!DOCTYPE html>
<html>
<head>
    <title>Fashion &amp; F&amp;B Festival Registration Confirmation</title>
</head>
<body>
    <h2>Registration Confirmed</h2>
    <p>Dear {{ $registration->name }},</p>
    <p>Thank you for registering for the <strong>Fashion &amp; F&amp;B Festival 2027</strong>, featuring Fashion and F&amp;B exhibitions at one venue.</p>
    <p>Your registration details:</p>
    <ul>
        <li><strong>Registration Code:</strong> {{ $registration->registration_code }}</li>
        <li><strong>Organization:</strong> {{ $registration->institution }}</li>
        <li><strong>Category:</strong> {{ $registration->category }}</li>
    </ul>
    <p>Please keep this email and your registration code for your records.</p>

    <hr>
    <p><strong>Access your E-Ticket &amp; QR Check-in</strong></p>
    <p>
        Your registration code above also works as your login code. Visit the link below and
        log in using your <strong>email</strong> and <strong>registration code</strong> to access
        your festival dashboard and QR code e-ticket — which you'll need to
        show at check-in on-site.
    </p>
    <p>
        <a href="{{ $loginUrl }}">{{ $loginUrl }}</a>
    </p>
    <hr>

    <p>Best regards,<br>Fashion &amp; F&amp;B Festival Team</p>
</body>
</html>
