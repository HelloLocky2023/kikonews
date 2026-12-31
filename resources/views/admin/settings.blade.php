@extends('layouts.admin')
@section('title','Website settings')
@section('content')
<div class="admin-title"><h1>Website settings</h1></div>
<form class="admin-card admin-form" method="POST" action="{{ route('admin.settings.update') }}">
  @csrf
  @php
    $labels = [
      'brand_name'=>'Brand name','website_name'=>'Website name','slogan'=>'Slogan','website_title'=>'Default page title',
      'website_description'=>'Default meta description','contact_email'=>'Contact email','logo'=>'Logo path','favicon'=>'Favicon path',
      'social_twitter'=>'X / Twitter URL','social_youtube'=>'YouTube URL','social_instagram'=>'Instagram URL','social_github'=>'GitHub URL',
      'seo_default_title'=>'SEO default title','seo_default_description'=>'SEO default description',
      'google_analytics_id'=>'GA4 Measurement ID','google_site_verification'=>'Google site verification code',
      'affiliate_disclosure'=>'Affiliate disclosure text','footer_content'=>'Footer note',
    ];
    $long = ['website_description','seo_default_description','affiliate_disclosure','footer_content'];
  @endphp
  <div class="admin-form-grid">
    @foreach($fields as $f)
    <div class="form-row" @if(in_array($f,$long))style="grid-column:1/-1"@endif>
      <label for="s-{{ $f }}">{{ $labels[$f] ?? \Illuminate\Support\Str::headline($f) }}</label>
      @if(in_array($f,$long))
        <textarea id="s-{{ $f }}" name="{{ $f }}" rows="3">{{ old($f, $settings[$f] ?? '') }}</textarea>
      @else
        <input id="s-{{ $f }}" type="text" name="{{ $f }}" value="{{ old($f, $settings[$f] ?? '') }}">
      @endif
      @error($f)<div class="err" style="margin-top:6px">{{ $message }}</div>@enderror
    </div>
    @endforeach
  </div>
  <div class="btn-row"><button class="btn accent" type="submit">Save settings</button></div>
  <p class="tiny" style="margin-top:14px">GA4 and site-verification meta tags only load when the corresponding ID is set here. No third-party script is loaded by default.</p>
</form>
@endsection
