<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Http\Requests\ContactMessageRequest;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        $contact = Contact::first();
        
        return view('frontend.contact.index', compact('contact'));
    }

    public function store(ContactMessageRequest $request)
    {
        try {
            // You can send email notification here
            // Mail::to($contact->email)->send(new ContactMessage($request->validated()));

            return redirect()
                ->route('contact.index')
                ->with('success', 'Pesan Anda telah berhasil dikirim. Kami akan segera menghubungi Anda.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan. Silakan coba lagi.')
                ->withInput();
        }
    }
}