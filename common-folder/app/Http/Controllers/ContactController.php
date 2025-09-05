<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    // User side - contact form
    public function index()
    {
        return view('user.contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fname'   => 'required|string|max:255',
            'lname'   => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        if (auth()->check()) {
            $validated['user_id'] = auth()->id();
        } else {
            return redirect()->route('login')->with('error', 'You must be logged in to send a message.');
        }

        Contact::create($validated);

        return back()->with('success', 'Your message has been sent successfully!');
    }

    // Admin side - Show all contacts
    public function adminIndex()
    {
        $contacts = Contact::with('user')->latest()->paginate(10);
        return view('hospital.contacts.index', compact('contacts'));
    }

    // Delete message
    public function destroy($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();

        return redirect()->route('hospital.contacts.index')->with('success', 'Message deleted successfully!');
    }
}
