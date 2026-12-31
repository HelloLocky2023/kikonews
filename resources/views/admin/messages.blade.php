@extends('layouts.admin')
@section('title','Contact messages')
@section('content')
<div class="admin-title"><h1>Contact messages</h1></div>
<div class="admin-card">
  <form class="filters" method="GET" action="{{ route('admin.messages') }}" style="margin-bottom:14px">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name, email, subject...">
    <select name="status"><option value="">All statuses</option>
      @foreach(\App\Models\ContactMessage::STATUSES as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ $s }}</option>@endforeach
    </select>
    <button class="btn" type="submit">Filter</button>
  </form>
  <table class="admin-table"><thead><tr><th>ID</th><th>From</th><th>Subject</th><th>Status</th><th>Received</th><th style="text-align:right">Actions</th></tr></thead><tbody>
  @forelse($messages as $m)
    <tr><td>{{ $m->id }}</td><td><a href="{{ route('admin.messages.show',$m->id) }}">{{ $m->name }}</a><div class="tiny">{{ $m->email }}</div></td>
      <td>{{ \Illuminate\Support\Str::limit($m->subject,60) }}</td>
      <td><span class="badge {{ $m->status==='UNREAD'?'draft':'pub' }}">{{ $m->status }}</span></td><td>{{ $m->created_at->format('Y-m-d H:i') }}</td>
      <td style="text-align:right;white-space:nowrap">
        <a class="mini-btn" href="{{ route('admin.messages.show',$m->id) }}">Open</a>
        <form class="inline-form" method="POST" action="{{ route('admin.messages.status',$m->id) }}">@csrf
          <input type="hidden" name="status" value="{{ $m->status==='UNREAD'?'READ':'REPLIED' }}"><button class="mini-btn" type="submit">Mark {{ $m->status==='UNREAD'?'read':'replied' }}</button></form>
        <form class="inline-form" method="POST" action="{{ route('admin.messages.destroy',$m->id) }}" onsubmit="return confirm('Delete this message?')">@csrf @method('DELETE')<button class="mini-btn danger" type="submit">Delete</button></form>
      </td></tr>
  @empty<tr><td colspan="6">No messages yet.</td></tr>@endforelse
  </tbody></table>
  <div class="pagination" style="margin-top:16px">{{ $messages->links('pagination::simple-default') }}</div>
</div>
@endsection
