<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['body' => 'array', 'published_at' => 'date', 'is_published' => 'boolean'];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** Published articles in the order the site lists them. */
    public function scopeListed(Builder $query): void
    {
        $query->where('is_published', true)->orderByDesc('published_at')->orderBy('id');
    }

    public function kindLabel(): string
    {
        return $this->kind === 'lesson' ? 'درس عملي' : 'مقال';
    }
}
