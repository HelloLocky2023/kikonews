<?php

namespace App\Http\Controllers;

use App\Models\{Tool, ToolCategory, ToolComparison};
use App\Services\SeoService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ToolController extends Controller
{
    public function aiIndex(SeoService $seo, Request $request): View
    {
        $seo->page('AI Creation Tools for Content Creators', 'Verified AI video, image, voice, caption and script tools with features, free plans and official links.');
        $q = Tool::published()->ai();
        if ($request->filled('category')) $q->whereHas('toolCategory', fn ($w) => $w->where('slug', $request->string('category')));
        $tools = $q->with('toolCategory')->orderByDesc('is_featured')->orderBy('name')->paginate(16)->withQueryString();
        $categories = ToolCategory::orderBy('sort_order')->get();
        $comparisons = ToolComparison::published()->take(4)->get();
        return view('front.tools-index', ['tools'=>$tools,'categories'=>$categories,'comparisons'=>$comparisons,'kind'=>'ai','heading'=>'AI Creation Tools']);
    }

    public function creatorIndex(SeoService $seo, Request $request): View
    {
        $seo->page('Creator Tools & Software', 'Video editing, design, scheduling, analytics, screen recording and workflow tools reviewed for creators.');
        $q = Tool::published()->creator();
        if ($request->filled('category')) $q->whereHas('toolCategory', fn ($w) => $w->where('slug', $request->string('category')));
        $tools = $q->with('toolCategory')->orderByDesc('is_featured')->orderBy('name')->paginate(16)->withQueryString();
        $categories = ToolCategory::orderBy('sort_order')->get();
        $comparisons = ToolComparison::published()->take(4)->get();
        return view('front.tools-index', ['tools'=>$tools,'categories'=>$categories,'comparisons'=>$comparisons,'kind'=>'creator','heading'=>'Creator Tools & Software']);
    }

    public function toolCategory(SeoService $seo, string $slug): View
    {
        $cat = ToolCategory::where('slug', $slug)->firstOrFail();
        $seo->page($cat->name . ' - Creator Tools', $cat->description, url('/tools/category/' . $cat->slug));
        $tools = Tool::published()->creator()->where('tool_category_id', $cat->id)->orderBy('name')->paginate(16);
        return view('front.tools-index', ['tools'=>$tools,'categories'=>ToolCategory::orderBy('sort_order')->get(),'comparisons'=>collect(),'kind'=>'creator','heading'=>$cat->name]);
    }

    public function aiShow(SeoService $seo, string $slug): View
    {
        $tool = Tool::published()->ai()->where('slug', $slug)->with('toolCategory')->firstOrFail();
        return $this->detail($seo, $tool, 'ai');
    }

    public function creatorShow(SeoService $seo, string $slug): View
    {
        $tool = Tool::published()->creator()->where('slug', $slug)->with('toolCategory')->firstOrFail();
        return $this->detail($seo, $tool, 'creator');
    }

    private function detail(SeoService $seo, Tool $tool, string $kind): View
    {
        $url = url(($kind === 'ai' ? '/ai-tools/' : '/tools/') . $tool->slug);
        $seo->page($tool->seo_title ?: $tool->name . ' Review & Alternatives',
            $tool->seo_description ?: $tool->description, $url)
            ->set('software', ['name'=>$tool->name, 'url'=>$tool->official_url, 'platforms'=>$tool->supported_platforms])
            ->set('breadcrumbs', [
                ['name'=>'Home','url'=>url('/')],
                ['name'=>$kind === 'ai' ? 'AI Creation Tools' : 'Creator Tools','url'=>url($kind === 'ai' ? '/ai-tools' : '/tools')],
                ['name'=>$tool->name,'url'=>$url],
            ]);
        $alternatives = Tool::published()->where('id','!=',$tool->id)->where('kind',$kind)->take(4)->get();
        return view('front.tool-show', compact('tool','alternatives','kind'));
    }
}
