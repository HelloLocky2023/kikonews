<?php

namespace App\Http\Controllers\Admin\Crud;

use Illuminate\Http\Request;

class RedirectsCrud extends CrudController
{
    protected string $model = \App\Models\Redirect::class;
    protected string $prefix = 'admin.redirects';
    protected string $key = 'redirects';
    protected string $title = '301 Redirects';
    protected bool $statusEnabled = false;
    protected array $statuses = [];
    protected array $searchable = ['old_path', 'new_path'];

    protected array $columns = [
            'id' => 'ID',
            'old_path' => 'Old path',
            'new_path' => 'New path',
            'code' => 'Code',
            'hits' => 'Hits',
        ];

    protected array $rules = [
            'old_path' => 'required|string|max:255',
            'new_path' => 'required|string|max:255',
            'code' => 'required|in:301,302',
        ];

    protected array $fields = [
            [
                'name' => 'old_path',
                'type' => 'text',
                'label' => 'Old path',
                'help' => 'e.g. /old-page',
            ],
            [
                'name' => 'new_path',
                'type' => 'text',
                'label' => 'New path',
                'help' => 'Internal path starting with /',
            ],
            [
                'name' => 'code',
                'type' => 'select',
                'label' => 'Code',
                'options' => [
                    '301' => '301 Permanent',
                    '302' => '302 Temporary',
                ],
            ],
        ];

}
