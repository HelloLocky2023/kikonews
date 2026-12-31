<?php

namespace App\Http\Controllers\Admin\Crud;

use Illuminate\Http\Request;

class KeywordsCrud extends CrudController
{
    protected string $model = \App\Models\KeywordRecord::class;
    protected string $prefix = 'admin.keywords';
    protected string $key = 'keywords';
    protected string $title = 'SEO Keywords';
    protected array $statuses = ['planned', 'in_progress', 'published', 'dropped'];
    protected array $searchable = ['keyword', 'topic_cluster', 'target_url', 'notes'];

    protected array $columns = [
            'id' => 'ID',
            'keyword' => 'Keyword',
            'search_intent' => 'Intent',
            'topic_cluster' => 'Cluster',
            'target_url' => 'Target URL',
            'priority' => 'Priority',
            'status' => 'Status',
        ];

    protected array $rules = [
            'keyword' => 'required|string|max:255',
            'search_intent' => 'nullable|string|max:100',
            'topic_cluster' => 'nullable|string|max:150',
            'target_url' => 'nullable|string|max:255',
            'priority' => 'required|in:low,medium,high',
            'search_volume' => 'nullable|integer',
            'keyword_difficulty' => 'nullable|numeric',
            'status' => 'required|in:planned,in_progress,published,dropped',
            'notes' => 'nullable|string',
        ];

    protected array $fields = [
            [
                'name' => 'keyword',
                'type' => 'text',
                'label' => 'Keyword',
                'required' => true,
            ],
            [
                'name' => 'search_intent',
                'type' => 'text',
                'label' => 'Search Intent',
            ],
            [
                'name' => 'topic_cluster',
                'type' => 'text',
                'label' => 'Topic Cluster',
            ],
            [
                'name' => 'target_url',
                'type' => 'text',
                'label' => 'Target Url',
            ],
            [
                'name' => 'priority',
                'type' => 'select',
                'label' => 'Priority',
                'options' => [
                    'low' => 'Low',
                    'medium' => 'Medium',
                    'high' => 'High',
                ],
            ],
            [
                'name' => 'search_volume',
                'type' => 'number',
                'label' => 'Search volume',
                'help' => 'Leave empty without a verified data source',
            ],
            [
                'name' => 'keyword_difficulty',
                'type' => 'number',
                'label' => 'Keyword difficulty',
            ],
            [
                'name' => 'status',
                'type' => 'select',
                'label' => 'Status',
                'options' => [
                    'planned' => 'Planned',
                    'in_progress' => 'In progress',
                    'published' => 'Published',
                    'dropped' => 'Dropped',
                ],
            ],
            [
                'name' => 'notes',
                'type' => 'textarea',
                'label' => 'Notes',
            ],
        ];

}
