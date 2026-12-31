<article class="card resource-card">
  <a class="card-media" href="{{ ($resource->category && $resource->category->slug === 'creator-templates') ? '/templates/'.$resource->slug : '/resources/'.$resource->slug }}">
    <img src="{{ $resource->cover ?: '/images/og-default.svg' }}" alt="{{ e($resource->name) }} preview" loading="lazy" width="400" height="240">
    <span class="type-badge">{{ $resource->typeLabel() }}</span>
  </a>
  <div class="card-body">
    <span class="card-kicker">{{ $resource->category->name ?? 'Resource' }}</span>
    <h3><a href="{{ ($resource->category && $resource->category->slug === 'creator-templates') ? '/templates/'.$resource->slug : '/resources/'.$resource->slug }}">{{ $resource->name }}</a></h3>
    <p>{{ \Illuminate\Support\Str::limit($resource->summary, 110) }}</p>
    <div class="card-meta"><span>{{ strtoupper($resource->file_format ?: 'Resource') }}</span><span>{{ $resource->is_free ? 'Free' : 'Paid' }}</span></div>
  </div>
</article>
