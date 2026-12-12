<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * A course page's facts for readers that do not run its scripts (most AI engines' crawlers, see the
 * partial site/partials/course-text). It starts from the data the scripts draw the page from and picks the
 * price, cohorts and instructor by the same rules (sched() in courses.blade.php), so both always agree.
 */
class CourseText
{
    /**
     * @param  array  $c  one course of window.SD.courses
     * @param  array  $schedule  window.SD.schedule
     */
    public function __construct(protected array $c, protected array $schedule, protected array $lead = []) {}

    /** The course's cohorts: the upcoming ones first, then those that started and still take students. */
    public function cohorts(): array
    {
        $today = local_time(now())->format('Y-m-d');

        return collect($this->schedule['cohorts'])->where('id', $this->c['id'])
            ->map(fn ($co) => $co + ['live' => ($co['st'] ?? '') === 'started' || ($co['d'] ?? '') < $today])
            ->sort(fn ($a, $b) => [$a['live'], $a['d'] ?? ''] <=> [$b['live'], $b['d'] ?? ''])
            ->values()->all();
    }

    public function upcoming(): array
    {
        return array_values(array_filter($this->cohorts(), fn ($co) => ! $co['live'] && isset($co['d'])));
    }

    /** The cohort being prepared, with no date to book yet. */
    public function soon(): ?array
    {
        return collect($this->schedule['soon'])->firstWhere('id', $this->c['id']);
    }

    protected function first(): array
    {
        return $this->cohorts()[0] ?? $this->soon() ?? [];
    }

    /** What a live seat costs, in EGP. */
    public function price(): ?int
    {
        return ((int) ($this->first()['price'] ?? 0) ?: $this->recordedFull()) ?: null;
    }

    public function payment(): string
    {
        return (string) ($this->first()['pay'] ?? '');
    }

    public function mode(): string
    {
        return (string) ($this->first()['mode'] ?? $this->c['mode'] ?? '');
    }

    protected function recordedFull(): int
    {
        return (int) (collect($this->schedule['recorded'])->firstWhere('id', $this->c['id'])['price'] ?? 0);
    }

    /** The recordings' price after their discount, or null when they are not sold. */
    public function recordedPrice(): ?int
    {
        $full = $this->recordedFull();

        return $full ? (int) round($full * (100 - (int) setting('schedule.recorded_discount', 20)) / 100) : null;
    }

    public function instructor(): string
    {
        $by = (string) ($this->first()['by'] ?? '');
        if ($by !== '' && ! str_contains($by, 'جمال')) {
            return $by;
        }

        return implode(' · ', array_filter([$this->lead['name'] ?? $by, $this->lead['title'] ?? null,
            filled($this->lead['years'] ?? null) ? $this->lead['years'].' سنة خبرة' : null]));
    }

    public static function date(string $ymd): string
    {
        return Carbon::parse($ymd)->locale('ar')->translatedFormat('l j F Y');
    }

    public static function egp(int $amount): string
    {
        return number_format($amount).' ج.م';
    }

    /** The main facts as [label => text]. */
    public function facts(): array
    {
        $c = $this->c;

        return array_filter([
            'المدة' => ! empty($c['weeks']) ? $c['weeks'].' أسبوع' : null,
            'المحاضرات' => ! empty($c['lectures']) ? $c['lectures'].' محاضرة' : null,
            'الساعات' => ! empty($c['hours']) ? $c['hours'].' ساعة' : null,
            'المستوى' => $c['level'] ?? null,
            'النظام' => $this->mode(),
            'المحاضر' => $this->instructor(),
            'السعر' => ($p = $this->price()) ? self::egp($p).($this->payment() !== '' ? ' ('.$this->payment().')' : '') : null,
            'سعر التسجيلات' => ($r = $this->recordedPrice()) ? self::egp($r) : null,
            'الشهادة' => $c['cert'] ?? null,
        ], fn ($v) => filled($v));
    }

    /** The price and the cohorts open for booking, for the page's schema.org Course. */
    public function schema(): array
    {
        return array_filter([
            'offers' => ($p = $this->price()) ? ['@type' => 'Offer', 'price' => $p, 'priceCurrency' => 'EGP', 'category' => 'Paid'] : null,
            'hasCourseInstance' => array_map(fn ($co) => array_filter([
                '@type' => 'CourseInstance',
                'courseMode' => 'Blended',
                'startDate' => $co['d'],
                'instructor' => filled($co['by'] ?? null) ? ['@type' => 'Person', 'name' => $co['by']] : null,
            ]), $this->upcoming()),
        ]);
    }
}
