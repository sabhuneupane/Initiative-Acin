<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Generic CRUD for the resources defined in config/admin_resources.php.
 * Each concrete admin controller sets $resource to its config key.
 */
class ResourceController extends Controller
{
    protected ?string $resource = null;

    protected function resourceKey(): string
    {
        if ($this->resource) {
            return $this->resource;
        }

        // admin.services.index -> services
        $parts = explode('.', request()->route()?->getName() ?? '');

        return $this->resource = $parts[1] ?? abort(404, 'Unknown admin resource.');
    }

    protected function config(): array
    {
        return config('admin_resources.'.$this->resourceKey())
            ?? abort(404, 'Unknown admin resource.');
    }

    protected function modelClass(): string
    {
        return $this->config()['model'];
    }

    public function index(Request $request): View
    {
        $config = $this->config();
        $query = $this->modelClass()::query();

        foreach ($config['order'] ?? ['id'] as $column) {
            $query->orderBy($column, $config['order_direction'] ?? 'asc');
        }

        if ($search = $request->string('q')->trim()->toString()) {
            $title = $config['title_field'];
            $query->where($title, 'like', '%'.$search.'%');
        }

        return view('admin.index', [
            'resource' => $this->resourceKey(),
            'config' => $config,
            'items' => $query->paginate(20)->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        abort_if($this->config()['readonly'] ?? false, 403);

        return view('admin.form', [
            'resource' => $this->resourceKey(),
            'config' => $this->config(),
            'item' => new ($this->modelClass()),
            'options' => $this->options(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_if($this->config()['readonly'] ?? false, 403);

        $item = $this->modelClass()::create($this->validated($request));

        return redirect()
            ->route('admin.'.$this->resourceKey().'.index')
            ->with('success', $this->config()['label'].' entry created.');
    }

    public function show(string $id): View
    {
        return view('admin.show', [
            'resource' => $this->resourceKey(),
            'config' => $this->config(),
            'item' => $this->modelClass()::findOrFail($id),
        ]);
    }

    public function edit(string $id): View
    {
        return view('admin.form', [
            'resource' => $this->resourceKey(),
            'config' => $this->config(),
            'item' => $this->modelClass()::findOrFail($id),
            'options' => $this->options(),
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $item = $this->modelClass()::findOrFail($id);
        $item->update($this->validated($request, $item));

        return redirect()
            ->route('admin.'.$this->resourceKey().'.index')
            ->with('success', $this->config()['label'].' entry updated.');
    }

    public function destroy(string $id): RedirectResponse
    {
        $this->modelClass()::findOrFail($id)->delete();

        return redirect()
            ->route('admin.'.$this->resourceKey().'.index')
            ->with('success', $this->config()['label'].' entry deleted.');
    }

    protected function options(): array
    {
        $options = [];

        foreach ($this->config()['fields'] as $field => $definition) {
            if (($definition['type'] ?? null) === 'select' && isset($definition['options'])) {
                [$model, $label] = $definition['options'];
                $options[$field] = $model::orderBy($label)->pluck($label, 'id');
            }
        }

        return $options;
    }

    protected function validated(Request $request, ?Model $item = null): array
    {
        $config = $this->config();
        $rules = [];

        foreach ($config['fields'] as $field => $definition) {
            $required = ($definition['required'] ?? false)
                && ! ($item && in_array($definition['type'], ['file', 'image'], true));

            $rules[$field] = match ($definition['type']) {
                'boolean' => ['boolean'],
                'number' => [$required ? 'required' : 'nullable', 'integer'],
                'date' => [$required ? 'required' : 'nullable', 'date'],
                'image' => [$required ? 'required' : 'nullable', 'image', 'max:5120'],
                'file' => [$required ? 'required' : 'nullable', 'file', 'mimes:pdf', 'max:10240'],
                'select' => isset($definition['choices'])
                    ? [$required ? 'required' : 'nullable', Rule::in(array_keys($definition['choices']))]
                    : [$required ? 'required' : 'nullable', 'integer'],
                default => [$required ? 'required' : 'nullable', 'string', 'max:10000'],
            };
        }

        $data = $request->validate($rules);

        foreach ($config['fields'] as $field => $definition) {
            if ($definition['type'] === 'boolean') {
                $data[$field] = $request->boolean($field);
            }

            if (in_array($definition['type'], ['file', 'image'], true)) {
                if ($request->hasFile($field)) {
                    $data[$field] = $request->file($field)
                        ->store('uploads/'.$this->resourceKey(), 'public');
                } else {
                    unset($data[$field]);
                }
            }
        }

        // Auto-generate a unique slug for models that have one.
        $model = $this->modelClass();
        if (Schema::hasColumn((new $model)->getTable(), 'slug')) {
            $title = $data[$config['title_field']] ?? $item?->{$config['title_field']} ?? 'item';
            $base = Str::slug($title) ?: 'item';
            $slug = $base;
            $counter = 2;

            $slugQuery = function () use ($model, $item, &$slug) {
                return $model::query()
                ->when(
                    in_array(\Illuminate\Database\Eloquent\SoftDeletes::class, class_uses_recursive($model)),
                    fn ($q) => $q->withTrashed()
                )
                ->where('slug', $slug)
                    ->when($item, fn ($q) => $q->whereKeyNot($item->getKey()));
            };

            while ($slugQuery()->exists()) {
                $slug = $base.'-'.$counter++;
            }

            $data['slug'] = $slug;
        }

        return $data;
    }
}
