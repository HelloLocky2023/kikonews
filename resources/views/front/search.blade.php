@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">@include('components.breadcrumb')
  <h1>Search Kikonews</h1><p>Find free templates, AI tools, creator tools, video resources and guides. Only published content appears in results.</p>
  <form class="search-bar" style="margin-top:20px" method="GET" action="/search">
    <label class="sr-only" for="q">Search query</label>
    <input id="q" name="q" value="{{ $q }}" placeholder="Search templates, AI tools, video assets..." maxlength="120" type="search">
    <button type="submit">Search</button>
  </form>
  <div class="chip-row" style="margin-top:16px">
    @foreach($hot as $h)<a class="chip" href="/search?q={{ urlencode($h) }}">{{ $h }}</a>@endforeach
  </div>
</div></div>
<section class="section"><div class="wrap">
  <form class="filters" method="GET" action="/search">
    <input type="hidden" name="q" value="{{ $q }}">
    <select name="type" aria-label="Result type">
      <option value="">All types</option>
      @foreach(['articles'=>'Guides','templates'=>'Templates','resources'=>'Resources','tools'=>'Tools'] as $k=>$v)<option value="{{ $k }}" @selected($type===$k)>{{ $v }}</option>@endforeach
    </select>
    <select name="category" aria-label="Category"><option value="">All categories</option>
      @foreach($categories as $c)<option value="{{ $c->slug }}" @selected($category===$c->slug)>{{ $c->name }}</option>@endforeach
    </select>
    <button type="submit">Apply</button>
  </form>
  @if($q)<p style="color:var(--muted);font-size:14px">{{ $total }} result(s) for "<strong>{{ $q }}</strong>"</p>@endif
  @forelse($results as $r)
  <div class="result-item"><span class="kind">{{ $r['kind'] }}</span>
    <h3><a href="{{ $r['url'] }}">{{ $r['title'] }}</a></h3>
    <p>{{ \Illuminate\Support\Str::limit($r['desc'], 200) }}</p>
    <span class="badge">{{ $r['badge'] }}</span></div>
  @empty
  <div class="empty"><h3 style="color:var(--ink)">No results found</h3>
    <p>Try a broader keyword, or browse one of the seven creator resource categories.</p>
    <a class="btn" href="/categories">Browse categories</a></div>
  @endforelse
  <div class="pagination">{{ $results->links('pagination::simple-default') }}</div>
</div></section>
@endsection
