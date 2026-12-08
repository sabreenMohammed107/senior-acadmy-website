<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Describes one admin module: its model, form fields, table columns, search,
 * filters and links to related modules. ResourceController does the rest.
 */
abstract class Resource
{
    /** @var class-string<Model> */
    public static string $model;

    public static string $slug;

    public static string $label;

    public static string $singular;

    public static string $group = 'المحتوى';

    public static string $icon = 'document';

    /** Columns searched by the table search box. */
    public static array $search = [];

    /** [[column, direction], ...] */
    public static array $order = [['sort_order', 'asc'], ['id', 'asc']];

    /** Foreign key of the parent record (e.g. course_id); keeps lists and redirects scoped to it. */
    public static ?string $parent = null;

    /** False for parts edited only from their parent's page (a course's stages, projects, ...): kept out of the sidebar. */
    public static bool $inNav = true;

    public static int $perPage = 25;

    public static bool $creatable = true;

    public static bool $deletable = true;

    /**
     * True for parts that can be copied from another parent (a course's FAQs from another course).
     * Only for resources without uploads: a copy would share the file, and deleting one would remove it.
     */
    public static bool $copyable = false;

    /** True when each form section can be filled from another record of the same kind (a course's basics from another course). */
    public static bool $copyFields = false;

    /** Whether a field's value can be taken from another record: not unique values (the slug) and not uploads, which would share one file. */
    public static function canCopyField(Field $field): bool
    {
        return ! $field->unique && ! in_array($field->type, ['image', 'file', 'password']);
    }

    /** @return Field[] */
    abstract public static function fields(): array;

    /** @return Column[] */
    abstract public static function columns(): array;

    /** Table filters: [column => ['label' => ..., 'options' => [value => label]]]. */
    public static function filters(): array
    {
        return [];
    }

    /** Relations to eager load on the table. */
    public static function with(): array
    {
        return [];
    }

    /** Links shown on the edit page: [['label' => ..., 'resource' => slug, 'key' => foreign key, 'count' => n]]. */
    public static function related(Model $record): array
    {
        return [];
    }

    public static function title(Model $record): string
    {
        return (string) ($record->title ?? $record->name ?? $record->label ?? '#'.$record->getKey());
    }

    public static function query(Request $request): Builder
    {
        $query = static::$model::query()->with(static::with());

        if (($term = trim((string) $request->query('q'))) !== '' && static::$search) {
            $query->where(function (Builder $q) use ($term) {
                foreach (static::$search as $column) {
                    $q->orWhere($column, 'like', '%'.$term.'%');
                }
            });
        }

        foreach (array_keys(static::filters()) as $column) {
            $value = $request->query($column);
            if ($value !== null && $value !== '') {
                $value === '__null' ? $query->whereNull($column) : $query->where($column, $value);
            }
        }

        foreach (static::$order as [$column, $direction]) {
            $query->orderBy($column, $direction);
        }

        return $query;
    }

    /** The records that belong to one parent (e.g. a course's stages), for a tab on the parent's page. */
    public static function childQuery(string $key, int $id): Builder
    {
        $query = static::$model::query()->with(static::with())->where($key, $id);
        foreach (static::$order as [$column, $direction]) {
            $query->orderBy($column, $direction);
        }

        return $query;
    }

    /** Fields grouped by their section heading, in declaration order. */
    public static function sections(): array
    {
        $sections = [];
        $current = null;
        foreach (static::fields() as $field) {
            $current = $field->section ?? $current ?? '';
            $sections[$current][] = $field;
        }

        return $sections;
    }

    /** Values a new record starts with, taken from the query string (e.g. ?course_id=3). */
    public static function defaults(Request $request): array
    {
        $defaults = [];
        foreach (static::fields() as $field) {
            if ($request->query->has($field->name)) {
                $defaults[$field->name] = $request->query($field->name);
            }
        }

        return $defaults;
    }

    /** Hook to adjust attributes before saving. */
    public static function beforeSave(array $attributes, ?Model $record): array
    {
        return $attributes;
    }
}
