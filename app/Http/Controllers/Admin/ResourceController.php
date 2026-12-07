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
    public function index(Request $request, string $resource): View
    {
        $r = Registry::find($resource);

        $records = $r::query($request)->paginate($r::$perPage)->withQueryString();

        return view('admin.resources.index', ['r' => $r, 'records' => $records]);
    }

    public function create(Request $request, string $resource): View
    {
        $r = Registry::find($resource);
        abort_unless($r::$creatable, 403);

        return view('admin.resources.form', ['r' => $r, 'record' => null, 'defaults' => $r::defaults($request)]);
    }

    public function store(Request $request, string $resource): RedirectResponse
    {
        $r = Registry::find($resource);
        abort_unless($r::$creatable, 403);

        $record = new $r::$model;
        $this->save($request, $r, $record);

        return $this->afterSave($request, $r, $record, 'اتضاف بنجاح.');
    }

    public function edit(string $resource, int $id): View
    {
        $r = Registry::find($resource);
        $record = $r::$model::findOrFail($id);

        return view('admin.resources.form', ['r' => $r, 'record' => $record, 'defaults' => []]);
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

        return redirect()->route('admin.resources.index', $this->scope($r, $record))->with('status', 'اتمسح.');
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
            return redirect()->route('admin.resources.edit', [$r::$slug, $record->getKey()])->with('status', $message);
        }

        return redirect()->route('admin.resources.index', $this->scope($r, $record))->with('status', $message);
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
