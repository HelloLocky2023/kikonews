<?php

namespace App\Http\Controllers;

use App\Models\{Article, Category, Resource, Tool, ToolComparison, WebsiteSetting};
use Illuminate\Http\Response;

class FeedController extends Controller
{
    public function sitemap(): Response
    {
        $urls = [['loc'=>url('/'),'freq'=>'daily','pri'=>'1.0'],['loc'=>url('/categories'),'freq'=>'weekly','pri'=>'0.6'],
            ['loc'=>url('/resources'),'freq'=>'daily','pri'=>'0.9'],['loc'=>url('/templates'),'freq'=>'daily','pri'=>'0.9'],
            ['loc'=>url('/guides'),'freq'=>'daily','pri'=>'0.9'],['loc'=>url('/ai-tools'),'freq'=>'weekly','pri'=>'0.8'],
            ['loc'=>url('/tools'),'freq'=>'weekly','pri'=>'0.8'],['loc'=>url('/compare'),'freq'=>'weekly','pri'=>'0.6']];
        foreach (Category::published()->get() as $c) {
            $urls[] = ['loc'=>url('/'.($c->parent_id ? Category::find($c->parent_id)->slug.'/' : '').$c->slug),'freq'=>'weekly','pri'=>'0.7'];
        }
        foreach (Resource::published()->get() as $r) {
            $isTpl = $r->category && $r->category->slug === 'creator-templates';
            $urls[] = ['loc'=>url(($isTpl ? '/templates/' : '/resources/').$r->slug),'freq'=>'monthly','pri'=>'0.7'];
        }
        foreach (Article::published()->get() as $a) $urls[] = ['loc'=>url('/guides/'.$a->slug),'freq'=>'monthly','pri'=>'0.8','lastmod'=>optional($a->updated_at)->toAtomString()];
        foreach (Tool::published()->get() as $t) $urls[] = ['loc'=>url(($t->kind === 'ai' ? '/ai-tools/' : '/tools/').$t->slug),'freq'=>'monthly','pri'=>'0.7'];
        foreach (ToolComparison::published()->get() as $c) $urls[] = ['loc'=>url('/compare/'.$c->slug),'freq'=>'monthly','pri'=>'0.6'];

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= '  <url><loc>'.e($u['loc']).'</loc>';
            if (! empty($u['lastmod'])) $xml .= '<lastmod>'.$u['lastmod'].'</lastmod>';
            $xml .= '<changefreq>'.$u['freq'].'</changefreq><priority>'.$u['pri'].'</priority></url>' . "\n";
        }
        return response($xml . '</urlset>', 200, ['Content-Type'=>'application/xml; charset=utf-8']);
    }

    public function robots(): Response
    {
        $s = WebsiteSetting::pluck('value','key')->all();
        $txt = "User-agent: *\nAllow: /\nDisallow: /admin\nDisallow: /go/\nDisallow: /out/\nDisallow: /download/\nDisallow: /search\nDisallow: *?page=\n";
        if (! empty($s['google_site_verification'])) $txt .= "# Verification configured in site settings\n";
        $txt .= "\nSitemap: " . url('/sitemap.xml') . "\n";
        return response($txt, 200, ['Content-Type'=>'text/plain; charset=utf-8']);
    }

    public function rss(): Response
    {
        $articles = Article::published()->with('category')->latest('published_at')->take(30)->get();
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<rss version="2.0"><channel>';
        $xml .= '<title>Kikonews - Creator Guides</title><link>'.url('/').'</link>';
        $xml .= '<description>Free Resources for Better Content Creation.</description><language>en</language>';
        foreach ($articles as $a) {
            $xml .= '<item><title>'.e($a->title).'</title><link>'.url('/guides/'.$a->slug).'</link>';
            $xml .= '<guid isPermaLink="true">'.url('/guides/'.$a->slug).'</guid>';
            $xml .= '<pubDate>'.optional($a->published_at)->toRssString().'</pubDate>';
            $xml .= '<description>'.e($a->summary).'</description></item>';
        }
        return response($xml . '</channel></rss>', 200, ['Content-Type'=>'application/rss+xml; charset=utf-8']);
    }
}
