<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Models\User;
use App\Support\LeadSource;
use App\Support\SiteData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The site's WhatsApp buttons open a chat on the site's mobile with a ready message. */
class SiteWhatsappTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_the_general_link_is_wa_me_with_the_ready_message(): void
    {
        Setting::where('group', 'contact')->where('key', 'mobile_intl')->first()->update(['value' => '+20 109 087 3748']);

        $link = SiteData::whatsapp();

        $this->assertStringStartsWith('https://wa.me/201090873748?text=', $link);
        $this->assertSame(SiteData::WHATSAPP_HELLO, rawurldecode(substr($link, strpos($link, '=') + 1)));
        $this->assertStringStartsWith('السلام عليكم،', SiteData::WHATSAPP_HELLO);
        $this->assertSame($link, app(SiteData::class)->contact()['wa']);
    }

    public function test_without_a_mobile_it_falls_back_to_the_whatsapp_url_setting(): void
    {
        Setting::where('group', 'contact')->where('key', 'mobile_intl')->first()->update(['value' => '']);

        $this->assertSame(setting('contact.whatsapp_url'), SiteData::whatsapp());
    }

    public function test_the_privacy_page_links_whatsapp_with_the_message(): void
    {
        $this->get('/privacy-policy')->assertOk()->assertSee('https://wa.me/', false)->assertDontSee('wa.link', false);
    }

    public function test_the_source_lines_reach_the_page_and_the_dashboard_explains_them(): void
    {
        $this->assertSame(LeadSource::WHATSAPP_LINES, app(SiteData::class)->contact()['sourceLines']);
        $this->get('/')->assertOk()->assertSee('sourceLines', false);

        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSee('رسالة الواتساب جاية منين؟')
            ->assertSeeInOrder(['شفت إعلانكم وأنا بدوّر على الكورس', 'إعلانات Google', 'شفت إعلانكم على السوشيال', 'إعلانات Meta']);
    }
}
