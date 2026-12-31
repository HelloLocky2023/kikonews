@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">
  @include('components.breadcrumb')
  <h1>Browse Creator Resource Categories</h1>
  <p>Seven topic clusters covering templates, video production, AI tools, platform resources, creative assets, creator software and practical guides.</p>
</div></div>
<section class="section"><div class="wrap">
@foreach($pillars as $p)
  <div class="admin-card" style="margin-bottom:18px">
    <h2><a href="/{{ $p->slug }}">{{ $p->name }}</a></h2>
    <p style="color:var(--muted);font-size:14px">{{ $p->description }}</p>
    <div class="chip-row" style="margin-top:12px">
      @foreach($p->children as $c)<a class="chip" href="/{{ $p->slug }}/{{ $c->slug }}">{{ $c->name }}</a>@endforeach
    </div>
  </div>
@endforeach
</div></section>
@endsection
