<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use App\Support\Xlsx;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

/**
 * People who subscribed to the newsletter from the site footer or the jobs page.
 */
class SubscriberController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.subscribers.index', [
            'subscribers' => $this->query($request)->latest()->paginate(50)->withQueryString(),
            'topics' => NewsletterSubscriber::topicLabels(),
            'counts' => [
                'active' => NewsletterSubscriber::active()->count(),
                'all' => NewsletterSubscriber::count(),
            ],
        ]);
    }

    /** Stop or resume sending to this subscriber. */
    public function toggle(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $subscriber->update(['unsubscribed_at' => $subscriber->unsubscribed_at ? null : now()]);

        return back()->with('status', $subscriber->unsubscribed_at ? 'اتلغى اشتراكه.' : 'اشتراكه رجع.');
    }

    public function destroy(NewsletterSubscriber $subscriber): RedirectResponse
    {
        $subscriber->delete();

        return back()->with('status', 'اتمسح المشترك.');
    }

    public function export(Request $request): Response
    {
        $topics = NewsletterSubscriber::topicLabels();
        $rows = $this->query($request)->latest()->get()->map(fn (NewsletterSubscriber $s) => [
            $s->email,
            implode('، ', array_map(fn ($t) => $topics[$t] ?? $t, $s->topics ?? [])),
            implode('، ', $s->job_roles ?? []),
            NewsletterSubscriber::SOURCES[$s->source] ?? $s->source,
            $s->unsubscribed_at ? 'ملغي' : 'مشترك',
            $s->created_at,
            $s->unsubscribed_at,
        ]);

        return Xlsx::download('senior-newsletter-'.local_time(now())->format('Y-m-d').'.xlsx',
            ['الإيميل', 'المواضيع', 'مجالات الوظائف', 'اشترك من', 'الحالة', 'تاريخ الاشتراك', 'تاريخ الإلغاء'], $rows);
    }

    /** @return Builder<NewsletterSubscriber> */
    protected function query(Request $request): Builder
    {
        $query = NewsletterSubscriber::query();

        if (($term = trim((string) $request->query('q'))) !== '') {
            $query->where('email', 'like', "%{$term}%");
        }
        if (filled($topic = $request->query('topic'))) {
            $query->whereJsonContains('topics', $topic);
        }
        if (filled($source = $request->query('source'))) {
            $query->where('source', $source);
        }
        match ($request->query('state', 'active')) {
            'active' => $query->whereNull('unsubscribed_at'),
            'unsubscribed' => $query->whereNotNull('unsubscribed_at'),
            default => null,
        };

        return $query;
    }
}
