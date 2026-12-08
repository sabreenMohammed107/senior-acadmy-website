<?php

namespace App\Http\Controllers\Admin;

use App\Admin\Field;
use App\Admin\Registry;
use App\Admin\Resource;
use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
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
            'copyFrom' => $this->copyFromOptions($r),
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
            $tab += [
                'r' => $child,
                'records' => $child::childQuery($tab['key'], $record->getKey())->limit(500)->get(),
                'sources' => $child::$copyable ? $this->copySources($r, $child, $tab['key'], $record) : [],
            ];
        }

        return view('admin.resources.form', [
            'r' => $r, 'record' => $record, 'defaults' => [], 'tab' => $tab,
            'back' => $this->back($request, $r, $record),
            'copyFrom' => $tab ? [] : $this->copyFromOptions($r, $record->getKey()),
            'versions' => $tab ? null : $this->encodeVersions($this->versions($r, $record)),
        ]);
    }

    public function update(Request $request, string $resource, int $id): RedirectResponse
    {
        $r = Registry::find($resource);
        $record = $r::$model::findOrFail($id);

        // Fields someone changed since this form was opened would be overwritten with what the form showed.
        $stale = $this->staleFields($request, $r, $record);
        if ($stale) {
            return back()
                ->withInput($request->except([...collect($stale)->map->inputName()->all(), '_versions', '_token', '_method']))
                ->with('error', 'الحقول دي اتعدّلت من مكان تاني بعد ما فتحت الصفحة: '.collect($stale)->pluck('label')->join('، ')
                    .'. محفظناش عشان ما نمسحش التعديل ده، وحطّينا آخر قيمة ليهم في الفورم وسيبنا باقي تعديلاتك زي ما هي. راجعهم ودوس حفظ تاني.');
        }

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

    /** Copies every record of one parent (e.g. another course's FAQs) to another; with "replace", the target's own go first. */
    public function copy(Request $request, string $resource): RedirectResponse
    {
        $r = Registry::find($resource);
        $parentSlug = Registry::parentSlug($r);
        abort_unless($r::$copyable && $r::$creatable && $parentSlug, 404);

        $parents = Registry::find($parentSlug)::$model;
        $data = $request->validate([
            'from' => ['required', 'integer', 'different:to'],
            'to' => ['required', 'integer'],
            'replace' => ['nullable', 'boolean'],
        ], ['from.different' => 'اختار كورس غير الكورس ده.'], ['from' => 'الكورس اللي هتنسخ منه']);
        $to = $parents::findOrFail($data['to']);
        $parents::findOrFail($data['from']);

        $sources = $r::childQuery($r::$parent, $data['from'])->get();
        if ($sources->isEmpty()) {
            return back()->with('error', 'الكورس ده مفيهوش '.$r::$label.' تتنسخ.');
        }

        $replace = (bool) ($data['replace'] ?? false);
        DB::transaction(function () use ($r, $to, $sources, $replace) {
            $offset = 0;
            if ($replace) {
                // One by one, so model events (the site cache) see every delete.
                $r::$model::where($r::$parent, $to->getKey())->get()->each->delete();
            } elseif (array_key_exists('sort_order', $sources->first()->getAttributes())) {
                // After what the course already has, keeping the copied order.
                $offset = (int) $r::$model::where($r::$parent, $to->getKey())->max('sort_order');
            }
            foreach ($sources as $source) {
                $copy = $source->replicate()->forceFill([$r::$parent => $to->getKey()]);
                if ($offset && $copy->sort_order !== null) {
                    $copy->sort_order += $offset;
                }
                $copy->save();
            }
        });

        $url = $this->returnUrl($request) ?? route('admin.resources.edit', [$parentSlug, $to->getKey(), 'tab' => $r::$slug]);

        return redirect($url)->with('status', 'اتنسخ '.$sources->count().' '.$r::$singular.($replace ? ' مكان القديم.' : '.'));
    }

    /**
     * Another record's values for some fields of the form (one section's), rendered as the form's own
     * inputs, so the page can put them in place of its own. Nothing is saved until the form is.
     */
    public function copyFields(Request $request, string $resource): JsonResponse
    {
        $r = Registry::find($resource);
        abort_unless($r::$copyFields, 404);

        $data = $request->validate([
            'from' => ['required', 'integer'],
            'fields' => ['required', 'array'],
            'fields.*' => ['string'],
            'except' => ['nullable', 'integer'], // the record being edited, left out of the copied fields' own menus
        ]);
        $source = $r::$model::findOrFail($data['from']);

        $copyFrom = $this->copyFromOptions($r, $data['except'] ?? null);
        $html = [];
        foreach ($r::fields() as $field) {
            if (in_array($field->name, $data['fields'], true) && $r::canCopyField($field)) {
                $html[$field->name] = view('admin.fields.field', [
                    'field' => $field, 'value' => $field->formValue($source), 'fresh' => true,
                    'r' => $r, 'copyFrom' => $copyFrom,
                ])->render();
            }
        }

        return response()->json(['title' => $r::title($source), 'fields' => $html]);
    }

    /**
     * The records a form's sections can be filled from: [id => title], the record being edited left out.
     *
     * @param  class-string<resource>  $r
     */
    protected function copyFromOptions(string $r, ?int $except = null): array
    {
        if (! $r::$copyFields) {
            return [];
        }

        $query = $r::$model::query();
        if ($except) {
            $query->whereKeyNot($except);
        }
        foreach ($r::$order as [$column, $direction]) {
            $query->orderBy($column, $direction);
        }

        return $query->get()->mapWithKeys(fn ($m) => [$m->getKey() => $r::title($m)])->all();
    }

    /**
     * The other parents that have records of this kind, for the copy menu: [id => "title (count)"].
     *
     * @param  class-string<resource>  $parent
     * @param  class-string<resource>  $child
     */
    protected function copySources(string $parent, string $child, string $key, Model $record): array
    {
        $counts = $child::$model::query()->whereNotNull($key)->where($key, '!=', $record->getKey())
            ->groupBy($key)->selectRaw($key.' as parent_id, count(*) as n')->pluck('n', 'parent_id');

        $query = $parent::$model::query()->whereKey($counts->keys());
        foreach ($parent::$order as [$column, $direction]) {
            $query->orderBy($column, $direction);
        }

        return $query->get()
            ->mapWithKeys(fn ($p) => [$p->getKey() => $parent::title($p).' ('.$counts[$p->getKey()].')'])->all();
    }

    /**
     * A fingerprint of each field's stored value, as the form shows it.
     *
     * @param  class-string<resource>  $r
     * @return array<string, string>
     */
    protected function versions(string $r, Model $record): array
    {
        return collect($r::fields())
            ->mapWithKeys(fn (Field $f) => [$f->name => md5(json_encode($f->formValue($record), JSON_UNESCAPED_UNICODE))])
            ->all();
    }

    protected function encodeVersions(array $versions): string
    {
        return base64_encode(json_encode($versions));
    }

    /**
     * The fields whose stored value changed after the form was opened. A form opened before
     * this check existed sends no fingerprints and is saved as before.
     *
     * @param  class-string<resource>  $r
     * @return list<Field>
     */
    protected function staleFields(Request $request, string $r, Model $record): array
    {
        $opened = json_decode((string) base64_decode((string) $request->input('_versions'), true), true);
        if (! is_array($opened)) {
            return [];
        }
        $now = $this->versions($r, $record);

        return array_values(array_filter(
            $r::fields(),
            fn (Field $f) => isset($opened[$f->name]) && $opened[$f->name] !== $now[$f->name],
        ));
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
