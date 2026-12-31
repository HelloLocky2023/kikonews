<?php

namespace App\Http\Controllers\Admin\Crud;

use Illuminate\Http\Request;

class ArticlesCrud extends CrudController
{
    protected string $model = \App\Models\Article::class;
    protected string $prefix = 'admin.articles';
    protected string $key = 'articles';
    protected string $title = 'Articles';
    protected string $defaultSort = 'published_at';
    protected array $searchable = ['title', 'slug', 'summary', 'content'];

    protected array $columns = [
            'id' => 'ID',
            'title' => 'Title',
            'category.name' => 'Category',
            'status' => 'Status',
            'views' => 'Views',
            'published_at' => 'Published',
            'updated_at' => 'Updated',
        ];

    protected array $rules = [
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255',
            'category_id' => 'nullable|integer',
            'author_id' => 'nullable|integer',
            'summary' => 'nullable|string|max:1000',
            'content' => 'required|string',
            'cover' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published,archived',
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
                'name' => 'category_id',
                'type' => 'select',
                'label' => 'Category',
                'source' => 'categories',
                'nullable' => true,
            ],
            [
                'name' => 'author_id',
                'type' => 'select',
                'label' => 'Author',
                'source' => 'users',
                'nullable' => true,
            ],
            [
                'name' => 'summary',
                'type' => 'textarea',
                'label' => 'Summary',
            ],
            [
                'name' => 'content',
                'type' => 'markdown',
                'label' => 'Article body (Markdown)',
                'help' => 'H2/H3 headings generate the table of contents automatically.',
            ],
            [
                'name' => 'tags',
                'type' => 'text',
                'label' => 'Tags',
                'help' => 'Comma-separated tag names',
            ],
            [
                'name' => 'cover',
                'type' => 'text',
                'label' => 'Cover',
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
                    'draft' => 'Draft',
                    'published' => 'Published',
                    'archived' => 'Archived',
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
        return url('/guides/'.$item->slug);
    }

    protected function extraData(Request $request): array { return []; }

    private function syncTags(\App\Models\Article $article, Request $request): void
    {
        $names = array_filter(array_map('trim', explode(',', (string) $request->input('tags', ''))));
        $ids = [];
        foreach ($names as $name) {
            $slug = \Illuminate\Support\Str::slug($name);
            $tag = \App\Models\Tag::firstOrCreate(['slug' => $slug], ['name' => $name]);
            $ids[] = $tag->id;
        }
        $article->tags()->sync($ids);
    }

    public function store(Request $request)
    {
        $data = \Illuminate\Support\Arr::except($this->prepare($request), ['tags']);
        $item = $this->query()->create($data);
        $this->syncTags($item, $request);
        $this->log('created', $item, $item->title);
        return redirect()->route($this->prefix.'.index')->with('status', $this->title.' created.');
    }

    public function update(Request $request, int $id)
    {
        $item = $this->query()->findOrFail($id);
        $data = \Illuminate\Support\Arr::except($this->prepare($request, $id), ['tags']);
        $item->update($data);
        $this->syncTags($item, $request);
        $this->log('updated', $item, $item->title);
        return redirect()->route($this->prefix.'.edit', $id)->with('status', $this->title.' updated.');
    }

}
