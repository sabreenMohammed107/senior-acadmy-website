<?php

namespace Tests\Feature;

use App\Models\FormSubmission;
use App\Models\Setting;
use App\Support\MetaConversions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MetaPixelTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private const PIXEL = '1234567890123456';

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutDefer();
        Http::fake(['graph.facebook.com/*' => Http::response(['events_received' => 1])]);
    }

    protected function enable(bool $token = true): void
    {
        Setting::where('group', 'seo')->where('key', 'meta_pixel_id')->first()->update(['value' => self::PIXEL]);
        config(['services.meta.capi_token' => $token ? 'test-token' : null]);
    }

    public function test_pixel_and_domain_tag_load_only_when_set(): void
    {
        $this->get('/')->assertOk()->assertDontSee('fbevents.js', false)->assertDontSee('facebook-domain-verification', false);

        $this->enable();
        Setting::where('group', 'seo')->where('key', 'meta_domain_verification')->first()->update(['value' => 'abc123def456ghi789']);

        $this->get('/courses/aws-pro')->assertOk()
            ->assertSee('connect.facebook.net/en_US/fbevents.js', false)
            ->assertSee("fbq('init', \"".self::PIXEL.'")', false)
            ->assertSee('<meta name="facebook-domain-verification" content="abc123def456ghi789">', false);
    }

    public function test_a_wrong_pixel_id_loads_nothing(): void
    {
        Setting::where('group', 'seo')->where('key', 'meta_pixel_id')->first()->update(['value' => '<script>']);

        $this->get('/')->assertOk()->assertDontSee('fbevents.js', false);
    }

    public function test_a_course_lead_is_sent_to_the_conversions_api_with_the_pixel_event_id(): void
    {
        $this->enable();

        $this->withCredentials()->withUnencryptedCookie('_fbp', 'fb.1.1700000000000.123456789')
            ->postJson('/forms/enrollment', [
                'name' => 'Ahmed Ali', 'phone' => '0101 234 5678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل', 'course' => 'aws-pro', 'mode' => 'live',
                'event_id' => 'abc-123-def-456', 'page' => '/courses/aws-pro',
            ])->assertOk();

        $this->assertArrayNotHasKey('event_id', FormSubmission::sole()->data);

        Http::assertSent(function (ClientRequest $r) {
            $e = $r['data'][0];

            return str_starts_with($r->url(), 'https://graph.facebook.com/v24.0/'.self::PIXEL.'/events?access_token=test-token')
                && $e['event_name'] === 'Lead'
                && $e['event_id'] === 'abc-123-def-456'
                && $e['action_source'] === 'website'
                && $e['event_source_url'] === url('/courses/aws-pro')
                && $e['user_data']['ph'] === hash('sha256', '201012345678')
                && $e['user_data']['fn'] === hash('sha256', 'ahmed')
                && $e['user_data']['ln'] === hash('sha256', 'ali')
                && $e['user_data']['fbp'] === 'fb.1.1700000000000.123456789'
                && $e['custom_data']['content_ids'] === ['aws-pro']
                && $e['custom_data']['content_category'] === 'enrollment';
        });
    }

    public function test_nothing_is_sent_without_the_token_or_for_forms_that_are_not_leads(): void
    {
        $this->enable(token: false);
        $this->postJson('/forms/syllabus', ['name' => 'Ahmed', 'phone' => '01012345678', 'study' => 'هندسة القاهرة', 'current_job' => 'لا أعمل', 'course' => 'aws-pro'])->assertOk();
        Http::assertNothingSent();

        $this->enable();
        $this->postJson('/forms/testimonial', [
            'name' => 'Ahmed', 'course' => 'aws-pro', 'study' => 'هندسة القاهرة', 'job' => 'لا أعمل', 'text' => str_repeat('كورس ممتاز ', 5), 'consent' => '1',
        ])->assertOk();
        Http::assertNothingSent();
    }

    public function test_a_whatsapp_click_is_a_contact_event_and_saves_nothing(): void
    {
        $this->enable();

        $this->post('/forms/contact', ['event_id' => 'wa-click-0001', 'course' => 'devops-workshop', 'page' => '/courses/devops-workshop'])
            ->assertNoContent();

        $this->assertSame(0, FormSubmission::count());
        Http::assertSent(fn (ClientRequest $r) => $r['data'][0]['event_name'] === 'Contact'
            && $r['data'][0]['event_id'] === 'wa-click-0001'
            && $r['data'][0]['custom_data']['content_ids'] === ['devops-workshop']);
    }

    public function test_phone_numbers_get_the_egypt_country_code(): void
    {
        $this->assertSame('201012345678', MetaConversions::phone('01012345678'));
        $this->assertSame('201012345678', MetaConversions::phone('+20 101 234 5678'));
        $this->assertSame('966501234567', MetaConversions::phone('00966501234567'));
        $this->assertNull(MetaConversions::phone('123'));
    }
}
