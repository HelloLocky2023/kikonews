<article class="card tool-card">
  <div class="tool-top">
    <div class="tool-logo">{{ \Illuminate\Support\Str::substr($tool->name, 0, 1) }}</div>
    <div><h3><a href="{{ ($tool->kind === 'ai' ? '/ai-tools/' : '/tools/').$tool->slug }}">{{ $tool->name }}</a></h3>
    <span class="card-kicker">{{ $tool->toolCategory->name ?? ($tool->kind === 'ai' ? 'AI Creation Tool' : 'Creator Tool') }}</span></div>
  </div>
  <p>{{ \Illuminate\Support\Str::limit($tool->description, 140) }}</p>
  <div class="card-meta"><span>Free plan: {{ $tool->free_plan ? 'Yes' : 'Check official site' }}</span><span>{{ $tool->last_verified_date ? 'Verified '.$tool->last_verified_date->format('M Y') : 'Not verified' }}</span></div>
</article>
