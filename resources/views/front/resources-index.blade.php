@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">
  @include('components.breadcrumb')
  <h1>{{ $heading ?? 'Free Creator Resources & Templates' }}</h1>
  <p>{{ $sub ?? 'Original downloadable files, external free resources and verified references. Every listing states its license, commercial-use terms and source.' }}</p>
</div></div>
<section class="section"><div class="wrap">
  <form class="filters" method="GET" action="">
    <select name="category" aria-label="Category"><option value="">All categories</option>
      @foreach($categories as $c)<option value="{{ $c->slug }}" @selected(request('category')===$c->slug)>{{ $c->name }}</option>@endforeach
    </select>
    <select name="type" aria-label="Resource type"><option value="">All types</option>
      @foreach(\App\Models\Resource::typeOptions() as $k=>$v)<option value="{{ $k }}" @selected(request('type')===$k)>{{ $v }}</option>@endforeach
    </select>
    <select name="format" aria-label="File format"><option value="">All formats</option>
      @foreach(['SVG','PNG','PDF','CSV','ZIP','DOCX','PPTX'] as $f)<option value="{{ $f }}" @selected(request('format')===$f)>{{ $f }}</option>@endforeach
    </select>
    <button type="submit">Apply filters</button>
  </form>
  <div class="grid g4">
    @forelse($resources as $r) @include('components.resource-card',['resource'=>$r]) @empty
    <div class="empty">No resources match these filters. <a href="/resources">Clear filters →</a></div> @endforelse
  </div>
  <div class="pagination">{{ $resources->links('pagination::simple-default') }}</div>
</div></section>
@endsection
