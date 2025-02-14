<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Mail\ContactFormReplyMail;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{

    public function index()
    {
        $contacts = Contact::all();
        return view('admin.contacts.index', compact('contacts'));
    }

    public function reply($id)
    {
        $contact = Contact::findOrFail($id);
        return view('admin.contacts.reply', compact('contact'));
    }

    public function storeReply(Request $request, $id)
    {
    $contact = Contact::findOrFail($id);

    $validated = $request->validate([
        'reply' => 'required|string',
    ]);

    $contact->reply = $validated['reply'];
    $contact->save();

    Mail::to($contact->email)->send(new ContactFormReplyMail($contact, $validated['reply']));

    return redirect('admin/contacts')->with('success', 'Reply sent successfully!');
    }

    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect('admin/contacts')->with('success', 'Contact deleted successfully!');
    }
}
