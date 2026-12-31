<?php

namespace App\Http\Controllers;

use App\Models\{Category, Resource, ResourceDownloadLog, ResourceFile};
use App\Services\SeoService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ResourceController extends Controller
{
    public function index(SeoService $seo, Request $request): View
    {
        $seo->page('Free Creator Resources & Templates', 'Browse free downloadable creator templates, video assets, checklists and creative resources.');
        $q = Resource::published()->with('category');
        if ($request->filled('category')) {
            $q->whereHas('category', fn ($w) => $w->where('slug', $request->string('category')));
        }
        if ($request->filled('type')) $q->where('resource_type', $request->string('type'));
        if ($request->filled('format')) $q->where('file_format', $request->string('format'));
        $resources = $q->latest('published_at')->paginate(16)->withQueryString();
        $categories = Category::published()->orderBy('sort_order')->get();
        return view('front.resources-index', compact('resources', 'categories'));
    }

    public function templates(SeoService $seo, Request $request): View
    {
        $seo->page('Free Creator Templates', 'Free YouTube, Instagram, TikTok, media kit and content calendar templates with previews and downloads.');
        $resources = Resource::published()->whereHas('category', fn ($q) => $q->where('slug', 'creator-templates'))
            ->with('category')->latest('published_at')->paginate(16)->withQueryString();
        return view('front.resources-index', ['resources' => $resources, 'categories' => Category::published()->orderBy('sort_order')->get(), 'heading' => 'Free Creator Templates']);
    }

    public function show(SeoService $seo, string $slug): View
    {
        $resource = Resource::published()->where('slug', $slug)->with(['category','files','images'])->firstOrFail();
        return $this->detailView($seo, $resource, 'front.resource-show');
    }

    public function templateShow(SeoService $seo, string $slug): View
    {
        $resource = Resource::published()->where('slug', $slug)->with(['category','files','images'])->firstOrFail();
        return $this->detailView($seo, $resource, 'front.resource-show');
    }

    private function detailView(SeoService $seo, Resource $resource, string $view): View
    {
        $url = $resource->category && $resource->category->slug === 'creator-templates'
            ? url('/templates/' . $resource->slug) : url('/resources/' . $resource->slug);
        $seo->page($resource->seo_title ?: $resource->name, $resource->seo_description ?: $resource->summary, $url)
            ->set('creative_work', true)
            ->set('og_image', $resource->cover ? url($resource->cover) : url('/images/og-default.svg'))
            ->set('breadcrumbs', [
                ['name' => 'Home', 'url' => url('/')],
                ['name' => $resource->category->name ?? 'Resources', 'url' => url('/' . ($resource->category->slug ?? 'resources'))],
                ['name' => $resource->name, 'url' => $url],
            ]);
        $related = Resource::published()->where('id', '!=', $resource->id)
            ->where('category_id', $resource->category_id)->take(4)->get();
        return view($view, compact('resource', 'related'));
    }

    /** Secure file delivery: only published resources, no path traversal, no script execution. */
    public function download(Request $request, int $resource, ?int $file = null)
    {
        $res = Resource::published()->with('files')->findOrFail($resource);
        if (! $res->isOriginal()) abort(404);
        $rf = $file ? $res->files->firstWhere('id', $file) : $res->files->firstWhere('is_primary', true) ?? $res->files->first();
        if (! $rf instanceof ResourceFile) abort(404);
        $dir = realpath(base_path('resources/downloads'));
        $path = realpath($dir . DIRECTORY_SEPARATOR . $rf->file_path);
        if (! $path || ! $dir || ! str_starts_with($path, $dir . DIRECTORY_SEPARATOR) || ! is_file($path)) abort(404);

        ResourceDownloadLog::create([
            'resource_id' => $res->id, 'resource_file_id' => $rf->id,
            'ip_hash' => hash('sha256', ($request->ip() ?? '') . config('app.key')),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 250),
            'referer' => mb_substr((string) $request->headers->get('referer'), 0, 250),
            'created_at' => now(),
        ]);
        $res->increment('download_count');
        return response()->download($path, $rf->file_name, [
            'Content-Type' => $rf->mime_type ?: 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
