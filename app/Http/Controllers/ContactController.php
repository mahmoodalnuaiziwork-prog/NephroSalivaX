<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

        Mail::raw($request->message, function ($mail) use ($request) {
            $mail->to('info@nephrosalivax.com')
                 ->subject('New Contact Message from ' . $request->name)
                 ->from($request->email, $request->name);
        });

        return back()->with('success', __('auth.message_sent_success'));
    }
}
