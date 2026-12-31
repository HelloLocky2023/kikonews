@extends('layouts.admin')
@section('title', $title)
@section('content')
<div class="admin-title">
  <h1>{{ $title }}</h1>
  <a class="btn accent" href="{{ route($prefix.'.create') }}">+ New {{ \Illuminate\Support\Str::singular($title) }}</a>
</div>

<div class="admin-card">
  <form class="filters" method="GET" action="{{ route($prefix.'.index') }}" style="margin-bottom:14px">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search {{ strtolower($title) }}...">
    @if($statusEnabled)
    <select name="status">
      <option value="">All statuses</option>
      @foreach($statuses as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach
    </select>
    @endif
    @if(!empty($filters['kind']))
    <select name="kind"><option value="">All kinds</option>@foreach($filters['kind'] as $v=>$l)<option value="{{ $v }}" @selected(request('kind')===$v)>{{ $l }}</option>@endforeach</select>
    @endif
    @if(!empty($filters['resource_type']))
    <select name="resource_type"><option value="">All types</option>@foreach($filters['resource_type'] as $v=>$l)<option value="{{ $v }}" @selected(request('resource_type')===$v)>{{ $l }}</option>@endforeach</select>
    @endif
    <button class="btn" type="submit">Filter</button>
    @if(request()->hasAny(['q','status','kind','resource_type']))<a class="mini-btn" href="{{ route($prefix.'.index') }}">Reset</a>@endif
  </form>

  <div class="table-wrap">
  <table class="admin-table">
    <thead><tr>@foreach($columns as $label)<th>{{ $label }}</th>@endforeach<th style="text-align:right">Actions</th></tr></thead>
    <tbody>
      @forelse($items as $item)
      <tr>
        @foreach($columns as $col=>$label)
          @php
            if (str_contains($col,'.')) { [$rel,$attr]=explode('.',$col,2); $v=optional($item->$rel)->$attr; }
            else { $v=$item->$col; }
            if (is_bool($v)) $v = $v ? 'Yes' : 'No';
            if ($v instanceof \DateTimeInterface) $v = $v->format('Y-m-d H:i');
          @endphp
          <td>
            @if($col==='status')<span class="badge {{ $v==='published'?'pub':'draft' }}">{{ $v ?? '—' }}</span>
            @else{{ \Illuminate\Support\Str::limit((string)($v ?? '—'), 70) }}@endif
          </td>
        @endforeach
        <td style="text-align:right;white-space:nowrap">
          <a class="mini-btn" href="{{ route($prefix.'.preview', $item->id) }}">Preview</a>
          <a class="mini-btn" href="{{ route($prefix.'.edit', $item->id) }}">Edit</a>
          @if($statusEnabled)
          <form class="inline-form" method="POST" action="{{ route($prefix.'.status', $item->id) }}">
            @csrf
            <select name="status" onchange="this.form.submit()" style="font-size:12px;padding:4px 6px;border:1px solid var(--line);border-radius:6px">
              @foreach($statuses as $s)<option value="{{ $s }}" @selected(($item->status ?? '')===$s)>{{ ucfirst($s) }}</option>@endforeach
            </select>
          </form>
          @endif
          <form class="inline-form" method="POST" action="{{ route($prefix.'.destroy', $item->id) }}" onsubmit="return confirm('Delete this record permanently?')">
            @csrf @method('DELETE')<button class="mini-btn danger" type="submit">Delete</button>
          </form>
        </td>
      </tr>
      @empty
      <tr><td colspan="{{ count($columns)+1 }}">No records yet. <a href="{{ route($prefix.'.create') }}">Create the first one</a>.</td></tr>
      @endforelse
    </tbody>
  </table>
  </div>
  <div class="pagination" style="margin-top:16px">{{ $items->links('pagination::simple-default') }}</div>
</div>
@endsection
