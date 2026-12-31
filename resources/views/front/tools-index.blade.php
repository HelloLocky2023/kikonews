@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">
  @include('components.breadcrumb')
  <h1>{{ $heading }}</h1>
  <p>{{ $kind === 'ai' ? 'AI video, image, voice, caption, script and repurposing tools. Each listing covers features, free plan, supported platforms, pros, cons and its official website. Information that could not be verified is marked as such.' : 'Editing, design, scheduling, analytics, recording and workflow software for creators, with honest limitations and verified official links.' }}</p>
</div></div>
<section class="section"><div class="wrap">
  <form class="filters" method="GET" action="">
    <select name="category" aria-label="Tool category"><option value="">All categories</option>
      @foreach($categories as $c)<option value="{{ $c->slug }}" @selected(request('category')===$c->slug)>{{ $c->name }}</option>@endforeach
    </select>
    <button type="submit">Filter</button>
  </form>
  <div class="chip-row" style="margin:0 0 24px">
    @foreach($categories->take(10) as $c)<a class="chip" href="{{ $kind==='ai' ? '/ai-tools?category=' : '/tools/category/' }}{{ $c->slug }}">{{ $c->name }}</a>@endforeach
  </div>
  <div class="grid g3">
    @forelse($tools as $t) @include('components.tool-card',['tool'=>$t]) @empty
    <div class="empty">No tools published in this filter yet.</div>@endforelse
  </div>
  <div class="pagination">{{ $tools->links('pagination::simple-default') }}</div>
</div></section>
@if($comparisons->count())
<section class="section alt"><div class="wrap">
  @include('components.section-head',['title'=>'Tool comparisons','link'=>'/compare','linkText'=>'All comparisons'])
  <div class="grid g3">@foreach($comparisons as $c)
    <div class="card article-card"><span class="card-kicker">Comparison</span><h3><a href="/compare/{{ $c->slug }}">{{ $c->title }}</a></h3><p>{{ \Illuminate\Support\Str::limit($c->summary,140) }}</p></div>
  @endforeach</div>
</div></section>
@endif
@endsection
