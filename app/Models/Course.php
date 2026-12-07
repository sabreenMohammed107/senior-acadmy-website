<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'starts' => 'array',
            'is_listed' => 'boolean',
            'is_active' => 'boolean',
            'tools' => 'array',
            'prereq' => 'array',
            'audience' => 'array',
            'outcomes' => 'array',
            'positions' => 'array',
            'roadmap' => 'array',
            'bonuses' => 'array',
            'included' => 'array',
            'page_outcomes' => 'array',
            'page_positions' => 'array',
            'recorded_info' => 'array',
            'next_steps' => 'array',
            'grad_projects' => 'array',
            'card_stats' => 'array',
            'pipeline_parts' => 'array',
            'pipeline_perks' => 'array',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(CourseCategory::class, 'course_category_id');
    }

    public function modules(): HasMany
    {
        return $this->hasMany(CourseModule::class)->orderBy('sort_order');
    }

    public function stages(): HasMany
    {
        return $this->hasMany(CourseStage::class)->orderBy('sort_order');
    }

    public function phases(): HasMany
    {
        return $this->hasMany(CoursePhase::class)->orderBy('sort_order');
    }

    public function levels(): HasMany
    {
        return $this->hasMany(CourseLevel::class)->orderBy('sort_order');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(CourseProject::class)->orderBy('sort_order');
    }

    public function videos(): HasMany
    {
        return $this->hasMany(CourseVideo::class)->orderBy('sort_order');
    }

    public function highlights(): HasMany
    {
        return $this->hasMany(CourseHighlight::class)->orderBy('sort_order');
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class)->orderBy('sort_order');
    }

    public function cohorts(): HasMany
    {
        return $this->hasMany(Cohort::class)->orderBy('sort_order');
    }
}
