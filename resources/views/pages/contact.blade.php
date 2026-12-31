@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">@include('components.breadcrumb')<h1>Contact Us</h1><p>Questions, corrections, broken links or resource suggestions — send a message and we will read it. Messages are stored in our database; no automated email is sent.</p></div></div>
<section class="section"><div class="wrap"><div class="grid g2" style="align-items:start">
  <div class="panel">
    @if(session('status'))<div class="ok">{{ session('status') }}</div>@endif
    @if($errors->any())<div class="err"><ul style="margin:0;padding-left:20px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="/contact">@csrf
      <div class="form-row"><label for="name">Name *</label><input id="name" name="name" value="{{ old('name') }}" required minlength="2" maxlength="100"></div>
      <div class="form-row"><label for="email">Email *</label><input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="180"></div>
      <div class="form-row"><label for="subject">Subject *</label><input id="subject" name="subject" value="{{ old('subject') }}" required minlength="3" maxlength="200"></div>
      <div class="form-row"><label for="message">Message *</label><textarea id="message" name="message" required minlength="10" maxlength="5000" rows="7">{{ old('message') }}</textarea><div class="help">10–5000 characters. Links are not accepted in this form for spam protection.</div></div>
      <input type="text" name="website" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
      <button class="btn" type="submit">Send message</button>
    </form>
  </div>
  <div>
    <div class="panel"><h2>Before you write</h2>
      <ul style="font-size:14px;color:var(--ink-2);padding-left:20px">
        <li>For licensing questions, read the <a href="/copyright-policy" style="color:var(--primary)">Copyright Policy</a> first.</li>
        <li>For data questions, see the <a href="/privacy" style="color:var(--primary)">Privacy Policy</a>.</li>
        <li>For tool prices and features, always check the official website — we mark unverified fields as such.</li>
      </ul>
    </div>
    <div class="panel"><h2>Other ways in</h2><p style="font-size:14px;color:var(--muted)">Browse the <a href="/categories" style="color:var(--primary)">category library</a> or use <a href="/search" style="color:var(--primary)">search</a> to find a resource first.</p></div>
  </div>
</div></div></section>
@endsection
