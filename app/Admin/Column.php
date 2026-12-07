<?php

namespace App\Admin;

use Illuminate\Database\Eloquent\Model;

/**
 * One column of an admin resource table.
 */
class Column
{
    public string $type = 'text';

    public ?int $limit = 70;

    public bool $ltr = false;

    public array $badges = [];

    public function __construct(
        public string $key,
        public string $label,
    ) {}

    public static function make(string $key, string $label): static
    {
        return new static($key, $label);
    }

    public function image(): static
    {
        $this->type = 'image';

        return $this;
    }

    public function boolean(): static
    {
        $this->type = 'boolean';

        return $this;
    }

    public function date(): static
    {
        $this->type = 'date';

        return $this;
    }

    public function count(): static
    {
        $this->type = 'count';

        return $this;
    }

    /** Coloured badge; $labels maps stored values to display text. */
    public function badge(array $labels = []): static
    {
        $this->type = 'badge';
        $this->badges = $labels;

        return $this;
    }

    public function limit(?int $chars): static
    {
        $this->limit = $chars;

        return $this;
    }

    public function ltr(bool $ltr = true): static
    {
        $this->ltr = $ltr;

        return $this;
    }

    public function value(Model $record): mixed
    {
        $value = data_get($record, $this->key);

        return match ($this->type) {
            'date' => $value instanceof \DateTimeInterface ? $value->format('Y-m-d') : $value,
            'count' => is_countable($value) ? count($value) : 0,
            'badge' => $this->badges[$value] ?? $value,
            default => is_array($value) ? implode('، ', array_map(fn ($v) => is_scalar($v) ? $v : '…', $value)) : $value,
        };
    }
}
