@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">
  @include('components.breadcrumb')
  <h1>{{ $category->name }}</h1>
  <p>{{ $category->description }}</p>
  @if(isset($category->children) && $category->children->count())
  <div class="chip-row" style="margin-top:18px">
    @foreach($category->children as $c)<a class="chip" href="/{{ $category->slug }}/{{ $c->slug }}">{{ $c->name }}</a>@endforeach
  </div>
  @endif
</div></div>
<section class="section"><div class="wrap">
  @include('components.section-head', ['title'=>'Resources in '.$category->name,'link'=>'/resources','linkText'=>'All resources'])
  <div class="grid g4">
    @forelse($resources as $r) @include('components.resource-card', ['resource'=>$r]) @empty
    <div class="empty">No resources published in this category yet. <a href="/resources">Browse all resources →</a></div> @endforelse
  </div>
  <div class="pagination">{{ $resources->links('pagination::simple-default') }}</div>
</div></section>
@if(isset($tools) && $tools->count())
<section class="section alt"><div class="wrap">
  @include('components.section-head', ['title'=>'Related Tools'])
  <div class="grid g3">@foreach($tools as $t) @include('components.tool-card',['tool'=>$t]) @endforeach</div>
</div></section>
@endif
<section class="section alt"><div class="wrap">
  @include('components.section-head', ['title'=>'Guides in this topic','link'=>'/guides','linkText'=>'All guides'])
  <div class="grid g3">
    @forelse($articles as $a) @include('components.article-card',['article'=>$a]) @empty
    <div class="empty">No guides in this category yet.</div>@endforelse
  </div>
</div></section>
@endsection
