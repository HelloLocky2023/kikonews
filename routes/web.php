<?php

use App\Http\Controllers\{
    HomeController, CategoryController, ResourceController, ArticleController, ToolController,
    ComparisonController, SearchController, PageController, ContactController, NewsletterController,
    FeedController, RedirectController
};
use App\Http\Controllers\Admin\{
    AuthController as AdminAuth, DashboardController, Crud\CategoriesCrud, Crud\ResourcesCrud,
    Crud\ArticlesCrud, Crud\ToolsCrud, Crud\ComparisonsCrud, Crud\KeywordsCrud, Crud\VersionsCrud,
    Crud\TagsCrud, Crud\ToolCategoriesCrud, Crud\RedirectsCrud,
    NewsletterController as AdminNewsletter, ContactController as AdminContact,
    SettingController, UploadController, AiController
};
use Illuminate\Support\Facades\Route;

/* ---------------- Public site ---------------- */
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

Route::get('/resources', [ResourceController::class, 'index'])->name('resources.index');
Route::get('/resources/{slug}', [ResourceController::class, 'show'])->name('resources.show')->where('slug', '[a-z0-9-]+');
Route::get('/templates', [ResourceController::class, 'templates'])->name('templates.index');
Route::get('/templates/{slug}', [ResourceController::class, 'templateShow'])->name('templates.show')->where('slug', '[a-z0-9-]+');
Route::get('/download/{resource}/{file?}', [ResourceController::class, 'download'])->name('resources.download')->where(['resource'=>'[0-9]+','file'=>'[0-9]+']);

Route::get('/guides', [ArticleController::class, 'index'])->name('guides.index');
Route::get('/guides/{slug}', [ArticleController::class, 'show'])->name('guides.show')->where('slug', '[a-z0-9-]+');

Route::get('/ai-tools', [ToolController::class, 'aiIndex'])->name('ai-tools.index');
Route::get('/ai-tools/{slug}', [ToolController::class, 'aiShow'])->name('ai-tools.show')->where('slug', '[a-z0-9-]+');
Route::get('/tools', [ToolController::class, 'creatorIndex'])->name('tools.index');
Route::get('/tools/category/{slug}', [ToolController::class, 'toolCategory'])->name('tools.category')->where('slug', '[a-z0-9-]+');
Route::get('/tools/{slug}', [ToolController::class, 'creatorShow'])->name('tools.show')->where('slug', '[a-z0-9-]+');

Route::get('/compare', [ComparisonController::class, 'index'])->name('compare.index');
Route::get('/compare/{slug}', [ComparisonController::class, 'show'])->name('compare.show')->where('slug', '[a-z0-9-]+');

Route::get('/go/{slug}', [RedirectController::class, 'affiliate'])->name('go.affiliate')->where('slug', '[a-z0-9-]+');
Route::get('/out/{resource}', [RedirectController::class, 'external'])->name('go.external')->where('resource', '[0-9]+');

Route::get('/sitemap.xml', [FeedController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [FeedController::class, 'robots'])->name('robots');
Route::get('/rss.xml', [FeedController::class, 'rss'])->name('rss');

Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::get('/privacy', [PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');
Route::get('/affiliate-disclosure', [PageController::class, 'affiliate'])->name('affiliate-disclosure');
Route::get('/copyright-policy', [PageController::class, 'copyright'])->name('copyright');
Route::get('/versions', [PageController::class, 'versions'])->name('versions');

Route::get('/contact', [ContactController::class, 'create'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store')->middleware('throttle:5,1');
Route::post('/newsletter', [NewsletterController::class, 'subscribe'])->name('newsletter.subscribe')->middleware('throttle:8,1');
Route::get('/newsletter/unsubscribe/{email}', [NewsletterController::class, 'unsubscribe'])->name('newsletter.unsubscribe');

/* ---------------- Admin ---------------- */
Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuth::class, 'showLogin'])->name('admin.login');
    Route::post('/login', [AdminAuth::class, 'login'])->name('admin.login.post')->middleware('throttle:6,1');
    Route::post('/logout', [AdminAuth::class, 'logout'])->name('admin.logout');

    Route::middleware('admin')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
        Route::get('/password', [AdminAuth::class, 'passwordForm'])->name('admin.password');
        Route::post('/password', [AdminAuth::class, 'passwordUpdate'])->name('admin.password.update');
        Route::get('/settings', [SettingController::class, 'index'])->name('admin.settings');
        Route::post('/settings', [SettingController::class, 'update'])->name('admin.settings.update');
        Route::get('/messages', [AdminContact::class, 'index'])->name('admin.messages');
        Route::get('/messages/{id}', [AdminContact::class, 'show'])->name('admin.messages.show');
        Route::post('/messages/{id}/status', [AdminContact::class, 'status'])->name('admin.messages.status');
        Route::delete('/messages/{id}', [AdminContact::class, 'destroy'])->name('admin.messages.destroy');
        Route::get('/newsletters', [AdminNewsletter::class, 'index'])->name('admin.newsletters');
        Route::post('/newsletters/{id}/status', [AdminNewsletter::class, 'status'])->name('admin.newsletters.status');
        Route::delete('/newsletters/{id}', [AdminNewsletter::class, 'destroy'])->name('admin.newsletters.destroy');
        Route::get('/newsletters/export', [AdminNewsletter::class, 'export'])->name('admin.newsletters.export');
        Route::post('/upload', [UploadController::class, 'store'])->name('admin.upload');
        Route::post('/ai/check', [AiController::class, 'check'])->name('admin.ai.check');
        Route::get('/logs', [DashboardController::class, 'logs'])->name('admin.logs');

        $cruds = [
            'categories' => CategoriesCrud::class, 'resources' => ResourcesCrud::class,
            'articles' => ArticlesCrud::class, 'tools' => ToolsCrud::class,
            'comparisons' => ComparisonsCrud::class, 'keywords' => KeywordsCrud::class,
            'versions' => VersionsCrud::class, 'tags' => TagsCrud::class,
            'tool-categories' => ToolCategoriesCrud::class, 'redirects' => RedirectsCrud::class,
        ];
        foreach ($cruds as $prefix => $controller) {
            Route::get("/$prefix", [$controller, 'index'])->name("admin.$prefix.index");
            Route::get("/$prefix/create", [$controller, 'create'])->name("admin.$prefix.create");
            Route::post("/$prefix", [$controller, 'store'])->name("admin.$prefix.store");
            Route::get("/$prefix/{id}/edit", [$controller, 'edit'])->name("admin.$prefix.edit");
            Route::put("/$prefix/{id}", [$controller, 'update'])->name("admin.$prefix.update");
            Route::delete("/$prefix/{id}", [$controller, 'destroy'])->name("admin.$prefix.destroy");
            Route::post("/$prefix/{id}/status", [$controller, 'status'])->name("admin.$prefix.status");
            Route::get("/$prefix/{id}/preview", [$controller, 'preview'])->name("admin.$prefix.preview");
        }
    });
});

/* ---------------- Semantic category routes (7 pillars + children) ---------------- */
Route::get('/{parent}', [CategoryController::class, 'show'])
    ->name('category.show')
    ->where('parent', 'creator-templates|video-creation|ai-creation-tools|social-media-resources|creative-assets|creator-tools|guides-inspiration');
Route::get('/{parent}/{child}', [CategoryController::class, 'child'])
    ->name('category.child')
    ->where('parent', 'creator-templates|video-creation|ai-creation-tools|social-media-resources|creative-assets|creator-tools|guides-inspiration')
    ->where('child', '[a-z0-9-]+');

/* 301 redirects maintained in the admin, then a real 404 */
Route::get('/{any}', [RedirectController::class, 'legacy'])->where('any', '.*')->name('legacy');
