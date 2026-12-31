<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash, RateLimiter};

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check() && Auth::user()->isAdmin()) return redirect()->route('admin.dashboard');
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate(['email'=>['required','email','max:180'],'password'=>['required','string','max:200']]);
        $key = 'admin-login:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 6)) {
            return back()->withErrors(['email'=>'Too many attempts. Please try again in a minute.']);
        }
        if (Auth::attempt(['email'=>$data['email'],'password'=>$data['password']], $request->boolean('remember'))) {
            if (! Auth::user()->isAdmin()) { Auth::logout(); return back()->withErrors(['email'=>'Not an administrator account.']); }
            RateLimiter::clear($key);
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }
        RateLimiter::hit($key, 60);
        return back()->withErrors(['email'=>'These credentials do not match our records.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    }

    public function passwordForm() { return view('admin.password'); }

    public function passwordUpdate(Request $request)
    {
        $d = $request->validate([
            'current_password' => ['required','current_password'],
            'password' => ['required','string','min:12','max:200','confirmed','different:current_password'],
        ]);
        $request->user()->update(['password'=>Hash::make($d['password'])]);
        return back()->with('status','Password updated.');
    }
}
