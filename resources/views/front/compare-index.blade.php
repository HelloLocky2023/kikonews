@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">@include('components.breadcrumb')
  <h1>Creator Tool Comparisons</h1><p>Side-by-side comparisons of AI video generators, editing software and scheduling tools. Each comparison lists its sources and last verification date; we do not invent scores or test results.</p>
</div></div>
<section class="section"><div class="wrap">
  <div class="grid g3">
    @forelse($comparisons as $c)
    <div class="card article-card"><span class="card-kicker">Comparison · {{ $c->last_verified_date ? 'Verified '.$c->last_verified_date->format('M Y') : 'Not verified' }}</span>
      <h3><a href="/compare/{{ $c->slug }}">{{ $c->title }}</a></h3><p>{{ \Illuminate\Support\Str::limit($c->summary,170) }}</p>
      <a class="text-link" href="/compare/{{ $c->slug }}">See the comparison →</a></div>
    @empty<div class="empty">Comparisons are being published.</div>@endforelse
  </div>
  <div class="pagination">{{ $comparisons->links('pagination::simple-default') }}</div>
</div></section>
@endsection
