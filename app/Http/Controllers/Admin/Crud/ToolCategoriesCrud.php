<?php

namespace App\Http\Controllers\Admin\Crud;

use Illuminate\Http\Request;

class ToolCategoriesCrud extends CrudController
{
    protected string $model = \App\Models\ToolCategory::class;
    protected string $prefix = 'admin.tool-categories';
    protected string $key = 'tool-categories';
    protected string $title = 'Tool Categories';
    protected bool $statusEnabled = false;
    protected array $statuses = [];
    protected string $defaultSort = 'sort_order';
    protected array $searchable = ['name', 'slug', 'description'];

    protected array $columns = [
            'id' => 'ID',
            'name' => 'Name',
            'slug' => 'Slug',
            'sort_order' => 'Order',
            'updated_at' => 'Updated',
        ];

    protected array $rules = [
            'name' => 'required|string|max:150',
            'slug' => 'nullable|string|max:150',
            'description' => 'nullable|string|max:1000',
            'sort_order' => 'nullable|integer',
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
                'name' => 'description',
                'type' => 'textarea',
                'label' => 'Description',
            ],
            [
                'name' => 'sort_order',
                'type' => 'number',
                'label' => 'Sort Order',
            ],
        ];

}
