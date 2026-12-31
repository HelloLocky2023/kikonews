@extends('layouts.app')
@section('content')
<div class="page-head"><div class="wrap">@include('components.breadcrumb')
  <h1>Privacy Policy</h1><p>This policy describes what this website actually stores. It is kept in line with the current implementation.</p>
  <div style="font-size:13px;color:var(--muted)">Last updated: December 31, 2026</div></div></div>
<section class="section"><div class="wrap"><div class="prose" style="max-width:900px;margin:auto">
  <h2>What we collect</h2>
  <ul>
    <li><strong>Contact form submissions:</strong> name, email address, subject and message, plus a hashed (non-reversible) form of your IP address and the submission time. Messages are stored in our MySQL database and are visible only to administrators.</li>
    <li><strong>Newsletter subscriptions:</strong> email address, subscription status, subscription and unsubscription times, and a simple source label. No email delivery service is configured, so we do not send emails at this stage.</li>
    <li><strong>Anonymous usage logs:</strong> when you download an original resource or follow an external or affiliate link, we store the item ID, a hashed IP value, the referring page (where provided), the browser user agent for downloads, a timestamp and, for affiliate links, the network name. These are used for internal statistics only.</li>
    <li><strong>Session cookie:</strong> Laravel issues a session cookie to keep the site working (CSRF protection for forms and authentication for the admin area). Sessions and cache are stored in Redis with a project-specific key prefix.</li>
  </ul>
  <h2>What we do not collect</h2>
  <ul><li>We do not create advertising or tracking profiles, and we do not sell personal data.</li>
  <li>We do not store raw IP addresses in analytics logs; a salted hash is kept instead.</li>
  <li>We do not send newsletter emails or marketing emails until a mail service is configured and this policy is updated accordingly.</li>
  <li>No Google Analytics 4 tag is loaded unless a measurement ID is configured in the site settings. If configured, the GA4 script will be loaded and Google's own data collection applies.</li>
  <li>We use no third-party advertising cookies and no embedded social media trackers.</li></ul>
  <h2>Why we store it</h2>
  <p>To answer messages you send, maintain the subscription list, count downloads and outbound clicks for internal reporting, protect forms against abuse (CSRF tokens, rate limits and spam traps), and keep the admin area secure.</p>
  <h2>Retention and your choices</h2>
  <p>Contact messages are kept until an administrator deletes them. Newsletter entries can be cancelled through the unsubscribe link or by contacting us; you can also request deletion. Download and click logs contain no identifying information and are retained for aggregate statistics.</p>
  <p>To request access to or deletion of the data associated with your email address, use the <a href="/contact">Contact Us</a> form.</p>
  <h2>Security</h2>
  <p>Forms are protected with CSRF tokens and server-side validation, uploads are restricted by type and MIME, administrative access requires an authenticated account with a hashed password, and the site is served over HTTPS. The server, database and Redis are accessible only from the local machine.</p>
  <h2>Changes</h2>
  <p>If we add analytics, a mail service or other data processing, this policy and the site's version notes will be updated before those features are enabled.</p>
</div></div></section>
@endsection
