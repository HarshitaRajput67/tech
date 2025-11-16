<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
     public function index()
    {
   return view('home');
    }

     public function show()
    {
        return view('projects');
    }
      public function experience()
    {
        return view('experience');
    }
    public function sendQuote(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'type' => 'required',
            'details' => 'required',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'type' => $request->type,
            'details' => $request->details,
        ];

        Mail::send('emails.quote', $data, function ($message) use ($request) {
            $message->to('yourmail@gmail.com');  // change to your email
            $message->subject('New Project Quote Request');
        });

        return back()->with('success', 'Your request has been sent successfully!');
    }
}
