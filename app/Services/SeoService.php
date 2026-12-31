<?php

namespace App\Services;

use Illuminate\Support\Facades\Request;

class SeoService
{
    private array $data = [];

    public function set(string $key, $value): self { $this->data[$key] = $value; return $this; }
    public function get(string $key, $default = null) { return $this->data[$key] ?? $default; }
    public function all(): array { return $this->data; }

    public function page(string $title, ?string $description = null, ?string $canonical = null, string $type = 'website'): self
    {
        $settings = \App\Models\WebsiteSetting::pluck('value', 'key')->all();
        $site = $settings['brand_name'] ?? 'Kikonews';
        $this->data = array_merge($this->data, [
            'title' => $title,
            'full_title' => str_contains($title, $site) ? $title : $title . ' | ' . $site,
            'description' => $description ?: ($settings['website_description'] ?? 'Free templates, video assets, AI creation tools and practical resources for content creators.'),
            'canonical' => $canonical ?: url(Request::path() === '/' ? '/' : '/' . ltrim(Request::path(), '/')),
            'type' => $type,
            'site_name' => $site,
            'og_image' => url('/images/og-default.svg'),
            'settings' => $settings,
        ]);
        return $this;
    }

    public function meta(): string
    {
        $d = $this->data;
        $t = e($d['full_title'] ?? 'Kikonews');
        $de = e($d['description'] ?? '');
        $c = e($d['canonical'] ?? url('/'));
        $site = e($d['site_name'] ?? 'Kikonews');
        $img = e($d['og_image'] ?? url('/images/og-default.svg'));
        $type = e($d['type'] ?? 'website');
        $html = "<title>{$t}</title>\n<meta name=\"description\" content=\"{$de}\">\n<link rel=\"canonical\" href=\"{$c}\">\n";
        $html .= "<meta property=\"og:type\" content=\"{$type}\">\n<meta property=\"og:site_name\" content=\"{$site}\">\n";
        $html .= "<meta property=\"og:title\" content=\"{$t}\">\n<meta property=\"og:description\" content=\"{$de}\">\n";
        $html .= "<meta property=\"og:url\" content=\"{$c}\">\n<meta property=\"og:image\" content=\"{$img}\">\n";
        $html .= "<meta name=\"twitter:card\" content=\"summary_large_image\">\n<meta name=\"twitter:title\" content=\"{$t}\">\n";
        $html .= "<meta name=\"twitter:description\" content=\"{$de}\">\n<meta name=\"twitter:image\" content=\"{$img}\">\n";
        if (! empty($d['settings']['google_site_verification'] ?? null)) {
            $html .= '<meta name="google-site-verification" content="' . e($d['settings']['google_site_verification']) . '">' . "\n";
        }
        if (! empty($d['robots'] ?? null)) $html .= '<meta name="robots" content="' . e($d['robots']) . '">' . "\n";
        return $html;
    }

    public function schema(): string
    {
        $d = $this->data;
        $site = $d['site_name'] ?? 'Kikonews';
        $url = url('/');
        $blocks = [];
        $blocks[] = ['@context'=>'https://schema.org','@type'=>'Organization','name'=>$site,'url'=>$url,
            'logo'=>url('/images/logo.svg'),'description'=>$d['settings']['website_description'] ?? 'Free Resources for Better Content Creation.'];
        $blocks[] = ['@context'=>'https://schema.org','@type'=>'WebSite','name'=>$site,'url'=>$url,
            'potentialAction'=>['@type'=>'SearchAction','target'=>url('/search').'?q={search_term_string}','query-input'=>'required name=search_term_string']];
        if (! empty($d['breadcrumbs'])) {
            $items = [];
            foreach ($d['breadcrumbs'] as $i => $b) {
                $items[] = ['@type'=>'ListItem','position'=>$i+1,'name'=>$b['name'],'item'=>$b['url'] ?? null];
            }
            $blocks[] = ['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>$items];
        }
        if (($d['type'] ?? '') === 'article') {
            $blocks[] = ['@context'=>'https://schema.org','@type'=>'Article','headline'=>$d['title'],
                'description'=>$d['description'],'mainEntityOfPage'=>$d['canonical'],
                'datePublished'=>$d['published_at'] ?? null,'dateModified'=>$d['updated_at'] ?? null,
                'author'=>['@type'=>'Organization','name'=>$site],'publisher'=>['@type'=>'Organization','name'=>$site,'logo'=>['@type'=>'ImageObject','url'=>url('/images/logo.svg')]],
                'image'=>$d['og_image'] ?? url('/images/og-default.svg')];
        }
        if (! empty($d['software'])) {
            $s = $d['software'];
            $blocks[] = ['@context'=>'https://schema.org','@type'=>'SoftwareApplication','name'=>$s['name'],
                'applicationCategory'=>'MultimediaApplication','operatingSystem'=>$s['platforms'] ?? 'Web',
                'url'=>$s['url'] ?? null,'description'=>$d['description']];
        }
        if (! empty($d['creative_work'])) {
            $blocks[] = ['@context'=>'https://schema.org','@type'=>'CreativeWork','name'=>$d['title'],
                'description'=>$d['description'],'url'=>$d['canonical']];
        }
        $out = '';
        foreach ($blocks as $b) {
            $b = array_filter($b, fn ($v) => $v !== null);
            $out .= '<script type="application/ld+json">' . json_encode($b, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
        }
        return $out;
    }
}
