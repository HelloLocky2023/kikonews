<?php

namespace App\Http\Controllers\Admin\Crud;

use Illuminate\Http\Request;

class CategoriesCrud extends CrudController
{
    protected string $model = \App\Models\Category::class;
    protected string $prefix = 'admin.categories';
    protected string $key = 'categories';
    protected string $title = 'Categories';
    protected array $statuses = ['published', 'draft'];
    protected string $defaultSort = 'sort_order';
    protected array $searchable = ['name', 'slug', 'description'];

    protected array $columns = [
            'id' => 'ID',
            'name' => 'Name',
            'slug' => 'Slug',
            'parent.name' => 'Parent',
            'sort_order' => 'Order',
            'status' => 'Status',
            'updated_at' => 'Updated',
        ];

    protected array $rules = [
            'name' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200',
            'description' => 'nullable|string|max:5000',
            'cover' => 'nullable|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'seo_description' => 'nullable|string|max:1000',
            'sort_order' => 'nullable|integer',
            'status' => 'required|in:published,draft',
            'parent_id' => 'nullable|integer',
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
                'help' => 'Lowercase letters, numbers and hyphens',
            ],
            [
                'name' => 'parent_id',
                'type' => 'select',
                'label' => 'Parent category',
                'source' => 'parents',
                'nullable' => true,
            ],
            [
                'name' => 'description',
                'type' => 'textarea',
                'label' => 'Description',
            ],
            [
                'name' => 'cover',
                'type' => 'text',
                'label' => 'Cover image path',
                'help' => 'e.g. /images/category.svg',
            ],
            [
                'name' => 'sort_order',
                'type' => 'number',
                'label' => 'Sort Order',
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
        return url('/'.($item->parent_id ? (\App\Models\Category::find($item->parent_id)->slug ?? '') . '/' : '').$item->slug);
    }

}
