<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    private const FIELDS = [
        'brand_name','website_name','slogan','website_title','website_description','contact_email',
        'logo','favicon','social_twitter','social_youtube','social_instagram','social_github',
        'seo_default_title','seo_default_description','google_analytics_id','google_site_verification',
        'affiliate_disclosure','footer_content',
    ];

    public function index()
    {
        return view('admin.settings', ['settings'=>WebsiteSetting::pluck('value','key')->all(), 'fields'=>self::FIELDS]);
    }

    public function update(Request $request)
    {
        $rules = [];
        foreach (self::FIELDS as $f) $rules[$f] = ['nullable','string','max:5000'];
        $data = $request->validate($rules);
        foreach ($data as $key => $value) {
            WebsiteSetting::updateOrCreate(['key'=>$key], ['value'=>$value, 'group'=>$this->group($key)]);
        }
        return back()->with('status','Website settings saved.');
    }

    private function group(string $key): string
    {
        return match (true) {
            str_starts_with($key,'seo_') || str_starts_with($key,'google_') => 'seo',
            str_starts_with($key,'social_') => 'social',
            in_array($key,['logo','favicon','brand_name','website_name','slogan','website_title','website_description']) => 'branding',
            default => 'general',
        };
    }
}
