<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title','Admin') | Kikonews Admin</title>
<meta name="robots" content="noindex,nofollow">
<link rel="stylesheet" href="/assets/site.css">
</head>
<body class="admin-body">
<div class="admin-top">
  <a class="brand" href="/admin"><img src="/images/logo.svg" alt="" width="28" height="28"><span>Kikonews Admin</span></a>
  <nav>
    <a href="/admin">Dashboard</a><a href="/admin/categories">Categories</a><a href="/admin/resources">Resources</a>
    <a href="/admin/articles">Articles</a><a href="/admin/tools">Tools</a><a href="/admin/comparisons">Comparisons</a>
    <a href="/admin/messages">Messages</a><a href="/admin/newsletters">Newsletter</a><a href="/admin/keywords">Keywords</a>
    <a href="/admin/versions">Versions</a><a href="/admin/redirects">Redirects</a><a href="/admin/tags">Tags</a>
    <a href="/admin/tool-categories">Tool Categories</a><a href="/admin/settings">Settings</a><a href="/admin/password">Password</a>
    <a href="/" target="_blank" rel="noopener">View site ↗</a>
    <form class="inline-form" method="POST" action="/admin/logout">@csrf<button class="mini-btn" type="submit">Log out</button></form>
  </nav>
</div>
<div class="admin-wrap">
  @if(session('status'))<div class="ok">{{ session('status') }}</div>@endif
  @if($errors->any())<div class="err"><ul style="margin:0;padding-left:20px">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
  @yield('content')
</div>
</body></html>
