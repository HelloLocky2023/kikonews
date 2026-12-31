<?php

namespace App\Http\Controllers\Admin\Crud;

use App\Http\Controllers\Controller;
use App\Models\{AdminOperationLog, Category, ToolCategory, User};
use Illuminate\Http\Request;
use Illuminate\Support\Str;

abstract class CrudController extends Controller
{
    protected string $model;
    protected string $prefix;          // e.g. admin.categories
    protected string $key;             // e.g. categories
    protected string $title;           // e.g. Categories
    protected array $fields = [];
    protected array $columns = [];
    protected array $rules = [];
    protected array $searchable = ['name','title'];
    protected bool $statusEnabled = true;
    protected array $statuses = ['draft','published','archived'];
    protected string $defaultSort = 'id';
    protected bool $hasSoftDeletes = false;

    protected function query()
    {
        $m = $this->model;
        return $m::query();
    }

    protected function options(array $field): array
    {
        return match ($field['source'] ?? '') {
            'categories' => Category::orderBy('name')->pluck('name','id')->all(),
            'parents' => Category::whereNull('parent_id')->orderBy('name')->pluck('name','id')->all(),
            'tool_categories' => ToolCategory::orderBy('sort_order')->pluck('name','id')->all(),
            'users' => User::pluck('name','id')->all(),
            default => $field['options'] ?? [],
        };
    }

    protected function columnValue($item, string $col)
    {
        if (str_contains($col, '.')) {
            [$rel, $attr] = explode('.', $col, 2);
            return optional($item->$rel)->$attr ?? '—';
        }
        $v = $item->$col;
        if (is_bool($v)) return $v ? 'Yes' : 'No';
        if ($v instanceof \DateTimeInterface) return $v->format('Y-m-d H:i');
        return $v ?? '—';
    }

    public function index(Request $request)
    {
        $q = $this->query();
        if ($request->filled('q') && $this->searchable) {
            $term = '%'.str_replace(['%','_'],['\%','\_'],$request->string('q')).'%';
            $cols = array_intersect($this->searchable, \Illuminate\Support\Facades\Schema::getColumnListing((new $this->model)->getTable()));
            $q->where(function ($w) use ($cols, $term) {
                foreach ($cols as $i => $c) $i === 0 ? $w->where($c,'like',$term) : $w->orWhere($c,'like',$term);
            });
        }
        if ($request->filled('status') && $this->statusEnabled) $q->where('status', $request->string('status'));
        if ($request->filled('category_id')) $q->where('category_id', (int) $request->input('category_id'));
        foreach (['kind','resource_type'] as $f) {
            if ($request->filled($f)) $q->where($f, $request->string($f));
        }
        $items = $q->orderByDesc($this->defaultSort)->paginate(20)->withQueryString();
        return view('admin.crud.index', [
            'items'=>$items,'title'=>$this->title,'key'=>$this->key,'prefix'=>$this->prefix,
            'columns'=>$this->columns,'statuses'=>$this->statuses,'statusEnabled'=>$this->statusEnabled,
            'filters'=>['kind'=>\App\Models\Tool::kindOptions(),'resource_type'=>\App\Models\Resource::typeOptions()],
        ]);
    }

    public function create()
    {
        return view('admin.crud.form', [
            'title'=>$this->title,'key'=>$this->key,'prefix'=>$this->prefix,'fields'=>$this->fields,
            'item'=>null,'options'=>array_map(fn($f)=>$this->options($f), $this->fields),
        ]);
    }

    protected function prepare(Request $request, ?int $id = null): array
    {
        $rules = $this->rules;
        if (isset($rules['slug'])) $rules['slug'] = is_array($rules['slug']) ? $rules['slug'] : explode('|',$rules['slug']);
        $data = $request->validate($rules);
        foreach ($this->fields as $f) {
            $n = $f['name']; $t = $f['type'];
            if ($t === 'checkbox') $data[$n] = $request->boolean($n) ? 1 : 0;
            elseif ($t === 'datetime' || $t === 'date') $data[$n] = $request->filled($n) ? $request->input($n) : null;
            elseif ($t === 'csv') $data[$n] = array_values(array_filter(array_map('trim', explode(',', (string) $request->input($n,'')))));
            elseif ($t === 'lines') $data[$n] = trim((string) $request->input($n,''));
            elseif (($f['nullable'] ?? false) && ($data[$n] ?? '') === '') $data[$n] = null;
        }
        if (array_key_exists('slug', $data) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name'] ?? $data['title'] ?? Str::random(8));
        }
        if (array_key_exists('slug', $data)) {
            $data['slug'] = Str::slug($data['slug']);
            $dup = $this->query()->where('slug', $data['slug']);
            if ($id) $dup->where('id', '!=', $id);
            if ($dup->exists()) throw \Illuminate\Validation\ValidationException::withMessages(['slug' => 'This slug is already in use.']);
        }
        if (isset($data['content']) && \Illuminate\Support\Facades\Schema::hasColumn((new $this->model)->getTable(), 'toc')) {
            $data['toc'] = json_encode(\App\Services\MarkdownService::toc($data['content']));
        }
        return array_merge($data, $this->extraData($request));
    }

    protected function log(string $action, $model, ?string $desc = null): void
    {
        AdminOperationLog::create([
            'user_id'=>auth()->id(),'action'=>$action,'model'=>class_basename($this->model),
            'model_id'=>$model->id ?? null,'description'=>$desc,'ip'=>request()->ip(),'created_at'=>now(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->prepare($request);
        $item = $this->query()->create($data);
        $this->log('created', $item, $item->name ?? $item->title ?? null);
        return redirect()->route($this->prefix.'.index')->with('status', $this->title.' created.');
    }

    public function edit(int $id)
    {
        $item = $this->query()->findOrFail($id);
        return view('admin.crud.form', [
            'title'=>$this->title,'key'=>$this->key,'prefix'=>$this->prefix,'fields'=>$this->fields,
            'item'=>$item,'options'=>array_map(fn($f)=>$this->options($f), $this->fields),
        ]);
    }

    public function update(Request $request, int $id)
    {
        $item = $this->query()->findOrFail($id);
        $data = $this->prepare($request, $id);
        $item->update($data);
        $this->log('updated', $item, $item->name ?? $item->title ?? null);
        return redirect()->route($this->prefix.'.edit', $id)->with('status', $this->title.' updated.');
    }

    public function destroy(int $id)
    {
        $item = $this->query()->findOrFail($id);
        $this->log('deleted', $item, $item->name ?? $item->title ?? null);
        $item->delete();
        return redirect()->route($this->prefix.'.index')->with('status', $this->title.' deleted.');
    }

    public function status(Request $request, int $id)
    {
        if (! $this->statusEnabled) abort(404);
        $d = $request->validate(['status'=>['required','in:'.implode(',',$this->statuses)]]);
        $item = $this->query()->findOrFail($id);
        $item->update(['status'=>$d['status']]);
        if ($d['status'] === 'published' && \Illuminate\Support\Facades\Schema::hasColumn($item->getTable(),'published_at') && ! $item->published_at) {
            $item->update(['published_at'=>now()]);
        }
        $this->log('status:'.$d['status'], $item);
        return back()->with('status','Status updated.');
    }

    public function preview(int $id)
    {
        $item = $this->query()->findOrFail($id);
        $url = $this->frontUrl($item);
        if ($url && ($item->status ?? '') === 'published') return redirect($url);
        return view('admin.crud.preview', ['item'=>$item,'title'=>$this->title,'prefix'=>$this->prefix,'fields'=>$this->fields]);
    }

    protected function extraData(Request $request): array { return []; }

    protected function frontUrl($item): ?string { return null; }
}
