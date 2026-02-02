<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Inquiry;

use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;

class ContactController extends Controller
{
    public function contactStore(Request $request)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $contact = new Contact();
        $contact->name = $validated['name'];
        $contact->email = $validated['email'];
        $contact->phone = $validated['phone'];
        $contact->subject = $validated['subject'];
        $contact->message = $validated['message'];
        $contact->save();

        Mail::to($validated['email'])->send(new ContactFormMail($contact));

        return redirect()->back()->with('message', 'Your message has been sent successfully!');
    }
      public function InquiryStore(Request $request)
    {

        $validated = $request->validate([
            'intrested' => 'required|string',
            'name' => 'required|string|max:255',
            'email' => 'email|max:255',
            'phone' => 'required|string|max:20',
            'state' => 'required|string|max:255',
            'city' => 'required|string',
        ]);

        $contact = new Inquiry();
        $contact->intrested = $validated['intrested'];
        $contact->name = $validated['name'];

        $contact->email = $validated['email'];
        $contact->phone = $validated['phone'];
        $contact->state = $validated['state'];
        $contact->city = $validated['city'];
        $contact->save();

        // Mail::to($validated['email'])->send(new ContactFormMail($contact));

        return redirect()->back()->with('status', 'Your message has been sent successfully!');
    }
}

