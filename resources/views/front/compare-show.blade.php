@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">@include('components.breadcrumb')
  <h1>{{ $comparison->title }}</h1><p>{{ $comparison->summary }}</p>
  <div style="font-size:13px;color:var(--muted);margin-top:12px">Last verified: {{ $comparison->last_verified_date ? $comparison->last_verified_date->format('F j, Y') : 'Not verified' }}</div>
</div></div>
<section class="section"><div class="wrap">
  @php $dims = $comparison->dimensions ?: ['Price','Free Plan','Features','Supported Platforms','Ease of Use','Best For','Limitations']; @endphp
  <div class="compare-wrap"><table class="compare-table">
    <thead><tr><th>Dimension</th>@foreach($tools as $t)<th><a href="{{ ($t->kind==='ai'?'/ai-tools/':'/tools/').$t->slug }}">{{ $t->name }}</a></th>@endforeach</tr></thead>
    <tbody>
      @foreach($dims as $dim)
      <tr><th>{{ $dim }}</th>
        @foreach($tools as $t)
        <td>@php $v = match(strtolower($dim)) {
          'price' => $t->pricing ?: 'Not verified',
          'free plan','free_plan' => $t->free_plan ?: 'Not verified',
          'features' => $t->features ? \Illuminate\Support\Str::limit(str_replace("\n", '; ', $t->features), 180) : 'Not verified',
          'supported platforms','platforms' => $t->supported_platforms ?: 'Not verified',
          'ease of use' => 'Not verified',
          'best for','best_for' => $t->best_for ?: 'Not verified',
          'limitations','cons' => $t->cons ? \Illuminate\Support\Str::limit(str_replace("\n", '; ', $t->cons), 180) : 'Not verified',
          default => 'See tool detail',
        }; @endphp {{ $v }}</td>
        @endforeach
      </tr>
      @endforeach
    </tbody>
  </table></div>
  <p style="font-size:12.8px;color:var(--muted);margin-top:12px">Only fields that could be checked against an official source are stated; everything else is marked "Not verified". Prices and plans change — confirm on the official website.</p>

  @if($body)<div class="prose" style="margin-top:32px">{!! $body !!}</div>@endif
  @if($comparison->sources)<div class="panel" style="margin-top:24px"><h2>Sources</h2><p style="white-space:pre-line;font-size:14px;color:var(--ink-2)">{{ $comparison->sources }}</p></div>@endif
</div></section>
@endsection
