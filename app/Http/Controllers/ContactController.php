<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Http\Requests\StoreContactRequest;
use App\Http\Requests\UpdateContactRequest;

class ContactController extends Controller
{
    /**
     * Store a new contact message
     */
    public function store(StoreContactRequest $request)
    {
        Contact::create($request->validated());
        return redirect()->route('contact')->with('success', 'sended successfully');
    }

    /**
     * Display all contacts (for admin)
     */
    public function index()
    {
        $contacts = Contact::latest()->paginate(15);
        return view('dashboard.contacts', compact('contacts'));
    }

    /**
     * Show a specific contact (JSON response)
     */
    public function show(Contact $contact)
    {
        return response()->json($contact);
    }

    /**
     * Delete a contact
     */
    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('contact')->with('success', 'deleted successfully');
    }
}
