<!DOCTYPE html>
<html>
<head>
    <title>New Registration Notification</title>
</head>
<body>
    <h2>New Registration: {{ $registration->event->name }}</h2>
    <p>A new registration has been submitted.</p>
    <ul>
        <li><strong>Name:</strong> {{ $registration->name }}</li>
        <li><strong>Email:</strong> {{ $registration->email }}</li>
        <li><strong>Phone:</strong> {{ $registration->phone }}</li>
        <li><strong>Code:</strong> {{ $registration->registration_code }}</li>
        <li><strong>Date:</strong> {{ $registration->created_at->format('Y-m-d H:i') }}</li>
    </ul>
    <p>Log into the admin panel for more details.</p>
</body>
</html>
