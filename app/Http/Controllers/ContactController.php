<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Services\SeoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create(SeoService $seo)
    {
        $seo->page('Contact Us', 'Send a question, correction or resource suggestion to the Kikonews content team.');
        return view('pages.contact');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required','string','min:2','max:100'],
            'email' => ['required','email:rfc,dns','max:180'],
            'subject' => ['required','string','min:3','max:200'],
            'message' => ['required','string','min:10','max:5000'],
            'website' => ['nullable','string','max:0'], // honeypot: must be empty
        ], ['website.max' => 'Spam detected.']);

        if ($request->filled('website')) return back()->withErrors(['message' => 'Spam detected.'])->withInput();
        if (preg_match('/(https?:\/\/|www\.|<script|\[url=)/i', $validated['message'] . $validated['subject'])) {
            return back()->withErrors(['message' => 'Links are not allowed in this form.'])->withInput();
        }

        ContactMessage::create([
            'name' => $validated['name'], 'email' => $validated['email'],
            'subject' => $validated['subject'], 'message' => $validated['message'],
            'status' => 'UNREAD',
            'ip_hash' => hash('sha256', ($request->ip() ?? '') . config('app.key')),
        ]);
        return redirect()->route('contact')->with('status', 'Thanks - your message has been saved. We read every submission.');
    }
}
