<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required','email:rfc,dns','max:180'],
            'hp' => ['nullable','string','max:0'],
        ]);
        if ($request->filled('hp')) return back()->with('newsletter_error', 'Invalid submission.');

        $existing = Newsletter::where('email', strtolower($data['email']))->first();
        if ($existing) {
            if ($existing->status === 'subscribed') return back()->with('newsletter_status', 'This email is already subscribed.');
            $existing->update(['status'=>'subscribed','subscribed_at'=>now(),'unsubscribed_at'=>null]);
            return back()->with('newsletter_status', 'Welcome back - your subscription is active again.');
        }
        Newsletter::create(['email'=>strtolower($data['email']),'status'=>'subscribed',
            'source'=>$request->headers->get('referer') ? 'website' : 'direct','subscribed_at'=>now()]);
        // No mail service is configured in v1: subscription is stored only, never pretended to be emailed.
        return back()->with('newsletter_status', 'You are on the list. We only store your email; no emails are sent yet.');
    }

    public function unsubscribe(string $email): RedirectResponse
    {
        $n = Newsletter::where('email', strtolower($email))->first();
        if ($n) $n->update(['status'=>'unsubscribed','unsubscribed_at'=>now()]);
        return redirect('/')->with('newsletter_status', 'Your subscription has been cancelled.');
    }
}
