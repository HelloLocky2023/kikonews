@extends('layouts.admin')
@section('title', 'Preview')
@section('content')
<div class="admin-title"><h1>Preview: {{ $item->name ?? $item->title ?? ('#'.$item->id) }}</h1>
<a class="mini-btn" href="{{ route($prefix.'.edit', $item->id) }}">← Edit</a></div>
<div class="notice blue">This record is not published yet, so there is no public URL. Below is the stored content as it will appear after publishing.</div>
<div class="admin-card">
  <table class="admin-table"><tbody>
    @foreach($fields as $f)
      @php $v = $item->{$f['name']} ?? null; if (is_array($v)) $v = implode(', ', $v); if (is_bool($v)) $v = $v ? 'Yes' : 'No'; @endphp
      <tr><th style="width:190px">{{ $f['label'] }}</th><td>{{ \Illuminate\Support\Str::limit((string)($v ?? '—'), 400) }}</td></tr>
    @endforeach
    <tr><th>Status</th><td><span class="badge {{ ($item->status ?? '')==='published'?'pub':'draft' }}">{{ $item->status ?? '—' }}</span></td></tr>
  </tbody></table>
</div>
<div class="admin-card"><h2>Content</h2><div class="prose" style="padding:0">{!! \App\Services\MarkdownService::toHtml((string)($item->content ?? '')) !!}</div></div>
@endsection
