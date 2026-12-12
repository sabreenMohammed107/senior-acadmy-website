<?php

namespace Tests\Feature;

use App\Models\Setting;
use App\Support\SiteData;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** The site's WhatsApp buttons open a chat with a ready message that says it came from the website. */
class SiteWhatsappTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_the_general_link_is_wa_me_with_the_website_message(): void
    {
        Setting::where('group', 'contact')->where('key', 'mobile_intl')->first()->update(['value' => '+20 109 087 3748']);

        $link = SiteData::whatsapp();

        $this->assertStringStartsWith('https://wa.me/201090873748?text=', $link);
        $this->assertSame(SiteData::WHATSAPP_HELLO, rawurldecode(substr($link, strpos($link, '=') + 1)));
        $this->assertStringContainsString('موقع', SiteData::WHATSAPP_HELLO);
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
}
