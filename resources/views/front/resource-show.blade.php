@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">
  @include('components.breadcrumb')
  <span class="eyebrow">{{ $resource->typeLabel() }}</span>
  <h1>{{ $resource->name }}</h1>
  <p>{{ $resource->summary }}</p>
</div></div>
<div class="wrap detail-grid">
  <div>
    <div class="panel">
      <div class="preview-img"><img src="{{ $resource->cover ?: '/images/og-default.svg' }}" alt="{{ e($resource->name) }} preview image"></div>
      @if($resource->images->count())
      <div class="grid g2" style="margin-top:14px">
        @foreach($resource->images as $img)<div class="preview-img"><img src="{{ $img->image_path }}" alt="{{ e($img->alt ?: $resource->name.' preview') }}" loading="lazy"></div>@endforeach
      </div>
      @endif
    </div>

    @if($resource->resource_type !== 'original_download')
      <div class="notice"><strong>Third-party resource.</strong> This {{ strtolower($resource->typeLabel()) }} is provided by an external party, not by Kikonews. We do not host, own or redistribute the files. Check the official source for current license terms before commercial use.</div>
    @endif

    <div class="btn-row">
      @if($resource->isOriginal() && $resource->files->count())
        <a class="btn accent" href="/download/{{ $resource->id }}">Download {{ strtoupper($resource->file_format ?: 'file') }} (free)</a>
      @elseif($resource->external_url)
        <a class="btn accent" href="/out/{{ $resource->id }}" rel="noopener nofollow{{ $resource->resource_type === 'affiliate_resource' ? ' sponsored' : '' }}">Open official resource page ↗</a>
      @endif
      @if($resource->official_source)<a class="btn ghost" href="{{ $resource->official_source }}" rel="noopener nofollow">Official source</a>@endif
    </div>

    <div class="panel">
      <h2>Resource details</h2>
      <table class="spec-table">
        <tr><th>Resource name</th><td>{{ $resource->name }}</td></tr>
        <tr><th>Category</th><td><a href="/{{ $resource->category->slug ?? 'resources' }}">{{ $resource->category->name ?? '—' }}</a></td></tr>
        <tr><th>Resource type</th><td>{{ $resource->typeLabel() }}</td></tr>
        <tr><th>Resource source</th><td>{{ $resource->resource_source ?: 'Kikonews original' }}</td></tr>
        <tr><th>File format</th><td>{{ $resource->file_format ?: 'Not applicable' }}</td></tr>
        <tr><th>Supported platform</th><td>{{ $resource->supported_platform ?: 'Any' }}</td></tr>
        <tr><th>Compatible software</th><td>{{ $resource->compatible_software ?: 'Any editor / browser' }}</td></tr>
        <tr><th>License type</th><td>{{ $resource->license_type ?: 'See official source' }}</td></tr>
        <tr><th>Commercial use</th><td>{{ $resource->commercial_use ? 'Allowed' : 'Check the official license' }}</td></tr>
        <tr><th>Modification allowed</th><td>{{ $resource->modification_allowed ? 'Yes' : 'Check the official license' }}</td></tr>
        <tr><th>Redistribution allowed</th><td>{{ $resource->redistribution_allowed ? 'Yes' : 'No — do not repackage or resell' }}</td></tr>
        <tr><th>Download method</th><td>{{ $resource->isOriginal() ? 'Direct download from Kikonews (logged anonymously)' : 'Redirect to the official external page' }}</td></tr>
        <tr><th>Last verified</th><td>{{ $resource->last_verified_date ? $resource->last_verified_date->format('F j, Y') : 'Not verified' }}</td></tr>
        <tr><th>Published</th><td>{{ optional($resource->published_at)->format('F j, Y') }}</td></tr>
      </table>
    </div>

    @if($resource->content)
    <div class="panel prose" style="border:1px solid var(--line)">
      {!! \App\Services\MarkdownService::toHtml($resource->content) !!}
    </div>
    @endif

    @if($resource->usage_instructions)
    <div class="panel"><h2>How to use this resource</h2><p style="white-space:pre-line;color:var(--ink-2);font-size:14.6px">{{ $resource->usage_instructions }}</p></div>
    @endif

    @if($resource->files->count())
    <div class="panel"><h2>Files in this download</h2>
      <table class="spec-table">
        @foreach($resource->files as $fl)
        <tr><th>{{ $fl->file_name }}</th><td>{{ strtoupper($fl->format ?: 'FILE') }} · {{ number_format($fl->file_size/1024, 1) }} KB
          @if($resource->isOriginal()) <a class="text-link" href="/download/{{ $resource->id }}/{{ $fl->id }}">Download →</a>@endif</td></tr>
        @endforeach
      </table>
    </div>
    @endif
  </div>

  <aside>
    <div class="side-card"><h4>At a glance</h4>
      <p style="margin:0 0 8px"><span class="badge {{ $resource->status==='published' ? 'pub' : 'draft' }}">{{ $resource->typeLabel() }}</span>
      <span class="badge">{{ $resource->is_free ? 'Free' : 'Paid' }}</span></p>
      <p style="color:var(--muted);font-size:13px;margin:0">{{ $resource->download_count }} downloads recorded.</p>
    </div>
    <div class="side-card"><h4>License summary</h4>
      <p style="font-size:13.4px;color:var(--ink-2)">{{ $resource->license_type ?: 'Check the official source for license terms.' }}</p>
      <p style="font-size:12.8px;color:var(--muted);margin:0">If a license is unclear, do not use the asset commercially. See our <a href="/copyright-policy" style="color:var(--primary)">Copyright Policy</a>.</p>
    </div>
    <div class="side-card"><h4>Related resources</h4>
      @forelse($related as $r)<a style="display:block;margin-bottom:10px;font-size:13.5px;color:var(--ink-2)" href="{{ ($r->category && $r->category->slug==='creator-templates') ? '/templates/' : '/resources/' }}{{ $r->slug }}">{{ $r->name }} →</a>
      @empty<p style="color:var(--muted);font-size:13px">No related resources yet.</p>@endforelse
    </div>
    <div class="side-card"><h4>Browse more</h4>
      <a class="btn ghost" style="width:100%;justify-content:center" href="/resources">All resources</a>
      <a class="btn ghost" style="width:100%;justify-content:center;margin-top:8px" href="/templates">All templates</a>
    </div>
  </aside>
</div>
@endsection
