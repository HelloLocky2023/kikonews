@extends('layouts.app')
@section('content')
<section class="hero">
  <div class="wrap">
    <span class="hero-eyebrow">Creator resources &amp; tools</span>
    <h1>Create Better Content with <em>Free Resources.</em></h1>
    <p class="lead">Discover free templates, video assets, AI creation tools, and practical resources for content creators.</p>
    <form class="hero-search" action="/search" method="GET" role="search">
      <label class="sr-only" for="hero-q">Search creator resources</label>
      <input id="hero-q" name="q" type="search" placeholder="Search templates, AI tools, video assets..." maxlength="120">
      <button type="submit">Search</button>
    </form>
    <div class="quick">
      <a href="/creator-templates">Creator Templates</a><a href="/video-creation">Video Creation</a>
      <a href="/ai-creation-tools">AI Creation Tools</a><a href="/social-media-resources">Social Media Resources</a>
      <a href="/creator-tools">Creator Tools</a>
    </div>
    <div class="hero-stats">
      <div><strong>{{ \App\Models\Resource::published()->count() }}</strong>Free resources</div>
      <div><strong>{{ \App\Models\Article::published()->count() }}</strong>Creator guides</div>
      <div><strong>{{ \App\Models\Tool::published()->count() }}</strong>Tools reviewed</div>
      <div><strong>7</strong>Resource categories</div>
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    @include('components.section-head', ['eyebrow'=>'Start here','title'=>'Explore Creator Resources','sub'=>'Seven topic clusters built around the way creators actually work: planning, designing, editing, publishing and improving.','link'=>'/categories','linkText'=>'All categories'])
    <div class="pillar-grid">
      @foreach($pillars as $i => $p)
      <a class="pillar" href="/{{ $p->slug }}">
        <span class="num">0{{ $i+1 }}</span>
        <h3>{{ $p->name }}</h3>
        <p>{{ \Illuminate\Support\Str::limit($p->description, 92) }}</p>
      </a>
      @endforeach
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    @include('components.section-head', ['eyebrow'=>'Download & use','title'=>'Featured Creator Templates','sub'=>'Original files you can preview, download and edit today.','link'=>'/templates','linkText'=>'All templates'])
    <div class="grid g4">
      @forelse($featuredTemplates as $r) @include('components.resource-card', ['resource'=>$r]) @empty
      <div class="empty">Templates are being published. Check back shortly.</div> @endforelse
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    @include('components.section-head', ['eyebrow'=>'Production','title'=>'Video Creation Resources','sub'=>'Templates, transitions, subtitles, sound effects and editing assets with compatibility notes.','link'=>'/video-creation','linkText'=>'Video creation'])
    <div class="grid g5">
      @forelse($videoResources as $r) @include('components.resource-card', ['resource'=>$r]) @empty
      <div class="empty">Video resources are being published.</div> @endforelse
    </div>
    <div class="chip-row">
      <a class="chip" href="/video-creation/video-templates">Video Templates</a>
      <a class="chip" href="/video-creation/video-transitions">Transitions</a>
      <a class="chip" href="/video-creation/subtitle-templates">Subtitle Templates</a>
      <a class="chip" href="/video-creation/sound-effects">Sound Effects</a>
      <a class="chip" href="/video-creation/video-editing-assets">Editing Assets</a>
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    @include('components.section-head', ['eyebrow'=>'Verified tools','title'=>'AI Creation Tools','sub'=>'What each tool actually does, its free plan, supported platforms and official link. Pricing is verified against official sources or marked as not verified.','link'=>'/ai-tools','linkText'=>'All AI tools'])
    <div class="grid g4">
      @forelse($aiTools as $t) @include('components.tool-card', ['tool'=>$t]) @empty
      <div class="empty">AI tool reviews are being published.</div> @endforelse
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    @include('components.section-head', ['eyebrow'=>'Software & workflows','title'=>'Popular Creator Tools','sub'=>'Editing, design, scheduling, analytics and recording software with honest limitations.','link'=>'/tools','linkText'=>'All creator tools'])
    <div class="grid g3">
      @forelse($creatorTools as $t) @include('components.tool-card', ['tool'=>$t]) @empty
      <div class="empty">Tool reviews are being published.</div> @endforelse
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    @include('components.section-head', ['eyebrow'=>'Platform resources','title'=>'Social Media Resources','sub'=>'YouTube, Instagram, TikTok and other platform resources, guidelines and planning templates.','link'=>'/social-media-resources','linkText'=>'Social media resources'])
    <div class="grid g4">
      @forelse($socialResources as $r) @include('components.resource-card', ['resource'=>$r]) @empty
      <div class="empty">Social media resources are being published.</div> @endforelse
    </div>
  </div>
</section>

<section class="section">
  <div class="wrap">
    @include('components.section-head', ['eyebrow'=>'Licensing first','title'=>'Free Creative Assets','sub'=>'Fonts, icons, illustrations and visual assets with clear license and commercial-use notes.','link'=>'/creative-assets','linkText'=>'Creative assets'])
    <div class="grid g4">
      @forelse($creativeAssets as $r) @include('components.resource-card', ['resource'=>$r]) @empty
      <div class="empty">Creative assets are being published.</div> @endforelse
    </div>
  </div>
</section>

<section class="section alt">
  <div class="wrap">
    @include('components.section-head', ['eyebrow'=>'Learn & improve','title'=>'Latest Guides','sub'=>'Practical, step-by-step guides for thumbnails, short-form video, editing and creator workflows.','link'=>'/guides','linkText'=>'All guides'])
    <div class="grid g3">
      @forelse($latestGuides as $a) @include('components.article-card', ['article'=>$a]) @empty
      <div class="empty">Guides are being published.</div> @endforelse
    </div>
  </div>
</section>

<section class="newsletter">
  <div class="wrap newsletter-inner">
    <div><h2>Get Free Creator Resources Every Week.</h2><p>Subscribe to be notified when new templates, tools and guides are published. No mail service is configured yet, so we only store your address.</p></div>
    <form class="nl-form" method="POST" action="/newsletter">
      @csrf
      <label class="sr-only" for="nl-email">Email address</label>
      <input id="nl-email" type="email" name="email" placeholder="Your email address" required maxlength="180">
      <input type="text" name="hp" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
      <button type="submit">Subscribe</button>
    </form>
  </div>
</section>
@endsection
