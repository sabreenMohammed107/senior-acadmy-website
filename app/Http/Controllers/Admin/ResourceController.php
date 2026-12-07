<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Field;
use App\Admin\Registry;
use App\Admin\Resource;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * List, create, edit and delete records of any resource in config/admin.php.
 */
class ResourceController extends Controller
{
    public function index(Request $request, string $resource): View|RedirectResponse
    {
        $r = Registry::find($resource);

        // A course's stages (and other parts kept out of the sidebar) are listed on the course's page.
        $parent = Registry::parentSlug($r);
        if (! $r::$inNav && $parent && filled($id = $request->query($r::$parent)) && blank($request->query('q'))) {
            return redirect()->route('admin.resources.edit', [$parent, $id, 'tab' => $r::$slug]);
        }

        $records = $r::query($request)->paginate($r::$perPage)->withQueryString();

        return view('admin.resources.index', ['r' => $r, 'records' => $records]);
    }

    public function create(Request $request, string $resource): View
    {
        $r = Registry::find($resource);
        abort_unless($r::$creatable, 403);

        $defaults = $r::defaults($request);

        return view('admin.resources.form', [
            'r' => $r, 'record' => null, 'defaults' => $defaults, 'tab' => null,
            'back' => $this->back($request, $r, (new $r::$model)->forceFill($defaults)),
        ]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $r = Registry::find($resource);
        abort_unless($r::$creatable, 403);

        $record = new $r::$model;
        $this->save($request, $r, $record);

        return $this->afterSave($request, $r, $record, 'اتضاف بنجاح.');
    }

    public function edit(Request $request, string $resource, int $id): View
    {
        $r = Registry::find($resource);
        $record = $r::$model::findOrFail($id);

        // ?tab=course-stages shows the course's stages instead of its own fields.
        $tab = collect($r::related($record))->firstWhere('resource', $request->query('tab'));
        if ($tab) {
            $child = Registry::find($tab['resource']);
            $tab += ['r' => $child, 'records' => $child::childQuery($tab['key'], $record->getKey())->limit(500)->get()];
        }

        return view('admin.resources.form', [
            'r' => $r, 'record' => $record, 'defaults' => [], 'tab' => $tab,
            'back' => $this->back($request, $r, $record),
        ]);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $r = Registry::find($resource);
        $record = $r::$model::findOrFail($id);
        $this->save($request, $r, $record);

        return $this->afterSave($request, $r, $record, 'اتحفظت التعديلات.');
    }

    public function destroy(Request $request, string $resource, int $id): RedirectResponse
    {
        $r = Registry::find($resource);
        abort_unless($r::$deletable, 403);
        $record = $r::$model::findOrFail($id);

        if ($record->is($request->user())) {
            return back()->with('error', 'مينفعش تمسح حسابك وانت داخل بيه.');
        }

        foreach ($r::fields() as $field) {
            if (in_array($field->type, ['image', 'file'])) {
                Field::deleteUpload($record->{$field->name});
            }
        }
        $record->delete();

        return redirect($this->back($request, $r, $record)['url'])->with('status', 'اتمسح.');
    }

    /** @param class-string<resource> $r */
    protected function save(Request $request, string $r, Model $record): void
    {
        $fields = $r::fields();
        $rules = [];
        foreach ($fields as $field) {
            $rules += $field->validationRules($record->exists ? $record : null);
        }
        $request->validate($rules, [], collect($fields)->mapWithKeys(fn ($f) => [$f->inputName() => $f->label])->all());

        $attributes = [];
        foreach ($fields as $field) {
            $value = $field->valueFromRequest($request, $record->exists ? $record : null);
            if ($value !== Field::KEEP) {
                $attributes[$field->name] = $value;
            }
        }

        DB::transaction(function () use ($r, $record, $attributes) {
            $record->forceFill($r::beforeSave($attributes, $record->exists ? $record : null))->save();
        });
    }

    /** @param class-string<resource> $r */
    protected function afterSave(Request $request, string $r, Model $record, string $message): RedirectResponse
    {
        if ($request->input('_after') === 'edit') {
            return redirect()->route('admin.resources.edit', array_filter([
                'resource' => $r::$slug, 'id' => $record->getKey(), 'return' => $this->returnUrl($request),
            ]))->with('status', $message);
        }

        return redirect($this->back($request, $r, $record)['url'])->with('status', $message);
    }

    /**
     * Where "back", "save" and "delete" lead: the page the form was opened from (?return=), else the
     * parent's tab for a course's parts, else the list.
     *
     * @return array{url: string, label: string}
     */
    protected function back(Request $request, string $r, Model $record): array
    {
        $parentSlug = Registry::parentSlug($r);
        $parentId = $r::$parent ? $record->{$r::$parent} : null;
        $parent = $parentSlug && $parentId ? Registry::find($parentSlug)::$model::find($parentId) : null;
        $parentLabel = $parent ? Registry::find($parentSlug)::title($parent) : null;

        if ($url = $this->returnUrl($request)) {
            return ['url' => $url, 'label' => $parentLabel && str_contains($url, '/'.$parentSlug.'/') ? $parentLabel : $r::$label];
        }
        if ($parent && ! $r::$inNav) {
            return ['url' => route('admin.resources.edit', [$parentSlug, $parentId, 'tab' => $r::$slug]), 'label' => $parentLabel];
        }

        return ['url' => route('admin.resources.index', $this->scope($r, $record)), 'label' => $r::$label];
    }

    /** The admin page to go back to, from ?return= or the form's _return; only paths inside the admin are followed. */
    protected function returnUrl(Request $request): ?string
    {
        $url = (string) ($request->input('_return') ?? $request->query('return') ?? '');

        return preg_match('#^/admin/[A-Za-z0-9/_?=&%.-]*$#', $url) && ! str_contains($url, '//') ? $url : null;
    }

    /** Route parameters that bring the user back to the list scoped to the record's parent. */
    protected function scope(string $r, Model $record): array
    {
        $params = ['resource' => $r::$slug];
        if ($r::$parent && $record->{$r::$parent}) {
            $params[$r::$parent] = $record->{$r::$parent};
        }

        return $params;
    }
}
