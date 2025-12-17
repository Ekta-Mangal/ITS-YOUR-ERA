<?php

namespace App\Http\Controllers\Visitors;

use App\Http\Controllers\Controller;
use App\Mail\ContactAttemptMail;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        try {
            return view('visitors.contact');
        } catch (Exception $e) {
            return back()->with('error', 'Something went wrong');
        }
    }

    public function send(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:200',
            'phone' => 'nullable|string|max:50',
            'message' => 'required|string|max:2000',
        ]);

        try {
            $to = config('services.contact.receiver')
                ?: env('CONTACT_RECEIVER_EMAIL')
                ?: config('mail.from.address');

            if (empty($to)) {
                return back()->with('error', 'Email recipient is not configured.');
            }

            // Ensure mailer uses configured transport and won't throw on local
            Mail::to($to)->send(new ContactAttemptMail($validated));

            return back()->with('success', 'Thanks! Your message has been sent.');
        } catch (Exception $e) {
            return back()->with('error', 'Unable to send message right now.');
        }
    }
}


