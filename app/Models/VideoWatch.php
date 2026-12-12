<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One visit's watching of a course's intro video. The page (watchIntro in app.js) sends running totals,
 * so the row only ever grows. The visitor is a random ID kept in their browser, not a name: they get one
 * only if they send a form of the site (FormController links it).
 *
 * seconds: time the video was really playing (pauses, buffering and skipped parts do not count; replays do).
 * seen: how many different seconds of the video played, so seen / duration is the share of it they saw.
 */
class VideoWatch extends Model
{
    /** The courses whose intro video is watched, each on its own tab in the admin. */
    public const COURSES = [
        'devops-diploma' => 'DevOps',
        'aws-pro' => 'AWS',
        'devops-workshop' => 'DevOps Workshop',
    ];

    /** Seeing this share of the video counts as finishing it: the last seconds are usually the logo. */
    public const COMPLETE = 0.9;

    /** The shape of the random IDs the page makes for a visit and a visitor. */
    public const ID = '/^[a-z0-9-]{8,40}$/';

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['completed' => 'boolean', 'is_staff' => 'boolean', 'played_at' => 'datetime', 'whatsapp_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        // Rows of one browser share a number (not shown), and carry the form it already sent, if any.
        static::created(function (self $watch) {
            $first = self::where('visitor', $watch->visitor)->orderBy('id')->first();
            $form = self::where('visitor', $watch->visitor)->whereNotNull('form_submission_id')->latest('id')->value('form_submission_id');
            $watch->forceFill(['visitor_no' => $first->visitor_no ?? $first->id, 'form_submission_id' => $form])->saveQuietly();
        });
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function submission(): BelongsTo
    {
        return $this->belongsTo(FormSubmission::class, 'form_submission_id');
    }

    /** The visitor sent a form: their visits now carry its name and phone. */
    public static function linkForm(mixed $visitor, FormSubmission $submission): void
    {
        if (is_string($visitor) && preg_match(self::ID, $visitor)) {
            self::where('visitor', $visitor)->update(['form_submission_id' => $submission->id]);
        }
    }

    /** The ID of a YouTube link (the only player that reports its time here), or null. */
    public static function youtubeId(?string $url): ?string
    {
        return preg_match('#(?:youtu\.be/|v=|embed/|shorts/)([\w-]{11})#', (string) $url, $m) ? $m[1] : null;
    }

    /** Share of the video this visit saw, 0–100. */
    public function percent(): int
    {
        return $this->duration ? (int) min(100, round($this->seen / $this->duration * 100)) : 0;
    }

    /** Seconds as 3:05. */
    public static function clock(int|float|null $seconds): string
    {
        $s = (int) round((float) $seconds);

        return intdiv($s, 60).':'.str_pad((string) ($s % 60), 2, '0', STR_PAD_LEFT);
    }
}
