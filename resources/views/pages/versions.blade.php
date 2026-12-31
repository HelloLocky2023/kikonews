@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">@include('components.breadcrumb')<h1>Site Version History</h1><p>Recent Kikonews releases and content updates (latest five).</p></div></div>
<section class="section"><div class="wrap">
  @forelse($versions as $v)
  <div class="card article-card" style="margin-bottom:14px">
    <div class="article-meta"><span>{{ $v->version }}</span><span>{{ optional($v->released_at)->format('F j, Y') }}</span></div>
    <h3>{{ $v->title }}</h3><p style="color:var(--muted);font-size:14px">{{ $v->description }}</p>
  </div>
  @empty<div class="empty">No version records published yet.</div>@endforelse
</div></section>
@endsection
