@extends('layouts.admin')
@section('title','Dashboard')
@section('content')
<div class="admin-title"><h1>Dashboard</h1><a class="mini-btn" href="/admin/logs">Operation logs</a></div>
<div class="stat-grid">
  @foreach($stats as $label=>$value)<div class="stat"><div class="n">{{ $value }}</div><div class="l">{{ $label }}</div></div>@endforeach
</div>
<div class="grid g2" style="gap:20px">
  <div class="admin-card"><h2>Recently updated articles</h2>
    <table class="admin-table"><thead><tr><th>Title</th><th>Status</th><th>Updated</th></tr></thead><tbody>
      @foreach($recentArticles as $a)<tr><td><a href="/admin/articles/{{ $a->id }}/edit">{{ \Illuminate\Support\Str::limit($a->title,60) }}</a></td>
      <td><span class="badge {{ $a->status==='published'?'pub':'draft' }}">{{ $a->status }}</span></td><td>{{ $a->updated_at->format('Y-m-d') }}</td></tr>@endforeach
    </tbody></table></div>
  <div class="admin-card"><h2>Recently updated resources</h2>
    <table class="admin-table"><thead><tr><th>Name</th><th>Type</th><th>Status</th></tr></thead><tbody>
      @foreach($recentResources as $r)<tr><td><a href="/admin/resources/{{ $r->id }}/edit">{{ \Illuminate\Support\Str::limit($r->name,50) }}</a></td>
      <td>{{ $r->resource_type }}</td><td><span class="badge {{ $r->status==='published'?'pub':'draft' }}">{{ $r->status }}</span></td></tr>@endforeach
    </tbody></table></div>
</div>
<div class="grid g2" style="gap:20px;margin-top:20px">
  <div class="admin-card"><h2>Recent messages</h2>
    <table class="admin-table"><thead><tr><th>From</th><th>Subject</th><th>Status</th></tr></thead><tbody>
      @forelse($recentMessages as $m)<tr><td><a href="/admin/messages/{{ $m->id }}">{{ $m->name }}</a></td><td>{{ \Illuminate\Support\Str::limit($m->subject,40) }}</td><td><span class="badge">{{ $m->status }}</span></td></tr>
      @empty<tr><td colspan="3">No messages yet.</td></tr>@endforelse</tbody></table></div>
  <div class="admin-card"><h2>Top downloads</h2>
    <table class="admin-table"><thead><tr><th>Resource</th><th>Downloads</th></tr></thead><tbody>
      @foreach($topResources as $r)<tr><td>{{ \Illuminate\Support\Str::limit($r->name,55) }}</td><td>{{ $r->download_count }}</td></tr>@endforeach
    </tbody></table></div>
</div>
<div class="admin-card"><h2>Recent version updates</h2>
  <table class="admin-table"><thead><tr><th>Version</th><th>Title</th><th>Released</th></tr></thead><tbody>
    @forelse($versions as $v)<tr><td>{{ $v->version }}</td><td>{{ $v->title }}</td><td>{{ $v->released_at }}</td></tr>
    @empty<tr><td colspan="3">No version notes yet.</td></tr>@endforelse</tbody></table></div>
@endsection
