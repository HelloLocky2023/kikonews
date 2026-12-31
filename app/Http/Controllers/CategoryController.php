<?php

namespace App\Http\Controllers;

use App\Models\{Article, Category, Resource, Tool};
use App\Services\SeoService;
use Illuminate\Contracts\View\View;

class CategoryController extends Controller
{
    public function index(SeoService $seo): View
    {
        $seo->page('Browse Creator Resource Categories', 'All Kikonews categories and topic clusters for content creators.');
        $pillars = Category::topLevel()->published()->with('children')->orderBy('sort_order')->get();
        return view('front.categories', compact('pillars'));
    }

    public function show(SeoService $seo, string $parent): View
    {
        $category = Category::where('slug', $parent)->published()->with('children')->firstOrFail();
        $seo->page($category->seo_title ?: $category->name . ' - Free Creator Resources',
            $category->seo_description ?: $category->description, url('/' . $category->slug))
            ->set('breadcrumbs', [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => $category->name, 'url' => url('/' . $category->slug)],
            ]);
        $childIds = $category->children->pluck('id')->push($category->id);
        $resources = Resource::published()->whereIn('category_id', $childIds)->with('category')->latest('published_at')->paginate(12);
        $articles = Article::published()->whereIn('category_id', $childIds)->with('category')->latest('published_at')->take(6)->get();
        $tools = Tool::published()->where('category_id', $category->id)->take(6)->get();
        return view('front.category', compact('category', 'resources', 'articles', 'tools'));
    }

    public function child(SeoService $seo, string $parent, string $child): View
    {
        $p = Category::where('slug', $parent)->published()->firstOrFail();
        $category = Category::where('slug', $child)->where('parent_id', $p->id)->published()->firstOrFail();
        $seo->page($category->seo_title ?: $category->name . ' - ' . $p->name,
            $category->seo_description ?: $category->description, url('/' . $p->slug . '/' . $category->slug))
            ->set('breadcrumbs', [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => $p->name, 'url' => url('/' . $p->slug)],
                ['name' => $category->name, 'url' => url('/' . $p->slug . '/' . $category->slug)],
            ]);
        $resources = Resource::published()->where('category_id', $category->id)->with('category')->latest('published_at')->paginate(12);
        $articles = Article::published()->where('category_id', $category->id)->latest('published_at')->take(6)->get();
        return view('front.category', compact('category', 'resources', 'articles', 'p'));
    }
}
