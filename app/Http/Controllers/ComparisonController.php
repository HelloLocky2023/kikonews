<?php

namespace App\Http\Controllers;

use App\Models\{Tool, ToolComparison};
use App\Services\{MarkdownService, SeoService};
use Illuminate\Contracts\View\View;

class ComparisonController extends Controller
{
    public function index(SeoService $seo): View
    {
        $seo->page('Creator Tool Comparisons', 'Side-by-side comparisons of AI video generators, editing software and scheduling tools with verified sources.');
        $comparisons = ToolComparison::published()->latest('published_at')->paginate(12);
        return view('front.compare-index', compact('comparisons'));
    }

    public function show(SeoService $seo, string $slug): View
    {
        $comparison = ToolComparison::published()->where('slug', $slug)->firstOrFail();
        $seo->page($comparison->seo_title ?: $comparison->title, $comparison->seo_description ?: $comparison->summary, url('/compare/'.$comparison->slug))
            ->set('breadcrumbs', [
                ['name'=>'Home','url'=>url('/')],
                ['name'=>'Comparisons','url'=>url('/compare')],
                ['name'=>$comparison->title,'url'=>url('/compare/'.$comparison->slug)],
            ]);
        $ids = $comparison->tool_ids ?? [];
        $tools = Tool::published()->whereIn('id', $ids)->get()->sortBy(fn ($t) => array_search($t->id, $ids))->values();
        if ($tools->isEmpty() && ! empty($ids)) $tools = Tool::published()->whereIn('slug', $ids)->get();
        $body = MarkdownService::toHtml($comparison->content);
        return view('front.compare-show', compact('comparison','tools','body'));
    }
}
