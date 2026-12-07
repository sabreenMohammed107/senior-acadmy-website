<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class NewsletterSubscriber extends Model
{
    public const SOURCES = [
        'footer' => 'فوتر الموقع',
        'jobs' => 'صفحة الوظائف',
        'jobs-feed' => 'تنبيهات الوظائف',
    ];

    protected $fillable = ['email', 'topics', 'job_roles', 'source', 'unsubscribed_at', 'ip'];

    protected function casts(): array
    {
        return [
            'topics' => 'array',
            'job_roles' => 'array',
            'unsubscribed_at' => 'datetime',
        ];
    }

    /** @param Builder<self> $query */
    public function scopeActive(Builder $query): void
    {
        $query->whereNull('unsubscribed_at');
    }

    /** Topic value => label, from the newsletter settings. */
    public static function topicLabels(): array
    {
        return collect(setting('footer.newsletter_topics', []))->pluck('label', 'value')->all();
    }
}
