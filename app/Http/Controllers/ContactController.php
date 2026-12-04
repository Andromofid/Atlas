<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function show()
    {
        return view('contact');
    }

    public function send(ContactRequest $request)
    {
        $data = $request->safe()->only(['name', 'email', 'phone', 'message']);
        $data['name'] = trim(preg_replace('/\s+/', ' ', $data['name'])); // no line breaks in the header

        $recipients = config('atlas.contact_emails');

        if (empty($recipients)) {
            report(new \RuntimeException('No contact email is configured.'));

            return back()->withInput()->with('contact_error', true);
        }

        try {
            Mail::to($recipients)->send(new ContactMessage($data));
        } catch (\Throwable $e) {
            report($e);

            return back()->withInput()->with('contact_error', true);
        }
        return redirect()->route('contact')->with('contact_sent', true);
    }
}
