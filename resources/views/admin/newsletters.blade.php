@extends('layouts.admin')
@section('title','Newsletter subscribers')
@section('content')
<div class="admin-title"><h1>Newsletter subscribers</h1><a class="mini-btn" href="{{ route('admin.newsletters.export') }}">Export CSV</a></div>
<div class="admin-card">
  <form class="filters" method="GET" action="{{ route('admin.newsletters') }}" style="margin-bottom:14px">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search email...">
    <select name="status"><option value="">All</option><option value="subscribed" @selected(request('status')==='subscribed')>Subscribed</option><option value="unsubscribed" @selected(request('status')==='unsubscribed')>Unsubscribed</option></select>
    <button class="btn" type="submit">Filter</button>
  </form>
  <table class="admin-table"><thead><tr><th>ID</th><th>Email</th><th>Status</th><th>Source</th><th>Subscribed</th><th style="text-align:right">Actions</th></tr></thead><tbody>
  @forelse($subscribers as $s)
    <tr><td>{{ $s->id }}</td><td>{{ $s->email }}</td><td><span class="badge {{ $s->status==='subscribed'?'pub':'draft' }}">{{ $s->status }}</span></td>
      <td>{{ $s->source ?? '—' }}</td><td>{{ $s->subscribed_at?->format('Y-m-d') ?? '—' }}</td>
      <td style="text-align:right;white-space:nowrap">
        <form class="inline-form" method="POST" action="{{ route('admin.newsletters.status',$s->id) }}">@csrf
          <input type="hidden" name="status" value="{{ $s->status==='subscribed'?'unsubscribed':'subscribed' }}"><button class="mini-btn" type="submit">{{ $s->status==='subscribed'?'Unsubscribe':'Resubscribe' }}</button></form>
        <form class="inline-form" method="POST" action="{{ route('admin.newsletters.destroy',$s->id) }}" onsubmit="return confirm('Delete this subscriber?')">@csrf @method('DELETE')<button class="mini-btn danger" type="submit">Delete</button></form>
      </td></tr>
  @empty<tr><td colspan="6">No subscribers yet.</td></tr>@endforelse
  </tbody></table>
  <div class="pagination" style="margin-top:16px">{{ $subscribers->links('pagination::simple-default') }}</div>
</div>
@endsection
