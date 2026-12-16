<?php

namespace App\Support;

/**
 * Sorts where a visitor came from into a few groups the team reads at a glance: Google Ads, Meta ads, search, social, other sites, direct.
 *
 * It reads both spellings of a source: the site's own (a request's «جاي منين», from leadSource in app.js:
 * "google / cpc / search-courses", "google / ads", "meta / paid / web-leads-dec26", "facebook", "google.com", or nothing)
 * and GA4's sessionSourceMedium ("google / cpc", "meta / paid", "google / organic", "facebook.com / referral", "(direct) / (none)").
 */
class LeadSource
{
    /** group => [label, badge classes] */
    public const GROUPS = [
        'google_ads' => ['إعلانات Google', 'bg-blue-50 text-blue-700'],
        'meta_ads' => ['إعلانات Meta', 'bg-indigo-50 text-indigo-700'],
        'search' => ['بحث جوجل (من غير إعلان)', 'bg-emerald-50 text-emerald-700'],
        'social' => ['سوشيال (من غير إعلان)', 'bg-sky-50 text-sky-700'],
        'other' => ['مواقع تانية', 'bg-amber-50 text-amber-700'],
        'direct' => ['مباشر أو مش معروف', 'bg-zinc-100 text-zinc-600'],
    ];

    /**
     * The line that ends the WhatsApp ready message for each group (app.js adds it when a wa.me link is clicked;
     * SiteData passes these to the page). Natural sentences, no platform names; direct or unknown gets none.
     */
    public const WHATSAPP_LINES = [
        'google_ads' => 'شفت إعلانكم وأنا بدوّر على الكورس',
        'meta_ads' => 'شفت إعلانكم على السوشيال',
        'search' => 'لقيت موقعكم في البحث',
        'social' => 'شفت بوست ليكم',
        'other' => 'وصلت لكم من لينك',
    ];

    public static function group(?string $source): string
    {
        $source = mb_strtolower(trim((string) $source));
        $parts = array_map('trim', explode('/', $source));
        $origin = preg_replace('/^(www|l|lm|m|mobile)\./', '', $parts[0]);
        $medium = $parts[1] ?? '';
        $paid = (bool) preg_match('/^(cpc|ppc|paid|ads?\b|display)/', $medium);

        return match (true) {
            $origin === '' || in_array($origin, ['(direct)', '(not set)', '(data not available)'], true) => 'direct',
            $paid && str_contains($origin, 'google') => 'google_ads',
            $paid && (bool) preg_match('/meta|facebook|\bfb\b|instagram|\big\b/', $origin) => 'meta_ads',
            (bool) preg_match('/^(google|bing|yahoo|duckduckgo|yandex|ecosia)\b/', $origin) => 'search',
            (bool) preg_match('/facebook|\bfb\b|instagram|\big\b|linkedin|lnkd|youtube|youtu\.be|tiktok|t\.co|twitter|x\.com|whatsapp|wa\.me|telegram|t\.me|reddit/', $origin) => 'social',
            default => 'other',
        };
    }

    public static function label(string $group): string
    {
        return self::GROUPS[$group][0] ?? $group;
    }

    public static function badge(string $group): string
    {
        return self::GROUPS[$group][1] ?? 'bg-zinc-100 text-zinc-600';
    }
}
