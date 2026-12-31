<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
{!! app(\App\Services\SeoService::class)->meta() !!}
<link rel="icon" href="{{ ($siteSettings['favicon'] ?? null) ?: '/images/favicon.svg' }}" type="image/svg+xml">
<link rel="alternate" type="application/rss+xml" title="Kikonews Creator Guides" href="/rss.xml">
@if(!empty($siteSettings['google_analytics_id'] ?? null))
<script async src="https://www.googletagmanager.com/gtag/js?id={{ e($siteSettings['google_analytics_id']) }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments)}gtag('js',new Date());gtag('config','{{ e($siteSettings['google_analytics_id']) }}');</script>
@endif
@if(file_exists(public_path('build/manifest.json')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
@else
    <link rel="stylesheet" href="/assets/site.css">
    <script src="/assets/site.js" defer></script>
@endif
{!! app(\App\Services\SeoService::class)->schema() !!}
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>
<header class="site-header">
  <div class="wrap header-inner">
    <a class="brand" href="/" aria-label="Kikonews home">
      <img src="{{ ($siteSettings['logo'] ?? null) ?: '/images/logo.svg' }}" alt="Kikonews logo" width="34" height="34">
      <span>{{ $siteSettings['brand_name'] ?? 'Kikonews' }}</span>
    </a>
    <nav class="main-nav" id="main-nav" aria-label="Primary">
      @php
        $nav = [
          ['Home','/'],['Creator Templates','/creator-templates'],['Video Creation','/video-creation'],
          ['AI Creation Tools','/ai-creation-tools'],['Social Media Resources','/social-media-resources'],
          ['Creative Assets','/creative-assets'],['Creator Tools','/creator-tools'],['Guides & Inspiration','/guides-inspiration'],
        ];
      @endphp
      @foreach($nav as [$label,$url])
        <a href="{{ $url }}" class="{{ request()->is(trim($url,'/')) || (trim($url,'/')==='' && request()->is('/')) ? 'active' : '' }}">{{ $label }}</a>
      @endforeach
    </nav>
    <div class="header-actions">
      <a class="icon-btn" href="/search" aria-label="Search">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      </a>
      <button class="menu-btn" id="menu-btn" aria-label="Toggle menu" aria-expanded="false"><span></span><span></span><span></span></button>
    </div>
  </div>
</header>

<main id="main">
@yield('content')
</main>

<footer class="site-footer">
  <div class="wrap footer-grid">
    <div class="footer-brand">
      <a class="brand" href="/"><img src="/images/logo-mark.svg" alt="" width="30" height="30"><span>Kikonews</span></a>
      <p class="slogan">{{ $siteSettings['slogan'] ?? 'Free Resources for Better Content Creation.' }}</p>
      <p class="footer-note">A practical resource hub for content creators: free templates, video assets, AI creation tools, social media resources and productivity solutions.</p>
      <form class="footer-sub" method="POST" action="/newsletter">
        @csrf
        <label for="footer-email" class="sr-only">Email address</label>
        <input id="footer-email" type="email" name="email" placeholder="Your email address" required maxlength="180">
        <input type="text" name="hp" class="hp" tabindex="-1" autocomplete="off" aria-hidden="true">
        <button type="submit">Subscribe</button>
      </form>
      <p class="tiny">We only store your email. No mail service is configured yet, so no emails are sent.</p>
    </div>
    <div>
      <h4>Explore</h4>
      <a href="/creator-templates">Creator Templates</a><a href="/video-creation">Video Creation</a>
      <a href="/ai-creation-tools">AI Creation Tools</a><a href="/social-media-resources">Social Media Resources</a>
      <a href="/creative-assets">Creative Assets</a><a href="/creator-tools">Creator Tools</a><a href="/guides-inspiration">Guides & Inspiration</a>
    </div>
    <div>
      <h4>Library</h4>
      <a href="/resources">All Resources</a><a href="/templates">Templates</a><a href="/ai-tools">AI Tools</a>
      <a href="/tools">Creator Tools</a><a href="/compare">Tool Comparisons</a><a href="/guides">Guides</a><a href="/categories">Categories</a>
    </div>
    <div>
      <h4>About</h4>
      <a href="/about-us">About Us</a><a href="/contact">Contact Us</a><a href="/privacy">Privacy Policy</a>
      <a href="/terms">Terms of Service</a><a href="/affiliate-disclosure">Affiliate Disclosure</a>
      <a href="/copyright-policy">Copyright Policy</a><a href="/versions">Version History</a>
    </div>
  </div>
  <div class="wrap footer-bottom">
    <span>&copy; {{ date('Y') }} Kikonews. {{ $siteSettings['footer_content'] ?? 'Free Resources for Better Content Creation.' }}</span>
    <span>Original resources are free for personal and commercial use. Third-party resources link to their official sources.</span>
  </div>
</footer>
@if(session('newsletter_status') || session('newsletter_error'))
<div class="toast" role="status">{{ session('newsletter_status') ?? session('newsletter_error') }}</div>
@endif
</body>
</html>
