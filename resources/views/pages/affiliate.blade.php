@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">@include('components.breadcrumb')<h1>Affiliate Disclosure</h1><p>How commercial relationships are handled on Kikonews.</p></div></div>
<section class="section"><div class="wrap"><div class="prose" style="max-width:900px;margin:auto">
  <p>Kikonews is a free resource library. Some links to software or services may, in the future, be affiliate links. Here is exactly how that works on this site.</p>
  <h2>Current status</h2>
  <div class="notice blue"><strong>No affiliate relationship is assumed.</strong> An affiliate URL is only used when a tool record has been explicitly reviewed and marked as approved in the admin area. Until then, tool pages link only to the official website, and the affiliate status shown is "No affiliate relationship".</div>
  <h2>How affiliate links work</h2>
  <ul><li>Approved affiliate targets are reached through an internal <code>/go/{slug}</code> redirect, never through an arbitrary user-supplied URL. Targets are checked to prevent open redirects.</li>
  <li>Affiliate links carry <code>rel="sponsored"</code> and are accompanied by a disclosure on the tool page.</li>
  <li>Each click is recorded anonymously (tool ID, source page, target URL, network name, hashed IP and timestamp) for internal reporting.</li>
  <li>A commission, if any, does not change the price you pay. It does not influence which tools we include or how we describe their limitations.</li></ul>
  <h2>What we will not do</h2>
  <ul><li>Invent discounts, offers, ratings, reviews, user numbers or product features.</li><li>Claim a partnership with Impact, PartnerStack, Awin, ShareASale or any other network before approval exists.</li>
  <li>Present a paid affiliate product as one of our free resources, or hide a commercial relationship.</li></ul>
  <p>Free original resources and free guides are never gated behind an affiliate link. See also the <a href="/privacy">Privacy Policy</a> and <a href="/terms">Terms of Service</a>.</p>
</div></div></section>
@endsection
