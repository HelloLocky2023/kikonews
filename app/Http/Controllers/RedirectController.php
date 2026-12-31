<?php

namespace App\Http\Controllers;

use App\Models\{AffiliateClickLog, ExternalClickLog, Redirect, Resource, Tool};
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    /** Only URLs explicitly approved in the admin may be used as redirect targets. */
    private function safeTarget(?string $url): ?string
    {
        if (! $url) return null;
        $parts = parse_url($url);
        if (! $parts || ! in_array(strtolower($parts['scheme'] ?? ''), ['http','https'], true) || empty($parts['host'])) return null;
        $host = strtolower($parts['host']);
        if (in_array($host, ['kikonews.com','www.kikonews.com','localhost','127.0.0.1'], true)) return null;
        if (preg_match('/^\d+\.\d+\.\d+\.\d+$/', $host)) return null; // no raw IPs / open redirect
        return $url;
    }

    public function affiliate(Request $request, string $slug)
    {
        $tool = Tool::published()->where('slug', $slug)->first();
        if (! $tool || ! $tool->hasApprovedAffiliate()) abort(404, 'No approved affiliate link for this tool.');
        $target = $this->safeTarget($tool->affiliate_url);
        if (! $target) abort(404, 'Affiliate target not approved.');
        AffiliateClickLog::create([
            'tool_id'=>$tool->id, 'source_page'=>mb_substr((string) $request->headers->get('referer'),0,250),
            'target_url'=>mb_substr($target,0,1000),'affiliate_network'=>$tool->affiliate_network,
            'ip_hash'=>hash('sha256', ($request->ip() ?? '').config('app.key')),'created_at'=>now(),
        ]);
        return redirect()->away($target, 302, ['X-Robots-Tag'=>'noindex, nofollow']);
    }

    public function external(Request $request, int $resource)
    {
        $res = Resource::published()->findOrFail($resource);
        $target = $this->safeTarget($res->external_url);
        if (! $target) abort(404, 'External target not available.');
        ExternalClickLog::create([
            'resource_id'=>$res->id,'source_page'=>mb_substr((string) $request->headers->get('referer'),0,250),
            'target_url'=>mb_substr($target,0,1000),
            'ip_hash'=>hash('sha256', ($request->ip() ?? '').config('app.key')),'created_at'=>now(),
        ]);
        return redirect()->away($target, 302, ['X-Robots-Tag'=>'noindex, nofollow']);
    }

    public function legacy(Request $request, string $any)
    {
        $path = '/' . ltrim($any, '/');
        $r = Redirect::where('old_path', $path)->orWhere('old_path', rtrim($path, '/'))->first();
        if ($r && str_starts_with($r->new_path, '/')) {
            $r->increment('hits');
            return redirect($r->new_path, (int) $r->code);
        }
        abort(404);
    }
}
