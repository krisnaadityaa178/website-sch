<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PpdbSetting;
use App\Models\Contact;

class PpdbController extends Controller
{
    public function index()
    {
        $ppdb = PpdbSetting::active()->latest()->first();
        $contact = Contact::first();
        
        return view('frontend.ppdb.index', compact('ppdb', 'contact'));
    }
}