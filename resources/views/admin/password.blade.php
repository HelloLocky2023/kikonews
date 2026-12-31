@extends('layouts.admin')
@section('title','Change password')
@section('content')
<div class="admin-title"><h1>Change password</h1></div>
<div class="admin-card admin-form">
  @if(session('status'))<div class="ok">{{ session('status') }}</div>@endif
  <form method="POST" action="/admin/password">@csrf
    <div class="form-row"><label>Current password</label><input type="password" name="current_password" required></div>
    <div class="form-row"><label>New password (min 12 characters)</label><input type="password" name="password" required minlength="12"></div>
    <div class="form-row"><label>Confirm new password</label><input type="password" name="password_confirmation" required minlength="12"></div>
    <button class="btn" type="submit">Update password</button>
  </form>
</div>
@endsection
