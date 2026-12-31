<?php

namespace App\Http\Controllers\Admin\Crud;

use Illuminate\Http\Request;

class ComparisonsCrud extends CrudController
{
    protected string $model = \App\Models\ToolComparison::class;
    protected string $prefix = 'admin.comparisons';
    protected string $key = 'comparisons';
    protected string $title = 'Tool Comparisons';
    protected array $statuses = ['published', 'draft'];
    protected string $defaultSort = 'published_at';
    protected array $searchable = ['title', 'slug', 'summary', 'content'];

    protected array $columns = [
            'id' => 'ID',
            'title' => 'Title',
            'slug' => 'Slug',
            'status' => 'Status',
            'last_verified_date' => 'Verified',
            'published_at' => 'Published',
        ];

    protected array $rules = [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'summary' => 'nullable|string|max:1000',
            'content' => 'nullable|string',
            'sources' => 'nullable|string',
            'last_verified_date' => 'nullable|date',
            'status' => 'required|in:published,draft',
            'published_at' => 'nullable|date',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:1000',
        ];

    protected array $fields = [
            [
                'name' => 'title',
                'type' => 'text',
                'label' => 'Title',
                'required' => true,
            ],
            [
                'name' => 'slug',
                'type' => 'text',
                'label' => 'Slug',
            ],
            [
                'name' => 'summary',
                'type' => 'textarea',
                'label' => 'Summary',
            ],
            [
                'name' => 'content',
                'type' => 'markdown',
                'label' => 'Comparison body (Markdown)',
            ],
            [
                'name' => 'tool_slugs',
                'type' => 'text',
                'label' => 'Tool slugs (comma-separated)',
                'help' => 'Used as tool_ids in the comparison',
            ],
            [
                'name' => 'dimension_lines',
                'type' => 'text',
                'label' => 'Dimensions (comma-separated)',
            ],
            [
                'name' => 'sources',
                'type' => 'textarea',
                'label' => 'Source links (one per line)',
            ],
            [
                'name' => 'last_verified_date',
                'type' => 'date',
                'label' => 'Last Verified Date',
            ],
            [
                'name' => 'status',
                'type' => 'select',
                'label' => 'Status',
                'options' => [
                    'published' => 'Published',
                    'draft' => 'Draft',
                ],
            ],
            [
                'name' => 'published_at',
                'type' => 'datetime',
                'label' => 'Published At',
            ],
            [
                'name' => 'seo_title',
                'type' => 'text',
                'label' => 'Seo Title',
            ],
            [
                'name' => 'seo_description',
                'type' => 'textarea',
                'label' => 'Seo Description',
            ],
        ];

    protected function frontUrl($item): ?string
    {
        return url('/compare/'.$item->slug);
    }

    protected function extraData(Request $request): array
    {
        $slugs = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('tool_slugs', '')))));
        $dims = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('dimension_lines', '')))));
        return ['tool_ids' => $slugs, 'dimensions' => $dims,
                'results' => ['sources' => array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $request->input('sources', '')))))]];
    }

    public function create()
    {
        $v = parent::create();
        return $v;
    }

}
