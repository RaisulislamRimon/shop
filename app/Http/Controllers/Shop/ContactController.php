<?php

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Mail\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Throwable;

class ContactController extends Controller
{
    public function show()
    {
        return view('shop.contact');
    }

    public function send(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        // Hidden field only a bot would fill in. Pretend it worked.
        if (filled($request->input('website'))) {
            return redirect()->route('contact.show')->with('status', 'Thanks, your message has been sent.');
        }

        $recipient = config('shop.company.email') ?: config('mail.from.address');

        try {
            Mail::to($recipient)->send(new ContactMessage(
                senderName: $data['name'],
                senderEmail: $data['email'],
                subjectLine: $data['subject'],
                messageBody: $data['message'],
            ));
        } catch (Throwable $exception) {
            report($exception);

            return back()
                ->withInput()
                ->withErrors(['contact' => 'Sorry, your message could not be sent. Please email us directly at '.$recipient.'.']);
        }

        return redirect()->route('contact.show')->with('status', 'Thanks, your message has been sent. We will reply as soon as possible.');
    }
}
