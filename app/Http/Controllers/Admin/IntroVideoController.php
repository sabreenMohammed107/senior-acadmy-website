<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\VideoWatch;
use App\Support\GoogleAnalytics;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** How long visitors watched each course's intro video: one tab per course, visit by visit. */
class IntroVideoController extends Controller
{
    public function __invoke(Request $request, string $course = 'devops-diploma'): View
    {
        $days = (int) $request->query('days', 28);
        $days = in_array($days, GoogleAnalytics::PERIODS, true) ? $days : 28;
        $from = now('Africa/Cairo')->startOfDay()->subDays($days - 1)->utc();

        $model = Course::firstWhere('slug', $course);
        $video = VideoWatch::youtubeId($model?->intro_video);

        // The course's present video only: a new video starts its own numbers. Our own views (signed in as admin) are
        // listed, but left out of the numbers.
        $visits = VideoWatch::where('course_id', $model?->id)->where('video', $video)->where('created_at', '>=', $from);
        $public = (clone $visits)->where('is_staff', false);
        $played = (clone $public)->whereNotNull('played_at');

        $opened = (clone $public)->count();
        $plays = (clone $played)->count();
        $duration = (int) (clone $visits)->max('duration');

        return view('admin.intro-videos', [
            'course' => $course,
            'model' => $model,
            'video' => $video,
            'days' => $days,
            'duration' => $duration,
            'stats' => [
                'opened' => $opened,
                'plays' => $plays,
                'average' => (float) (clone $played)->avg('seconds'),
                'total' => (int) (clone $played)->sum('seconds'),
                'completed' => (clone $played)->where('completed', true)->count(),
                'whatsapp' => (clone $played)->whereNotNull('whatsapp_at')->count(),
            ],
            'stops' => $this->stops((clone $played)->get(['last_position', 'completed']), $duration),
            'all' => $request->boolean('all'),
            'visits' => (clone $visits)->when(! $request->boolean('all'), fn ($q) => $q->whereNotNull('played_at'))
                ->with('submission')->latest('id')->paginate(25)->withQueryString(),
        ]);
    }

    /**
     * Where the people who did not finish stopped, in half minutes (whole minutes for a video over 6 minutes).
     *
     * @return list<array{from: int, to: int, count: int}>
     */
    protected function stops($rows, int $duration): array
    {
        if (! $duration) {
            return [];
        }
        $width = $duration > 360 ? 60 : 30;
        $last = intdiv($duration - 1, $width);
        $counts = $rows->where('completed', false)->countBy(fn ($r) => min($last, intdiv((int) $r->last_position, $width)));

        return array_map(fn ($i) => ['from' => $i * $width, 'to' => min($duration, ($i + 1) * $width), 'count' => $counts[$i] ?? 0], range(0, $last));
    }
}
