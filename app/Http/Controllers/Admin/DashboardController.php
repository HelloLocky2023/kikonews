<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AdminOperationLog, AffiliateClickLog, Article, Category, ContactMessage, ExternalClickLog,
    Newsletter, Resource, ResourceDownloadLog, Tool, ToolCategory, ToolComparison, VersionUpdate};
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'Resources' => Resource::count(),
            'Articles' => Article::count(),
            'Categories' => Category::count(),
            'Tools' => Tool::count(),
            'Tool categories' => ToolCategory::count(),
            'Downloads' => ResourceDownloadLog::count(),
            'External clicks' => ExternalClickLog::count(),
            'Affiliate clicks' => AffiliateClickLog::count(),
            'Newsletter subscribers' => Newsletter::where('status','subscribed')->count(),
            'Contact messages' => ContactMessage::count(),
            'Unread messages' => ContactMessage::where('status','UNREAD')->count(),
            'Comparisons' => ToolComparison::count(),
        ];
        $recentArticles = Article::latest('updated_at')->take(8)->get();
        $recentResources = Resource::latest('updated_at')->take(8)->get();
        $recentMessages = ContactMessage::latest()->take(5)->get();
        $versions = VersionUpdate::latest('released_at')->take(5)->get();
        $topResources = Resource::orderByDesc('download_count')->take(5)->get();
        return view('admin.dashboard', compact('stats','recentArticles','recentResources','recentMessages','versions','topResources'));
    }

    public function logs(): View
    {
        $logs = AdminOperationLog::with('user')->latest('created_at')->paginate(50);
        return view('admin.logs', compact('logs'));
    }
}
