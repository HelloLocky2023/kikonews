<div class="section-head">
  <div>
    @if(isset($eyebrow))<span class="eyebrow">{{ $eyebrow }}</span>@endif
    <h2>{{ $title }}</h2>
    @if(isset($sub))<p>{{ $sub }}</p>@endif
  </div>
  @if(isset($link))<a class="text-link" href="{{ $link }}">{{ $linkText ?? 'View all' }} <span aria-hidden="true">→</span></a>@endif
</div>
