@extends('layouts.admin')
@section('title', ($item ? 'Edit ' : 'New ').\Illuminate\Support\Str::singular($title))
@section('content')
<div class="admin-title">
  <h1>{{ $item ? 'Edit ' : 'New ' }}{{ \Illuminate\Support\Str::singular($title) }}</h1>
  <div><a class="mini-btn" href="{{ route($prefix.'.index') }}">← Back to list</a>
  @if($item)<a class="mini-btn" href="{{ route($prefix.'.preview', $item->id) }}">Preview</a>@endif</div>
</div>

<form class="admin-form admin-card" method="POST" action="{{ $item ? route($prefix.'.update', $item->id) : route($prefix.'.store') }}">
  @csrf
  @if($item)@method('PUT')@endif

  <div class="admin-form-grid">
  @foreach($fields as $i => $f)
    @php
      $n = $f['name']; $t = $f['type'];
      $val = old($n, $item ? $item->$n : ($f['default'] ?? null));
      if ($t === 'lines' && is_array($val)) $val = implode("\n", $val);
      if ($t === 'csv' && is_array($val)) $val = implode(', ', $val);
      $opts = $options[$i] ?? ($f['options'] ?? []);
      $wide = in_array($t, ['textarea','markdown','lines']) || ($f['name'] ?? '') === 'content';
    @endphp
    @if($t === 'checkbox')
      <div class="check-row" style="grid-column:1/-1">
        <input type="hidden" name="{{ $n }}" value="0">
        <input type="checkbox" id="f-{{ $n }}" name="{{ $n }}" value="1" @checked((bool) $val)>
        <label for="f-{{ $n }}" style="margin:0;font-weight:600">{{ $f['label'] }}</label>
      </div>
    @else
    <div class="form-row" style="@if($wide)grid-column:1/-1@endif">
      <label for="f-{{ $n }}">{{ $f['label'] }}@if(!empty($f['required'])) <span style="color:#d64545">*</span>@endif</label>
      @if($t === 'select')
        <select id="f-{{ $n }}" name="{{ $n }}" @if(!empty($f['required']))required@endif>
          @if(!empty($f['nullable']))<option value="">— None —</option>@endif
          @foreach($opts as $v=>$l)<option value="{{ $v }}" @selected((string)$val === (string)$v)>{{ $l }}</option>@endforeach
        </select>
      @elseif(in_array($t, ['textarea','markdown','lines']))
        <textarea id="f-{{ $n }}" name="{{ $n }}" class="{{ $t==='markdown'?'tall':'' }}" rows="{{ $t==='markdown'?22:($t==='lines'?7:4) }}" placeholder="{{ $f['help'] ?? '' }}">{{ $val }}</textarea>
      @else
        <input id="f-{{ $n }}" type="{{ $t==='number'?'number':($t==='date'?'date':($t==='datetime'?'datetime-local':($t==='url'?'url':'text'))) }}"
               name="{{ $n }}" value="{{ $val }}" @if(!empty($f['required']))required@endif
               @if(!empty($f['help']))placeholder="{{ $f['help'] }}"@endif>
      @endif
      @if(!empty($f['help']) && $t !== 'textarea' && $t !== 'markdown' && $t !== 'lines')<div class="help">{{ $f['help'] }}</div>@endif
      @error($n)<div class="err" style="margin-top:6px">{{ $message }}</div>@enderror
    </div>
    @endif
  @endforeach
  </div>

  <div class="btn-row" style="margin-top:8px">
    <button class="btn accent" type="submit">{{ $item ? 'Save changes' : 'Create' }}</button>
    <a class="btn ghost" href="{{ route($prefix.'.index') }}">Cancel</a>
  </div>
</form>
@endsection
