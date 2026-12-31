@extends('layouts.app')
@section('content')
<section class="err-page"><div class="wrap">
  <div class="code">404</div>
  <h1>This page isn't in the resource library.</h1>
  <p style="color:var(--muted);max-width:560px;margin:0 auto 24px">The URL may have moved or the resource may have been retired. Try a search or start from one of the seven creator categories.</p>
  <div class="btn-row" style="justify-content:center">
    <a class="btn" href="/">Back to home</a>
    <a class="btn ghost" href="/search">Search resources</a>
    <a class="btn ghost" href="/categories">Browse categories</a>
  </div>
</div></section>
@endsection
