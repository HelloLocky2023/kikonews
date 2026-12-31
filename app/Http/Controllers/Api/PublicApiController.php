<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\{Article, Category, Resource, Tool, ToolComparison};
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Read-only RESTful API over published content only. */
class PublicApiController extends Controller
{
    private function json($data): JsonResponse { return response()->json(['data'=>$data], 200, ['Cache-Control'=>'public, max-age=300']); }

    public function categories(): JsonResponse
    {
        return $this->json(Category::published()->with('children')->orderBy('sort_order')
            ->get(['id','parent_id','name','slug','description','sort_order']));
    }

    public function resources(Request $r): JsonResponse
    {
        $q = Resource::published()->with('category');
        if ($r->filled('category')) $q->whereHas('category', fn ($w) => $w->where('slug', $r->string('category')));
        if ($r->filled('type')) $q->where('resource_type', $r->string('type'));
        return $this->json($q->latest('published_at')->paginate(min(50, (int) $r->input('per_page', 20))));
    }

    public function resource(string $slug): JsonResponse
    {
        $x = Resource::published()->where('slug',$slug)->with(['category','files','images'])->firstOrFail();
        return $this->json($x);
    }

    public function articles(Request $r): JsonResponse
    {
        $q = Article::published()->with('category');
        if ($r->filled('category')) $q->whereHas('category', fn ($w) => $w->where('slug', $r->string('category')));
        return $this->json($q->latest('published_at')->paginate(min(50, (int) $r->input('per_page', 20)))
            ->through(fn ($a) => ['id'=>$a->id,'title'=>$a->title,'slug'=>$a->slug,'summary'=>$a->summary,
                'category'=>$a->category->name ?? null,'published_at'=>$a->published_at,'url'=>url('/guides/'.$a->slug)]));
    }

    public function article(string $slug): JsonResponse
    {
        return $this->json(Article::published()->where('slug',$slug)->with(['category','tags'])->firstOrFail());
    }

    public function tools(Request $r): JsonResponse
    {
        $q = Tool::published();
        if ($r->filled('kind')) $q->where('kind', $r->string('kind'));
        return $this->json($q->with('toolCategory')->orderBy('name')->paginate(min(50, (int) $r->input('per_page', 20))));
    }

    public function tool(string $slug): JsonResponse
    {
        return $this->json(Tool::published()->where('slug',$slug)->with('toolCategory')->firstOrFail());
    }

    public function comparisons(): JsonResponse
    {
        return $this->json(ToolComparison::published()->latest('published_at')->get());
    }

    public function search(Request $r): JsonResponse
    {
        $q = trim((string) $r->input('q',''));
        if (mb_strlen($q) < 2) return $this->json([]);
        $like = '%'.str_replace(['%','_'],['\%','\_'],$q).'%';
        $out = collect();
        Article::published()->where('title','like',$like)->limit(10)->get()->each(fn($i)=>$out->push(['type'=>'article','title'=>$i->title,'url'=>'/guides/'.$i->slug]));
        Resource::published()->where('name','like',$like)->limit(10)->get()->each(fn($i)=>$out->push(['type'=>'resource','title'=>$i->name,'url'=>'/resources/'.$i->slug]));
        Tool::published()->where('name','like',$like)->limit(10)->get()->each(fn($i)=>$out->push(['type'=>'tool','title'=>$i->name,'url'=>'/tools/'.$i->slug]));
        return $this->json($out->values());
    }
}
