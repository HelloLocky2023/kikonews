<?php

namespace App\Http\Controllers\Admin\Crud;

use Illuminate\Http\Request;

class TagsCrud extends CrudController
{
    protected string $model = \App\Models\Tag::class;
    protected string $prefix = 'admin.tags';
    protected string $key = 'tags';
    protected string $title = 'Tags';
    protected bool $statusEnabled = false;
    protected array $statuses = [];
    protected array $searchable = ['name', 'slug'];

    protected array $columns = [
            'id' => 'ID',
            'name' => 'Name',
            'slug' => 'Slug',
            'description' => 'Description',
            'updated_at' => 'Updated',
        ];

    protected array $rules = [
            'name' => 'required|string|max:100',
            'slug' => 'nullable|string|max:100',
            'description' => 'nullable|string|max:1000',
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
        ];

}
