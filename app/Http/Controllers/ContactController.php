<?php

namespace App\Http\Controllers;

use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function create(): View
    {
        return view('shop.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $contact = ContactMessage::create($request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'min:5', 'max:3000'],
        ]));

        // Sõnum on juba andmebaasis, nii et meiliserveri viga seda ära ei kaota.
        try {
            Mail::to(config('shop.contact_email'))->send(new ContactReceived($contact));
        } catch (Throwable $e) {
            report($e);
        }

        return redirect()->route('contact.create')->with('status', 'Aitäh! Sõnum on saadetud.');
    }
}
