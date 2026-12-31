<article class="card article-card">
  <div class="article-meta"><span>{{ $article->category->name ?? 'Guide' }}</span><span>{{ optional($article->published_at)->format('M j, Y') }}</span></div>
  <h3><a href="/guides/{{ $article->slug }}">{{ $article->title }}</a></h3>
  <p>{{ \Illuminate\Support\Str::limit($article->summary, 150) }}</p>
  <a class="text-link" href="/guides/{{ $article->slug }}">Read the guide <span aria-hidden="true">→</span></a>
</article>
