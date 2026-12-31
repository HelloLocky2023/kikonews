<?php

namespace App\Http\Controllers;

use App\Models\{Article, Category, Resource, Tool, ToolCategory, VersionUpdate, WebsiteSetting};
use App\Services\SeoService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(SeoService $seo): View
    {
        $seo->page('Kikonews - Free Resources for Better Content Creation',
            'Discover free templates, video assets, AI creation tools, and practical resources for content creators.');

        $pillars = Category::topLevel()->published()->orderBy('sort_order')->get();
        $featuredTemplates = Resource::published()->where('is_featured', true)
            ->whereIn('resource_type', ['original_download'])
            ->whereHas('category', fn ($q) => $q->where('slug', 'creator-templates'))
            ->with('category')->latest('published_at')->take(4)->get();
        if ($featuredTemplates->isEmpty()) {
            $featuredTemplates = Resource::published()->whereHas('category', fn ($q) => $q->where('slug', 'creator-templates'))->take(4)->get();
        }
        $videoResources = Resource::published()->whereHas('category', fn ($q) => $q->where('slug', 'video-creation'))->take(5)->get();
        $aiTools = Tool::published()->ai()->orderByDesc('is_featured')->take(4)->get();
        $creatorTools = Tool::published()->creator()->orderByDesc('is_featured')->take(6)->get();
        $socialResources = Resource::published()->whereHas('category', fn ($q) => $q->where('slug', 'social-media-resources'))->take(4)->get();
        $creativeAssets = Resource::published()->whereHas('category', fn ($q) => $q->where('slug', 'creative-assets'))->take(4)->get();
        $latestGuides = Article::published()->with('category')->latest('published_at')->take(6)->get();
        $toolCategories = ToolCategory::orderBy('sort_order')->take(8)->get();
        $versions = VersionUpdate::where('status', 'published')->latest('released_at')->take(5)->get();
        $settings = WebsiteSetting::pluck('value', 'key')->all();

        return view('front.home', compact('pillars','featuredTemplates','videoResources','aiTools',
            'creatorTools','socialResources','creativeAssets','latestGuides','toolCategories','versions','settings'));
    }
}
