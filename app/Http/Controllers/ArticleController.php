<?php

namespace App\Http\Controllers;

use App\Models\{Article, Category};
use App\Services\{MarkdownService, SeoService};
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index(SeoService $seo, Request $request): View
    {
        $seo->page('Creator Guides & Tutorials', 'Practical YouTube growth guides, short-form video tutorials, editing walkthroughs and creator workflow articles.');
        $q = Article::published()->with('category');
        if ($request->filled('category')) $q->whereHas('category', fn ($w) => $w->where('slug', $request->string('category')));
        $articles = $q->latest('published_at')->paginate(12)->withQueryString();
        return view('front.articles-index', compact('articles'));
    }

    public function show(SeoService $seo, string $slug): View
    {
        $article = Article::published()->where('slug', $slug)->with(['category','tags'])->firstOrFail();
        $article->increment('views');
        $url = url('/guides/' . $article->slug);
        $seo->page($article->seo_title ?: $article->title, $article->seo_description ?: $article->summary, $url, 'article')
            ->set('published_at', optional($article->published_at)->toIso8601String())
            ->set('updated_at', optional($article->updated_at)->toIso8601String())
            ->set('breadcrumbs', [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => $article->category->name ?? 'Guides', 'url' => url('/' . ($article->category->slug ?? 'guides-inspiration'))],
                ['name' => $article->title, 'url' => $url],
            ]);
        $body = MarkdownService::toHtml($article->content);
        $toc = $article->toc ? json_decode($article->toc, true) : MarkdownService::toc($article->content);
        $related = Article::published()->where('id', '!=', $article->id)
            ->where('category_id', $article->category_id)->latest('published_at')->take(4)->get();
        return view('front.article-show', compact('article', 'body', 'toc', 'related'));
    }
}
