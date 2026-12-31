@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">@include('components.breadcrumb')
  <h1>About Kikonews</h1><p>Free Resources for Better Content Creation.</p></div></div>
<section class="section"><div class="wrap"><div class="grid g2" style="align-items:start">
  <div class="prose">
    <h2>What Kikonews is</h2>
    <p>Kikonews is a practical resource hub for content creators. It provides free templates, video assets, AI creation tools, social media resources, and productivity solutions to help creators produce better content and work more efficiently.</p>
    <p>Despite the name, Kikonews is not a news outlet, an AI news blog, or a general link directory. It is a working library organised around the tasks creators actually do: making thumbnails and banners, planning posts, editing video, finding assets with a clear license, choosing software, and building a repeatable workflow.</p>
    <h2>Who it is for</h2>
    <ul><li>YouTube, TikTok and Instagram creators</li><li>Video editors and UGC creators</li><li>Content operators and social media managers</li><li>Freelancers and small creative teams</li></ul>
    <h2>What you will find</h2>
    <p>Seven topic clusters: <a href="/creator-templates">Creator Templates</a>, <a href="/video-creation">Video Creation</a>, <a href="/ai-creation-tools">AI Creation Tools</a>, <a href="/social-media-resources">Social Media Resources</a>, <a href="/creative-assets">Creative Assets</a>, <a href="/creator-tools">Creator Tools</a> and <a href="/guides-inspiration">Guides &amp; Inspiration</a>.</p>
    <p>Every resource page states where the file comes from, its license, whether commercial use and modification are allowed, and how to use it. Original downloads are made by us and stored on this site. Third-party free resources are labelled <em>External Free Resource</em> and link to the official page; we do not repackage or redistribute third-party files.</p>
    <h2>How we handle tool information</h2>
    <p>Tool pages list features, free and paid plans, platforms, pros and cons, and the official website. When a detail cannot be confirmed against an official source, it is marked <em>Not verified</em> instead of being guessed. Plans and prices change, so each page carries a last-verified date. See the <a href="/affiliate-disclosure">Affiliate Disclosure</a> for how commercial links are handled.</p>
  </div>
  <div>
    <div class="panel"><h2>At a glance</h2>
      <table class="spec-table">
        <tr><th>Focus</th><td>Creator Resources &amp; Tools</td></tr>
        <tr><th>Language</th><td>English</td></tr>
        <tr><th>Audience</th><td>Global content creators</td></tr>
        <tr><th>Cost</th><td>Free resources, free templates, free tutorials</td></tr>
        <tr><th>Business model</th><td>Free resources today; affiliate and advertising may follow</td></tr>
      </table>
    </div>
    <div class="panel"><h2>Get started</h2>
      <a class="btn" href="/templates">Browse free templates</a>
      <a class="btn ghost" style="margin-top:8px" href="/guides">Read creator guides</a>
      <a class="btn ghost" style="margin-top:8px" href="/contact">Contact us</a>
    </div>
  </div>
</div></div></section>
@endsection
