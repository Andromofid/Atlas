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

        try {
            Mail::to(config('atlas.contact_email'))->send(new ContactMessage($data));
            Mail::to(config('atlas.contact_email1'))->send(new ContactMessage($data));
            Mail::to(config('atlas.contact_email2'))->send(new ContactMessage($data));
        } catch (\Throwable $e) {
            report($e);
            dd($e);
            return back()->withInput()->with('contact_error', true);
        }

        return redirect()->route('contact')->with('contact_sent', true);
    }
}
