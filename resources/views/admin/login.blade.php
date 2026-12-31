@extends('layouts.admin')
@section('title','Sign in')
@section('content')
<div class="admin-login">
  <h1>Admin sign in</h1><p style="color:var(--muted);font-size:13.5px">Kikonews administration. Access is restricted to administrator accounts.</p>
  @if($errors->any())<div class="err"><ul style="margin:0;padding-left:20px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
  <form method="POST" action="/admin/login">@csrf
    <div class="form-row"><label for="email">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus></div>
    <div class="form-row"><label for="password">Password</label><input id="password" name="password" type="password" required></div>
    <label class="check-row"><input type="checkbox" name="remember" value="1"> Remember me</label>
    <button class="btn" style="width:100%;justify-content:center" type="submit">Sign in</button>
  </form>
  <p style="font-size:12.5px;color:var(--muted);margin-top:16px">Initialize credentials with <code>php artisan kikonews:init-admin</code> on the server.</p>
</div>
@endsection
