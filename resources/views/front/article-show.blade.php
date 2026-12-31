@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">
  @include('components.breadcrumb')
  <span class="eyebrow">{{ $article->category->name ?? 'Creator Guide' }}</span>
  <h1>{{ $article->title }}</h1>
  <p>{{ $article->summary }}</p>
  <div style="font-size:13px;color:var(--muted);margin-top:14px">Published {{ optional($article->published_at)->format('F j, Y') }} · {{ $article->readingMinutes() }} min read · {{ $article->views }} views</div>
</div></div>
<div class="wrap article-layout">
  <article class="prose">
    {!! $body !!}
    @if($article->tags->count())<div style="margin-top:32px;padding-top:18px;border-top:1px solid var(--line)">
      @foreach($article->tags as $t)<span class="tag">{{ $t->name }}</span>@endforeach</div>@endif
  </article>
  <aside>
    @if(count($toc))<div class="toc"><h4>Table of contents</h4>
      @foreach($toc as $t)<a href="#{{ $t['id'] }}" class="{{ ($t['level'] ?? 2) == 3 ? 'lvl3' : '' }}">{{ $t['title'] }}</a>@endforeach
    </div>@endif
    <div class="side-card"><h4>Free resources</h4>
      <p style="font-size:13.2px;color:var(--muted)">Put this guide into practice with original templates and checklists.</p>
      <a class="btn" style="width:100%;justify-content:center" href="/templates">Browse free templates →</a>
    </div>
    <div class="side-card"><h4>Related guides</h4>
      @forelse($related as $r)<a style="display:block;margin-bottom:10px;font-size:13.4px;color:var(--ink-2)" href="/guides/{{ $r->slug }}">{{ $r->title }} →</a>
      @empty<p style="color:var(--muted);font-size:13px">More guides coming soon.</p>@endforelse
    </div>
  </aside>
</div>
@endsection
