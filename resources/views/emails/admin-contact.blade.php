<!DOCTYPE html>
<html>
<head>
    <title>New Contact Message</title>
</head>
<body>
    <h2>New Contact Form Submission</h2>
    <p><strong>Name:</strong> {{ $messageModel->name }}</p>
    <p><strong>Email:</strong> {{ $messageModel->email }}</p>
    <p><strong>Subject:</strong> {{ $messageModel->subject }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ nl2br(e($messageModel->message)) }}</p>
</body>
</html>
