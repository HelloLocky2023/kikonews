@extends('layouts.admin')
@section('title','Message #'.$message->id)
@section('content')
<div class="admin-title"><h1>Message #{{ $message->id }}</h1><a class="mini-btn" href="{{ route('admin.messages') }}">← Back</a></div>
<div class="admin-card">
  <table class="admin-table"><tbody>
    <tr><th style="width:150px">From</th><td>{{ $message->name }} &lt;{{ $message->email }}&gt;</td></tr>
    <tr><th>Subject</th><td>{{ $message->subject }}</td></tr>
    <tr><th>Status</th><td><span class="badge">{{ $message->status }}</span></td></tr>
    <tr><th>Received</th><td>{{ $message->created_at->format('Y-m-d H:i:s') }} UTC</td></tr>
  </tbody></table>
  <h2 style="margin-top:22px">Message</h2>
  <div class="prose" style="padding:0;white-space:pre-wrap">{{ $message->message }}</div>
  <p class="tiny" style="margin-top:18px">Only a salted hash of the sender IP is stored; no raw IP or personal tracking data is kept.</p>
</div>
@endsection
