<?php

namespace App\Http\Controllers;

use App\Models\{Article, Category, Resource, Tool};
use App\Services\SeoService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    private const HOT = ['youtube thumbnail templates','content calendar','AI video generators','video editing software','free fonts','Instagram templates','screen recording','subtitle templates'];

    public function index(SeoService $seo, Request $request): View
    {
        $q = trim((string) $request->input('q', ''));
        $seo->page($q ? 'Search results for "' . $q . '"' : 'Search Kikonews',
            'Search free templates, AI tools, creator tools, video resources and guides.',
            url('/search'), 'website')->set('robots', 'noindex,follow');

        $type = $request->string('type')->toString();
        $category = $request->string('category')->toString();
        $results = collect();
        if (mb_strlen($q) >= 2 && mb_strlen($q) <= 120) {
            $like = '%' . str_replace(['%','_'], ['\%','\_'], $q) . '%';
            $catFilter = fn ($query) => $query->when($category, fn ($w) => $w->whereHas('category', fn ($c) => $c->where('slug', $category)));
            if ($type === '' || $type === 'articles') {
                Article::published()->where(fn ($w) => $w->where('title','like',$like)->orWhere('summary','like',$like)->orWhere('content','like',$like))
                    ->tap($catFilter)->limit(40)->get()->each(fn ($i) => $results->push(['kind'=>'Article','title'=>$i->title,'url'=>'/guides/'.$i->slug,'desc'=>$i->summary,'badge'=>$i->category->name ?? 'Guide']));
            }
            if ($type === '' || $type === 'templates' || $type === 'resources') {
                Resource::published()->where(fn ($w) => $w->where('name','like',$like)->orWhere('summary','like',$like)->orWhere('content','like',$like))
                    ->tap($catFilter)->limit(60)->get()->each(function ($i) use ($results, $type) {
                        $isTemplate = $i->category && $i->category->slug === 'creator-templates';
                        if ($type === 'templates' && ! $isTemplate) return;
                        $results->push(['kind'=>$isTemplate ? 'Template' : 'Resource','title'=>$i->name,
                            'url'=>($isTemplate ? '/templates/' : '/resources/').$i->slug,'desc'=>$i->summary,'badge'=>$i->typeLabel()]);
                    });
            }
            if ($type === '' || $type === 'tools') {
                Tool::published()->where(fn ($w) => $w->where('name','like',$like)->orWhere('description','like',$like)->orWhere('features','like',$like))
                    ->limit(40)->get()->each(fn ($i) => $results->push(['kind'=> $i->kind === 'ai' ? 'AI Tool' : 'Creator Tool',
                        'title'=>$i->name,'url'=>($i->kind === 'ai' ? '/ai-tools/' : '/tools/').$i->slug,'desc'=>$i->description,'badge'=>$i->toolCategory->name ?? 'Tool']));
            }
        }
        $page = max(1, (int) $request->input('page', 1));
        $perPage = 12;
        $total = $results->count();
        $items = $results->slice(($page - 1) * $perPage, $perPage)->values();
        $paginator = new \Illuminate\Pagination\LengthAwarePaginator($items, $total, $perPage, $page,
            ['path'=>url('/search'),'query'=>$request->only(['q','type','category'])]);
        $categories = Category::published()->orderBy('sort_order')->get();
        return view('front.search', ['results'=>$paginator,'q'=>$q,'type'=>$type,'category'=>$category,
            'categories'=>$categories,'hot'=>self::HOT,'total'=>$total]);
    }
}
