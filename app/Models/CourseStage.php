<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseStage extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['lectures' => 'array', 'hands_on' => 'array', 'is_exam' => 'boolean', 'is_self_paced' => 'boolean'];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
