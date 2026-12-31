<nav class="breadcrumb" aria-label="Breadcrumb">
  @foreach(app(\App\Services\SeoService::class)->get('breadcrumbs', []) as $i => $b)
    @if($i > 0)<span class="sep" aria-hidden="true">/</span>@endif
    @if($loop->last)<span aria-current="page">{{ $b['name'] }}</span>
    @else<a href="{{ $b['url'] }}">{{ $b['name'] }}</a>@endif
  @endforeach
</nav>
