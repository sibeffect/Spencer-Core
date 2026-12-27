<?php

namespace Sibeffect\SpencerCore\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Sibeffect\SpencerCore\Mail\ContactMail;

class ContactController
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'last_name' => ['required', 'string', 'max:255'],
            'first_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9\s().-]{6,}$/'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ], attributes: [
            'last_name' => 'nom',
            'first_name' => 'prénom',
            'phone' => 'téléphone',
            'subject' => 'sujet',
        ]);

        // Messages are sent to the application's own address (MAIL_FROM_ADDRESS).
        Mail::to(config('mail.from.address'))->send(new ContactMail(
            $data['last_name'],
            $data['first_name'],
            $data['email'],
            $data['phone'],
            $data['subject'],
            $data['message'],
        ));

        return back()->with('spencer-core.contact.sent', true);
    }
}
