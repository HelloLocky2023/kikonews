<?php

namespace App\Http\Controllers\Admin\Crud;

use Illuminate\Http\Request;

class VersionsCrud extends CrudController
{
    protected string $model = \App\Models\VersionUpdate::class;
    protected string $prefix = 'admin.versions';
    protected string $key = 'versions';
    protected string $title = 'Version Updates';
    protected array $statuses = ['published', 'draft'];
    protected string $defaultSort = 'released_at';
    protected array $searchable = ['version', 'title', 'description'];

    protected array $columns = [
            'id' => 'ID',
            'version' => 'Version',
            'title' => 'Title',
            'released_at' => 'Released',
            'status' => 'Status',
        ];

    protected array $rules = [
            'version' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'released_at' => 'nullable|date',
            'status' => 'required|in:published,draft',
        ];

    protected array $fields = [
            [
                'name' => 'version',
                'type' => 'text',
                'label' => 'Version',
                'required' => true,
            ],
            [
                'name' => 'title',
                'type' => 'text',
                'label' => 'Title',
                'required' => true,
            ],
            [
                'name' => 'description',
                'type' => 'textarea',
                'label' => 'Description',
            ],
            [
                'name' => 'released_at',
                'type' => 'date',
                'label' => 'Released At',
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
        ];

}
