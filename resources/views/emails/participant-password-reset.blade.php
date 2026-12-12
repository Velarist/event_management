@component('mail::message')
# Reset Password Exhibitor

Halo {{ $registration->name }},

Klik tombol berikut untuk membuat password baru:

@component('mail::button', ['url' => route('participant.password.reset', ['token' => $token]) . '?email=' . urlencode($registration->email)])
Reset Password
@endcomponent

Link ini berlaku selama 60 menit.

Terima kasih,<br>
Fashion & F&B Festival 2027
@endcomponent