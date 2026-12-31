<?php

namespace App\Http\Controllers\Admin\Crud;

use Illuminate\Http\Request;

class ResourcesCrud extends CrudController
{
    protected string $model = \App\Models\Resource::class;
    protected string $prefix = 'admin.resources';
    protected string $key = 'resources';
    protected string $title = 'Resources';
    protected array $statuses = ['published', 'draft', 'archived'];
    protected string $defaultSort = 'published_at';
    protected array $searchable = ['name', 'slug', 'summary', 'content'];

    protected array $columns = [
            'id' => 'ID',
            'name' => 'Name',
            'category.name' => 'Category',
            'resource_type' => 'Type',
            'file_format' => 'Format',
            'status' => 'Status',
            'download_count' => 'Downloads',
            'published_at' => 'Published',
        ];

    protected array $rules = [
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'category_id' => 'nullable|integer',
            'summary' => 'nullable|string|max:1000',
            'content' => 'nullable|string',
            'resource_type' => 'required|string',
            'cover' => 'nullable|string|max:255',
            'file_format' => 'nullable|string|max:64',
            'supported_platform' => 'nullable|string|max:255',
            'compatible_software' => 'nullable|string|max:255',
            'license_type' => 'nullable|string|max:255',
            'resource_source' => 'nullable|string|max:255',
            'download_url' => 'nullable|string|max:255',
            'external_url' => 'nullable|url|max:1000',
            'official_source' => 'nullable|string|max:255',
            'usage_instructions' => 'nullable|string',
            'status' => 'required|in:published,draft,archived',
            'published_at' => 'nullable|date',
            'last_verified_date' => 'nullable|date',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:1000',
        ];

    protected array $fields = [
            [
                'name' => 'name',
                'type' => 'text',
                'label' => 'Name',
                'required' => true,
            ],
            [
                'name' => 'slug',
                'type' => 'text',
                'label' => 'Slug',
            ],
            [
                'name' => 'category_id',
                'type' => 'select',
                'label' => 'Category',
                'source' => 'categories',
                'nullable' => true,
            ],
            [
                'name' => 'resource_type',
                'type' => 'select',
                'label' => 'Resource type',
                'options' => [
                    'original_download' => 'Original Download',
                    'external_free_resource' => 'External Free Resource',
                    'affiliate_resource' => 'Affiliate Resource',
                    'paid_resource' => 'Paid Resource',
                ],
            ],
            [
                'name' => 'summary',
                'type' => 'textarea',
                'label' => 'Summary',
            ],
            [
                'name' => 'content',
                'type' => 'markdown',
                'label' => 'Description (Markdown)',
            ],
            [
                'name' => 'cover',
                'type' => 'text',
                'label' => 'Cover image path',
                'help' => 'e.g. /previews/youtube-thumbnail.svg',
            ],
            [
                'name' => 'file_format',
                'type' => 'text',
                'label' => 'File Format',
            ],
            [
                'name' => 'supported_platform',
                'type' => 'text',
                'label' => 'Supported Platform',
            ],
            [
                'name' => 'compatible_software',
                'type' => 'text',
                'label' => 'Compatible Software',
            ],
            [
                'name' => 'license_type',
                'type' => 'text',
                'label' => 'License Type',
            ],
            [
                'name' => 'resource_source',
                'type' => 'text',
                'label' => 'Resource Source',
            ],
            [
                'name' => 'download_url',
                'type' => 'text',
                'label' => 'Download Url',
            ],
            [
                'name' => 'external_url',
                'type' => 'url',
                'label' => 'External URL',
            ],
            [
                'name' => 'official_source',
                'type' => 'text',
                'label' => 'Official Source',
            ],
            [
                'name' => 'usage_instructions',
                'type' => 'textarea',
                'label' => 'Usage Instructions',
            ],
            [
                'name' => 'commercial_use',
                'type' => 'checkbox',
                'label' => 'Commercial Use',
            ],
            [
                'name' => 'modification_allowed',
                'type' => 'checkbox',
                'label' => 'Modification Allowed',
            ],
            [
                'name' => 'redistribution_allowed',
                'type' => 'checkbox',
                'label' => 'Redistribution Allowed',
            ],
            [
                'name' => 'is_free',
                'type' => 'checkbox',
                'label' => 'Is Free',
            ],
            [
                'name' => 'is_featured',
                'type' => 'checkbox',
                'label' => 'Is Featured',
            ],
            [
                'name' => 'is_popular',
                'type' => 'checkbox',
                'label' => 'Is Popular',
            ],
            [
                'name' => 'status',
                'type' => 'select',
                'label' => 'Status',
                'options' => [
                    'published' => 'Published',
                    'draft' => 'Draft',
                    'archived' => 'Archived',
                ],
            ],
            [
                'name' => 'published_at',
                'type' => 'datetime',
                'label' => 'Published At',
            ],
            [
                'name' => 'last_verified_date',
                'type' => 'date',
                'label' => 'Last Verified Date',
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
        return url(($item->category && $item->category->slug === 'creator-templates' ? '/templates/' : '/resources/').$item->slug);
    }

}
