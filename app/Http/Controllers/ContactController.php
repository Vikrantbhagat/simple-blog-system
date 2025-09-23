<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function showForm()
    {
        return view('contact.show');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email',
            'message' => 'required|string|min:10',
        ]);

        // Send email
        Mail::raw("Message from {$request->name} ({$request->email}):\n\n{$request->message}", function ($mail) use ($request) {
            $mail->to('admin@example.com')
                 ->subject('New Contact Message');
        });

        return back()->with('success', '✅ Your message has been sent successfully!');
    }
}
