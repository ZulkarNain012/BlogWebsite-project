<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;


class ContactController extends Controller
{
     public function index()
    {
        return view('pages.contact');
    }

    public function store(ContactRequest  $request)
    {
        $validated = $request->validated();
        return redirect()->route('home')->with('success', 'Your message has been submitted successfully!');
    }
}