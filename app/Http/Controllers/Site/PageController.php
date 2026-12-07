<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\GalleryItem;
use App\Models\Page;
use App\Models\Partner;
use App\Models\TimelineEvent;
use App\Models\Trainer;
use App\Support\SiteData;
use Illuminate\View\View;

/**
 * The public pages. Each view is the static page's markup; the data its scripts
 * read (window.SD, PROOF, SITE and PAGE) is built from the database.
 */
class PageController extends Controller
{
    public function __construct(protected SiteData $data) {}

    public function home(): View
    {
        return $this->page('home', 'home', 'home', $this->data->homePage());
    }

    public function courses(): View
    {
        return $this->page('courses', 'courses', 'courses', $this->data->coursesPage());
    }

    public function about(): View
    {
        return $this->page('about', 'about', 'about', $this->data->aboutPage(), [
            'timeline' => TimelineEvent::orderBy('sort_order')->get(),
            'trainers' => Trainer::where('is_active', true)->orderBy('sort_order')->get(),
            'partners' => Partner::where('is_active', true)->orderBy('sort_order')->get(),
            'gallery' => GalleryItem::where('is_active', true)
                ->whereHas('album', fn ($q) => $q->where('collection', 'about'))->orderBy('sort_order')->get(),
        ]);
    }

    public function testimonials(): View
    {
        return $this->page('testimonials', 'testimonials', 'testimonials', $this->data->testimonialsPage());
    }

    public function blog(): View
    {
        return $this->page('blog', 'blog', 'blog');
    }

    public function jobs(): View
    {
        return $this->page('jobs', 'jobs', 'jobs');
    }

    public function instructor(): View
    {
        return $this->page('instructor', 'instructor', 'instructor', $this->data->instructorPage());
    }

    public function jobSeeker(): View
    {
        return $this->page('job-seeker', 'job-seeker', 'seeker', $this->data->jobSeekerPage());
    }

    public function login(): View
    {
        return $this->page('login', 'login', 'login');
    }

    /** Share link for the DevOps diploma: its own preview meta, then on to the course page. */
    public function devopsDiploma(): View
    {
        return view('site.pages.devops-diploma', ['page' => Page::firstWhere('key', 'devops-diploma')]);
    }

    protected function page(string $key, string $view, string $bodyPage, ?array $pageData = null, array $extra = []): View
    {
        return view('site.pages.'.$view, $extra + [
            'page' => Page::firstWhere('key', $key),
            'bodyPage' => $bodyPage,
            'site' => $this->data->site(),
            'sd' => $this->data->sd(),
            'proof' => $this->data->proof(),
            'courses' => $this->data->courses(),
            'pageData' => $pageData,
        ]);
    }
}
