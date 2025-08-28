<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'pesan' => 'required|string',
        ]);

        $details = [
            'nama' => $validated['nama'],
            'email' => $validated['email'],
            'pesan' => $validated['pesan'],
        ];

        $body = "Email dari {$details['nama']} dengan alamat email {$details['email']} dan pesannya: {$details['pesan']}.";

        Mail::send([], [], function ($message) use ($body, $details) {
            $message->to('lunariaaa22@gmail.com') // email tujuan
                ->from(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME')) // email SMTP
                ->replyTo($details['email'], $details['nama'])
                ->subject('Pesan dari Contact Form')
                ->text($body); // isi email plain text
        });

        return back()->with('success', 'Pesan berhasil dikirim!');
    }
}
