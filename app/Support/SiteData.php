<?php

namespace App\Support;

use App\Models\Client;
use App\Models\Cohort;
use App\Models\Course;
use App\Models\CourseCategory;
use App\Models\FeatureItem;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use App\Models\JobPost;
use App\Models\JobRole;
use App\Models\RecordedCourse;
use App\Models\SocialPost;
use App\Models\SuccessStory;
use App\Models\Testimonial;
use App\Models\Trainer;
use App\Models\Video;
use App\Models\VideoWatch;
use Illuminate\Support\Collection;

/**
 * Builds the data objects the front-end scripts read (window.SD and window.PROOF)
 * from the database, in the same shape the static site's data.js and proof.js had.
 */
class SiteData
{
    /** The ready message of the site's general WhatsApp buttons (the floating one, footer, contact section). */
    public const WHATSAPP_HELLO = 'السلام عليكم، عايز أستفسر عن كورسات Senior Academy';

    /**
     * A wa.me link to the site's mobile with a ready message. The site links here rather than to the
     * contact.whatsapp_url setting (a wa.link short link), which cannot carry a message of its own.
     */
    public static function whatsapp(string $text = self::WHATSAPP_HELLO): string
    {
        $digits = preg_replace('/\D/', '', (string) setting('contact.mobile_intl'));

        return $digits !== '' ? 'https://wa.me/'.$digits.'?text='.rawurlencode($text) : (string) setting('contact.whatsapp_url');
    }

    protected ?Collection $courses = null;

    /** window.SD */
    public function sd(): array
    {
        $stories = $this->stories();

        return [
            'clients' => Client::where('is_active', true)->orderBy('sort_order')->get()
                ->map(fn ($c) => ['src' => media_url($c->logo), 'name' => $c->name])->all(),
            'cats' => ['all' => setting('general.categories_all_label', 'كل المسارات')]
                + CourseCategory::orderBy('sort_order')->pluck('name', 'key')->all(),
            'courses' => $this->courses()->map(fn (Course $c) => $this->course($c))->values()->all(),
            'stories' => $stories,
            'hireCos' => collect($stories)->pluck('co')->filter()->unique()->values()->all(),
            'testimonials' => $this->testimonials(),
            'why' => $this->features('why'),
            'promoVideo' => (string) setting('general.promo_video', ''),
            'videos' => Video::where('section', 'home')->where('is_active', true)->orderBy('sort_order')->get()
                ->map(fn ($v) => [
                    'title' => $v->title, 'dur' => (string) $v->duration, 'icon' => $v->icon, 'kind' => $v->kind,
                    'url' => (string) $v->url, 'poster' => $v->poster ? media_url($v->poster) : '',
                ])->all(),
            'techVideos' => Video::where('section', 'library')->where('is_active', true)->orderBy('sort_order')->get()
                ->map(fn ($v) => [
                    'topic' => $v->topic, 'level' => $v->level, 'dur' => $v->duration, 'icon' => $v->icon,
                    'url' => (string) $v->url, 'title' => $v->title, 'desc' => $v->description,
                ])->all(),
            'galCats' => GalleryAlbum::where('collection', 'home')->orderBy('sort_order')->pluck('name', 'key')->all(),
            'gallery' => $this->gallery('home')->map(fn (GalleryItem $g) => array_filter([
                'cat' => $g->album->key,
                'img' => $g->image ? media_url($g->image) : null,
                'title' => $g->title,
                'sub' => $g->subtitle,
                'icon' => $g->icon,
            ], fn ($v) => $v !== null))->values()->all(),
            'trainers' => Trainer::where('is_active', true)->orderBy('sort_order')->get()
                ->map(fn ($t) => array_filter([
                    'name' => $t->name, 'role' => $t->role, 'tags' => $t->tags ?? [],
                    'img' => $t->image ? media_url($t->image) : null,
                ], fn ($v) => $v !== null))->all(),
            'jobRoles' => JobRole::orderBy('sort_order')->get()->map(fn ($r) => ['name' => $r->name, 'icon' => $r->icon])->all(),
            'jobs' => JobPost::with('role')->where('is_published', true)->orderByDesc('published_at')->orderBy('id')->get()
                ->map(fn ($j) => [
                    'id' => $j->slug, 'role' => $j->role?->name, 'title' => $j->title, 'co' => $j->company,
                    'city' => $j->city, 'mode' => $j->mode, 'level' => $j->level, 'type' => $j->type,
                    'date' => $j->published_at?->format('Y-m-d'), 'excerpt' => $j->excerpt,
                    'body' => $j->body ?? [], 'reqs' => $j->requirements ?? [], 'tags' => $j->tags ?? [],
                    'img' => $j->image ? media_url($j->image) : '', 'url' => (string) $j->apply_url,
                ])->all(),
            'contact' => $this->contact(),
            'gamal' => $this->leadInstructor(),
            'why13' => $this->features('why13'),
            'verify' => $this->features('verify'),
            'schedule' => $this->schedule(),
        ];
    }

    /** window.SITE: header, footer and shared labels, all from settings. */
    public function site(): array
    {
        $contact = $this->contact();
        $social = [
            ['name' => 'Facebook', 'icon' => 'fb', 'url' => setting('social.facebook')],
            ['name' => 'Instagram', 'icon' => 'ig', 'url' => setting('social.instagram')],
            ['name' => 'LinkedIn', 'icon' => 'li', 'url' => setting('social.linkedin')],
            ['name' => 'YouTube', 'icon' => 'yt', 'url' => setting('social.youtube')],
            ['name' => 'TikTok', 'icon' => 'tt', 'url' => setting('social.tiktok')],
            ['name' => 'WhatsApp', 'icon' => 'wa', 'url' => $contact['wa']],
            ['name' => 'Website', 'icon' => 'globe', 'url' => setting('social.website') ?: $contact['web']],
        ];

        return [
            'name' => setting('general.site_name', 'Senior Academy'),
            'tagline' => setting('general.tagline'),
            'logoWhite' => media_url(setting('general.logo_white')),
            'logoDark' => media_url(setting('general.logo_dark')),
            'mark' => media_url(setting('general.mark')),
            'home' => url('/'),
            'login' => ['url' => url('/login'), 'label' => setting('general.login_label', 'دخول الطلاب')],
            'nav' => $this->nav(),
            'more' => setting('navigation.more', []),
            'fbLabel' => setting('contact.facebook_label'),
            'social' => array_values(array_filter($social, fn ($x) => filled($x['url']))),
            'footer' => [
                'description' => setting('footer.description'),
                'academy' => setting('footer.academy_links', []),
                'tracks' => $this->footerTracks(),
                'addressShort' => setting('contact.address_short'),
                'nlTitle' => setting('footer.newsletter_title'),
                'nlSubtitle' => setting('footer.newsletter_subtitle'),
                'nlQuestion' => setting('footer.newsletter_question'),
                'nlTopics' => setting('footer.newsletter_topics', []),
                'waCta' => setting('footer.whatsapp_cta'),
                'copyright' => setting('general.copyright'),
                'copyrightNote' => setting('general.copyright_note'),
            ],
            'discount' => [
                'returning' => (int) setting('schedule.returning_discount', 20),
                'recorded' => (int) setting('schedule.recorded_discount', 20),
            ],
        ];
    }

    /** The main menu; the scholarships page joins it, after the courses, while it is switched on. */
    protected function nav(): array
    {
        $nav = setting('navigation.main', []);
        if (! Scholarships::published() || collect($nav)->contains('url', '/scholarships')) {
            return $nav;
        }
        $at = collect($nav)->search(fn ($n) => ($n['url'] ?? '') === '/courses');
        array_splice($nav, $at === false ? count($nav) : $at + 1, 0, [['url' => '/scholarships', 'label' => Scholarships::NAME, 'key' => 'scholarships']]);

        return $nav;
    }

    /** The footer's courses column; the scholarships page opens it while it is switched on. */
    protected function footerTracks(): array
    {
        $links = setting('footer.track_links', []);
        if (! Scholarships::published() || collect($links)->contains('url', '/scholarships')) {
            return $links;
        }

        return [['url' => '/scholarships', 'label' => Scholarships::NAME, 'icon' => 'award'], ...$links];
    }

    /* ---------- window.PAGE: data a page's own script reads ---------- */

    public function homePage(): array
    {
        return [
            'next' => FeatureItem::where('group', 'home_next')->where('is_active', true)->orderBy('sort_order')->get()
                ->map(fn ($f) => [$f->link, $f->icon, $f->title, $f->body, $f->link_label])->all(),
        ];
    }

    public function coursesPage(): array
    {
        // The 6 program cards, keyed by their short key (dv, aw, ...), in card order.
        $programs = Course::whereNotNull('program_key')->orderBy('card_number')->get()
            ->mapWithKeys(fn (Course $c) => [$c->program_key => [
                'id' => $c->slug, 'n' => $c->card_number, 'tag' => $c->card_tag, 't' => $c->card_title,
                's' => $c->short_name, 'd' => $c->card_description, 'f' => $c->card_fit,
                'k' => $c->card_stats ?? [], 'pc' => $c->card_color, 'step' => $c->path_step,
            ]]);

        return ['programs' => $programs->all()];
    }

    public function aboutPage(): array
    {
        return [];
    }

    public function testimonialsPage(): array
    {
        return [
            'tags' => (object) setting('testimonials.tag_labels', []),
            'types' => (object) setting('testimonials.type_labels', []),
            'albums' => (object) GalleryAlbum::where('collection', 'proof')->orderBy('sort_order')->pluck('name', 'key')->all(),
        ];
    }

    public function instructorPage(): array
    {
        return [
            'perks' => $this->features('instructor_perks'),
            'steps' => $this->features('instructor_steps'),
            'topics' => setting('forms.instructor_topics', []),
        ];
    }

    public function jobSeekerPage(): array
    {
        return [
            'perks' => $this->features('seeker_perks'),
            'steps' => $this->features('seeker_steps'),
            'skills' => setting('forms.seeker_skills', []),
        ];
    }

    /** window.PROOF */
    public function proof(): array
    {
        $slugs = $this->courses()->pluck('slug', 'id');

        return [
            'generated' => now()->toDateString(),
            'feedback' => Testimonial::where('is_published', true)->orderBy('sort_order')->get()
                ->map(fn (Testimonial $t) => array_filter([
                    'name' => $t->name, 'role' => $t->role, 'course' => $slugs[$t->course_id] ?? null,
                    'type' => $t->type, 'stars' => $t->stars, 'text' => $t->text,
                    'date' => $t->date, 'cohort' => $t->cohort,
                    'proof' => $t->screenshot ? media_url($t->screenshot) : $t->proof_url,
                    'source' => $t->source, 'photo' => $t->photo ? media_url($t->photo) : null,
                    'instructor' => $t->instructor, 'tags' => $t->tags,
                ], fn ($v) => $v !== null && $v !== ''))->values()->all(),
            'hires' => SuccessStory::where('is_published', true)->orderBy('sort_order')->get()
                ->map(fn (SuccessStory $s) => array_filter([
                    'name' => $s->name, 'title' => $s->title, 'company' => $s->company,
                    'course' => $slugs[$s->course_id] ?? null, 'date' => $s->date, 'cohort' => $s->cohort,
                    'linkedin' => $s->linkedin, 'proof' => $s->proof ? media_url($s->proof) : null,
                    'photo' => $s->photo ? media_url($s->photo) : null,
                    'logo' => $s->logo ? media_url($s->logo) : null, 'before' => $s->before, 'months' => $s->months,
                    'featured' => $s->is_featured ?: null, 'why' => $s->why, 'journey' => $s->journey,
                    'project' => $s->project, 'interview' => $s->interview, 'quote' => $s->quote,
                ], fn ($v) => $v !== null && $v !== ''))->values()->all(),
            'gallery' => $this->gallery('proof')->map(fn (GalleryItem $g) => array_filter([
                'img' => $g->thumb
                    ? ['t' => media_url($g->thumb), 'f' => media_url($g->full ?: $g->image), 'w' => $g->width, 'h' => $g->height]
                    : media_url($g->image),
                'album' => $g->album->key,
                'caption' => $g->title,
                'date' => $g->date,
                'cohort' => $g->cohort,
            ], fn ($v) => $v !== null && $v !== ''))->values()->all(),
            'videos' => Video::where('section', 'proof')->where('is_active', true)->orderBy('sort_order')->get()
                ->map(fn ($v) => array_filter([
                    'title' => $v->title, 'name' => $v->student_name, 'course' => $slugs[$v->course_id] ?? null, 'duration' => $v->duration,
                    'url' => $v->url, 'poster' => $v->poster ? media_url($v->poster) : null,
                ], fn ($x) => $x !== null && $x !== ''))->values()->all(),
        ];
    }

    /** Listed courses with every relation the pages use, in display order. */
    public function courses(): Collection
    {
        return $this->courses ??= Course::with(['category', 'modules', 'stages', 'phases', 'levels', 'projects', 'videos', 'highlights', 'faqs'])
            ->where('is_active', true)->orderBy('sort_order')->get();
    }

    /** One listed course with everything its page says, for the markup crawlers read (CourseText). */
    public function courseText(string $slug): array
    {
        $lead = Trainer::where('is_active', true)->orderBy('sort_order')->first();

        return [
            'course' => $this->course($this->courses()->firstWhere('slug', $slug)),
            'schedule' => $this->schedule(),
            'lead' => ['name' => $lead?->name, 'title' => $this->leadInstructor()['title'] ?: $lead?->role, 'years' => $this->leadInstructor()['years']],
            'reviews' => array_values(array_filter($this->testimonials(), fn ($t) => $t['course'] === $slug)),
            'contact' => $this->contact(),
        ];
    }

    protected function course(Course $c): array
    {
        $out = [
            'id' => $c->slug,
            'cat' => $c->category?->key,
            'icon' => $c->icon,
            'title' => $c->title,
            'en' => $c->title_en,
            'level' => $c->level,
            'weeks' => $c->weeks,
            'hours' => $c->hours,
            'lectures' => $c->lectures,
            'mode' => $c->mode,
            'days' => (string) $c->days,
            'time' => (string) $c->time,
            'starts' => $c->starts ?? [],
            'seats' => $c->seats,
            'desc' => $c->description,
            'tools' => $c->tools ?? [],
            'modules' => $c->modules->map(fn ($m) => array_values(array_filter([$m->title, $m->body, $m->lab], fn ($v) => $v !== null)))->all(),
            'project' => $c->project,
            'cert' => $c->certificate,
        ];
        if ($c->featured_rank) {
            $out[$c->featured_rank === 1 ? 'flagship' : 'flagship'.$c->featured_rank] = true;
        }

        $optional = [
            'prereq' => $c->prereq, 'audience' => $c->audience, 'req' => $c->requirement, 'note' => $c->note,
            'included' => $c->included, 'bonuses' => $c->bonuses, 'roadmap' => $c->roadmap,
            'outcomes' => $c->outcomes, 'positions' => $c->positions,
            'projectsTitle' => $c->projects_title, 'projectsSub' => $c->projects_subtitle,
            'stages' => $c->stages->map(fn ($s) => array_filter([
                't' => $s->title, 'w' => $s->week_label, 'ic' => $s->icon, 'lec' => $s->lectures,
                'hands' => $s->hands_on, 'lab' => $s->lab, 'cs' => $s->case_study,
                'self' => $s->is_self_paced ?: null, 'exam' => $s->is_exam ?: null,
            ], fn ($v) => $v !== null))->all(),
            'projects' => $c->projects->map(fn ($p) => [
                't' => $p->title, 'type' => $p->type, 'ic' => $p->icon, 'd' => $p->description, 'tools' => $p->tools ?? [],
            ])->all(),
            // kind of each module (lecture, recorded, case_study), when the course's modules are typed projects
            'kinds' => $c->modules->contains(fn ($m) => $m->kind) ? $c->modules->map(fn ($m) => (string) $m->kind)->all() : null,
            'phases' => $c->phases->map(fn ($p) => ['t' => $p->title, 'sub' => $p->subtitle, 'goal' => $p->goal, 'from' => $p->from_index])->all(),
            'levels' => $c->levels->map(fn ($l) => ['code' => $l->code, 't' => $l->title, 'd' => $l->description])->all(),
            'page' => $this->coursePage($c),
            'pipeline' => $this->pipeline($c),
        ];
        foreach ($optional as $key => $value) {
            if ($value !== null && $value !== [] && $value !== '') {
                $out[$key] = $value;
            }
        }

        return array_filter($out, fn ($v) => $v !== null);
    }

    /** The diploma's "Pipeline" section on the home page (only courses that have one). */
    protected function pipeline(Course $c): ?array
    {
        if (! $c->pipeline_title && ! $c->pipeline_parts) {
            return null;
        }

        return [
            'title' => (string) $c->pipeline_title,
            'branch' => (string) $c->pipeline_branch,
            'hint' => (string) $c->pipeline_hint,
            'parts' => array_map(fn ($p) => [(string) ($p[0] ?? ''), (string) ($p[1] ?? ''), (int) ($p[2] ?? 0)], $c->pipeline_parts ?? []),
            'goal' => (string) $c->pipeline_goal,
            'env' => (string) $c->pipeline_goal_env,
            'projectsStage' => (int) $c->pipeline_projects_stage,
            'perks' => array_map(fn ($p) => [(string) ($p[0] ?? ''), (string) ($p[1] ?? '')], $c->pipeline_perks ?? []),
        ];
    }

    /** Data for the full course page (only courses that have one). */
    protected function coursePage(Course $c): ?array
    {
        if (! $c->syllabus_pdf && ! $c->intro_video && $c->highlights->isEmpty() && $c->videos->isEmpty()) {
            return null;
        }
        $section = fn (string $name) => $c->highlights->where('section', $name)
            ->map(fn ($h) => [$h->icon, $h->title, $h->body])->values()->all();

        return [
            'pdf' => $c->syllabus_pdf ? media_url($c->syllabus_pdf) : '',
            'pdfSize' => (string) $c->syllabus_pdf_size,
            'outcomes' => $c->page_outcomes ?? [],
            'positions' => $c->page_positions ?? [],
            'salary' => (string) $c->salary,
            'intro' => (string) $c->intro_video,
            'watch' => isset(VideoWatch::COURSES[$c->slug]), // measure how long the intro video is watched
            'videos' => $c->videos->map(fn ($v) => [
                't' => $v->title, 'd' => $v->description, 'img' => $v->image ? media_url($v->image) : '', 'url' => (string) $v->url,
            ])->all(),
            'mentorship' => $section('mentorship'),
            'week' => $section('week'),
            'recorded' => $c->recorded_info ?: null,
            'gift' => (string) $c->gift_text,
            'company' => (string) $c->company_text,
            'after' => $section('after'),
            'next' => $c->next_steps ?? [],
            'laptop' => $section('laptop'),
            'faq' => $c->faqs->where('is_active', true)->map(fn ($f) => [$f->question, $f->answer])->values()->all(),
            'gradProjects' => $c->grad_projects ?? [],
            'verifyId' => (string) $c->verify_id,
        ];
    }

    protected function stories(): array
    {
        $courses = $this->courses()->keyBy('id');

        return SuccessStory::where('is_published', true)->orderBy('sort_order')->get()
            ->map(fn (SuccessStory $s) => [
                'name' => $s->name ?? 'خريج من سينيور',
                'to' => $s->title,
                'co' => $s->company,
                'track' => $courses[$s->course_id]->title ?? '',
                'course' => $courses[$s->course_id]->slug ?? '',
                'img' => $s->photo ? media_url($s->photo) : '',
                'url' => (string) $s->linkedin,
            ])->all();
    }

    protected function testimonials(): array
    {
        $courses = $this->courses()->keyBy('id');

        return Testimonial::where('is_published', true)->orderBy('sort_order')->get()
            ->map(fn (Testimonial $t) => [
                'name' => $t->name,
                'role' => $t->role,
                'track' => $courses[$t->course_id]->title ?? '',
                'course' => $courses[$t->course_id]->slug ?? '',
                'stars' => $t->stars,
                'verified' => (bool) ($t->proof_url || $t->screenshot),
                'url' => (string) $t->proof_url,
                'source' => $t->source,
                'text' => $t->text,
                'img' => $t->photo ? media_url($t->photo) : '',
            ])->all();
    }

    /** [[icon, title, body], ...] for a feature_items group. */
    public function features(string $group): array
    {
        return FeatureItem::where('group', $group)->where('is_active', true)->orderBy('sort_order')->get()
            ->map(fn ($f) => [$f->icon, $f->title, $f->body])->all();
    }

    protected function gallery(string $collection): Collection
    {
        return GalleryItem::with('album')->where('is_active', true)
            ->whereHas('album', fn ($q) => $q->where('collection', $collection))
            ->orderBy('sort_order')->orderBy('id')->get();
    }

    public function contact(): array
    {
        return [
            'mobile' => setting('contact.mobile'),
            'mobileIntl' => setting('contact.mobile_intl'),
            'office' => setting('contact.office'),
            'officeIntl' => setting('contact.office_intl'),
            'wa' => self::whatsapp(),
            'sourceLines' => LeadSource::WHATSAPP_LINES,
            'fb' => setting('social.facebook'),
            'web' => setting('contact.website_url'),
            'webLabel' => setting('contact.website_label'),
            'branch' => setting('contact.branch'),
            'address' => setting('contact.address'),
            'map' => setting('contact.map_url'),
            'fbPosts' => SocialPost::where('platform', 'facebook')->orderBy('sort_order')->get()
                ->map(fn ($p) => ['url' => $p->url, 'title' => $p->title, 'sub' => $p->subtitle])->all(),
        ];
    }

    protected function leadInstructor(): array
    {
        $lead = Trainer::where('is_lead', true)->first();

        return [
            'title' => $lead?->title,
            'years' => $lead?->years,
            'creds' => $this->features('instructor_creds'),
        ];
    }

    public function schedule(): array
    {
        $cohorts = Cohort::with('course')->where('is_active', true)->orderBy('sort_order')->get();

        return [
            'updated' => setting('schedule.updated'),
            'season' => setting('schedule.season'),
            'running' => setting('schedule.running', []),
            /* cohorts marked "بدأت": no booking, listed under "شغالة دلوقتي" */
            'run' => $cohorts->where('status', 'running')->map(fn (Cohort $c) => [
                'id' => $c->course?->slug, 'name' => $c->name, 'cyc' => $c->cycle,
            ])->values()->all(),
            'cohorts' => $cohorts->whereNotIn('status', ['soon', 'running'])->map(fn (Cohort $c) => array_filter([
                't' => $c->theme, 'id' => $c->course?->slug, 'name' => $c->name, 'ar' => $c->name_ar, 'cyc' => $c->cycle,
                'd' => $c->start_date?->format('Y-m-d'), 'day' => $c->day, 'time' => $c->time, 'mode' => $c->mode,
                'by' => $c->instructor, 'req' => $c->requirements, 'price' => $c->price, 'pay' => $c->payment_plan,
                'perks' => $c->perks ?: null, 'seats' => $c->seats_label, 'off' => $c->returning_discount ?: null, 'st' => $c->status,
            ], fn ($v) => $v !== null))->values()->all(),
            'soon' => $cohorts->where('status', 'soon')->map(fn (Cohort $c) => array_filter([
                't' => $c->theme, 'id' => $c->course?->slug, 'name' => $c->name, 'ar' => $c->name_ar, 'cyc' => $c->cycle,
                'd' => $c->start_date?->format('Y-m-d'), 'req' => $c->requirements, 'price' => $c->price,
                'pay' => $c->payment_plan, 'mode' => $c->mode, 'by' => $c->instructor, 'seats' => $c->seats_label,
                'perks' => $c->perks ?: null, 'off' => $c->returning_discount ?: null,
            ], fn ($v) => $v !== null))->values()->all(),
            'recorded' => RecordedCourse::with('course')->where('is_active', true)->orderBy('sort_order')->get()
                ->map(fn ($r) => ['t' => $r->theme, 'id' => $r->course?->slug, 'name' => $r->name, 'ar' => $r->subtitle, 'price' => $r->price])->all(),
        ];
    }
}
