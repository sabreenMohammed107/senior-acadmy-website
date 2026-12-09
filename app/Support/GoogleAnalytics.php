<?php

namespace App\Support;

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

/**
 * Reads the site's numbers from Google Analytics 4 (the Data API) for the admin dashboard.
 *
 * It signs in as a Google Cloud service account that has Viewer access on the GA4 property: the
 * account's JSON key lives only on the server (config services.ga4.credentials, under storage/),
 * never in git. The property is the admin setting seo.ga4_property_id. No SDK: a JWT signed with
 * openssl buys an access token, then plain HTTPS calls. Reports are cached for an hour.
 */
class GoogleAnalytics
{
    /** The GA4 events the site sends that count as leads (see app.js), shown by name in the report. */
    public const KEY_EVENTS = [
        'booking_submit' => 'حجز من الموقع',
        'lead_call' => 'طلب مكالمة',
        'lead_syllabus' => 'طلب المحتوى',
        'waitlist_submit' => 'قائمة الانتظار',
        'whatsapp_click' => 'ضغط واتساب',
        'call_click' => 'ضغط اتصال',
        'syllabus_pdf_download' => 'تحميل ملف الكورس',
        'syllabus_pdf' => 'فتح ملف الكورس',
        'newsletter_signup' => 'اشتراك النشرة',
    ];

    /** 1 = today (next to yesterday), hour by hour; GA4 reports count whole days, so there is no rolling 24 hours. */
    public const PERIODS = [1, 7, 28, 90];

    protected const API = 'https://analyticsdata.googleapis.com/v1beta/properties/';

    public function propertyId(): string
    {
        return preg_replace('/\D/', '', (string) setting('seo.ga4_property_id', ''));
    }

    public function credentialsPath(): string
    {
        return (string) config('services.ga4.credentials');
    }

    /** Both halves are in place: a property to read and a key to read it with. */
    public function configured(): bool
    {
        return $this->propertyId() !== '' && is_file($this->credentialsPath());
    }

    /**
     * The whole report for the last $days days (today back), next to the $days before.
     * Returns ['error' => message] instead of throwing, so the dashboard can still render.
     */
    public function report(int $days): array
    {
        $days = in_array($days, self::PERIODS, true) ? $days : 28;

        if (! $this->configured()) {
            return ['error' => 'not_configured'];
        }

        try {
            return Cache::remember("ga4.report.{$this->propertyId()}.{$days}", $days === 1 ? now()->addMinutes(10) : now()->addHour(), fn () => $this->build($days));
        } catch (Throwable $e) {
            report($e);

            return ['error' => $e->getMessage()];
        }
    }

    /** Forget the cached reports, so the next view asks Google again. */
    public function refresh(): void
    {
        foreach (self::PERIODS as $days) {
            Cache::forget("ga4.report.{$this->propertyId()}.{$days}");
        }
    }

    protected function build(int $days): array
    {
        // today counts too (its numbers fill in over the day), so the site's first days show at once
        $now = ['startDate' => ($days - 1).'daysAgo', 'endDate' => 'today'];
        $before = ['startDate' => ($days * 2 - 1).'daysAgo', 'endDate' => $days.'daysAgo'];
        $hourly = $days === 1;
        $totals = ['activeUsers', 'newUsers', 'sessions', 'screenPageViews', 'engagementRate', 'averageSessionDuration', 'keyEvents'];

        $first = $this->batch([
            ['dateRanges' => [$now, $before], 'metrics' => $this->metrics($totals)],
            ['dateRanges' => [$now], 'dimensions' => [['name' => $hourly ? 'hour' : 'date']], 'metrics' => $this->metrics(['activeUsers', 'sessions']),
                'orderBys' => [['dimension' => ['dimensionName' => $hourly ? 'hour' : 'date']]], 'limit' => 400],
            ['dateRanges' => [$now], 'dimensions' => [['name' => 'sessionDefaultChannelGroup']], 'metrics' => $this->metrics(['sessions', 'activeUsers']),
                'orderBys' => [['metric' => ['metricName' => 'sessions'], 'desc' => true]], 'limit' => 10],
            ['dateRanges' => [$now], 'dimensions' => [['name' => 'sessionSourceMedium']], 'metrics' => $this->metrics(['sessions']),
                'orderBys' => [['metric' => ['metricName' => 'sessions'], 'desc' => true]], 'limit' => 10],
            ['dateRanges' => [$now], 'dimensions' => [['name' => 'pagePath']], 'metrics' => $this->metrics(['screenPageViews', 'activeUsers']),
                'orderBys' => [['metric' => ['metricName' => 'screenPageViews'], 'desc' => true]], 'limit' => 12],
        ]);

        $second = $this->batch([
            ['dateRanges' => [$now], 'dimensions' => [['name' => 'deviceCategory']], 'metrics' => $this->metrics(['activeUsers']),
                'orderBys' => [['metric' => ['metricName' => 'activeUsers'], 'desc' => true]]],
            ['dateRanges' => [$now], 'dimensions' => [['name' => 'city']], 'metrics' => $this->metrics(['activeUsers']),
                'orderBys' => [['metric' => ['metricName' => 'activeUsers'], 'desc' => true]], 'limit' => 10],
            ['dateRanges' => [$now], 'dimensions' => [['name' => 'country']], 'metrics' => $this->metrics(['activeUsers']),
                'orderBys' => [['metric' => ['metricName' => 'activeUsers'], 'desc' => true]], 'limit' => 8],
            ['dateRanges' => [$now, $before], 'dimensions' => [['name' => 'eventName']], 'metrics' => $this->metrics(['eventCount']),
                'dimensionFilter' => ['filter' => ['fieldName' => 'eventName', 'inListFilter' => ['values' => array_keys(self::KEY_EVENTS)]]]],
            ['dateRanges' => [$now], 'dimensions' => [['name' => 'newVsReturning']], 'metrics' => $this->metrics(['activeUsers'])],
        ]);

        [$summary, $daily, $channels, $sources, $pages] = $first;
        [$devices, $cities, $countries, $events, $newVsReturning] = $second;

        // a report over two date ranges labels each row date_range_0 (now) or date_range_1 (before)
        $range = fn (array $row) => ($row['dims']['dateRange'] ?? 'date_range_0') === 'date_range_0' ? 'now' : 'before';

        $sum = ['now' => array_fill_keys($totals, 0), 'before' => array_fill_keys($totals, 0)];
        foreach ($summary as $row) {
            $sum[$range($row)] = array_merge($sum[$range($row)], $row['mets']);
        }

        $leads = [];
        foreach (self::KEY_EVENTS as $name => $label) {
            $leads[$name] = ['label' => $label, 'now' => 0, 'before' => 0];
        }
        foreach ($events as $row) {
            $name = $row['dims']['eventName'] ?? '';
            if (isset($leads[$name])) {
                $leads[$name][$range($row)] = (int) $row['mets']['eventCount'];
            }
        }

        return [
            'days' => $days,
            'from' => now('Africa/Cairo')->subDays($days - 1)->toDateString(),
            'to' => now('Africa/Cairo')->toDateString(),
            'fetched_at' => now()->toIso8601String(),
            'totals' => $sum,
            'hourly' => $hourly,
            'daily' => $hourly ? $this->hours($daily) : array_map(fn ($r) => [
                'date' => substr($r['dims']['date'], 0, 4).'-'.substr($r['dims']['date'], 4, 2).'-'.substr($r['dims']['date'], 6, 2),
                'users' => (int) $r['mets']['activeUsers'],
                'sessions' => (int) $r['mets']['sessions'],
            ], $daily),
            'channels' => $this->pairs($channels, 'sessionDefaultChannelGroup', 'sessions'),
            'sources' => $this->pairs($sources, 'sessionSourceMedium', 'sessions'),
            'pages' => array_map(fn ($r) => ['path' => $r['dims']['pagePath'], 'views' => (int) $r['mets']['screenPageViews'], 'users' => (int) $r['mets']['activeUsers']], $pages),
            'devices' => $this->pairs($devices, 'deviceCategory', 'activeUsers'),
            'cities' => $this->pairs($cities, 'city', 'activeUsers'),
            'countries' => $this->pairs($countries, 'country', 'activeUsers'),
            'newVsReturning' => $this->pairs($newVsReturning, 'newVsReturning', 'activeUsers'),
            'leads' => array_values(array_filter($leads, fn ($l) => $l['now'] || $l['before'])),
        ];
    }

    /** Today's rows as every hour from midnight to now (Cairo time, the property's zone), empty hours as 0. */
    protected function hours(array $rows): array
    {
        $byHour = [];
        foreach ($rows as $r) {
            $byHour[(int) $r['dims']['hour']] = $r['mets'];
        }

        $out = [];
        for ($h = 0; $h <= (int) now('Africa/Cairo')->format('G'); $h++) {
            $out[] = [
                'date' => sprintf('%02d:00', $h),
                'users' => (int) ($byHour[$h]['activeUsers'] ?? 0),
                'sessions' => (int) ($byHour[$h]['sessions'] ?? 0),
            ];
        }

        return $out;
    }

    /** @return list<array{label: string, value: int|float}> */
    protected function pairs(array $rows, string $dimension, string $metric): array
    {
        return array_map(fn ($r) => ['label' => (string) $r['dims'][$dimension], 'value' => $r['mets'][$metric]], $rows);
    }

    protected function metrics(array $names): array
    {
        return array_map(fn ($n) => ['name' => $n], $names);
    }

    /**
     * Up to five reports in one call (the API's limit), each flattened to rows of
     * ['dims' => [name => value], 'mets' => [name => number]].
     */
    protected function batch(array $requests): array
    {
        $response = Http::withToken($this->token())->acceptJson()->timeout(20)
            ->post(self::API.$this->propertyId().':batchRunReports', ['requests' => $requests]);

        if ($response->failed()) {
            throw new RuntimeException('GA4 Data API: '.($response->json('error.message') ?: 'HTTP '.$response->status()));
        }

        return array_map(function (array $report) {
            $dims = array_column($report['dimensionHeaders'] ?? [], 'name');
            $mets = array_column($report['metricHeaders'] ?? [], 'name');
            $types = array_column($report['metricHeaders'] ?? [], 'type', 'name');

            return array_map(function (array $row) use ($dims, $mets, $types) {
                $values = [];
                foreach ($mets as $i => $name) {
                    $raw = $row['metricValues'][$i]['value'] ?? 0;
                    $values[$name] = ($types[$name] ?? '') === 'TYPE_INTEGER' ? (int) $raw : round((float) $raw, 4);
                }

                return [
                    'dims' => array_combine($dims, array_column($row['dimensionValues'] ?? [], 'value')) ?: [],
                    'mets' => $values,
                ];
            }, $report['rows'] ?? []);
        }, $response->json('reports', []));
    }

    /** An OAuth access token for the service account (read-only Analytics), kept until shortly before it expires. */
    protected function token(): string
    {
        return Cache::remember('ga4.token.'.md5($this->credentialsPath()), now()->addMinutes(50), function () {
            $key = json_decode((string) file_get_contents($this->credentialsPath()), true);
            if (! is_array($key) || empty($key['client_email']) || empty($key['private_key'])) {
                throw new RuntimeException('The GA4 service account key file is not a valid JSON key.');
            }

            $now = time();
            $segments = [
                $this->base64(json_encode(['alg' => 'RS256', 'typ' => 'JWT'])),
                $this->base64(json_encode([
                    'iss' => $key['client_email'],
                    'scope' => 'https://www.googleapis.com/auth/analytics.readonly',
                    'aud' => 'https://oauth2.googleapis.com/token',
                    'iat' => $now,
                    'exp' => $now + 3600,
                ])),
            ];
            if (! openssl_sign(implode('.', $segments), $signature, $key['private_key'], OPENSSL_ALGO_SHA256)) {
                throw new RuntimeException('Could not sign with the GA4 service account key.');
            }
            $segments[] = $this->base64($signature);

            $response = Http::asForm()->timeout(15)->post('https://oauth2.googleapis.com/token', [
                'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
                'assertion' => implode('.', $segments),
            ]);

            return $response->json('access_token')
                ?: throw new RuntimeException('Google refused the service account: '.($response->json('error_description') ?: $response->json('error') ?: 'HTTP '.$response->status()));
        });
    }

    protected function base64(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /** "+12%" style change between two numbers, or null when there is nothing to compare with. */
    public static function change(int|float $now, int|float $before): ?float
    {
        return $before > 0 ? round(($now - $before) / $before * 100, 1) : null;
    }

    /** Arabic names for GA's English labels, falling back to the label itself. */
    public static function label(string $value): string
    {
        return Arr::get([
            'Organic Search' => 'بحث جوجل (مجاني)',
            'Direct' => 'دخول مباشر',
            'Organic Social' => 'سوشيال ميديا',
            'Paid Social' => 'إعلانات سوشيال',
            'Paid Search' => 'إعلانات بحث',
            'Referral' => 'مواقع تانية',
            'Email' => 'إيميل',
            'Unassigned' => 'غير محدد',
            'Organic Maps' => 'خرائط جوجل',
            'Cross-network' => 'إعلانات متعددة',
            'Organic Video' => 'فيديو',
            'mobile' => 'موبايل',
            'desktop' => 'كمبيوتر',
            'tablet' => 'تابلت',
            'new' => 'زوار جداد',
            'returning' => 'زوار راجعين',
            '(not set)' => 'غير معروف',
            '' => 'غير معروف',
            'New Cairo City' => 'القاهرة الجديدة',
            'Egypt' => 'مصر',
            'Saudi Arabia' => 'السعودية',
            'United Arab Emirates' => 'الإمارات',
            'Kuwait' => 'الكويت',
            'Qatar' => 'قطر',
            'Cairo' => 'القاهرة',
            'Giza' => 'الجيزة',
            'Alexandria' => 'الإسكندرية',
        ], $value, $value);
    }
}
