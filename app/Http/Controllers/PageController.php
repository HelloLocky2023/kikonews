<?php

namespace App\Http\Controllers;

use App\Models\{VersionUpdate, WebsiteSetting};
use App\Services\SeoService;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    private function render(SeoService $seo, string $title, string $desc, string $view, array $extra = []): View
    {
        $seo->page($title, $desc, url(request()->path() === '/' ? '/' : '/' . request()->path()));
        return view($view, array_merge(['settings' => WebsiteSetting::pluck('value','key')->all()], $extra));
    }

    public function about(SeoService $seo): View
    { return $this->render($seo, 'About Kikonews', 'What Kikonews is, who it is for, and what you will find in the resource library.', 'pages.about'); }

    public function privacy(SeoService $seo): View
    { return $this->render($seo, 'Privacy Policy', 'How Kikonews handles contact form data, newsletter subscriptions and anonymous usage logs.', 'pages.privacy'); }

    public function terms(SeoService $seo): View
    { return $this->render($seo, 'Terms of Service', 'The terms for using Kikonews resources, external links and tool information.', 'pages.terms'); }

    public function affiliate(SeoService $seo): View
    { return $this->render($seo, 'Affiliate Disclosure', 'How affiliate links, official links and sponsored relationships are handled on Kikonews.', 'pages.affiliate'); }

    public function copyright(SeoService $seo): View
    { return $this->render($seo, 'Copyright Policy', 'Licensing of original Kikonews resources, third-party resources and copyright concerns.', 'pages.copyright'); }

    public function versions(SeoService $seo): View
    {
        $versions = VersionUpdate::where('status','published')->latest('released_at')->take(5)->get();
        return $this->render($seo, 'Site Version History', 'Recent Kikonews releases and content updates.', 'pages.versions', compact('versions'));
    }
}
