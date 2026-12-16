<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Support\GoogleAnalytics;
use App\Support\LeadSource;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/** The dashboard's GA4 page: periods, the hour-by-hour chart and the WhatsApp clicks, from a faked Data API. */
class AdminAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $key;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->create(['is_admin' => true]));

        $this->key = tempnam(sys_get_temp_dir(), 'ga4');
        config(['services.ga4.credentials' => $this->key]);
        Setting::updateOrCreate(['group' => 'seo', 'key' => 'ga4_property_id'], ['value' => '123456']);
        Cache::flush();
        Cache::forever('ga4.token.'.md5($this->key), 'test-token'); // no real Google sign-in

        Http::fake(['analyticsdata.googleapis.com/*' => Http::sequence()
            ->push(['reports' => [
                $this->report([], ['activeUsers', 'newUsers', 'sessions', 'screenPageViews', 'engagementRate', 'averageSessionDuration', 'keyEvents'], [[[], [10, 8, 12, 30, 0.5, 65, 2]]]),
                $this->report(['hour'], ['activeUsers', 'sessions'], [[['00'], [1, 1]], [['13'], [7, 9]]]),
                $this->report(['sessionDefaultChannelGroup'], ['sessions', 'activeUsers'], []),
                $this->report(['sessionSourceMedium'], ['sessions'], []),
                $this->report(['pagePath'], ['screenPageViews', 'activeUsers'], []),
            ]])
            ->push(['reports' => [
                $this->report(['deviceCategory'], ['activeUsers'], []),
                $this->report(['city'], ['activeUsers'], []),
                $this->report(['country'], ['activeUsers'], []),
                $this->report(['eventName'], ['eventCount'], []),
                $this->report(['newVsReturning'], ['activeUsers'], []),
            ]])
            ->push(['reports' => [
                $this->report(['dateRange'], ['eventCount', 'totalUsers'], [[['date_range_0'], [9, 6]], [['date_range_1'], [3, 2]]]),
                $this->report(['pagePath'], ['eventCount', 'totalUsers'], [[['/courses/devops'], [5, 4]]]),
                $this->report(['sessionSourceMedium'], ['eventCount', 'totalUsers'], [[['facebook / paid'], [4, 3]]]),
                $this->report(['sessionSourceMedium'], ['sessions'], [[['google / cpc'], [45]], [['meta / paid'], [900]], [['(direct) / (none)'], [70]]]),
                $this->report(['sessionSourceMedium', 'eventName'], ['eventCount'], [
                    [['meta / paid', 'booking_submit'], [8]], [['meta / paid', 'whatsapp_click'], [50]], [['google / cpc', 'whatsapp_click'], [1]],
                ]),
            ]]),
        ]);
    }

    protected function tearDown(): void
    {
        @unlink($this->key);
        parent::tearDown();
    }

    /** A Data API report: $rows are [[dimension values], [metric values]]. */
    protected function report(array $dims, array $mets, array $rows): array
    {
        return [
            'dimensionHeaders' => array_map(fn ($d) => ['name' => $d], $dims),
            'metricHeaders' => array_map(fn ($m) => ['name' => $m, 'type' => in_array($m, ['engagementRate', 'averageSessionDuration']) ? 'TYPE_FLOAT' : 'TYPE_INTEGER'], $mets),
            'rows' => array_map(fn ($r) => [
                'dimensionValues' => array_map(fn ($v) => ['value' => $v], $r[0]),
                'metricValues' => array_map(fn ($v) => ['value' => (string) $v], $r[1]),
            ], $rows),
        ];
    }

    public function test_today_labels_every_hour_and_counts_whatsapp_clicks(): void
    {
        $this->travelTo(now('Africa/Cairo')->setTime(15, 20));

        $this->get(route('admin.analytics.index', ['days' => 1]))
            ->assertOk()
            ->assertSee('آخر 3 أيام')
            ->assertSee('12ص') // midnight
            ->assertSee('1م')  // the 13:00 bar
            ->assertSee('3م')  // now
            ->assertSee('من 1م لـ 2م') // the busiest hour
            ->assertSee('الضغط على الواتساب من الموقع')
            ->assertSee('عدد الناس اللي ضغطوا')
            ->assertSee('/courses/devops')
            ->assertSee('facebook / paid')
            ->assertSee('الطلبات حسب المصدر')
            ->assertSeeInOrder(['إعلانات Meta', '900', '8', '50', 'إعلانات Google', '45', '0', '1', 'مباشر أو مش معروف', '70']);

        Http::assertSent(fn ($r) => str_contains(json_encode($r->data()), 'whatsapp_click'));
    }

    public function test_three_days_is_a_period(): void
    {
        $this->assertContains(3, GoogleAnalytics::PERIODS);
        $this->assertSame('آخر 3 أيام', GoogleAnalytics::periodLabel(3));
        $this->assertSame('آخر 28 يوم', GoogleAnalytics::periodLabel(28));
        $this->assertSame('12م', GoogleAnalytics::hourLabel(12));
        $this->assertSame('11م', GoogleAnalytics::hourLabel(23));
    }

    public function test_sources_are_sorted_into_groups(): void
    {
        foreach ([
            'google / cpc / search-courses' => 'google_ads', 'google / ads' => 'google_ads', 'google / cpc' => 'google_ads',
            'meta / paid / web-leads-dec26' => 'meta_ads', 'facebook / paid' => 'meta_ads', 'ig / cpc' => 'meta_ads',
            'google.com' => 'search', 'google / organic' => 'search', 'bing / organic' => 'search',
            'facebook' => 'social', 'lm.facebook.com / referral' => 'social', 'linkedin.com' => 'social',
            'wuzzuf.net' => 'other', '' => 'direct', '(direct) / (none)' => 'direct', '(not set)' => 'direct',
        ] as $source => $group) {
            $this->assertSame($group, LeadSource::group($source), $source);
        }
    }
}
