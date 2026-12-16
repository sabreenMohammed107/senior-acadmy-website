<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\FormSubmission;
use App\Models\NewsletterSubscriber;
use App\Models\VideoWatch;
use App\Support\MetaConversions;
use App\Support\Scholarships;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * Saves what visitors send from the site's forms. The pages post here with fetch (see sendForm in app.js).
 */
class FormController extends Controller
{
    private const PHONE = ['required', 'string', 'max:40', 'regex:/^[0-9+()\s-]{7,}$/'];

    private const NAME = ['required', 'string', 'max:120'];

    private const CV = ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'];

    /** Every form asks what the person studies and their current job ("لا أعمل" when they have none). */
    private const STUDY = ['required', 'string', 'max:160'];

    private const CURRENT_JOB = ['required', 'string', 'max:160'];

    /** The answers the scholarship form offers (the page draws them from here). */
    public const SCHOLARSHIP = [
        'gender' => ['ذكر', 'أنثى'],
        'study_status' => ['خريج', 'طالب'],
        'certificate' => ['نعم', 'لا'],
        'job_status' => ['مش شغال (No Job)', 'دوام كامل (Full Time)', 'دوام جزئي (Part Time)', 'فريلانسر (Freelancer)'],
        'housing' => ['نعم', 'لا'],
        'military' => ['أديت الخدمة', 'إعفاء نهائي', 'مؤجل', 'لسه مش محدد'],
        'military_doc' => ['نعم', 'لا'],
    ];

    private const MESSAGES = [
        'birth_date.after' => 'راجع تاريخ الميلاد', 'birth_date.before' => 'راجع تاريخ الميلاد', 'birth_date.date_format' => 'راجع تاريخ الميلاد',
        'id_card.max' => 'صورة البطاقة أكبر من 10 ميجا', 'cv.max' => 'ملف الـ CV أكبر من 5 ميجا',
    ];

    /** The forms that are a lead for a course: each one is a "Lead" event for Meta (the pixel sends the same one). */
    public const LEAD_TYPES = ['enrollment', 'syllabus', 'call', 'waitlist', 'scholarship'];

    public function store(Request $request, string $type): JsonResponse
    {
        abort_unless(isset(FormSubmission::TYPES[$type]), 404);

        // Bots fill the hidden "website" field; pretend it worked and keep nothing.
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true]);
        }

        $valid = $request->validate($this->rules($type), self::MESSAGES, $this->attributes());

        $course = $this->course($request->input('course'));
        $data = Arr::except($valid, ['name', 'email', 'phone', 'course', 'cv', 'photo', 'id_card', 'consent', 'page']);
        foreach (['returning', 'student'] as $flag) {
            if (array_key_exists($flag, $this->rules($type))) {
                $data[$flag] = $request->boolean($flag);
            }
        }
        if ($request->input('course') === 'other') {
            $data['course_other'] = 'كورس تاني';
        }

        if ($type === 'scholarship') {
            $data = $this->scholarship($data);
        }

        if ($source = $this->source($request->input('source'))) {
            $data['source'] = $source;
        }

        $file = $request->file('cv') ?? $request->file('photo');

        $submission = FormSubmission::create([
            'type' => $type,
            'name' => $valid['name'] ?? null,
            'email' => isset($valid['email']) ? Str::lower($valid['email']) : null,
            'phone' => $valid['phone'] ?? null,
            'course_id' => $course?->id,
            'data' => $data,
            'attachment' => $file?->store('forms/'.$type, 'local'),
            'id_card' => $request->file('id_card')?->store('forms/'.$type, 'local'),
            'page' => $this->page($request->input('page')),
            'ip' => $request->ip(),
        ]);
        VideoWatch::linkForm($request->input('visitor'), $submission);

        if (in_array($type, self::LEAD_TYPES, true)) {
            app(MetaConversions::class)->send($request, 'Lead', MetaConversions::eventId($request->input('event_id')), [
                'name' => $valid['name'] ?? null, 'email' => $valid['email'] ?? null, 'phone' => $valid['phone'] ?? null,
            ], [
                'content_category' => $type,
                'content_ids' => $course ? [$course->slug] : [],
                'content_name' => $course?->title ?? $data['track'] ?? null,
            ]);
        }

        return response()->json(['ok' => true]);
    }

    /**
     * A click on a WhatsApp link of the site, sent by the page (navigator.sendBeacon) as a "Contact" event for Meta,
     * with the event_id the pixel used. It saves nothing.
     */
    public function contact(Request $request): Response
    {
        $slug = $request->input('course');
        $course = is_string($slug) && preg_match('/^[a-z0-9-]{1,80}$/', $slug) ? $this->course($slug) : null;

        app(MetaConversions::class)->send($request, 'Contact', MetaConversions::eventId($request->input('event_id')), [], [
            'content_category' => 'whatsapp',
            'content_ids' => $course ? [$course->slug] : [],
            'content_name' => $course?->title,
        ]);

        return response()->noContent();
    }

    public function subscribe(Request $request): JsonResponse
    {
        if (filled($request->input('website'))) {
            return response()->json(['ok' => true]);
        }

        $valid = $request->validate([
            'email' => ['required', 'email', 'max:190'],
            'topics' => ['required', 'array', 'min:1'],
            'topics.*' => ['string', 'in:'.implode(',', array_keys(NewsletterSubscriber::topicLabels()))],
            'role' => ['nullable', 'string', 'max:120'],
            'source' => ['nullable', 'in:'.implode(',', array_keys(NewsletterSubscriber::SOURCES))],
        ], ['topics.required' => 'اختار نوع واحد على الأقل من النشرة'], $this->attributes());

        // Subscribing again adds the new topics and job roles to what the person already gets.
        $subscriber = NewsletterSubscriber::firstOrNew(['email' => Str::lower($valid['email'])]);
        $subscriber->fill([
            'topics' => array_values(array_unique([...($subscriber->topics ?? []), ...$valid['topics']])),
            'job_roles' => filled($valid['role'] ?? null)
                ? array_values(array_unique([...($subscriber->job_roles ?? []), $valid['role']]))
                : $subscriber->job_roles,
            'source' => $subscriber->source ?? ($valid['source'] ?? null),
            'unsubscribed_at' => null,
            'ip' => $request->ip(),
        ])->save();

        return response()->json(['ok' => true]);
    }

    /** @return array<string, mixed> */
    protected function rules(string $type): array
    {
        $courses = ['required', 'string', 'max:80'];

        return match ($type) {
            'enrollment' => [
                'name' => self::NAME, 'phone' => self::PHONE, 'course' => $courses,
                'study' => self::STUDY, 'current_job' => self::CURRENT_JOB,
                'mode' => ['nullable', 'in:live,rec'],
                'cohort' => ['nullable', 'string', 'max:160'],
                'returning' => ['nullable'],
                'old_name' => ['nullable', 'required_if:returning,1,on,true', 'string', 'max:120'],
                'old_phone' => ['nullable', 'required_if:returning,1,on,true', 'string', 'max:40'],
            ],
            'syllabus' => ['name' => self::NAME, 'phone' => self::PHONE, 'course' => $courses, 'study' => self::STUDY, 'current_job' => self::CURRENT_JOB],
            'call' => [
                'name' => self::NAME, 'phone' => self::PHONE, 'course' => ['nullable', 'string', 'max:80'],
                'study' => self::STUDY, 'current_job' => self::CURRENT_JOB,
                'time' => ['nullable', 'string', 'max:40'],
            ],
            'instructor' => [
                'name' => self::NAME, 'phone' => self::PHONE,
                'email' => ['required', 'email', 'max:190'],
                'title' => self::CURRENT_JOB,
                'study' => self::STUDY,
                'years' => ['required', 'string', 'max:60'],
                'teaching' => ['nullable', 'string', 'max:60'],
                'topics' => ['required_without:topics_other', 'array'], 'topics.*' => ['string', 'max:60'],
                'topics_other' => ['nullable', 'string', 'max:160'],
                'modes' => ['nullable', 'array'], 'modes.*' => ['string', 'max:60'],
                'certs' => ['nullable', 'string', 'max:255'],
                'video' => ['nullable', 'url:http,https', 'max:255'],
                'about' => ['nullable', 'string', 'max:2000'],
                'cv' => self::CV,
            ],
            'job_seeker' => [
                'name' => self::NAME, 'phone' => self::PHONE,
                'email' => ['required', 'email', 'max:190'],
                'study' => self::STUDY, 'current_job' => self::CURRENT_JOB,
                'city' => ['nullable', 'string', 'max:60'],
                'role' => ['required', 'string', 'max:80'],
                'years' => ['nullable', 'string', 'max:60'],
                'skills' => ['nullable', 'array'], 'skills.*' => ['string', 'max:60'],
                'work_modes' => ['nullable', 'array'], 'work_modes.*' => ['string', 'max:30'],
                'link' => ['nullable', 'url:http,https', 'max:255'],
                'student' => ['nullable'],
                'cv' => self::CV,
            ],
            'testimonial' => [
                'name' => self::NAME, 'course' => $courses,
                'text' => ['required', 'string', 'min:20', 'max:3000'],
                'study' => self::STUDY,
                'job' => self::CURRENT_JOB,
                'linkedin' => ['nullable', 'url:http,https', 'max:255'],
                'photo' => ['nullable', 'image', 'max:4096'],
                'consent' => ['accepted'],
            ],
            // "مش لاقي الميعاد المناسب؟" in the schedule section: people waiting for a new cohort.
            'waitlist' => [
                'name' => self::NAME, 'phone' => self::PHONE,
                'study' => self::STUDY, 'current_job' => self::CURRENT_JOB,
                'experience' => ['nullable', 'string', 'max:500'],
                'interests' => ['nullable', 'array'], 'interests.*' => ['string', 'max:120'],
                'message' => ['nullable', 'string', 'max:2000'],
            ],
            // /scholarships: the questions of the Google form the scholarships used before; nobody is refused here for
            // a condition (age, student, job), the team screens the requests.
            'scholarship' => [
                'track' => ['required', Rule::in(array_keys(Scholarships::choices()))],
                'name' => self::NAME, 'phone' => self::PHONE,
                'phone2' => ['nullable', ...array_slice(self::PHONE, 1)],
                'email' => ['required', 'email', 'max:190'],
                'birth_date' => ['required', 'date_format:Y-m-d', 'after:-60 years', 'before:-16 years'],
                'address' => ['required', 'string', 'max:300'],
                'faculty' => ['required', 'string', 'max:200'],
                'grad_year' => ['required', 'integer', 'between:1990,'.(now()->year + 5)],
                ...array_map(fn (array $options) => ['required', Rule::in($options)], self::SCHOLARSHIP),
                // asked of men only
                'military' => ['exclude_unless:gender,ذكر', 'required', Rule::in(self::SCHOLARSHIP['military'])],
                'military_doc' => ['exclude_unless:gender,ذكر', 'required', Rule::in(self::SCHOLARSHIP['military_doc'])],
                // a link, or "لا يوجد"
                'linkedin' => ['required', 'string', 'max:255'],
                'github' => ['required', 'string', 'max:255'],
                'why' => ['nullable', 'string', 'max:1500'],
                'id_card' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
                'cv' => self::CV,
            ],
        };
    }

    /**
     * What the inbox keeps of a scholarship request: the names of the tracks in the order the person wants them, and the
     * age on the day they applied.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function scholarship(array $data): array
    {
        $tracks = Scholarships::choices()[$data['track']]['tracks'];
        $data['age'] = (int) Carbon::parse($data['birth_date'])->diffInYears(now());
        foreach (['linkedin', 'github'] as $key) {
            $data[$key] = $this->link($data[$key]);
        }

        return [
            'intent' => Scholarships::isOpen($tracks[0]) ? 'تقديم' : 'مهتم بالدفعة الجاية',
            'track' => Scholarships::TRACKS[$tracks[0]]['name'],
            'track2' => isset($tracks[1]) ? Scholarships::TRACKS[$tracks[1]]['name'] : 'مش عايز اختيار تاني',
        ] + $data;
    }

    /** "github.com/me" => "https://github.com/me", so the inbox shows it as a link; any other text stays as it is. */
    protected function link(string $link): string
    {
        return preg_match('#^[a-z0-9-]+(\.[a-z0-9-]+)+(/\S*)?$#i', $link) ? 'https://'.$link : $link;
    }

    /** The site path the form was sent from; anything that is not a local path is dropped. */
    protected function page(mixed $page): ?string
    {
        $page = is_string($page) ? $page : '';

        return preg_match('#^/(?!/)[^\s]*$#', $page) ? Str::limit($page, 250, '') : null;
    }

    /** Where the visitor came from (leadSource in app.js): an ad's utm tags or a site. Never a reason to refuse the form. */
    protected function source(mixed $source): ?string
    {
        $source = is_string($source) ? trim((string) preg_replace('/[\p{C}\s]+/u', ' ', $source)) : '';

        return $source === '' ? null : Str::limit($source, 120, '');
    }

    protected function course(?string $slug): ?Course
    {
        return $slug && $slug !== 'other' ? Course::firstWhere('slug', $slug) : null;
    }

    /** Arabic names for validation messages. */
    protected function attributes(): array
    {
        return [
            'name' => 'الاسم', 'phone' => 'رقم الموبايل', 'email' => 'الإيميل', 'course' => 'الكورس',
            'title' => 'المسمى الوظيفي', 'years' => 'سنين الخبرة', 'topics' => 'المجالات', 'role' => 'الوظيفة',
            'cv' => 'الـ CV', 'photo' => 'الصورة', 'text' => 'رأيك', 'consent' => 'الموافقة على النشر',
            'video' => 'لينك الفيديو', 'link' => 'اللينك', 'linkedin' => 'لينك LinkedIn',
            'old_name' => 'الاسم اللي سجلت بيه', 'old_phone' => 'الموبايل اللي سجلت بيه',
            'study' => 'الدراسة الحالية', 'current_job' => 'الوظيفة الحالية', 'experience' => 'المعرفة السابقة بالمجال',
            'interests' => 'الكورسات', 'message' => 'الملاحظات',
            'track' => 'المنحة', 'faculty' => 'الدراسة', 'grad_year' => 'سنة التخرج', 'phone2' => 'الرقم التاني',
            'birth_date' => 'تاريخ الميلاد', 'address' => 'العنوان الحالي', 'gender' => 'النوع', 'study_status' => 'الوضع الدراسي',
            'certificate' => 'شهادة الجامعة', 'job_status' => 'الوضع الوظيفي', 'housing' => 'السكن وقت المنحة', 'github' => 'حساب GitHub',
            'military' => 'الموقف من التجنيد', 'military_doc' => 'شهادة التجنيد', 'id_card' => 'صورة البطاقة', 'why' => 'تقديم نفسك',
        ];
    }
}
