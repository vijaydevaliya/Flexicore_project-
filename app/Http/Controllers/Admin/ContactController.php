<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Mail\ContactFormReplyMail;
use App\Models\Inquiry;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{

    public function index()
    {
        $contacts = Contact::all();
        return view('admin.contacts.index', compact('contacts'));
    }
    public function index2()
    {
        $inquiry = Inquiry::all();
        return view('admin.contacts.index2', compact('inquiry'));
    }

    public function reply($id)
    {
        $contact = Contact::findOrFail($id);
        return view('admin.contacts.reply', compact('contact'));
    }

    
     public function reply2($id)
    {
        $inquiry=Inquiry::findOrFail($id);
        return view('admin.contacts.reply2',compact('inquiry'));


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
    public function destroy2($id)
    {
        $inquiry = Inquiry::findOrFail($id);
        $inquiry->delete();

        return redirect('admin/inquiry')->with('success', 'Inquiry deleted successfully!');
    }



    
}
