@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">
  @include('components.breadcrumb')
  <h1>Creator Guides &amp; Tutorials</h1>
  <p>Practical, long-form guides on thumbnails, short-form video, editing workflows, content planning and creator tools. Written for people who publish regularly.</p>
</div></div>
<section class="section"><div class="wrap">
  <div class="grid g3">
    @forelse($articles as $a) @include('components.article-card',['article'=>$a]) @empty
    <div class="empty">No guides published yet.</div>@endforelse
  </div>
  <div class="pagination">{{ $articles->links('pagination::simple-default') }}</div>
</div></section>
@endsection
