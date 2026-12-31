@extends('layouts.app')
@section('content')
@php
  $lines = fn($f) => $tool->lines($f);
  $base = $kind === 'ai' ? '/ai-tools' : '/tools';
@endphp
<div class="page-head"><div class="wrap">
  @include('components.breadcrumb')
  <span class="eyebrow">{{ $tool->toolCategory->name ?? ($kind==='ai' ? 'AI Creation Tool' : 'Creator Tool') }}</span>
  <h1>{{ $tool->name }}</h1>
  <p>{{ $tool->description }}</p>
</div></div>
<div class="wrap detail-grid">
  <div>
    <div class="panel"><h2>What it does</h2><p style="color:var(--ink-2)">{{ $tool->description }}</p>
      <div class="btn-row">
        @if($tool->official_url)<a class="btn" href="{{ $tool->official_url }}" rel="noopener nofollow">Official website ↗</a>@endif
        @if($tool->hasApprovedAffiliate())<a class="btn accent" href="/go/{{ $tool->slug }}" rel="sponsored nofollow">Visit via affiliate link</a>@endif
      </div>
      @if($tool->hasApprovedAffiliate())
        <div class="notice"><strong>Affiliate disclosure:</strong> {{ $tool->affiliate_disclosure ?: 'This is an affiliate link. We may earn a commission at no extra cost to you. It does not affect our editorial assessment.' }}</div>
      @endif
    </div>

    <div class="panel"><h2>Specifications</h2>
      <table class="spec-table">
        <tr><th>Tool name</th><td>{{ $tool->name }}</td></tr>
        <tr><th>Category</th><td>{{ $tool->toolCategory->name ?? 'Not categorized' }}</td></tr>
        <tr><th>Official website</th><td>@if($tool->official_url)<a href="{{ $tool->official_url }}" rel="noopener nofollow">{{ $tool->official_url }}</a>@else Not verified @endif</td></tr>
        <tr><th>Supported platforms</th><td>{{ $tool->supported_platforms ?: 'Check the official site' }}</td></tr>
        <tr><th>Free plan</th><td>{{ $tool->free_plan ?: 'Not verified — check the official pricing page' }}</td></tr>
        <tr><th>Paid plan</th><td>{{ $tool->paid_plan ?: 'Not verified — check the official pricing page' }}</td></tr>
        <tr><th>Pricing</th><td>{{ $tool->pricing ?: 'Not verified' }}</td></tr>
        <tr><th>Best for</th><td>{{ $tool->best_for ?: 'See description above' }}</td></tr>
        <tr><th>Affiliate status</th><td>{{ $tool->affiliate_status === 'approved' ? 'Approved (disclosed)' : 'No affiliate relationship' }}</td></tr>
        <tr><th>Last verified</th><td>{{ $tool->last_verified_date ? $tool->last_verified_date->format('F j, Y') : 'Not verified' }}</td></tr>
      </table>
      <p style="font-size:12.8px;color:var(--muted);margin:14px 0 0">Plans, features and prices change. Fields we cannot confirm against an official source are marked "Not verified" rather than guessed. Verify on the official website before purchasing.</p>
    </div>

    @if(count($lines($tool->features)))
    <div class="panel"><h2>Main features</h2><ul style="padding-left:20px;color:var(--ink-2);font-size:14.5px">
      @foreach($lines($tool->features) as $x)<li style="margin-bottom:7px">{{ $x }}</li>@endforeach</ul></div>
    @endif
    <div class="grid g2">
      <div class="panel"><h2>Pros</h2>@if(count($lines($tool->pros)))<ul style="padding-left:20px;font-size:14px;color:var(--ink-2)">@foreach($lines($tool->pros) as $x)<li style="margin-bottom:6px">{{ $x }}</li>@endforeach</ul>@else<p style="color:var(--muted);font-size:14px">Not verified.</p>@endif</div>
      <div class="panel"><h2>Limitations</h2>@if(count($lines($tool->cons)))<ul style="padding-left:20px;font-size:14px;color:var(--ink-2)">@foreach($lines($tool->cons) as $x)<li style="margin-bottom:6px">{{ $x }}</li>@endforeach</ul>@else<p style="color:var(--muted);font-size:14px">Not verified — check the official documentation.</p>@endif</div>
    </div>
    @if($tool->alternatives)
    <div class="panel"><h2>Alternatives &amp; related notes</h2><p style="white-space:pre-line;color:var(--ink-2);font-size:14.5px">{{ $tool->alternatives }}</p></div>
    @endif
  </div>
  <aside>
    <div class="side-card"><h4>Quick facts</h4>
      <span class="badge pub">{{ $tool->kind === 'ai' ? 'AI Creation Tool' : 'Creator Tool' }}</span>
      <p style="font-size:13.2px;color:var(--muted);margin-top:12px">Verified {{ $tool->last_verified_date ? $tool->last_verified_date->format('F j, Y') : 'Not verified' }}</p>
    </div>
    <div class="side-card"><h4>Alternatives</h4>
      @foreach($alternatives as $a)<a style="display:block;margin-bottom:9px;font-size:13.4px;color:var(--ink-2)" href="{{ ($a->kind==='ai'?'/ai-tools/':'/tools/').$a->slug }}">{{ $a->name }} →</a>@endforeach
    </div>
    <div class="side-card"><h4>Compare tools</h4><p style="font-size:13px;color:var(--muted)">See side-by-side comparisons with verified sources.</p><a class="btn ghost" style="width:100%;justify-content:center" href="/compare">View comparisons</a></div>
  </aside>
</div>
@endsection
