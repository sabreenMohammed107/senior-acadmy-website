<?php

namespace App\Models;

use App\Support\LeadSource;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class FormSubmission extends Model
{
    /** Form type => [label, admin icon]. */
    public const TYPES = [
        'enrollment' => ['حجز كورس', 'academic'],
        'syllabus' => ['طلب المنهج', 'document'],
        'call' => ['طلب مكالمة', 'chat'],
        'instructor' => ['طلب محاضر', 'users'],
        'job_seeker' => ['CV باحث عن شغل', 'briefcase'],
        'testimonial' => ['رأي طالب', 'trophy'],
        'waitlist' => ['مستني ميعاد جديد', 'calendar'],
        'scholarship' => ['طلب منحة EFE-Egypt', 'academic'],
    ];

    public const STATUSES = [
        'new' => 'جديد',
        'in_progress' => 'بنتابع',
        'done' => 'خلص',
    ];

    /** Labels of the extra answers kept in "data", in display order. */
    public const FIELDS = [
        'track' => 'المنحة',
        'track2' => 'الاختيار التاني',
        'intent' => 'نوع الطلب',
        'gender' => 'النوع',
        'birth_date' => 'تاريخ الميلاد',
        'age' => 'السن',
        'phone2' => 'رقم تاني',
        'address' => 'العنوان الحالي',
        'housing' => 'يقدر يسكن في القاهرة وقت المنحة',
        'study_status' => 'الوضع الدراسي',
        'study' => 'الدراسة',
        'current_job' => 'الوظيفة الحالية',
        'mode' => 'طريقة الاشتراك',
        'cohort' => 'الدفعة',
        'returning' => 'طالب قديم (خصم)',
        'old_name' => 'الاسم في الكورس اللي فات',
        'old_phone' => 'الموبايل في الكورس اللي فات',
        'time' => 'أنسب وقت للمكالمة',
        'title' => 'الوظيفة الحالية',
        'role' => 'الوظيفة المستهدفة',
        'years' => 'سنين الخبرة',
        'teaching' => 'خبرة التدريس',
        'topics' => 'عايز يدرّس',
        'topics_other' => 'مجالات تانية',
        'skills' => 'المهارات',
        'modes' => 'النظام المناسب',
        'work_modes' => 'نظام العمل',
        'certs' => 'الشهادات',
        'city' => 'المحافظة',
        'video' => 'فيديو شرح سابق',
        'link' => 'LinkedIn / GitHub',
        'student' => 'من طلاب Senior',
        'course_other' => 'الكورس',
        'job' => 'الوظيفة الحالية',
        'linkedin' => 'LinkedIn',
        'github' => 'GitHub',
        'text' => 'الرأي',
        'about' => 'عن نفسه',
        'faculty' => 'الكلية والتخصص والجامعة',
        'grad_year' => 'سنة التخرج',
        'certificate' => 'معاه شهادة الجامعة أو بيان النجاح',
        'job_status' => 'الوضع الوظيفي',
        'military' => 'الموقف من التجنيد',
        'military_doc' => 'معاه شهادة التجنيد',
        'full_time' => 'متفرغ طول المنحة',
        'laptop' => 'عنده لابتوب مناسب',
        'level' => 'مستواه في المجال',
        'experience' => 'المعرفة السابقة بالمجال',
        'interests' => 'مهتم بكورسات',
        'message' => 'ملاحظات',
        'why' => 'عن نفسه وليه المنحة دي',
        'source' => 'جاي منين',
    ];

    protected $fillable = ['type', 'name', 'email', 'phone', 'course_id', 'data', 'attachment', 'id_card', 'status', 'notes', 'page', 'ip'];

    protected function casts(): array
    {
        return ['data' => 'array', 'read_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        // A request someone started following up has been read.
        static::updating(function (self $submission) {
            if ($submission->isDirty('status') && $submission->status !== 'new') {
                $submission->read_at ??= now();
            }
        });

        // The uploaded files (CV or photo, ID card) go with the record.
        static::deleted(function (self $submission) {
            Storage::disk('local')->delete(array_filter([$submission->attachment, $submission->id_card]));
        });
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    /** @param Builder<self> $query */
    public function scopeUnread(Builder $query): void
    {
        $query->whereNull('read_at');
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type][0] ?? $this->type;
    }

    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    /**
     * The extra answers as [label => text], in the order of FIELDS.
     *
     * @return array<string, string>
     */
    public function details(): array
    {
        $data = $this->data ?? [];
        $out = [];
        foreach (self::FIELDS as $key => $label) {
            if (! array_key_exists($key, $data) || $data[$key] === null || $data[$key] === '' || $data[$key] === []) {
                continue;
            }
            $out[$label] = self::text($data[$key]);
        }

        return $out;
    }

    /** wa.me link for the phone; local Egyptian numbers (01x...) get the 20 country code. */
    /** Where the request came from, as a LeadSource group (google_ads, meta_ads, search, social, other, direct). */
    public function sourceGroup(): string
    {
        return LeadSource::group(is_string($this->data['source'] ?? null) ? $this->data['source'] : null);
    }

    public function whatsappUrl(): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $this->phone);
        if ($digits === '') {
            return null;
        }
        $digits = str_starts_with($digits, '00') ? substr($digits, 2) : $digits;
        $digits = str_starts_with($digits, '0') ? '2'.$digits : $digits;

        return 'https://wa.me/'.$digits;
    }

    public static function text(mixed $value): string
    {
        return match (true) {
            is_bool($value) => $value ? 'أيوه' : 'لأ',
            is_array($value) => implode('، ', $value),
            default => (string) $value,
        };
    }
}
