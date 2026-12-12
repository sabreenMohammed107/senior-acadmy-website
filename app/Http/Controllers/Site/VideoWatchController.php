<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\VideoWatch;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

/** Saves how long a visit watched a course's intro video, sent by the page with navigator.sendBeacon (watchIntro in app.js). */
class VideoWatchController extends Controller
{
    /** No intro video is longer than this; anything above it is not a real report. */
    private const LONGEST = 3 * 3600;

    public function __invoke(Request $request): Response
    {
        $in = $request->validate([
            'visit' => ['required', 'string', 'regex:'.VideoWatch::ID],
            'visitor' => ['required', 'string', 'regex:'.VideoWatch::ID],
            'course' => ['required', 'string', 'in:'.implode(',', array_keys(VideoWatch::COURSES))],
            'video' => ['required', 'string', 'max:20'],
            'seconds' => ['required', 'integer', 'min:0', 'max:'.self::LONGEST],
            'seen' => ['required', 'integer', 'min:0', 'max:'.self::LONGEST],
            'position' => ['required', 'integer', 'min:0', 'max:'.self::LONGEST],
            'duration' => ['required', 'integer', 'min:0', 'max:'.self::LONGEST],
            'played' => ['required', 'boolean'],
            'whatsapp' => ['required', 'boolean'],
            'source' => ['nullable', 'string'],
        ]);

        $agent = (string) $request->userAgent();
        $course = Course::firstWhere('slug', $in['course']);

        // Only the course's own intro video, and no crawlers.
        if (! $course || VideoWatch::youtubeId($course->intro_video) !== $in['video'] || preg_match('/bot|crawl|spider|lighthouse|headless/i', $agent)) {
            return response()->noContent();
        }

        $watch = VideoWatch::createOrFirst(
            ['visit' => $in['visit'], 'course_id' => $course->id, 'video' => $in['video']],
            [
                'visitor' => $in['visitor'],
                'source' => Str::limit(trim((string) ($in['source'] ?? '')), 120, '') ?: null,
                'device' => preg_match('/ipad|tablet/i', $agent) ? 'tablet' : (preg_match('/mobi|android|iphone/i', $agent) ? 'mobile' : 'desktop'),
                'is_staff' => (bool) $request->user()?->is_admin,
            ],
        );

        // Reports can arrive out of order: totals only grow, and the stop point is the one of the latest report.
        $duration = max((int) $watch->duration, (int) $in['duration']);
        $seen = min($duration, max((int) $watch->seen, (int) $in['seen']));
        $watch->fill([
            'duration' => $duration,
            'seen' => $seen,
            'last_position' => $in['seconds'] >= (int) $watch->seconds ? min($duration, (int) $in['position']) : $watch->last_position,
            'seconds' => max((int) $watch->seconds, (int) $in['seconds']),
            'completed' => $duration > 0 && $seen >= $duration * VideoWatch::COMPLETE,
            'played_at' => $watch->played_at ?? ($in['played'] ? now() : null),
            'whatsapp_at' => $watch->whatsapp_at ?? ($in['whatsapp'] ? now() : null),
        ])->save();

        return response()->noContent();
    }
}
