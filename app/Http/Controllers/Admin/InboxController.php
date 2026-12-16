<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\FormSubmission;
use App\Support\LeadSource;
use App\Support\Xlsx;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * What visitors sent from the site's forms: bookings, call and syllabus requests, instructor and CV applications, reviews.
 */
class InboxController extends Controller
{
    public function index(Request $request): View
    {
        $submissions = $this->query($request)->with('course')->latest()->paginate(25)->withQueryString();

        // Unread requests per form type, for the tabs.
        $unreadByType = FormSubmission::unread()->selectRaw('type, count(*) as n')->groupBy('type')->pluck('n', 'type');

        // With one form type picked, the table gets a column for each of its fields.
        $rows = $submissions->getCollection();
        // «جاي منين» has its own column on every tab, so it is not repeated among the form's fields
        $fields = filled($request->query('type'))
            ? array_values(array_filter(FormSubmission::FIELDS, fn ($label) => $label !== FormSubmission::FIELDS['source'] && $rows->contains(fn ($s) => isset($s->details()[$label]))))
            : [];

        return view('admin.inbox.index', [
            'submissions' => $submissions,
            'fields' => $fields,
            'withEmail' => $rows->contains(fn ($s) => filled($s->email)),
            'withCourse' => $rows->contains(fn ($s) => $s->course_id),
            'unreadByType' => $unreadByType,
            'courses' => Course::whereIn('id', FormSubmission::whereNotNull('course_id')->select('course_id'))->orderBy('title')->pluck('title', 'id'),
        ]);
    }

    public function show(FormSubmission $submission): View
    {
        return view('admin.inbox.show', ['s' => $submission->load('course')]);
    }

    public function update(Request $request, FormSubmission $submission): RedirectResponse
    {
        $submission->update($request->validate([
            'status' => ['required', Rule::in(array_keys(FormSubmission::STATUSES))],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]));

        return back()->with('status', 'اتحفظ.');
    }

    /** Mark a request as read or unread. */
    public function read(Request $request, FormSubmission $submission): RedirectResponse
    {
        $read = (bool) $request->validate(['read' => ['required', 'boolean']])['read'];
        $submission->forceFill(['read_at' => $read ? ($submission->read_at ?? now()) : null])->save();

        return back();
    }

    public function destroy(FormSubmission $submission): RedirectResponse
    {
        $type = $submission->type;
        $submission->delete();

        return redirect()->route('admin.inbox.index', ['type' => $type])->with('status', 'اتمسح الطلب.');
    }

    /** The CV or photo of a request, or with $file = "id-card" the picture of the ID card. */
    public function attachment(FormSubmission $submission, ?string $file = null): StreamedResponse
    {
        $path = $file === 'id-card' ? $submission->id_card : $submission->attachment;
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        $ext = pathinfo($path, PATHINFO_EXTENSION);
        $name = trim(preg_replace('/[^\p{L}\p{N} _-]+/u', '', (string) $submission->name)) ?: 'file';

        $label = match (true) {
            $file === 'id-card' => 'ID',
            $submission->type === 'testimonial' => 'photo',
            default => 'CV',
        };

        return Storage::disk('local')->download($path, $label.' - '.$name.'.'.$ext);
    }

    public function export(Request $request): Response
    {
        $rows = $this->query($request)->with('course')->latest()->get();
        $labels = array_values(array_unique(array_merge(...$rows->map(fn ($s) => array_keys($s->details()))->all() ?: [[]])));

        $out = $rows->map(fn (FormSubmission $s) => [
            $s->id,
            $s->created_at,
            $s->typeLabel(),
            $s->statusLabel(),
            $s->name,
            $s->phone,
            $s->email,
            $s->course?->title,
            LeadSource::label($s->sourceGroup()),
            ...array_map(fn ($label) => $s->details()[$label] ?? '', $labels),
            $s->attachment ? route('admin.inbox.attachment', $s) : '',
            $s->id_card ? route('admin.inbox.attachment', [$s, 'id-card']) : '',
            $s->notes,
        ]);

        $type = $request->query('type');

        return Xlsx::download(
            'senior-'.($type ?: 'requests').'-'.local_time(now())->format('Y-m-d').'.xlsx',
            ['#', 'التاريخ', 'النوع', 'الحالة', 'الاسم', 'الموبايل', 'الإيميل', 'الكورس', 'نوع المصدر', ...$labels, 'الملف', 'البطاقة', 'ملاحظات'],
            $out,
        );
    }

    /** @return Builder<FormSubmission> */
    protected function query(Request $request): Builder
    {
        $query = FormSubmission::query();

        foreach (['type', 'status', 'course_id'] as $column) {
            if (filled($value = $request->query($column))) {
                $query->where($column, $value);
            }
        }

        if (($term = trim((string) $request->query('q'))) !== '') {
            $query->where(fn (Builder $q) => $q->where('name', 'like', "%{$term}%")
                ->orWhere('phone', 'like', "%{$term}%")
                ->orWhere('email', 'like', "%{$term}%"));
        }

        // The source is free text inside data (see LeadSource), so its group is worked out in PHP: requests number in the hundreds.
        if (array_key_exists($group = (string) $request->query('source'), LeadSource::GROUPS)) {
            $ids = (clone $query)->select(['id', 'data'])->get()
                ->filter(fn (FormSubmission $s) => $s->sourceGroup() === $group)->modelKeys();
            $query->whereKey($ids);
        }

        return $query;
    }
}
