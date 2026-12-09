<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * Meta Pixel + Conversions API.
 *
 * The browser pixel (site layout) and this class send the same event with the same event_id, so Meta counts it once
 * and still gets it when an ad blocker stops the pixel. The pixel ID is a setting (الإعدادات ← التتبع); the access
 * token is META_CAPI_TOKEN in the server's .env. Without both, nothing is sent from the server.
 */
class MetaConversions
{
    /** The pixel ID from the settings, or null when it is empty or not a pixel ID. */
    public static function pixelId(): ?string
    {
        $id = trim((string) setting('seo.meta_pixel_id'));

        return preg_match('/^\d{10,20}$/', $id) ? $id : null;
    }

    public function enabled(): bool
    {
        return self::pixelId() !== null && filled(config('services.meta.capi_token'));
    }

    /**
     * Sends one website event after the response has gone to the visitor, so a slow or failed call never holds up the page.
     *
     * @param  array{name?: ?string, email?: ?string, phone?: ?string}  $person
     * @param  array<string, mixed>  $custom
     */
    public function send(Request $request, string $event, ?string $eventId, array $person = [], array $custom = []): void
    {
        if (! $this->enabled()) {
            return;
        }

        $payload = ['data' => [array_filter([
            'event_name' => $event,
            'event_time' => time(),
            'event_id' => $eventId,
            'action_source' => 'website',
            'event_source_url' => $this->sourceUrl($request),
            'user_data' => $this->userData($request, $person),
            'custom_data' => array_filter($custom, fn ($v) => $v !== null && $v !== [] && $v !== '') ?: null,
        ], fn ($v) => $v !== null)]];

        if ($code = config('services.meta.test_event_code')) {
            $payload['test_event_code'] = $code;
        }

        $url = sprintf('https://graph.facebook.com/%s/%s/events', config('services.meta.graph_version'), self::pixelId());
        $token = (string) config('services.meta.capi_token');

        defer(function () use ($url, $token, $payload, $event) {
            try {
                $res = Http::timeout(5)->asJson()->post($url.'?access_token='.urlencode($token), $payload);
                if ($res->failed()) {
                    Log::warning('Meta CAPI: '.$event.' was refused', ['status' => $res->status(), 'error' => $res->json('error.message')]);
                }
            } catch (Throwable $e) {
                Log::warning('Meta CAPI: '.$event.' was not sent', ['error' => $e->getMessage()]);
            }
        });
    }

    /** A client event_id: letters, digits, dashes and underscores only, else none. */
    public static function eventId(mixed $id): ?string
    {
        return is_string($id) && preg_match('/^[A-Za-z0-9_-]{8,64}$/', $id) ? $id : null;
    }

    /**
     * Who did it, for Meta to match the event to an account: personal data hashed (SHA-256) as Meta requires,
     * plus the IP, browser and the _fbp / _fbc cookies the pixel set.
     *
     * @param  array{name?: ?string, email?: ?string, phone?: ?string}  $person
     * @return array<string, mixed>
     */
    protected function userData(Request $request, array $person): array
    {
        $hash = fn (?string $v) => filled($v) ? hash('sha256', $v) : null;
        $words = preg_split('/\s+/u', Str::lower(trim((string) ($person['name'] ?? ''))), -1, PREG_SPLIT_NO_EMPTY);

        return array_filter([
            'em' => $hash(Str::lower(trim((string) ($person['email'] ?? '')))),
            'ph' => $hash(self::phone($person['phone'] ?? null)),
            'fn' => $hash($words[0] ?? null),
            'ln' => count($words) > 1 ? $hash(end($words)) : null,
            'country' => $hash('eg'),
            'client_ip_address' => $request->ip(),
            'client_user_agent' => $request->userAgent(),
            'fbp' => $this->cookie($request, '_fbp'),
            'fbc' => $this->cookie($request, '_fbc'),
        ]);
    }

    /** A phone number in Meta's format: digits only with the country code (01012345678 -> 201012345678). */
    public static function phone(?string $phone): ?string
    {
        $d = preg_replace('/\D/', '', (string) $phone);
        if (str_starts_with($d, '00')) {
            $d = substr($d, 2);
        }
        if (preg_match('/^01\d{9}$/', $d)) {
            $d = '2'.$d;
        }

        return strlen($d) >= 8 ? $d : null;
    }

    protected function cookie(Request $request, string $name): ?string
    {
        $v = $request->cookies->get($name);

        return is_string($v) && preg_match('/^fb\.\d\.\d+\.[\w.-]+$/', $v) ? $v : null;
    }

    /** The page the event happened on: the form's own path, else the referring page of this site. */
    protected function sourceUrl(Request $request): string
    {
        $page = $request->input('page');
        if (is_string($page) && preg_match('#^/(?!/)\S*$#', $page)) {
            return url($page);
        }
        $ref = (string) $request->headers->get('referer');

        return str_starts_with($ref, url('/')) ? $ref : url('/');
    }
}
