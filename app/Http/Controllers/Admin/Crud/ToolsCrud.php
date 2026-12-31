<?php

namespace App\Http\Controllers\Admin\Crud;

use Illuminate\Http\Request;

class ToolsCrud extends CrudController
{
    protected string $model = \App\Models\Tool::class;
    protected string $prefix = 'admin.tools';
    protected string $key = 'tools';
    protected string $title = 'AI / Creator Tools';
    protected array $statuses = ['published', 'draft', 'archived'];
    protected array $searchable = ['name', 'slug', 'description', 'features'];

    protected array $columns = [
            'id' => 'ID',
            'name' => 'Name',
            'kind' => 'Kind',
            'toolCategory.name' => 'Tool category',
            'affiliate_status' => 'Affiliate',
            'status' => 'Status',
            'last_verified_date' => 'Verified',
        ];

    protected array $rules = [
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'kind' => 'required|in:ai,creator',
            'tool_category_id' => 'nullable|integer',
            'category_id' => 'nullable|integer',
            'logo' => 'nullable|string|max:255',
            'official_url' => 'nullable|url|max:1000',
            'affiliate_url' => 'nullable|url|max:1000',
            'affiliate_network' => 'nullable|string|max:100',
            'affiliate_status' => 'required|in:none,approved',
            'affiliate_disclosure' => 'nullable|string',
            'description' => 'nullable|string',
            'features' => 'nullable|string',
            'free_plan' => 'nullable|string',
            'paid_plan' => 'nullable|string',
            'pricing' => 'nullable|string',
            'pros' => 'nullable|string',
            'cons' => 'nullable|string',
            'best_for' => 'nullable|string',
            'alternatives' => 'nullable|string',
            'supported_platforms' => 'nullable|string|max:255',
            'last_verified_date' => 'nullable|date',
            'status' => 'required|in:published,draft,archived',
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
                'name' => 'kind',
                'type' => 'select',
                'label' => 'Kind',
                'options' => [
                    'ai' => 'AI Creation Tool',
                    'creator' => 'Creator Tool',
                ],
            ],
            [
                'name' => 'tool_category_id',
                'type' => 'select',
                'label' => 'Tool category',
                'source' => 'tool_categories',
                'nullable' => true,
            ],
            [
                'name' => 'category_id',
                'type' => 'select',
                'label' => 'Site category',
                'source' => 'categories',
                'nullable' => true,
            ],
            [
                'name' => 'logo',
                'type' => 'text',
                'label' => 'Logo',
            ],
            [
                'name' => 'official_url',
                'type' => 'url',
                'label' => 'Official URL',
            ],
            [
                'name' => 'affiliate_url',
                'type' => 'url',
                'label' => 'Affiliate URL',
                'help' => 'Only fill after approval',
            ],
            [
                'name' => 'affiliate_network',
                'type' => 'text',
                'label' => 'Affiliate Network',
            ],
            [
                'name' => 'affiliate_status',
                'type' => 'select',
                'label' => 'Affiliate Status',
                'options' => [
                    'none' => 'None / not approved',
                    'approved' => 'Approved',
                ],
            ],
            [
                'name' => 'affiliate_disclosure',
                'type' => 'textarea',
                'label' => 'Affiliate Disclosure',
            ],
            [
                'name' => 'description',
                'type' => 'textarea',
                'label' => 'Description',
            ],
            [
                'name' => 'features',
                'type' => 'lines',
                'label' => 'Features (one per line)',
            ],
            [
                'name' => 'free_plan',
                'type' => 'lines',
                'label' => 'Free Plan',
            ],
            [
                'name' => 'paid_plan',
                'type' => 'lines',
                'label' => 'Paid Plan',
            ],
            [
                'name' => 'pricing',
                'type' => 'lines',
                'label' => 'Pricing notes',
            ],
            [
                'name' => 'pros',
                'type' => 'lines',
                'label' => 'Pros (one per line)',
            ],
            [
                'name' => 'cons',
                'type' => 'lines',
                'label' => 'Cons (one per line)',
            ],
            [
                'name' => 'best_for',
                'type' => 'lines',
                'label' => 'Best For',
            ],
            [
                'name' => 'alternatives',
                'type' => 'lines',
                'label' => 'Alternatives',
            ],
            [
                'name' => 'supported_platforms',
                'type' => 'text',
                'label' => 'Supported Platforms',
            ],
            [
                'name' => 'last_verified_date',
                'type' => 'date',
                'label' => 'Last Verified Date',
            ],
            [
                'name' => 'is_featured',
                'type' => 'checkbox',
                'label' => 'Is Featured',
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
        return url(($item->kind === 'ai' ? '/ai-tools/' : '/tools/').$item->slug);
    }

}
