@extends('admin.layout')

@php
    use App\Models\FormSubmission;
    use App\Support\LeadSource;
    $type = request('type');
    $statusClasses = ['new' => 'bg-brand-50 text-brand-700', 'in_progress' => 'bg-amber-50 text-amber-700', 'done' => 'bg-emerald-50 text-emerald-700'];
    $filtered = request()->hasAny(['q', 'status', 'course_id', 'source']);
@endphp

@section('title', 'الطلبات')
@section('heading', 'الطلبات')

@section('content')
    {{-- form types --}}
    <div class="mb-4 flex gap-2 overflow-x-auto pb-1">
        @php $tabs = ['' => ['الكل', 'inbox']] + FormSubmission::TYPES; @endphp
        @foreach ($tabs as $key => [$label, $icon])
            @php
                $active = (string) $type === (string) $key;
                $unread = $key === '' ? $unreadByType->sum() : ($unreadByType[$key] ?? 0);
            @endphp
            <a href="{{ route('admin.inbox.index', array_filter(['type' => $key])) }}"
               @class(['flex shrink-0 items-center gap-2 rounded-lg border px-3 py-2 text-sm font-semibold transition', 'border-brand-600 bg-brand-600 text-white' => $active, 'border-zinc-200 bg-white text-zinc-700 hover:border-brand-600/40' => ! $active])>
                <x-admin.icon :name="$icon" class="size-4" />
                {{ $label }}
                @if ($unread)
                    <span @class(['rounded-full px-1.5 text-xs', 'bg-white/20' => $active, 'bg-brand-50 text-brand-700' => ! $active])>{{ $unread }} غير مقروء</span>
                @endif
            </a>
        @endforeach
    </div>

    <form method="GET" class="card mb-4 flex flex-wrap items-end gap-3 p-3">
        @if ($type)
            <input type="hidden" name="type" value="{{ $type }}">
        @endif
        <div class="relative min-w-56 flex-1">
            <x-admin.icon name="search" class="pointer-events-none absolute start-3 top-1/2 size-4 -translate-y-1/2 text-zinc-400" />
            <input type="search" name="q" value="{{ request('q') }}" placeholder="بحث بالاسم أو الموبايل أو الإيميل…" class="form-input ps-9">
        </div>
        <label class="min-w-40">
            <span class="sr-only">الحالة</span>
            <select name="status" class="form-input" data-auto-submit>
                <option value="">كل الحالات</option>
                @foreach (FormSubmission::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        @if ($courses->isNotEmpty())
            <label class="min-w-48">
                <span class="sr-only">الكورس</span>
                <select name="course_id" class="form-input" data-auto-submit>
                    <option value="">كل الكورسات</option>
                    @foreach ($courses as $id => $title)
                        <option value="{{ $id }}" @selected((string) request('course_id') === (string) $id)>{{ $title }}</option>
                    @endforeach
                </select>
            </label>
        @endif
        <label class="min-w-44">
            <span class="sr-only">جاي منين</span>
            <select name="source" class="form-input" data-auto-submit>
                <option value="">كل المصادر</option>
                @foreach (LeadSource::GROUPS as $value => [$label])
                    <option value="{{ $value }}" @selected(request('source') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <button class="btn-secondary">بحث</button>
        @if ($filtered)
            <a href="{{ route('admin.inbox.index', array_filter(['type' => $type])) }}" class="text-sm font-semibold text-zinc-500 hover:text-brand-600">مسح الفلاتر</a>
        @endif
        <a href="{{ route('admin.inbox.export', request()->only(['type', 'status', 'course_id', 'source', 'q'])) }}" class="btn-secondary ms-auto">
            <x-admin.icon name="download" class="size-4" /> تصدير Excel
        </a>
    </form>

    <p class="mb-2 text-sm text-zinc-500">{{ number_format($submissions->total()) }} طلب</p>

    <div class="card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm">
                <thead class="bg-zinc-50 text-xs font-bold whitespace-nowrap text-zinc-500">
                    <tr>
                        <th class="px-4 py-3 text-start">الاسم</th>
                        <th class="px-4 py-3 text-start">القراءة</th>
                        <th class="px-4 py-3 text-start">الموبايل</th>
                        @if ($type)
                            @if ($withEmail)
                                <th class="px-4 py-3 text-start">الإيميل</th>
                            @endif
                            @if ($withCourse)
                                <th class="px-4 py-3 text-start">الكورس</th>
                            @endif
                            @foreach ($fields as $label)
                                <th class="px-4 py-3 text-start">{{ $label }}</th>
                            @endforeach
                        @else
                            <th class="px-4 py-3 text-start">النوع</th>
                            <th class="px-4 py-3 text-start">الكورس / التفاصيل</th>
                        @endif
                        <th class="px-4 py-3 text-start">جاي منين</th>
                        <th class="px-4 py-3 text-start">الحالة</th>
                        <th class="px-4 py-3 text-start">التاريخ</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($submissions as $s)
                        @php
                            $url = route('admin.inbox.show', $s);
                            $details = $s->details();
                        @endphp
                        <tr @class(['hover:bg-zinc-50/70', 'bg-brand-50/30' => ! $s->read_at])>
                            <td class="px-4 py-3">
                                <a href="{{ $url }}" @class(['flex items-center gap-2 whitespace-nowrap hover:text-brand-600', 'font-bold' => ! $s->read_at, 'font-medium text-zinc-600' => $s->read_at])>
                                    {{ $s->name ?: '—' }}
                                    @if ($s->attachment)
                                        <x-admin.icon name="paperclip" class="size-4 text-zinc-400" />
                                    @endif
                                </a>
                                @if ($s->email && ! $type)
                                    <span class="block text-xs text-zinc-500" dir="ltr" style="text-align:right">{{ $s->email }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">@include('admin.inbox._read')</td>
                            <td class="px-4 py-3 whitespace-nowrap text-zinc-600" dir="ltr" style="text-align:right">{{ $s->phone }}</td>
                            @if ($type)
                                @if ($withEmail)
                                    <td class="px-4 py-3 text-zinc-600" dir="ltr" style="text-align:right">{{ $s->email }}</td>
                                @endif
                                @if ($withCourse)
                                    <td class="px-4 py-3 whitespace-nowrap text-zinc-600">{{ $s->course?->title ?? ($details['الكورس'] ?? '—') }}</td>
                                @endif
                                @foreach ($fields as $label)
                                    @php $value = $details[$label] ?? ''; @endphp
                                    <td class="min-w-40 max-w-72 px-4 py-3 text-zinc-600" @if (mb_strlen($value) > 60) title="{{ $value }}" @endif>
                                        {{ $value === '' ? '—' : \Illuminate\Support\Str::limit($value, 60) }}
                                    </td>
                                @endforeach
                            @else
                                <td class="px-4 py-3"><span class="inline-block rounded-full bg-zinc-100 px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap text-zinc-700">{{ $s->typeLabel() }}</span></td>
                                <td class="px-4 py-3 text-zinc-600">
                                    {{ $s->course?->title ?? \Illuminate\Support\Str::limit(collect($details)->first() ?? '', 50) }}
                                </td>
                            @endif
                            @php
                                $source = $s->sourceGroup();
                                $raw = $details[FormSubmission::FIELDS['source']] ?? '';
                            @endphp
                            <td class="px-4 py-3">
                                <span @class(['inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap', LeadSource::badge($source)]) @if ($raw !== '') title="{{ $raw }}" @endif>{{ LeadSource::label($source) }}</span>
                                @if ($raw !== '' && in_array($source, ['google_ads', 'meta_ads', 'other'], true))
                                    <span class="mt-0.5 block max-w-48 truncate text-xs text-zinc-400" dir="ltr" style="text-align:right">{{ $raw }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span @class(['inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold whitespace-nowrap', $statusClasses[$s->status] ?? 'bg-zinc-100'])>{{ $s->statusLabel() }}</span>
                            </td>
                            <td class="px-4 py-3 text-xs whitespace-nowrap text-zinc-500" title="{{ local_time($s->created_at)->format('Y-m-d H:i') }}">{{ $s->created_at->locale('ar')->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ 6 + ($type ? (int) $withEmail + (int) $withCourse + count($fields) : 2) }}" class="px-4 py-12 text-center text-zinc-500">
                                {{ $filtered ? 'مفيش طلبات بالفلاتر دي.' : 'مفيش طلبات لسه. أول ما حد يبعت فورم من الموقع هيظهر هنا.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($submissions->hasPages())
        <div class="mt-4">{{ $submissions->links() }}</div>
    @endif
@endsection
