<?php

namespace Database\Seeders;

use App\Models\{Article, Category, KeywordRecord, Redirect, Resource, ResourceFile, ResourceImage,
    Tag, Tool, ToolCategory, ToolComparison, User, VersionUpdate, WebsiteSetting};
use App\Services\MarkdownService;
use Illuminate\Database\Seeder;

/**
 * Idempotent content seeder. Safe to run repeatedly:
 * every record is matched by its natural key and updated in place.
 *
 * Sources:
 *  - database/content/seed-data.json  (structured metadata)
 *  - database/content/articles/*.md   (English long-form guides)
 *  - resources/downloads/**           (original downloadable files)
 */
class KikonewsSeeder extends Seeder
{
    private array $categoryIds = [];
    private array $tagIds = [];
    private array $toolCategoryIds = [];
    private array $toolIds = [];
    private ?int $authorId = null;

    public function run(): void
    {
        $path = database_path('content/seed-data.json');
        if (! is_file($path)) {
            $this->command?->error('seed-data.json not found; nothing seeded.');
            return;
        }
        $data = json_decode((string) file_get_contents($path), true, 512, JSON_THROW_ON_ERROR);
        $this->authorId = User::where('is_admin', true)->value('id');

        $this->seedCategories($data['categories']);
        $this->seedTags($data['tags']);
        $this->seedToolCategories($data['tool_categories']);
        $this->seedArticles($data['articles']);
        $this->seedResources($data['resources']);
        $this->seedTools($data['tools']);
        $this->seedComparisons($data['comparisons']);
        $this->seedKeywords($data['keywords']);
        $this->seedSettings($data['settings']);
        $this->seedVersions($data['versions']);
        $this->seedRedirects($data['redirects']);

        $this->command?->info(sprintf(
            'Kikonews seeded: %d categories, %d articles, %d resources, %d tools, %d comparisons, %d keywords.',
            count($data['categories']), count($data['articles']), count($data['resources']),
            count($data['tools']), count($data['comparisons']), count($data['keywords'])
        ));
    }

    private function seedCategories(array $rows): void
    {
        // Parents first so children can resolve parent_id.
        foreach ([$rows, $rows] as $pass) {
            foreach ($pass as $row) {
                if (! empty($row['parent']) && empty($this->categoryIds[$row['parent']])) continue;
                $cat = Category::withTrashed()->firstOrNew(['slug' => $row['slug']]);
                $cat->fill([
                    'parent_id'      => $row['parent'] ? ($this->categoryIds[$row['parent']] ?? null) : null,
                    'name'           => $row['name'],
                    'description'    => $row['description'],
                    'cover'          => $row['cover'],
                    'seo_title'      => $row['seo_title'],
                    'seo_description'=> $row['seo_description'],
                    'sort_order'     => $row['sort_order'],
                    'status'         => $row['status'],
                ]);
                $cat->deleted_at = null;
                $cat->save();
                $this->categoryIds[$row['slug']] = $cat->id;
            }
        }
    }

    private function seedTags(array $rows): void
    {
        foreach ($rows as [$name, $slug]) {
            $tag = Tag::firstOrNew(['slug' => $slug]);
            $tag->fill(['name' => $name, 'description' => 'Kikonews topic: '.$name]);
            $tag->save();
            $this->tagIds[$slug] = $tag->id;
        }
    }

    private function seedToolCategories(array $rows): void
    {
        foreach ($rows as $i => [$name, $slug]) {
            $tc = ToolCategory::firstOrNew(['slug' => $slug]);
            $tc->fill(['name' => $name, 'description' => 'Creator tools: '.$name, 'sort_order' => ($i + 1) * 10]);
            $tc->save();
            $this->toolCategoryIds[$slug] = $tc->id;
        }
    }

    private function seedArticles(array $rows): void
    {
        foreach ($rows as $row) {
            $file = database_path('content/articles/'.$row['slug'].'.md');
            if (! is_file($file)) {
                $this->command?->warn('Missing article markdown: '.$row['slug']);
                continue;
            }
            $content = (string) file_get_contents($file);
            $article = Article::withTrashed()->firstOrNew(['slug' => $row['slug']]);
            $article->fill([
                'category_id'     => $this->categoryIds[$row['category']] ?? null,
                'author_id'       => $this->authorId,
                'title'           => $row['title'],
                'summary'         => $row['summary'],
                'content'         => $content,
                'toc'             => json_encode(MarkdownService::toc($content), JSON_UNESCAPED_UNICODE),
                'status'          => 'published',
                'is_featured'     => (bool) $row['is_featured'],
                'published_at'    => $row['published_at'],
                'seo_title'       => $row['seo_title'],
                'seo_description' => $row['seo_description'],
            ]);
            $article->deleted_at = null;
            $article->save();
            $tagIds = array_values(array_filter(array_map(
                fn ($t) => $this->tagIds[$t] ?? null,
                array_map(fn ($t) => $this->tagSlug($t), $row['tags'])
            )));
            $article->tags()->sync($tagIds);
        }
    }

    private function tagSlug(string $name): string
    {
        return \Illuminate\Support\Str::slug($name);
    }

    private function seedResources(array $rows): void
    {
        foreach ($rows as $row) {
            $resource = Resource::withTrashed()->firstOrNew(['slug' => $row['slug']]);
            $resource->fill([
                'category_id'           => $this->categoryIds[$row['category']] ?? null,
                'name'                  => $row['name'],
                'summary'               => $row['summary'],
                'content'               => $row['content'],
                'resource_type'         => $row['resource_type'],
                'cover'                 => $row['cover'],
                'file_format'           => $row['file_format'],
                'supported_platform'    => $row['supported_platform'],
                'compatible_software'   => $row['compatible_software'],
                'license_type'          => $row['license_type'],
                'commercial_use'        => (bool) $row['commercial_use'],
                'modification_allowed'  => (bool) $row['modification_allowed'],
                'redistribution_allowed'=> (bool) $row['redistribution_allowed'],
                'resource_source'       => $row['resource_source'],
                'download_url'          => $row['download_url'],
                'external_url'          => $row['external_url'],
                'official_source'       => $row['official_source'],
                'usage_instructions'    => $row['usage_instructions'],
                'is_free'               => (bool) $row['is_free'],
                'is_featured'           => (bool) $row['is_featured'],
                'is_popular'            => (bool) $row['is_popular'],
                'status'                => $row['status'],
                'published_at'          => $row['published_at'],
                'last_verified_date'    => $row['last_verified_date'],
                'seo_title'             => $row['seo_title'],
                'seo_description'       => $row['seo_description'],
            ]);
            $resource->deleted_at = null;
            $resource->save();

            foreach ($row['files'] as $f) {
                ResourceFile::updateOrCreate(
                    ['resource_id' => $resource->id, 'file_path' => $f['file_path']],
                    ['file_name' => $f['file_name'], 'file_size' => $f['file_size'],
                     'mime_type' => $f['mime_type'], 'format' => $f['format'], 'is_primary' => true]
                );
            }
            foreach ($row['images'] as $img) {
                ResourceImage::updateOrCreate(
                    ['resource_id' => $resource->id, 'image_path' => $img['image_path']],
                    ['alt' => $img['alt'], 'sort_order' => $img['sort_order']]
                );
            }
        }
    }

    private function seedTools(array $rows): void
    {
        foreach ($rows as $row) {
            $tool = Tool::withTrashed()->firstOrNew(['slug' => $row['slug']]);
            // Never seed an affiliate link. Affiliate relationships are activated only
            // by an administrator with an approved program.
            $tool->fill([
                'tool_category_id'   => $this->toolCategoryIds[$row['tool_category']] ?? null,
                'category_id'        => $this->categoryIds[$row['category']] ?? null,
                'name'               => $row['name'],
                'kind'               => $row['kind'],
                'official_url'       => $row['official_url'],
                'affiliate_url'      => $row['affiliate_url'],
                'affiliate_network'  => $row['affiliate_network'],
                'affiliate_status'   => $row['affiliate_status'],
                'affiliate_disclosure'=> $row['affiliate_disclosure'],
                'description'        => $row['description'],
                'features'           => $row['features'],
                'free_plan'          => $row['free_plan'],
                'pricing'            => $row['pricing'],
                'pros'               => $row['pros'],
                'cons'               => $row['cons'],
                'best_for'           => $row['best_for'],
                'alternatives'       => $row['alternatives'],
                'supported_platforms'=> $row['supported_platforms'],
                'last_verified_date' => $row['last_verified_date'],
                'is_featured'        => (bool) $row['is_featured'],
                'status'             => $row['status'],
                'seo_title'          => $row['seo_title'],
                'seo_description'    => $row['seo_description'],
            ]);
            $tool->deleted_at = null;
            $tool->save();
            $this->toolIds[$row['slug']] = $tool->id;
        }
    }

    private function seedComparisons(array $rows): void
    {
        foreach ($rows as $row) {
            $ids = array_values(array_filter(array_map(fn ($s) => $this->toolIds[$s] ?? null, $row['tool_slugs'])));
            $cmp = ToolComparison::withTrashed()->firstOrNew(['slug' => $row['slug']]);
            $cmp->fill([
                'title' => $row['title'], 'summary' => $row['summary'], 'content' => $row['content'],
                'tool_ids' => $ids, 'dimensions' => $row['dimensions'], 'results' => $row['results'],
                'sources' => $row['sources'], 'last_verified_date' => $row['last_verified_date'],
                'status' => $row['status'], 'published_at' => $row['published_at'],
                'seo_title' => $row['seo_title'], 'seo_description' => $row['seo_description'],
            ]);
            $cmp->deleted_at = null;
            $cmp->save();
        }
    }

    private function seedKeywords(array $rows): void
    {
        foreach ($rows as $row) {
            KeywordRecord::updateOrCreate(['keyword' => $row['keyword']], [
                'search_intent' => $row['search_intent'], 'topic_cluster' => $row['topic_cluster'],
                'target_url' => $row['target_url'], 'priority' => $row['priority'],
                'status' => $row['status'], 'notes' => $row['notes'],
                // search_volume / keyword_difficulty intentionally left null:
                // no invented third-party metrics.
            ]);
        }
    }

    private function seedSettings(array $settings): void
    {
        foreach ($settings as $key => $value) {
            WebsiteSetting::updateOrCreate(['key' => $key], [
                'value' => $value,
                'group' => str_starts_with($key, 'seo_') || str_starts_with($key, 'google_') ? 'seo'
                    : (str_starts_with($key, 'social_') ? 'social'
                    : (in_array($key, ['logo','favicon','brand_name','website_name','slogan','website_title','website_description']) ? 'branding' : 'general')),
            ]);
        }
    }

    private function seedVersions(array $rows): void
    {
        foreach ($rows as $row) {
            VersionUpdate::updateOrCreate(['version' => $row['version']], [
                'title' => $row['title'], 'description' => $row['description'],
                'released_at' => $row['released_at'], 'status' => $row['status'],
            ]);
        }
    }

    private function seedRedirects(array $rows): void
    {
        foreach ($rows as $row) {
            Redirect::updateOrCreate(['old_path' => $row['old_path']],
                ['new_path' => $row['new_path'], 'code' => $row['code']]);
        }
    }
}
