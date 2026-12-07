<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobPost extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['body' => 'array', 'requirements' => 'array', 'tags' => 'array', 'published_at' => 'date', 'is_sample' => 'boolean', 'is_published' => 'boolean'];
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(JobRole::class, 'job_role_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
