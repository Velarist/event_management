<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactMessage;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactAdminNotification;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        // Honeypot check
        if (!empty($request->input('_hp'))) {
            return redirect(route('home') . '#contact');
        }

        // Named error bag "contact" so it doesn't clash with the
        // congress/expo registration forms on the same page.
        $validated = $request->validateWithBag('contact', [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $message = ContactMessage::create($validated);

        Mail::to(config('mail.admin_email'))->send(new ContactAdminNotification($message));

        return redirect(route('home') . '#contact')->with('contact_success', __('site.messages.success'));
    }
}
