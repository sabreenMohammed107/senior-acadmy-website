<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/**
 * One form field of an admin resource: how it renders, validates and turns
 * request input into the value stored on the model.
 */
class Field
{
    /** Returned by valueFromRequest() when the stored value must stay as it is. */
    public const KEEP = '__keep__';

    public bool $required = false;

    public array $rules = [];

    public ?string $help = null;

    public bool $wide = false;

    public bool $ltr = false;

    public mixed $default = null;

    public array $options = [];

    public array $suggestions = [];

    public ?string $relation = null;

    public string $relationLabel = 'title';

    public array $subfields = [];

    public bool $tuple = false;

    public string $dir = 'misc';

    public ?string $section = null;

    public ?string $placeholder = null;

    public int $rows = 4;

    public ?string $unique = null;

    public function __construct(
        public string $type,
        public string $name,
        public string $label,
    ) {}

    /* ---------- factories ---------- */

    public static function text(string $name, string $label): static
    {
        return new static('text', $name, $label);
    }

    public static function textarea(string $name, string $label, int $rows = 4): static
    {
        return tap(new static('textarea', $name, $label), fn ($f) => $f->rows = $rows)->wide();
    }

    /** Textarea whose content may contain simple HTML (rendered unescaped on the site). */
    public static function html(string $name, string $label, int $rows = 4): static
    {
        return tap(new static('html', $name, $label), fn ($f) => $f->rows = $rows)->wide();
    }

    public static function number(string $name, string $label): static
    {
        return (new static('number', $name, $label))->ltr();
    }

    public static function url(string $name, string $label): static
    {
        return (new static('url', $name, $label))->ltr();
    }

    public static function email(string $name, string $label): static
    {
        return (new static('email', $name, $label))->ltr();
    }

    public static function password(string $name, string $label): static
    {
        return (new static('password', $name, $label))->ltr();
    }

    public static function date(string $name, string $label): static
    {
        return (new static('date', $name, $label))->ltr();
    }

    public static function color(string $name, string $label): static
    {
        return (new static('color', $name, $label))->ltr();
    }

    public static function boolean(string $name, string $label): static
    {
        return (new static('boolean', $name, $label))->default(false);
    }

    public static function select(string $name, string $label, array $options): static
    {
        return tap(new static('select', $name, $label), fn ($f) => $f->options = $options);
    }

    /** Select of related records; $model is the related model class. */
    public static function belongsTo(string $name, string $label, string $model, string $labelColumn = 'title'): static
    {
        return tap(new static('belongsTo', $name, $label), function ($f) use ($model, $labelColumn) {
            $f->relation = $model;
            $f->relationLabel = $labelColumn;
        });
    }

    public static function image(string $name, string $label, string $dir): static
    {
        return tap(new static('image', $name, $label), fn ($f) => $f->dir = $dir);
    }

    public static function file(string $name, string $label, string $dir): static
    {
        return tap(new static('file', $name, $label), fn ($f) => $f->dir = $dir);
    }

    /** JSON list of strings, edited one item per line. */
    public static function lines(string $name, string $label, int $rows = 5): static
    {
        return tap(new static('lines', $name, $label), fn ($f) => $f->rows = $rows)->wide();
    }

    /** JSON list of objects; $subfields are Field instances (text, textarea, number, url, select). */
    public static function repeater(string $name, string $label, array $subfields): static
    {
        return tap(new static('repeater', $name, $label), fn ($f) => $f->subfields = $subfields)->wide();
    }

    /** JSON list of lists (positional values), e.g. [[19, 'مرحلة', 'Stages']]. */
    public static function tuple(string $name, string $label, array $subfields): static
    {
        return tap(static::repeater($name, $label, $subfields), fn ($f) => $f->tuple = true);
    }

    /** JSON object of key => value strings. */
    public static function keyValue(string $name, string $label): static
    {
        return static::repeater($name, $label, [
            static::text('key', 'المفتاح')->ltr(),
            static::text('value', 'القيمة'),
        ])->asType('keyValue');
    }

    /** Raw JSON editor for rare nested structures. */
    public static function json(string $name, string $label, int $rows = 6): static
    {
        return tap(new static('json', $name, $label), fn ($f) => $f->rows = $rows)->ltr()->wide();
    }

    /* ---------- modifiers ---------- */

    public function asType(string $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function required(bool $required = true): static
    {
        $this->required = $required;

        return $this;
    }

    public function rules(array|string $rules): static
    {
        $this->rules = array_merge($this->rules, (array) $rules);

        return $this;
    }

    public function help(string $help): static
    {
        $this->help = $help;

        return $this;
    }

    public function wide(bool $wide = true): static
    {
        $this->wide = $wide;

        return $this;
    }

    public function ltr(bool $ltr = true): static
    {
        $this->ltr = $ltr;

        return $this;
    }

    public function default(mixed $value): static
    {
        $this->default = $value;

        return $this;
    }

    public function suggestions(array $values): static
    {
        $this->suggestions = $values;

        return $this;
    }

    public function section(string $section): static
    {
        $this->section = $section;

        return $this;
    }

    public function placeholder(string $placeholder): static
    {
        $this->placeholder = $placeholder;

        return $this;
    }

    /** Value must be unique in the given table column (current record excluded). */
    public function unique(string $table): static
    {
        $this->unique = $table;

        return $this;
    }

    /* ---------- validation ---------- */

    public function inputName(): string
    {
        return in_array($this->type, ['image', 'file']) ? $this->name.'__upload' : $this->name;
    }

    public function validationRules(?Model $record = null): array
    {
        $presence = $this->required ? 'required' : 'nullable';

        $base = match ($this->type) {
            'text', 'url', 'select' => [$presence, 'string', 'max:500'],
            'textarea', 'html', 'lines' => [$presence, 'string', 'max:65000'],
            'number' => [$presence, 'integer'],
            'email' => [$presence, 'email', 'max:255'],
            'date' => [$presence, 'date'],
            'color' => [$presence, 'regex:/^#[0-9a-fA-F]{3,8}$/'],
            'boolean' => ['nullable', 'boolean'],
            'belongsTo' => [$presence, 'integer', Rule::exists((new $this->relation)->getTable(), 'id')],
            'password' => [$record ? 'nullable' : 'required', 'string', 'min:8', 'max:255'],
            'image' => [($this->required && ! $record?->{$this->name}) ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:5120'],
            'file' => [($this->required && ! $record?->{$this->name}) ? 'required' : 'nullable', 'file', 'mimes:pdf,doc,docx,zip', 'max:20480'],
            'json' => [$presence, 'json'],
            'repeater', 'keyValue' => [$presence, 'array'],
            default => [$presence],
        };

        if ($this->type === 'select' && $this->options) {
            $base[] = Rule::in(array_map('strval', array_keys($this->options)));
        }
        if ($this->unique) {
            $base[] = Rule::unique($this->unique, $this->name)->ignore($record?->getKey());
        }

        $rules = [$this->inputName() => array_merge($base, $this->rules)];

        if (in_array($this->type, ['repeater', 'keyValue'])) {
            foreach ($this->subfields as $sub) {
                $key = $this->tuple ? array_search($sub, $this->subfields, true) : $sub->name;
                $subRules = $sub->validationRules();
                $rules[$this->name.'.*.'.$key] = array_values(array_filter(
                    reset($subRules),
                    fn ($r) => $r !== 'required',
                ));
            }
        }

        return $rules;
    }

    /* ---------- request => stored value ---------- */

    /**
     * @param  mixed  $current  stored value when there is no model attribute to read it from (settings)
     */
    public function valueFromRequest(Request $request, ?Model $record = null, mixed $current = null): mixed
    {
        $value = $request->input($this->name);

        if (in_array($this->type, ['lines', 'json', 'repeater', 'keyValue'])) {
            // An emptied list stays an empty array when it was one, so code looping over it keeps working.
            $result = match ($this->type) {
                'lines' => $this->linesValue($value),
                'json' => ($value === null || trim($value) === '') ? null : json_decode($value, true),
                'repeater' => $this->repeaterValue((array) $request->input($this->name, [])),
                'keyValue' => $this->keyValueValue((array) $request->input($this->name, [])),
            };

            return $result ?? (is_array($record?->getAttribute($this->name)) ? [] : null);
        }

        return match ($this->type) {
            'boolean' => $request->boolean($this->name),
            'number' => ($value === null || $value === '') ? null : (int) $value,
            'belongsTo' => ($value === null || $value === '') ? null : (int) $value,
            'password' => ($value === null || $value === '') ? self::KEEP : $value,
            'image', 'file' => $this->uploadValue($request, $current ?? $record?->{$this->name}),
            default => ($value === null || $value === '') ? ($this->required ? '' : null) : $value,
        };
    }

    protected function linesValue(?string $value): ?array
    {
        $items = array_values(array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', (string) $value)),
            fn ($line) => $line !== '',
        ));

        return $items ?: null;
    }

    protected function repeaterValue(array $rows): ?array
    {
        $out = [];
        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }
            $item = [];
            $filled = false;
            foreach ($this->subfields as $i => $sub) {
                $raw = $row[$this->tuple ? $i : $sub->name] ?? null;
                $raw = is_string($raw) ? trim($raw) : $raw;
                $filled = $filled || ($raw !== null && $raw !== '');
                $val = ($raw === null || $raw === '') ? ($sub->type === 'number' ? null : '') : $raw;
                if ($sub->type === 'number' && $val !== null && is_numeric($val)) {
                    $val = $val + 0;
                }
                if ($this->tuple || ($val !== null && $val !== '')) {
                    // Object rows only keep the keys that have a value, so rows with optional keys stay as stored.
                    $item[$this->tuple ? $i : $sub->name] = $val;
                }
            }
            if ($filled) {
                $out[] = $this->tuple ? array_values($item) : $item;
            }
        }

        return $out ?: null;
    }

    protected function keyValueValue(array $rows): ?array
    {
        $out = [];
        foreach ($rows as $row) {
            $key = trim((string) ($row['key'] ?? ''));
            if ($key !== '') {
                $out[$key] = trim((string) ($row['value'] ?? ''));
            }
        }

        return $out ?: null;
    }

    protected function uploadValue(Request $request, ?string $current): mixed
    {
        $upload = $request->file($this->inputName());

        if ($upload instanceof UploadedFile) {
            static::deleteUpload($current);

            return $upload->store('uploads/'.$this->dir, 'media');
        }

        if ($request->boolean($this->name.'__remove')) {
            static::deleteUpload($current);

            return null;
        }

        return self::KEEP;
    }

    /** Deletes a file the admin uploaded earlier; seeded files in public/assets are never touched. */
    public static function deleteUpload(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            Storage::disk('media')->delete($path);
        }
    }

    /* ---------- stored value => form ---------- */

    public function formValue(?Model $record, array $defaults = []): mixed
    {
        $value = $record ? $record->getAttribute($this->name) : ($defaults[$this->name] ?? $this->default);

        return $this->toForm($value);
    }

    public function toForm(mixed $value): mixed
    {
        return match ($this->type) {
            'lines' => is_array($value) ? implode("\n", $value) : (string) $value,
            'json' => $value === null ? '' : (is_string($value) ? $value : json_encode($value, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)),
            'date' => $value instanceof \DateTimeInterface ? $value->format('Y-m-d') : $value,
            'password' => '',
            'repeater' => $this->repeaterRows($value),
            'keyValue' => collect((array) $value)->map(fn ($v, $k) => ['key' => $k, 'value' => is_scalar($v) ? $v : json_encode($v, JSON_UNESCAPED_UNICODE)])->values()->all(),
            default => $value,
        };
    }

    protected function repeaterRows(mixed $value): array
    {
        return collect((array) $value)->map(function ($row) {
            $out = [];
            foreach ($this->subfields as $i => $sub) {
                $key = $this->tuple ? $i : $sub->name;
                $v = is_array($row) ? ($row[$this->tuple ? $i : $sub->name] ?? '') : '';
                $out[$key] = is_scalar($v) || $v === null ? $v : json_encode($v, JSON_UNESCAPED_UNICODE);
            }

            return $out;
        })->values()->all();
    }

    /** Options for a belongsTo select: [id => label]. */
    public function relationOptions(): array
    {
        $model = $this->relation;

        return $model::query()->orderBy('id')->get()
            ->mapWithKeys(fn ($m) => [$m->getKey() => $this->relationLabel === 'title' ? ($m->title ?? $m->name ?? '#'.$m->getKey()) : data_get($m, $this->relationLabel)])
            ->all();
    }
}
